# Biblio

Application de gestion d'une bibliothèque avec PHP, FlightPHP et SQLite.

## Prérequis

- PHP avec l'extension PDO SQLite activée
- Composer
- La commande `sqlite3`

## Installation et lancement

Exécuter ces commandes depuis la racine du projet :

```bash
composer install
sqlite3 -bail database/database.db < database/migration_sprint1.sql
sqlite3 -bail database/database.db < database/migration_sprint2.sql
sqlite3 -bail database/database.db < database/migration_sprint3.sql
sqlite3 -bail database/database.db < database/migration_statut_vente.sql
php -S localhost:8000 -t public
```

Appliquer ces migrations dans cet ordre sur une base vide. Pour une base existante, n'exécuter que les migrations qu'elle n'a pas encore reçues.

Ouvrir ensuite [http://localhost:8000](http://localhost:8000).

## Données de démonstration (facultatif)

Pour charger les données d'exemple, créer d'abord les comptes de test, puis exécuter depuis la racine du projet :

```bash
php database/creer_comptes_test.php
sqlite3 -bail database/database.db < database/seed.sql
```

Créer les comptes et charger les seeds une seule fois, après les migrations.
