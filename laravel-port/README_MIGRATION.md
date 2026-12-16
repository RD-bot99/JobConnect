# JobConnect — Guide de migration et d’exploitation (Laravel 13 / MySQL 8)

## Application active

L’application exécutable est dans [`jobconnect-laravel/`](../jobconnect-laravel/).
Le dossier `laravel-port/` est une archive du portage : ne copiez pas ses
fichiers par-dessus l’application active et ne supprimez pas de migrations pour
la démarrer. Les prérequis et commandes de base sont aussi décrits dans le
[`README.md`](../README.md) à la racine.

Versions vérifiées dans le projet :

- Laravel `^13.17` et PHP `^8.3` requis par [`composer.json`](../jobconnect-laravel/composer.json) ;
- PHP 8.5 et MySQL Community Server 8.0.40 dans l’environnement local vérifié ;
- Blade et les fichiers CSS/JavaScript servis depuis `public/` ; Vite n’est pas requis pour lancer Laravel.

## Schéma MySQL actuel

Les tables principales de l’application sont :

| Table | Rôle |
|---|---|
| `users` | Comptes candidat, recruteur et administrateur |
| `candidate_profiles` | Profil candidat, dont les compétences sous forme de texte |
| `company_profiles` | Profil entreprise lié à un recruteur |
| `jobs` | Offres d’emploi liées à un profil entreprise |
| `applications` | Candidatures liées à un profil candidat et à une offre |

Laravel utilise également des tables de support, notamment `migrations`,
`sessions`, `cache`, `cache_locks` et `password_reset_tokens`. La table `jobs`
sert aux offres d’emploi ; ne la confondez pas avec une table de file
d’attente Laravel.

Les compétences ne sont pas normalisées : aucune table `skills`,
`candidate_skill` ou `job_skill` n’existe actuellement. La migration
`applications` définit une contrainte UNIQUE sur
`(candidate_profile_id, job_id)`, et `users.email` est unique. Vérifiez
toujours les migrations et la base courante avant de documenter une évolution.

Les migrations actives se trouvent dans
[`jobconnect-laravel/database/migrations/`](../jobconnect-laravel/database/migrations/).
Ne les supprimez pas et ne modifiez pas le schéma sans besoin confirmé.

## Configuration locale

La base applicative est `jobconnect` ; les tests utilisent la base distincte
`jobconnect_test`. Les identifiants locaux sont configurés dans
`jobconnect-laravel/.env`, qui est ignoré par Git. Ne copiez pas de mot de passe
ou de donnée personnelle dans ce guide ou dans le dépôt.

Depuis PowerShell, dans la racine du dépôt :

```powershell
Set-Location .\jobconnect-laravel
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Configurez ensuite les paramètres MySQL et les variables `ADMIN_EMAIL`,
`ADMIN_PASSWORD` et `DEMO_ACCOUNT_PASSWORD` dans le fichier `.env` local.
Utilisez des valeurs propres à votre environnement. Ne remplacez pas un
`.env` existant et ne publiez jamais son contenu.

Pour une base locale neuve uniquement, créez les bases sans supprimer celles
qui existent déjà :

```sql
CREATE DATABASE IF NOT EXISTS jobconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS jobconnect_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sur une installation neuve, générez la clé d’application seulement si
`APP_KEY` est vide. Avant toute migration sur une base contenant des données,
vérifiez la connexion et l’état des migrations, puis sauvegardez la base :

```powershell
php artisan env
php artisan migrate:status
```

N’appliquez que les migrations examinées et nécessaires. Ne lancez jamais de
commande de réinitialisation ou de suppression sur `jobconnect`.

## Seeders, lancement et tests

Les seeders de démonstration sont réservés aux environnements `local` et
`testing`. `AdminSeeder` requiert `ADMIN_EMAIL` et `ADMIN_PASSWORD` ; les
comptes de démonstration requièrent `DEMO_ACCOUNT_PASSWORD`. Configurez-les
localement. Vérifiez l’environnement et la connexion avant d’exécuter un
seeder.

Pour lancer l’application :

```powershell
php artisan serve
```

Ouvrez <http://127.0.0.1:8000>. Le code des CV est conservé sur le disque
`local`, sous `storage/app/private/cvs/`, et téléchargé via une route autorisée.
Ne lancez pas `php artisan storage:link` pour exposer ce répertoire.

Les tests automatisés sont configurés dans `phpunit.xml` pour
`jobconnect_test` :

```powershell
php artisan test
```

La suite utilise `RefreshDatabase` : vérifiez que `DB_DATABASE` correspond à
`jobconnect_test` avant son exécution. Cette base doit rester distincte de
`jobconnect`; ne dirigez jamais les tests vers la base applicative.

Les tests et contrôleurs de l’application active sont dans
[`jobconnect-laravel/tests/`](../jobconnect-laravel/tests/) et
[`jobconnect-laravel/app/`](../jobconnect-laravel/app/).
