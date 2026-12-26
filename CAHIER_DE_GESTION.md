# Cahier de gestion — JobConnect

## 1. Objet du cahier

Ce cahier de gestion présente la manière dont le projet JobConnect est organisé, suivi et maintenu. Il décrit les acteurs, les responsabilités, les étapes de réalisation, les règles de suivi et les moyens de validation.

Le projet vise à produire une plateforme de recrutement composée d’un espace candidat, d’un espace recruteur et d’un espace administrateur.

## 2. Acteurs du projet

Le responsable du projet supervise l’avancement global, valide les besoins et arbitre les priorités. Il veille à ce que les demandes restent cohérentes avec les objectifs de JobConnect.

Le développeur réalise les fonctionnalités, corrige les anomalies, écrit les tests et prépare les mises à jour techniques. Il doit protéger les données sensibles et respecter l’organisation Laravel du projet.

Le candidat est l’utilisateur qui crée son profil, recherche les offres et participe aux processus de candidature.

Le recruteur est l’utilisateur qui gère son entreprise, publie les offres et traite les candidatures.

L’administrateur supervise les comptes et les offres afin de préserver le bon fonctionnement de la plateforme.

## 3. Périmètre du projet

Le périmètre comprend la gestion des inscriptions, des connexions, des rôles et des profils. Il comprend également la publication des offres, la candidature avec envoi de CV, le suivi des candidatures et la modération administrative.

Le périmètre comprend les tests automatisés nécessaires à la validation des principales fonctions. Il comprend enfin la documentation d’installation, de configuration, d’exploitation et de migration.

Les fonctionnalités qui ne sont pas explicitement prévues dans le cahier des charges doivent faire l’objet d’une validation avant leur développement.

## 4. Organisation des travaux

La première étape consiste à analyser les besoins et à identifier les profils utilisateurs. Cette étape permet de définir les écrans, les parcours et les règles d’autorisation.

La deuxième étape consiste à préparer la base de données et à vérifier les migrations existantes. Les données principales sont liées aux utilisateurs, aux profils candidats, aux profils d’entreprise, aux offres d’emploi et aux candidatures.

La troisième étape consiste à développer les parcours publics, les comptes utilisateurs et les espaces selon les rôles. Chaque fonctionnalité doit être reliée à une validation côté serveur et à une restriction d’accès appropriée.

La quatrième étape consiste à réaliser les tests automatisés et à corriger les anomalies observées. Les tests doivent être exécutés avant toute livraison importante.

La dernière étape consiste à préparer la mise en production ou la démonstration locale, à documenter les commandes nécessaires et à sauvegarder les données concernées.

## 5. Répartition des responsabilités

Le responsable du projet valide les priorités et les décisions fonctionnelles. Il vérifie que les livrables répondent aux besoins formulés.

Le développeur maîtrise le code source, les migrations, les dépendances et les variables d’environnement. Il doit rendre compte des difficultés techniques qui peuvent affecter les délais ou la qualité.

Le détenteur de l’environnement local configure les paramètres MySQL, les mots de passe administrateur et les mots de passe des comptes de démonstration. Il ne partage aucun secret dans le dépôt.

Les testeurs vérifient les parcours utilisateur, les restrictions d’accès, les messages d’erreur et la cohérence des données enregistrées.

## 6. Planification recommandée

La phase d’analyse doit permettre de valider les profils utilisateur, les écrans principaux et les règles d’autorisation. Les documents fonctionnels doivent être approuvés avant les changements importants.

La phase de conception doit couvrir le modèle de données, les migrations, les contrôleurs, les vues et les règles de sécurité.

La phase de développement doit être réalisée par fonctionnalités indépendantes afin de faciliter les tests. Une fonctionnalité ne doit être considérée comme terminée qu’après son intégration et sa validation.

La phase de recettes doit vérifier les parcours nominaux, les erreurs attendues, les droits d’accès et la stabilité sur la base de test.

La phase de livraison doit confirmer la documentation, les dépendances installées, les configurations locales et l’état de la base de données.

## 7. Suivi des tâches

Chaque tâche doit avoir un responsable, une priorité, une date cible et un état d’avancement. Les états recommandés sont à faire, en cours, prêt à tester, validé et bloqué.

Les anomalies doivent indiquer le résultat attendu, le résultat obtenu, les étapes de reproduction et l’environnement concerné. Une anomalie bloquante doit être traitée avant les tâches moins critiques.

Les changements fonctionnels importants doivent être décrits avant leur réalisation afin d’éviter les erreurs d’interprétation et les retards.

## 8. Gestion des risques

Une mauvaise configuration de MySQL peut empêcher le démarrage de l’application. Il faut donc vérifier les paramètres de connexion avant chaque migration et conserver une sauvegarde des données existantes.

Une modification incorrecte du schéma peut provoquer une perte de données. Il faut donc examiner les migrations, sauvegarder la base concernée et ne pas utiliser les commandes de réinitialisation sur une base contenant des informations importantes.

Une mauvaise autorisation peut permettre à un utilisateur d’accéder à des données qui ne lui appartiennent pas. Il faut donc tester chaque route sensible avec plusieurs rôles.

Une diffusion accidentelle de CV peut exposer des données personnelles. Les CV doivent rester sur le stockage privé et être accessibles uniquement par les utilisateurs autorisés.

Des mots de passe exposés peuvent compromettre les comptes de démonstration ou administrateur. Les valeurs réelles doivent rester dans le fichier `.env` local et ne doivent pas être publiées dans Git.

## 9. Gestion des changements

Toute modification importante doit être évaluée selon son coût, son impact sur les données, son impact sur les rôles et sa compatibilité avec les fonctions existantes.

La demande de changement doit décrire l’objectif, les écrans concernés, les règles nouvelles, les tests nécessaires et la date souhaitée. Elle doit être approuvée avant son intégration au développement.

Chaque modification doit être testée au niveau fonctionnel. Une régression éventuelle doit être corrigée avant la livraison.

## 10. Contrôle qualité

La qualité du code doit être vérifiée à chaque fonctionnalité. Le code doit être lisible, organisé selon les conventions Laravel et exempt de duplication inutile.

Les formulaires doivent être validés côté serveur. Les messages d’erreur doivent permettre à l’utilisateur de corriger les données saisies.

Les tests doivent couvrir au minimum l’inscription, la redirection selon le rôle, la mise à jour des profils, la candidature, les restrictions d’accès et la gestion administrative.

La recette finale doit inclure un parcours candidat complet, un parcours recruteur complet et un parcours administrateur complet.

## 11. Déploiement et exploitation

Avant le déploiement, le responsable vérifie les prérequis PHP, Composer, MySQL et les variables d’environnement. Il vérifie également que l’application utilise la bonne base de données.

Avant toute migration sur une base existante, il faut sauvegarder les données puis vérifier l’état des migrations. Les migrations doivent être appliquées uniquement après examen.

Après le déploiement, il faut vérifier l’accès aux pages publiques, la connexion des trois rôles, la publication des offres, les candidatures et les fonctions administratives.

Les fichiers de démonstration et les comptes de test ne doivent pas être utilisés en production.

## 12. Maintenance

La maintenance comprend la correction des anomalies, l’amélioration des performances, la mise à jour des dépendances autorisées et la surveillance des erreurs.

Les données doivent être sauvegardées régulièrement selon la politique de l’environnement. Les sauvegardes doivent être testées afin de garantir leur restauration.

Les comptes suspendus, les offres obsolètes et les fichiers non utilisés doivent être traités selon les règles de confidentialité et de conservation définies par le responsable du projet.

## 13. Indicateurs de suivi

Le suivi peut utiliser le nombre de tâches terminées, le nombre d’anomalies ouvertes, le nombre d’anomalies corrigées et le nombre de tests réussis.

Le responsable peut également suivre le nombre d’utilisateurs inscrits, le nombre d’offres publiées, le nombre de candidatures déposées et le nombre de comptes suspendus.

Ces indicateurs doivent servir à piloter le projet sans remplacer les critères fonctionnels et les tests de sécurité.
