<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Exceptions\TicketAlreadyClosedException;

$client = new Client(
    1,
    "Juliano Petera",
    "juliano@example.com"
);

$ticket = new Ticket(
    1,
    "Problème imprimante",
    "L'imprimante ne fonctionne plus.",
    "normale",
    "ouvert",
    $client
);

echo "=== Première fermeture ===\n";

$ticket->close();

echo "Statut : " . $ticket->getStatus() . "\n";

echo "\n=== Deuxième fermeture ===\n";

try {
    $ticket->close();
} catch (TicketAlreadyClosedException $e) {
    echo "Exception détectée : " . $e->getMessage() . "\n";
}
