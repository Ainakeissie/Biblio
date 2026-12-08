# A faire avant de commencer le projet
- composer install : pour installer les dépendances du projet (Flight, Twig, etc.)
- sqlite3 database/database.db < database/schema.sql : pour créer la base de données et les tables
- sqlite3 database/database.db < database/seed.sql : pour charger les livres d'essai
- php -S localhost:8000 : pour lancer le serveur web intégré de PHP