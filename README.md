# JobConnect

JobConnect est une application Laravel de recrutement pour les candidats, les
recruteurs et les administrateurs. Le projet Laravel exécutable se trouve dans
[`jobconnect-laravel`](./jobconnect-laravel).

## Prérequis

- PHP 8.3+ avec `pdo_mysql`, `mbstring`, `openssl` et `fileinfo`
- Composer
- MySQL Community Server 8.0+

## Démarrage local

Depuis la racine du dépôt, dans PowerShell :

```powershell
Set-Location .\jobconnect-laravel
composer install
Copy-Item .env.example .env
```

Configurez `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD`
dans `.env` pour votre serveur MySQL. Définissez aussi `ADMIN_PASSWORD` avant
le seeding ; le fichier `.env` est ignoré par Git et ne doit pas être publié.

Créez la base de l’application et celle, séparée, réservée aux tests :

```sql
CREATE DATABASE jobconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE jobconnect_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```powershell
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Ouvrez <http://127.0.0.1:8000>.

## Comptes de démonstration

Les comptes candidat et recruteur utilisent `demo1234` dans la base locale :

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
Set-Location .\jobconnect-laravel
php artisan test
```

La suite utilise `jobconnect_test` et reprend les paramètres MySQL de `.env`.
Pour le guide de migration détaillé et la liste des scénarios, consultez
[`laravel-port/README_MIGRATION.md`](./laravel-port/README_MIGRATION.md).
