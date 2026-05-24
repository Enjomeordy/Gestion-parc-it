# Gestion Parc IT

Application de gestion du parc informatique pour administrateurs, équipe IT et employés.

## Préparation du dépôt Git

1. Installer Git si ce n'est pas déjà fait :
   - https://git-scm.com/downloads

2. Initialiser le dépôt dans le dossier du projet :
   ```powershell
   cd D:\xampp\htdocs\Projets\gestion_parc_it
   git init
   git remote add origin https://github.com/Enjomeordy/Gestion-parc-it.git
   git add .
   git commit -m "Initial commit"
   git branch -M main
   git push -u origin main
   ```

## Fichiers importants

- `index.php` : point d'entrée général du site
- `login.php` / `logout.php` : authentification
- `admin/`, `it/`, `employe/` : interfaces pour chaque rôle
- `config/database.php` : configuration de la base de données
- `includes/` : en-tête, pied de page, auth

## Notes

- Assure-toi que XAMPP est démarré et que la base de données MySQL est configurée.
- Le fichier SQL de base se trouve dans `gestion_parc_it.sql`.
