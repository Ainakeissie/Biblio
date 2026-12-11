# Sprint 1 - Gestion de bibliothèque
## Contexte
Application web de gestion d'une petite bibliothèque, en Flight PHP avec SQLite. Elle a quatre rôles : visiteur (non connecté), membre, gestionnaire (bibliothécaire) et admin. Le gestionnaire gère les livres, les membres les consultent. L'admin a tous les droits du gestionnaire et gère en plus les comptes et les rôles (la page de gestion des comptes viendra au sprint 2). Chaque livre a un seul exemplaire. Les emprunts viendront au sprint 2.

| Rôle | Valeur dans la base | Droits au sprint 1 |
|------|---------------------|--------------------|
| Visiteur | (aucun, non connecté) | Accueil, inscription, connexion, mot de passe oublié |
| Membre | membre | Visiteur + consulter la liste et les fiches des livres, modifier son profil |
| Gestionnaire | gestionnaire | Membre + ajouter, modifier, archiver, restaurer les livres, corbeille |
| Admin | admin | Gestionnaire + droits réservés aux comptes et aux rôles (sprint 2) |

## Règles communes
- Une branche par tâche principale. Personne ne code directement sur main.
- Messages de commit clairs, par exemple auth: ajouter la connexion.
- Après connexion : $_SESSION['user_id'] et $_SESSION['role'].
- Requêtes SQL toujours préparées avec PDO.
- Tout texte affiché passe par htmlspecialchars().
- Chaque formulaire est validé côté serveur et contient un jeton CSRF.
- Une tâche est cochée seulement après avoir été testée.
    
| Table | Colonnes |
|-------|--------------------|
| utilisateur | id, nom, email (unique), mot_de_passe, role (membre, gestionnaire ou admin), email_verifie_le, jeton, jeton_type, jeton_expire_le, nb_echecs, bloque_jusqua |
| livre | id, titre, auteur, categorie, isbn (unique), annee, description, archive_le |
| emprunt | id, utilisateur_id, livre_id, date_emprunt, date_retour_prevue, date_retour |

Pour créer la base : sqlite3 database/bibliotheque.db < database/schema.sql (paquet sqlite3).

Pour lancer l'application : php -S localhost:8000 -t public.

**Tâches d'Aina : base du projet et comptes**

A1. Créer le dépôt Git 
- [x] Créer l'espace partagé du code
    - [x] Sur GitHub, créer un dépôt privé nommé biblio
    - [x] Dans les paramètres du dépôt, inviter Karl comme collaborateur
    - [x] Copier le dépôt sur son ordinateur avec git clone
- [x] Préparer les premiers fichiers
    - [x] Créer README.md qui explique comment installer et lancer l'application
    - [x] Créer .gitignore, la liste des fichiers à ne pas partager : vendor/, *.db, *.log
    - [x] Enregistrer et envoyer ces fichiers (git add, git commit, git push)
    - [x] Écrire les instructions de création des tables dans database/schema.sql

A2. Préparer la base du projet
- [x] Installer Flight
    - [x] Dans le dossier du projet, lancer composer require flightphp/core
    - [x] Créer les dossiers app/config, app/controllers (actions), app/models (requêtes SQL), app/middlewares (contrôles d'accès), app/views (pages), database, public
- [x] Créer le point d'entrée de l'application
    - [x] Créer public/index.php, le fichier qui reçoit toutes les demandes
    - [x] Y charger Flight, démarrer la session, puis appeler Flight::start()
    - [x] Vérifier qu'une adresse comme /livres fonctionne sans écrire index.php dedans
- [x] Connecter l'application à la base SQLite
    - [x] Créer la connexion avec Flight::register() et PDO (l'outil PHP d'accès aux bases)
    - [x] Activer le contrôle des liens entre tables : PRAGMA foreign_keys = ON
- [x] Créer l'apparence commune 
    - [x] Un modèle de page avec en-tête, menu et zone de contenu
    - [x] Un menu différent pour visiteur, membre, gestionnaire et admin
    - [x] Une page d'accueil
    - [x] Une page « Page introuvable » (erreur 404) avec un lien vers l'accueil
- [x] Créer les outils réutilisés 
    - [x] Une fonction qui affiche un message de succès ou d'erreur une seule fois
    - [x] Une protection des formulaires (jeton CSRF) : un code secret caché, vérifié à la réception, qui bloque les envois venant d'un autre site

**Code à écrire (A2)**

```
// public/index.php
require __DIR__.'/../vendor/autoload.php';
session_start();
Flight::path(__DIR__.'/../app/controllers');
Flight::path(__DIR__.'/../app/models');
Flight::path(__DIR__.'/../app/middlewares');
Flight::set('flight.views.path', __DIR__.'/../app/views');
require __DIR__.'/../app/config/db.php';
require __DIR__.'/../app/config/helpers.php';
require __DIR__.'/../app/config/routes.php';
Flight::start();

// app/config/db.php
Flight::register('db', PDO::class, ['sqlite:'.__DIR__.'/../../database/bibliotheque.db'],
    function (PDO $db): void {
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->exec('PRAGMA foreign_keys = ON');
    });

// app/config/helpers.php
function e(?string $texte): string              // texte sans danger à afficher
function flash(string $type, string $message): void   // type : 'succes' ou 'erreur'
function lireFlash(): ?array                    // ['type','message'] puis efface
function csrfJeton(): string                    // jeton gardé en session
function csrfVerifier(?string $jeton): void     // arrête avec 403 si faux
function idConnecte(): ?int
function estGestionnaire(): bool                // vrai pour gestionnaire et admin
function estAdmin(): bool
function afficher(string $vue, array $donnees = []): void  // vue dans layout.php

// app/config/routes.php
Flight::route('GET /', fn() => afficher('accueil'));
Flight::map('notFound', function (): void { /* statut 404 + vue erreurs/404 */ });

// Vues : layout.php, accueil.php, erreurs/404.php
```

A3. Inscription et connexion, branche feature/auth
- [x] Créer l'inscription
    - [x] Formulaire : nom, e-mail, mot de passe, confirmation
    - [x] Refuser un e-mail déjà utilisé ou un mot de passe de moins de 8 caractères
    - [x] Enregistrer le mot de passe chiffré de façon irréversible avec password_hash()
    - [x] Donner toujours le rôle membre à un nouvel inscrit
- [x] Créer la connexion et la déconnexion
    - [x] Vérifier le mot de passe avec password_verify()
    - [x] Changer l'identifiant de session avec session_regenerate_id(true)
    - [x] Mémoriser user_id et role dans la session
    - [x] En cas d'erreur, afficher seulement « Identifiants incorrects »
    - [x] Après 5 essais ratés, bloquer le compte 15 minutes
    - [x] Déconnecter en vidant la session
- [x] Créer un compte gestionnaire et un compte admin pour les tests et noter leurs accès dans le README

**Code à écrire (A3)**

```
// app/models/Utilisateur.php
class Utilisateur {
    public int $id;
    public string $nom;
    public string $email;
    public string $mot_de_passe;       // résultat de password_hash()
    public string $role;               // 'membre', 'gestionnaire' ou 'admin'
    public ?string $email_verifie_le;
    public ?string $jeton;
    public ?string $jeton_type;        // 'verification' ou 'reinitialisation'
    public ?string $jeton_expire_le;
    public int $nb_echecs;             // 0 par défaut
    public ?string $bloque_jusqua;

    public static function trouver(PDO $db, int $id): ?Utilisateur
    public static function trouverParEmail(PDO $db, string $email): ?Utilisateur
    public static function creer(PDO $db, string $nom, string $email, string $motDePasse): int
    public static function enregistrerEchec(PDO $db, int $id): void   // bloque au 5e
    public static function reinitialiserEchecs(PDO $db, int $id): void
    public function estBloque(): bool
}

// app/controllers/AuthController.php
class AuthController {
    public static function formulaireInscription(): void  // GET  /inscription
    public static function inscrire(): void               // POST /inscription
    public static function formulaireConnexion(): void    // GET  /connexion
    public static function connecter(): void              // POST /connexion
    public static function deconnecter(): void            // POST /deconnexion
}

// Champs des formulaires : nom, email, mot_de_passe, confirmation, csrf
// Vues : auth/inscription.php, auth/connexion.php
// database/creer_comptes_test.php : crée les comptes gestionnaire et admin de test
```

A4. Protéger les pages 
- [x] Créer trois contrôles (middlewares), exécutés avant d'afficher une page
    - [x] AuthMiddleware : un visiteur non connecté est renvoyé vers la connexion
    - [x] GestionnaireMiddleware : un membre reçoit « Accès refusé » (erreur 403), le gestionnaire et l'admin passent
    - [x] AdminMiddleware : un membre ou un gestionnaire reçoit « Accès refusé » (erreur 403)
- [x] Les mettre en service
    - [x] Regrouper les pages à protéger avec Flight::group()
    - [x] Ajouter dans routes.php un exemple commenté de page réservée à l'admin (par exemple /admin/utilisateurs, prévue au sprint 2), envoyer sur main

**Code à écrire (A4)**

```
// app/middlewares/AuthMiddleware.php
class AuthMiddleware {
    public function before(array $params): void   // non connecté : /connexion puis exit
}

// app/middlewares/GestionnaireMiddleware.php
class GestionnaireMiddleware {
    public function before(array $params): void   // ni gestionnaire ni admin : Flight::halt(403, 'Accès refusé')
}

// app/middlewares/AdminMiddleware.php
class AdminMiddleware {
    public function before(array $params): void   // pas admin : Flight::halt(403, 'Accès refusé')
}

// Exemples dans routes.php
Flight::route('GET /livres/ajouter', [LivreController::class, 'formulaireAjout'])
    ->addMiddleware(GestionnaireMiddleware::class);
// Page réservée à l'admin (sprint 2) :
// Flight::route('GET /admin/utilisateurs', [...])->addMiddleware(AdminMiddleware::class);
```

A5. Vérification d'e-mail et mot de passe oublié 
- [x] Créer le lien à usage unique
    - [x] Générer un code impossible à deviner (jeton) avec random_bytes()
    - [x] Enregistrer son type (vérification ou mot de passe) et son heure d'expiration
    - [x] Écrire le lien dans un fichier de suivi (log) au lieu d'envoyer un vrai e-mail
- [x] Vérifier l'adresse e-mail
    - [x] À l'ouverture du lien, contrôler le jeton puis marquer l'e-mail comme vérifié
- [x] Gérer le mot de passe oublié
    - [x] Page où l'on saisit son e-mail, avec la même réponse qu'il existe ou non
    - [x] Page pour choisir le nouveau mot de passe
    - [x] Rendre le lien inutilisable après usage

**Code à écrire (A5)**

```
// Ajouter dans la classe Utilisateur
public static function creerJeton(PDO $db, int $id, string $type, int $dureeMinutes): string
public static function trouverParJeton(PDO $db, string $jeton, string $type): ?Utilisateur  // null si expiré
public static function marquerEmailVerifie(PDO $db, int $id): void      // efface le jeton
public static function changerMotDePasse(PDO $db, int $id, string $nouveau): void  // efface le jeton

// Ajouter dans AuthController
public static function verifierEmail(string $jeton): void           // GET  /verification/@jeton
public static function formulaireOubli(): void                      // GET  /mot-de-passe-oublie
public static function envoyerLien(): void                          // POST /mot-de-passe-oublie
public static function formulaireNouveau(string $jeton): void       // GET  /reinitialisation/@jeton
public static function reinitialiser(string $jeton): void           // POST /reinitialisation/@jeton

// Ajouter dans helpers.php
function ecrireLien(string $email, string $lien): void   // écrit dans emails.log

// Vues : auth/oubli.php, auth/nouveau_mot_de_passe.php
```

A6. Page profil (jeudi)
- [x] Modifier ses informations
    - [x] Afficher puis modifier le nom et l'e-mail
    - [x] Redemander la vérification si l'e-mail change
    - [x] Ne proposer aucun moyen de changer son rôle
- [x] Changer son mot de passe
    - [x] Demander l'ancien, le nouveau et la confirmation
**Code à écrire (A6)**

```
// Ajouter dans la classe Utilisateur
public static function modifierProfil(PDO $db, int $id, string $nom, string $email): void

// app/controllers/ProfilController.php (routes protégées par AuthMiddleware)
class ProfilController {
    public static function afficherProfil(): void       // GET  /profil
    public static function modifier(): void             // POST /profil
    public static function changerMotDePasse(): void    // POST /profil/mot-de-passe
}

// Champs : nom, email, ancien, nouveau, confirmation, csrf
// Vue : profil/index.php
```

**Tâches de Karl : livres**
Travailler dans la branche feature/livres (une copie de travail séparée). Tant que la connexion n'est pas prête, ajouter $_SESSION['role'] = 'gestionnaire'; pour faire semblant d'être gestionnaire. Retirer cette ligne avant la fusion.

K1. Préparer les livres 
- [x] Créer des livres d'essai
    - [x] Dans database/seed.sql, écrire au moins 30 livres de catégories différentes
    - [x] Charger ce fichier dans la base
- [x] Écrire les requêtes SQL dans app/models/Livre.php
    - [x] Lister et compter les livres
    - [x] Trouver un livre par son numéro (id)
    - [x] Ajouter et modifier un livre
    - [x] Archiver et restaurer un livre
    - [x] Utiliser des requêtes préparées : les valeurs saisies sont envoyées séparément du SQL
- [x] Créer LivreController.php, qui reçoit les demandes et choisit la page à afficher

**Code à écrire (K1)**

```
// app/models/Livre.php
class Livre {
    public int $id;
    public string $titre;
    public string $auteur;
    public ?string $categorie;
    public ?string $isbn;
    public ?int $annee;
    public ?string $description;
    public ?string $archive_le;      // null = livre visible

    // $filtres = ['recherche' => '...', 'categorie' => '...']
    public static function lister(PDO $db, array $filtres, string $tri = 'titre',
        string $sens = 'asc', int $page = 1, int $parPage = 10): array
    public static function compter(PDO $db, array $filtres): int
    public static function categories(PDO $db): array
    public static function trouver(PDO $db, int $id, bool $avecArchives = false): ?Livre
    public static function creer(PDO $db, array $donnees): int
    public static function modifier(PDO $db, int $id, array $donnees): void
    public static function isbnExiste(PDO $db, string $isbn, ?int $saufId = null): bool
    public static function archiver(PDO $db, int $id): void
    public static function restaurer(PDO $db, int $id): void
    public static function listerArchives(PDO $db): array
}
```

K2. Liste des livres, adresse /livres (mardi)
- [x] Afficher les livres
    - [x] Un tableau avec titre, auteur, catégorie et année
    - [x] Ne pas montrer les livres archivés
    - [x] Afficher « Aucun livre trouvé » quand il n'y a rien
- [x] Aider à trouver un livre
    - [x] Un champ de recherche par titre ou auteur
    - [x] Un menu déroulant pour filtrer par catégorie
    - [x] Un clic sur un titre de colonne pour trier (colonnes autorisées seulement)
- [x] Découper en pages (pagination)
    - [x] Charger 10 livres à la fois avec LIMIT et OFFSET
    - [x] Ajouter les boutons Précédent et Suivant
    - [x] Trier tous les livres, pas seulement la page affichée
    - [x] Garder recherche, filtre et page dans l'adresse du navigateur

**Code à écrire (K2)**

```
// app/controllers/LivreController.php
class LivreController {
    public static function liste(): void     // GET /livres
}

// Paramètres de l'adresse : recherche, categorie, tri, sens, page
// Tri autorisé : titre, auteur, categorie, annee ; sens : asc, desc
// Données envoyées à la vue : $livres, $categories, $filtres, $tri, $sens, $page, $nbPages
// Vue : livres/liste.php
```

K3. Fiche d'un livre, adresse /livres/@id

@id est remplacé par le numéro du livre, par exemple /livres/5.
- [x] Afficher la fiche
    - [x] Toutes les informations du livre
    - [x] Un lien « Retour à la liste » qui garde la recherche en cours
- [x] Gérer les cas interdits
    - [x] Livre inexistant ou archivé : page « Page introuvable »
    - [x] Boutons Modifier et Archiver visibles par le gestionnaire et l'admin seulement

**Code à écrire (K3)**

```
// Ajouter dans LivreController
public static function detail(string $id): void   // GET /livres/@id:[0-9]+
// Livre::trouver() renvoie null : Flight::notFound()
// Donnée envoyée à la vue : $livre
// Vue : livres/detail.php
```

K4. Ajouter et modifier un livre 
- [x] Créer le formulaire
    - [x] Champs : titre, auteur, catégorie, ISBN (code du livre), année, description
    - [x] En modification, préremplir les champs
    - [x] Boutons Enregistrer et Annuler
- [x] Contrôler la saisie sur le serveur, dans le code PHP
    - [x] Titre et auteur obligatoires
    - [x] Année plausible et ISBN non utilisé par un autre livre
    - [x] Afficher l'erreur sous le champ concerné sans effacer la saisie
- [x] Enregistrer proprement
    - [x] Après l'enregistrement, rediriger vers la fiche pour éviter un double envoi
    - [x] Afficher « Livre enregistré »

**Code à écrire (K4)**

```
// Ajouter dans LivreController (routes gestionnaire)
public static function formulaireAjout(): void          // GET  /livres/ajouter
public static function ajouter(): void                  // POST /livres/ajouter
public static function formulaireModif(string $id): void // GET  /livres/@id/modifier
public static function modifier(string $id): void       // POST /livres/@id/modifier
private static function lireSaisie(): array             // valeurs du formulaire
private static function valider(array $donnees, ?int $id = null): array  // ['champ' => 'erreur']

// Champs : titre, auteur, categorie, isbn, annee, description, csrf
// Données envoyées à la vue : $donnees, $erreurs
// Vue : livres/formulaire.php (ajout et modification)
```

K5. Archiver et restaurer

Archiver, c'est cacher un livre sans l'effacer de la base.
- [x] Archiver
    - [x] Demander une confirmation
    - [x] Envoyer la demande par un formulaire (POST), jamais par un simple lien
    - [x] Noter la date dans la colonne archive_le
- [x] Créer la corbeille
    - [x] Une page qui liste les livres archivés
    - [x] Un bouton Restaurer qui vide archive_le
    - [x] Un message de confirmation après chaque action
- [x] Réserver au gestionnaire et à l'admin l'ajout, la modification, l'archivage et la corbeille avec GestionnaireMiddleware

**Code à écrire (K5)**

```
// Ajouter dans LivreController (routes gestionnaire)
public static function archiver(string $id): void    // POST /livres/@id/archiver
public static function corbeille(): void             // GET  /livres/corbeille
public static function restaurer(string $id): void   // POST /livres/@id/restaurer

// Confirmation : onsubmit="return confirm('Archiver ce livre ?')"
// Vue : livres/corbeille.php
```

k6. Fusion et tests
[ ] fusion finale
[ ] tester les scénarios ci-dessous et corriger

| Scénario | Résultat attendu |
|---------|-----------------|
| Un visiteur ouvre une page protégée | Redirection vers la connexion |
| Un membre tape l'adresse d'ajout d'un livre | Accès refusé (403) |
| Une adresse inexistante est saisie | Page 404 |
| Un formulaire invalide est envoyé | Erreurs affichées, saisie conservée |
| Le gestionnaire archive puis restaure un livre | Le livre disparaît puis réapparaît |
| L'admin ajoute un livre | Autorisé (l'admin a aussi les droits du gestionnaire) |
| Un lien de réinitialisation est réutilisé | Lien refusé |

Le sprint est terminé quand ces sept scénarios passent sur main après un clone neuf.En cas de retard d'Aina, la vérification d'e-mail passe au sprint 2.

---

# Sprint 2 - Emprunts, catégories et administration
## Contexte
Le sprint 1 est terminé : comptes, rôles, livres (liste, fiche, formulaire, archivage, corbeille), profil, vérification d'e-mail et mot de passe oublié. Le sprint 2 ajoute le cœur du métier (les emprunts), ainsi que les catégories, la liste et la fiche des membres, la gestion des comptes et le tableau de bord. L'application reste en Flight PHP + SQLite, avec un seul exemplaire par livre.

| Rôle | Valeur dans la base | Droits au sprint 2 |
|------|---------------------|--------------------|
| Visiteur | (aucun, non connecté) | Consulter les livres (selon règles du sprint 1), inscription, connexion, mot de passe oublié |
| Membre | membre | Visiteur connecté + consulter les livres, voir ses propres emprunts, modifier son profil |
| Gestionnaire | gestionnaire | Membre + voir tous les emprunts, enregistrer un emprunt ou un retour, liste/fiche des membres, gérer les catégories, tableau de bord, gérer les livres |
| Admin | admin | Gestionnaire + gérer les comptes et les rôles |

## Règles communes
- Une branche par tâche principale. Personne ne code directement sur main.
- Messages de commit clairs, par exemple `emprunts: ajouter le retour d'un livre`.
- Requêtes SQL toujours préparées avec PDO. Tout texte affiché passe par `e()`. Chaque formulaire est validé côté serveur et contient un jeton CSRF.
- Le contrôle des droits se fait toujours sur le serveur, avec les middlewares : masquer un bouton ne suffit pas.
- L'identité du membre vient de la session, jamais d'un champ de formulaire ni de l'adresse, sauf pour le gestionnaire qui choisit le membre.
- Les statuts s'écrivent en texte, jamais seulement en couleur.
- Les dates s'affichent au format `jj/mm/aaaa` et s'enregistrent au format `2026-12-08 14:30:00`.
- Toute valeur chiffrée (8 caractères, 5 essais, 15 minutes, 10 par page, 14 jours) est appuyée par une source dans la note de recherche, sinon présentée comme un choix du binôme.
- Une tâche est cochée seulement après avoir été testée.

## Règles de gestion (emprunts)
- Un livre n'a qu'un seul exemplaire. Il ne peut être que dans un seul emprunt non rendu à la fois : la base l'impose avec un index unique partiel.
- Un emprunt contient un ou plusieurs livres. Chaque livre est rendu séparément.
- Seuls le gestionnaire et l'admin enregistrent un emprunt ou un retour. Le membre consulte seulement ses propres emprunts.
- Le statut d'un emprunt est calculé, jamais enregistré : `termine` si tous ses livres sont rendus ; sinon `en_retard` si la date de retour prévue est dépassée ; sinon `en_cours`.
- Un livre actuellement emprunté ne peut pas être archivé.
- La durée d'un emprunt est la constante `DUREE_EMPRUNT_JOURS` (proposée à 14). Cette valeur doit être appuyée par une source dans la note de recherche, sinon signalée comme un choix du binôme.
- Le rôle est mémorisé dans la session : un changement de rôle ne s'applique qu'à la prochaine connexion de la personne (point ouvert à signaler).
- Point ouvert : il n'y a pas de table client séparée de `utilisateur` (écart au cahier des charges) ; à justifier ou corriger dans la note.

## Base de données (migration sprint 2)
La migration modifie `schema.sql` : la faire ensemble, sur une seule branche. La table `emprunt` du sprint 1 est vide : on peut la recréer.

| Table | Colonnes |
|-------|----------|
| utilisateur | id, nom, email (unique), mot_de_passe, role (membre, gestionnaire ou admin), email_verifie_le, jeton, jeton_type, jeton_expire_le, nb_echecs, bloque_jusqua |
| categorie | id, nom (unique) |
| livre | id, titre, auteur, categorie_id (FK categorie), isbn (unique), annee, description, archive_le |
| emprunt | id, utilisateur_id (FK utilisateur), enregistre_par (FK utilisateur), date_emprunt, date_retour_prevue |
| ligne_emprunt | id, emprunt_id (FK emprunt), livre_id (FK livre), date_retour (NULL = non rendu) |

Contrainte clé : `CREATE UNIQUE INDEX uq_livre_emprunte ON ligne_emprunt(livre_id) WHERE date_retour IS NULL;`

**Migration (à faire ensemble, mardi)**
- [ ] Créer la branche `feature/migration-sprint2` depuis `main` à jour
- [ ] Sauvegarder la base : `cp database/bibliotheque.db database/avant_sprint2.db`
- [ ] Vérifier `sqlite3 --version` (>= 3.35) et que `emprunt` est vide
- [ ] Créer et appliquer `database/migration_sprint2.sql` (créer `categorie`, recréer `livre` avec `categorie_id`, recréer `emprunt`, créer `ligne_emprunt` + index unique partiel)
- [ ] Mettre à jour `database/schema.sql` pour qu'une base neuve soit identique à la base migrée
- [ ] Mettre à jour `database/seed.sql` (catégories puis livres avec `categorie_id`) et créer `database/seed_emprunts.sql` (au moins 5 emprunts, dont un terminé et un en retard)
- [ ] Commit `base: catégories, emprunts et lignes d'emprunt`, PR relue puis fusion dans `main` avant les autres branches

**Contenu de `database/migration_sprint2.sql` (référence)**
```sql
PRAGMA foreign_keys = ON;

CREATE TABLE categorie (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

INSERT OR IGNORE INTO categorie (nom)
SELECT DISTINCT categorie FROM livre WHERE categorie IS NOT NULL AND trim(categorie) <> '';

ALTER TABLE livre ADD COLUMN categorie_id INTEGER REFERENCES categorie(id);
UPDATE livre SET categorie_id = (SELECT c.id FROM categorie c WHERE c.nom = livre.categorie);
ALTER TABLE livre DROP COLUMN categorie;

DROP TABLE emprunt;
CREATE TABLE emprunt (
    id                 INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id     INTEGER NOT NULL REFERENCES utilisateur(id),
    enregistre_par     INTEGER NOT NULL REFERENCES utilisateur(id),
    date_emprunt       TEXT    NOT NULL DEFAULT (datetime('now', 'localtime')),
    date_retour_prevue TEXT    NOT NULL
);

CREATE TABLE ligne_emprunt (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    emprunt_id  INTEGER NOT NULL REFERENCES emprunt(id),
    livre_id    INTEGER NOT NULL REFERENCES livre(id),
    date_retour TEXT
);

CREATE UNIQUE INDEX uq_livre_emprunte ON ligne_emprunt(livre_id) WHERE date_retour IS NULL;
```

**Tâches d'Aina : menu, emprunts et comptes**

A1. Menu, constante et fonctions de date, branche `feature/menu-sprint2`
- [x] Créer la branche depuis `main` à jour
- [x] Ajouter dans `app/config/helpers.php`
    - [x] La constante `DUREE_EMPRUNT_JOURS` (valeur 14, à justifier dans la note)
    - [x] `formatDate()` : transforme `2026-12-08 14:30:00` en `08/12/2026` (renvoie `-` si vide)
    - [x] `libelleStatut()` : `en_cours` → « En cours », `en_retard` → « En retard », `termine` → « Terminé »
- [x] Compléter le menu dans `app/views/partials/menu.php`
    - [x] Toute personne connectée : « Mes emprunts » (`/mes-emprunts`)
    - [x] Gestionnaire et admin : « Emprunts », « Nouvel emprunt », « Membres », « Catégories », « Tableau de bord »
    - [x] Admin seulement : « Comptes » (`/admin/utilisateurs`)
- [x] Commit `menu: liens du sprint 2`, PR relue par Karl, fusion mardi

**Code à écrire (A1)**
```
// app/config/helpers.php (à ajouter)
const DUREE_EMPRUNT_JOURS = 14;                      // à justifier par une source
function formatDate(?string $date): string           // '2026-12-08 14:30:00' -> '08/12/2026'
function libelleStatut(string $statut): string       // 'en_retard' -> 'En retard'
```

A2. Modèle Emprunt, branche `feature/emprunts`
- [ ] Créer la branche depuis `main` à jour (après fusion migration)
- [x] Créer les fichiers : `app/models/Emprunt.php`, `app/controllers/EmpruntController.php`, `app/views/emprunts/nouveau.php`, `app/views/emprunts/fiche.php`
- [x] Écrire `creer()`
    - [x] Transaction : insérer l'emprunt, récupérer l'id, insérer les lignes dans `ligne_emprunt`
    - [x] `commit()` en cas de succès ; `rollBack()` + `RuntimeException('Un livre n est plus disponible')` si un livre est déjà emprunté
- [x] Écrire `trouver()`, `lignes()` (jointure sur livre, une seule requête, pas de N+1) et `ligneAppartient()`
- [x] Écrire `retourner()` : `UPDATE ligne_emprunt SET date_retour = ? WHERE id = ? AND date_retour IS NULL`
- [x] Écrire `livresDisponibles()` : non archivés, sans ligne non rendue, recherche facultative (titre/auteur), triés par titre
- [x] Écrire `livreEstEmprunte()` et `historiqueLivre()`
- [x] Écrire `lister()` et `compter()` (filtres membre/statut, jointures, statut calculé)

**Code à écrire (A2)**
```
// app/models/Emprunt.php
class Emprunt {
    public int $id;
    public int $utilisateur_id;
    public int $enregistre_par;
    public string $date_emprunt;
    public string $date_retour_prevue;
    public ?string $nom_membre = null;   // jointure
    public ?string $statut = null;        // en_cours | en_retard | termine

    // $livreIds = [3, 7, 12]
    public static function creer(PDO $db, int $utilisateurId, int $enregistrePar, array $livreIds, string $dateRetourPrevue): int
    public static function trouver(PDO $db, int $id): ?Emprunt
    public static function lignes(PDO $db, int $empruntId): array
    public static function ligneAppartient(PDO $db, int $ligneId, int $empruntId): bool
    public static function retourner(PDO $db, int $ligneId): void
    public static function livresDisponibles(PDO $db, string $recherche = ''): array
    public static function livreEstEmprunte(PDO $db, int $livreId): bool
    public static function historiqueLivre(PDO $db, int $livreId): array
    // $filtres = ['membre_id' => 5, 'statut' => 'en_retard']
    public static function lister(PDO $db, array $filtres = []): array
    public static function compter(PDO $db, array $filtres = []): int
}
```

A3. Enregistrer un emprunt, branche `feature/emprunts`
- [x] Ajouter `Utilisateur::listerMembres(PDO $db)` (id, nom, email, rôle membre, triés par nom)
- [x] Créer la vue `app/views/emprunts/nouveau.php`
    - [x] Formulaire POST `/emprunts` : liste déroulante `membre_id`, cases `livre_ids[]` (livres disponibles), champ date `date_retour_prevue` (défaut +14 jours), champ caché `csrf`
    - [x] Pré-sélection depuis l'adresse (`?membre=ID`, `?livre=ID`) et conservation de la saisie en cas d'erreur
    - [x] Erreurs sous chaque champ + message général
- [x] Écrire `EmpruntController::formulaireNouveau()` et `EmpruntController::enregistrer()`
    - [x] Vérifier CSRF, membre valide, au moins un livre, date valide et non passée
    - [x] Appeler `Emprunt::creer(...)` avec la date en fin de journée (`23:59:59`)
    - [x] Attraper `RuntimeException` (livre pris entre-temps) : message clair, réafficher la liste à jour
    - [x] Succès : flash + redirection vers `/emprunts/{id}`
- [x] Brancher les routes avec `GestionnaireMiddleware`
    - [x] `GET /emprunts/nouveau`
    - [x] `POST /emprunts` (déclarer `/emprunts/nouveau` avant `/emprunts/@id`)
- [ ] Tester : emprunt de 2 livres OK ; aucun livre coché = erreur ; double soumission simultanée refusée ; membre sur `/emprunts/nouveau` => 403

**Code à écrire (A3)**
```
// app/controllers/EmpruntController.php
class EmpruntController {
    public static function formulaireNouveau(): void       // GET  /emprunts/nouveau?membre=ID&livre=ID
    public static function enregistrer(): void             // POST /emprunts
    private static function valider(array $saisie): array  // ['champ' => 'message']
}

// Champs : membre_id, livre_ids[], date_retour_prevue, csrf
// Données envoyées à la vue : $membres, $livres, $saisie, $erreurs
// Vue : emprunts/nouveau.php

// app/models/Utilisateur.php (à ajouter)
public static function listerMembres(PDO $db): array   // id, nom, email des comptes de rôle membre
```

A4. Fiche d'un emprunt et retour d'un livre, branche `feature/emprunts`
- [x] Écrire `EmpruntController::detail(string $id)`
    - [x] `Flight::notFound()` si emprunt introuvable
    - [x] Si membre connecté et emprunt d'un autre : `Flight::notFound()` (ne rien révéler)
    - [x] Charger les lignes et afficher la vue
- [x] Écrire la vue `app/views/emprunts/fiche.php`
    - [x] En-tête : n° emprunt, membre (lien vers `/membres/ID` pour gestionnaire/admin), dates, statut en texte
    - [x] Tableau des lignes : titre (lien livre), auteur, retour (« Rendu le ... » ou « Non rendu »)
    - [x] Pour ligne non rendue (gestionnaire/admin seulement) : formulaire POST de retour avec CSRF + confirmation
    - [x] Lien retour vers `/emprunts` ou `/mes-emprunts` selon le rôle
- [x] Écrire `EmpruntController::retour(string $id, string $ligneId)`
    - [x] Vérifier CSRF et que la ligne appartient bien à l'emprunt
    - [x] Marquer le retour, flash succès, redirection vers la fiche
- [x] Brancher les routes
    - [x] `GET /emprunts/@id:[0-9]+` (AuthMiddleware)
    - [x] `POST /emprunts/@id:[0-9]+/lignes/@ligneId:[0-9]+/retour` (GestionnaireMiddleware)
- [ ] Tester : membre voit sa fiche sans bouton retour ; emprunt d'autrui => 404 ; retour rend le livre disponible ; tout rendu => statut « Terminé »

**Code à écrire (A4)**
```
// Ajouter dans EmpruntController
public static function detail(string $id): void                    // GET  /emprunts/@id:[0-9]+
public static function retour(string $id, string $ligneId): void   // POST /emprunts/@id:[0-9]+/lignes/@ligneId:[0-9]+/retour

// Données envoyées à la vue fiche : $emprunt, $lignes
// Vue : emprunts/fiche.php
```

A5. Gestion des comptes, branche `feature/comptes`
- [x] Créer la branche et les fichiers (`app/controllers/AdminController.php`, `app/views/admin/utilisateurs.php`)
- [x] Ajouter dans `app/models/Utilisateur.php`
    - [x] `lister(PDO $db, string $recherche = '')` : id, nom, email, role, email_verifie_le (jamais mot de passe/jetons), recherche LIKE, tri par nom
    - [x] `changerRole(PDO $db, int $id, string $role)`
    - [x] `compterAdmins(PDO $db)`
- [x] Créer la vue admin des utilisateurs
    - [x] Recherche (GET), tableau nom/e-mail/vérifié/rôle
    - [x] Formulaire POST changement de rôle (membre/gestionnaire/admin) + CSRF + confirmation, sauf sur sa propre ligne (« Vous »)
    - [x] Message « Aucun compte trouvé » si vide
- [x] Écrire `AdminController::liste()` et `AdminController::changerRole()`
    - [x] CSRF, rôle autorisé, refus d'auto-modification, compte existant, refus de retirer le dernier admin
    - [x] Flash succès : « Rôle modifié. Le changement sera effectif à la prochaine connexion de la personne. »
- [x] Brancher les routes avec `AdminMiddleware`
    - [x] `GET /admin/utilisateurs`
    - [x] `POST /admin/utilisateurs/@id:[0-9]+/role`
- [ ] Tester : gestionnaire => 403 ; admin change un rôle OK ; pas de formulaire sur sa propre ligne ; rôle inventé refusé

**Code à écrire (A5)**
```
// Ajouter dans la classe Utilisateur
public static function lister(PDO $db, string $recherche = ''): array
public static function changerRole(PDO $db, int $id, string $role): void
public static function compterAdmins(PDO $db): int

// app/controllers/AdminController.php (routes protégées par AdminMiddleware)
class AdminController {
    public static function liste(): void                  // GET  /admin/utilisateurs?recherche=
    public static function changerRole(string $id): void  // POST /admin/utilisateurs/@id:[0-9]+/role
}

// Champs : role, csrf
// Vue : admin/utilisateurs.php
```

**Tâches de Karl : catégories, disponibilité, listes, membres et tableau de bord**

K1. Catégories, branche `feature/categories`
- [x] Créer la branche (après fusion migration) et les fichiers (`app/models/Categorie.php`, `app/controllers/CategorieController.php`, `app/views/categories/liste.php`)
- [x] Écrire le modèle `Categorie`
    - [x] `lister()` : catégories avec nombre de livres non archivés (LEFT JOIN + COUNT), triées par nom
    - [x] `nomExiste()` : insensible à la casse
    - [x] `creer()` : INSERT et retour de l'id
- [x] Adapter `Livre` au passage `categorie` -> `categorie_id`
    - [x] `categorie_id` + `categorie_nom` (jointure), filtre/tri adaptés, `creer()`/`modifier()` enregistrent `categorie_id`
- [x] Adapter vues/contrôleur livres : liste déroulante catégorie dans le formulaire, affichage `categorie_nom`, filtre par `categorie_id`
- [x] Page `/categories` (GestionnaireMiddleware) : liste + formulaire d'ajout (nom obligatoire, doublon refusé, CSRF)
- [x] Tester : doublon refusé ; livre créé avec catégorie ; filtre liste OK ; membre sur `/categories` => 403

**Code à écrire (K1)**
```
// app/models/Categorie.php
class Categorie {
    public int $id;
    public string $nom;
    public int $nb_livres = 0;

    public static function lister(PDO $db): array
    public static function trouver(PDO $db, int $id): ?Categorie
    public static function nomExiste(PDO $db, string $nom): bool
    public static function creer(PDO $db, string $nom): int
}

// app/controllers/CategorieController.php
class CategorieController {
    public static function liste(): void    // GET  /categories
    public static function ajouter(): void  // POST /categories
}
```

K2. Disponibilité des livres et règle d'archivage, branche `feature/disponibilite`
- [x] Ajouter un indicateur de disponibilité sur la liste et la fiche livre (« Disponible » / « Emprunté », en texte)
- [x] Sur la fiche livre (gestionnaire/admin) : afficher l'historique des emprunts (lien vers fiche emprunt, membre, dates, statut)
- [x] Bloquer l'archivage d'un livre emprunté
    - [x] Dans `LivreController::archiver()`, vérifier `Emprunt::livreEstEmprunte()` avant d'archiver
    - [x] Si emprunté : flash erreur + redirection, pas d'archivage
- [x] Ajouter le bouton « Emprunter ce livre » (gestionnaire/admin) vers `/emprunts/nouveau?livre=ID` quand le livre est disponible
- [x] Tester : livre emprunté non archivable ; livre disponible archivable ; indicateur cohérent

**Code à écrire (K2)**
```
// Ajouter dans LivreController::archiver()
if (Emprunt::livreEstEmprunte(Flight::db(), (int) $id)) {
    flash('erreur', 'Ce livre est actuellement emprunté et ne peut pas être archivé.');
    Flight::redirect('/livres/' . (int) $id);
    return;
}

// Vue livres/detail.php : disponibilité + historique + lien "Emprunter ce livre"
```

K3. Listes d'emprunts, branche `feature/listes-emprunts`
- [x] Vue `emprunts/liste.php` (gestionnaire/admin) : tableau de tous les emprunts (n°, membre, date, retour prévu, statut texte)
    - [x] Filtres : membre, statut (en_cours / en_retard / termine)
    - [x] Lien vers la fiche de chaque emprunt
- [x] Vue « Mes emprunts » (membre connecté) : ses propres emprunts avec statut et lien fiche
- [x] Contrôleur/routes
    - [x] `GET /emprunts` (GestionnaireMiddleware)
    - [x] `GET /mes-emprunts` (AuthMiddleware)
- [x] Tester : gestionnaire voit tout ; membre ne voit que les siens ; filtres fonctionnent

**Code à écrire (K3)**
```
// Ajouter dans EmpruntController
public static function liste(): void        // GET /emprunts (gestionnaire/admin)
public static function mesEmprunts(): void  // GET /mes-emprunts (connecté)

// Vues : emprunts/liste.php, emprunts/mes_emprunts.php
```

K4. Membres, branche `feature/membres`
- [ ] Liste des membres (`/membres`, GestionnaireMiddleware)
    - [ ] Tableau : nom, e-mail, nombre d'emprunts en cours / total (requête préparée)
    - [ ] Recherche par nom ou e-mail
- [ ] Fiche membre (`/membres/@id`, GestionnaireMiddleware)
    - [ ] Infos du membre + historique de ses emprunts (lien fiche emprunt, statut)
    - [ ] Bouton « Enregistrer un emprunt » vers `/emprunts/nouveau?membre=ID`
- [ ] Tester : membre/visiteur => 403 ; recherche OK ; fiche affiche l'historique

**Code à écrire (K4)**
```
// app/controllers/MembreController.php
class MembreController {
    public static function liste(): void        // GET /membres?recherche=
    public static function detail(string $id): void // GET /membres/@id:[0-9]+
}

// Vues : membres/liste.php, membres/detail.php
```

K5. Tableau de bord, branche `feature/tableau-de-bord`
- [ ] Page `/tableau-de-bord` (GestionnaireMiddleware)
    - [ ] Indicateurs : nombre de livres, livres disponibles, livres empruntés, emprunts en cours, emprunts en retard, nombre de membres
    - [ ] Liste courte des emprunts en retard (membre, livre(s), date prévue) avec lien fiche
- [ ] Requêtes SQL simples et préparées (COUNT / filtres), pas de logique dupliquée
- [ ] Tester : chiffres cohérents avec les données ; page réservée gestionnaire/admin

**Code à écrire (K5)**
```
// app/controllers/TableauDeBordController.php
class TableauDeBordController {
    public static function index(): void   // GET /tableau-de-bord
}

// Vue : tableau_de_bord/index.php
```

**Fusion et tests (fin de sprint)**
- [ ] Fusion finale des branches dans `main` (après PR relues)
- [ ] Tester sur un clone neuf (`schema.sql` + seeds + comptes de test)

| Scénario | Résultat attendu |
|---------|-----------------|
| Un membre ouvre `/mes-emprunts` | Voit uniquement ses propres emprunts |
| Un membre ouvre la fiche d'un emprunt d'un autre | Page 404 (aucune fuite d'information) |
| Le gestionnaire enregistre un emprunt de 2 livres | Emprunt créé, les 2 livres deviennent indisponibles |
| Double soumission / deux onglets sur le même livre | Le second refusé, aucun doublon (index unique) |
| Retour partiel d'un emprunt | Seule la ligne rendue est marquée ; emprunt reste en cours |
| Tous les livres rendus | Statut calculé = « Terminé » |
| Emprunt en retard (date prévue dépassée, non rendu) | Statut calculé = « En retard » (texte visible) |
| Archiver un livre actuellement emprunté | Refus avec message d'erreur |
| Membre/visiteur accède à `/emprunts`, `/membres`, `/categories`, `/tableau-de-bord` | Accès refusé (403) |
| Gestionnaire accède à `/admin/utilisateurs` | Accès refusé (403) |
| L'admin change le rôle d'un membre | Rôle modifié ; effectif à la prochaine connexion |
| L'admin tente de changer son propre rôle / retirer le dernier admin | Refus |

# Sprint 3 - Ventes de livres

## Contexte
- Sprint 2 ajoute les emprunts. Sprint 3 ajoute la vente de livres (prix, stock, ventes, total recalculé), le chiffre d'affaires et les compléments du sprint 2.
- Échéance : 22 déc. 2026 à 18 h (dates proposées, à confirmer).
- Dans ce document, la base s'appelle `database/bibliotheque.db`. Si la vôtre s'appelle `database/database.db`, remplacez le nom partout.

## Correspondance cahier des charges
| Cahier des charges | Notre projet |
|---------|-----------------|
| Commande (Order) | Vente, en plus de l'emprunt du sprint 2 |
| Ligne de commande (OrderLine) | Ligne de vente : un livre, une quantité, un prix |
| Total recalculé | Total d'une vente : somme de `quantite * prix_unitaire` |

## Règles communes
- Les règles communes des sprints 1 et 2 s'appliquent toujours : branches, requêtes préparées, `e()`, jeton CSRF, droits vérifiés sur le serveur, statuts et messages écrits en texte.
- Les montants sont toujours des nombres entiers en ariary et s'affichent avec `formatPrix()`, par exemple `15 000 Ar`.
- Toute modification du stock se fait avec une requête qui vérifie le stock dans la même instruction (`... WHERE stock_vente >= ?`), jamais en lisant la valeur puis en la réécrivant.
- Les dates s'enregistrent au format `2026-12-16 14:30:00` et s'affichent au format `jj/mm/aaaa`.
- Une tâche est cochée seulement après avoir été testée.

## Règles de gestion (ventes)
- L'exemplaire de prêt (un seul par livre, sprint 2) et le stock de vente sont indépendants : vendre un livre ne change pas sa disponibilité au prêt, et le prêter ne change pas son stock de vente.
- Un livre est à vendre quand il n'est pas archivé, qu'il a un prix et que son stock de vente est supérieur à 0.
- Un livre vendu ne peut pas être rendu : une vente n'a ni date de retour ni bouton de retour, et elle ne s'ajoute jamais aux emprunts.
- Le prix est un nombre entier en ariary, sans décimales, pour éviter les erreurs d'arrondi.
- Le total d'une vente n'est jamais enregistré : il est recalculé à chaque affichage avec la somme de `quantite * prix_unitaire`.
- Chaque ligne de vente garde une copie du prix au moment de la vente : modifier ensuite le prix d'un livre ne change pas les anciennes ventes.
- Une vente est enregistrée en une seule transaction : si une ligne est refusée, aucune ligne n'est enregistrée et le stock reste intact. Le stock ne peut jamais devenir négatif.
- Seuls le gestionnaire et l'admin enregistrent une vente. Le membre consulte seulement ses propres achats.
- Archiver un livre qui a encore du stock de vente est permis : il disparaît alors de la liste des livres à vendre.
- Une vente ne peut pas être annulée dans ce sprint : à signaler comme point ouvert dans la note de recherche.

## Droits par rôle (ajouts)
Les droits des sprints 1 et 2 ne changent pas.

| Action | Visiteur | Membre | Gestionnaire | Admin |
|---------|-----------------|--------------------|--------------------|--------------------|
| Voir ses propres achats | non | oui | oui | oui |
| Voir toutes les ventes, enregistrer une vente | non | non | oui | oui |
| Modifier le prix et le stock de vente d'un livre | non | non | oui | oui |

## Décision à prendre ensemble (mercredi 16, avant de commencer)
- [ ] Nom de la colonne de suppression logique : garder `archive_le` (à justifier dans la note de recherche) ou la renommer `deleted_at` si l'enseignant l'exige
    - [ ] Pour renommer : `sqlite3 database/bibliotheque.db "ALTER TABLE livre RENAME COLUMN archive_le TO deleted_at;"` (SQLite 3.25 ou plus)
    - [ ] Puis remplacer `archive_le` par `deleted_at` dans `Livre.php`, les vues, `schema.sql` et `seed.sql`

## Base de données (migration sprint 3)
Le sprint 2 doit être fusionné dans `main` avant de commencer. La migration modifie `schema.sql` : faites-la ensemble, sur une seule branche.

**Migration (à faire ensemble, mercredi 16)**
- [ ] Créer la branche `feature/migration-sprint3` depuis `main` à jour
- [x] Sauvegarder la base : `cp database/bibliotheque.db database/avant_sprint3.db` (ignoré par Git grâce à `*.db`)
- [x] Vérifier que les colonnes n'existent pas encore : `sqlite3 database/bibliotheque.db "PRAGMA table_info(livre);"` ne doit pas afficher `prix`
- [x] Créer et appliquer `database/migration_sprint3.sql` (prix/stock_vente sur `livre`, tables `vente` et `ligne_vente`, index)
- [x] Vérifier : `.tables` affiche `vente` et `ligne_vente` ; `PRAGMA table_info(livre)` affiche `prix` et `stock_vente` ; `SELECT COUNT(*) FROM vente;` affiche `0`
- [x] Mettre à jour `database/schema.sql` pour qu'une base neuve soit identique à la base migrée (ajouter `prix`/`stock_vente` à `livre`, ajouter `vente` et `ligne_vente` + index)
- [x] Mettre à jour les données de démonstration
    - [x] Dans `database/seed.sql`, donner un prix et un `stock_vente` à au moins 10 livres, laisser les autres sans prix (pas à vendre), et mettre au moins un livre avec un prix et un stock à 0 (en rupture)
    - [x] Créer `database/seed_ventes.sql` : au moins 5 ventes de membres différents, dont une de 2 lignes ; retrouver les membres par e-mail et les livres par titre
    - [x] Dans ce fichier, réduire aussi le stock de vente des livres vendus (ou prévoir un stock plus grand), pour que le stock reste cohérent avec les ventes
    - [x] Ordre de chargement d'une base neuve : `schema.sql`, `seed.sql`, `creer_comptes_test.php`, `seed_emprunts.sql`, `seed_ventes.sql`
- [ ] Commit `base: prix, stock de vente et ventes`, PR relue puis fusion dans `main` avant les autres branches

Contenu de `database/migration_sprint3.sql` :
```sql
PRAGMA foreign_keys = ON;

-- 1. Prix et stock de vente des livres (prix en ariary, nombre entier)
ALTER TABLE livre ADD COLUMN prix INTEGER CHECK (prix IS NULL OR prix >= 0);
ALTER TABLE livre ADD COLUMN stock_vente INTEGER NOT NULL DEFAULT 0 CHECK (stock_vente >= 0);

-- 2. Ventes : une vente contient plusieurs lignes
CREATE TABLE vente (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL REFERENCES utilisateur(id),
    enregistre_par INTEGER NOT NULL REFERENCES utilisateur(id),
    date_vente     TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
);

CREATE TABLE ligne_vente (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    vente_id      INTEGER NOT NULL REFERENCES vente(id) ON DELETE CASCADE,
    livre_id      INTEGER NOT NULL REFERENCES livre(id),
    quantite      INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire INTEGER NOT NULL CHECK (prix_unitaire >= 0),
    UNIQUE (vente_id, livre_id)
);

-- Accélèrent « Mes achats » et le filtre par période
CREATE INDEX idx_vente_membre ON vente (utilisateur_id);
CREATE INDEX idx_vente_date ON vente (date_vente);
```

Les contraintes `CHECK` servent de garde-fou : même si le code se trompe, la base refuse un stock négatif, une quantité à zéro ou un prix négatif.

**Tables concernées après la migration**
| Table | Colonnes |
|---------|-----------------|
| `livre` | les colonnes du sprint 2, plus `prix` (entier en ariary, peut être vide) et `stock_vente` (entier, 0 par défaut) |
| `vente` | `id`, `utilisateur_id` (le membre qui achète), `enregistre_par` (le gestionnaire ou l'admin), `date_vente` |
| `ligne_vente` | `id`, `vente_id`, `livre_id`, `quantite`, `prix_unitaire` (copie du prix au moment de la vente) |

**Tâches d'Aina : menu, modèle Vente, enregistrer une vente, fiche, compléments**

Le fichier `Vente.php` (tâche A2) est le point de départ de Karl : ses fonctions et leurs arguments sont décrits dans le bloc « Code à écrire (A2) », pour que Karl puisse coder contre cette liste avant qu'elles soient écrites. Après chaque fusion dans `main`, mettre sa branche à jour avec `git pull origin main`.

A1. Menu et fonction d'affichage des prix (mercredi 16 matin), branche `feature/menu-sprint3`
- [ ] Créer la branche depuis `main` à jour
- [x] Ajouter `formatPrix()` dans `app/config/helpers.php`
    - [x] Renvoyer `-` quand le montant est vide
    - [x] Sinon renvoyer `number_format($montant, 0, ',', ' ').' Ar'` (ex. `15 000 Ar`)
- [x] Compléter le menu dans `app/views/partials/menu.php`
    - [x] Toute personne connectée : « Mes achats » vers `/mes-achats`
    - [x] Gestionnaire et admin : « Ventes » vers `/ventes` et « Nouvelle vente » vers `/ventes/nouvelle`
    - [ ] Ces pages n'existent pas encore : un clic affiche la page 404, c'est normal
- [ ] Commit `menu: ventes et formatPrix`, PR relue par Karl, fusion dans `main` mercredi matin (Karl a besoin de `formatPrix()`)

Code à écrire (A1)
```php
// app/config/helpers.php (à ajouter)
function formatPrix(?int $montant): string    // 15000 donne '15 000 Ar', null donne '-'
```

A2. Modèle Vente (mercredi 16), branche `feature/ventes`
- [ ] Créer la branche depuis `main` à jour (après fusion migration)
- [x] Créer les fichiers (`app/models/Vente.php`, `app/controllers/VenteController.php`, `app/views/ventes/nouvelle.php`, `app/views/ventes/fiche.php`)
- [x] Dans `Vente.php`, écrire la classe `Vente` avec ses attributs (voir code ci-dessous)
- [x] Écrire la fonction privée `construireFiltres()`
    - [x] Reçoit `$filtres` et renvoie la condition SQL (`WHERE ...`) et la liste des valeurs pour la requête préparée
    - [x] `recherche` : `(u.nom LIKE ? OR u.email LIKE ?)` ; `membre_id` : `v.utilisateur_id = ?`
    - [x] `du` : `v.date_vente >= ?` avec `$du.' 00:00:00'` ; `au` : `v.date_vente <= ?` avec `$au.' 23:59:59'`
    - [x] Utilisée par `lister()`, `compter()` et `totalSelection()` (mêmes filtres => totaux cohérents)
- [x] Écrire `creer()`
    - [x] Regrouper les lignes du même livre en additionnant les quantités ; refuser toute quantité non entière >= 1
    - [x] Démarrer une transaction (`$db->beginTransaction()`), soit tout enregistré soit rien
    - [x] Insérer la vente (`INSERT INTO vente ...`) puis récupérer son id (`lastInsertId()`)
    - [x] Pour chaque ligne, lire le prix : `SELECT prix FROM livre WHERE id = ? AND archive_le IS NULL AND prix IS NOT NULL` ; si introuvable => `rollBack()` + `RuntimeException('Livre non vendable')`
    - [x] Retirer la quantité du stock en une requête : `UPDATE livre SET stock_vente = stock_vente - ? WHERE id = ? AND stock_vente >= ?`
    - [x] Si `rowCount()` vaut 0 => stock insuffisant : `rollBack()` + `RuntimeException('Stock insuffisant')`
    - [x] Insérer la ligne avec le prix lu (copie du prix au moment de la vente)
    - [x] `commit()` et renvoyer le numéro de la vente
- [x] Écrire `trouver()` et `lignes()`
    - [x] `trouver()` renvoie la vente avec `membre_nom`, `nb_articles` et `total`, ou `null`
    - [x] `lignes()` renvoie les lignes avec titre/auteur du livre et `sous_total` (`quantite * prix_unitaire`), en une requête avec jointure sur `livre`
- [x] Écrire `livresAVendre()` : livres non archivés, avec prix non nul et `stock_vente > 0` ; recherche facultative titre/auteur (LIKE) ; triés par titre ; colonnes `id, titre, auteur, prix, stock_vente`
- [x] Écrire `lister()`, `compter()` et `totalSelection()`
    - [x] `lister()` : joindre `vente`, `utilisateur` (membre) et `ligne_vente`, `GROUP BY v.id`, `nb_articles = SUM(lv.quantite)`, `total = SUM(lv.quantite * lv.prix_unitaire)`
    - [x] Tri accepté : seulement `id`, `date_vente`, `membre_nom`, `total` ; sens `asc` ou `desc`
    - [x] Pagination avec `LIMIT` et `OFFSET`
    - [x] `compter()` : nombre de ventes correspondant aux filtres
    - [x] `totalSelection()` : `SELECT COALESCE(SUM(lv.quantite * lv.prix_unitaire), 0)` sur toutes les ventes correspondant aux filtres (pas seulement la page affichée)
- [x] Écrire `totauxPeriode()` pour le tableau de bord : renvoie `['nb_ventes' => n, 'nb_articles' => n, 'chiffre_affaires' => n]` entre `$du` et `$au`, avec 0 quand il n'y a aucune vente
- [ ] Tester sans interface avec un script `database/test_vente.php`
    - [ ] Vendre 2 exemplaires d'un livre : le stock diminue de 2
    - [ ] Vendre plus que le stock : exception et stock inchangé
    - [ ] Vendre un livre sans prix : exception
    - [ ] Changer le prix du livre : l'ancienne vente garde son total
    - [ ] `totalSelection()` = somme des `total` de toutes les pages de `lister()`
- [ ] Commit `ventes: modèle Vente`, PR relue par Karl, fusion dans `main` avant jeudi midi, puis prévenir Karl

Code à écrire (A2)
```php
// app/models/Vente.php
class Vente {
    public int $id;
    public int $utilisateur_id;        // le membre qui achète
    public int $enregistre_par;        // le gestionnaire ou l'admin qui a saisi
    public string $date_vente;
    // Remplis seulement par trouver() et lister() :
    public ?string $membre_nom = null;
    public ?int $nb_articles = null;   // somme des quantités
    public ?int $total = null;         // somme de quantite * prix_unitaire, en ariary

    // Écriture. $lignes = [['livre_id' => 3, 'quantite' => 2], ...]
    public static function creer(PDO $db, int $membreId, int $enregistrePar,
        array $lignes): int            // RuntimeException si livre non vendable ou stock insuffisant

    // Lecture d'une vente
    public static function trouver(PDO $db, int $id): ?Vente
    public static function lignes(PDO $db, int $venteId): array   // livre_id, titre, auteur, quantite, prix_unitaire, sous_total

    // Listes. $filtres = ['recherche' => '', 'membre_id' => null, 'du' => '', 'au' => '']
    public static function lister(PDO $db, array $filtres, string $tri = 'date_vente',
        string $sens = 'desc', int $page = 1, int $parPage = 10): array
    public static function compter(PDO $db, array $filtres): int
    public static function totalSelection(PDO $db, array $filtres): int
    private static function construireFiltres(array $filtres): array   // [$where, $valeurs]

    // Formulaire de vente et tableau de bord ($du et $au au format 'Y-m-d')
    public static function livresAVendre(PDO $db, string $recherche = ''): array
    public static function totauxPeriode(PDO $db, string $du, string $au): array
}
```

A3. Enregistrer une vente (jeudi 17), branche `feature/ventes`
- [x] Écrire la page `app/views/ventes/nouvelle.php`
    - [x] Titre « Nouvelle vente » et `<form method="post" action="/ventes">`
    - [x] Liste déroulante `membre_id` avec les membres (nom et e-mail), présélectionnée si `?membre=ID`
    - [x] Tableau des livres à vendre : titre, auteur, prix avec `formatPrix()`, stock disponible et champ nombre `quantites[ID]` (min 0, max = stock, valeur 0 par défaut, ou 1 si `?livre=ID`)
    - [x] Champ caché `csrf`, bouton « Enregistrer la vente » et lien « Annuler » vers `/ventes`
    - [x] Erreurs : `$erreurs['membre_id']`, `$erreurs['lignes']` (« Choisissez au moins un livre ») et `$erreurs['general']`
    - [x] Quand aucun livre n'est à vendre : message « Aucun livre à vendre pour le moment » à la place du tableau
- [x] Écrire `VenteController::formulaireNouvelle()`
    - [x] Lire `membre` et `livre` dans l'adresse et les convertir en entiers
    - [x] Appeler `Utilisateur::listerMembres` (sprint 2) et `Vente::livresAVendre`, puis afficher la vue
- [x] Écrire `VenteController::enregistrer()`
    - [x] Appeler `csrfVerifier(...)`
    - [x] Lire `membre_id` et le tableau `quantites` (id livre -> quantité)
    - [x] Ne garder que les quantités entières >= 1 ; ignorer 0/vides ; refuser texte ou nombre négatif
    - [x] Vérifier que le membre figure dans `Utilisateur::listerMembres`
    - [x] Vérifier qu'il reste au moins une ligne
    - [x] S'il y a des erreurs, réafficher le formulaire sans perdre la saisie
    - [x] Construire `$lignes` sous la forme `[['livre_id' => 3, 'quantite' => 2], ...]` et appeler `Vente::creer($db, $membreId, idConnecte(), $lignes)`
    - [x] Attraper `RuntimeException` : afficher « La vente est refusée : un livre n'est plus à vendre ou son stock est insuffisant. » et réafficher la liste à jour
    - [x] En cas de succès : `flash('succes', 'Vente enregistrée')`, puis `Flight::redirect('/ventes/'.$id)`
- [x] Brancher les routes dans `routes.php` avec `GestionnaireMiddleware`
    - [x] `GET /ventes/nouvelle` vers `formulaireNouvelle`
    - [x] `POST /ventes` vers `enregistrer`
    - [x] Déclarer `/ventes/nouvelle` avant `/ventes/@id`
- [ ] Tester : vente 2+1 exemplaires OK ; aucune quantité = erreur (membre conservé) ; deux onglets sur dernier exemplaire => second refusé, stock reste à 0 ; membre sur `/ventes/nouvelle` => 403
- [ ] Commit `ventes: enregistrer une vente`, push, PR

Code à écrire (A3)
```php
// app/controllers/VenteController.php
class VenteController {
    public static function formulaireNouvelle(): void       // GET  /ventes/nouvelle?membre=ID&livre=ID
    public static function enregistrer(): void              // POST /ventes
    public static function detail(string $id): void         // GET  /ventes/@id:[0-9]+  (tâche A4)
    private static function valider(array $saisie): array   // ['champ' => 'message']
}

// Champs : membre_id, quantites[ID_DU_LIVRE], csrf
// Données envoyées à la vue : $membres, $livres, $saisie, $erreurs
// Vue : ventes/nouvelle.php
```

A4. Fiche d'une vente (vendredi 18), branche `feature/ventes`
- [x] Écrire `VenteController::detail(string $id)`
    - [x] Appeler `Vente::trouver` ; si `null`, `Flight::notFound()`
    - [x] Si le rôle est membre et que `utilisateur_id` est différent de `idConnecte()`, appeler aussi `Flight::notFound()` (même réponse que vente inexistante)
    - [x] Charger `Vente::lignes` et envoyer `$vente` et `$lignes` à la vue
- [x] Écrire la vue `app/views/ventes/fiche.php`
    - [x] En-tête : « Vente n° », nom du membre, date au format `jj/mm/aaaa`
    - [x] Tableau des lignes : titre (lien vers `/livres/ID`), auteur, quantité, prix unitaire et sous-total, tous les montants avec `formatPrix()`
    - [x] Une dernière ligne « Total » avec `$vente->total`
    - [x] Aucun bouton de retour ni d'annulation : une vente ne se rend pas
    - [x] Lien « Retour à la liste » vers `/ventes` (gestionnaire/admin) ou `/mes-achats` (membre)
- [x] Brancher la route `GET /ventes/@id:[0-9]+` avec `AuthMiddleware`
- [ ] Tester : membre voit sa fiche (total = somme des sous-totaux) ; fiche d'un autre => « Page introuvable » ; `POST /ventes/1/retour` manuel => « Page introuvable » (route inexistante)
- [ ] Commit `ventes: fiche d'une vente`, push, fusion PR

A5. Compléments (lundi 21), branche `feature/complements`
- [x] Ajouter un indicateur de chargement et empêcher le double envoi
    - [x] Dans `app/views/layout.php`, juste avant `</body>`, ajouter le script donné plus bas
    - [x] Il désactive les boutons d'envoi et affiche « Enregistrement en cours… » dès qu'un formulaire est envoyé
    - [x] Il ne fait rien quand l'envoi est annulé (ex. `confirm()` refusé)
    - [x] À ne pas utiliser sur un formulaire dont le bouton envoie une valeur (attributs `name` et `value` sur le bouton) : cette valeur ne serait plus envoyée
- [x] Compléter la fiche d'un emprunt (sprint 2)
    - [x] Sous l'en-tête, afficher « N livre(s), dont M non rendu(s) »
    - [x] Calculer N avec `count($lignes)` et M avec le nombre de lignes dont `date_retour` est vide, sans requête supplémentaire
- [ ] Tester : double clic sur « Enregistrer » n'envoie qu'une fois ; si « Annuler » à une confirmation, le bouton reste utilisable ; fiche d'un emprunt de 3 livres dont 1 rendu affiche « 3 livres, dont 2 non rendus »
- [ ] Commit `compléments: chargement et résumé d'emprunt`, push, PR

Code à écrire (A5)
```html
<script>
document.addEventListener('submit', function (evenement) {
    if (evenement.defaultPrevented) { return; }   // envoi annulé (confirm refusé)
    var boutons = evenement.target.querySelectorAll('button[type=submit], input[type=submit]');
    boutons.forEach(function (bouton) {
        bouton.disabled = true;
        if (bouton.tagName === 'BUTTON') { bouton.textContent = 'Enregistrement en cours…'; }
    });
});
</script>
```

**Tâches de Karl : prix et stock, listes des ventes, tableau de bord, raccourcis**

Tant que le modèle `Vente` n'est pas fusionné dans `main` (jeudi midi), commencer par les parties qui n'en dépendent pas (vues, formulaires) et suivre la liste de fonctions du bloc « Code à écrire (A2) ». Après chaque fusion, mettre sa branche à jour avec `git pull origin main`.

K1. Prix et stock de vente des livres (mercredi 16), branche `feature/prix-stock`
- [ ] Créer la branche depuis `main` à jour (après fusion migration ; `formatPrix()` fusionnée mercredi matin)
- [ ] Adapter `app/models/Livre.php`
    - [ ] Ajouter `public ?int $prix = null;` (vide = pas à vendre) et `public int $stock_vente = 0;`
    - [ ] Dans `creer()` et `modifier()`, enregistrer `prix` (NULL quand vide) et `stock_vente`
    - [ ] Ajouter le filtre `a_vendre` dans `lister()` et `compter()` : quand il vaut 1, ajouter `AND l.prix IS NOT NULL AND l.stock_vente > 0`
    - [ ] Écrire `compterRuptures()` : nombre de livres non archivés qui ont un prix et dont `stock_vente` vaut 0
- [ ] Adapter le formulaire `livres/formulaire.php`
    - [ ] Champ `prix` (type number, min 0, pas de step) avec l'étiquette « Prix de vente (Ar), facultatif »
    - [ ] Champ `stock_vente` (type number, min 0, pas de step, valeur 0 par défaut) avec l'étiquette « Exemplaires à vendre »
    - [ ] En modification, préremplir les deux champs
- [ ] Contrôler la saisie dans `LivreController::valider()`
    - [ ] Le prix est vide ou un entier >= 0 (`filter_var($prix, FILTER_VALIDATE_INT)` : décimales/texte refusés)
    - [ ] Le stock de vente est un entier >= 0
    - [ ] Si le stock de vente est > 0, le prix est obligatoire : « Indiquez un prix pour vendre ce livre »
    - [ ] Afficher l'erreur sous le champ concerné, sans effacer la saisie
- [ ] Compléter la liste des livres
    - [ ] Ajouter les colonnes « Prix » (avec `formatPrix()`) et « En vente » (nombre d'exemplaires, ou `-` si pas de prix)
    - [ ] Ajouter la case « À vendre seulement » dans le formulaire de recherche ; sa valeur reste dans l'adresse avec la pagination
- [ ] Compléter la fiche d'un livre
    - [ ] Afficher le prix et « N exemplaires à vendre », ou « Pas en vente » quand il n'y a pas de prix
    - [ ] Pour gestionnaire et admin : bouton « Vendre ce livre » vers `/ventes/nouvelle?livre=ID`, visible seulement quand le livre a un prix et un stock > 0
- [ ] Tester : livre prix 15000 / stock 5 affiché ; prix `12,5` ou `abc` => erreur ; stock 3 sans prix => erreur « Indiquez un prix pour vendre ce livre » ; « À vendre seulement » masque les livres sans prix/stock
- [ ] Commit `livres: prix et stock de vente`, push, PR

Code à écrire (K1)
```php
// app/models/Livre.php (à ajouter)
public ?int $prix = null;          // en ariary ; null = livre pas à vendre
public int $stock_vente = 0;

public static function compterRuptures(PDO $db): int   // livres avec un prix et un stock de vente à 0

// Filtre à ajouter dans lister() et compter()
// $filtres['a_vendre'] = 1  donne  AND l.prix IS NOT NULL AND l.stock_vente > 0
```

K2. Listes des ventes (jeudi 17 et vendredi 18), branche `feature/listes-ventes`
- [ ] Créer la branche depuis `main` à jour (après fusion du modèle Vente jeudi midi) et créer les fichiers (`app/controllers/VenteListeController.php`, `app/views/ventes/liste.php`, `app/views/ventes/mes.php`)
- [ ] Écrire `VenteListeController::toutes()`, pour `GET /ventes`
    - [ ] Lire `recherche`, `du`, `au`, `tri`, `sens` et `page` dans l'adresse
    - [ ] N'accepter que les tris `id`, `date_vente`, `membre_nom`, `total` et les sens `asc`, `desc` ; page < 1 => 1
    - [ ] Valider `du` et `au` avec `DateTime::createFromFormat('Y-m-d', ...)` et vérifier que `du` n'est pas après `au` ; sinon afficher « Période invalide » et ignorer la période
    - [ ] Appeler `Vente::lister`, `Vente::compter` et `Vente::totalSelection` avec exactement les mêmes filtres, puis calculer le nombre de pages avec `ceil($total / $parPage)`
- [ ] Écrire la vue `app/views/ventes/liste.php`
    - [ ] Formulaire GET : recherche (nom ou e-mail du membre), dates `du`/`au`, bouton « Filtrer »
    - [ ] Tableau : numéro (lien fiche), membre, date, nombre d'articles et total avec `formatPrix()`
    - [ ] En-têtes de colonne cliquables pour trier (deuxième clic inverse le sens)
    - [ ] Boutons Précédent/Suivant conservant recherche, période et tri dans l'adresse
    - [ ] Sous le tableau : « Total de la sélection : » + `totalSelection` (toutes les pages)
    - [ ] Message « Aucune vente trouvée » quand vide, et bouton « Nouvelle vente » vers `/ventes/nouvelle`
- [ ] Écrire `VenteListeController::miennes()`, pour `GET /mes-achats`
    - [ ] Même logique, mais `membre_id` vaut toujours `idConnecte()` : ignorer tout `membre_id` présent dans l'adresse
    - [ ] Vue `ventes/mes.php` : sans colonne membre ni recherche ; « Total de mes achats : » avec `totalSelection` ; message « Vous n'avez aucun achat. » quand vide
- [ ] Brancher les routes dans `routes.php`
    - [ ] `GET /ventes` avec `GestionnaireMiddleware`
    - [ ] `GET /mes-achats` avec `AuthMiddleware`
- [ ] Tester : gestionnaire voit tout ; filtre période OK ; « Total de la sélection » = somme des totaux de toutes les pages ; membre sur `/ventes` => 403 ; `/mes-achats?membre_id=3` n'affiche que ses propres achats ; tri par total appliqué à toutes les ventes
- [ ] Commit `ventes: listes`, push, PR

Code à écrire (K2)
```php
// app/controllers/VenteListeController.php
class VenteListeController {
    public static function toutes(): void     // GET /ventes?recherche=&du=&au=&tri=&sens=&page=
    public static function miennes(): void    // GET /mes-achats?tri=&sens=&page=
}

// Données envoyées à la vue : $ventes, $filtres, $tri, $sens, $page, $nbPages, $total, $totalSelection, $erreur
// Vues : ventes/liste.php, ventes/mes.php
```

K3. Tableau de bord : chiffre d'affaires (lundi 21), branche `feature/tableau-ventes`
- [ ] Créer la branche depuis `main` à jour (quand le tableau de bord sprint 2 / K5 est fusionné ; sinon le faire d'abord, sans le graphique si le temps manque)
- [ ] Compléter `TableauDeBordController::afficher()`
    - [ ] Appeler `Vente::totauxPeriode($db, $du, $au)` avec la même période que le graphique
    - [ ] Appeler `Livre::compterRuptures($db)`
    - [ ] Ajouter à `$indicateurs` les valeurs `ventes`, `articles_vendus`, `chiffre_affaires` et `ruptures`
- [ ] Compléter la vue `tableau/index.php`
    - [ ] Quatre cartes : « Ventes sur la période », « Livres vendus », « Chiffre d'affaires » (avec `formatPrix()`) et « Livres en rupture de stock »
    - [ ] Quand il y a des ruptures : la phrase « N livre(s) à vendre sont en rupture de stock. »
    - [ ] Deux raccourcis : « Nouvelle vente » vers `/ventes/nouvelle` et « Voir les ventes de la période » vers `/ventes?du=...&au=...` avec les dates de la période
- [ ] Vérifier la cohérence des chiffres
    - [ ] « Chiffre d'affaires » = « Total de la sélection » de `/ventes` avec la même période
    - [ ] « Ventes sur la période » = nombre de ventes de cette même liste
- [ ] Tester : période sans vente affiche `0 Ar` et 0 vente ; livre avec prix et stock 0 => alerte rupture ; membre sur `/tableau-de-bord` => 403
- [ ] Commit `tableau de bord: ventes et ruptures`, push, PR

Code à écrire (K3)
```php
// TableauDeBordController::afficher() (à compléter)
// $indicateurs = [
//     'catalogue' => n, 'disponibles' => n, 'en_cours' => n, 'en_retard' => n, 'membres' => n,   // sprint 2
//     'ventes' => n, 'articles_vendus' => n, 'chiffre_affaires' => n, 'ruptures' => n           // sprint 3
// ];
```

K4. Achats d'un membre (lundi 21), branche `feature/achats-membre`
- [ ] Cette tâche ne concerne que la fiche d'un membre du sprint 2 (tâche K4). Si cette fiche n'existe pas, ne rien faire.
- [ ] Créer la branche depuis `main` à jour
- [ ] Compléter `MembreController::fiche(string $id)`
    - [ ] Charger les achats avec `Vente::lister($db, ['membre_id' => (int) $id], 'date_vente', 'desc', 1, 10)` et le total avec `Vente::compter`
    - [ ] Envoyer `$achats` et `$totalAchats` à la vue
- [ ] Compléter la vue `membres/fiche.php`
    - [ ] Tableau « Achats du membre » : numéro (lien fiche), date, nombre d'articles et total avec `formatPrix()`
    - [ ] Message « Aucun achat » quand il n'y en a pas
    - [ ] Bouton « Nouvelle vente pour ce membre » vers `/ventes/nouvelle?membre=ID`
- [ ] Tester : un membre qui a deux achats les voit dans sa fiche, et le bouton présélectionne ce membre dans le formulaire de vente
- [ ] Commit `membres: achats`, push, PR

**Reports du sprint 2 et mise à jour des livrables**

R1. Tâches du sprint 2 non terminées (lundi 21)
- [ ] Relire le document du sprint 2 et lister les tâches non cochées
- [ ] Reprendre d'abord celles que le cahier des charges demande : les emprunts (A2 à A4 et K3 du sprint 2) et les catégories (K1)
- [ ] Reprendre ensuite, si le temps le permet : la liste et la fiche des membres (K4), le graphique du tableau de bord (K5), puis la gestion des comptes (A5)
- [ ] Pour chaque tâche abandonnée, l'écrire dans la section « Points ouverts » de la note de recherche

L1. Schéma du modèle de données (ensemble, mercredi 16, après la migration)
- [ ] Mettre à jour le schéma du sprint 2 (FigJam ou dbdiagram.io)
    - [ ] Ajouter les colonnes `prix` et `stock_vente` à la table `livre`
    - [ ] Ajouter les tables `vente` et `ligne_vente`, avec leurs attributs, types, clés et contraintes (`CHECK`, `UNIQUE`)
    - [ ] Relier : un membre a plusieurs ventes ; une vente a plusieurs lignes ; chaque ligne concerne un livre
- [ ] Exporter l'image à nouveau dans `docs/schema-donnees.png` (en remplaçant l'ancienne), puis `git add docs`

L2. Maquettes dans Figma (Aina, jeudi 17 et vendredi 18)
- [ ] Dessiner les nouveaux écrans : Nouvelle vente, Fiche d'une vente, Liste des ventes, Mes achats
- [ ] Mettre à jour le formulaire d'un livre (prix et exemplaires à vendre) et le tableau de bord (chiffre d'affaires, ventes, ruptures)
- [ ] Pour chaque nouvel écran, dessiner les états : normal, liste vide, erreur (stock insuffisant), message de succès et chargement (bouton « Enregistrement en cours… » désactivé)
- [ ] Mettre à jour le menu de chaque rôle avec « Mes achats », « Ventes » et « Nouvelle vente »

L3. Note de recherche (lundi 21)

Même règle que pour les autres pistes : 3 à 5 lignes et au moins une source fiable par piste. Ces pistes ne viennent pas du cahier des charges : elles justifient les choix techniques de la vente.

| Sujet | Question | Responsable |
|---------|-----------------|--------------------|
| Montants | Pourquoi enregistrer les montants en nombres entiers plutôt qu'en nombres décimaux ? | Aina |
| Transaction | Qu'est-ce qu'une transaction, et pourquoi enregistrer une vente en une seule ? | Aina |
| Stock | Comment éviter que deux ventes en même temps fassent passer le stock sous zéro ? | Aina |
| Total | Pourquoi recalculer le total plutôt que l'enregistrer ? Pourquoi copier le prix dans la ligne de vente ? | Karl |
| Tableau de bord | Quels indicateurs pour les ventes (chiffre d'affaires, ruptures de stock) ? | Karl |

- [ ] Ajouter ces cinq pistes dans `docs/note-de-recherche.md`, avec leur réponse et leur source
- [ ] Compléter la piste « double envoi » de la section Formulaire avec la solution de la tâche A5 (bouton désactivé à l'envoi)
- [ ] Compléter la piste « suppression logique ou définitive » : garder `archive_le` ou passer à `deleted_at`, et pourquoi
- [ ] Compléter la section « Points ouverts »
    - [ ] Une vente ne peut pas être annulée
    - [ ] Un livre archivé qui a encore du stock de vente disparaît de la vente sans que le stock soit remis à zéro
    - [ ] Les prix sont en ariary, sans décimales
    - [ ] Le prêt et la vente d'un même livre sont indépendants (un exemplaire de prêt, un stock de vente)

L4. README (Aina, lundi 21)
- [ ] Mettre à jour `README.md`
    - [ ] L'ordre de chargement d'une base neuve : `schema.sql`, `seed.sql`, `creer_comptes_test.php`, `seed_emprunts.sql`, `seed_ventes.sql`
    - [ ] Les comptes de test (un par rôle)
    - [ ] Le tableau des droits mis à jour, avec les lignes de la vente
    - [ ] Une phrase sur chaque module : prêt (emprunts) et vente
    - [ ] Les liens vers le schéma, les maquettes et la note de recherche
- [ ] Tester le README : un nouveau dossier `git clone` doit permettre de lancer l'application en suivant seulement ces étapes

**Planning (proposé)**

| Jour | Aina | Karl | Ensemble |
|---------|-----------------|--------------------|--------------------|
| Mercredi 16 | A1 menu (le matin), début de A2 modèle Vente | K1 prix et stock des livres | Décision sur la colonne de suppression, migration SQL, schéma (L1) |
| Jeudi 17 | Fin de A2 (fusion avant midi), A3 enregistrer une vente, début de L2 | Début de K2 (vues), puis suite de K2 après la fusion du modèle | Fusion intermédiaire le soir |
| Vendredi 18 | A4 fiche d'une vente, suite de L2 maquettes | Fin de K2 listes des ventes | Première fusion complète le soir |
| Lundi 21 | A5 compléments, L4 README, L3 note de recherche | K3 tableau de bord, K4 achats d'un membre, L3 note de recherche | R1 reports du sprint 2, tests croisés sur un clone neuf |
| Mardi 22 | Fusion finale et répétition de la démonstration | Fusion finale et répétition de la démonstration | Deadline à 18 h |

**Fusion et tests (fin de sprint)**
- [ ] Chaque soir : pousser sa branche et dire à l'autre ce qui est fini ou bloqué
- [ ] Jeudi midi : fusion du modèle Vente (A2) dans `main`, relue par Karl
- [ ] Vendredi soir : toutes les branches sont fusionnées dans `main`, chaque fusion relue par l'autre
- [ ] Lundi soir : faire un `git clone` neuf dans un autre dossier, suivre le README pour créer la base et lancer l'application, puis relancer tous les scénarios
- [ ] Mardi : corriger ce qui a échoué, puis répéter la démonstration
- [ ] Fusion finale des branches dans `main` (après PR relues)
- [ ] Tester sur un clone neuf (`schema.sql` + seeds + comptes de test)

| Scénario | Résultat attendu |
|---------|-----------------|
| 1. Un visiteur ouvre `/ventes` | Redirection vers la connexion |
| 2. Un membre ouvre `/ventes` ou `/ventes/nouvelle` | Page 403 « Accès refusé » |
| 3. Un membre ouvre la fiche d'une vente qui n'est pas la sienne | Page « Page introuvable » |
| 4. Un membre ouvre `/mes-achats?membre_id=3` | Seuls ses propres achats s'affichent |
| 5. Le gestionnaire vend 2 exemplaires d'un livre (stock 5) et 1 exemplaire d'un autre à un membre | Message de succès ; le stock du premier passe à 3 ; la fiche affiche les sous-totaux et un total égal à leur somme |
| 6. Dans les outils du navigateur, mettre une quantité supérieure au stock, puis envoyer le formulaire | Vente refusée avec un message ; le stock est inchangé (le serveur vérifie, pas seulement le formulaire) |
| 7. Deux onglets vendent le dernier exemplaire d'un livre | Le deuxième enregistrement est refusé ; le stock reste à 0 et ne devient jamais négatif |
| 8. Un livre sans prix | Il n'apparaît pas dans le formulaire de vente |
| 9. Changer le prix d'un livre après une vente | L'ancienne vente garde son total |
| 10. Une vente ne se rend pas | Pas de bouton de retour sur la fiche ; `/ventes/1/retour` affiche « Page introuvable » ; le livre reste empruntable |
| 11. Archiver un livre qui a du stock de vente | Il n'apparaît plus dans le formulaire de vente |
| 12. Filtrer la liste des ventes sur une période | Le « Total de la sélection » est égal à la somme des totaux de toutes les pages |
| 13. Comparer le chiffre d'affaires du tableau de bord et la liste `/ventes` sur la même période | Les nombres sont identiques |
| 14. Un livre avec un prix et un stock de vente à 0 | L'alerte de rupture de stock apparaît sur le tableau de bord |
| 15. Double clic sur « Enregistrer la vente » | Une seule vente est enregistrée |
| 16. Enregistrer un livre avec un stock de vente de 3 et sans prix | Erreur « Indiquez un prix pour vendre ce livre » |

Le sprint est terminé quand ces 16 scénarios passent sur `main` après un clone neuf.

**Répétition de la démonstration (mardi 22)**

Le cahier des charges attend l'enchaînement ci-dessous. Les deux membres du binôme le répètent : chacun doit savoir tout présenter.
- [ ] S'inscrire comme membre, puis se connecter
- [ ] Se connecter en gestionnaire, ouvrir la fiche d'un livre et enregistrer une vente à un membre (le « client ») : le total est recalculé
- [ ] Enregistrer un emprunt pour un membre (la « commande » du prêt)
- [ ] Filtrer une liste, par exemple les ventes d'une période ou les emprunts « En retard »
- [ ] Tenter une action interdite : un membre ouvre `/ventes` et reçoit la page 403
- [ ] Archiver un livre avec confirmation
- [ ] Consulter le tableau de bord : indicateurs des emprunts, chiffre d'affaires et ruptures de stock

En cas de retard, reporter dans cet ordre : K4 (achats d'un membre), puis les cartes de ventes du tableau de bord (K3). Les ventes (A2 à A4, K1, K2) et les livrables hors code ne se reportent pas : ils sont demandés par le cahier des charges.
