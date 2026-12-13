
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Admin;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$client = new Client(
    1,
    "Juliano Petera",
    "juliano@example.com"
);

$technician = new Technician(
    2,
    "Technicien Test",
    "technicien@example.com",
    "Informatique"
);

$admin = new Admin(
    3,
    "Admin Test",
    "admin@example.com"
);

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);

echo "=== Création d'un ticket ===\n";

$ticket = $service->createTicket(
    "Ordinateur en panne",
    "Le poste ne démarre plus.",
    $client
);

echo "ID : " . $ticket->getId() . "\n";
echo "Titre : " . $ticket->getTitle() . "\n";
echo "Statut : " . $ticket->getStatus() . "\n";

echo "\n=== Vérification de l'enregistrement ===\n";

var_dump(
    $service->getTicket($ticket->getId(), $client)->getTitle()
);

echo "\n=== Liste des tickets ===\n";

echo "Nombre de tickets : "
    . count($service->getAllTickets($client)) . "\n";

echo "\n=== Test d'un titre vide ===\n";

try {
    $service->createTicket(
        "",
        "Description du problème.",
        $client
    );
} catch (\InvalidArgumentException $e) {
    echo "Erreur détectée : " . $e->getMessage() . "\n";
}

echo "\n=== Test d'une description vide ===\n";

try {
    $service->createTicket(
        "Problème clavier",
        "",
        $client
    );
} catch (\InvalidArgumentException $e) {
    echo "Erreur détectée : " . $e->getMessage() . "\n";
}

echo "\n=== Fermeture d'un ticket ouvert ===\n";

$closedTicket = $service->closeTicket(
    $ticket->getId(),
    $technician
);

echo "Nouveau statut : " . $closedTicket->getStatus() . "\n";

echo "\n=== Tentative de fermeture d'un ticket déjà fermé ===\n";

try {
    $service->closeTicket(
        $ticket->getId(),
        $technician
    );
} catch (\App\Exceptions\TicketAlreadyClosedException $e) {
    echo "Erreur détectée : " . $e->getMessage() . "\n";
}

echo "\n=== Recherche d'un ticket inexistant ===\n";

try {
    $service->getTicket(999, $client);
} catch (\App\Exceptions\TicketNotFoundException $e) {
    echo "Erreur détectée : " . $e->getMessage() . "\n";
}

echo "\n=== Suppression d'un ticket existant ===\n";

var_dump(
    $service->deleteTicket($ticket->getId(), $admin)
);

echo "Nombre de tickets restants : "
    . count($service->getAllTickets($admin)) . "\n";

echo "\n=== Suppression d'un ticket inexistant ===\n";

try {
    $service->deleteTicket(999, $admin);
} catch (\App\Exceptions\TicketNotFoundException $e) {
    echo "Erreur détectée : " . $e->getMessage() . "\n";
}

echo "\n=== Tests du service terminés ===\n";
