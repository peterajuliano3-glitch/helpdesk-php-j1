
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Exceptions\TicketAlreadyClosedException;
use App\Exceptions\TicketNotFoundException;
use App\Exceptions\UnauthorizedAccessException;
use App\Repositories\TicketRepository;
use App\Services\SessionManager;
use App\Services\TicketService;

$session = new SessionManager();
$session->start();

// Seules les requêtes POST sont autorisées
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée.');
}

// Vérification de l'authentification
if (!$session->isAuthenticated()) {
    header('Location: /login.php');
    exit;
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

// Initialisation des dépendances
$repository = new TicketRepository();
$ticketService = new TicketService($repository);
$controller = new TicketController($ticketService, $session);

// Récupération de l'action
$action = $_POST['action'] ?? '';

try {
    switch ($action) {

        case 'create':
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';

            if (!is_string($title) || !is_string($description)) {
                throw new InvalidArgumentException('Données invalides.');
            }

            $controller->store($title, $description);
            break;

        case 'close':
            $id = filter_input(INPUT_POST, 'ticket_id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null || $id <= 0) {
                throw new InvalidArgumentException('Identifiant invalide.');
            }

            $controller->close($id);
            break;

        case 'delete':
            $id = filter_input(INPUT_POST, 'ticket_id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null || $id <= 0) {
                throw new InvalidArgumentException('Identifiant invalide.');
            }

            $controller->delete($id);
            break;

        default:
            http_response_code(400);
            exit('Action inconnue.');
    }

    header('Location: /index.php?success=1');
    exit;

} catch (UnauthorizedAccessException $exception) {
    http_response_code(403);
    exit('Vous n\'êtes pas autorisé à effectuer cette action.');

} catch (TicketNotFoundException $exception) {
    http_response_code(404);
    exit('Ticket introuvable.');

} catch (TicketAlreadyClosedException $exception) {
    http_response_code(409);
    exit('Ce ticket est déjà fermé.');

} catch (InvalidArgumentException $exception) {
    http_response_code(400);
    exit('Données invalides.');

} catch (Throwable $exception) {
    http_response_code(500);
    exit('Une erreur interne est survenue.');
}
