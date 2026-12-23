<?php
// Starkar Motor : demandes clients, réponses par email, inscriptions aux arrivages.
declare(strict_types=1);
ini_set('display_errors', '0');
const PAR_HEURE = 6;          // demandes ou inscriptions par visiteur
const CONSERVATION = '-3 years';

$cfg = require __DIR__ . '/config.php';

function sortie(array $d, int $code = 200): never {
  http_response_code($code);
  header('Content-Type: application/json; charset=utf-8');
  header('Cache-Control: no-store');
  header('X-Content-Type-Options: nosniff');
  echo json_encode($d, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
  exit;
}
function refus(string $m, int $code = 400): never { sortie(['erreur' => $m], $code); }
function ligne($v, int $max): string { return mb_substr(trim(preg_replace('/[\p{Cc}\p{Zl}\p{Zp}]+/u', ' ', is_string($v) ? $v : '') ?? ''), 0, $max); }
function bloc($v, int $max): string { return mb_substr(trim(preg_replace('/[^\P{Cc}\n\t]/u', '', str_replace(["\r\n", "\r"], "\n", is_string($v) ? $v : '')) ?? ''), 0, $max); }
function email($v): string {
  $e = mb_strtolower(ligne($v, 150));
  if (!filter_var($e, FILTER_VALIDATE_EMAIL)) refus('Cette adresse email semble incorrecte. Vérifiez-la.');
  return $e;
}

function base(): PDO {
  static $db;
  if ($db) return $db;
  $dossier = __DIR__ . '/donnees';
  if (!is_dir($dossier)) mkdir($dossier, 0700);
  if (!is_file("$dossier/.htaccess")) file_put_contents("$dossier/.htaccess", "Require all denied\n");
  // Nom impossible à deviner, en plus de l'interdiction d'accès au dossier
  $f = glob("$dossier/base-*.sqlite")[0] ?? "$dossier/base-" . bin2hex(random_bytes(16)) . '.sqlite';
  $db = new PDO("sqlite:$f", null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
  $db->exec('PRAGMA busy_timeout=5000; PRAGMA foreign_keys=ON;
    CREATE TABLE IF NOT EXISTS demandes(id TEXT PRIMARY KEY, date TEXT, sujet TEXT, nom TEXT, email TEXT, tel TEXT, texte TEXT);
    CREATE TABLE IF NOT EXISTS reponses(id INTEGER PRIMARY KEY, demande TEXT REFERENCES demandes(id) ON DELETE CASCADE, date TEXT, texte TEXT);
    CREATE TABLE IF NOT EXISTS inscrits(email TEXT PRIMARY KEY, choix TEXT, date TEXT, jeton TEXT UNIQUE);
    CREATE TABLE IF NOT EXISTS essais(quoi TEXT, qui TEXT, t INTEGER);
    CREATE TABLE IF NOT EXISTS prive(k TEXT, id TEXT, v TEXT, date TEXT, PRIMARY KEY(k,id));');
  // Mise à niveau d'une base déjà installée
  $col = array_column($db->query('PRAGMA table_info(demandes)')->fetchAll(), 'name');
  foreach (['voiture', 'accord'] as $c) if (!in_array($c, $col, true)) $db->exec("ALTER TABLE demandes ADD COLUMN $c TEXT DEFAULT ''");
  return $db;
}
function q(string $sql, array $p = []): PDOStatement { $s = base()->prepare($sql); $s->execute($p); return $s; }

// Limite les envois répétés. L'adresse IP n'est gardée que sous forme brouillée, une heure.
function limite_ip(string $quoi, int $max, int $duree, bool $compte = true): void {
  $qui = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . __DIR__);
  q('DELETE FROM essais WHERE t < ?', [time() - 3600]);
  $n = (int) q('SELECT COUNT(*) FROM essais WHERE quoi=? AND qui=? AND t>?', [$quoi, $qui, time() - $duree])->fetchColumn();
  if ($n >= $max) refus('Trop d\'essais. Patientez un moment, ou appelez le 06 84 53 17 06.', 429);
  if ($compte) q('INSERT INTO essais VALUES(?,?,?)', [$quoi, $qui, time()]);
}

function envoyer(string $a, string $objet, string $texte, string $repondre = '', string $desinscription = ''): bool {
  global $cfg;
  $de = $cfg['email'];
  $enc = fn(string $s) => mb_encode_mimeheader($s, 'UTF-8', 'B', "\r\n");
  $objet = ligne($objet, 150);
  $h = ['From: ' . $enc($cfg['nom']) . " <$de>", 'Reply-To: ' . ($repondre ?: $de), 'MIME-Version: 1.0', 'Content-Type: text/plain; charset=UTF-8', 'Content-Transfer-Encoding: base64', 'Date: ' . date(DATE_RFC2822), 'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . substr(strrchr($de, '@'), 1) . '>'];
  if ($desinscription) { $h[] = "List-Unsubscribe: <$desinscription>"; $h[] = 'List-Unsubscribe-Post: List-Unsubscribe=One-Click'; }
  $corps = chunk_split(base64_encode($texte));
  $s = $cfg['smtp'];
  if (!$s['serveur']) return mail($a, $enc($objet), $corps, implode("\r\n", $h), "-f$de");
  return smtp($s, $de, $a, implode("\r\n", array_merge(["To: <$a>", 'Subject: ' . $enc($objet)], $h)) . "\r\n\r\n" . $corps);
}
function smtp(array $s, string $de, string $a, string $message): bool {
  $local = in_array($s['serveur'], ['localhost', '127.0.0.1'], true);
  $c = @stream_socket_client(($local ? 'tcp' : ((int) $s['port'] === 465 ? 'ssl' : 'tcp')) . "://{$s['serveur']}:{$s['port']}", $n, $e, 12);
  if (!$c) { error_log("Starkar email : connexion impossible, $e"); return false; }
  stream_set_timeout($c, 12);
  $lire = function () use ($c) { $r = ''; while (($l = fgets($c, 1024)) !== false) { $r .= $l; if (($l[3] ?? ' ') === ' ') break; } return $r; };
  $dire = function (string $m, string $ok) use ($c, $lire) { if ($m !== '') fwrite($c, $m . "\r\n"); $r = $lire(); if (!str_starts_with($r, $ok)) throw new RuntimeException('réponse ' . substr($r, 0, 80)); return $r; };
  try {
    $hote = 'EHLO ' . (preg_replace('/[^a-z0-9.\-]/i', '', $_SERVER['SERVER_NAME'] ?? '') ?: 'localhost');
    $dire('', '220'); $dire($hote, '250');
    if (!$local && (int) $s['port'] !== 465) {
      $dire('STARTTLS', '220');
      if (!stream_socket_enable_crypto($c, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) throw new RuntimeException('connexion non sécurisée');
      $dire($hote, '250');
    }
    if ($s['utilisateur'] !== '') { $dire('AUTH LOGIN', '334'); $dire(base64_encode($s['utilisateur']), '334'); $dire(base64_encode($s['mot_de_passe']), '235'); }
    $dire("MAIL FROM:<$de>", '250'); $dire("RCPT TO:<$a>", '25'); $dire('DATA', '354');
    $dire(preg_replace('/^\./m', '..', $message) . "\r\n.", '250'); fwrite($c, "QUIT\r\n");
    return true;
  } catch (RuntimeException $x) { error_log('Starkar email : ' . $x->getMessage()); return false; }
  finally { fclose($c); }
}

// Copie les photos d'une fiche de l'ancien site, réduites et sans données de prise de vue
function telecharger(string $url): string {
  $c = stream_context_create(['http' => ['timeout' => 20, 'follow_location' => 0, 'user_agent' => 'Starkar import']]);
  $r = @file_get_contents($url, false, $c, 0, 15000000);
  if ($r === false || !str_contains($http_response_header[0] ?? '', ' 200')) throw new RuntimeException("introuvable : $url");
  return $r;
}
// Lumière et netteté des photos importées, dans l'esprit des photos déjà travaillées
function lumiere(GdImage $i): GdImage {
  if (!imageistruecolor($i)) imagepalettetotruecolor($i);
  $w = imagesx($i); $h = imagesy($i);
  $hist = array_fill(0, 256, 0); $n = 0;
  for ($y = 0; $y < $h; $y += 6) for ($x = 0; $x < $w; $x += 6) { $c = imagecolorat($i, $x, $y); $hist[(int) ((($c >> 16 & 255) * 30 + ($c >> 8 & 255) * 59 + ($c & 255) * 11) / 100)]++; $n++; }
  $bas = 0; $haut = 255; $med = 128;
  for ($k = 0, $s = 0; $k < 256; $k++) { $s += $hist[$k]; if ($s < $n * .006) $bas = $k; if ($s < $n * .5) $med = $k; if ($s < $n * .994) $haut = $k; }
  $bas *= .5; $haut = max($haut, 153);
  $g = max(.82, min(1.18, log(.42) / log(max(.12, min(.8, $med / 255)))));
  $t = [];
  for ($k = 0; $k < 256; $k++) { $v = max(0, min(1, ($k - $bas) / ($haut - $bas))) ** $g; $t[$k] = max(0, min(1, $v + .033 * sin(($v - .5) * 2 * M_PI))) * 250; }
  for ($x = 0; $x < $w; $x++) $dx[$x] = (($x - $w / 2) / ($w * .62)) ** 2;
  for ($y = 0; $y < $h; $y++) {
    $dy = (($y - $h * .54) / ($h * .68)) ** 2;
    for ($x = 0; $x < $w; $x++) {
      $d = $dx[$x] + $dy; $f = $d > .2025 ? 1 - .26 * min(1, sqrt($d) - .45) ** 1.4 : 1;
      $c = imagecolorat($i, $x, $y);
      imagesetpixel($i, $x, $y, ((int) ($t[$c >> 16 & 255] * $f) << 16) | ((int) ($t[$c >> 8 & 255] * $f) << 8) | (int) ($t[$c & 255] * $f));
    }
  }
  imageconvolution($i, [[-1, -1, -1], [-1, 18, -1], [-1, -1, -1]], 10, 0);
  return $i;
}
function importer(string $u): int {
  global $cfg;
  if (!function_exists('imagecreatefromstring')) refus('L\'extension GD de PHP manque sur l\'hébergement. Demandez son activation.', 500);
  $site = rtrim($cfg['ancien_site'], '/');
  $html = str_replace('\\/', '/', telecharger("$site/voiture/$u/"));
  preg_match_all('~/wp-content/uploads/\d{4}/\d{2}/CCCC-(\d+)-(\d+)\.jpe?g~i', $html, $m, PREG_SET_ORDER);
  if (!$m) refus('Aucune photo trouvée pour cette voiture.', 404);
  $l = [];
  foreach ($m as $x) if ($x[1] === $m[0][1]) $l[$x[0]] = (int) $x[2];   // même voiture uniquement
  $racine = __DIR__ . '/galerie'; $dir = "$racine/$u";
  if (!is_dir($dir)) mkdir($dir, 0755, true);
  $noms = [];
  foreach (array_slice(array_keys($l), 0, 40) as $chemin) {
    $nom = strtolower(preg_replace('/\.jpe?g$/i', '', basename($chemin))) . '.jpg';
    if (!is_file("$dir/$nom")) {
      try { $src = telecharger($site . $chemin); } catch (RuntimeException) { continue; }
      $t = @getimagesizefromstring($src); if (!$t || $t[0] * $t[1] > 40000000) continue;
      $i = @imagecreatefromstring($src); if (!$i) continue;
      if (imagesx($i) > 1440) $i = imagescale($i, 1440);
      $i = lumiere($i); imageinterlace($i, true); imagejpeg($i, "$dir/$nom", 84); imagedestroy($i);
    }
    $noms[] = $nom;
  }
  $f = fopen("$racine/index.json", 'c+'); flock($f, LOCK_EX);
  $j = json_decode(stream_get_contents($f) ?: '{}', true) ?: []; $j[$u] = $noms;
  ftruncate($f, 0); rewind($f); fwrite($f, json_encode($j)); fclose($f);
  return count($noms);
}

function propre($v, int $n = 0) {
  if (is_array($v)) { if ($n > 5) return null; $r = []; foreach (array_slice($v, 0, 300, true) as $k => $x) $r[is_int($k) ? $k : ligne($k, 130)] = propre($x, $n + 1); return $r; }
  return is_string($v) ? bloc($v, 2000) : (is_scalar($v) ? $v : null);
}
function ranger(string $k, string $id, array $v, int $max): void {
  $j = json_encode(propre($v), JSON_UNESCAPED_UNICODE);
  if ($j === false || strlen($j) > $max) refus('C\'est trop long pour être enregistré.');
  q('INSERT INTO prive VALUES(?,?,?,?) ON CONFLICT(k,id) DO UPDATE SET v=excluded.v, date=excluded.date', [$k, $id, $j, gmdate('Y-m-d\TH:i:s\Z')]);
}
function seance(): void {
  $https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
  session_name('starkar');
  session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Strict']);
  session_start(['use_strict_mode' => 1]);
}
function garage(): void {
  global $cfg;
  seance();
  // Changer le mot de passe ferme toutes les séances ouvertes
  if (!hash_equals(hash('sha256', 'v1' . $cfg['mot_de_passe']), $_SESSION['ok'] ?? '') || strlen($cfg['mot_de_passe']) < 12) refus('Entrez le mot de passe du garage.', 401);
}

try {
  $a = $_GET['a'] ?? '';

  // Lien de désinscription reçu par email
  if ($a === 'stop') {
    $j = is_string($_GET['j'] ?? null) ? $_GET['j'] : '';
    $fait = false;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') { q('DELETE FROM inscrits WHERE jeton=?', [$j]); $fait = true; }
    header('Content-Type: text/html; charset=utf-8'); header('Referrer-Policy: no-referrer');
    echo '<!DOCTYPE html><html lang="fr"><meta name="viewport" content="width=device-width"><meta name="robots" content="noindex"><title>Désinscription</title><body style="font:18px/1.5 sans-serif;max-width:32em;margin:12vh auto;padding:0 20px"><h1>' . ($fait ? 'C\'est fait' : 'Se désinscrire') . '</h1>' . ($fait ? '<p>Vous ne recevrez plus nos annonces.</p>' : '<p>Ne plus recevoir les arrivages de Starkar Motor ?</p><form method="post"><button style="font:inherit;padding:12px 24px">Me désinscrire</button></form>');
    exit;
  }

  if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SERVER['HTTP_X_STARKAR'] ?? '') !== '1') refus('Demande refusée.', 405);
  // Photo d'une voiture ajoutée par Thomas : redessinée par le serveur, jamais enregistrée telle quelle
  if ($a === 'televerser') {
    garage(); set_time_limit(120); $u = is_string($_GET['u'] ?? null) ? $_GET['u'] : '';
    if (!preg_match('/^[a-z0-9-]{3,120}$/', $u)) refus('Voiture inconnue.');
    if (!function_exists('imagecreatefromstring')) refus('L\'extension GD de PHP manque sur l\'hébergement. Demandez son activation.', 500);
    $src = file_get_contents('php://input', false, null, 0, 12000001) ?: '';
    $t = strlen($src) <= 12000000 ? @getimagesizefromstring($src) : false;
    $i = $t && $t[0] * $t[1] <= 40000000 ? @imagecreatefromstring($src) : false;
    if (!$i) refus('Cette photo est illisible ou trop lourde.');
    $dir = __DIR__ . "/galerie/ajouts/$u"; if (!is_dir($dir)) mkdir($dir, 0755, true);
    if (count(glob("$dir/*.jpg") ?: []) >= 20) refus('20 photos au maximum par voiture.');
    if (imagesx($i) > 1440) $i = imagescale($i, 1440);
    $i = lumiere($i); imageinterlace($i, true); $nom = bin2hex(random_bytes(6)) . '.jpg';
    if (!imagejpeg($i, "$dir/$nom", 84)) refus('La photo n\'a pas pu être enregistrée.', 500);
    sortie(['photo' => "galerie/ajouts/$u/$nom"]);
  }
  $d = json_decode(file_get_contents('php://input', false, null, 0, 262144) ?: '', true);
  if (!is_array($d)) refus('Demande illisible.');

  switch ($a) {
    case 'ping': // garage : dit au site s'il peut afficher le lien de l'espace. Aucun cookie n'est créé pour un simple visiteur.
      if (isset($_COOKIE['starkar'])) seance();
      sortie(['ok' => 1, 'garage' => strlen($cfg['mot_de_passe']) >= 12 && hash_equals(hash('sha256', 'v1' . $cfg['mot_de_passe']), $_SESSION['ok'] ?? '')]);

    case 'demande':
      if (ligne($d['site'] ?? '', 50) !== '') sortie(['ok' => 1]);   // champ piège, rempli par les robots
      $m = email($d['email'] ?? ''); $nom = ligne($d['nom'] ?? '', 100); $sujet = ligne($d['sujet'] ?? '', 80);
      $tel = ligne($d['tel'] ?? '', 30); $texte = bloc($d['texte'] ?? '', 5000);
      if ($nom === '' || $sujet === '') refus('Indiquez votre nom et votre besoin.');
      limite_ip('envoi', PAR_HEURE, 3600);
      q('DELETE FROM demandes WHERE date < ?', [gmdate('c', strtotime(CONSERVATION))]);
      q("DELETE FROM prive WHERE k='dossier' AND date < ?", [gmdate('c', strtotime(CONSERVATION))]);
      q("DELETE FROM prive WHERE k='suivi' AND id NOT IN (SELECT id FROM demandes)");
      q('INSERT INTO demandes(id,date,sujet,nom,email,tel,texte,voiture,accord) VALUES(?,?,?,?,?,?,?,?,?)', [bin2hex(random_bytes(12)), gmdate('Y-m-d\TH:i:s\Z'), $sujet, $nom, $m, $tel, $texte, ligne($d['voiture'] ?? '', 130), ($d['accord'] ?? false) === true ? '1' : '']);
      envoyer($cfg['email'], "Nouvelle demande : $sujet", "$nom\n$m\n$tel\n\n$texte\n\nRépondre depuis le site : {$cfg['site']}/#espace", $m);
      envoyer($m, 'Votre demande chez Starkar Motor', "Bonjour,\n\nVotre demande « $sujet » est bien arrivée au garage. Thomas vous répondra à cette adresse.\n\nStarkar Motor\n206 rue d'Irlande, 84100 Orange\n06 84 53 17 06\n\nVous n'avez rien demandé ? Ignorez ce message.");
      sortie(['ok' => 1]);

    case 'inscription':
      $m = email($d['email'] ?? ''); limite_ip('envoi', PAR_HEURE, 3600);
      $choix = array_values(array_filter(array_map(fn($x) => ligne($x, 40), array_slice(is_array($d['choix'] ?? null) ? $d['choix'] : [], 0, 10)))) ?: ['Tout'];
      q('INSERT INTO inscrits VALUES(?,?,?,?) ON CONFLICT(email) DO UPDATE SET choix=excluded.choix', [$m, json_encode($choix, JSON_UNESCAPED_UNICODE), gmdate('Y-m-d\TH:i:s\Z'), bin2hex(random_bytes(20))]);
      sortie(['ok' => 1]);

    case 'entrer':
      if (strlen($cfg['mot_de_passe']) < 12) refus('L\'espace n\'est pas encore activé : choisissez un mot de passe de 12 caractères ou plus dans config.php.', 403);
      limite_ip('entree', 5, 900, false);
      if (!is_string($d['mdp'] ?? null) || !hash_equals($cfg['mot_de_passe'], $d['mdp'])) { limite_ip('entree', 5, 900); refus('Mot de passe incorrect.', 403); }
      seance(); session_regenerate_id(true); $_SESSION['ok'] = hash('sha256', 'v1' . $cfg['mot_de_passe']);
      sortie(['ok' => 1]);

    case 'sortir': seance(); $_SESSION = []; session_destroy(); sortie(['ok' => 1]);

    case 'liste':
      garage(); $r = [];
      foreach (q('SELECT demande, date, texte FROM reponses ORDER BY id') as $x) $r[$x['demande']][] = ['date' => $x['date'], 'texte' => $x['texte']];
      sortie(['demandes' => array_map(fn($x) => $x + ['reponses' => $r[$x['id']] ?? []], q('SELECT * FROM demandes ORDER BY date DESC LIMIT 500')->fetchAll()),
        'inscrits' => array_map(fn($x) => ['choix' => json_decode($x['choix'], true)] + $x, q('SELECT email, choix, date FROM inscrits ORDER BY date DESC')->fetchAll()),
        'prive' => array_map(fn($x) => ['v' => json_decode($x['v'], true)] + $x, q("SELECT k, id, v FROM prive WHERE k<>'site'")->fetchAll())]);

    // Ce que Thomas change : visible par tous les visiteurs
    case 'vitrine': $v = q("SELECT v FROM prive WHERE k='site'")->fetchColumn(); sortie(['v' => $v ? json_decode($v, true) : null]);
    case 'site': garage(); if (!is_array($d['v'] ?? null)) refus('Données illisibles.'); ranger('site', 'site', $d['v'], 200000); sortie(['ok' => 1]);

    // Privé : suivi des demandes, dossiers et réglages Cardif
    case 'garde':
      garage(); $k = $d['k'] ?? ''; $id = $d['id'] ?? '';
      if (!in_array($k, ['suivi', 'dossier', 'reglages'], true) || !is_string($id) || !preg_match('/^[a-z0-9-]{1,40}$/', $id)) refus('Élément inconnu.');
      if (($d['v'] ?? null) === null) q('DELETE FROM prive WHERE k=? AND id=?', [$k, $id]);
      elseif (is_array($d['v'])) ranger($k, $id, $d['v'], 20000);
      else refus('Données illisibles.');
      sortie(['ok' => 1]);

    case 'conseiller':
      garage(); $lit = fn($k, $id) => json_decode(q('SELECT v FROM prive WHERE k=? AND id=?', [$k, $id])->fetchColumn() ?: '[]', true);
      $x = $lit('dossier', ligne($d['id'] ?? '', 40)); $r = $lit('reglages', 'cardif'); $texte = bloc($d['texte'] ?? '', 5000);
      if (!$x || $texte === '') refus('Dossier introuvable.', 404);
      if (empty($x['accord'])) refus('Il manque l\'accord du client.');
      if (!envoyer(email($r['conseiller'] ?? ''), ligne(($x['produit'] ?? 'Dossier') . ' : ' . ($x['nom'] ?? ''), 150), $texte)) refus('L\'email n\'est pas parti. Vérifiez les réglages d\'envoi dans config.php.', 502);
      sortie(['ok' => 1]);

    case 'repondre':
      garage(); $texte = bloc($d['texte'] ?? '', 5000);
      $x = q('SELECT * FROM demandes WHERE id=?', [ligne($d['id'] ?? '', 40)])->fetch();
      if (!$x || $texte === '') refus('Demande introuvable ou réponse vide.', 404);
      if (!envoyer($x['email'], 'Votre demande : ' . $x['sujet'], $texte . "\n\n---\nVotre message du " . date('d/m/Y', strtotime($x['date'])) . " :\n" . $x['texte'])) refus('L\'email n\'est pas parti. Vérifiez les réglages d\'envoi dans config.php.', 502);
      q('INSERT INTO reponses(demande,date,texte) VALUES(?,?,?)', [$x['id'], gmdate('Y-m-d\TH:i:s\Z'), $texte]);
      sortie(['ok' => 1]);

    case 'supprimer': garage(); $id = ligne($d['id'] ?? '', 40); q('DELETE FROM demandes WHERE id=?', [$id]); q("DELETE FROM prive WHERE k='suivi' AND id=?", [$id]); sortie(['ok' => 1]);

    case 'photos':
      garage(); set_time_limit(280);
      $u = is_string($d['u'] ?? null) ? $d['u'] : '';
      if (!preg_match('/^[a-z0-9-]{3,120}$/', $u)) refus('Voiture inconnue.');
      sortie(['nombre' => importer($u)]);

    case 'annonce':
      garage(); $o = ligne($d['objet'] ?? '', 120); $texte = bloc($d['texte'] ?? '', 5000); $n = 0;
      if ($o === '' || $texte === '') refus('Il manque l\'objet ou le message.');
      foreach (array_slice(is_array($d['emails'] ?? null) ? $d['emails'] : [], 0, 10) as $m) {
        $j = is_string($m) ? q('SELECT jeton FROM inscrits WHERE email=?', [$m])->fetchColumn() : false;
        if (!$j) continue;   // seuls les inscrits reçoivent les annonces
        $stop = "{$cfg['site']}/api.php?a=stop&j=$j";
        if (envoyer($m, $o, "$texte\n\n---\nStarkar Motor, 206 rue d'Irlande, 84100 Orange, 06 84 53 17 06\nNe plus recevoir ces annonces : $stop", '', $stop)) $n++;
      }
      sortie(['envoyes' => $n]);

    default: refus('Action inconnue.', 404);
  }
} catch (Throwable $x) { error_log('Starkar : ' . $x->getMessage()); refus('Problème technique. Appelez le 06 84 53 17 06.', 500); }
