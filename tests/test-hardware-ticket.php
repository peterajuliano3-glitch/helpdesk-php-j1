<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\HardwareTicket;

// Création du client
$client = new Client(1, "Juliano Petera", "juliano@example.com");

// Création du ticket matériel
$ticket = new HardwareTicket(
    1,
    "Écran défectueux",
    "L'écran ne fonctionne plus.",
    "haute",
    "ouvert",
    $client,
    "Écran HP"
);

// Affichage des informations
echo "=== Ticket matériel ===\n";
echo "Titre : " . $ticket->getTitle() . "\n";
echo "Équipement : " . $ticket->getEquipmentName() . "\n";
echo "Créateur : " . $ticket->getCreator()->getName() . "\n";
