# JobConnect · Documentation technique et fonctionnelle

[Architecture](#architecture) · [Installation](#installation) · [Parcours](#parcours) · [Routes](#routes) · [Catalogue](#catalogue) · [Fichiers locaux](#locaux)

Les chemins partent de la racine du dépôt. Chaque titre de dossier précise le contexte des fichiers qui suivent. Cliquer sur un chemin ouvre sa source. Pour retrouver une action, rechercher son URL dans le tableau des routes puis son contrôleur dans le catalogue.

## Architecture

JobConnect met en relation candidats et entreprises. Laravel 13 traite les requêtes et gère les données via Eloquent. Inertia 3 relie les réponses PHP aux pages React 19. Vite 8 compile l’interface avec Tailwind CSS 4. Les versions indiquées correspondent aux contraintes des manifestes.

```text
Navigateur → backend/public/index.php → bootstrap/app.php → routes/web.php
    → contrôle de session et de rôle → contrôleur → modèles ↔ MySQL
    → données de page Inertia → frontend/src/app.jsx → pages → composants
```

**Exemple de lecture** — Pour `GET /offres?city=Rabat&contract=CDI`, `PublicController::jobs` récupère les filtres et les sociétés, applique `Job::scopeFilter`, trie par date puis identifiant et pagine par neuf. Les liens conservent les paramètres. `PageData::job` prépare chaque offre. Le nom `Jobs/Index` désigne `frontend/src/pages/Jobs/Index.jsx`. Le même écran sert à plusieurs rôles, donc vérifier aussi les données envoyées par le contrôleur concerné.

Au premier chargement, `resources/views/app.blade.php` fournit le HTML et charge `src/app.jsx`. Ensuite Inertia peut remplacer la page et ses propriétés sans recharger le document. `HandleInertiaRequests` partage `auth.user` (id, nom, rôle), `feedback`, les liens et les types de contrat. Lors d’un changement de session, il peut imposer une nouvelle navigation complète.

## Installation

Depuis la racine, prévoir PHP compatible avec `^8.3`, Composer, MySQL et Node.js avec npm. Pour une nouvelle installation locale sous PowerShell, créer une base dédiée et exécuter les commandes suivantes.

```powershell
Set-Location backend
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
```

Renseigner `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD` dans `backend/.env`. Générer la clé avec `php artisan key:generate` uniquement si `APP_KEY` est vide. Vérifier la base cible avant la migration.

```powershell
php artisan migrate
Set-Location ../frontend
npm ci
npm run build
Set-Location ../backend
php artisan serve --host=127.0.0.1 --port=8000
```

Ouvrir http://127.0.0.1:8000. Sur Windows, le lanceur à la racine démarre aussi le serveur. Pour modifier le JSX ou le CSS en direct, lancer `npm run dev` dans un autre terminal depuis `frontend/`. En cas de page sans styles, vérifier le serveur Vite ou reconstruire `backend/public/build/manifest.json`.

**Données initiales** — Depuis `backend/`, `php artisan db:seed` appelle `AdminSeeder`, qui crée ou met à jour le compte identifié par `ADMIN_EMAIL`, réinitialise son mot de passe depuis `ADMIN_PASSWORD` et le réactive. `ADMIN_NAME` est facultatif. En environnement `local` ou `testing`, définir aussi `DEMO_ACCOUNT_PASSWORD` avant de lancer la commande pour charger les deux jeux de démonstration.

**Vérifications** — `php artisan route:list --except-vendor` affiche les routes applicatives. Avant `php artisan test`, contrôler que MySQL cible une base de test isolée (`jobconnect_test` dans `backend/phpunit.xml`). Les tests peuvent recréer les tables. Depuis `frontend/`, `npm run test:browser` vérifie la base `jobconnect_test`, lance `db:seed` puis pilote Edge par défaut via Playwright. `JC_BROWSER` choisit le canal, `JC_SCREENSHOTS` active les captures et `JC_SCREENSHOT_DIR` change leur destination.

## Parcours

### Comptes et profils

L’inscription accepte `candidate` et `recruiter`, un courriel unique et un mot de passe confirmé d’au moins huit caractères. `AuthController::register` crée le compte et le profil associé dans une transaction puis ouvre la session. La connexion refuse un compte suspendu et régénère la session après succès. Le paramètre `offre` de la page de connexion mémorise la fiche à retrouver. Sinon `dashboardRouteName()` oriente vers le tableau de bord du rôle. La déconnexion invalide la session et renouvelle le jeton CSRF.

### Données et relations

```text
users ── 0 ou 1 candidate_profiles ── plusieurs applications
users ── 0 ou 1 company_profiles   ── plusieurs jobs ── plusieurs applications
```

Les profils référencent `users.id` par `user_id`. Une offre appartient à une entreprise par `company_profile_id`. Une candidature associe `candidate_profile_id` et `job_id`. La contrainte unique sur ce couple protège contre un double dépôt. Les colonnes détaillées figurent sous `backend/database/migrations/`.

### Publication et recherche

Le recruteur crée une offre pour son entreprise. `StoreJobRequest` exige le titre, la ville, le contrat (CDI, CDD ou Stage), la description, les prérequis et les deux dates. Le salaire est facultatif. L’échéance doit être égale ou postérieure à la publication. La création initialise `published`. Fermer passe à `closed` et rouvrir remet `published`.

L’accueil sélectionne les trois dernières offres publiées et compte séparément les offres ouvertes. Le catalogue public filtre les offres publiées, y compris celles dont le délai est dépassé. Le catalogue candidat exige aussi une échéance au moins égale à la date du jour. La recherche textuelle porte sur le titre, la description, les prérequis et le nom de l’entreprise. Le catalogue public accepte également `sector`. Une réouverture ne prolonge pas le délai.

### Dépôt et décision

1. `Apply.jsx` transmet le dossier. `StoreApplicationRequest` exige un PDF de 5 120 Kio maximum et limite la motivation facultative à 3 000 caractères.
2. `Candidate/ApplicationController::store` vérifie que l’offre est publiée, non supprimée et encore valable. Un doublon renvoie vers le dossier existant.
3. Le contrôleur dépose le PDF sur le disque `local` dans `cvs/` et écrit le chemin, la date et le statut `pending`. Si la création en base lève une exception, il efface le fichier déposé.
4. Le candidat suit ses dossiers par statut. Le recruteur de l’entreprise concernée peut accepter (`accepted`) ou refuser (`rejected`) une demande en attente. Toute nouvelle décision sur une demande traitée est refusée.
5. `ApplicationPolicy::downloadCv` reprend la règle de consultation. Seuls le candidat propriétaire et le recruteur concerné y ont accès. Le contrôleur renvoie 404 si le fichier manque et sert le PDF sous un nom dérivé du candidat.

### Administration

L’administrateur peut suspendre ou réactiver des comptes ordinaires. Les comptes administrateurs sont protégés. Il peut changer le statut d’une offre et la supprimer. `Job` utilise `SoftDeletes`, donc la suppression renseigne `deleted_at`. La relation `Application::job` inclut les offres supprimées avec `withTrashed()` pour préserver l’historique.

## Routes

Les 43 routes de `backend/routes/web.php` sont regroupées par accès. Les routes GET acceptent aussi HEAD. Les accolades indiquent les objets résolus par Laravel. Le contrôle de rôle précède les vérifications de propriété. `/up` est la sonde configurée séparément dans `bootstrap/app.php`.

Les contrôleurs sont relatifs à `backend/app/Http/Controllers/`. La dernière colonne indique la page rendue directement. Un tiret signale une réponse sans rendu direct, par exemple une redirection ou un téléchargement.


### Accès public et session

| Méthode et chemin | Nom | Contrôleur et action | Page Inertia |
|---|---|---|---|
| `GET /` public | `home` | `PublicController@home` | `Public/Home` |
| `GET /a-propos` public | `about` | `PublicController@about` | `Public/About` |
| `GET /candidatures/{application}/cv` session active | `applications.cv.download` | `ApplicationCvController@download` | — |
| `GET /connexion` invité | `login` | `Auth/AuthController@showLogin` | `Auth/Login` |
| `POST /connexion` invité | `login.store` | `Auth/AuthController@login` | — |
| `POST /deconnexion` connecté | `logout` | `Auth/AuthController@logout` | — |
| `GET /inscription` invité | `register` | `Auth/AuthController@showRegister` | `Auth/Register` |
| `POST /inscription` invité | `register.store` | `Auth/AuthController@register` | — |
| `GET /mon-espace` session active | `dashboard` | `Redirection selon le rôle` | — |
| `GET /offres` public | `jobs.index` | `PublicController@jobs` | `Jobs/Index` |
| `GET /offres/{job}` public | `jobs.show` | `PublicController@showJob` | `Jobs/Show` |

### Candidat actif

| Méthode et chemin | Nom | Contrôleur et action | Page Inertia |
|---|---|---|---|
| `GET /candidate/candidatures` | `candidate.applications.index` | `Candidate/ApplicationController@index` | `Applications/Index` |
| `GET /candidate/candidatures/{application}` | `candidate.applications.show` | `Candidate/ApplicationController@show` | `Applications/Show` |
| `GET /candidate/dashboard` | `candidate.dashboard` | `Candidate/DashboardController@index` | `Dashboard` |
| `GET /candidate/offres` | `candidate.jobs.index` | `Candidate/JobController@index` | `Jobs/Index` |
| `POST /candidate/offres/{job}/postuler` | `candidate.applications.store` | `Candidate/ApplicationController@store` | — |
| `GET /candidate/profil` | `candidate.profile.show` | `Candidate/ProfileController@show` | `Profile/Show` |
| `PUT /candidate/profil` | `candidate.profile.update` | `Candidate/ProfileController@update` | — |
| `GET /candidate/profil/modifier` | `candidate.profile.edit` | `Candidate/ProfileController@edit` | `Profile/Edit` |

### Recruteur actif

| Méthode et chemin | Nom | Contrôleur et action | Page Inertia |
|---|---|---|---|
| `GET /recruiter/candidatures` | `recruiter.applications.index` | `Recruiter/ApplicationController@index` | — |
| `GET /recruiter/candidatures/{application}` | `recruiter.applications.show` | `Recruiter/ApplicationController@show` | `Applications/Show` |
| `PATCH /recruiter/candidatures/{application}/accepter` | `recruiter.applications.accept` | `Recruiter/ApplicationController@accept` | — |
| `PATCH /recruiter/candidatures/{application}/refuser` | `recruiter.applications.reject` | `Recruiter/ApplicationController@reject` | — |
| `GET /recruiter/dashboard` | `recruiter.dashboard` | `Recruiter/DashboardController@index` | — |
| `GET /recruiter/entreprise` | `recruiter.company.edit` | `Recruiter/CompanyProfileController@edit` | `Profile/Edit` |
| `PUT /recruiter/entreprise` | `recruiter.company.update` | `Recruiter/CompanyProfileController@update` | — |
| `GET /recruiter/offres` | `recruiter.jobs.index` | `Recruiter/JobController@index` | `Jobs/Index` |
| `POST /recruiter/offres` | `recruiter.jobs.store` | `Recruiter/JobController@store` | — |
| `GET /recruiter/offres/nouvelle` | `recruiter.jobs.create` | `Recruiter/JobController@create` | `Jobs/Edit` |
| `GET /recruiter/offres/{job}` | `recruiter.jobs.show` | `Recruiter/JobController@show` | `Jobs/Show` |
| `PUT /recruiter/offres/{job}` | `recruiter.jobs.update` | `Recruiter/JobController@update` | — |
| `DELETE /recruiter/offres/{job}` | `recruiter.jobs.destroy` | `Recruiter/JobController@destroy` | — |
| `PATCH /recruiter/offres/{job}/fermer` | `recruiter.jobs.close` | `Recruiter/JobController@close` | — |
| `GET /recruiter/offres/{job}/modifier` | `recruiter.jobs.edit` | `Recruiter/JobController@edit` | `Jobs/Edit` |
| `PATCH /recruiter/offres/{job}/rouvrir` | `recruiter.jobs.reopen` | `Recruiter/JobController@reopen` | — |

### Administrateur actif

| Méthode et chemin | Nom | Contrôleur et action | Page Inertia |
|---|---|---|---|
| `GET /admin/dashboard` | `admin.dashboard` | `Admin/DashboardController@index` | `Dashboard` |
| `GET /admin/offres` | `admin.jobs.index` | `Admin/JobController@index` | `Jobs/Index` |
| `GET /admin/offres/{job}` | `admin.jobs.show` | `Admin/JobController@show` | `Jobs/Show` |
| `DELETE /admin/offres/{job}` | `admin.jobs.destroy` | `Admin/JobController@destroy` | — |
| `PATCH /admin/offres/{job}/statut` | `admin.jobs.toggle-status` | `Admin/JobController@toggleStatus` | — |
| `GET /admin/utilisateurs` | `admin.users.index` | `Admin/UserController@index` | `Users/Index` |
| `GET /admin/utilisateurs/{user}` | `admin.users.show` | `Admin/UserController@show` | `Users/Show` |
| `PATCH /admin/utilisateurs/{user}/statut` | `admin.users.toggle` | `Admin/UserController@toggleStatus` | — |

## Catalogue

[À la racine](#racine) · [Laravel](#laravel) · [Documents](#documents) · [React](#react) · [Archives](#archives)

Les chemins incluent les sources locales en cours de modification. Les fichiers générés, dépendances et données privées sont regroupés en fin de document. Ce guide lui-même se trouve dans `docs/DOCUMENTATION.md`.


### Racine

#### `./` · Pilotage du projet

| Fichier | Rôle et fonctionnement |
|---|---|
| [`.gitignore`](../.gitignore) | Exclut les fichiers locaux et générés du suivi Git. |
| [`CAHIER_DES_CHARGES.md`](../CAHIER_DES_CHARGES.md) | Définit les besoins, les fonctionnalités attendues et les contraintes. |
| [`CAHIER_DE_GESTION.md`](../CAHIER_DE_GESTION.md) | Décrit l’organisation, la planification et le suivi du projet. |
| [`Lancer JobConnect.bat`](../Lancer%20JobConnect.bat) | Démarre Artisan sur le port 8000 et ouvre le navigateur sous Windows. |
| [`README.md`](../README.md) | Présente le périmètre et les instructions du projet ou du module. |

#### `.vscode/` · Tâches de l’éditeur

| Fichier | Rôle et fonctionnement |
|---|---|
| [`.vscode/tasks.json`](../.vscode/tasks.json) | Déclare la tâche de lancement Laravel dans VS Code. |

### Laravel

#### `backend/` · Application Laravel et configuration serveur

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/.editorconfig`](../backend/.editorconfig) | Harmonise encodage, indentation et fins de ligne. |
| [`backend/.env.example`](../backend/.env.example) | Sert de modèle de configuration pour une installation locale. |
| [`backend/.gitattributes`](../backend/.gitattributes) | Règle le traitement des fichiers par Git, notamment les fins de ligne. |
| [`backend/.gitignore`](../backend/.gitignore) | Exclut les fichiers locaux et générés du suivi Git. |
| [`backend/README.md`](../backend/README.md) | Présente le périmètre et les instructions du projet ou du module. |
| [`backend/artisan`](../backend/artisan) | Lance les commandes Laravel depuis le terminal. |
| [`backend/composer.json`](../backend/composer.json) | Déclare PHP, les bibliothèques, les scripts et le chargement PSR-4. |
| [`backend/composer.lock`](../backend/composer.lock) | Fige les versions des paquets PHP installés par Composer. |
| [`backend/phpunit.xml`](../backend/phpunit.xml) | Configure les suites et les variables de test de PHPUnit. |

#### `backend/app/` · Code applicatif PHP

#### `backend/app/Http/` · Traitement des requêtes HTTP

#### `backend/app/Http/Controllers/` · Actions associées aux routes

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/app/Http/Controllers/ApplicationCvController.php`](../backend/app/Http/Controllers/ApplicationCvController.php) | Vérifie les droits et la présence du PDF avant de le servir en téléchargement. Fonctions — `download`. |
| [`backend/app/Http/Controllers/Controller.php`](../backend/app/Http/Controllers/Controller.php) | Classe parente des contrôleurs HTTP. |
| [`backend/app/Http/Controllers/PublicController.php`](../backend/app/Http/Controllers/PublicController.php) | Prépare l’accueil, le catalogue filtré, le détail des offres et la présentation. Fonctions — `home`, `jobs`, `showJob`, `about`. Vues — `Public/Home`, `Jobs/Index`, `Jobs/Show`, `Public/About`. |

#### `backend/app/Http/Controllers/Admin/` · Administration des comptes et offres

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/app/Http/Controllers/Admin/DashboardController.php`](../backend/app/Http/Controllers/Admin/DashboardController.php) | Calcule les indicateurs du tableau de bord du rôle indiqué par le dossier. Fonctions — `index`. Vues — `Dashboard`. |
| [`backend/app/Http/Controllers/Admin/JobController.php`](../backend/app/Http/Controllers/Admin/JobController.php) | Consulte les offres, change leur statut et les supprime. Fonctions — `show`, `index`, `toggleStatus`, `destroy`. Vues — `Jobs/Show`, `Jobs/Index`. |
| [`backend/app/Http/Controllers/Admin/UserController.php`](../backend/app/Http/Controllers/Admin/UserController.php) | Liste les comptes, affiche leurs profils et suspend ou réactive les comptes autorisés. Fonctions — `index`, `show`, `toggleStatus`. Vues — `Users/Index`, `Users/Show`. |

#### `backend/app/Http/Controllers/Auth/` · Authentification et inscription

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/app/Http/Controllers/Auth/AuthController.php`](../backend/app/Http/Controllers/Auth/AuthController.php) | Affiche les formulaires, crée le compte et son profil, ouvre et termine les sessions. Fonctions — `showLogin`, `login`, `showRegister`, `register`, `logout`. Vues — `Auth/Login`, `Auth/Register`. |

#### `backend/app/Http/Controllers/Candidate/` · Espace du candidat

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/app/Http/Controllers/Candidate/ApplicationController.php`](../backend/app/Http/Controllers/Candidate/ApplicationController.php) | Dépose le CV, prévient les doublons et suit les candidatures du profil. Fonctions — `index`, `show`, `store`. Vues — `Applications/Index`, `Applications/Show`. |
| [`backend/app/Http/Controllers/Candidate/DashboardController.php`](../backend/app/Http/Controllers/Candidate/DashboardController.php) | Calcule les indicateurs du tableau de bord du rôle indiqué par le dossier. Fonctions — `index`. Vues — `Dashboard`. |
| [`backend/app/Http/Controllers/Candidate/JobController.php`](../backend/app/Http/Controllers/Candidate/JobController.php) | Filtre et affiche les offres dans l’espace candidat. Fonctions — `index`. Vues — `Jobs/Index`. |
| [`backend/app/Http/Controllers/Candidate/ProfileController.php`](../backend/app/Http/Controllers/Candidate/ProfileController.php) | Consulte et modifie le profil personnel du candidat connecté. Fonctions — `show`, `edit`, `update`. Vues — `Profile/Show`, `Profile/Edit`. |

#### `backend/app/Http/Controllers/Recruiter/` · Espace du recruteur

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/app/Http/Controllers/Recruiter/ApplicationController.php`](../backend/app/Http/Controllers/Recruiter/ApplicationController.php) | Liste et consulte les dossiers reçus, accepte ou refuse les demandes. Fonctions — `index`, `show`, `accept`, `reject`. Vues — `Applications/Index`, `Applications/Show`. |
| [`backend/app/Http/Controllers/Recruiter/CompanyProfileController.php`](../backend/app/Http/Controllers/Recruiter/CompanyProfileController.php) | Charge et enregistre la fiche entreprise du recruteur. Fonctions — `edit`, `update`. Vues — `Profile/Edit`. |
| [`backend/app/Http/Controllers/Recruiter/DashboardController.php`](../backend/app/Http/Controllers/Recruiter/DashboardController.php) | Calcule les indicateurs du tableau de bord du rôle indiqué par le dossier. Fonctions — `index`. Vues — `Dashboard`. |
| [`backend/app/Http/Controllers/Recruiter/JobController.php`](../backend/app/Http/Controllers/Recruiter/JobController.php) | Gère le catalogue de l’entreprise, de la création à la fermeture ou suppression. Fonctions — `show`, `index`, `create`, `store`, `edit`, `update`, `close`, `reopen`, `destroy`. Vues — `Jobs/Show`, `Jobs/Index`, `Jobs/Edit`. |

#### `backend/app/Http/Middleware/` · Contrôles exécutés autour des actions

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/app/Http/Middleware/EnsureUserHasRole.php`](../backend/app/Http/Middleware/EnsureUserHasRole.php) | Vérifie le rôle requis par le groupe de routes. Fonctions — `handle`. |
| [`backend/app/Http/Middleware/EnsureUserIsActive.php`](../backend/app/Http/Middleware/EnsureUserIsActive.php) | Bloque l’accès aux comptes suspendus. Fonctions — `handle`. |
| [`backend/app/Http/Middleware/HandleInertiaRequests.php`](../backend/app/Http/Middleware/HandleInertiaRequests.php) | Partage identité, notifications, liens et contrats. Recharge la page lors des changements de session. Fonctions — `share`, `handle`. |

#### `backend/app/Http/Requests/` · Autorisation et validation des formulaires

#### `backend/app/Http/Requests/Auth/` · Authentification et inscription

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/app/Http/Requests/Auth/LoginRequest.php`](../backend/app/Http/Requests/Auth/LoginRequest.php) | Valide les identifiants de connexion. Fonctions — `authorize`, `rules`, `messages`. Champs — `email`, `password`. |
| [`backend/app/Http/Requests/Auth/RegisterRequest.php`](../backend/app/Http/Requests/Auth/RegisterRequest.php) | Contrôle le rôle, l’unicité du courriel et la confirmation du mot de passe. Fonctions — `authorize`, `rules`, `messages`. Champs — `name`, `role`, `email`, `password`. |

#### `backend/app/Http/Requests/Candidate/` · Espace du candidat

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/app/Http/Requests/Candidate/StoreApplicationRequest.php`](../backend/app/Http/Requests/Candidate/StoreApplicationRequest.php) | Réserve le dépôt au candidat et contrôle le PDF et la motivation. Fonctions — `authorize`, `rules`, `messages`. Champs — `cv`, `motivation`. |
| [`backend/app/Http/Requests/Candidate/UpdateProfileRequest.php`](../backend/app/Http/Requests/Candidate/UpdateProfileRequest.php) | Valide les informations personnelles et professionnelles du candidat. Fonctions — `authorize`, `rules`, `messages`. Champs — `name`, `professional_title`, `city`, `phone`, `skills`, `bio`. |

#### `backend/app/Http/Requests/Recruiter/` · Espace du recruteur

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/app/Http/Requests/Recruiter/StoreJobRequest.php`](../backend/app/Http/Requests/Recruiter/StoreJobRequest.php) | Valide les champs de l’offre et l’ordre des dates. Fonctions — `authorize`, `rules`, `messages`. Champs — `title`, `city`, `contract_type`, `salary`, `description`, `requirements`, `publication_date`, `deadline`. |
| [`backend/app/Http/Requests/Recruiter/UpdateCompanyProfileRequest.php`](../backend/app/Http/Requests/Recruiter/UpdateCompanyProfileRequest.php) | Contrôle les données de la fiche entreprise. Fonctions — `authorize`, `rules`, `messages`. Champs — `company_name`, `activity_sector`, `description`, `website`, `address`, `phone`. |

#### `backend/app/Models/` · Entités Eloquent et relations

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/app/Models/Application.php`](../backend/app/Models/Application.php) | Relie candidat et offre et traduit l’état de traitement de la candidature. Fonctions — `casts`, `candidateProfile`, `job`, `isPending`, `isFinal`, `statusLabel`. |
| [`backend/app/Models/CandidateProfile.php`](../backend/app/Models/CandidateProfile.php) | Relie les informations du candidat à son compte et à ses candidatures. Fonctions — `user`, `applications`. |
| [`backend/app/Models/CompanyProfile.php`](../backend/app/Models/CompanyProfile.php) | Relie l’entreprise au recruteur et aux offres publiées. Fonctions — `user`, `jobs`. |
| [`backend/app/Models/Job.php`](../backend/app/Models/Job.php) | Porte les relations de l’offre, les filtres et les règles d’ouverture aux candidatures. Fonctions — `casts`, `companyProfile`, `applications`, `scopePublished`, `scopeOpenForApplications`, `scopeFilter`, `isAcceptingApplications`, `statusLabel`. |
| [`backend/app/Models/User.php`](../backend/app/Models/User.php) | Représente le compte authentifié, ses rôles, ses profils et la destination après connexion. Fonctions — `casts`, `candidateProfile`, `companyProfile`, `isCandidate`, `isRecruiter`, `isAdmin`, `initials`, `roleLabel`, `dashboardRouteName`. |

#### `backend/app/Policies/` · Autorisations sur les ressources

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/app/Policies/ApplicationPolicy.php`](../backend/app/Policies/ApplicationPolicy.php) | Contrôle la consultation, la décision et le téléchargement par propriétaire. Fonctions — `view`, `decide`, `downloadCv`. |
| [`backend/app/Policies/JobPolicy.php`](../backend/app/Policies/JobPolicy.php) | Vérifie la propriété et les droits de création, modification et modération. Fonctions — `viewAny`, `create`, `update`, `delete`, `toggleStatus`. |

#### `backend/app/Providers/` · Initialisation des services

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/app/Providers/AppServiceProvider.php`](../backend/app/Providers/AppServiceProvider.php) | Indique à Inertia où trouver les pages du frontend séparé. Fonctions — `register`, `boot`. |

#### `backend/app/Support/` · Transformation des données de présentation

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/app/Support/JobCardTheme.php`](../backend/app/Support/JobCardTheme.php) | Normalise le nom de société et choisit les couleurs et le motif de sa carte. Fonctions — `for`. |
| [`backend/app/Support/PageData.php`](../backend/app/Support/PageData.php) | Transforme les modèles en tableaux de données transmis aux pages React. Fonctions — `job`, `application`, `user`. |

#### `backend/bootstrap/` · Démarrage de Laravel

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/bootstrap/app.php`](../backend/bootstrap/app.php) | Configure le démarrage, les routes et les alias des middlewares. |
| [`backend/bootstrap/providers.php`](../backend/bootstrap/providers.php) | Liste les fournisseurs de services à charger. |

#### `backend/bootstrap/cache/` · Cache de démarrage

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/bootstrap/cache/.gitignore`](../backend/bootstrap/cache/.gitignore) | Exclut les fichiers locaux et générés du suivi Git. |

#### `backend/config/` · Paramétrage des services

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/config/app.php`](../backend/config/app.php) | Configure les paramètres suivants — nom, environnement, langue et clé applicative. |
| [`backend/config/auth.php`](../backend/config/auth.php) | Configure les paramètres suivants — gardes et fournisseurs d’identité. |
| [`backend/config/cache.php`](../backend/config/cache.php) | Configure les paramètres suivants — magasins de cache et préfixes. |
| [`backend/config/database.php`](../backend/config/database.php) | Configure les paramètres suivants — connexions SQL et Redis. |
| [`backend/config/filesystems.php`](../backend/config/filesystems.php) | Configure les paramètres suivants — disques et racines de stockage. |
| [`backend/config/job_card_themes.php`](../backend/config/job_card_themes.php) | Configure les paramètres suivants — palettes et motifs par entreprise. |
| [`backend/config/logging.php`](../backend/config/logging.php) | Configure les paramètres suivants — canaux et niveaux de journalisation. |
| [`backend/config/mail.php`](../backend/config/mail.php) | Configure les paramètres suivants — transports de courriel et expéditeur. |
| [`backend/config/queue.php`](../backend/config/queue.php) | Configure les paramètres suivants — connexions des files d’attente. |
| [`backend/config/services.php`](../backend/config/services.php) | Configure les paramètres suivants — paramètres des services externes. |
| [`backend/config/session.php`](../backend/config/session.php) | Configure les paramètres suivants — durée, stockage et cookie de session. |

#### `backend/database/` · Structure et alimentation de la base

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/database/.gitignore`](../backend/database/.gitignore) | Exclut les fichiers locaux et générés du suivi Git. |

#### `backend/database/factories/` · Génération de données de test

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/database/factories/UserFactory.php`](../backend/database/factories/UserFactory.php) | Fabrique des utilisateurs fictifs pour les tests. |

#### `backend/database/migrations/` · Évolution des tables dans l’ordre chronologique

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/database/migrations/0001_01_01_000000_create_users_table.php`](../backend/database/migrations/0001_01_01_000000_create_users_table.php) | Crée `users` avec `name`, `email`, `password`, `role`, `is_active`, `remember_token`, `id`, `created_at / updated_at`. Crée `password_reset_tokens` avec `email`, `token`, `created_at`. Crée `sessions` avec `id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`. |
| [`backend/database/migrations/0001_01_01_000001_create_cache_table.php`](../backend/database/migrations/0001_01_01_000001_create_cache_table.php) | Crée `cache` avec `key`, `value`, `expiration`. Crée `cache_locks` avec `key`, `owner`, `expiration`. |
| [`backend/database/migrations/2026_01_01_000001_create_candidate_profiles_table.php`](../backend/database/migrations/2026_01_01_000001_create_candidate_profiles_table.php) | Crée `candidate_profiles` avec `user_id`, `phone`, `city`, `professional_title`, `skills`, `bio`, `id`, `created_at / updated_at`. |
| [`backend/database/migrations/2026_01_01_000002_create_company_profiles_table.php`](../backend/database/migrations/2026_01_01_000002_create_company_profiles_table.php) | Crée `company_profiles` avec `user_id`, `company_name`, `activity_sector`, `description`, `website`, `address`, `phone`, `id`, `created_at / updated_at`. |
| [`backend/database/migrations/2026_01_01_000003_create_jobs_table.php`](../backend/database/migrations/2026_01_01_000003_create_jobs_table.php) | Crée `jobs` avec `company_profile_id`, `title`, `description`, `city`, `contract_type`, `salary`, `requirements`, `status`, `publication_date`, `deadline`, `id`, `created_at / updated_at`, `deleted_at`. |
| [`backend/database/migrations/2026_01_01_000004_create_applications_table.php`](../backend/database/migrations/2026_01_01_000004_create_applications_table.php) | Crée `applications` avec `candidate_profile_id`, `job_id`, `cv_path`, `motivation`, `status`, `applied_at`, `id`, `created_at / updated_at`. |

#### `backend/database/seeders/` · Initialisation des comptes et exemples

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/database/seeders/AdminSeeder.php`](../backend/database/seeders/AdminSeeder.php) | Initialise le compte administrateur. |
| [`backend/database/seeders/BrandedCompanySeeder.php`](../backend/database/seeders/BrandedCompanySeeder.php) | Ajoute des entreprises de démonstration associées aux thèmes visuels. |
| [`backend/database/seeders/DatabaseSeeder.php`](../backend/database/seeders/DatabaseSeeder.php) | Orchestre l’initialisation des données. |
| [`backend/database/seeders/DemoSeeder.php`](../backend/database/seeders/DemoSeeder.php) | Insère des exemples de comptes et de données métier. |

#### `backend/public/` · Écrans accessibles aux visiteurs

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/public/.htaccess`](../backend/public/.htaccess) | Transmet à index.php les requêtes Apache qui ne ciblent aucun fichier existant. |
| [`backend/public/favicon.ico`](../backend/public/favicon.ico) | Emplacement réservé à l’icône du site, actuellement vide. |
| [`backend/public/index.php`](../backend/public/index.php) | Initialise Laravel et transmet la requête HTTP au framework. |
| [`backend/public/robots.txt`](../backend/public/robots.txt) | Laisse les robots parcourir le site. |

#### `backend/resources/` · Ressources de présentation

#### `backend/resources/views/` · Modèles de pages Blade

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/resources/views/app.blade.php`](../backend/resources/views/app.blade.php) | Fournit le document HTML racine, les ressources Vite et le point de montage Inertia. |

#### `backend/routes/` · Déclaration des routes

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/routes/console.php`](../backend/routes/console.php) | Déclare la commande inspire qui affiche une citation. |
| [`backend/routes/web.php`](../backend/routes/web.php) | Associe URL, verbes, noms de routes, contrôleurs et restrictions d’accès. |

#### `backend/storage/` · Données persistantes et temporaires

#### `backend/storage/app/` · Fichiers métier

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/storage/app/.gitignore`](../backend/storage/app/.gitignore) | Conserve le dossier dans Git et filtre les données produites à l’exécution. |

#### `backend/storage/app/private/` · Documents à accès contrôlé

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/storage/app/private/.gitignore`](../backend/storage/app/private/.gitignore) | Conserve le dossier dans Git et filtre les données produites à l’exécution. |

#### `backend/storage/app/public/` · Stockage destiné à la diffusion publique

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/storage/app/public/.gitignore`](../backend/storage/app/public/.gitignore) | Conserve le dossier dans Git et filtre les données produites à l’exécution. |

#### `backend/storage/framework/` · Fichiers de travail Laravel

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/storage/framework/.gitignore`](../backend/storage/framework/.gitignore) | Conserve le dossier dans Git et filtre les données produites à l’exécution. |

#### `backend/storage/framework/cache/` · Fichiers mis en cache

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/storage/framework/cache/.gitignore`](../backend/storage/framework/cache/.gitignore) | Conserve le dossier dans Git et filtre les données produites à l’exécution. |

#### `backend/storage/framework/cache/data/` · Valeurs mises en cache

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/storage/framework/cache/data/.gitignore`](../backend/storage/framework/cache/data/.gitignore) | Conserve le dossier dans Git et filtre les données produites à l’exécution. |

#### `backend/storage/framework/cache/locks/` · Verrous du cache

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/storage/framework/cache/locks/.gitignore`](../backend/storage/framework/cache/locks/.gitignore) | Conserve le dossier dans Git et filtre les données produites à l’exécution. |

#### `backend/storage/framework/sessions/` · État des sessions sur disque

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/storage/framework/sessions/.gitignore`](../backend/storage/framework/sessions/.gitignore) | Conserve le dossier dans Git et filtre les données produites à l’exécution. |

#### `backend/storage/framework/testing/` · Données temporaires des tests

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/storage/framework/testing/.gitignore`](../backend/storage/framework/testing/.gitignore) | Conserve le dossier dans Git et filtre les données produites à l’exécution. |

#### `backend/storage/framework/views/` · Vues Blade compilées

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/storage/framework/views/.gitignore`](../backend/storage/framework/views/.gitignore) | Conserve le dossier dans Git et filtre les données produites à l’exécution. |

#### `backend/storage/logs/` · Journaux de diagnostic

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/storage/logs/.gitignore`](../backend/storage/logs/.gitignore) | Conserve le dossier dans Git et filtre les données produites à l’exécution. |

#### `backend/tests/` · Vérifications automatisées

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/tests/TestCase.php`](../backend/tests/TestCase.php) | Classe de base des tests Laravel. Fonctions — `createApplication`, `setUp`. |

#### `backend/tests/Feature/` · Scénarios fonctionnels

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/tests/Feature/AdminJobManagementTest.php`](../backend/tests/Feature/AdminJobManagementTest.php) | Vérifie la modération des offres. Fonctions — `setUp`, `test_admin_can_filter_close_reopen_and_soft_delete_offers`. |
| [`backend/tests/Feature/AdminUserManagementTest.php`](../backend/tests/Feature/AdminUserManagementTest.php) | Vérifie les droits de gestion des comptes. Fonctions — `setUp`, `test_admin_can_view_candidate_and_company_profile_details`, `test_non_admin_cannot_view_user_details`, `test_admin_can_filter_the_user_list_by_role`, `test_admin_can_suspend_and_reactivate_users_but_not_admin_accounts`. |
| [`backend/tests/Feature/ApplicationWorkflowTest.php`](../backend/tests/Feature/ApplicationWorkflowTest.php) | Vérifie le parcours de candidature et les autorisations. Fonctions — `setUp`, `test_non_pdf_and_oversized_cv_files_are_rejected`, `test_candidate_can_apply_without_an_optional_motivation_message`, `test_candidates_cannot_apply_to_closed_or_expired_offers`, `test_candidates_cannot_view_another_candidates_application`, `test_only_the_candidate_and_owning_recruiter_can_download_an_application_cv`, `test_recruiters_cannot_view_or_decide_on_another_company_application`, `validPdf`. |
| [`backend/tests/Feature/DemoAccountsTest.php`](../backend/tests/Feature/DemoAccountsTest.php) | Vérifie les comptes de démonstration. Fonctions — `setUp`, `test_demo_accounts_can_sign_in_to_their_role_dashboards`, `test_suspended_demo_account_cannot_sign_in`, `test_demo_roles_cannot_open_another_role_dashboard`, `test_guests_are_redirected_from_private_dashboards`, `test_seeded_public_job_list_is_available`, `test_public_job_listing_excludes_closed_offers_and_supports_filters`, `test_branded_offers_are_idempotent_and_available_on_public_pages`, `test_branded_recruiters_can_only_manage_their_own_offers`, `test_recruiter_can_manage_their_own_offer_lifecycle`, `test_candidate_can_apply_to_a_branded_offer`, `test_candidate_can_upload_a_pdf_and_duplicate_applications_are_blocked`, `test_recruiters_can_decide_only_on_their_own_pending_applications`, `test_candidates_can_download_only_their_own_cv`, `test_public_registration_rejects_the_admin_role`. |
| [`backend/tests/Feature/ExampleTest.php`](../backend/tests/Feature/ExampleTest.php) | Sert de test élémentaire de référence. Fonctions — `test_the_application_returns_a_successful_response`. |
| [`backend/tests/Feature/InertiaAuthTest.php`](../backend/tests/Feature/InertiaAuthTest.php) | Vérifie les écrans et les échanges d’authentification Inertia. Fonctions — `test_guest_pages_and_protected_routes`, `test_inertia_registration_preserves_roles_and_session`, `test_login_validation_and_transition_to_blade`. |
| [`backend/tests/Feature/JobCardThemeTest.php`](../backend/tests/Feature/JobCardThemeTest.php) | Vérifie la sélection des thèmes de carte. Fonctions — `test_known_companies_get_distinct_visual_motifs`, `test_other_companies_get_a_stable_custom_theme`, `test_accented_company_name_uses_its_configured_theme`. |
| [`backend/tests/Feature/ProfileManagementTest.php`](../backend/tests/Feature/ProfileManagementTest.php) | Couvre les modifications de profils. Fonctions — `setUp`, `test_candidate_registration_creates_a_candidate_profile`, `test_recruiter_registration_creates_a_company_profile`, `test_candidate_can_view_and_update_their_own_profile`, `test_recruiter_can_view_and_update_their_own_company_profile`, `test_candidate_and_recruiter_profile_routes_are_role_restricted`. |
| [`backend/tests/Feature/PublicHomeTest.php`](../backend/tests/Feature/PublicHomeTest.php) | Vérifie les données de la page publique. Fonctions — `test_home_handles_empty_results_and_limits_public_fields`. |
| [`backend/tests/Feature/WorkspaceTest.php`](../backend/tests/Feature/WorkspaceTest.php) | Contrôle les espaces privés et les parcours par rôle. Fonctions — `test_offer_detail_checks_ownership_and_public_data_is_limited`, `test_application_details_hide_private_paths_and_secrets`, `test_sector_filter_and_admin_search`. |

#### `backend/tests/Unit/` · Vérifications unitaires

| Fichier | Rôle et fonctionnement |
|---|---|
| [`backend/tests/Unit/ExampleTest.php`](../backend/tests/Unit/ExampleTest.php) | Sert de test élémentaire de référence. Fonctions — `test_that_true_is_true`. |

### Documents

#### `docs/` · Documents et preuves visuelles

| Fichier | Rôle et fonctionnement |
|---|---|
| [`docs/RAPPORT_TRAVAUX.md`](../docs/RAPPORT_TRAVAUX.md) | Retrace les travaux effectués et les vérifications. |

#### `docs/screenshots/` · Captures mobiles et de bureau

| Fichier | Rôle et fonctionnement |
|---|---|
| [`docs/screenshots/accueil-1440.png`](../docs/screenshots/accueil-1440.png) | Capture de référence de la vue accueil à 1440 px. |
| [`docs/screenshots/accueil-375.png`](../docs/screenshots/accueil-375.png) | Capture de référence de la vue accueil à 375 px. |
| [`docs/screenshots/admin-1440.png`](../docs/screenshots/admin-1440.png) | Capture de référence de la vue admin à 1440 px. |
| [`docs/screenshots/admin-375.png`](../docs/screenshots/admin-375.png) | Capture de référence de la vue admin à 375 px. |
| [`docs/screenshots/candidate-1440.png`](../docs/screenshots/candidate-1440.png) | Capture de référence de la vue candidate à 1440 px. |
| [`docs/screenshots/candidate-375.png`](../docs/screenshots/candidate-375.png) | Capture de référence de la vue candidate à 375 px. |
| [`docs/screenshots/offres-1440.png`](../docs/screenshots/offres-1440.png) | Capture de référence de la vue offres à 1440 px. |
| [`docs/screenshots/offres-375.png`](../docs/screenshots/offres-375.png) | Capture de référence de la vue offres à 375 px. |
| [`docs/screenshots/recruiter-1440.png`](../docs/screenshots/recruiter-1440.png) | Capture de référence de la vue recruiter à 1440 px. |
| [`docs/screenshots/recruiter-375.png`](../docs/screenshots/recruiter-375.png) | Capture de référence de la vue recruiter à 375 px. |
| [`docs/screenshots/utilisateurs-1440.png`](../docs/screenshots/utilisateurs-1440.png) | Capture de référence de la vue utilisateurs à 1440 px. |
| [`docs/screenshots/utilisateurs-375.png`](../docs/screenshots/utilisateurs-375.png) | Capture de référence de la vue utilisateurs à 375 px. |

### React

#### `frontend/` · Interface React et outils de compilation

| Fichier | Rôle et fonctionnement |
|---|---|
| [`frontend/README.md`](../frontend/README.md) | Présente le périmètre et les instructions du projet ou du module. |
| [`frontend/package-lock.json`](../frontend/package-lock.json) | Fixe les versions et les empreintes des dépendances pour npm ci. |
| [`frontend/package.json`](../frontend/package.json) | Déclare les bibliothèques JavaScript et les commandes npm du module. |
| [`frontend/vite.config.js`](../frontend/vite.config.js) | Relie React et Tailwind à Vite, surveille Blade et les routes, cible le dossier public Laravel. |

#### `frontend/src/` · Sources de l’interface

| Fichier | Rôle et fonctionnement |
|---|---|
| [`frontend/src/app.jsx`](../frontend/src/app.jsx) | Résout chaque nom Inertia vers une page JSX, monte React et importe les styles. |

#### `frontend/src/components/` · Éléments réutilisables

| Fichier | Rôle et fonctionnement |
|---|---|
| [`frontend/src/components/Apply.jsx`](../frontend/src/components/Apply.jsx) | Gère le formulaire de candidature, le fichier CV et la motivation. Exports — `Apply`. Imports locaux — `./UI`. |
| [`frontend/src/components/Aurora.jsx`](../frontend/src/components/Aurora.jsx) | Affiche le décor lumineux de l’interface. Exports — `Aurora`. |
| [`frontend/src/components/AuthForm.jsx`](../frontend/src/components/AuthForm.jsx) | Alterne entre les champs de connexion et d’inscription. Exports — `AuthForm`. Imports locaux — `./Aurora`, `./UI`. |
| [`frontend/src/components/CvDownload.jsx`](../frontend/src/components/CvDownload.jsx) | Présente l’action de récupération du CV à partir de son URL protégée. Exports — `CvDownload`. Imports locaux — `./UI`. |
| [`frontend/src/components/Forms.jsx`](../frontend/src/components/Forms.jsx) | Mutualise la recherche, l’édition de champs et la présentation des détails. Exports — `SearchBar`, `EditForm`, `Details`. Imports locaux — `./UI`. |
| [`frontend/src/components/JobCard.jsx`](../frontend/src/components/JobCard.jsx) | Présente une offre, son entreprise et son état de sélection. Exports — `Company`, `JobCard`. Imports locaux — `./UI`, `./Records`. |
| [`frontend/src/components/JobExplorer.jsx`](../frontend/src/components/JobExplorer.jsx) | Organise l’exploration des offres, les filtres et la sélection. Exports — `JobExplorer`. Imports locaux — `./JobCard`, `./UI`, `./Records`, `./Aurora`. |
| [`frontend/src/components/Landscape.jsx`](../frontend/src/components/Landscape.jsx) | Dessine en SVG les couches du paysage et les arbres. Exports — `Landscape`. |
| [`frontend/src/components/Management.jsx`](../frontend/src/components/Management.jsx) | Construit les lignes de gestion et les confirmations des actions sensibles. Exports — `JobActions`, `JobRows`, `UserAction`, `UserRows`, `ApplicationRows`. Imports locaux — `./Records`, `./Workspace`. |
| [`frontend/src/components/Profiles.jsx`](../frontend/src/components/Profiles.jsx) | Définit les champs des deux profils et affiche leur progression. Exports — `candidateFields`, `companyFields`, `Completion`. |
| [`frontend/src/components/PublicHeader.jsx`](../frontend/src/components/PublicHeader.jsx) | Affiche la navigation publique et les accès au compte. Exports — `PublicHeader`. Imports locaux — `./UI`. |
| [`frontend/src/components/RecentApplications.jsx`](../frontend/src/components/RecentApplications.jsx) | Résume les candidatures récentes du tableau de bord. Exports — `RecentApplications`. Imports locaux — `./Management`. |
| [`frontend/src/components/Records.jsx`](../frontend/src/components/Records.jsx) | Formate les dates et statuts, gère listes, filtres, pagination et résultats vides. Exports — `date`, `statuses`, `Status`, `Empty`, `Pager`, `Filters`, `Records`, `Confirm`. Imports locaux — `./UI`. |
| [`frontend/src/components/StatCard.jsx`](../frontend/src/components/StatCard.jsx) | Met en évidence un indicateur du tableau de bord. Exports — `StatCard`. |
| [`frontend/src/components/UI.jsx`](../frontend/src/components/UI.jsx) | Fournit les éléments communs de mise en page, cartes et fenêtres modales. Exports — `Brand`, `Button`, `Badge`, `Card`, `Modal`, `Sidebar`. |
| [`frontend/src/components/Workspace.jsx`](../frontend/src/components/Workspace.jsx) | Encadre les pages privées et adapte la navigation au rôle. Exports — `roles`, `Workspace`. Imports locaux — `./UI`, `./PublicHeader`. |

#### `frontend/src/pages/` · Écrans chargés par Inertia

| Fichier | Rôle et fonctionnement |
|---|---|
| [`frontend/src/pages/Dashboard.jsx`](../frontend/src/pages/Dashboard.jsx) | Assemble statistiques et activités de l’espace connecté. Imports locaux — `../components/Workspace`, `../components/Profiles`, `../components/Management`, `../components/UI`, `../components/StatCard`, `../components/Aurora`, `../components/RecentApplications`. |

#### `frontend/src/pages/Applications/` · Suivi et traitement des candidatures

| Fichier | Rôle et fonctionnement |
|---|---|
| [`frontend/src/pages/Applications/Index.jsx`](../frontend/src/pages/Applications/Index.jsx) | Liste et filtre les candidatures. Imports locaux — `../../components/Workspace`, `../../components/Records`, `../../components/Management`. |
| [`frontend/src/pages/Applications/Show.jsx`](../frontend/src/pages/Applications/Show.jsx) | Affiche le dossier, le CV et les actions disponibles. Imports locaux — `../../components/Workspace`, `../../components/CvDownload`, `../../components/Records`, `../../components/Forms`, `../../components/Profiles`. |

#### `frontend/src/pages/Auth/` · Authentification et inscription

| Fichier | Rôle et fonctionnement |
|---|---|
| [`frontend/src/pages/Auth/Login.jsx`](../frontend/src/pages/Auth/Login.jsx) | Affiche le formulaire de connexion. Imports locaux — `../../components/AuthForm`. |
| [`frontend/src/pages/Auth/Register.jsx`](../frontend/src/pages/Auth/Register.jsx) | Active le mode inscription du formulaire. Imports locaux — `../../components/AuthForm`. |

#### `frontend/src/pages/Jobs/` · Catalogue et gestion des offres

| Fichier | Rôle et fonctionnement |
|---|---|
| [`frontend/src/pages/Jobs/Edit.jsx`](../frontend/src/pages/Jobs/Edit.jsx) | Crée ou modifie une offre. Imports locaux — `../../components/Workspace`, `../../components/Forms`, `../../components/Aurora`. |
| [`frontend/src/pages/Jobs/Index.jsx`](../frontend/src/pages/Jobs/Index.jsx) | Affiche le catalogue ou la liste de gestion. Imports locaux — `../../components/Workspace`, `../../components/JobExplorer`, `../../components/UI`, `../../components/Forms`, `../../components/Records`, `../../components/Management`. |
| [`frontend/src/pages/Jobs/Show.jsx`](../frontend/src/pages/Jobs/Show.jsx) | Affiche la fiche et les actions selon le rôle. Imports locaux — `../../components/Workspace`, `../../components/UI`, `../../components/Records`, `../../components/Management`, `../../components/Apply`. |

#### `frontend/src/pages/Profile/` · Consultation et modification du profil

| Fichier | Rôle et fonctionnement |
|---|---|
| [`frontend/src/pages/Profile/Edit.jsx`](../frontend/src/pages/Profile/Edit.jsx) | Modifie les données du candidat ou de l’entreprise. Imports locaux — `../../components/Workspace`, `../../components/Profiles`, `../../components/Forms`. |
| [`frontend/src/pages/Profile/Show.jsx`](../frontend/src/pages/Profile/Show.jsx) | Présente le profil candidat. Imports locaux — `../../components/Workspace`, `../../components/Profiles`, `../../components/Forms`. |

#### `frontend/src/pages/Public/` · Écrans accessibles aux visiteurs

| Fichier | Rôle et fonctionnement |
|---|---|
| [`frontend/src/pages/Public/About.jsx`](../frontend/src/pages/Public/About.jsx) | Présente JobConnect et son fonctionnement. Imports locaux — `../../components/Workspace`, `../../components/UI`, `../../components/Aurora`. |
| [`frontend/src/pages/Public/Home.jsx`](../frontend/src/pages/Public/Home.jsx) | Propose la recherche, les secteurs et les dernières offres. Imports locaux — `../../components/UI`, `../../components/PublicHeader`, `../../components/Aurora`, `../../components/JobCard`. |

#### `frontend/src/pages/Users/` · Gestion des comptes

| Fichier | Rôle et fonctionnement |
|---|---|
| [`frontend/src/pages/Users/Index.jsx`](../frontend/src/pages/Users/Index.jsx) | Recherche et liste les comptes. Imports locaux — `../../components/Workspace`, `../../components/Records`, `../../components/Forms`, `../../components/Management`. |
| [`frontend/src/pages/Users/Show.jsx`](../frontend/src/pages/Users/Show.jsx) | Affiche un compte et son profil. Imports locaux — `../../components/Workspace`, `../../components/Records`, `../../components/Management`, `../../components/Forms`, `../../components/Profiles`. |

#### `frontend/src/styles/` · Feuilles de style

| Fichier | Rôle et fonctionnement |
|---|---|
| [`frontend/src/styles/app.css`](../frontend/src/styles/app.css) | Définit les styles globaux et les composants communs. |
| [`frontend/src/styles/aurora.css`](../frontend/src/styles/aurora.css) | Définit les effets lumineux et leur animation. |
| [`frontend/src/styles/home.css`](../frontend/src/styles/home.css) | Organise les sections de la page d’accueil. |
| [`frontend/src/styles/offers.css`](../frontend/src/styles/offers.css) | Met en forme le catalogue et les cartes d’offres. |
| [`frontend/src/styles/workspace.css`](../frontend/src/styles/workspace.css) | Met en page les espaces privés, tableaux et formulaires. |

#### `frontend/tests/` · Vérifications automatisées

| Fichier | Rôle et fonctionnement |
|---|---|
| [`frontend/tests/browser.mjs`](../frontend/tests/browser.mjs) | Lance les scénarios Playwright avec stockage temporaire et captures facultatives. |

### Archives

Les deux arbres Blade contiennent des vues homologues. Pour une évolution du site actuel, intervenir dans `backend/` et `frontend/`. Le prototype utilise les clés `jobconnect-demo-state` et `jobconnect-demo-session`.

#### `legacy/` · Versions historiques hors du démarrage actuel

#### `legacy/blade/` · Ancienne interface rendue côté serveur

#### `legacy/blade/public/` · Écrans accessibles aux visiteurs

#### `legacy/blade/public/css/` · Styles des anciennes vues

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/public/css/app.css`](../legacy/blade/public/css/app.css) | Définit les styles globaux et les composants communs. |

#### `legacy/blade/public/js/` · Scripts des anciennes vues

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/public/js/app.js`](../legacy/blade/public/js/app.js) | Ajoute les interactions JavaScript aux anciens écrans Blade. |

#### `legacy/blade/views/` · Modèles de pages Blade

#### `legacy/blade/views/admin/` · Administration des comptes et offres

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/admin/dashboard.blade.php`](../legacy/blade/views/admin/dashboard.blade.php) | Tableau de bord. Références — `layouts.admin`, `admin.users.index`, `admin.users.toggle`, `admin.jobs.index`, `jobs.show`. |

#### `legacy/blade/views/admin/jobs/` · Catalogue et gestion des offres

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/admin/jobs/index.blade.php`](../legacy/blade/views/admin/jobs/index.blade.php) | Liste. Références — `layouts.admin`, `admin.jobs.index`, `admin.jobs.toggle-status`, `admin.jobs.destroy`. |

#### `legacy/blade/views/admin/users/` · Gestion des comptes

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/admin/users/index.blade.php`](../legacy/blade/views/admin/users/index.blade.php) | Liste. Références — `layouts.admin`, `admin.users.index`, `admin.users.show`, `admin.users.toggle`. |
| [`legacy/blade/views/admin/users/show.blade.php`](../legacy/blade/views/admin/users/show.blade.php) | Fiche détaillée. Références — `layouts.admin`, `admin.users.toggle`, `admin.users.index`. |

#### `legacy/blade/views/auth/` · Authentification et inscription

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/auth/login.blade.php`](../legacy/blade/views/auth/login.blade.php) | Connexion. Références — `layouts.auth`, `login.store`, `register`, `home`. |
| [`legacy/blade/views/auth/register.blade.php`](../legacy/blade/views/auth/register.blade.php) | Inscription. Références — `layouts.auth`, `register.store`, `login`, `home`. |

#### `legacy/blade/views/candidate/` · Espace du candidat

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/candidate/dashboard.blade.php`](../legacy/blade/views/candidate/dashboard.blade.php) | Tableau de bord. Références — `layouts.candidate`, `candidate.jobs.index`, `candidate.applications.index`, `candidate.applications.show`, `candidate.profile.edit`. |

#### `legacy/blade/views/candidate/applications/` · Suivi et traitement des candidatures

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/candidate/applications/index.blade.php`](../legacy/blade/views/candidate/applications/index.blade.php) | Liste. Références — `layouts.candidate`, `candidate.applications.index`, `candidate.applications.show`, `candidate.jobs.index`. |
| [`legacy/blade/views/candidate/applications/show.blade.php`](../legacy/blade/views/candidate/applications/show.blade.php) | Fiche détaillée. Références — `layouts.candidate`, `candidate.applications.index`, `applications.cv.download`, `jobs.show`. |

#### `legacy/blade/views/candidate/jobs/` · Catalogue et gestion des offres

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/candidate/jobs/index.blade.php`](../legacy/blade/views/candidate/jobs/index.blade.php) | Liste. Références — `layouts.candidate`, `candidate.jobs.index`, `jobs.show`. |

#### `legacy/blade/views/candidate/profile/` · Consultation et modification du profil

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/candidate/profile/edit.blade.php`](../legacy/blade/views/candidate/profile/edit.blade.php) | Modification. Références — `layouts.candidate`, `candidate.profile.update`, `candidate.profile.show`. |
| [`legacy/blade/views/candidate/profile/show.blade.php`](../legacy/blade/views/candidate/profile/show.blade.php) | Fiche détaillée. Références — `layouts.candidate`, `candidate.profile.edit`. |

#### `legacy/blade/views/components/` · Éléments réutilisables

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/components/account-menu.blade.php`](../legacy/blade/views/components/account-menu.blade.php) | Menu du compte. Références — `dashboard`, `logout`. |
| [`legacy/blade/views/components/brand.blade.php`](../legacy/blade/views/components/brand.blade.php) | Identité visuelle. Références — `home`. |
| [`legacy/blade/views/components/empty-state.blade.php`](../legacy/blade/views/components/empty-state.blade.php) | Message de liste vide. |
| [`legacy/blade/views/components/flash-messages.blade.php`](../legacy/blade/views/components/flash-messages.blade.php) | Notifications de session. |
| [`legacy/blade/views/components/footer.blade.php`](../legacy/blade/views/components/footer.blade.php) | Pied de page. Références — `jobs.index`, `about`, `register`, `dashboard`. |
| [`legacy/blade/views/components/hero-search.blade.php`](../legacy/blade/views/components/hero-search.blade.php) | Recherche principale. Références — `jobs.index`. |
| [`legacy/blade/views/components/job-card.blade.php`](../legacy/blade/views/components/job-card.blade.php) | Résumé d’offre. Références — `jobs.show`. |
| [`legacy/blade/views/components/pagination.blade.php`](../legacy/blade/views/components/pagination.blade.php) | Navigation entre pages. |
| [`legacy/blade/views/components/stat-card.blade.php`](../legacy/blade/views/components/stat-card.blade.php) | Indicateur chiffré. |
| [`legacy/blade/views/components/status-badge.blade.php`](../legacy/blade/views/components/status-badge.blade.php) | Étiquette de statut. |

#### `legacy/blade/views/layouts/` · Structures HTML partagées

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/layouts/admin.blade.php`](../legacy/blade/views/layouts/admin.blade.php) | Gabarit de mise en page pour admin. Références — `layouts.base`, `admin.dashboard`, `admin.users.index`, `admin.jobs.index`. |
| [`legacy/blade/views/layouts/auth.blade.php`](../legacy/blade/views/layouts/auth.blade.php) | Gabarit de mise en page pour auth. Références — `layouts.base`. |
| [`legacy/blade/views/layouts/base.blade.php`](../legacy/blade/views/layouts/base.blade.php) | Gabarit de mise en page pour base. |
| [`legacy/blade/views/layouts/candidate.blade.php`](../legacy/blade/views/layouts/candidate.blade.php) | Gabarit de mise en page pour candidate. Références — `layouts.base`, `candidate.dashboard`, `candidate.jobs.index`, `candidate.applications.index`, `candidate.profile.show`. |
| [`legacy/blade/views/layouts/public.blade.php`](../legacy/blade/views/layouts/public.blade.php) | Gabarit de mise en page pour public. Références — `layouts.base`, `jobs.index`, `about`, `dashboard`, `login`, `register`. |
| [`legacy/blade/views/layouts/recruiter.blade.php`](../legacy/blade/views/layouts/recruiter.blade.php) | Gabarit de mise en page pour recruiter. Références — `layouts.base`, `recruiter.dashboard`, `recruiter.jobs.index`, `recruiter.applications.index`, `recruiter.company.edit`. |

#### `legacy/blade/views/public/` · Écrans accessibles aux visiteurs

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/public/about.blade.php`](../legacy/blade/views/public/about.blade.php) | Présentation. Références — `layouts.public`. |
| [`legacy/blade/views/public/home.blade.php`](../legacy/blade/views/public/home.blade.php) | Accueil. Références — `layouts.public`, `jobs.index`, `register`, `dashboard`. |

#### `legacy/blade/views/public/jobs/` · Catalogue et gestion des offres

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/public/jobs/index.blade.php`](../legacy/blade/views/public/jobs/index.blade.php) | Liste. Références — `layouts.public`, `jobs.index`. |
| [`legacy/blade/views/public/jobs/show.blade.php`](../legacy/blade/views/public/jobs/show.blade.php) | Fiche détaillée. Références — `layouts.public`, `jobs.index`, `candidate.applications.show`, `dashboard`, `login`, `candidate.applications.store`. |

#### `legacy/blade/views/recruiter/` · Espace du recruteur

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/recruiter/dashboard.blade.php`](../legacy/blade/views/recruiter/dashboard.blade.php) | Tableau de bord. Références — `layouts.recruiter`, `recruiter.jobs.create`, `recruiter.jobs.index`, `recruiter.jobs.edit`, `recruiter.applications.index`. |

#### `legacy/blade/views/recruiter/applications/` · Suivi et traitement des candidatures

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/recruiter/applications/index.blade.php`](../legacy/blade/views/recruiter/applications/index.blade.php) | Liste. Références — `layouts.recruiter`, `recruiter.applications.index`, `recruiter.applications.show`, `recruiter.jobs.index`. |
| [`legacy/blade/views/recruiter/applications/show.blade.php`](../legacy/blade/views/recruiter/applications/show.blade.php) | Fiche détaillée. Références — `layouts.recruiter`, `recruiter.applications.index`, `applications.cv.download`, `recruiter.applications.accept`, `recruiter.applications.reject`. |

#### `legacy/blade/views/recruiter/company/` · Fiche entreprise

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/recruiter/company/edit.blade.php`](../legacy/blade/views/recruiter/company/edit.blade.php) | Modification. Références — `layouts.recruiter`, `recruiter.company.update`. |

#### `legacy/blade/views/recruiter/jobs/` · Catalogue et gestion des offres

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/blade/views/recruiter/jobs/_form.blade.php`](../legacy/blade/views/recruiter/jobs/_form.blade.php) | Champs partagés du formulaire. |
| [`legacy/blade/views/recruiter/jobs/create.blade.php`](../legacy/blade/views/recruiter/jobs/create.blade.php) | Création. Références — `layouts.recruiter`, `recruiter.jobs.store`, `recruiter.jobs._form`, `recruiter.jobs.index`. |
| [`legacy/blade/views/recruiter/jobs/edit.blade.php`](../legacy/blade/views/recruiter/jobs/edit.blade.php) | Modification. Références — `layouts.recruiter`, `recruiter.jobs.update`, `recruiter.jobs._form`, `recruiter.jobs.close`, `recruiter.jobs.reopen`, `recruiter.jobs.destroy`. |
| [`legacy/blade/views/recruiter/jobs/index.blade.php`](../legacy/blade/views/recruiter/jobs/index.blade.php) | Liste. Références — `layouts.recruiter`, `recruiter.jobs.index`, `recruiter.jobs.create`, `recruiter.jobs.edit`. |

#### `legacy/laravel-port/` · Portage Laravel historique avec vues Blade

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/README_MIGRATION.md`](../legacy/laravel-port/README_MIGRATION.md) | Explique la reprise du portage historique dans Laravel. |

#### `legacy/laravel-port/app/` · Code applicatif PHP

#### `legacy/laravel-port/app/Http/` · Traitement des requêtes HTTP

#### `legacy/laravel-port/app/Http/Controllers/` · Actions associées aux routes

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/app/Http/Controllers/ApplicationCvController.php`](../legacy/laravel-port/app/Http/Controllers/ApplicationCvController.php) | Vérifie les droits et la présence du PDF avant de le servir en téléchargement. Fonctions — `download`. |
| [`legacy/laravel-port/app/Http/Controllers/Controller.php`](../legacy/laravel-port/app/Http/Controllers/Controller.php) | Classe parente des contrôleurs HTTP. |
| [`legacy/laravel-port/app/Http/Controllers/PublicController.php`](../legacy/laravel-port/app/Http/Controllers/PublicController.php) | Prépare l’accueil, le catalogue filtré, le détail des offres et la présentation. Fonctions — `home`, `jobs`, `showJob`, `about`. Vues — `public.home`, `public.jobs.index`, `public.jobs.show`, `public.about`. |

#### `legacy/laravel-port/app/Http/Controllers/Admin/` · Administration des comptes et offres

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/app/Http/Controllers/Admin/DashboardController.php`](../legacy/laravel-port/app/Http/Controllers/Admin/DashboardController.php) | Calcule les indicateurs du tableau de bord du rôle indiqué par le dossier. Fonctions — `index`. Vues — `admin.dashboard`. |
| [`legacy/laravel-port/app/Http/Controllers/Admin/JobController.php`](../legacy/laravel-port/app/Http/Controllers/Admin/JobController.php) | Consulte les offres, change leur statut et les supprime. Fonctions — `index`, `toggleStatus`, `destroy`. Vues — `admin.jobs.index`. |
| [`legacy/laravel-port/app/Http/Controllers/Admin/UserController.php`](../legacy/laravel-port/app/Http/Controllers/Admin/UserController.php) | Liste les comptes, affiche leurs profils et suspend ou réactive les comptes autorisés. Fonctions — `index`, `toggleStatus`. Vues — `admin.users.index`. |

#### `legacy/laravel-port/app/Http/Controllers/Auth/` · Authentification et inscription

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/app/Http/Controllers/Auth/AuthController.php`](../legacy/laravel-port/app/Http/Controllers/Auth/AuthController.php) | Affiche les formulaires, crée le compte et son profil, ouvre et termine les sessions. Fonctions — `showLogin`, `login`, `showRegister`, `register`, `logout`. Vues — `auth.login`, `auth.register`. |

#### `legacy/laravel-port/app/Http/Controllers/Candidate/` · Espace du candidat

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/app/Http/Controllers/Candidate/ApplicationController.php`](../legacy/laravel-port/app/Http/Controllers/Candidate/ApplicationController.php) | Dépose le CV, prévient les doublons et suit les candidatures du profil. Fonctions — `index`, `show`, `store`. Vues — `candidate.applications.index`, `candidate.applications.show`. |
| [`legacy/laravel-port/app/Http/Controllers/Candidate/DashboardController.php`](../legacy/laravel-port/app/Http/Controllers/Candidate/DashboardController.php) | Calcule les indicateurs du tableau de bord du rôle indiqué par le dossier. Fonctions — `index`. Vues — `candidate.dashboard`. |
| [`legacy/laravel-port/app/Http/Controllers/Candidate/JobController.php`](../legacy/laravel-port/app/Http/Controllers/Candidate/JobController.php) | Filtre et affiche les offres dans l’espace candidat. Fonctions — `index`. Vues — `candidate.jobs.index`. |
| [`legacy/laravel-port/app/Http/Controllers/Candidate/ProfileController.php`](../legacy/laravel-port/app/Http/Controllers/Candidate/ProfileController.php) | Consulte et modifie le profil personnel du candidat connecté. Fonctions — `show`, `edit`, `update`. Vues — `candidate.profile.show`, `candidate.profile.edit`. |

#### `legacy/laravel-port/app/Http/Controllers/Recruiter/` · Espace du recruteur

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/app/Http/Controllers/Recruiter/ApplicationController.php`](../legacy/laravel-port/app/Http/Controllers/Recruiter/ApplicationController.php) | Liste et consulte les dossiers reçus, accepte ou refuse les demandes. Fonctions — `index`, `show`, `accept`, `reject`. Vues — `recruiter.applications.index`, `recruiter.applications.show`. |
| [`legacy/laravel-port/app/Http/Controllers/Recruiter/CompanyProfileController.php`](../legacy/laravel-port/app/Http/Controllers/Recruiter/CompanyProfileController.php) | Charge et enregistre la fiche entreprise du recruteur. Fonctions — `edit`, `update`. Vues — `recruiter.company.edit`. |
| [`legacy/laravel-port/app/Http/Controllers/Recruiter/DashboardController.php`](../legacy/laravel-port/app/Http/Controllers/Recruiter/DashboardController.php) | Calcule les indicateurs du tableau de bord du rôle indiqué par le dossier. Fonctions — `index`. Vues — `recruiter.dashboard`. |
| [`legacy/laravel-port/app/Http/Controllers/Recruiter/JobController.php`](../legacy/laravel-port/app/Http/Controllers/Recruiter/JobController.php) | Gère le catalogue de l’entreprise, de la création à la fermeture ou suppression. Fonctions — `index`, `create`, `store`, `edit`, `update`, `close`, `reopen`, `destroy`. Vues — `recruiter.jobs.index`, `recruiter.jobs.create`, `recruiter.jobs.edit`. |

#### `legacy/laravel-port/app/Http/Middleware/` · Contrôles exécutés autour des actions

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/app/Http/Middleware/EnsureUserHasRole.php`](../legacy/laravel-port/app/Http/Middleware/EnsureUserHasRole.php) | Vérifie le rôle requis par le groupe de routes. Fonctions — `handle`. |
| [`legacy/laravel-port/app/Http/Middleware/EnsureUserIsActive.php`](../legacy/laravel-port/app/Http/Middleware/EnsureUserIsActive.php) | Bloque l’accès aux comptes suspendus. Fonctions — `handle`. |

#### `legacy/laravel-port/app/Http/Requests/` · Autorisation et validation des formulaires

#### `legacy/laravel-port/app/Http/Requests/Auth/` · Authentification et inscription

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/app/Http/Requests/Auth/LoginRequest.php`](../legacy/laravel-port/app/Http/Requests/Auth/LoginRequest.php) | Valide les identifiants de connexion. Fonctions — `authorize`, `rules`, `messages`. Champs — `email`, `password`. |
| [`legacy/laravel-port/app/Http/Requests/Auth/RegisterRequest.php`](../legacy/laravel-port/app/Http/Requests/Auth/RegisterRequest.php) | Contrôle le rôle, l’unicité du courriel et la confirmation du mot de passe. Fonctions — `authorize`, `rules`, `messages`. Champs — `name`, `role`, `email`, `password`. |

#### `legacy/laravel-port/app/Http/Requests/Candidate/` · Espace du candidat

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/app/Http/Requests/Candidate/StoreApplicationRequest.php`](../legacy/laravel-port/app/Http/Requests/Candidate/StoreApplicationRequest.php) | Réserve le dépôt au candidat et contrôle le PDF et la motivation. Fonctions — `authorize`, `rules`, `messages`. Champs — `cv`, `motivation`. |
| [`legacy/laravel-port/app/Http/Requests/Candidate/UpdateProfileRequest.php`](../legacy/laravel-port/app/Http/Requests/Candidate/UpdateProfileRequest.php) | Valide les informations personnelles et professionnelles du candidat. Fonctions — `authorize`, `rules`, `messages`. Champs — `name`, `professional_title`, `city`, `phone`, `skills`, `bio`. |

#### `legacy/laravel-port/app/Http/Requests/Recruiter/` · Espace du recruteur

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/app/Http/Requests/Recruiter/StoreJobRequest.php`](../legacy/laravel-port/app/Http/Requests/Recruiter/StoreJobRequest.php) | Valide les champs de l’offre et l’ordre des dates. Fonctions — `authorize`, `rules`, `messages`. Champs — `title`, `city`, `contract_type`, `salary`, `description`, `requirements`, `publication_date`, `deadline`. |
| [`legacy/laravel-port/app/Http/Requests/Recruiter/UpdateCompanyProfileRequest.php`](../legacy/laravel-port/app/Http/Requests/Recruiter/UpdateCompanyProfileRequest.php) | Contrôle les données de la fiche entreprise. Fonctions — `authorize`, `rules`, `messages`. Champs — `company_name`, `activity_sector`, `description`, `website`, `address`, `phone`. |

#### `legacy/laravel-port/app/Models/` · Entités Eloquent et relations

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/app/Models/Application.php`](../legacy/laravel-port/app/Models/Application.php) | Relie candidat et offre et traduit l’état de traitement de la candidature. Fonctions — `casts`, `candidateProfile`, `job`, `isPending`, `isFinal`, `statusLabel`. |
| [`legacy/laravel-port/app/Models/CandidateProfile.php`](../legacy/laravel-port/app/Models/CandidateProfile.php) | Relie les informations du candidat à son compte et à ses candidatures. Fonctions — `user`, `applications`. |
| [`legacy/laravel-port/app/Models/CompanyProfile.php`](../legacy/laravel-port/app/Models/CompanyProfile.php) | Relie l’entreprise au recruteur et aux offres publiées. Fonctions — `user`, `jobs`. |
| [`legacy/laravel-port/app/Models/Job.php`](../legacy/laravel-port/app/Models/Job.php) | Porte les relations de l’offre, les filtres et les règles d’ouverture aux candidatures. Fonctions — `casts`, `companyProfile`, `applications`, `scopePublished`, `scopeOpenForApplications`, `scopeFilter`, `isAcceptingApplications`, `statusLabel`. |
| [`legacy/laravel-port/app/Models/User.php`](../legacy/laravel-port/app/Models/User.php) | Représente le compte authentifié, ses rôles, ses profils et la destination après connexion. Fonctions — `casts`, `candidateProfile`, `companyProfile`, `isCandidate`, `isRecruiter`, `isAdmin`, `initials`, `roleLabel`, `dashboardRouteName`. |

#### `legacy/laravel-port/app/Policies/` · Autorisations sur les ressources

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/app/Policies/ApplicationPolicy.php`](../legacy/laravel-port/app/Policies/ApplicationPolicy.php) | Contrôle la consultation, la décision et le téléchargement par propriétaire. Fonctions — `view`, `decide`, `downloadCv`. |
| [`legacy/laravel-port/app/Policies/JobPolicy.php`](../legacy/laravel-port/app/Policies/JobPolicy.php) | Vérifie la propriété et les droits de création, modification et modération. Fonctions — `viewAny`, `create`, `update`, `delete`, `toggleStatus`. |

#### `legacy/laravel-port/bootstrap/` · Démarrage de Laravel

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/bootstrap/app.php`](../legacy/laravel-port/bootstrap/app.php) | Configure le démarrage, les routes et les alias des middlewares. |

#### `legacy/laravel-port/database/` · Structure et alimentation de la base

#### `legacy/laravel-port/database/migrations/` · Évolution des tables dans l’ordre chronologique

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/database/migrations/0001_01_01_000000_create_users_table.php`](../legacy/laravel-port/database/migrations/0001_01_01_000000_create_users_table.php) | Crée `users` avec `name`, `email`, `password`, `role`, `is_active`, `remember_token`, `id`, `created_at / updated_at`. Crée `password_reset_tokens` avec `email`, `token`, `created_at`. Crée `sessions` avec `id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`. |
| [`legacy/laravel-port/database/migrations/2026_01_01_000001_create_candidate_profiles_table.php`](../legacy/laravel-port/database/migrations/2026_01_01_000001_create_candidate_profiles_table.php) | Crée `candidate_profiles` avec `user_id`, `phone`, `city`, `professional_title`, `skills`, `bio`, `id`, `created_at / updated_at`. |
| [`legacy/laravel-port/database/migrations/2026_01_01_000002_create_company_profiles_table.php`](../legacy/laravel-port/database/migrations/2026_01_01_000002_create_company_profiles_table.php) | Crée `company_profiles` avec `user_id`, `company_name`, `activity_sector`, `description`, `website`, `address`, `phone`, `id`, `created_at / updated_at`. |
| [`legacy/laravel-port/database/migrations/2026_01_01_000003_create_jobs_table.php`](../legacy/laravel-port/database/migrations/2026_01_01_000003_create_jobs_table.php) | Crée `jobs` avec `company_profile_id`, `title`, `description`, `city`, `contract_type`, `salary`, `requirements`, `status`, `publication_date`, `deadline`, `id`, `created_at / updated_at`, `deleted_at`. |
| [`legacy/laravel-port/database/migrations/2026_01_01_000004_create_applications_table.php`](../legacy/laravel-port/database/migrations/2026_01_01_000004_create_applications_table.php) | Crée `applications` avec `candidate_profile_id`, `job_id`, `cv_path`, `motivation`, `status`, `applied_at`, `id`, `created_at / updated_at`. |

#### `legacy/laravel-port/database/seeders/` · Initialisation des comptes et exemples

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/database/seeders/AdminSeeder.php`](../legacy/laravel-port/database/seeders/AdminSeeder.php) | Initialise le compte administrateur. |
| [`legacy/laravel-port/database/seeders/DatabaseSeeder.php`](../legacy/laravel-port/database/seeders/DatabaseSeeder.php) | Orchestre l’initialisation des données. |
| [`legacy/laravel-port/database/seeders/DemoSeeder.php`](../legacy/laravel-port/database/seeders/DemoSeeder.php) | Insère des exemples de comptes et de données métier. |

#### `legacy/laravel-port/public/` · Écrans accessibles aux visiteurs

#### `legacy/laravel-port/public/css/` · Styles des anciennes vues

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/public/css/app.css`](../legacy/laravel-port/public/css/app.css) | Définit les styles globaux et les composants communs. |

#### `legacy/laravel-port/public/js/` · Scripts des anciennes vues

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/public/js/app.js`](../legacy/laravel-port/public/js/app.js) | Ajoute les interactions JavaScript aux anciens écrans Blade. |

#### `legacy/laravel-port/resources/` · Ressources de présentation

#### `legacy/laravel-port/resources/views/` · Modèles de pages Blade

#### `legacy/laravel-port/resources/views/admin/` · Administration des comptes et offres

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/admin/dashboard.blade.php`](../legacy/laravel-port/resources/views/admin/dashboard.blade.php) | Tableau de bord. Références — `layouts.admin`, `admin.users.index`, `admin.users.toggle`, `admin.jobs.index`, `jobs.show`. |

#### `legacy/laravel-port/resources/views/admin/jobs/` · Catalogue et gestion des offres

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/admin/jobs/index.blade.php`](../legacy/laravel-port/resources/views/admin/jobs/index.blade.php) | Liste. Références — `layouts.admin`, `admin.jobs.index`, `admin.jobs.toggle-status`, `admin.jobs.destroy`. |

#### `legacy/laravel-port/resources/views/admin/users/` · Gestion des comptes

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/admin/users/index.blade.php`](../legacy/laravel-port/resources/views/admin/users/index.blade.php) | Liste. Références — `layouts.admin`, `admin.users.index`, `admin.users.toggle`. |

#### `legacy/laravel-port/resources/views/auth/` · Authentification et inscription

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/auth/login.blade.php`](../legacy/laravel-port/resources/views/auth/login.blade.php) | Connexion. Références — `layouts.auth`, `login.store`, `register`, `home`. |
| [`legacy/laravel-port/resources/views/auth/register.blade.php`](../legacy/laravel-port/resources/views/auth/register.blade.php) | Inscription. Références — `layouts.auth`, `register.store`, `login`, `home`. |

#### `legacy/laravel-port/resources/views/candidate/` · Espace du candidat

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/candidate/dashboard.blade.php`](../legacy/laravel-port/resources/views/candidate/dashboard.blade.php) | Tableau de bord. Références — `layouts.candidate`, `candidate.jobs.index`, `candidate.applications.index`, `candidate.applications.show`, `candidate.profile.edit`. |

#### `legacy/laravel-port/resources/views/candidate/applications/` · Suivi et traitement des candidatures

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/candidate/applications/index.blade.php`](../legacy/laravel-port/resources/views/candidate/applications/index.blade.php) | Liste. Références — `layouts.candidate`, `candidate.applications.index`, `candidate.applications.show`, `candidate.jobs.index`. |
| [`legacy/laravel-port/resources/views/candidate/applications/show.blade.php`](../legacy/laravel-port/resources/views/candidate/applications/show.blade.php) | Fiche détaillée. Références — `layouts.candidate`, `candidate.applications.index`, `applications.cv.download`, `jobs.show`. |

#### `legacy/laravel-port/resources/views/candidate/jobs/` · Catalogue et gestion des offres

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/candidate/jobs/index.blade.php`](../legacy/laravel-port/resources/views/candidate/jobs/index.blade.php) | Liste. Références — `layouts.candidate`, `candidate.jobs.index`, `jobs.show`. |

#### `legacy/laravel-port/resources/views/candidate/profile/` · Consultation et modification du profil

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/candidate/profile/edit.blade.php`](../legacy/laravel-port/resources/views/candidate/profile/edit.blade.php) | Modification. Références — `layouts.candidate`, `candidate.profile.update`, `candidate.profile.show`. |
| [`legacy/laravel-port/resources/views/candidate/profile/show.blade.php`](../legacy/laravel-port/resources/views/candidate/profile/show.blade.php) | Fiche détaillée. Références — `layouts.candidate`, `candidate.profile.edit`. |

#### `legacy/laravel-port/resources/views/components/` · Éléments réutilisables

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/components/account-menu.blade.php`](../legacy/laravel-port/resources/views/components/account-menu.blade.php) | Menu du compte. Références — `dashboard`, `logout`. |
| [`legacy/laravel-port/resources/views/components/brand.blade.php`](../legacy/laravel-port/resources/views/components/brand.blade.php) | Identité visuelle. Références — `home`. |
| [`legacy/laravel-port/resources/views/components/empty-state.blade.php`](../legacy/laravel-port/resources/views/components/empty-state.blade.php) | Message de liste vide. |
| [`legacy/laravel-port/resources/views/components/flash-messages.blade.php`](../legacy/laravel-port/resources/views/components/flash-messages.blade.php) | Notifications de session. |
| [`legacy/laravel-port/resources/views/components/footer.blade.php`](../legacy/laravel-port/resources/views/components/footer.blade.php) | Pied de page. Références — `jobs.index`, `about`, `register`, `dashboard`. |
| [`legacy/laravel-port/resources/views/components/hero-search.blade.php`](../legacy/laravel-port/resources/views/components/hero-search.blade.php) | Recherche principale. Références — `jobs.index`. |
| [`legacy/laravel-port/resources/views/components/job-card.blade.php`](../legacy/laravel-port/resources/views/components/job-card.blade.php) | Résumé d’offre. Références — `jobs.show`. |
| [`legacy/laravel-port/resources/views/components/pagination.blade.php`](../legacy/laravel-port/resources/views/components/pagination.blade.php) | Navigation entre pages. |
| [`legacy/laravel-port/resources/views/components/stat-card.blade.php`](../legacy/laravel-port/resources/views/components/stat-card.blade.php) | Indicateur chiffré. |
| [`legacy/laravel-port/resources/views/components/status-badge.blade.php`](../legacy/laravel-port/resources/views/components/status-badge.blade.php) | Étiquette de statut. |

#### `legacy/laravel-port/resources/views/layouts/` · Structures HTML partagées

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/layouts/admin.blade.php`](../legacy/laravel-port/resources/views/layouts/admin.blade.php) | Gabarit de mise en page pour admin. Références — `layouts.base`, `admin.dashboard`, `admin.users.index`, `admin.jobs.index`. |
| [`legacy/laravel-port/resources/views/layouts/auth.blade.php`](../legacy/laravel-port/resources/views/layouts/auth.blade.php) | Gabarit de mise en page pour auth. Références — `layouts.base`. |
| [`legacy/laravel-port/resources/views/layouts/base.blade.php`](../legacy/laravel-port/resources/views/layouts/base.blade.php) | Gabarit de mise en page pour base. |
| [`legacy/laravel-port/resources/views/layouts/candidate.blade.php`](../legacy/laravel-port/resources/views/layouts/candidate.blade.php) | Gabarit de mise en page pour candidate. Références — `layouts.base`, `candidate.dashboard`, `candidate.jobs.index`, `candidate.applications.index`, `candidate.profile.show`. |
| [`legacy/laravel-port/resources/views/layouts/public.blade.php`](../legacy/laravel-port/resources/views/layouts/public.blade.php) | Gabarit de mise en page pour public. Références — `layouts.base`, `jobs.index`, `about`, `dashboard`, `login`, `register`. |
| [`legacy/laravel-port/resources/views/layouts/recruiter.blade.php`](../legacy/laravel-port/resources/views/layouts/recruiter.blade.php) | Gabarit de mise en page pour recruiter. Références — `layouts.base`, `recruiter.dashboard`, `recruiter.jobs.index`, `recruiter.applications.index`, `recruiter.company.edit`. |

#### `legacy/laravel-port/resources/views/public/` · Écrans accessibles aux visiteurs

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/public/about.blade.php`](../legacy/laravel-port/resources/views/public/about.blade.php) | Présentation. Références — `layouts.public`. |
| [`legacy/laravel-port/resources/views/public/home.blade.php`](../legacy/laravel-port/resources/views/public/home.blade.php) | Accueil. Références — `layouts.public`, `jobs.index`, `register`, `dashboard`. |

#### `legacy/laravel-port/resources/views/public/jobs/` · Catalogue et gestion des offres

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/public/jobs/index.blade.php`](../legacy/laravel-port/resources/views/public/jobs/index.blade.php) | Liste. Références — `layouts.public`, `jobs.index`. |
| [`legacy/laravel-port/resources/views/public/jobs/show.blade.php`](../legacy/laravel-port/resources/views/public/jobs/show.blade.php) | Fiche détaillée. Références — `layouts.public`, `jobs.index`, `candidate.applications.show`, `dashboard`, `login`, `candidate.applications.store`. |

#### `legacy/laravel-port/resources/views/recruiter/` · Espace du recruteur

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/recruiter/dashboard.blade.php`](../legacy/laravel-port/resources/views/recruiter/dashboard.blade.php) | Tableau de bord. Références — `layouts.recruiter`, `recruiter.jobs.create`, `recruiter.jobs.index`, `recruiter.jobs.edit`, `recruiter.applications.index`. |

#### `legacy/laravel-port/resources/views/recruiter/applications/` · Suivi et traitement des candidatures

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/recruiter/applications/index.blade.php`](../legacy/laravel-port/resources/views/recruiter/applications/index.blade.php) | Liste. Références — `layouts.recruiter`, `recruiter.applications.index`, `recruiter.applications.show`, `recruiter.jobs.index`. |
| [`legacy/laravel-port/resources/views/recruiter/applications/show.blade.php`](../legacy/laravel-port/resources/views/recruiter/applications/show.blade.php) | Fiche détaillée. Références — `layouts.recruiter`, `recruiter.applications.index`, `applications.cv.download`, `recruiter.applications.accept`, `recruiter.applications.reject`. |

#### `legacy/laravel-port/resources/views/recruiter/company/` · Fiche entreprise

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/recruiter/company/edit.blade.php`](../legacy/laravel-port/resources/views/recruiter/company/edit.blade.php) | Modification. Références — `layouts.recruiter`, `recruiter.company.update`. |

#### `legacy/laravel-port/resources/views/recruiter/jobs/` · Catalogue et gestion des offres

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/resources/views/recruiter/jobs/_form.blade.php`](../legacy/laravel-port/resources/views/recruiter/jobs/_form.blade.php) | Champs partagés du formulaire. |
| [`legacy/laravel-port/resources/views/recruiter/jobs/create.blade.php`](../legacy/laravel-port/resources/views/recruiter/jobs/create.blade.php) | Création. Références — `layouts.recruiter`, `recruiter.jobs.store`, `recruiter.jobs._form`, `recruiter.jobs.index`. |
| [`legacy/laravel-port/resources/views/recruiter/jobs/edit.blade.php`](../legacy/laravel-port/resources/views/recruiter/jobs/edit.blade.php) | Modification. Références — `layouts.recruiter`, `recruiter.jobs.update`, `recruiter.jobs._form`, `recruiter.jobs.close`, `recruiter.jobs.reopen`, `recruiter.jobs.destroy`. |
| [`legacy/laravel-port/resources/views/recruiter/jobs/index.blade.php`](../legacy/laravel-port/resources/views/recruiter/jobs/index.blade.php) | Liste. Références — `layouts.recruiter`, `recruiter.jobs.index`, `recruiter.jobs.create`, `recruiter.jobs.edit`. |

#### `legacy/laravel-port/routes/` · Points d’entrée HTTP et console

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/laravel-port/routes/web.php`](../legacy/laravel-port/routes/web.php) | Associe URL, verbes, noms de routes, contrôleurs et restrictions d’accès. |

#### `legacy/prototype/` · Démonstrateur JavaScript autonome avec état local

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/prototype/index.html`](../legacy/prototype/index.html) | Point d’entrée HTML du prototype autonome. |
| [`legacy/prototype/package-lock.json`](../legacy/prototype/package-lock.json) | Fixe les versions et les empreintes des dépendances pour npm ci. |
| [`legacy/prototype/package.json`](../legacy/prototype/package.json) | Déclare les bibliothèques JavaScript et les commandes npm du module. |

#### `legacy/prototype/src/` · Sources de l’interface

| Fichier | Rôle et fonctionnement |
|---|---|
| [`legacy/prototype/src/main.js`](../legacy/prototype/src/main.js) | Gère le rendu et l’état de démonstration du prototype dans le navigateur. |
| [`legacy/prototype/src/styles.css`](../legacy/prototype/src/styles.css) | Met en forme les écrans du prototype autonome. |

<a id="locaux"></a>

## Fichiers locaux et générés

Ces chemins peuvent varier selon la machine. Les noms individuels de sessions, de CV et de fichiers compilés ne sont pas reproduits.

| Chemin | Usage |
|---|---|
| `.git/` | Historique, branches, index et paramètres locaux de Git. |
| `.bolt/memory.md` | Notes locales de l’outil Bolt. |
| `COMPTES_DEMO_LOCAL.txt` | Informations locales de connexion pour la démonstration. Garder ce fichier privé. |
| `backend/.env` | Configuration réelle, clé et accès à la base. Ne pas publier. |
| `backend/vendor/` | Bibliothèques Composer et chargeur `autoload.php`. |
| `backend/.phpunit.result.cache` | Résultats mémorisés par PHPUnit. |
| `backend/bootstrap/cache/packages.php` et `services.php` | Découverte des paquets et registre des services. |
| `backend/public/build/` | Manifeste Vite et ressources compilées sous `assets/`. |
| `backend/storage/app/private/cvs/` | PDF privés référencés par `applications.cv_path`. À sauvegarder avec la base. |
| `backend/storage/framework/sessions/` | Sessions du pilote fichier. |
| `backend/storage/framework/testing/disks/` | Disques simulés pendant les tests. |
| `backend/storage/framework/views/` | PHP généré à partir des modèles Blade. |
| `backend/storage/inertia-devtools/` | Données locales des outils de développement Inertia. |
| `backend/storage/logs/laravel.log` | Journal applicatif à consulter en cas d’erreur serveur. |
| `frontend/node_modules/` et `legacy/prototype/node_modules/` | Paquets npm installés séparément dans les deux projets. |
| `legacy/prototype/dist/` | Distribution compilée du prototype historique. |
