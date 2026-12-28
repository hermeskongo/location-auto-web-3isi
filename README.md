# Anfa Location

Site de location de véhicules à Casablanca (projet d'étude) : HTML, CSS, JavaScript, PHP, MySQL.

## Installation

```bash
mysql.server start
mysql -u root < sql/schema.sql
mysql -u root < sql/donnees.sql
php outils/creer-admin.php     # crée le compte administrateur
php -S localhost:8080
```

- Site : http://localhost:8080
- Espace agence : http://localhost:8080/connexion.php
