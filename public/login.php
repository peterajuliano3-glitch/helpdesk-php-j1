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

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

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

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">

    <div class="card shadow-sm border-0 w-100" style="max-width: 430px;">

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <h1 class="fw-bold text-primary">Helpdesk</h1>
                <p class="text-muted mb-0">
                    Connectez-vous à votre espace
                </p>
            </div>

            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['csrf_token']) ?>"
                >

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Adresse e-mail
                    </label>

                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="exemple@email.com"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">
                        Mot de passe
                    </label>

                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Votre mot de passe"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Se connecter
                </button>

            </form>

        </div>

    </div>

</main>

</body>
</html>