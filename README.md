# The ArtBox — Version DB + Design moderne (Enhanced)

Cette version permet d'ajouter des œuvres **sans modifier le code** grâce à une **base de données MySQL** et un **formulaire**.

## Pré-requis
- PHP 8+
- MySQL (ou MariaDB)
- Un serveur local (MAMP/WAMP/XAMPP/Laragon) ou `php -S`

## Installation
1. **Importer la base**
   - Ouvrez phpMyAdmin (ou MySQL CLI)
   - Importez le fichier `database.sql`
   - Une base `artbox` et une table `oeuvres` seront créées (avec quelques données de démo).

2. **Configurer l'accès MySQL**
   - Ouvrez `config.php`
   - Modifiez `db_user`, `db_pass`, etc. selon votre environnement

3. **Lancer le site**
   - Placez le projet dans votre dossier serveur (`htdocs`, `www`, etc.)
   - Ou lancez :
     ```bash
     php -S localhost:8000
     ```
   - Puis ouvrez : `http://localhost:8000`

## Fonctionnalités
- Liste des œuvres : `oeuvres.php`
- Détail d'une œuvre : `oeuvre.php?id=1`
- Ajout d'une œuvre : `ajouter.php` (POST -> `traitement.php`)

## Sécurité (bonnes pratiques)
- PDO + requêtes préparées
- Validation serveur
- `htmlspecialchars` sur les sorties HTML

## Nouveautés (bonus)
- Ajout d'image **au choix** : URL *ou* upload (stocké dans `uploads/`)
- Page **Admin** : `admin.php` (recherche + pagination + actions éditer/supprimer)
- Édition : `edit.php?id=...`
- Suppression : `delete.php?id=...`
- Galerie : recherche + pagination (`oeuvres.php?q=...&page=...`)

### Notes upload
- Vérifiez que le dossier `uploads/` est **accessible en écriture** par PHP.
- Taille max: 5MB, formats: jpg/png/webp/gif
