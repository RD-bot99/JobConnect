# JobConnect V2 — Guide de migration vers Laravel 11+ & MySQL

Ce dossier `laravel-port/` contient l’ensemble des fichiers sources prêts à être intégrés dans un véritable projet **Laravel 11+ (PHP 8.2+)** avec **MySQL**, tout en conservant le prototype Vite fonctionnel dans le dossier parent.

> **Important :** Aucun exécutable PHP/Composer/MySQL n’est présent dans l’environnement de génération initial. Les fichiers ci-dessous n’ont donc pas encore été exécutés contre un serveur PHP/MySQL ; suivez ce guide étape par étape sur votre poste Windows pour installer, migrer, seeder et tester l’application localement.

---

## 1. Choix techniques & compatibilité Laravel 11+

- **PHP 8.2+ / Laravel 11+** :
  - Aucun fichier `app/Http/Kernel.php` : les alias de middleware (`active`, `role`) sont enregistrés dans `bootstrap/app.php` via `->withMiddleware(...)`.
  - Authentification 100 % manuelle avec `Auth`, `Hash`, sessions Laravel, Form Requests (`app/Http/Requests/`) et Policies (`app/Policies/`), sans Breeze, Jetstream ni Fortify.
  - Découverte automatique des Policies (`JobPolicy` pour `App\Models\Job`, `ApplicationPolicy` pour `App\Models\Application`) et autorisation explicite via `Gate::authorize(...)` dans les contrôleurs.
  - **Table `jobs` :** Laravel 11+ crée par défaut une migration `database/migrations/0001_01_01_000002_create_jobs_table.php` destinée aux files d’attente (queues). JobConnect utilisant la table `jobs` pour les offres d’emploi, **vous devez supprimer cette migration par défaut de Laravel** avant de lancer `php artisan migrate` (voir section 5).
- **Frontend sans Vite / sans npm côté Laravel :**
  - `public/css/app.css` provient de `src/styles.css` (avec quelques classes utilitaires ajoutées à la fin pour les erreurs de validation, les bannières flash et la pagination Laravel).
  - `public/js/app.js` provient de `src/main.js`, entièrement nettoyé de `localStorage` et de la logique métier simulée.
  - Les deux fichiers sont chargés dans `resources/views/layouts/base.blade.php` avec `asset('css/app.css')` et `asset('js/app.js')`.
  - Aucune bibliothèque externe d’icônes n’est utilisée dans le prototype (`<span class="icon">...</span>` avec glyphes Unicode) : aucun paquet npm ni CDN d’icônes supplémentaire n’est nécessaire.
- **Note sur la palette CSS :**
  - `--navy-900: #14213D`, `--blue-600: #2563EB`, `--green-600: #16A34A`, `--red-600: #DC2626` correspondent à la palette de référence.
  - Le prototype utilise `--page: #E5EBF1` pour le fond général (au lieu de `#F5F7FB`), valeur conservée à l’identique pour rester fidèle au prototype.

---

## 2. Prérequis sur Windows

Vérifiez que les outils suivants sont installés et disponibles dans votre terminal :
- **PHP >= 8.2** (avec extensions `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- **Composer**
- **MySQL 8.0+ / MariaDB 10.6+** (via Laragon, XAMPP, WAMP ou MySQL Server)

---

## 3. Création du projet Laravel

Ouvrez **PowerShell** ou **CMD** dans le dossier où vous souhaitez créer votre projet Laravel (par exemple `C:\projets`), puis exécutez :

```powershell
composer create-project laravel/laravel jobconnect-laravel
cd jobconnect-laravel
```

*(Aucune dépendance Composer ou npm supplémentaire n’est requise.)*

---

## 4. Création de la base de données MySQL et configuration `.env`

### 4.1. Créer la base de données MySQL

Connectez-vous à MySQL (via phpMyAdmin, MySQL Workbench ou le client CLI) et exécutez :

```sql
CREATE DATABASE jobconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4.2. Configurer le fichier `.env`

Ouvrez `.env` à la racine de `jobconnect-laravel` et configurez les paramètres suivants :

```dotenv
APP_NAME="JobConnect"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jobconnect
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=sync
SESSION_DRIVER=database

# Identifiants de l'administrateur local (lus par AdminSeeder, jamais écrits en dur dans le code)
ADMIN_NAME="Admin JobConnect"
ADMIN_EMAIL="admin@jobconnect.ma"
ADMIN_PASSWORD="AdminDevPassword2026!"
```

> **Sécurité :** Adaptez `DB_USERNAME`, `DB_PASSWORD`, `ADMIN_EMAIL` et `ADMIN_PASSWORD` à votre environnement local. Ne commitez jamais votre fichier `.env` dans Git.

---

## 5. Suppression de la migration queue `jobs` par défaut

Avant de copier les fichiers de `laravel-port/`, supprimez les migrations par défaut de Laravel qui entrent en conflit ou ne sont pas nécessaires (notamment `create_users_table` et `create_jobs_table` pour la queue) :

### Sous PowerShell :
```powershell
Remove-Item -Force database\migrations\0001_01_01_000000_create_users_table.php -ErrorAction SilentlyContinue
Remove-Item -Force database\migrations\0001_01_01_000002_create_jobs_table.php -ErrorAction SilentlyContinue
```

### Sous CMD :
```cmd
del /F /Q database\migrations\0001_01_01_000000_create_users_table.php
del /F /Q database\migrations\0001_01_01_000002_create_jobs_table.php
```

*(Gardez `0001_01_01_000001_create_cache_table.php` si `CACHE_STORE=database` dans `.env`.)*

---

## 6. Copie des fichiers depuis `laravel-port/` vers `jobconnect-laravel/`

Supposez que :
- `PORT_DIR` = chemin complet vers `...\project\laravel-port`
- `LARAVEL_DIR` = chemin complet vers `...\jobconnect-laravel`

### Tableau de correspondance exact des fichiers

| Source dans `laravel-port/` | Destination dans `jobconnect-laravel/` |
|---|---|
| `app/Http/Controllers/**` | `app/Http/Controllers/**` |
| `app/Http/Middleware/*` | `app/Http/Middleware/*` |
| `app/Http/Requests/**` | `app/Http/Requests/**` |
| `app/Models/*` | `app/Models/*` |
| `app/Policies/*` | `app/Policies/*` |
| `bootstrap/app.php` | `bootstrap/app.php` |
| `database/migrations/*` | `database/migrations/*` |
| `database/seeders/*` | `database/seeders/*` |
| `public/css/app.css` | `public/css/app.css` |
| `public/js/app.js` | `public/js/app.js` |
| `resources/views/**` | `resources/views/**` |
| `routes/web.php` | `routes/web.php` |

### Commandes de copie sous PowerShell (depuis `LARAVEL_DIR`) :

```powershell
$PORT = "C:\Users\Inviter\Downloads\project-bolt-sb1-zwpz3afj\project\laravel-port"

Copy-Item "$PORT\app\*" -Destination ".\app\" -Recurse -Force
Copy-Item "$PORT\bootstrap\app.php" -Destination ".\bootstrap\app.php" -Force
Copy-Item "$PORT\database\*" -Destination ".\database\" -Recurse -Force
New-Item -ItemType Directory -Force -Path ".\public\css", ".\public\js" | Out-Null
Copy-Item "$PORT\public\css\app.css" -Destination ".\public\css\app.css" -Force
Copy-Item "$PORT\public\js\app.js" -Destination ".\public\js\app.js" -Force
Copy-Item "$PORT\resources\views\*" -Destination ".\resources\views\" -Recurse -Force
Copy-Item "$PORT\routes\web.php" -Destination ".\routes\web.php" -Force
```

### Commandes de copie sous CMD (depuis `LARAVEL_DIR`) :

```cmd
set PORT=C:\Users\Inviter\Downloads\project-bolt-sb1-zwpz3afj\project\laravel-port

xcopy "%PORT%\app\*" ".\app\" /E /I /Y
copy /Y "%PORT%\bootstrap\app.php" ".\bootstrap\app.php"
xcopy "%PORT%\database\*" ".\database\" /E /I /Y
if not exist ".\public\css" mkdir ".\public\css"
if not exist ".\public\js" mkdir ".\public\js"
copy /Y "%PORT%\public\css\app.css" ".\public\css\app.css"
copy /Y "%PORT%\public\js\app.js" ".\public\js\app.js"
xcopy "%PORT%\resources\views\*" ".\resources\views\" /E /I /Y
copy /Y "%PORT%\routes\web.php" ".\routes\web.php"
```

---

## 7. Vérification du stockage privé des CV

Vérifiez dans `config/filesystems.php` que le disque `local` pointe bien vers le dossier privé (configuration par défaut de Laravel 11.27+ / 12) :

```php
'local' => [
    'driver' => 'local',
    'root' => storage_path('app/private'),
    'serve' => true,
    'throw' => false,
],
```

Ainsi, `$request->file('cv')->store('cvs', 'local')` enregistrera automatiquement chaque CV PDF avec un nom généré aléatoirement dans :
`storage/app/private/cvs/`

**Ne lancez jamais `php artisan storage:link` pour exposer ce dossier** et ne déplacez pas les CV dans `storage/app/public` ni dans `public/`. Le téléchargement se fait uniquement via la route protégée `/candidatures/{application}/cv` (`ApplicationCvController@download`).

*(Note : si votre version exacte de Laravel 11 définit `'root' => storage_path('app')` pour le disque `local`, changez-le en `storage_path('app/private')` dans `config/filesystems.php`.)*

---

## 8. Migrations, Seeders et lancement du serveur

Exécutez les commandes suivantes depuis la racine de `jobconnect-laravel` :

```powershell
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

Ouvrez ensuite votre navigateur sur : **http://127.0.0.1:8000**

*(Si vous souhaitez réinitialiser complètement la base en local : `php artisan migrate:fresh --seed`.)*

---

## 9. Comptes de test (environnement local uniquement)

Après exécution de `php artisan db:seed` avec `APP_ENV=local` :

| Rôle | E-mail | Mot de passe (dev) | Statut |
|---|---|---|---|
| **Administrateur** | Valeur de `ADMIN_EMAIL` dans `.env` (ex. `admin@jobconnect.ma`) | Valeur de `ADMIN_PASSWORD` dans `.env` | Actif |
| **Candidat 1** | `yasmine@jobconnect.ma` | `demo1234` | Actif |
| **Candidat 2** | `karim@jobconnect.ma` | `demo1234` | Actif |
| **Candidat suspendu** | `omar@jobconnect.ma` | `demo1234` | Suspendu (`is_active = false`) |
| **Recruteur 1 (Atlas Digital)** | `rh@atlas.ma` | `demo1234` | Actif |
| **Recruteur 2 (Médina Studio)** | `jobs@medina.ma` | `demo1234` | Actif |

---

## 10. Check-list des 18 scénarios de test à vérifier localement

Une fois l’application démarrée avec `php artisan serve`, validez chacun des 18 scénarios suivants :

- [ ] **1. Inscription d’un candidat :** Aller sur `/inscription`, choisir le rôle *Candidat*, remplir le formulaire et vérifier la redirection vers `/candidate/dashboard` ainsi que la création en base dans `users` et `candidate_profiles`.
- [ ] **2. Inscription d’un recruteur :** Aller sur `/inscription`, choisir le rôle *Recruteur*, valider et vérifier la redirection vers `/recruiter/dashboard` ainsi que la création dans `users` et `company_profiles` (et vérifier qu’il est impossible d’envoyer `role=admin` via l’inscription publique).
- [ ] **3. Connexion selon le rôle :** Se connecter successivement avec un compte candidat (`yasmine@jobconnect.ma`), recruteur (`rh@atlas.ma`) et administrateur (`ADMIN_EMAIL`), et vérifier la redirection automatique vers le bon dashboard.
- [ ] **4. Connexion refusée pour un utilisateur suspendu :** Tenter de se connecter avec `omar@jobconnect.ma` / `demo1234` et vérifier le refus avec le message de compte suspendu.
- [ ] **5. Publication d’une offre par un recruteur :** En tant que recruteur (`rh@atlas.ma`), ouvrir `/recruiter/offres/nouvelle`, créer une offre et vérifier son apparition dans `/recruiter/offres` et `/offres`.
- [ ] **6. Modification de sa propre offre :** En tant que `rh@atlas.ma`, modifier une offre d’Atlas Digital depuis `/recruiter/offres/{id}/modifier` et vérifier la mise à jour.
- [ ] **7. Tentative de modification d’une offre appartenant à un autre recruteur :** Connecté en tant que `rh@atlas.ma`, tenter d’accéder à l’URL d’édition `/recruiter/offres/{id}/modifier` d’une offre créée par Médina Studio (`jobs@medina.ma`) et vérifier l’erreur **403 Forbidden**.
- [ ] **8. Recherche d’une offre :** Sur `/offres` (et `/candidate/offres`), tester le filtre par mot-clé (titre), par ville, par type de contrat (`CDI`, `CDD`, `Stage`) et la pagination.
- [ ] **9. Candidature avec un PDF valide :** Connecté en tant que candidat (`karim@jobconnect.ma`), ouvrir une offre publiée et non expirée, déposer un fichier `.pdf` de moins de 5 Mo et vérifier la création de la candidature + l’enregistrement du fichier dans `storage/app/private/cvs/` (et sa non-accessibilité directe via URL publique).
- [ ] **10. Refus d’un fichier qui n’est pas un PDF :** Tenter d’envoyer un fichier `.jpg`, `.png` ou `.docx` lors d’une candidature et vérifier le rejet par la validation serveur.
- [ ] **11. Refus d’un fichier supérieur à 5 Mo :** Tenter d’envoyer un fichier `.pdf` > 5 Mo et vérifier le message d’erreur côté serveur.
- [ ] **12. Prévention des candidatures en doublon :** Retourner sur une offre à laquelle le candidat a déjà postulé : le bouton affiche *Voir ma candidature* et toute requête `POST` directe est bloquée (et protégée par la contrainte MySQL `UNIQUE(candidate_profile_id, job_id)`).
- [ ] **13. Acceptation d’une candidature :** Connecté en tant que recruteur propriétaire de l’offre, ouvrir une candidature `pending` et cliquer sur *Accepter la candidature*. Vérifier le passage à `accepted` et le blocage des boutons de décision par la suite.
- [ ] **14. Refus d’une candidature :** Sur une autre candidature `pending`, cliquer sur *Refuser la candidature* et vérifier le passage définitif à `rejected`.
- [ ] **15. Consultation du statut par le candidat :** Connecté en tant que candidat, vérifier le statut mis à jour dans `/candidate/candidatures` et `/candidate/candidatures/{id}`, ainsi que le téléchargement protégé de son CV via `/candidatures/{id}/cv`.
- [ ] **16. Gestion des utilisateurs par l’administrateur :** Connecté en tant qu’admin, aller sur `/admin/utilisateurs`, suspendre puis réactiver un compte non-admin, et vérifier qu’un compte admin reste protégé.
- [ ] **17. Gestion des offres par l’administrateur :** Sur `/admin/offres`, fermer/rouvrir une offre puis effectuer une suppression logique (`SoftDeletes`) sur une offre de test, et vérifier que ses anciennes candidatures restent consultables dans l’historique.
- [ ] **18. Vérification des accès selon les rôles :**
  - Visiteur non connecté sur `/candidate/dashboard`, `/recruiter/dashboard`, `/admin/dashboard` ou `/candidatures/1/cv` -> redirigé vers `/connexion`.
  - Candidat sur `/recruiter/dashboard` ou `/admin/dashboard` -> **403**.
  - Recruteur sur `/candidate/dashboard`, `/admin/dashboard` ou `/recruiter/candidatures/{id_autre_entreprise}` -> **403**.
  - Candidat sur `/candidate/candidatures/{id_autre_candidat}` ou `/candidatures/{id_autre_candidat}/cv` -> **403**.
