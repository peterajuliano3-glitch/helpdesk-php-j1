# Projet Helpdesk – TP5

## 1. Présentation

Helpdesk est une application web développée en PHP permettant de gérer des tickets de support informatique.

Ce projet est réalisé dans le cadre des travaux pratiques de développement PHP orienté objet à l'IPSSI.

Cette version correspond au TP5 et porte principalement sur la recette fonctionnelle, la sécurité, l'amélioration de l'interface et la préparation de la livraison.

## 2. Fonctionnalités disponibles

- Authentification et déconnexion des utilisateurs.
- Création de tickets de support.
- Affichage de la liste des tickets.
- Gestion des priorités et des statuts.
- Contrôle des droits selon les rôles.
- Validation des données côté serveur.
- Protection des formulaires contre les attaques CSRF.
- Protection contre les injections HTML lors de l'affichage.
- Gestion des erreurs et des exceptions.
- Persistance des données dans MySQL.

## 3. Technologies utilisées

- PHP 8.3
- MySQL 8
- PDO
- Composer
- vlucas/phpdotenv
- HTML5 et CSS3
- Bootstrap 5
- Git et GitHub

## 4. Prérequis

- PHP 8.3 ou version compatible.
- MySQL 8.
- Composer.
- Extensions PHP : PDO, pdo_mysql et OpenSSL.

## 5. Installation

### Récupération du projet

```bash
git clone -b j5 https://github.com/peterajuliano3-glitch/helpdesk-php-j1.git
cd helpdesk-php-j1
```

### Installation des dépendances

```bash
composer install
```

### Configuration de l'environnement

Créer le fichier `.env` à partir du fichier d'exemple :

```bash
cp .env.example .env
```

Configurer ensuite les paramètres de connexion à MySQL dans `.env` :

```dotenv
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=helpdesk
DB_USER=helpdesk_user
DB_PASSWORD=votre_mot_de_passe
```

Remplacer `votre_mot_de_passe` par le mot de passe correspondant à l'utilisateur MySQL.

Le fichier `.env` contient des informations sensibles et ne doit jamais être publié sur GitHub.

### Création de la base de données

Importer le schéma fourni dans `database/schema.sql` :

```bash
mysql -u utilisateur_mysql -p < database/schema.sql
```

L'utilisateur MySQL doit disposer des droits nécessaires à la création de la base et des tables.

## 6. Lancement de l'application

Depuis la racine du projet, démarrer le serveur PHP intégré :

```bash
php -S 127.0.0.1:8000 -t public
```

Accéder ensuite à l'application depuis un navigateur :

http://127.0.0.1:8000/login.php

Ce serveur est destiné au développement local.

## 7. Tests et recette

Les scripts de test sont regroupés dans le dossier `tests/`.

Ils permettent notamment de vérifier :

- Les entités et leurs validations.
- Les dépôts et la persistance MySQL.
- Les services métier.
- L'authentification.
- Les autorisations.
- La gestion des exceptions.
- Les notifications.

Certains tests utilisent la base MySQL configurée et peuvent créer ou supprimer des données. Il est recommandé de les exécuter sur une base dédiée aux tests.

## 8. Documentation

Les documents complémentaires sont disponibles dans le dossier `docs/` :

- `modelisation.md` : modélisation du projet.
- `recette-j5.md` : résultats des tests fonctionnels du TP5.
- `revue-securite-j5.md` : contrôles de sécurité réalisés.

## 9. Limites connues

- L'application ne dispose pas encore d'une page dédiée à la consultation détaillée d'un ticket.
- La fermeture et la suppression des tickets ne sont pas encore accessibles depuis l'interface utilisateur.
- La fermeture effective par un technicien ou un administrateur reste à vérifier dans le cadre de la recette.

## 10. Contexte pédagogique

Projet réalisé dans le cadre de la formation informatique à l'IPSSI.

Les travaux portent sur PHP orienté objet, MySQL, la sécurité web, les tests fonctionnels, Git et la structuration d'une application.