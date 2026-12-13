<?php
ob_start();
require_once __DIR__ . '/../vendor/autoload.php';

use App\Services\SessionManager;

$session = new SessionManager();
$session->start();
echo "=== TEST SESSION MANAGER ===\n";

// 1. Démarrage de la session
echo "\n=== Démarrage ===\n";
echo "Session démarrée : ";
var_dump(session_status() === PHP_SESSION_ACTIVE);

// 2. Vérification avant connexion
echo "\n=== Avant connexion ===\n";
var_dump($session->isAuthenticated());

// 3. Connexion d'un utilisateur de test
echo "\n=== Connexion ===\n";

$session->login([
    'id' => 4,
    'firstname' => 'Auth',
    'lastname' => 'Test',
    'email' => 'auth.test@example.com',
    'role' => 'user'
]);

var_dump($session->isAuthenticated());

// 4. Récupération de l'utilisateur
echo "\n=== Utilisateur connecté ===\n";

$user = $session->getUser();

echo "Identifiant : " . $user['id'] . "\n";
echo "Prénom : " . $user['firstname'] . "\n";
echo "Rôle : " . $user['role'] . "\n";

// 5. Déconnexion
echo "\n=== Déconnexion ===\n";

$session->logout();

var_dump($session->isAuthenticated());
var_dump(session_status() === PHP_SESSION_NONE);

echo "\n=== FIN DES TESTS ===\n";
