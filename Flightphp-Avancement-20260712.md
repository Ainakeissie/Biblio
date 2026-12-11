# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) |Ainakeissie |
| ETU 1 (numéro étudiant du membre 1) | ETU004133 |
| Membre 2 (nom, prénom) | karl2719 |
| ETU 2 (numéro étudiant du membre 2) | ETU004061 |
| Contexte choisi (gargote, papeterie, autre) | Bibliothèque |
| Nom du projet | Biblio |
| Adresse du dépôt Git | https://github.com/Ainakeissie/Biblio.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 2026-12-05 (première trace Git) |
| 2 | Environnement installé | Terminé | Date non consignée |
| 3 | Premier « Hello » avec Flight | Terminé | 2026-12-05 (squelette initial) |
| 4 | Cahier des charges lu et note de recherche commencée | En cours | — |
| 5 | Modèle de données et base SQLite | En cours | — |
| 6 | Première entité de bout en bout (livres) | En cours | — |
| 7 | Authentification et rôles | En cours | — |
| 8 | Maquettes et retours visuels | En cours | — |
| 9 | Jalon de fin de séance | En cours | — |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** Aina a mis en place le dépôt et le socle initial ; Karl a rejoint le dépôt partagé et a pris en charge la partie livres, selon les tâches et l’historique Git.

**Difficultés rencontrées :** Aucune difficulté de cette étape n’est consignée dans le suivi ou les commits.

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.3)
- [x] Composer installé (version : 2.7.1)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** Aucune difficulté d’installation n’est consignée. Les versions et l’extension indiquées dans la checklist n’ont pas été revérifiées pendant cette mise à jour.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / ~~squelette~~ (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**
1. Le navigateur envoie une requête HTTP à l'URL de la route.
2. FlightPHP traite la requête et appelle la fonction associée à la route.
3. La fonction retourne une réponse qui est affichée dans le navigateur.

---

## Étape 4 : Cahier des charges et note de recherche

- [ ] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur (membre) | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Accueil, inscription, connexion, vérification d’e-mail et mot de passe oublié | Oui | Oui | Oui | Oui |
| Consulter, rechercher et ouvrir les fiches des livres actifs | Non | Oui | Oui | Oui |
| Consulter et modifier son profil, changer son mot de passe | Non | Oui | Oui | Oui |
| Ajouter, modifier, archiver et restaurer des livres ; ouvrir la corbeille | Non | Non | Oui | Oui |
| Gérer les comptes et attribuer les rôles (prévu au sprint 2) | Non | Non | Non | Oui |

*Dans le projet, « utilisateur » correspond au rôle membre. Cette matrice reprend le sprint 1 de to_do.md. Le contrôleur des livres vérifie le rôle pour les actions de gestion et les middlewares existent, mais public/index.php ne charge pas routes_livres.php et les déclarations de middleware de ces routes sont commentées. Le contrôle d’accès des routes de livres reste donc à brancher et à vérifier ; la gestion des comptes est prévue au sprint 2.*

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en sécurité ? | Ne pas conserver le mot de passe en clair : utiliser un hachage dédié aux mots de passe.<br>password_hash() stocke les informations nécessaires à la vérification dans le hachage ; password_verify() permet de vérifier une saisie.<br>Utilisateur::creer() et la connexion appliquent cette méthode. | [Manuel PHP : hachage des mots de passe](https://www.php.net/manual/en/faq.passwords.php) |
| Session ou jeton : quelle différence ? | Une session PHP conserve côté serveur l’état de connexion associé au navigateur ; Biblio y garde user_id et role.<br>Le projet emploie des jetons aléatoires pour des actions ponctuelles, comme vérifier un e-mail ou réinitialiser un mot de passe.<br>Ces jetons ont un type et une expiration, puis sont effacés après usage. | [Manuel PHP : sessions](https://www.php.net/manual/en/book.session.php) ; [Manuel PHP : random_bytes()](https://www.php.net/manual/en/function.random-bytes.php) |
| Authentification et autorisation : quelle différence, et où vérifier les droits ? | L’authentification établit qui est connecté ; l’autorisation détermine les actions permises à cette personne.<br>Le serveur doit contrôler les droits à chaque requête protégée ; masquer un lien de menu ne protège pas une URL saisie directement.<br>Biblio possède des middlewares et des contrôles dans le contrôleur des livres, mais les routes de livres ne sont pas chargées par le point d’entrée. | [OWASP : Authorization Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html) ; [FlightPHP : middleware](https://docs.flightphp.com/en/v3/learn/middleware) |
| Que désigne une route ? Comment traiter une adresse inexistante ? | Une route associe une méthode HTTP et un chemin à une action de l’application.<br>Flight permet de définir une réponse notFound ; Biblio a une page 404 et le contrôleur des livres l’appelle pour un identifiant absent.<br>Les routes livres sont toutefois décrites dans un fichier qui n’est pas encore chargé par public/index.php. | [Documentation FlightPHP : routage](https://docs.flightphp.com/en/v3/learn/routing) |
| Pagination côté client ou côté serveur ? Comment trier et filtrer sans tout charger ? | La pagination côté serveur demande à la base seulement les lignes de la page, avec LIMIT et OFFSET, et calcule le total séparément.<br>Biblio filtre par titre, auteur et catégorie ; recherche, tri et page sont conservés dans l’adresse.<br>Le modèle limite les colonnes de tri autorisées et normalise le sens en ASC ou DESC. | [Documentation SQLite : SELECT, ORDER BY, LIMIT et OFFSET](https://www.sqlite.org/lang_select.html) |
| Comment transmettre les recherches à SQL sans injection ? | Les requêtes préparées séparent le SQL des valeurs fournies par l’utilisateur et PDO recommande des marqueurs pour ces valeurs.<br>Biblio lie les filtres, la limite et le décalage à la requête au lieu de les concaténer au SQL.<br>Les noms de colonnes et le sens du tri sont choisis dans une liste autorisée, car ils ne se remplacent pas par des paramètres. | [Manuel PHP : PDO::prepare()](https://www.php.net/manual/en/pdo.prepare.php) |

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier schema.sql écrit
- [x] Fichier seed.sql avec des données de démonstration
- [ ] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

Le schéma prévoit Utilisateur (identifiant, nom, e-mail unique, mot de passe haché, rôle et champs de vérification), Livre (identifiant, titre, auteur, ISBN unique et archive_le) et Emprunt (liens vers utilisateur et livre, dates d’emprunt et de retour). Les clés étrangères sont déclarées et PDO active PRAGMA foreign_keys. L’archivage d’un livre est logique : archive_le est renseigné puis vidé lors de la restauration. Le seed contient 30 livres.

Sur dev, `app/config/db.php` et le README ciblent `database/database.db`, tandis que l’instruction initiale de `to_do.md` indique `database/bibliotheque.db`. La contrainte `role` de `schema.sql` accepte `admin` et `membre`, mais pas `gestionnaire`, rôle utilisé par le script de comptes de test. Les fichiers `.db` sont absents de l’arbre suivi par Git : la création effective d’une base par les scripts n’est donc pas attestée par la branche. En revanche, le `to_do.md` de dev coche la connexion SQLite et le code enregistre PDO avec le chemin documenté dans le README. Aucun schéma dessiné n’a été trouvé.

**Difficultés rencontrées :** La contrainte de rôle et le nom de base indiqué dans `to_do.md` restent à harmoniser avec le schéma, le script de comptes et la configuration. La création reproductible de la base n’est pas démontrée par un clone propre.

## Étape 6 : Première entité de bout en bout (livres)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 2026-12-06 | ETU004061 |
| Pagination | [x] | 2026-12-06 | ETU004061 |
| Détail | [x] | 2026-12-06 | ETU004061 |
| Page 404 pour un identifiant inexistant | [x] | 2026-12-06 | les deux |
| Formulaire de création avec validation côté serveur | [x] | 2026-12-06 au 2026-12-07 | ETU004061 |
| Modification | [x] | 2026-12-06 au 2026-12-07 | ETU004061 |
| Archivage (suppression logique) avec confirmation | [x] | 2026-12-06 | ETU004061 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

Le contexte bibliothèque remplace l’entité générique « clients » par « livres » ; aucune entité client n’est présente. Les livres sont répartis entre modèle, service, contrôleur et vues. Les recherches et tris sont traités côté serveur avec des requêtes PDO préparées ; les colonnes de tri sont autorisées par liste. Les formulaires valident les champs côté serveur, conservent les valeurs en cas d’erreur, utilisent un jeton CSRF et redirigent après enregistrement. La suppression est un archivage réversible avec archive_le. Ces éléments sont cochés dans to_do.md, mais l’ensemble n’est pas encore démontrable car routes_livres.php n’est pas chargé par le point d’entrée.

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 2, ETU 1 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 2026-12-05 | ETU004133 |
| Connexion avec mot de passe haché | [x] | 2026-12-06 | ETU004133 |
| Déconnexion | [x] | 2026-12-06 | ETU004133 |
| Protection des pages selon le rôle | [x] | 2026-12-06 | ETU004133 |
| Contrôle des droits sur chaque route | [ ] | À finaliser | les deux |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

Aucun scénario de sécurité n’est consigné comme exécuté dans le dépôt ; les scénarios de K6 dans `to_do.md` restent décochés. Le groupe du profil utilise `AuthMiddleware` et `LivreController` contient des vérifications de rôle. Cependant, `public/index.php` ne charge pas `routes_livres.php` et les middlewares de gestion indiqués dans ce fichier sont commentés. L’exemple de route d’administration dans `routes.php` est également commenté. Il faut brancher les routes et vérifier les accès directs avec visiteur, membre, gestionnaire et admin.

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** Sur dev, les pages utilisent un layout HTML partagé, un menu conditionnel selon la connexion et le rôle, ainsi que des vues pour les listes, fiches et formulaires. Les messages flash et l’état « Aucun livre trouvé » donnent un retour après les actions. Aucun fichier de maquette, feuille de style ou document de charte graphique n’est présent dans l’arbre de la branche.

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] README expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des livres affichée depuis la base

**Adresse du dernier commit de dev : [1bbc1e2](https://github.com/Ainakeissie/Biblio/commit/1bbc1e2) (2026-12-08).**

Le README décrit l’installation et le lancement, crée `database/database.db` avec `schema.sql` et démarre le serveur avec `php -S localhost:8000 -t public` : cette tâche est donc cochée. L’instruction de `to_do.md` qui nomme `database/bibliotheque.db` reste à harmoniser ; aucune base `.db` n’est suivie dans la branche, donc sa création par script sur un clone neuf n’est pas prouvée. `routes_livres.php` n’est pas chargé par `public/index.php` : l’affichage effectif de la liste depuis la base reste à vérifier. Le livrable utilise les livres à la place de l’entité générique « clients ».

## Journal de séance

Une ligne par séance de travail. Les dates ci-dessous proviennent des commits ; la durée n’est pas consignée.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-05 | Non consignée | Première trace Git ; socle Flight, connexion PDO, helpers et début de l’authentification (Aina). | Finaliser les comptes, les rôles et l’entité métier. | Aucun blocage de séance consigné. |
| 2026-12-06 | Non consignée | Authentification, middlewares, jetons et profil (Aina) ; données et fonctions de livres, liste, pagination, détails et formulaires (Karl). | Brancher et vérifier toutes les routes ; harmoniser la contrainte de rôle et le nom de la base. | Écarts entre le schéma, les routes et la configuration. |
| 2026-12-07 | Non consignée | Archivage/restauration, contrôles d’accès de gestion et compléments de l’interface livres (Karl). | Exécuter les scénarios K6 et vérifier les accès directs. | Les tests K6 ne sont pas cochés dans `to_do.md`. |
| 2026-12-08 | Non consignée | Fusion des branches auth et livres, puis mises à jour de suivi sur dev (Aina et Karl, selon les commits). | Brancher les routes des livres, harmoniser les chemins et exécuter les scénarios de sécurité. | Les routes de livres ne sont pas chargées par le point d’entrée. |

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Aina (ANDRIANASOLO Maminiaina) | Dépôt et socle initial ; configuration PDO/helpers/routes ; inscription, connexion, déconnexion, middlewares, vérification d’e-mail, réinitialisation du mot de passe et profil. |
| Karl (RAVOHITSOA Rinah Karl) | Modèle et service Livre, données de démonstration, liste avec recherche/tri/pagination, détail, formulaires, archivage/restauration et vues de livres. |

## Bilan du binôme

**Points réussis :** Le dépôt partagé contient un squelette Flight, une séparation entre modèles, services, contrôleurs et vues, des parcours d’authentification, un profil et plusieurs fonctions de gestion des livres. Les requêtes de recherche et de gestion utilisent PDO, et les livres peuvent être archivés puis restaurés.

**Difficultés principales du projet :** L’adaptation du sujet générique à une bibliothèque a remplacé les clients par les livres. La contrainte de rôle de `schema.sql` ne permet pas le rôle gestionnaire ; `public/index.php` ne charge pas les routes des livres ; le chemin de base indiqué dans `to_do.md` ne concorde pas avec `db.php` et le README. Les scénarios de sécurité et de fin de sprint ne sont pas consignés comme testés.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Une route relie une méthode et une adresse à un contrôleur. Les paramètres GET conservent recherche, filtre, tri et pagination ; les formulaires POST envoient les modifications. PDO prépare les requêtes et lie les valeurs. La session conserve l’identité et le rôle, tandis que le serveur doit vérifier les droits sur chaque action protégée.

**Points à reprendre avec l'enseignant :** Confirmer que les livres remplacent bien l’entité « clients » dans le livrable ; valider la matrice des rôles et l’ajout de gestionnaire dans la contrainte SQL ; harmoniser le chemin SQLite documenté dans `to_do.md` ; revoir l’activation des routes et les tests d’accès avant la démonstration.
