<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Services\SessionManager;
use App\Controllers\TicketController;

// Préparation des dépendances
$client = new Client(
    1,
    "Juliano Petera",
    "juliano@example.com"
);

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$session = new SessionManager();

ob_start();
$session->start();

// Connexion du client de test
$session->login([
    'id' => 1,
    'firstname' => 'Juliano',
    'lastname' => 'Petera',
    'email' => 'juliano@example.com',
    'role' => 'user'
]);

$controller = new TicketController($service, $session);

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

// Test de la liste
echo "=== Test de index() ===\n";

$tickets = $controller->index();

echo "Nombre de tickets : " . count($tickets) . "\n";

foreach ($tickets as $ticket) {
    echo $ticket->getTitle() . "\n";
}

// Test de show()
echo "\n=== Test de show() ===\n";

$ticket = $controller->show(1);

echo "Ticket trouvé : " . $ticket->getTitle() . "\n";
echo "Identifiant : " . $ticket->getId() . "\n";

// Test d'un ticket inexistant
echo "\n=== Test d'un ticket inexistant ===\n";

try {
    $controller->show(999);
} catch (\App\Exceptions\TicketNotFoundException $e) {
    echo "Erreur détectée : " . $e->getMessage() . "\n";
}

// Test de store()
echo "\n=== Test de store() ===\n";

$newTicket = $controller->store(
    "Problème imprimante",
    "L'imprimante ne répond plus."
);

echo "Ticket créé : " . $newTicket->getTitle() . "\n";
echo "Identifiant : " . $newTicket->getId() . "\n";
echo "Statut : " . $newTicket->getStatus() . "\n";

// Passage à un compte technicien pour fermer le ticket
$session->login([
    'id' => 2,
    'firstname' => 'Technicien',
    'lastname' => 'Test',
    'email' => 'technicien@example.com',
    'role' => 'technician'
]);

echo "\n=== Test de close() ===\n";

$closedTicket = $controller->close(3);

echo "Ticket fermé : " . $closedTicket->getTitle() . "\n";
echo "Nouveau statut : " . $closedTicket->getStatus() . "\n";

// Test d'une deuxième fermeture
echo "\n=== Test d'une deuxième fermeture ===\n";

try {
    $controller->close(3);
} catch (\App\Exceptions\TicketAlreadyClosedException $e) {
    echo "Erreur détectée : " . $e->getMessage() . "\n";
}

// Fermeture de la session de test
$session->logout();

ob_end_flush();
echo "\n=== Tests du contrôleur terminés ===\n";