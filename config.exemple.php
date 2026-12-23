<?php
// RÉGLAGES DU GARAGE. À remplir une seule fois, puis ne plus toucher.
return [
  // Mot de passe de l'espace de Thomas : 12 caractères minimum. Tant qu'il est vide, l'espace reste fermé.
  'mot_de_passe' => '',

  // Adresse où Thomas est prévenu, et qui envoie les réponses
  'email' => 'contact@starkar.fr',
  'nom'   => 'Thomas, Starkar Motor',

  // Adresse du site, sans barre à la fin
  'site' => 'https://starkar.fr',

  // Site d'où copier les photos des voitures (bouton « Importer toutes les photos »)
  'ancien_site' => 'https://starkar.fr',

  // Envoi des emails.
  // Laissez 'serveur' vide pour utiliser la fonction d'envoi de l'hébergeur.
  // Conseillé : renseignez la boîte email du garage, les messages arrivent mieux.
  'smtp' => [
    'serveur'      => '',      // ex. ssl0.ovh.net
    'port'         => 465,     // 465 = connexion sécurisée
    'utilisateur'  => '',      // ex. contact@starkar.fr
    'mot_de_passe' => '',
  ],
];
