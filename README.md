# Starkar Motor

Site du garage Starkar Motor, 206 rue d'Irlande, 84100 Orange.

- Site public : voitures, prestations, éthanol E85, carte grise, demandes, inscriptions.
- Espace garage (`/#espace`, lien visible seulement par le garage connecté) : demandes et réponses, rendez-vous, voitures, passerelle Cardif, inscrits, photos.

## Deux façons de l'afficher

| | GitHub Pages | Hébergement PHP 8.1+ |
|---|---|---|
| Voitures, photos, calculateurs | oui | oui |
| Demandes enregistrées, emails | non (ouvre la messagerie du visiteur) | oui |
| Espace garage | non | oui |

Installation : voir `INSTALLATION.txt`. Copiez `config.exemple.php` en `config.php`, qui ne va jamais sur GitHub.

## Essayer sur son ordinateur

    cp config.exemple.php config.php   # puis choisir un mot de passe
    php -S 127.0.0.1:8000
