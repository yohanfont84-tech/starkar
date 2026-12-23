# Projet Starkar Motor

Site en français, sans framework ni étape de compilation : modifier les fichiers directement.

- `index.html` : pages (`data-v="…"`, une par adresse `#…`) et styles.
- `site.js` : tout le comportement. `srv()` détecte `api.php` ; sans lui, repli sur la base de l'aperçu Claude, puis sur un lien email.
- `stock.js` : stock de départ, galeries, correspondance des photos (`PRO`). Les changements de Thomas passent par l'espace garage et sont appliqués par `applique()`.
- `infos.js` : fiche technique et équipements des voitures de départ, repris de starkar.fr. Pour une voiture ajoutée par Thomas : champ `o`.
- `photos/m/` : versions 800 px des photos de couverture (`GRAND`) et des cases de l'accueil (`IMG`). En recréer une si une de ces photos change.
- `photos/v/` : miniatures 360 px, une par photo (`mini()`). En créer une pour chaque nouvelle photo.
- `photos/partage.jpg`, `photos/icone.png` : image de partage et icône de téléphone.
- `api.php` : serveur (SQLite dans `donnees/`, emails SMTP, photos avec GD).
- `config.php` : secrets, ignoré par git. Modèle : `config.exemple.php`.

Règles
- Ne jamais ajouter au dépôt `config.php`, `donnees/` ni `galerie/`.
- Voitures : photos d'origine seulement, ne jamais effacer un défaut. Plaques de tiers floutées.
- Cardif : pas d'API branchée. Le nom reste caché aux clients sans mentions légales. Jamais de RIB, revenus ou pièce d'identité.
- Lien « Espace garage » : caché aux visiteurs (`es-l`). Ne jamais mettre un mot de passe dans le code : sur GitHub Pages, tout est public.
- E85 : seul un boîtier homologué permet de changer la carte grise. Garder l'avertissement.
- E85 : boîtier posé en partenariat avec eFlexFuel (confirmé par l'utilisateur). Ne pas reprendre leurs slogans, chiffres ou photos sans leur accord.
- Carte grise (`CG`) et pièces de crédit (`CREDIT`) dans `site.js` : recopiées des feuilles du garage. Ne rien changer sans une nouvelle feuille.
- Garage fermé le dimanche et les jours fériés (`ferie()`, `ouvert()` dans `site.js`).
- « Retour » ramène à la page précédente, tout en haut.
- Texte simple. Contrôler en 1440 et 390 px de large.

Reste à faire
- But principal : relier **Cardiff VO** (logiciel de stock de Thomas, web.cardiff.fr, éditeur bee2link). À ne pas confondre avec Cardif, l'assureur. Une voiture entrée dans Cardiff VO doit arriver seule sur le site, photos traitées par `lumiere()` (`api.php`). L'ancien WordPress a WP All Import et recrée ses annonces automatiquement : retrouver le fichier ou l'adresse qu'il lit. Ne pas écrire la lecture du flux avant d'avoir un vrai export. Ne jamais mettre l'adresse ou les accès du flux dans le dépôt.
- Demander à Thomas si l'onglet « Cardif » (assureur) de l'espace garage lui sert. Ne pas le retirer sans son accord.
- Environ 480 photos à reprendre de starkar.fr (bouton d'import dans l'espace garage).
- Mentions légales : remplacer les `<em class="man">À compléter</em>` avec les réponses de l'utilisateur, sans rien inventer. Ne pas publier sur main avant. L'hébergeur affiché est réglé dans `site.js` (`heb`).
- L'ancien starkar.fr répond depuis o2switch (vu le 23/12/2026), même si OVH est cité : vérifier où installer.
