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

A5. Vérification d'e-mail et mot de passe oublié (mercredi et jeudi)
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
- [ ] Ajouter `Utilisateur::listerMembres(PDO $db)` (id, nom, email, rôle membre, triés par nom)
- [ ] Créer la vue `app/views/emprunts/nouveau.php`
    - [ ] Formulaire POST `/emprunts` : liste déroulante `membre_id`, cases `livre_ids[]` (livres disponibles), champ date `date_retour_prevue` (défaut +14 jours), champ caché `csrf`
    - [ ] Pré-sélection depuis l'adresse (`?membre=ID`, `?livre=ID`) et conservation de la saisie en cas d'erreur
    - [ ] Erreurs sous chaque champ + message général
- [ ] Écrire `EmpruntController::formulaireNouveau()` et `EmpruntController::enregistrer()`
    - [ ] Vérifier CSRF, membre valide, au moins un livre, date valide et non passée
    - [ ] Appeler `Emprunt::creer(...)` avec la date en fin de journée (`23:59:59`)
    - [ ] Attraper `RuntimeException` (livre pris entre-temps) : message clair, réafficher la liste à jour
    - [ ] Succès : flash + redirection vers `/emprunts/{id}`
- [ ] Brancher les routes avec `GestionnaireMiddleware`
    - [ ] `GET /emprunts/nouveau`
    - [ ] `POST /emprunts` (déclarer `/emprunts/nouveau` avant `/emprunts/@id`)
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
- [ ] Écrire `EmpruntController::detail(string $id)`
    - [ ] `Flight::notFound()` si emprunt introuvable
    - [ ] Si membre connecté et emprunt d'un autre : `Flight::notFound()` (ne rien révéler)
    - [ ] Charger les lignes et afficher la vue
- [ ] Écrire la vue `app/views/emprunts/fiche.php`
    - [ ] En-tête : n° emprunt, membre (lien vers `/membres/ID` pour gestionnaire/admin), dates, statut en texte
    - [ ] Tableau des lignes : titre (lien livre), auteur, retour (« Rendu le ... » ou « Non rendu »)
    - [ ] Pour ligne non rendue (gestionnaire/admin seulement) : formulaire POST de retour avec CSRF + confirmation
    - [ ] Lien retour vers `/emprunts` ou `/mes-emprunts` selon le rôle
- [ ] Écrire `EmpruntController::retour(string $id, string $ligneId)`
    - [ ] Vérifier CSRF et que la ligne appartient bien à l'emprunt
    - [ ] Marquer le retour, flash succès, redirection vers la fiche
- [ ] Brancher les routes
    - [ ] `GET /emprunts/@id:[0-9]+` (AuthMiddleware)
    - [ ] `POST /emprunts/@id:[0-9]+/lignes/@ligneId:[0-9]+/retour` (GestionnaireMiddleware)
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
- [ ] Créer la branche et les fichiers (`app/controllers/AdminController.php`, `app/views/admin/utilisateurs.php`)
- [ ] Ajouter dans `app/models/Utilisateur.php`
    - [ ] `lister(PDO $db, string $recherche = '')` : id, nom, email, role, email_verifie_le (jamais mot de passe/jetons), recherche LIKE, tri par nom
    - [ ] `changerRole(PDO $db, int $id, string $role)`
    - [ ] `compterAdmins(PDO $db)`
- [ ] Créer la vue admin des utilisateurs
    - [ ] Recherche (GET), tableau nom/e-mail/vérifié/rôle
    - [ ] Formulaire POST changement de rôle (membre/gestionnaire/admin) + CSRF + confirmation, sauf sur sa propre ligne (« Vous »)
    - [ ] Message « Aucun compte trouvé » si vide
- [ ] Écrire `AdminController::liste()` et `AdminController::changerRole()`
    - [ ] CSRF, rôle autorisé, refus d'auto-modification, compte existant, refus de retirer le dernier admin
    - [ ] Flash succès : « Rôle modifié. Le changement sera effectif à la prochaine connexion de la personne. »
- [ ] Brancher les routes avec `AdminMiddleware`
    - [ ] `GET /admin/utilisateurs`
    - [ ] `POST /admin/utilisateurs/@id:[0-9]+/role`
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
- [ ] Ajouter le bouton « Emprunter ce livre » (gestionnaire/admin) vers `/emprunts/nouveau?livre=ID` quand le livre est disponible
- [ ] Tester : livre emprunté non archivable ; livre disponible archivable ; indicateur cohérent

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
- [ ] Vue `emprunts/liste.php` (gestionnaire/admin) : tableau de tous les emprunts (n°, membre, date, retour prévu, statut texte)
    - [ ] Filtres : membre, statut (en_cours / en_retard / termine)
    - [ ] Lien vers la fiche de chaque emprunt
- [ ] Vue « Mes emprunts » (membre connecté) : ses propres emprunts avec statut et lien fiche
- [ ] Contrôleur/routes
    - [ ] `GET /emprunts` (GestionnaireMiddleware)
    - [ ] `GET /mes-emprunts` (AuthMiddleware)
- [ ] Tester : gestionnaire voit tout ; membre ne voit que les siens ; filtres fonctionnent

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

Le sprint 2 est terminé quand ces scénarios passent sur `main` après un clone neuf, avec la base migrée (`migration_sprint2.sql` / `schema.sql` cohérents) et les données de démonstration chargées.
