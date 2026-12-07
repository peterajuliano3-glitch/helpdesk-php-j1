# Projet Helpdesk

## Présentation

Le projet Helpdesk est une application PHP permettant de gérer des tickets de support informatique.

Il a été réalisé dans le cadre du TP PHP orienté objet – Jour 1 à l'IPSSI.

## Prérequis techniques

- PHP 8.3.6 (version installée)
- Git

## Exécution du projet

Depuis le dossier du projet, exécuter :

```bash
php index.php
```

## Fonctionnalités disponibles

- Création de tickets informatiques.
- Affichage des informations d'un ticket.
- Modification du titre.
- Modification de la priorité.
- Modification du statut.
- Fermeture d'un ticket.
- Encapsulation des propriétés.
- Validation des titres, priorités et statuts.
- Gestion des erreurs avec `InvalidArgumentException`.
- Manipulation de plusieurs tickets indépendants.
- Création et modification des informations d'un utilisateur.

## Organisation du projet

```helpdesk/
├── docs/
│   └── modelisation.md
├── src/
│   ├── Ticket.php
│   └── Utilisateur.php
├── tests/
│   └── test-ticket.php
├── index.php
└── README.md
```

## Tests

Pour vérifier la syntaxe :

```php -l src/Ticket.php
php -l src/Utilisateur.php
php -l tests/test-ticket.php
php -l index.php
```

Pour exécuter les tests :

```bash
php tests/test-ticket.php
```

Pour lancer le scénario complet :

```bash
php index.php
```

## Difficultés rencontrées

- Compréhension des classes et des objets.
- Utilisation du constructeur et de `$this`.
- Compréhension de l'encapsulation avec `private`.
- Mise en place des getters.
- Validation des données et gestion des exceptions.
- Initialisation et utilisation de Git.
