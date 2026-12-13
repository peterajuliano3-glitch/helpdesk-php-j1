
# Recette fonctionnelle – TP5 (J5)

## 1. Informations générales

- Projet : Helpdesk
- Version : TP5 – J5
- Environnement : Linux Mint
- PHP : 8.3
- Base de données : MySQL
- Navigateur : Firefox
- Date de recette : 13/12/2026

## 2. Résultats des tests fonctionnels

| ID | Scénario testé | Résultat | Observations |
|---|---|---|---|
| REC-01 | Ouverture de l'application | PASS | L'application s'affiche après authentification. |
| REC-02 | Affichage de la liste des tickets | PASS | La liste des tickets est visible. |
| REC-03 | Création d'un ticket valide | PASS | Le ticket #13 a été créé et enregistré. |
| REC-04 | Création avec un titre vide | PASS | La validation empêche l'envoi du formulaire sans titre. |
| REC-05 | Affichage des informations d'un ticket | PASS | Les informations du ticket #13 sont visibles dans la liste. |
| REC-06 | Accès à un ticket inexistant par identifiant | N/A | Aucune page de détail accessible par identifiant n'est actuellement proposée. |
| REC-07 | Contrôle des permissions de fermeture | PASS | Un utilisateur standard ne peut pas fermer un ticket. |
| REC-08 | Accès au ticket d'un autre utilisateur | PASS | L'accès est refusé avec une exception UnauthorizedAccessException. |

## 3. Détail du ticket créé pendant la recette

- Identifiant : 13
- Titre : Test TP5 - Création valide
- Description : Vérification de l'enregistrement d'un ticket pendant la recette du TP5.
- Priorité : normal
- Statut : open
- Créateur : Juliano Test

## 4. Tests de sécurité et d'accès

Les vérifications suivantes ont été effectuées :

- Un utilisateur standard ne peut pas fermer un ticket.
- Un utilisateur standard ne peut pas consulter le ticket d'un autre utilisateur.
- Les contrôles d'autorisation sont appliqués dans le service métier.

## 5. Anomalies et limites constatées

- L'application ne possède pas de page dédiée à la consultation d'un ticket par identifiant.
- L'interface actuelle ne propose pas de bouton de fermeture de ticket, même si le traitement existe dans le contrôleur.
- La fermeture effective par un technicien ou un administrateur reste à tester.

## 6. Conclusion

Les principaux scénarios fonctionnels et les contrôles d'accès testés sont validés.

Certaines fonctionnalités restent à compléter ou à tester, notamment l'interface de fermeture d'un ticket et la consultation détaillée par identifiant.
