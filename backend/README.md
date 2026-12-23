# JobConnect · Backend Laravel

Le serveur Laravel gère les sessions, les autorisations, les validations et les données MySQL. Il fournit les données des pages React via Inertia.

| Dossier | Responsabilité |
|---|---|
| `app/Http/Controllers` | Parcours publics, authentification et espaces Candidate, Recruiter et Admin |
| `app/Http/Middleware`, `app/Policies` | Comptes actifs, rôles et accès aux offres, aux dossiers et aux CV |
| `app/Http/Requests` | Validation des formulaires |
| `app/Models`, `database` | Modèles Eloquent, migrations et données de démonstration |
| `app/Support` | Préparation des données destinées à React |
| `routes/web.php` | Routes HTTP et groupes protégés |
| `resources/views/app.blade.php` | Document HTML qui charge React |
| `storage/app/private/cvs` | PDF privés, exclus du dépôt |
| `tests` | Tests PHP unitaires et fonctionnels |

## Exécution

Suivre le [guide d’installation](../README.md) pour préparer les dépendances et la base. Dans ce dossier, lancer `php artisan serve`. Le point d’entrée HTTP est `public/index.php`. Seul le dossier `public/` doit être exposé par le serveur web.

Le [frontend](../frontend/README.md) se trouve dans le dossier voisin. Le serveur Vite écrit `public/hot` pendant le développement et la compilation produit `public/build/manifest.json`. Laravel utilise `src/app.jsx` comme clé de ce manifeste. Le chemin des pages Inertia est défini dans `app/Providers/AppServiceProvider.php`.

## Tests

Utiliser `php artisan test` avec la configuration MySQL de `phpunit.xml`. La suite réinitialise la base dédiée `jobconnect_test`. Ne pas exécuter simultanément les tests PHP et le scénario navigateur.
