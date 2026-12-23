# JobConnect

JobConnect réunit candidats et recruteurs au sein d’une application Laravel avec une interface React et Inertia.

## Organisation

| Dossier | Contenu |
|---|---|
| [frontend](./frontend/README.md) | React, composants, pages, styles Tailwind, Vite et tests navigateur |
| [backend](./backend/README.md) | Laravel, routes, authentification, autorisations, modèles, migrations, stockage privé et tests PHP |
| [docs](./docs) | Rapport et captures de démonstration |
| [legacy](./legacy) | Ancien prototype JavaScript, portage intermédiaire et anciennes vues Blade conservés pour référence |

Vite compile les fichiers de `frontend/src/` dans `backend/public/build/`. Laravel sert toute l’application. Les comptes et les sessions restent gérés par Laravel.

## Aperçus

Ces captures utilisent les données de démonstration de `jobconnect_test`.

| Écran | Ordinateur | Mobile |
|---|---|---|
| Accueil | [1440 px](./docs/screenshots/accueil-1440.png) | [375 px](./docs/screenshots/accueil-375.png) |
| Offres | [1440 px](./docs/screenshots/offres-1440.png) | [375 px](./docs/screenshots/offres-375.png) |
| Candidat | [1440 px](./docs/screenshots/candidate-1440.png) | [375 px](./docs/screenshots/candidate-375.png) |
| Recruteur | [1440 px](./docs/screenshots/recruiter-1440.png) | [375 px](./docs/screenshots/recruiter-375.png) |
| Administration | [1440 px](./docs/screenshots/admin-1440.png) | [375 px](./docs/screenshots/admin-375.png) |
| Utilisateurs | [1440 px](./docs/screenshots/utilisateurs-1440.png) | [375 px](./docs/screenshots/utilisateurs-375.png) |

## Prérequis

- PHP 8.3+ avec `pdo_mysql`, `mbstring`, `openssl` et `fileinfo`
- Composer
- Node.js et npm (compilation vérifiée avec Node 24)
- MySQL Community Server 8.0+

## Démarrage local

Depuis la racine du dépôt, dans PowerShell :

```powershell
npm --prefix frontend ci
npm --prefix frontend run build
Set-Location .\backend
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Configurez `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD`
dans `.env` pour votre serveur MySQL. Définissez aussi `ADMIN_PASSWORD` et
`DEMO_ACCOUNT_PASSWORD` dans ce fichier local avant le seeding. `.env` est
ignoré par Git : ne publiez ni ses valeurs ni des mots de passe.

Créez la base de l’application et celle, séparée, réservée aux tests :

```sql
CREATE DATABASE IF NOT EXISTS jobconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS jobconnect_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```powershell
php artisan migrate:status
```

Pour une nouvelle installation locale uniquement, générez `APP_KEY` si la
variable est vide, puis examinez et appliquez les migrations en attente.
Sauvegardez toute base contenant déjà des données avant d'appliquer des
migrations. Lancez les seeders uniquement si vous souhaitez créer ou
réinitialiser les comptes de démonstration locaux.

```powershell
php artisan migrate
php artisan db:seed
php artisan serve
```

Ouvrez <http://127.0.0.1:8000>. Après installation, le lanceur Windows reste disponible à la racine. Pour le développement React, exécutez `npm --prefix frontend run dev` dans un second terminal à la racine.

## Comptes de démonstration

Les seeders créent ces comptes uniquement en local et dans les tests. Leur mot
de passe est configuré par `DEMO_ACCOUNT_PASSWORD` dans le `.env` local et
n’est pas publié dans le dépôt.

| Rôle | Adresse e-mail |
|---|---|
| Candidat | `yasmine@jobconnect.ma` |
| Candidat | `karim@jobconnect.ma` |
| Candidat suspendu | `omar@jobconnect.ma` |
| Recruteur | `rh@atlas.ma` |
| Recruteur | `jobs@medina.ma` |
| Recruteur Netflix | `rh@netflix.ma` |
| Recruteur Spotify | `rh@spotify.ma` |
| Recruteur PayPal | `rh@paypal.ma` |
| Administrateur | `admin@jobconnect.ma` (mot de passe défini par `ADMIN_PASSWORD`) |

Ces comptes sont réservés aux démonstrations locales ; ne les utilisez pas en
production.

## Tests

```powershell
Set-Location .\backend
php artisan test
```

La suite utilise `jobconnect_test` et reprend les paramètres MySQL de `.env`.
Pour le guide d’exploitation et de migration sécurisé, consultez
[`laravel-port/README_MIGRATION.md`](./legacy/laravel-port/README_MIGRATION.md).
