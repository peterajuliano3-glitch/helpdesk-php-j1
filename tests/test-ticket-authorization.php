
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Technician;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Exceptions\UnauthorizedAccessException;

// Création des utilisateurs
$client1 = new Client(
    1,
    "Juliano Petera",
    "juliano@example.com"
);

$client2 = new Client(
    2,
    "Autre Client",
    "autre@example.com"
);

$technician = new Technician(
    3,
    "Technicien Test",
    "technicien@example.com",
    "Informatique"
);

// Préparation du service
$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);

// Chaque client crée son propre ticket
$ticket1 = $service->createTicket(
    "Problème clavier",
    "Mon clavier ne fonctionne plus.",
    $client1
);

$ticket2 = $service->createTicket(
    "Problème réseau",
    "Ma connexion Internet est coupée.",
    $client2
);

// Test 1 : un client tente de consulter le ticket d'un autre
echo "=== Test 1 : accès au ticket d'un autre client ===\n";

try {
    $service->getTicket($ticket2->getId(), $client1);
    echo "ERREUR : accès non autorisé accepté.\n";
} catch (UnauthorizedAccessException $e) {
    echo "Accès refusé : " . $e->getMessage() . "\n";
}

// Test 2 : un client tente de fermer un ticket
echo "\n=== Test 2 : fermeture par un client ===\n";

try {
    $service->closeTicket($ticket1->getId(), $client1);
    echo "ERREUR : fermeture non autorisée acceptée.\n";
} catch (UnauthorizedAccessException $e) {
    echo "Action refusée : " . $e->getMessage() . "\n";
}

// Test 3 : un technicien tente de supprimer un ticket
echo "\n=== Test 3 : suppression par un technicien ===\n";

try {
    $service->deleteTicket($ticket1->getId(), $technician);
    echo "ERREUR : suppression non autorisée acceptée.\n";
} catch (UnauthorizedAccessException $e) {
    echo "Action refusée : " . $e->getMessage() . "\n";
}

// Vérification : les deux tickets existent toujours
echo "\n=== Vérification finale ===\n";

echo "Tickets restants : "
    . count($service->getAllTickets($technician)) . "\n";

echo "\n=== Tests des autorisations terminés ===\n";
