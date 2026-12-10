<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

// Préparation des dépendances
$client = new Client(
    1,
    "Juliano Petera",
    "juliano@example.com"
);

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);

// Création de deux tickets
$service->createTicket(
    "Problème clavier",
    "Le clavier ne fonctionne plus.",
    $client
);

$service->createTicket(
    "Problème réseau",
    "La connexion Internet est coupée.",
    $client
);

// Création du contrôleur
$controller = new TicketController($service);

// Test de la liste
$tickets = $controller->index();

echo "Nombre de tickets : " . count($tickets) . "\n";

foreach ($tickets as $ticket) {
    echo $ticket->getTitle() . "\n";
}
echo "\n=== Test de la méthode show() ===\n";

$ticket = $controller->show(1);

echo "Ticket trouvé : " . $ticket->getTitle() . "\n";
echo "Identifiant : " . $ticket->getId() . "\n";
echo "\n=== Test d'un ticket inexistant ===\n";

try {
    $controller->show(999);
} catch (\App\Exceptions\TicketNotFoundException $e) {
    echo "Erreur détectée : " . $e->getMessage() . "\n";
}
echo "\n=== Test de la méthode store() ===\n";

$newTicket = $controller->store(
    "Problème imprimante",
    "L'imprimante ne répond plus.",
    $client
);

echo "Ticket créé : " . $newTicket->getTitle() . "\n";
echo "Identifiant : " . $newTicket->getId() . "\n";
echo "Statut : " . $newTicket->getStatus() . "\n";

echo "\n=== Test de la méthode close() ===\n";

$closedTicket = $controller->close(3);

echo "Ticket fermé : " . $closedTicket->getTitle() . "\n";
echo "Nouveau statut : " . $closedTicket->getStatus() . "\n";
echo "\n=== Test d'une deuxième fermeture ===\n";

try {
    $controller->close(3);
} catch (\App\Exceptions\TicketAlreadyClosedException $e) {
    echo "Erreur détectée : " . $e->getMessage() . "\n";
}