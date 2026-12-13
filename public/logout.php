<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Services\SessionManager;

$session = new SessionManager();
$session->start();

// Seules les requêtes POST sont autorisées
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée.');
}

// Vérification du jeton CSRF
$token = $_POST['csrf_token'] ?? '';
$sessionToken = $_SESSION['csrf_token'] ?? '';

if (
    !is_string($token)
    || !is_string($sessionToken)
    || !hash_equals($sessionToken, $token)
) {
    http_response_code(403);
    exit('Requête non autorisée.');
}

// Déconnexion
$session->logout();

header('Location: /login.php');
exit;