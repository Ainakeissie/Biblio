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
- [ ] Créer trois contrôles (middlewares), exécutés avant d'afficher une page
    - [ ] AuthMiddleware : un visiteur non connecté est renvoyé vers la connexion
    - [ ] GestionnaireMiddleware : un membre reçoit « Accès refusé » (erreur 403), le gestionnaire et l'admin passent
    - [ ] AdminMiddleware : un membre ou un gestionnaire reçoit « Accès refusé » (erreur 403)
- [ ] Les mettre en service
    - [ ] Regrouper les pages à protéger avec Flight::group()
    - [ ] Ajouter dans routes.php un exemple commenté de page réservée à l'admin (par exemple /admin/utilisateurs, prévue au sprint 2), envoyer sur main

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
- [ ] Créer le lien à usage unique
    - [ ] Générer un code impossible à deviner (jeton) avec random_bytes()
    - [ ] Enregistrer son type (vérification ou mot de passe) et son heure d'expiration
    - [ ] Écrire le lien dans un fichier de suivi (log) au lieu d'envoyer un vrai e-mail
- [ ] Vérifier l'adresse e-mail
    - [ ] À l'ouverture du lien, contrôler le jeton puis marquer l'e-mail comme vérifié
- [ ] Gérer le mot de passe oublié
    - [ ] Page où l'on saisit son e-mail, avec la même réponse qu'il existe ou non
    - [ ] Page pour choisir le nouveau mot de passe
    - [ ] Rendre le lien inutilisable après usage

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
- [ ] Modifier ses informations
    - [ ] Afficher puis modifier le nom et l'e-mail
    - [ ] Redemander la vérification si l'e-mail change
    - [ ] Ne proposer aucun moyen de changer son rôle
- [ ] Changer son mot de passe
    - [ ] Demander l'ancien, le nouveau et la confirmation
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
- [ ] Écrire les requêtes SQL dans app/models/Livre.php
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
- [ ] Afficher les livres
    - [ ] Un tableau avec titre, auteur, catégorie et année
    - [ ] Ne pas montrer les livres archivés
    - [ ] Afficher « Aucun livre trouvé » quand il n'y a rien
- [ ] Aider à trouver un livre
    - [ ] Un champ de recherche par titre ou auteur
    - [ ] Un menu déroulant pour filtrer par catégorie
    - [ ] Un clic sur un titre de colonne pour trier (colonnes autorisées seulement)
- [ ] Découper en pages (pagination)
    - [ ] Charger 10 livres à la fois avec LIMIT et OFFSET
    - [ ] Ajouter les boutons Précédent et Suivant
    - [ ] Trier tous les livres, pas seulement la page affichée
    - [ ] Garder recherche, filtre et page dans l'adresse du navigateur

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
- [ ] Afficher la fiche
    - [ ] Toutes les informations du livre
    - [ ] Un lien « Retour à la liste » qui garde la recherche en cours
- [ ] Gérer les cas interdits
    - [ ] Livre inexistant ou archivé : page « Page introuvable »
    - [ ] Boutons Modifier et Archiver visibles par le gestionnaire et l'admin seulement

**Code à écrire (K3)**

```
// Ajouter dans LivreController
public static function detail(string $id): void   // GET /livres/@id:[0-9]+
// Livre::trouver() renvoie null : Flight::notFound()
// Donnée envoyée à la vue : $livre
// Vue : livres/detail.php
```

K4. Ajouter et modifier un livre 
- [ ] Créer le formulaire
    - [ ] Champs : titre, auteur, catégorie, ISBN (code du livre), année, description
    - [ ] En modification, préremplir les champs
    - [ ] Boutons Enregistrer et Annuler
- [ ] Contrôler la saisie sur le serveur, dans le code PHP
    - [ ] Titre et auteur obligatoires
    - [ ] Année plausible et ISBN non utilisé par un autre livre
    - [ ] Afficher l'erreur sous le champ concerné sans effacer la saisie
- [ ] Enregistrer proprement
    - [ ] Après l'enregistrement, rediriger vers la fiche pour éviter un double envoi
    - [ ] Afficher « Livre enregistré »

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
- [ ] Archiver
    - [ ] Demander une confirmation
    - [ ] Envoyer la demande par un formulaire (POST), jamais par un simple lien
    - [ ] Noter la date dans la colonne archive_le
- [ ] Créer la corbeille
    - [ ] Une page qui liste les livres archivés
    - [ ] Un bouton Restaurer qui vide archive_le
    - [ ] Un message de confirmation après chaque action
- [ ] Réserver au gestionnaire et à l'admin l'ajout, la modification, l'archivage et la corbeille avec GestionnaireMiddleware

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