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

$repository = new TicketRepository();
$ticketService = new TicketService($repository);
$ticketController = new TicketController($ticketService, $session);

try {
    $tickets = $ticketController->index();
} catch (UnauthorizedAccessException $exception) {
    http_response_code(403);
    exit('Accès refusé.');
} catch (Throwable $exception) {
    http_response_code(500);
    exit('Une erreur est survenue lors du chargement des tickets.');
}

// Correspondance des couleurs des badges
$priorityBadges = [
    'basse' => 'success',
    'normale' => 'primary',
    'haute' => 'warning',
    'critique' => 'danger'
];

$statusBadges = [
    'ouvert' => 'primary',
    'en_cours' => 'warning',
    'ferme' => 'secondary'
];

// Libellés affichés
$priorityLabels = [
    'basse' => 'Basse',
    'normale' => 'Normale',
    'haute' => 'Haute',
    'critique' => 'Critique'
];

$statusLabels = [
    'ouvert' => 'Ouvert',
    'en_cours' => 'En cours',
    'ferme' => 'Fermé'
];

$success = ($_GET['success'] ?? '') === '1';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Helpdesk - Accueil</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/index.php">
            Helpdesk
        </a>

        <form method="POST" action="/logout.php">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION['csrf_token']) ?>"
            >

            <button type="submit" class="btn btn-outline-light btn-sm">
                Se déconnecter
            </button>
        </form>
    </div>
</nav>

<main class="container py-4">

    <div class="mb-4">
        <h1 class="fw-bold">Tableau de bord</h1>
        <p class="text-muted">
            Bienvenue sur votre espace de gestion des tickets.
        </p>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Votre action a été effectuée avec succès.
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Fermer"></button>
        </div>
    <?php endif; ?>

    <section class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h5 card-title mb-3">Utilisateur connecté</h2>

            <div class="row">
                <div class="col-md-4 mb-2">
                    <span class="text-muted">Nom</span>
                    <p class="fw-semibold mb-0">
                        <?= e($user['firstname'] . ' ' . $user['lastname']) ?>
                    </p>
                </div>

                <div class="col-md-4 mb-2">
                    <span class="text-muted">Adresse e-mail</span>
                    <p class="fw-semibold mb-0">
                        <?= e($user['email']) ?>
                    </p>
                </div>

                <div class="col-md-4 mb-2">
                    <span class="text-muted">Rôle</span>
                    <p class="fw-semibold mb-0">
                        <?= e($user['role']) ?>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <?php if ($user['role'] === 'user'): ?>

        <section class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Créer un nouveau ticket</h2>
            </div>

            <div class="card-body">

                <form method="POST" action="/ticket-action.php">

                    <input type="hidden" name="csrf_token"
                           value="<?= e($_SESSION['csrf_token']) ?>">

                    <input type="hidden" name="action" value="create">

                    <div class="mb-3">
                        <label for="title" class="form-label">
                            Titre du ticket
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="title"
                            name="title"
                            maxlength="180"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">
                            Description du problème
                        </label>

                        <textarea
                            class="form-control"
                            id="description"
                            name="description"
                            rows="4"
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Créer le ticket
                    </button>

                </form>

            </div>
        </section>

    <?php endif; ?>

    <section>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 fw-bold mb-0">Liste des tickets</h2>

            <span class="badge text-bg-dark">
                <?= count($tickets) ?> ticket(s)
            </span>
        </div>

        <?php if (empty($tickets)): ?>

            <div class="alert alert-info">
                Aucun ticket disponible pour le moment.
            </div>

        <?php else: ?>

            <div class="row g-3">

                <?php foreach ($tickets as $ticket): ?>

                    <?php
                    $priority = $ticket->getPriority();
                    $status = $ticket->getStatus();

                    $priorityClass = $priorityBadges[$priority] ?? 'secondary';
                    $statusClass = $statusBadges[$status] ?? 'secondary';

                    $priorityLabel = $priorityLabels[$priority] ?? $priority;
                    $statusLabel = $statusLabels[$status] ?? $status;
                    ?>

                    <div class="col-12">
                        <article class="card shadow-sm">

                            <div class="card-body">

                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">

                                    <h3 class="h5 mb-0">
                                        Ticket #<?= $ticket->getId() ?> -
                                        <?= e($ticket->getTitle()) ?>
                                    </h3>

                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="badge text-bg-<?= e($priorityClass) ?>">
                                            Priorité : <?= e($priorityLabel) ?>
                                        </span>

                                        <span class="badge text-bg-<?= e($statusClass) ?>">
                                            <?= e($statusLabel) ?>
                                        </span>
                                    </div>

                                </div>

                                <p class="mb-3">
                                    <?= nl2br(e($ticket->getDescription())) ?>
                                </p>

                                <hr>

                                <p class="text-muted small mb-0">
                                    Créateur :
                                    <?= e($ticket->getCreator()->getName()) ?>
                                </p>

                            </div>

                        </article>
                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
