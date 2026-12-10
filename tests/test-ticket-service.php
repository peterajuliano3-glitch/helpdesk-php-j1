<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Services\TicketService;
use App\Services\EmailNotifier;
use App\Services\InAppNotifier;
use App\Repositories\InMemoryTicketRepository;

$client = new Client(
    1,
    "Juliano Petera",
    "juliano@example.com"
);

$ticket = new Ticket(
    1,
    "Problème réseau",
    "La connexion Internet ne fonctionne plus.",
    "haute",
    "ouvert",
    $client
);

$repository = new InMemoryTicketRepository();
$repository->save($ticket);

echo "=== Notification par e-mail via TicketService ===\n";

$emailNotifier = new EmailNotifier();
$emailService = new TicketService($repository, $emailNotifier);

$emailService->notifyTicketCreation($ticket, "juliano@example.com");

echo "\n=== Notification dans l'application via TicketService ===\n";

$inAppNotifier = new InAppNotifier();
$inAppService = new TicketService($repository, $inAppNotifier);

$inAppService->notifyTicketCreation($ticket, "Juliano");
