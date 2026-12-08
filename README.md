# A faire avant de commencer le projet
- composer install : pour installer les dépendances du projet (Flight, Twig, etc.)
- sqlite3 database/database.db < database/schema.sql : pour créer la base de données et les tables
- php -S localhost:8000 : pour lancer le serveur web intégré de PHP
## Comptes de test
- Gestionnaire : gestionnaire@biblio.test / gestionnaire123
- Admin : admin@biblio.test / admin123

Commande :
- php database/creer_comptes_test.php
- sqlite3 database/database.db < database/seed.sql : pour charger les livres d'essai
- php -S localhost:8000 : pour lancer le serveur web intégré de PHP
