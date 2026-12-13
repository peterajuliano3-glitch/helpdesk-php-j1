
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Exceptions\UnauthorizedAccessException;
use App\Repositories\TicketRepository;
use App\Services\SessionManager;
use App\Services\TicketService;

$session = new SessionManager();
$session->start();

$user = $session->getUser();

if ($user === null) {
    header('Location: /login.php');
    exit;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Initialisation du contrôleur et de ses dépendances
$repository = new TicketRepository();
$ticketService = new TicketService($repository);
$ticketController = new TicketController($ticketService, $session);

// Récupération des tickets selon le rôle
try {
    $tickets = $ticketController->index();
} catch (UnauthorizedAccessException $exception) {
    http_response_code(403);
    exit('Accès refusé.');
} catch (Throwable $exception) {
    http_response_code(500);
    exit('Une erreur est survenue lors du chargement des tickets.');
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helpdesk - Accueil</title>
</head>
<body>

    <h1>Bienvenue sur Helpdesk</h1>

    <h2>Utilisateur connecté</h2>

    <p>
        Nom :
        <?= e($user['firstname'] . ' ' . $user['lastname']) ?>
    </p>

    <p>
        Adresse e-mail :
        <?= e($user['email']) ?>
    </p>

    <p>
        Rôle :
        <?= e($user['role']) ?>
    </p>
    <?php if ($user['role'] === 'user'): ?>

    <hr>

    <h2>Créer un nouveau ticket</h2>

    <form method="POST" action="/ticket-action.php">

        <input type="hidden" name="csrf_token"
               value="<?= e($_SESSION['csrf_token']) ?>">

        <input type="hidden" name="action" value="create">

        <p>
            <label for="title">Titre :</label><br>
            <input
                type="text"
                id="title"
                name="title"
                maxlength="180"
                required
            >
        </p>

        <p>
            <label for="description">Description :</label><br>
            <textarea
                id="description"
                name="description"
                rows="5"
                required
            ></textarea>
        </p>

        <button type="submit">Créer le ticket</button>

    </form>

<?php endif; ?>
    <hr>

    <h2>Liste des tickets</h2>

    <?php if (empty($tickets)): ?>

        <p>Aucun ticket disponible.</p>

    <?php else: ?>

        <?php foreach ($tickets as $ticket): ?>

            <article>
                <h3>
                    Ticket #<?= $ticket->getId() ?> -
                    <?= e($ticket->getTitle()) ?>
                </h3>

                <p>
                    Description :
                    <?= nl2br(e($ticket->getDescription())) ?>
                </p>

                <p>
                    Priorité :
                    <?= e($ticket->getPriority()) ?>
                </p>

                <p>
                    Statut :
                    <?= e($ticket->getStatus()) ?>
                </p>

                <p>
                    Créateur :
                    <?= e($ticket->getCreator()->getName()) ?>
                </p>
            </article>

            <hr>

        <?php endforeach; ?>

    <?php endif; ?>

    <form method="POST" action="/logout.php">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= e($_SESSION['csrf_token']) ?>"
        >

        <button type="submit">Se déconnecter</button>
    </form>

</body>
</html>
