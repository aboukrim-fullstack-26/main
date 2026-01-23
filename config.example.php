<?php
/**
 * Copiez ce fichier en `config.php` puis renseignez vos identifiants MySQL.
 *
 * Pourquoi ?
 * - `config.php` contient des secrets (mot de passe) : on ne le versionne pas (voir .gitignore).
 * - `config.example.php` sert de modèle pour cloner le projet facilement.
 */
return [
  // Hôte MySQL (souvent 'localhost' avec XAMPP/WAMP/MAMP)
  'db_host' => 'localhost',

  // Nom de la base (ex: 'artbox')
  'db_name' => 'artbox',

  // Utilisateur MySQL (souvent 'root' en local)
  'db_user' => 'root',

  // Mot de passe MySQL (souvent vide en local)
  'db_pass' => '',

  // Encodage recommandé
  'db_charset' => 'utf8mb4',
];
