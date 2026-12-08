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

Sprint 2 - Gestion de bibliothèque
Contexte
Le sprint 1 est terminé : comptes, rôles, livres (liste, fiche, formulaire, archivage, corbeille), profil, vérification d'e-mail et mot de passe oublié. Ce sprint 2 ajoute le cœur du métier, les emprunts, ainsi que les catégories, la liste et la fiche des membres, la gestion des comptes et le tableau de bord.
Cahier des charges
Notre projet
Client (Customer)
Le membre : un compte utilisateur de rôle membre
Produit (Product)
Livre
Catégorie (Category)
Catégorie de livre, qui devient une table
Commande (Order)
Emprunt
Ligne de commande (OrderLine)
Ligne d'emprunt : un livre dans un emprunt
Utilisateur qui saisit les commandes
Gestionnaire (et admin) qui enregistre les emprunts
Point ouvert à signaler dans la note de recherche : il n'y a pas de table client séparée de utilisateur, ce qui s'écarte du cahier des charges. Le binôme doit justifier ce choix ou ajouter la table.
Règles de gestion
• Un livre n'a qu'un seul exemplaire. Il ne peut être que dans un seul emprunt non rendu à la fois : la base l'impose avec un index unique partiel (voir la migration).
• Un emprunt contient un ou plusieurs livres. Chaque livre est rendu séparément.
• Seuls le gestionnaire et l'admin enregistrent un emprunt ou un retour. Le membre consulte seulement ses propres emprunts.
• Le statut d'un emprunt est calculé, jamais enregistré : termine si tous ses livres sont rendus ; sinon en_retard si la date de retour prévue est dépassée ; sinon en_cours.
• Un livre actuellement emprunté ne peut pas être archivé.
• La durée d'un emprunt est la constante DUREE_EMPRUNT_JOURS, proposée à 14. Cette valeur doit être appuyée par une source dans la note de recherche, sinon signalée comme un choix du binôme.
• Le rôle est mémorisé dans la session : un changement de rôle ne s'applique qu'à la prochaine connexion de la personne. À signaler comme point ouvert.
Droits par rôle
Action
Visiteur
Membre
Gestionnaire
Admin
Consulter les livres (sprint 1)
non
oui
oui
oui
Voir ses propres emprunts
non
oui
oui
oui
Voir tous les emprunts, enregistrer un emprunt ou un retour
non
non
oui
oui
Liste et fiche des membres
non
non
oui
oui
Gérer les catégories
non
non
oui
oui
Tableau de bord
non
non
oui
oui
Gérer les comptes et les rôles
non
non
non
oui
Règles communes
• Une branche par tâche principale. Personne ne code directement sur main.
• Messages de commit clairs, par exemple emprunts: ajouter le retour d'un livre.
• Requêtes SQL toujours préparées avec PDO. Tout texte affiché passe par e(). Chaque formulaire est validé côté serveur et contient un jeton CSRF.
• Le contrôle des droits se fait toujours sur le serveur, avec les middlewares : masquer un bouton ne suffit pas.
• L'identité du membre vient de la session, jamais d'un champ de formulaire ni de l'adresse, sauf pour le gestionnaire qui choisit le membre.
• Les statuts s'écrivent en texte, jamais seulement en couleur.
• Les dates s'affichent au format jj/mm/aaaa et s'enregistrent au format 2026-12-08 14:30:00.
• Toute valeur chiffrée (8 caractères, 5 essais, 15 minutes, 10 par page, 14 jours) est appuyée par une source dans la note de recherche, sinon présentée comme un choix du binôme.
• Une tâche est cochée seulement après avoir été testée.
Base de données : migration (à faire ensemble, mardi 8)
La migration modifie schema.sql : faites-la ensemble, sur une seule branche, pour éviter les conflits. La table emprunt du sprint 1 est vide (aucun emprunt n'a été enregistré) : on peut donc la recréer.
[ ] 1. Créer la branche de la migration (Aina)
    [ ] Taper git switch main, puis git pull
    [ ] Taper git switch -c feature/migration-sprint2
[ ] 2. Préparer la base (chacun sur son ordinateur)
    [ ] Sauvegarder : cp database/bibliotheque.db database/avant_sprint2.db (ce fichier est ignoré par Git grâce à *.db)
    [ ] Vérifier la version : sqlite3 --version doit afficher 3.35 ou plus (nécessaire pour DROP COLUMN)
    [ ] Vérifier que la table est vide : sqlite3 database/bibliotheque.db "SELECT COUNT(*) FROM emprunt;" doit afficher 0
[ ] 3. Créer database/migration_sprint2.sql avec le contenu donné plus bas
[ ] 4. L'appliquer : sqlite3 database/bibliotheque.db < database/migration_sprint2.sql
    [ ] Vérifier : sqlite3 database/bibliotheque.db ".tables" affiche categorie et ligne_emprunt
    [ ] Vérifier : sqlite3 database/bibliotheque.db "SELECT id, titre, categorie_id FROM livre LIMIT 5;" affiche une catégorie pour chaque livre
    [ ] Si SQLite refuse DROP COLUMN parce que la colonne est utilisée dans un index, supprimer d'abord cet index avec DROP INDEX nom_de_l_index; puis relancer la partie 1
[ ] 5. Mettre à jour database/schema.sql pour qu'une base neuve soit identique à la base migrée
    [ ] Ajouter la table categorie avant la table livre
    [ ] Dans livre, remplacer la colonne categorie TEXT par categorie_id INTEGER REFERENCES categorie(id)
    [ ] Remplacer l'ancienne table emprunt par les tables emprunt et ligne_emprunt et par l'index
[ ] 6. Mettre à jour les données de démonstration
    [ ] Dans database/seed.sql, insérer d'abord les catégories, puis les livres avec leur categorie_id
    [ ] Créer database/seed_emprunts.sql : au moins 5 emprunts de membres différents, dont un terminé et un en retard (date de retour prévue dans le passé). Les membres viennent du script creer_comptes_test.php, à compléter avec au moins 3 comptes membres de test : ce script se lance avant seed_emprunts.sql, qui retrouve les membres par leur e-mail
[ ] 7. Envoyer le travail
    [ ] git add database, puis git commit -m "base: catégories, emprunts et lignes d'emprunt", puis git push -u origin feature/migration-sprint2
    [ ] Ouvrir une pull request, la faire relire par l'autre, puis fusionner dans main avant de créer les autres branches
Contenu de database/migration_sprint2.sql
PRAGMA foreign_keys = ON;

-- 1. Catégories : le texte devient une table
CREATE TABLE categorie (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

INSERT INTO categorie (nom)
    SELECT DISTINCT TRIM(categorie) FROM livre
    WHERE categorie IS NOT NULL AND TRIM(categorie) <> '';

ALTER TABLE livre ADD COLUMN categorie_id INTEGER REFERENCES categorie(id);

UPDATE livre SET categorie_id =
    (SELECT id FROM categorie WHERE categorie.nom = TRIM(livre.categorie));

ALTER TABLE livre DROP COLUMN categorie;

-- 2. Emprunts : un emprunt contient plusieurs lignes
DROP TABLE IF EXISTS emprunt;

CREATE TABLE emprunt (
    id                 INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id     INTEGER NOT NULL REFERENCES utilisateur(id),
    enregistre_par     INTEGER NOT NULL REFERENCES utilisateur(id),
    date_emprunt       TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
    date_retour_prevue TEXT NOT NULL
);

CREATE TABLE ligne_emprunt (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    emprunt_id  INTEGER NOT NULL REFERENCES emprunt(id) ON DELETE CASCADE,
    livre_id    INTEGER NOT NULL REFERENCES livre(id),
    date_retour TEXT,
    UNIQUE (emprunt_id, livre_id)
);

-- Un seul exemplaire par livre : au plus une ligne non rendue par livre
CREATE UNIQUE INDEX un_exemplaire_par_livre
    ON ligne_emprunt (livre_id) WHERE date_retour IS NULL;
L'index un_exemplaire_par_livre sert de garde-fou : si deux personnes enregistrent le même livre au même moment, la base refuse le deuxième emprunt, même si le code a mal vérifié la disponibilité.
Tables concernées après la migration
Table
Colonnes
categorie
id, nom (unique)
livre
id, titre, auteur, categorie_id (peut être vide), isbn (unique), annee, description, archive_le
emprunt
id, utilisateur_id (le membre), enregistre_par (le gestionnaire ou l'admin), date_emprunt, date_retour_prevue
ligne_emprunt
id, emprunt_id, livre_id, date_retour (vide tant que le livre n'est pas rendu)
Tâches d'Aina : menu, emprunts et comptes
Le fichier Emprunt.php (tâche A2) est le point de départ de Karl : ses fonctions et leurs arguments sont décrits dans le bloc « Code à écrire » de A2, pour que Karl puisse coder contre cette liste avant qu'elles soient écrites. Après chaque fusion dans main, mettre sa branche à jour avec git pull origin main.
A1. Menu, constante et fonctions de date (mardi 8), branche feature/menu-sprint2
[ ] 1. Créer la branche
    [ ] Taper git switch main, puis git pull
    [ ] Taper git switch -c feature/menu-sprint2
[ ] 2. Ajouter dans app/config/helpers.php
    [ ] La constante DUREE_EMPRUNT_JOURS (valeur 14, à justifier dans la note de recherche)
    [ ] formatDate() : transforme 2026-12-08 14:30:00 en 08/12/2026 (avec date('d/m/Y', strtotime($date))) et renvoie - si la date est vide
    [ ] libelleStatut() : en_cours donne « En cours », en_retard donne « En retard », termine donne « Terminé »
[ ] 3. Compléter le menu dans app/views/partials/menu.php
    [ ] Toute personne connectée : « Mes emprunts » vers /mes-emprunts
    [ ] Gestionnaire et admin : « Emprunts » vers /emprunts, « Nouvel emprunt » vers /emprunts/nouveau, « Membres » vers /membres, « Catégories » vers /categories, « Tableau de bord » vers /tableau-de-bord
    [ ] Admin seulement : « Comptes » vers /admin/utilisateurs
    [ ] Ces pages n'existent pas encore : un clic affiche la page 404, c'est normal
[ ] 4. Envoyer
    [ ] git commit -m "menu: liens du sprint 2", puis git push -u origin feature/menu-sprint2
    [ ] Pull request, relue par Karl, fusion dans main mardi
Code à écrire (A1)
// app/config/helpers.php (à ajouter)
const DUREE_EMPRUNT_JOURS = 14;                      // à justifier par une source
function formatDate(?string $date): string           // '2026-12-08 14:30:00' donne '08/12/2026'
function libelleStatut(string $statut): string       // 'en_retard' donne 'En retard'
A2. Modèle Emprunt (mardi et mercredi matin), branche feature/emprunts
À commencer après la fusion de la migration.
[ ] 1. Créer la branche
    [ ] Taper git switch main, puis git pull
    [ ] Taper git switch -c feature/emprunts
[ ] 2. Créer les fichiers vides
    [ ] touch app/models/Emprunt.php app/controllers/EmpruntController.php
    [ ] mkdir -p app/views/emprunts
    [ ] touch app/views/emprunts/nouveau.php app/views/emprunts/fiche.php
[ ] 3. Dans Emprunt.php, écrire <?php puis la classe Emprunt avec ses attributs (voir le code plus bas)
[ ] 4. Écrire creer()
    [ ] Démarrer une transaction avec $db->beginTransaction() : soit tout est enregistré, soit rien
    [ ] Insérer l'emprunt : INSERT INTO emprunt (utilisateur_id, enregistre_par, date_retour_prevue) VALUES (?, ?, ?)
    [ ] Récupérer son numéro avec $db->lastInsertId()
    [ ] Pour chaque numéro de livre, insérer une ligne dans ligne_emprunt (emprunt_id, livre_id)
    [ ] Valider avec $db->commit() et renvoyer le numéro de l'emprunt
    [ ] Si la base refuse une ligne (PDOException : le livre est déjà emprunté), appeler $db->rollBack() puis lancer new RuntimeException('Un livre n est plus disponible')
[ ] 5. Écrire trouver(), lignes() et ligneAppartient()
    [ ] trouver() renvoie l'emprunt avec le nom du membre (jointure sur utilisateur), ou null
    [ ] lignes() renvoie toutes les lignes d'un emprunt avec le titre et l'auteur du livre, en une seule requête (jointure sur livre) : faire une requête par livre est le problème N+1
    [ ] ligneAppartient() renvoie vrai si la ligne appartient bien à cet emprunt
[ ] 6. Écrire retourner() : UPDATE ligne_emprunt SET date_retour = ? WHERE id = ? AND date_retour IS NULL, avec la date date('Y-m-d H:i:s')
[ ] 7. Écrire livresDisponibles()
    [ ] Livres non archivés (archive_le IS NULL) dont le numéro n'apparaît pas dans SELECT livre_id FROM ligne_emprunt WHERE date_retour IS NULL
    [ ] Recherche facultative sur le titre et l'auteur, avec LIKE
    [ ] Trié par titre
[ ] 8. Écrire livreEstEmprunte() et historiqueLivre()
    [ ] livreEstEmprunte() : vrai s'il existe une ligne non rendue pour ce livre
    [ ] historiqueLivre() : tous les emprunts de ce livre, avec le numéro de l'emprunt, le numéro et le nom du membre, la date d'emprunt, le retour prévu et la date de retour, du plus récent au plus ancien
[ ] 9. Écrire lister() et compter()
    [ ] Joindre emprunt, utilisateur (le membre) et ligne_emprunt, puis regrouper par emprunt avec GROUP BY e.id
    [ ] Calculer nb_livres avec COUNT(l.id) et nb_non_rendus avec SUM(l.date_retour IS NULL)
    [ ] Calculer statut avec l'expression donnée plus bas
    [ ] Filtres : recherche (nom ou e-mail du membre, LIKE), statut (HAVING statut = ?), membre_id (WHERE e.utilisateur_id = ?)
    [ ] Tri : accepter seulement id, date_emprunt, date_retour_prevue et membre_nom ; sens asc ou desc
    [ ] Pagination avec LIMIT et OFFSET
    [ ] compter() applique exactement les mêmes filtres, sinon les totaux diffèrent de ceux de la liste
[ ] 10. Écrire compterParStatut() et empruntsParCategorie() pour le tableau de bord de Karl
    [ ] compterParStatut() : réutiliser l'expression du statut et renvoyer ['en_cours' => n, 'en_retard' => n, 'termine' => n], avec 0 quand un statut est absent
    [ ] empruntsParCategorie() : compter les lignes d'emprunt dont date_emprunt est entre $du (début de journée) et $au (fin de journée), par catégorie (LEFT JOIN categorie) ; les livres sans catégorie sont regroupés sous « Sans catégorie » ; trié par total décroissant
[ ] 11. Tester sans interface avec un script database/test_emprunt.php
    [ ] Créer un emprunt avec un livre disponible : doit réussir
    [ ] Recréer un emprunt avec le même livre : doit lancer l'exception
    [ ] Rendre le livre puis le réemprunter : doit réussir
    [ ] Afficher lister() et compterParStatut() : les nombres doivent correspondre
[ ] 12. Envoyer
    [ ] git commit -m "emprunts: modèle Emprunt", puis git push -u origin feature/emprunts
    [ ] Pull request, relue par Karl, fusion dans main avant mercredi midi, puis prévenir Karl
Code à écrire (A2)
// app/models/Emprunt.php
class Emprunt {
    public int $id;
    public int $utilisateur_id;        // le membre qui emprunte
    public int $enregistre_par;        // le gestionnaire ou l'admin qui a saisi
    public string $date_emprunt;
    public string $date_retour_prevue;
    // Remplis seulement par trouver() et lister() :
    public ?string $membre_nom = null;
    public ?int $nb_livres = null;
    public ?int $nb_non_rendus = null;
    public ?string $statut = null;     // 'en_cours', 'en_retard' ou 'termine'

    // Écriture
    public static function creer(PDO $db, int $membreId, int $enregistrePar,
        array $livreIds, string $dateRetourPrevue): int   // RuntimeException si un livre n'est pas libre
    public static function retourner(PDO $db, int $ligneId): void

    // Lecture d'un emprunt
    public static function trouver(PDO $db, int $id): ?Emprunt
    public static function lignes(PDO $db, int $empruntId): array      // id, livre_id, titre, auteur, date_retour
    public static function ligneAppartient(PDO $db, int $empruntId, int $ligneId): bool

    // Listes. $filtres = ['recherche' => '', 'statut' => '', 'membre_id' => null]
    public static function lister(PDO $db, array $filtres, string $tri = 'date_emprunt',
        string $sens = 'desc', int $page = 1, int $parPage = 10): array
    public static function compter(PDO $db, array $filtres): int

    // Livres
    public static function livresDisponibles(PDO $db, string $recherche = ''): array
    public static function livreEstEmprunte(PDO $db, int $livreId): bool
    public static function historiqueLivre(PDO $db, int $livreId): array

    // Tableau de bord ($du et $au au format 'Y-m-d')
    public static function compterParStatut(PDO $db): array
    public static function empruntsParCategorie(PDO $db, string $du, string $au): array  // [['categorie' => ..., 'total' => ...]]
}
Expression SQL du statut, à utiliser dans lister() et compterParStatut() :
CASE
    WHEN COUNT(l.id) = SUM(l.date_retour IS NOT NULL) THEN 'termine'
    WHEN e.date_retour_prevue < datetime('now', 'localtime') THEN 'en_retard'
    ELSE 'en_cours'
END AS statut
A3. Enregistrer un emprunt (mercredi), branche feature/emprunts
[ ] 1. Ajouter Utilisateur::listerMembres(PDO $db) dans app/models/Utilisateur.php : les comptes de rôle membre, avec les colonnes id, nom, email seulement, triés par nom
[ ] 2. Écrire la page app/views/emprunts/nouveau.php
    [ ] Un titre « Nouvel emprunt » et <form method="post" action="/emprunts">
    [ ] Une liste déroulante membre_id avec les membres (nom et e-mail), présélectionnée si l'adresse contient ?membre=ID
    [ ] Une liste de cases à cocher livre_ids[] : une case par livre disponible avec son titre et son auteur ; cochée si l'adresse contient ?livre=ID ou si elle l'était avant une erreur
    [ ] Un champ date date_retour_prevue (type date) rempli par défaut avec date('Y-m-d', strtotime('+'.DUREE_EMPRUNT_JOURS.' days'))
    [ ] Le champ caché csrf, le bouton « Enregistrer l'emprunt » et un lien « Annuler » vers /emprunts
    [ ] Les erreurs sous chaque champ ($erreurs['membre_id'], $erreurs['livre_ids'], $erreurs['date_retour_prevue']) et un message général $erreurs['general']
[ ] 3. Écrire EmpruntController::formulaireNouveau()
    [ ] Lire membre et livre dans l'adresse et les convertir en nombres entiers
    [ ] Appeler Utilisateur::listerMembres et Emprunt::livresDisponibles, puis afficher la vue
[ ] 4. Écrire EmpruntController::enregistrer()
    [ ] Appeler csrfVerifier(...)
    [ ] Lire membre_id, livre_ids (un tableau de nombres entiers) et date_retour_prevue
    [ ] Vérifier que le membre figure dans Utilisateur::listerMembres
    [ ] Vérifier qu'au moins un livre est coché
    [ ] Vérifier que la date est valide (DateTime::createFromFormat('Y-m-d', $date)) et qu'elle n'est pas avant aujourd'hui
    [ ] S'il y a des erreurs, réafficher le formulaire sans perdre la saisie
    [ ] Appeler Emprunt::creer($db, $membreId, idConnecte(), $livreIds, $date.' 23:59:59') : l'heure de fin de journée évite qu'un emprunt soit en retard dès le matin du dernier jour
    [ ] Attraper RuntimeException : afficher « Un des livres vient d'être emprunté. Choisissez-en un autre. » et réafficher la liste mise à jour
    [ ] En cas de succès : flash('succes', 'Emprunt enregistré'), puis Flight::redirect('/emprunts/'.$id)
[ ] 5. Brancher les routes dans routes.php avec GestionnaireMiddleware
    [ ] GET /emprunts/nouveau vers formulaireNouveau
    [ ] POST /emprunts vers enregistrer
    [ ] Déclarer /emprunts/nouveau avant /emprunts/@id
[ ] 6. Tester
    [ ] Un gestionnaire enregistre un emprunt de deux livres : message de succès
    [ ] Aucun livre coché : erreur sous le champ, saisie conservée
    [ ] Deux onglets ouverts sur le formulaire avec le même livre : le deuxième enregistrement est refusé
    [ ] Un membre qui ouvre /emprunts/nouveau reçoit la page 403
[ ] 7. Envoyer : git commit -m "emprunts: enregistrer un emprunt", puis git push, puis une pull request
Code à écrire (A3)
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
A4. Fiche d'un emprunt et retour d'un livre (jeudi 10), branche feature/emprunts
[ ] 1. Écrire EmpruntController::detail(string $id)
    [ ] Appeler Emprunt::trouver ; si le résultat est null, appeler Flight::notFound()
    [ ] Si le rôle est membre et que utilisateur_id est différent de idConnecte(), appeler aussi Flight::notFound() : la réponse est la même que pour un emprunt inexistant, pour ne rien révéler sur les emprunts des autres
    [ ] Charger Emprunt::lignes et envoyer $emprunt et $lignes à la vue
[ ] 2. Écrire la vue app/views/emprunts/fiche.php
    [ ] En-tête : « Emprunt n° », nom du membre (avec un lien vers /membres/ID pour gestionnaire et admin), date d'emprunt, retour prévu et statut écrit en texte avec libelleStatut()
    [ ] Tableau des lignes : titre (lien vers /livres/ID), auteur, colonne « Retour » avec « Rendu le jj/mm/aaaa » ou « Non rendu »
    [ ] Pour une ligne non rendue, et pour gestionnaire et admin seulement : un petit formulaire POST vers /emprunts/ID/lignes/LIGNE/retour avec le champ csrf et le bouton « Marquer comme rendu », avec onsubmit="return confirm('Marquer ce livre comme rendu ?')"
    [ ] Un lien « Retour à la liste » vers /emprunts (gestionnaire, admin) ou /mes-emprunts (membre)
[ ] 3. Écrire EmpruntController::retour(string $id, string $ligneId)
    [ ] Appeler csrfVerifier(...)
    [ ] Vérifier avec Emprunt::ligneAppartient que la ligne fait partie de cet emprunt, sinon Flight::notFound() : cela empêche de rendre la ligne d'un autre emprunt en changeant les numéros
    [ ] Appeler Emprunt::retourner, puis flash('succes', 'Livre marqué comme rendu') et rediriger vers la fiche
[ ] 4. Brancher les routes dans routes.php
    [ ] GET /emprunts/@id:[0-9]+ avec AuthMiddleware
    [ ] POST /emprunts/@id:[0-9]+/lignes/@ligneId:[0-9]+/retour avec GestionnaireMiddleware
[ ] 5. Tester
    [ ] Un membre ouvre la fiche d'un de ses emprunts : elle s'affiche, sans bouton de retour
    [ ] Le même membre tape l'adresse de l'emprunt d'un autre : page « Page introuvable »
    [ ] Le gestionnaire marque un livre comme rendu : le livre redevient disponible dans la liste des livres
    [ ] Quand tous les livres sont rendus, le statut devient « Terminé »
[ ] 6. Envoyer : git commit -m "emprunts: fiche et retour", puis git push, puis fusion de la pull request
Code à écrire (A4)
// Ajouter dans EmpruntController
public static function detail(string $id): void                    // GET  /emprunts/@id:[0-9]+
public static function retour(string $id, string $ligneId): void   // POST /emprunts/@id:[0-9]+/lignes/@ligneId:[0-9]+/retour

// Données envoyées à la vue fiche : $emprunt, $lignes
// Vue : emprunts/fiche.php
A5. Gestion des comptes (vendredi 11), branche feature/comptes
[ ] 1. Créer la branche et les fichiers
    [ ] git switch main, git pull, git switch -c feature/comptes
    [ ] mkdir -p app/views/admin
    [ ] touch app/controllers/AdminController.php app/views/admin/utilisateurs.php
[ ] 2. Ajouter dans app/models/Utilisateur.php
    [ ] lister(PDO $db, string $recherche = '') : colonnes id, nom, email, role, email_verifie_le seulement (jamais le mot de passe ni les jetons), recherche LIKE sur le nom et l'e-mail, triés par nom
    [ ] changerRole(PDO $db, int $id, string $role) : UPDATE utilisateur SET role = ? WHERE id = ?
    [ ] compterAdmins(PDO $db) : nombre de comptes de rôle admin
[ ] 3. Écrire la vue app/views/admin/utilisateurs.php
    [ ] Un champ de recherche (nom ou e-mail), envoyé en GET
    [ ] Un tableau : nom, e-mail, « E-mail vérifié » (Oui ou Non) et rôle actuel
    [ ] Pour chaque ligne sauf la personne connectée : un formulaire POST vers /admin/utilisateurs/ID/role avec une liste déroulante role (membre, gestionnaire, admin) présélectionnée, le champ csrf et le bouton « Modifier », avec onsubmit="return confirm('Changer le rôle de cette personne ?')"
    [ ] Pour la ligne de la personne connectée : afficher « Vous » à la place du formulaire
    [ ] Un message « Aucun compte trouvé » quand la liste est vide
[ ] 4. Écrire AdminController::liste() et AdminController::changerRole(string $id)
    [ ] Dans changerRole, appeler csrfVerifier(...)
    [ ] Vérifier que le rôle reçu est membre, gestionnaire ou admin, sinon afficher « Rôle inconnu »
    [ ] Refuser si (int)$id === idConnecte() avec « Vous ne pouvez pas changer votre propre rôle »
    [ ] Vérifier que le compte existe avec Utilisateur::trouver, sinon Flight::notFound()
    [ ] Par sécurité, refuser de retirer le rôle admin quand compterAdmins vaut 1
    [ ] Appeler changerRole, puis flash('succes', 'Rôle modifié. Le changement sera effectif à la prochaine connexion de la personne.') et rediriger vers /admin/utilisateurs
[ ] 5. Brancher les routes dans routes.php avec AdminMiddleware
    [ ] GET /admin/utilisateurs vers liste
    [ ] POST /admin/utilisateurs/@id:[0-9]+/role vers changerRole
[ ] 6. Tester
    [ ] Un gestionnaire qui ouvre /admin/utilisateurs reçoit la page 403
    [ ] L'admin passe un membre en gestionnaire : message de succès ; après reconnexion, ce compte accède à /emprunts
    [ ] L'admin ne voit pas de formulaire sur sa propre ligne
    [ ] Un rôle inventé envoyé par un faux formulaire est refusé
[ ] 7. Envoyer : git commit -m "comptes: gestion des rôles", puis git push -u origin feature/comptes, puis une pull request
Code à écrire (A5)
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
Tâches de Karl : catégories, disponibilité, listes, membres et tableau de bord
Karl reprend le code des livres du sprint 1. Tant que le modèle Emprunt n'est pas fusionné dans main (mercredi midi), il commence par les parties qui n'en dépendent pas (vues, formulaires) et suit la liste de fonctions du bloc « Code à écrire (A2) ». Après chaque fusion, mettre sa branche à jour avec git pull origin main.
K1. Catégories (mardi 8), branche feature/categories
À commencer après la fusion de la migration.
[ ] 1. Créer la branche et les fichiers
    [ ] Taper git switch main, git pull, puis git switch -c feature/categories
    [ ] mkdir -p app/views/categories
    [ ] touch app/models/Categorie.php app/controllers/CategorieController.php app/views/categories/liste.php
[ ] 2. Écrire le modèle app/models/Categorie.php
    [ ] Commencer par <?php, puis la classe Categorie avec ses attributs (voir le code plus bas)
    [ ] lister() : toutes les catégories avec le nombre de livres non archivés de chacune (LEFT JOIN livre, COUNT), triées par nom
    [ ] nomExiste() : vrai si le nom existe déjà, sans tenir compte des majuscules (LOWER(nom) = LOWER(?))
    [ ] creer() : INSERT INTO categorie (nom) VALUES (?), renvoie le numéro créé
[ ] 3. Adapter app/models/Livre.php à la colonne categorie_id
    [ ] Dans la classe, remplacer l'attribut categorie par public ?int $categorie_id et public ?string $categorie_nom = null
    [ ] Dans lister() et trouver(), ajouter LEFT JOIN categorie c ON c.id = l.categorie_id et la colonne c.nom AS categorie_nom
    [ ] Le filtre de la liste devient categorie_id ; le tri par catégorie se fait sur categorie_nom
    [ ] categories() appelle maintenant Categorie::lister
    [ ] creer() et modifier() enregistrent categorie_id (NULL quand il est vide)
[ ] 4. Adapter le formulaire, la liste et la fiche des livres
    [ ] Dans livres/formulaire.php, remplacer le champ texte categorie par une liste déroulante categorie_id : une option vide « Aucune » puis les catégories
    [ ] Dans LivreController, lire categorie_id comme un nombre entier ou vide ; la validation refuse un numéro qui n'existe pas
    [ ] Dans livres/liste.php et livres/detail.php, afficher categorie_nom à la place de categorie
    [ ] Le menu déroulant de filtre de la liste envoie maintenant categorie_id
[ ] 5. Écrire la page /categories
    [ ] CategorieController::liste() : un tableau avec le nom et le nombre de livres ; un message « Aucune catégorie » quand la liste est vide
    [ ] Au-dessus du tableau, un formulaire d'ajout avec le champ nom, le champ caché csrf et le bouton « Ajouter »
    [ ] CategorieController::ajouter() : appeler csrfVerifier(...), lire le nom avec trim(), refuser un nom vide (« Le nom est obligatoire ») et un nom déjà utilisé (« Cette catégorie existe déjà »)
    [ ] En cas de succès : flash('succes', 'Catégorie ajoutée') puis Flight::redirect('/categories')
    [ ] Brancher GET /categories et POST /categories avec GestionnaireMiddleware
[ ] 6. Tester
    [ ] Ajouter une catégorie, puis la même avec des majuscules différentes : le doublon est refusé
    [ ] Créer un livre avec une catégorie : elle s'affiche sur la fiche et dans la liste
    [ ] Filtrer la liste des livres par catégorie : seuls les livres de cette catégorie restent
    [ ] Un membre qui ouvre /categories reçoit la page 403
[ ] 7. Envoyer : git commit -m "categories: table et page de gestion", puis git push -u origin feature/categories, puis une pull request
Code à écrire (K1)
// app/models/Categorie.php
class Categorie {
    public int $id;
    public string $nom;
    public ?int $nb_livres = null;       // rempli par lister()

    public static function lister(PDO $db): array              // id, nom, nb_livres (livres non archivés)
    public static function nomExiste(PDO $db, string $nom): bool
    public static function creer(PDO $db, string $nom): int
}

// app/controllers/CategorieController.php
class CategorieController {
    public static function liste(): void       // GET  /categories
    public static function ajouter(): void     // POST /categories
}

// Champs : nom, csrf
// Données envoyées à la vue : $categories, $erreur, $saisie
// Vue : categories/liste.php
K2. Disponibilité des livres et règle d'archivage (mercredi 9), branche feature/disponibilite
À commencer après la fusion du modèle Emprunt.
[ ] 1. Créer la branche : git switch main, git pull, git switch -c feature/disponibilite
[ ] 2. Ajouter la disponibilité à la liste des livres
    [ ] Dans Livre::lister() et Livre::compter(), ajouter la jointure donnée plus bas et la colonne (le.id IS NOT NULL) AS emprunte : il n'y a pas de doublons, car l'index unique garantit une seule ligne non rendue par livre
    [ ] Ajouter l'attribut public ?int $emprunte = null à la classe Livre
    [ ] Ajouter le filtre disponible : quand il vaut 1, ajouter AND le.id IS NULL à la requête
    [ ] Dans livres/liste.php, ajouter une colonne « Disponibilité » avec le texte « Disponible » ou « Emprunté »
    [ ] Ajouter une case à cocher « Disponibles seulement » dans le formulaire de recherche ; sa valeur reste dans l'adresse avec la pagination
[ ] 3. Compléter la fiche d'un livre
    [ ] Afficher « Disponible » ou « Emprunté jusqu'au jj/mm/aaaa » : prendre le retour prévu de la ligne de Emprunt::historiqueLivre dont date_retour est vide
    [ ] Pour gestionnaire et admin : un tableau « Historique des emprunts » avec le membre (lien vers /membres/ID), l'emprunt (lien vers /emprunts/ID), la date d'emprunt, le retour prévu et la date de retour, avec formatDate()
    [ ] Pour gestionnaire et admin : un bouton « Emprunter ce livre » vers /emprunts/nouveau?livre=ID, visible seulement si le livre est disponible
[ ] 4. Interdire l'archivage d'un livre emprunté
    [ ] Dans LivreController::archiver, avant d'archiver, appeler Emprunt::livreEstEmprunte($db, $id)
    [ ] Si le résultat est vrai : flash('erreur', 'Ce livre est actuellement emprunté : il ne peut pas être archivé.'), rediriger vers la fiche du livre et ne rien archiver
    [ ] Sur la fiche, ne pas afficher le bouton « Archiver » quand le livre est emprunté (simple confort : le contrôle du serveur reste obligatoire)
[ ] 5. Tester
    [ ] Un livre emprunté affiche « Emprunté » dans la liste et sur sa fiche
    [ ] Le filtre « Disponibles seulement » le fait disparaître de la liste
    [ ] Envoyer à la main une demande d'archivage pour un livre emprunté : elle est refusée avec le message
    [ ] Après le retour du livre, il redevient « Disponible » et peut être archivé
[ ] 6. Envoyer : git commit -m "livres: disponibilité et règle d'archivage", puis git push -u origin feature/disponibilite, puis une pull request
Code à écrire (K2)
-- Jointure à ajouter dans Livre::lister() et Livre::compter()
LEFT JOIN ligne_emprunt le ON le.livre_id = l.id AND le.date_retour IS NULL
-- colonne : (le.id IS NOT NULL) AS emprunte
-- filtre « disponibles seulement » : AND le.id IS NULL
// LivreController::archiver (début de la fonction)
if (Emprunt::livreEstEmprunte(Flight::db(), (int) $id)) {
    flash('erreur', 'Ce livre est actuellement emprunté : il ne peut pas être archivé.');
    Flight::redirect('/livres/'.$id);
    return;
}
K3. Listes d'emprunts (jeudi 10), branche feature/listes-emprunts
[ ] 1. Créer la branche et les fichiers
    [ ] git switch main, git pull, git switch -c feature/listes-emprunts
    [ ] touch app/controllers/EmpruntListeController.php app/views/emprunts/liste.php app/views/emprunts/mes.php
[ ] 2. Écrire EmpruntListeController::tous(), pour GET /emprunts
    [ ] Lire recherche, statut, tri, sens et page dans l'adresse
    [ ] N'accepter que les statuts en_cours, en_retard, termine (ou vide), les tris id, date_emprunt, date_retour_prevue, membre_nom et les sens asc, desc ; une page inférieure à 1 devient 1
    [ ] Appeler Emprunt::lister et Emprunt::compter, puis calculer le nombre de pages avec ceil($total / $parPage)
    [ ] Afficher la vue emprunts/liste.php
[ ] 3. Écrire la vue app/views/emprunts/liste.php
    [ ] Un formulaire GET : champ de recherche (nom ou e-mail du membre), liste déroulante du statut (Tous, En cours, En retard, Terminé) et bouton « Filtrer »
    [ ] Un tableau : numéro (lien vers la fiche), membre, date d'emprunt, retour prévu, nombre de livres et statut écrit en texte avec libelleStatut()
    [ ] Des en-têtes de colonne cliquables pour trier (un deuxième clic inverse le sens)
    [ ] Les boutons Précédent et Suivant, qui gardent la recherche, le statut et le tri dans l'adresse
    [ ] Le message « Aucun emprunt trouvé » quand la liste est vide
    [ ] Un bouton « Nouvel emprunt » vers /emprunts/nouveau
[ ] 4. Écrire EmpruntListeController::miens(), pour GET /mes-emprunts
    [ ] Même logique que tous(), mais le filtre membre_id vaut toujours idConnecte() : ignorer tout membre_id présent dans l'adresse
    [ ] Vue emprunts/mes.php : sans colonne membre ni recherche ; message « Vous n'avez aucun emprunt. » quand la liste est vide
[ ] 5. Brancher les routes dans routes.php
    [ ] GET /emprunts avec GestionnaireMiddleware
    [ ] GET /mes-emprunts avec AuthMiddleware
[ ] 6. Tester
    [ ] Le gestionnaire voit tous les emprunts ; filtrer par « En retard » ne garde que les retards
    [ ] Un membre qui ouvre /emprunts reçoit la page 403
    [ ] Un membre qui ouvre /mes-emprunts?membre_id=3 ne voit que ses propres emprunts
    [ ] Le tri est appliqué à tous les emprunts, pas seulement à la page affichée
[ ] 7. Envoyer : git commit -m "emprunts: listes", puis git push -u origin feature/listes-emprunts, puis une pull request
Code à écrire (K3)
// app/controllers/EmpruntListeController.php
class EmpruntListeController {
    public static function tous(): void    // GET /emprunts?recherche=&statut=&tri=&sens=&page=
    public static function miens(): void   // GET /mes-emprunts?tri=&sens=&page=
}

// Données envoyées à la vue : $emprunts, $filtres, $tri, $sens, $page, $nbPages, $total
// Vues : emprunts/liste.php, emprunts/mes.php
K4. Membres (jeudi 10), branche feature/membres
[ ] 1. Créer la branche et les fichiers
    [ ] git switch main, git pull, git switch -c feature/membres
    [ ] mkdir -p app/views/membres
    [ ] touch app/models/Membre.php app/controllers/MembreController.php app/views/membres/liste.php app/views/membres/fiche.php
[ ] 2. Écrire le modèle app/models/Membre.php (lecture seule sur les comptes de rôle membre)
    [ ] lister() : colonnes id, nom, email, email_verifie_le seulement ; recherche LIKE sur le nom et l'e-mail ; tri accepté sur nom et email ; pagination LIMIT et OFFSET
    [ ] compter() : même recherche que lister()
    [ ] trouver() : renvoie null si le numéro n'est pas celui d'un membre
    [ ] Ne jamais sélectionner le mot de passe ni les jetons : ce sont des données sensibles
[ ] 3. Écrire MembreController::liste(), pour GET /membres
    [ ] Lire la recherche, le tri et la page comme en K3
    [ ] Vue membres/liste.php : un tableau avec le nom (lien vers la fiche), l'e-mail et « E-mail vérifié » (Oui ou Non) ; la pagination ; le message « Aucun membre trouvé » quand la liste est vide
[ ] 4. Écrire MembreController::fiche(string $id), pour GET /membres/@id:[0-9]+
    [ ] Appeler Membre::trouver ; si le résultat est null, appeler Flight::notFound()
    [ ] Charger les emprunts du membre en une seule requête : Emprunt::lister($db, ['membre_id' => (int) $id], 'date_emprunt', 'desc', 1, 10), et le total avec Emprunt::compter
    [ ] Vue membres/fiche.php : les informations du membre ; un tableau de ses emprunts (numéro avec lien vers la fiche, date d'emprunt, retour prévu, statut en texte) ; le message « Aucun emprunt » quand il n'y en a pas
    [ ] Si le total dépasse le nombre affiché, ajouter un lien « Voir tous les emprunts » vers /emprunts?recherche= suivi de l'e-mail du membre
    [ ] Un bouton « Nouvel emprunt pour ce membre » vers /emprunts/nouveau?membre=ID
[ ] 5. Brancher les routes dans routes.php avec GestionnaireMiddleware
    [ ] GET /membres vers liste
    [ ] GET /membres/@id:[0-9]+ vers fiche
[ ] 6. Tester
    [ ] La recherche trouve un membre par son nom ou son e-mail
    [ ] /membres/999 (numéro inexistant) et le numéro d'un gestionnaire affichent la page « Page introuvable »
    [ ] La fiche n'affiche ni mot de passe ni jeton, même dans le code source de la page
    [ ] Un membre qui ouvre /membres reçoit la page 403
[ ] 7. Envoyer : git commit -m "membres: liste et fiche", puis git push -u origin feature/membres, puis une pull request
Code à écrire (K4)
// app/models/Membre.php
class Membre {
    public int $id;
    public string $nom;
    public string $email;
    public ?string $email_verifie_le;

    public static function lister(PDO $db, string $recherche = '', string $tri = 'nom',
        string $sens = 'asc', int $page = 1, int $parPage = 10): array
    public static function compter(PDO $db, string $recherche = ''): int
    public static function trouver(PDO $db, int $id): ?Membre
}

// app/controllers/MembreController.php
class MembreController {
    public static function liste(): void               // GET /membres?recherche=&tri=&sens=&page=
    public static function fiche(string $id): void     // GET /membres/@id:[0-9]+
}

// Données envoyées à la vue liste : $membres, $recherche, $tri, $sens, $page, $nbPages
// Données envoyées à la vue fiche : $membre, $emprunts, $total
// Vues : membres/liste.php, membres/fiche.php
K5. Tableau de bord (vendredi 11), branche feature/tableau-de-bord
[ ] 1. Créer la branche et les fichiers
    [ ] git switch main, git pull, git switch -c feature/tableau-de-bord
    [ ] mkdir -p app/views/tableau
    [ ] touch app/controllers/TableauDeBordController.php app/views/tableau/index.php
[ ] 2. Écrire TableauDeBordController::afficher(), pour GET /tableau-de-bord
    [ ] Lire du et au (format 2026-12-08) ; valeurs par défaut : date('Y-m-01') (premier jour du mois) et date('Y-m-d') (aujourd'hui)
    [ ] Valider avec DateTime::createFromFormat('Y-m-d', ...) et vérifier que du n'est pas après au ; sinon afficher « Période invalide » et reprendre la période par défaut
    [ ] Calculer les indicateurs avec les mêmes fonctions que les listes, pour que les totaux soient identiques
        [ ] Livres au catalogue : Livre::compter($db, [])
        [ ] Livres disponibles : count(Emprunt::livresDisponibles($db))
        [ ] Emprunts en cours et en retard : Emprunt::compterParStatut($db)
        [ ] Membres : Membre::compter($db, '')
    [ ] Données du graphique : Emprunt::empruntsParCategorie($db, $du, $au), transformées en deux tableaux $etiquettes (catégories) et $valeurs (totaux)
    [ ] Noter l'heure du calcul avec date('d/m/Y H:i')
[ ] 3. Écrire la vue app/views/tableau/index.php
    [ ] Un formulaire GET avec deux champs date du et au et le bouton « Appliquer »
    [ ] Cinq cartes d'indicateurs (catalogue, disponibles, en cours, en retard, membres), chacune avec un libellé et un nombre
    [ ] Quand il y a des retards, une phrase « N emprunts sont en retard » avec un lien vers /emprunts?statut=en_retard
    [ ] Deux raccourcis : « Nouvel emprunt » vers /emprunts/nouveau et « Voir les retards »
    [ ] Un graphique en barres « Emprunts par catégorie » (code plus bas) et, juste dessous, les mêmes valeurs dans un tableau (catégorie, total) pour les personnes qui ne voient pas le graphique
    [ ] Quand il n'y a aucune donnée : « Aucun emprunt sur cette période » à la place du graphique
    [ ] En bas de page : « Chiffres calculés le jj/mm/aaaa à hh:mm. Graphique : emprunts du jj/mm/aaaa au jj/mm/aaaa. » avec les vraies dates
[ ] 4. Brancher la route GET /tableau-de-bord avec GestionnaireMiddleware
[ ] 5. Vérifier la cohérence des chiffres
    [ ] « En retard » du tableau de bord = nombre d'emprunts de la liste /emprunts?statut=en_retard
    [ ] « Livres au catalogue » = total de la liste /livres sans filtre
    [ ] Le total du graphique = nombre de livres empruntés sur la période
[ ] 6. Tester
    [ ] Un membre qui ouvre /tableau-de-bord reçoit la page 403
    [ ] Une période où du est après au affiche « Période invalide »
    [ ] Une période sans emprunt affiche « Aucun emprunt sur cette période »
[ ] 7. Envoyer : git commit -m "tableau de bord: indicateurs et graphique", puis git push -u origin feature/tableau-de-bord, puis une pull request
Code à écrire (K5)
// app/controllers/TableauDeBordController.php
class TableauDeBordController {
    public static function afficher(): void   // GET /tableau-de-bord?du=AAAA-MM-JJ&au=AAAA-MM-JJ
}

// $indicateurs = ['catalogue' => n, 'disponibles' => n, 'en_cours' => n, 'en_retard' => n, 'membres' => n]
// Données envoyées à la vue : $indicateurs, $etiquettes, $valeurs, $du, $au, $calculeLe, $erreur
// Vue : tableau/index.php
Graphique avec Chart.js, une bibliothèque JavaScript chargée depuis Internet (à justifier dans la note de recherche, ou à télécharger dans public/js/ si la démonstration se fait sans connexion) :
<canvas id="graphique" role="img" aria-label="Emprunts par catégorie"></canvas>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('graphique'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($etiquettes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        datasets: [{ label: 'Emprunts', data: <?= json_encode($valeurs) ?> }]
    }
});
</script>
Livrables hors code
Le cahier des charges demande, en plus de l'application : un dépôt Git avec un README, un script SQL avec un jeu de données, des maquettes, un schéma du modèle de données et une note de recherche. Ils se préparent en parallèle du code.
L1. Schéma du modèle de données (ensemble, mardi 8, après la migration)
[ ] 1. Dessiner les 5 tables (utilisateur, livre, categorie, emprunt, ligne_emprunt) dans FigJam ou sur dbdiagram.io
    [ ] Pour chaque table : les attributs, le type de chaque colonne, la clé primaire, les clés étrangères et les contraintes (UNIQUE, NOT NULL, CHECK)
    [ ] Relier les tables : une catégorie a plusieurs livres ; un membre a plusieurs emprunts ; un emprunt a plusieurs lignes ; chaque ligne concerne un livre
    [ ] Indiquer l'index unique partiel un_exemplaire_par_livre
[ ] 2. Exporter le schéma en image
    [ ] Créer le dossier docs et y enregistrer docs/schema-donnees.png
    [ ] L'ajouter à Git (git add docs) et l'inclure dans le README
L2. Maquettes dans Figma (Aina, jeudi 10 et lundi 14)
[ ] 1. Dessiner les écrans : Connexion, Liste des livres, Fiche d'un livre, Nouvel emprunt, Fiche d'un emprunt, Liste des emprunts, Liste des membres, Tableau de bord, Comptes
[ ] 2. Pour chaque écran, dessiner les états : normal, liste vide, erreur de formulaire, message de succès et chargement
[ ] 3. Dessiner le menu de chaque rôle : membre, gestionnaire, admin
[ ] 4. Créer une page de style avec les couleurs, les polices, les tailles de texte, les espacements et les boutons
[ ] 5. Mettre le lien Figma (en lecture seule) dans le README
L3. Note de recherche (jeudi 10 à lundi 14)
Fichier : docs/note-de-recherche.md. Pour chaque piste : la question, une réponse de 3 à 5 lignes et au moins une source fiable avec son lien (par exemple la documentation officielle de PHP, de SQLite, de Flight, OWASP ou MDN). Chaque valeur chiffrée s'appuie sur une source citée. Les points laissés ouverts sont signalés clairement.
Besoin
Pistes du cahier des charges
Responsable
Authentification
Comment stocker un mot de passe en sécurité ? Session ou jeton : quelle différence ?
Aina
Autorisation
Authentification et autorisation : quelle différence ? Où vérifier les droits ?
Aina
Navigation
Que désigne une route ? Comment traiter une adresse inexistante ?
Aina
Profil et paramètres
Quelles modifications demandent une vérification supplémentaire ?
Aina
Design d'interface
Persona et parcours utilisateur ; organisation d'un menu ; charte graphique ; grille, espacement et hiérarchie typographique ; contraste minimal et taille d'une zone tactile ; design system ; états d'un composant ; outils de maquette et test avec peu d'utilisateurs
Aina
Liste
Pagination côté client ou côté serveur ? Comment trier et filtrer sans tout charger ?
Karl
Détail
En quoi consiste le problème N+1 ? Comment réagir à un identifiant inexistant ?
Karl
Formulaire
Où valider les données ? Comment éviter le double envoi ?
Karl
Suppression
Suppression logique ou définitive ? Que devient une donnée liée ?
Karl
Tableau de bord
Quels indicateurs pour ce métier ? Quel graphique pour quelle donnée ?
Karl
Retour utilisateur
Quels états prévoir pour chaque écran ? Comment présenter une erreur sans détail technique ?
Karl
[ ] 1. Créer le fichier et y recopier le tableau ci-dessus comme plan
[ ] 2. Chacun répond à ses pistes (3 à 5 lignes et une source par piste)
[ ] 3. Justifier les choix techniques
    [ ] Aina : Flight, SQLite, PDO avec requêtes préparées, password_hash(), middlewares, transaction dans Emprunt::creer(), index unique partiel
    [ ] Karl : pagination avec LIMIT et OFFSET, suppression logique par archive_le, Chart.js
[ ] 4. Sourcer les valeurs chiffrées, ou les présenter comme un choix du binôme non sourcé
    [ ] 8 caractères minimum pour un mot de passe
    [ ] 5 essais puis blocage de 15 minutes
    [ ] 10 éléments par page
    [ ] 14 jours de durée d'emprunt (DUREE_EMPRUNT_JOURS)
    [ ] Contraste et taille de zone tactile utilisés dans les maquettes
[ ] 5. Écrire la section « Points ouverts »
    [ ] Le membre joue le rôle du client : il n'y a pas de table client séparée, contrairement au cahier des charges
    [ ] Le rôle est lu dans la session : un changement de rôle n'agit qu'à la prochaine connexion
    [ ] Chart.js est chargé depuis Internet
    [ ] Le journal des actions (niveau 3) n'est pas fait
L4. README (Aina, lundi 14)
[ ] 1. Mettre à jour README.md
    [ ] Installation, dans cet ordre : composer install, puis sqlite3 database/bibliotheque.db < database/schema.sql, puis < database/seed.sql, puis php database/creer_comptes_test.php, puis < database/seed_emprunts.sql
    [ ] Lancement : php -S localhost:8000 -t public, puis ouvrir http://localhost:8000
    [ ] Les comptes de test : un par rôle, avec l'e-mail et le mot de passe de test
    [ ] Le tableau des droits par rôle (copié de ce document)
    [ ] Les liens vers le schéma, les maquettes et la note de recherche
    [ ] Un rappel : ne jamais envoyer sur Git la base *.db ni le dossier vendor/
[ ] 2. Tester le README : une personne extérieure au projet, ou un nouveau dossier git clone, doit réussir à lancer l'application en suivant seulement ces étapes
Planning, fusion et tests
Planning de la semaine (dates proposées)
Jour
Aina
Karl
Ensemble
Mardi 8
A1 menu, début de A2 modèle Emprunt
K1 catégories
Migration SQL et schéma des données (L1)
Mercredi 9
Fin de A2 (fusion avant midi), A3 enregistrer un emprunt
K2 disponibilité et règle d'archivage
Fusion intermédiaire le soir
Jeudi 10
A4 fiche et retour, début de L2 maquettes
K3 listes d'emprunts, K4 membres

Vendredi 11
A5 comptes
K5 tableau de bord
Première fusion complète le soir
Lundi 14
Fin de L2, L4 README, L3 note de recherche
L3 note de recherche
Tests croisés sur un clone neuf
Mardi 15
Fusion finale et répétition de la démonstration
Fusion finale et répétition de la démonstration
Deadline à 18 h
Fusion
[ ] Chaque soir : pousser sa branche et dire à l'autre ce qui est fini ou bloqué
[ ] Mercredi midi : fusion du modèle Emprunt (A2) dans main, relue par Karl
[ ] Vendredi soir : toutes les branches sont fusionnées dans main, chaque fusion relue par l'autre
[ ] Lundi : faire un git clone neuf dans un autre dossier, suivre le README pour créer la base et lancer l'application, puis relancer tous les scénarios
[ ] Mardi : corriger ce qui a échoué, puis répéter la démonstration
Scénarios de test
N°
Scénario
Résultat attendu
1
Un visiteur ouvre /emprunts
Redirection vers la connexion
2
Un membre ouvre /emprunts, /membres, /categories, /tableau-de-bord ou /admin/utilisateurs
Page 403 « Accès refusé »
3
Un membre ouvre la fiche d'un emprunt qui n'est pas le sien
Page « Page introuvable »
4
Un membre ouvre /mes-emprunts?membre_id=3
Seuls ses propres emprunts s'affichent
5
Le gestionnaire enregistre un emprunt de deux livres pour un membre
Message de succès, fiche de l'emprunt, les deux livres affichés « Emprunté » dans la liste
6
Deux onglets enregistrent le même livre
Le deuxième enregistrement est refusé avec un message
7
Le gestionnaire marque un livre comme rendu
Le livre redevient disponible ; quand tous les livres sont rendus, le statut devient « Terminé »
8
Un emprunt a un retour prévu dans le passé (voir la commande plus bas)
Statut « En retard » dans la liste et dans le tableau de bord
9
Le gestionnaire archive un livre emprunté
Refusé avec un message, le livre reste dans la liste
10
Le gestionnaire archive un livre disponible après confirmation
Le livre disparaît de la liste et apparaît dans la corbeille
11
L'admin passe un membre en gestionnaire
Message de succès ; le changement agit à la reconnexion de ce compte
12
L'admin tente de changer son propre rôle
Pas de formulaire sur sa ligne ; une demande envoyée à la main est refusée
13
Comparer les totaux du tableau de bord et des listes
Les nombres sont identiques
14
Le gestionnaire envoie le formulaire d'emprunt sans livre coché
Erreur sous le champ, saisie conservée
15
Une adresse inexistante est saisie
Page 404
Commande pour le scénario 8 (remplacer le numéro de l'emprunt) :
sqlite3 database/bibliotheque.db "UPDATE emprunt SET date_retour_prevue = '2026-01-01 23:59:59' WHERE id = 1;"
Le sprint est terminé quand ces 15 scénarios passent sur main après un clone neuf.
Répétition de la démonstration (mardi 15)
Le cahier des charges attend cet enchaînement. Les deux membres du binôme le répètent : chacun doit savoir tout présenter.
[ ] 1. S'inscrire comme membre, puis se connecter
[ ] 2. Se connecter en gestionnaire, ouvrir la fiche d'un membre (le « client ») et lui enregistrer un emprunt (la « commande »)
[ ] 3. Filtrer une liste, par exemple les emprunts « En retard » ou les livres d'une catégorie
[ ] 4. Tenter une action interdite : un membre ouvre /emprunts et reçoit la page 403
[ ] 5. Archiver un livre avec confirmation
[ ] 6. Consulter le tableau de bord
En cas de retard, reporter dans cet ordre : A5 comptes, puis K4 membres, puis le graphique de K5 (en gardant les indicateurs). Les emprunts (A2 à A4, K3), les catégories (K1) et les livrables hors code sont demandés par le cahier des charges : ne pas les reporter.