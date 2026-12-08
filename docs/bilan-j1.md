# Bilan TP PHP orienté objet – Jour 1


## 1. Quelle est la différence entre une classe et un objet ?

Une classe est un modèle qui définit les propriétés et les méthodes d'un élément. Un objet est une instance concrète créée à partir de cette classe.

## 2. Pourquoi peut-on créer plusieurs objets à partir d'une même classe ?

On peut créer plusieurs objets à partir d'une même classe parce que chaque objet possède ses propres données. Par exemple, on peut créer plusieurs tickets avec des titres, des descriptions et des priorités différents.

## 3. À quoi sert un constructeur ?

Le constructeur est une méthode spéciale appelée automatiquement lors de la création d'un objet avec `new`. Il permet d'initialiser les propriétés de cet objet.

## 4. À quoi servent les propriétés d'une classe ?

Les propriétés servent à stocker les informations et les caractéristiques d'un objet. Dans notre classe Ticket, elles permettent de conserver son identifiant, son titre, sa description, sa priorité et son statut.

## 5. Quelle est la différence entre une propriété et une méthode ?

Une propriété représente une donnée stockée dans un objet, tandis qu'une méthode est une fonction définie dans une classe qui permet d'effectuer une action.

## 6. Pourquoi utilise-t-on des propriétés privées ?

On utilise des propriétés privées pour protéger les données d'un objet et empêcher leur modification directe depuis l'extérieur de la classe. Les modifications passent par des méthodes prévues à cet effet.

## 7. Quel est le rôle d'une méthode publique ?

Une méthode publique permet d'accéder à une fonctionnalité d'un objet depuis l'extérieur de sa classe. Par exemple, `display()` permet d'afficher les informations d'un ticket.

## 8. Pourquoi faut-il vérifier les valeurs transmises à une méthode ?

Il faut vérifier les valeurs pour éviter les données incorrectes ou invalides. Cela permet de préserver la cohérence des informations de l'objet et d'éviter les erreurs.

## 9. Quelle est la différence entre une méthode d'instance et une méthode statique ?

Une méthode d'instance appartient à un objet et peut accéder à ses propriétés avec `$this`. Une méthode statique appartient directement à la classe et peut être appelée sans créer d'objet.

## 10. Pourquoi séparer la classe Ticket du fichier qui exécute le scénario ?

Séparer la classe Ticket du fichier qui exécute le scénario permet d'organiser le code, de faciliter sa maintenance et de réutiliser la classe dans plusieurs fichiers sans mélanger la logique métier et le code d'exécution.