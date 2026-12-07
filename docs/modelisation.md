# Modélisation du projet Helpdesk

## 1. Objet Ticket

Le ticket représente une demande ou un incident informatique signalé par un collaborateur.

### Propriétés
- id : identifiant unique du ticket.
- title : titre du problème.
- description : description détaillée du problème.
- priority : priorité du ticket.
- status : état actuel du ticket.

### Comportements
- display() : afficher les informations du ticket.
- changeTitle() : modifier le titre du ticket.
- changePriority() : modifier sa priorité.
- close() : fermer le ticket.

## 2. Objet Utilisateur

L'utilisateur représente un collaborateur de l'entreprise qui peut signaler un problème informatique.

### Propriétés
- id : identifiant de l'utilisateur.
- nom : nom du collaborateur.
- prenom : prénom du collaborateur.
- email : adresse électronique du collaborateur.

### Comportements
- display() : afficher les informations de l'utilisateur.
- changeEmail() : modifier son adresse e-mail.