# Rapport des travaux — JobConnect

**Date :** 16 décembre 2026
**Dépôt :** [RD-bot99/JobConnect](https://github.com/RD-bot99/JobConnect)
**Branche :** `main`

## Résumé

Le projet a été intégré comme application Laravel exécutable. Le lancement et
les tests utilisent Laravel et **MySQL Community Server 8**, pas MariaDB. Les
changements ont été publiés sur GitHub.

## Application Laravel

- L'application Laravel exécutable se trouve dans `jobconnect-laravel/`.
- Les sources du projet ont été intégrées avec les migrations, les seeders,
  les vues et les ressources statiques.
- Le lancement local se fait avec `php artisan serve` à l'adresse
  <http://127.0.0.1:8000>.
- La tâche VS Code **Démarrer JobConnect (Laravel)** lance `php artisan serve`
  depuis le dossier Laravel.
- Vite n'est pas utilisé pour lancer l'application Laravel. Le prototype Vite
  d'origine reste dans le dépôt, mais n'est pas le serveur de l'application.

## Base de données

- Le moteur configuré et testé est **MySQL Community Server 8.0.40**, avec le
  pilote `mysql` de Laravel.
- L'instance MySQL locale testée répondait sur le port `3307`.
- La base de l'application est `jobconnect` ; la base séparée des tests est
  `jobconnect_test`.
- Les migrations et les seeders ont été exécutés sur MySQL 8.
- L'instance MariaDB temporaire utilisée auparavant a été arrêtée ; elle n'est
  pas utilisée par l'application.
- Le fichier `.env` local contient les paramètres de connexion, mais reste
  ignoré par Git. Aucun mot de passe local n'est inclus dans ce rapport.

L'instance locale MySQL 8 était démarrée dans l'environnement de travail. Son
port et son processus peuvent ne pas être conservés après un redémarrage de la
machine ; le service Windows `MySQL80` n'était pas celui utilisé pour les tests.

## Comptes et parcours testés

Les comptes candidats et recruteurs de démonstration sont ceux indiqués dans
le [README](./README.md) ; leur mot de passe local de démonstration est
`demo1234`. Le mot de passe administrateur est fourni séparément par la
configuration locale `ADMIN_PASSWORD`.

Les tests vérifient notamment :

- la connexion des comptes candidat, recruteur et administrateur, et l'accès
  à leur tableau de bord respectif ;
- le refus de connexion du compte candidat suspendu ;
- le refus d'accès aux tableaux de bord d'un autre rôle et la redirection des
  visiteurs non connectés ;
- l'affichage des offres publiques ;
- le dépôt d'un CV PDF par un candidat et le blocage d'une candidature en
  doublon ;
- les décisions d'un recruteur uniquement sur ses propres candidatures ;
- l'accès au CV privé uniquement par son propriétaire ;
- le refus d'une inscription publique avec le rôle administrateur.

**Résultat enregistré : 11 tests réussis, 64 assertions**, exécutés avec la
base `jobconnect_test` sur MySQL 8.

Les contrôles précédemment exécutés ont également confirmé la syntaxe des
fichiers PHP (`php -l`) et la validité de `composer.json`
(`composer validate --no-check-publish`).

## Documentation et publication

- Le [README principal](./README.md) et le
  [guide de migration](./laravel-port/README_MIGRATION.md) indiquent maintenant
  MySQL Community Server 8.0+ comme prérequis, sans proposer MariaDB.
- Le commit `f1cb64c` contient l'application Laravel exécutable.
- Le commit `9fb9e89` met à jour la documentation pour MySQL 8.
- La branche locale `main` a été vérifiée identique à `origin/main` après la
  publication du commit `9fb9e89`.

Pour les commandes d'installation, de migration, de lancement et de tests,
consultez le [README principal](./README.md).
