# Revue de sécurité – TP5 (J5)

## 1. Objectif

Cette revue vérifie les principales protections de sécurité de l'application Helpdesk avant sa livraison.

## 2. Contrôles effectués

| Contrôle | Résultat | Observation |
|---|---|---|
| Requêtes SQL préparées | PASS | Les dépôts utilisent PDO et des requêtes préparées pour les données dynamiques. |
| Échappement HTML | PASS | Les données affichées sont protégées avec `htmlspecialchars()`. |
| Validation côté serveur | PASS | Les titres, priorités et statuts sont contrôlés. |
| Mots de passe | PASS | Utilisation de `password_hash()` et `password_verify()`. |
| Protection CSRF | PASS | Jetons générés avec `random_bytes()` et vérifiés avec `hash_equals()`. |
| Authentification | PASS | Les pages et actions sensibles vérifient la session. |
| Autorisations | PASS | Les rôles et les droits d'accès aux tickets sont contrôlés dans les services. |
| Méthodes HTTP | PASS | Les actions de modification et de déconnexion imposent POST. |
| Gestion des erreurs | PASS | Les réponses destinées à l'utilisateur ne divulguent pas les détails techniques. |
| Protection des sessions | PASS | Cookies HttpOnly, SameSite Lax et régénération de l'identifiant après connexion. |

## 3. Tests complémentaires réalisés

- Tentative d'accès au ticket d'un autre utilisateur : accès refusé.
- Tentative de fermeture d'un ticket par un utilisateur standard : accès refusé.
- Tentative de requête GET sur une action POST : méthode refusée.
- Tentative d'accès sans session : redirection vers la connexion.
- Vérification des priorités et statuts autorisés dans l'entité Ticket.
- Vérification de l'utilisation des requêtes préparées PDO.

## 4. Gestion des informations sensibles

- Le fichier `.env` n'est pas destiné à être versionné.
- Le fichier `.env.example` contient uniquement des valeurs fictives.
- Les mots de passe sont stockés sous forme de hachages.
- Les erreurs techniques ne sont pas directement affichées aux utilisateurs.

## 5. Anomalies et limites

- La base de données existante autorise encore la valeur de statut `waiting`, alors que le schéma SQL du projet a été corrigé pour ne conserver que les statuts pris en charge par l'application.
- Les tests spécifiques d'injection SQL, de saisie HTML malveillante et de divulgation d'erreurs SQL restent à compléter.
- Cette revue porte sur le code et les tests réalisés ; elle ne constitue pas un audit de sécurité exhaustif.

## 6. Conclusion

Les principales protections de sécurité de l'application Helpdesk sont présentes et ont été vérifiées dans le cadre du TP5.

Aucune modification de code n'a été jugée nécessaire pour les contrôles examinés à ce stade.