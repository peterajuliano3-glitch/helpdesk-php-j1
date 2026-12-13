<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

$repository = new UserRepository();
$authService = new AuthService($repository);

$email = 'auth.test+' . uniqid() . '@example.com';
$password = 'TestPassword2026!';

echo "=== TEST DE L'AUTHENTIFICATION ===\n";

// 1. Inscription
echo "\n=== Inscription ===\n";

try {
    $userId = $authService->register(
        'Auth',
        'Test',
        $email,
        $password
    );

    echo "Utilisateur créé avec ID : $userId\n";
} catch (InvalidArgumentException $exception) {
    echo "Inscription refusée : " . $exception->getMessage() . "\n";
    exit(1);
}

// 2. Vérification du mot de passe haché
echo "\n=== Vérification du hachage ===\n";

$user = $repository->findByEmail($email);

if ($user !== null && password_verify($password, $user['password'])) {
    echo "Mot de passe correctement haché.\n";
} else {
    echo "Échec du hachage.\n";
    exit(1);
}

// 3. Connexion correcte
echo "\n=== Connexion avec le bon mot de passe ===\n";

$connectedUser = $authService->login($email, $password);

if ($connectedUser !== null) {
    echo "Connexion réussie : " . $connectedUser['firstname'] . "\n";
    echo "Rôle : " . $connectedUser['role'] . "\n";
    echo "Mot de passe absent des données retournées : ";
    var_dump(!isset($connectedUser['password']));
} else {
    echo "Échec de connexion.\n";
    exit(1);
}

// 4. Mauvais mot de passe
echo "\n=== Connexion avec un mauvais mot de passe ===\n";

var_dump($authService->login($email, 'MauvaisMotDePasse') === null);

// 5. Adresse inconnue
echo "\n=== Connexion avec une adresse inconnue ===\n";

var_dump(
    $authService->login('inconnu@example.com', 'TestPassword2026!') === null
);

echo "\n=== FIN DES TESTS ===\n";
