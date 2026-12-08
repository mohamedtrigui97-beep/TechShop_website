# MaBoutique – e-commerce PHP natif

## Installation
1. Importer `database/schema.sql` dans MySQL/MariaDB (phpMyAdmin ou `mysql -u root -p < database/schema.sql`).
2. Adapter `config/config.php` (identifiants BDD, BASE_URL).
3. Placer le dossier dans `htdocs` (XAMPP) ou lancer : `php -S localhost:8000`
4. Créer un compte via /register.php, puis le passer admin :
   `UPDATE users SET role='admin' WHERE email='votre@email.com';`

PHP 8.1+ requis.
