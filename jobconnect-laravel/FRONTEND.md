# JobConnect · Interface React

## Démarrage

Depuis `jobconnect-laravel`, utiliser `composer install`, `npm ci` puis `npm run build`. Le lanceur Windows à la racine sert ensuite le site avec PHP. En développement, lancer `npm run dev` en parallèle de Laravel et ouvrir l’URL Laravel. Le serveur Vite à la racine du dépôt et son fichier `src/main.js` sont indépendants.

Toutes les pages métier utilisent Inertia et React. Les anciennes vues et ressources statiques restent disponibles dans le dépôt. Le seul gabarit Blade nécessaire au montage de l’interface est `resources/views/app.blade.php`.

## Architecture

- `routes/web.php` et les contrôleurs Laravel conservent les routes, les validations, la session, le CSRF et les contrôles de rôle. Les nouvelles routes GET /admin/offres/{job} et GET /recruiter/offres/{job} donnent accès aux détails de gestion. Le recruteur doit posséder l’offre.
- `app/Support/PageData.php` sélectionne les données envoyées au navigateur. Les candidatures ne contiennent aucun chemin de stockage. Le lien de téléchargement renvoie vers le contrôleur autorisé par ApplicationPolicy.
- `HandleInertiaRequests` partage l’utilisateur courant, les URL communes, les contrats et les messages de session. Une réponse Inertia 409 avec X-Inertia-Location force le rechargement du document au changement de session. Les formulaires utilisent useForm et les redirections Laravel, sans API REST distincte.
- `resources/js/app.jsx` charge les pages à la demande. `pages/Public` et `pages/Auth` couvrent le site et les comptes. `Dashboard.jsx` et les pages Jobs, Profile, Applications et Users réutilisent les écrans communs aux rôles.
- `components/UI.jsx` fournit le logo, les boutons, les cartes et la modale native. PublicHeader et Workspace gèrent la navigation publique et privée. Records contient les états, filtres, tableaux, confirmations et la pagination. Management compose les lignes et actions selon le rôle. Forms et Profiles centralisent les champs et les formulaires. Apply gère l’envoi du PDF.
- `resources/css` regroupe les styles Tailwind, la typographie locale, les styles publics et les espaces privés. Les tableaux basculent en fiches sous 761 px.

## Données

La recherche publique accepte query, city, contract et sector. Les secteurs sont ceux des entreprises ayant des offres publiées. La page d’accueil indique séparément les offres ouvertes aux candidatures. Les listes administratives acceptent query et role ou status. Le taux de complétion donne le même poids au nom, titre, ville, téléphone, compétences et présentation. Les champs facultatifs restent facultatifs.

## Vérifications

Depuis PowerShell, définir `$env:DB_DATABASE='jobconnect_test'` et `$env:APP_ENV='testing'` avant `php artisan test`. Le socle TestCase vérifie le nom de base avant RefreshDatabase. Les tests réinitialisent exclusivement la base de test. Les tests PHP utilisent un disque simulé et ne nécessitent pas Vite.

Après la compilation, `npm run test:browser` nécessite Microsoft Edge, MySQL, le schéma de jobconnect_test et le port local 8234 libre. Ne pas lancer les deux suites simultanément. Le scénario initialise les comptes de démonstration dans la base de test avec des mots de passe éphémères et utilise un répertoire temporaire pour les fichiers. Il couvre les formulaires, le PDF et les actions sensibles à travers les trois rôles. Il mesure le débordement horizontal aux largeurs 375, 768, 1024, 1440 et 1920. Pour générer les aperçus de démonstration à la racine du dépôt, définir `$env:JC_SCREENSHOTS='1'` avant son lancement.

Pour sélectionner Chrome, définir `$env:JC_BROWSER="chrome"`. Sur le poste de développement, Chrome automatisé a renvoyé une réponse vide sur le téléchargement privé. Edge a enregistré le PDF et le test a comparé son contenu octet par octet avec le fichier envoyé.
