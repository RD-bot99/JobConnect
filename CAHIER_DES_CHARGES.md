# Cahier des charges — JobConnect

## 1. Présentation générale

La plateforme JobConnect est une application web de mise en relation professionnelle destinée aux candidats à la recherche d’un emploi, aux recruteurs qui publient des offres et aux administrateurs qui supervisent l’activité. L’application permet de rechercher des offres, de consulter leur contenu, de déposer une candidature et de gérer les profils selon le rôle de l’utilisateur.

Le projet utilise Laravel, PHP, Blade, MySQL et des tests automatisés Laravel. L’application exécutable est située dans le dossier `jobconnect-laravel`.

## 2. Objectifs du projet

La plateforme doit faciliter la recherche d’emploi pour les candidats et simplifier la gestion des recrutements pour les entreprises. Elle doit également offrir aux administrateurs les moyens nécessaires pour superviser les utilisateurs et les offres publiées.

Le système doit garantir une séparation claire des droits entre les candidats, les recruteurs et les administrateurs. Les données personnelles, les CV et les informations des entreprises doivent être accessibles uniquement aux utilisateurs autorisés.

## 3. Utilisateurs concernés

Le candidat peut créer un compte, renseigner son profil professionnel, consulter les offres publiées, déposer une candidature avec un CV et suivre l’état de ses candidatures.

Le recruteur peut créer un compte professionnel, renseigner les informations de son entreprise, publier des offres d’emploi, consulter les candidatures reçues et accepter ou refuser les candidats.

L’administrateur peut consulter les utilisateurs, consulter les offres, suspendre ou réactiver un compte utilisateur et supprimer les contenus qu’il juge nécessaires.

Le visiteur non connecté peut consulter la page d’accueil, la liste des offres, les détails d’une offre et la page de présentation de la plateforme.

## 4. Gestion des comptes

Chaque utilisateur doit disposer d’une adresse électronique unique. Chaque mot de passe doit être confirmé lors de l’inscription et doit être stocké de manière sécurisée par Laravel.

L’inscription doit créer automatiquement un profil candidat pour un candidat ou un profil entreprise pour un recruteur. La connexion doit rediriger l’utilisateur vers l’espace correspondant à son rôle.

Un utilisateur suspendu ne doit plus pouvoir accéder aux espaces protégés. Un administrateur ne peut pas suspendre son propre compte ni un autre compte administrateur.

## 5. Espace candidat

Le candidat doit pouvoir consulter son tableau de bord, consulter et modifier son profil professionnel. Les informations du profil peuvent comprendre le nom, le titre professionnel, la ville, le téléphone, les compétences et une présentation personnelle.

Le candidat doit pouvoir consulter la liste des offres disponibles. Il doit pouvoir rechercher une offre selon les critères proposés par l’application et consulter la description complète d’une offre.

Le candidat doit pouvoir postuler à une offre publiée et non expirée. Chaque candidature doit être limitée à une seule soumission pour une même offre.

Le CV joint à une candidature doit être au format PDF et ne doit pas dépasser la taille maximale définie par l’application. Les fichiers autres que des PDF doivent être refusés avec un message d’erreur compréhensible.

Le candidat doit pouvoir consulter ses candidatures et leur statut. Il ne doit pas pouvoir consulter une candidature appartenant à un autre candidat.

## 6. Espace recruteur

Le recruteur doit pouvoir consulter son tableau de bord et mettre à jour les informations de son entreprise. Ces informations peuvent comprendre le nom de l’entreprise, le secteur d’activité, la description, le site web, l’adresse et le téléphone.

Le recruteur doit pouvoir créer une offre d’emploi avec un titre, une description, une localisation, un type de contrat, un salaire, une date limite et les compétences demandées.

Le recruteur doit pouvoir modifier une offre qui lui appartient. Il doit pouvoir fermer ou rouvrir une offre selon son état. Il doit également pouvoir supprimer une offre qu’il possède.

Le recruteur doit pouvoir consulter les candidatures reçues pour ses offres. Il doit pouvoir consulter les informations du candidat autorisé et télécharger son CV.

Le recruteur doit pouvoir accepter ou refuser une candidature. Il ne doit pas pouvoir consulter ou modifier les candidatures appartenant à une autre entreprise.

## 7. Espace administrateur

L’administrateur doit pouvoir consulter un tableau de bord présentant les principaux indicateurs de l’application. Ces indicateurs peuvent porter sur les utilisateurs, les offres et les candidatures.

L’administrateur doit pouvoir rechercher et filtrer les utilisateurs selon leur rôle. Il doit pouvoir consulter le profil candidat ou les informations de l’entreprise associée à un compte recruteur.

L’administrateur doit pouvoir suspendre un compte utilisateur actif ou réactiver un compte suspendu. Cette action ne doit pas supprimer les données associées au compte.

L’administrateur doit pouvoir consulter la liste des offres, modifier leur statut et supprimer une offre. Une offre supprimée ne doit pas rester accessible aux recruteurs ou aux candidats.

## 8. Sécurité et contrôle des accès

Toutes les routes réservées doivent vérifier l’authentification de l’utilisateur. Les utilisateurs actifs doivent seulement accéder aux espaces correspondant à leur rôle.

Les informations privées doivent être protégées par des politiques d’autorisation. Un candidat ne doit accéder qu’à ses propres candidatures et son propre profil.

Un recruteur ne doit gérer que les offres de son entreprise et les candidatures associées à ses offres. Les fichiers CV doivent rester dans un stockage privé et ne doivent être téléchargés que par les personnes autorisées.

Les données saisies doivent être validées côté serveur avant toute insertion ou modification. Les erreurs de validation doivent être présentées sous une forme claire près du champ concerné ou dans un message global.

## 9. Exigences techniques

L’application doit fonctionner avec PHP 8.3 ou une version supérieure compatible avec Laravel. La base de données principale doit être MySQL 8 ou une version compatible.

Les fichiers modèles, migrations, contrôleurs, politiques, formulaires de validation et vues doivent respecter l’organisation Laravel. Les vues principales doivent être réalisées avec Blade.

La base principale doit être distincte de la base réservée aux tests. Les tests automatisés doivent utiliser la base `jobconnect_test` afin de ne pas modifier les données de production ou de développement.

Le stockage des CV doit rester privé et ne doit pas être exposé directement par le serveur web.

## 10. Qualité attendue

L’application doit présenter une interface responsive adaptée aux ordinateurs, tablettes et téléphones. Les actions importantes doivent afficher des confirmations ou des messages de succès ou d’erreur compréhensibles.

Les opérations sensibles doivent être couvertes par des tests fonctionnels. Les tests doivent vérifier notamment les droits d’accès, les validations de CV, les candidatures, la gestion des profils et l’administration des utilisateurs.

La base de données doit être sauvegardée avant toute migration sur un environnement contenant des données. Les identifiants et mots de passe ne doivent jamais être enregistrés dans le dépôt Git.

## 11. Livrables attendus

Les livrables comprennent le code source Laravel, les migrations de base de données, les vues Blade, les contrôleurs, les politiques d’autorisation, les formulaires de validation et les tests automatisés.

Les livrables comprennent également les fichiers de configuration nécessaires au démarrage local, sans les secrets réels. Les comptes de démonstration doivent être réservés aux environnements locaux ou de test.

La documentation doit expliquer l’installation, la configuration de la base de données, le lancement de l’application et l’exécution des tests.
