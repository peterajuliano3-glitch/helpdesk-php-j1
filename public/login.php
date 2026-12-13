
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;
use App\Services\SessionManager;

$session = new SessionManager();
$session->start();

if ($session->isAuthenticated()) {
    header('Location: /index.php');
    exit;
}

// Génération du jeton CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Vérification du jeton CSRF
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token)
        || !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Requête non autorisée.');
    }

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!is_string($email) || !is_string($password)) {
        $error = 'Identifiants invalides.';
    } else {
        $email = trim($email);

        $userRepository = new UserRepository();
        $authService = new AuthService($userRepository);

        $user = $authService->login($email, $password);

        if ($user !== null) {
            $session->login($user);

            // Renouvellement du jeton après connexion
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            header('Location: /index.php');
            exit;
        }

        $error = 'Adresse e-mail ou mot de passe incorrect.';
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helpdesk - Connexion</title>
</head>
<body>

    <h1>Connexion à Helpdesk</h1>

    <?php if ($error !== ''): ?>
        <p><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e($_SESSION['csrf_token']) ?>"
        >

        <div>
            <label for="email">Adresse e-mail :</label>
            <input
                type="email"
                id="email"
                name="email"
                required
            >
        </div>

        <div>
            <label for="password">Mot de passe :</label>
            <input
                type="password"
                id="password"
                name="password"
                required
            >
        </div>

        <button type="submit">Se connecter</button>

    </form>

</body>
</html>

