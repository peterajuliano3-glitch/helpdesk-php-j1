<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\SoftwareTicket;

$client = new Client(1, "Juliano Petera", "juliano@example.com");

$ticket = new SoftwareTicket(
    2,
    "Problème logiciel",
    "Le logiciel ne démarre plus.",
    "normale",
    "ouvert",
    $client,
    "Visual Studio Code"
);

echo "=== Ticket logiciel ===\n";
echo "Titre : " . $ticket->getTitle() . "\n";
echo "Logiciel : " . $ticket->getSoftwareName() . "\n";
echo "Créateur : " . $ticket->getCreator()->getName() . "\n";
