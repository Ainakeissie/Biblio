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
sqlite3 database/database.db < database/migration_sprint1.sql
php -S localhost:8000 -t public
```

La commande `schema.sql` crée la base `database/database.db` avec le schéma actuel. Les fichiers `migration_*.sql` conservent les étapes d'évolution du schéma pour les bases existantes ; ils s'appliquent manuellement, sans gestionnaire de migrations dédié.

Ouvrir ensuite [http://localhost:8000](http://localhost:8000).

## Données de démonstration (facultatif)

Pour charger les livres d'exemple, arrêter le serveur si nécessaire puis exécuter depuis la racine du projet :

```bash
sqlite3 database/database.db < database/seed.sql
```

Cette commande est à exécuter une seule fois sur une base vide. Pour recréer la base et rejouer le schéma depuis zéro :

```bash
rm database/database.db
sqlite3 database/database.db < database/schema.sql
```

Login et role de base (Admin et gestionnaire)
```
php database/creer_comptes_test.php
```
