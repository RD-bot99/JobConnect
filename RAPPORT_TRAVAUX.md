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
- Le service Windows `MySQL80` démarre MySQL 8 automatiquement sur
  `127.0.0.1:3306`, le port MySQL standard.
- Le `.env` local de Laravel utilise `DB_CONNECTION=mysql` et `DB_PORT=3306`.
- Les données actives de JobConnect résident dans une copie persistante sous
  `C:\ProgramData\JobConnect\MySQL8\Data`. Le dossier de données MySQL80 qui
  existait auparavant n'a pas été remplacé.
- La base de l'application est `jobconnect` ; la base séparée des tests est
  `jobconnect_test`.
- Les migrations et les seeders ont été exécutés sur MySQL 8.
- Le service de base de données XAMPP (MariaDB) est arrêté et son démarrage
  automatique a été désactivé. XAMPP n'est pas utilisé par l'application.
- Le fichier `.env` local contient les paramètres de connexion, mais reste
  ignoré par Git. Aucun mot de passe local n'est inclus dans ce rapport.
- Des sauvegardes locales hors du dépôt conservent une copie complète des
  données XAMPP, un export SQL de toutes les bases MySQL 8 et l'ancienne
  configuration du service.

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

**Résultat revérifié après le passage au port 3306 : 11 tests réussis,
64 assertions**, exécutés avec la base `jobconnect_test` sur MySQL 8.
Les pages d'accueil et des offres renvoient également HTTP 200.

Les contrôles précédemment exécutés ont également confirmé la syntaxe des
fichiers PHP (`php -l`) et la validité de `composer.json`
(`composer validate --no-check-publish`).

## Documentation et publication

- Le [README principal](./README.md) et le
  [guide de migration](./laravel-port/README_MIGRATION.md) indiquent maintenant
  MySQL Community Server 8.0+ comme prérequis, sans proposer MariaDB.
- Le commit `f1cb64c` contient l'application Laravel exécutable.
- Le commit `9fb9e89` met à jour la documentation pour MySQL 8.
- Le commit `a47a6ba` ajoute ce rapport des travaux.
- La configuration du service Windows et le `.env` local ne sont pas publiés
  dans le dépôt ; le `.env` est ignoré par Git.

Pour les commandes d'installation, de migration, de lancement et de tests,
consultez le [README principal](./README.md).
