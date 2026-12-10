<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\NetworkTicket;

$client = new Client(1, "Juliano Petera", "juliano@example.com");

$ticket = new NetworkTicket(
    3,
    "Problème de connexion",
    "Impossible de se connecter au réseau.",
    "haute",
    "ouvert",
    $client,
    "Wi-Fi"
);

echo "=== Ticket réseau ===\n";
echo "Titre : " . $ticket->getTitle() . "\n";
echo "Service concerné : " . $ticket->getServiceName() . "\n";
echo "Créateur : " . $ticket->getCreator()->getName() . "\n";
