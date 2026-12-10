<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;

$client = new Client(
    1,
    "Juliano Petera",
    "juliano@example.com"
);

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne démarre pas.",
    "haute",
    "ouvert",
    $client
);

$ticket2 = new Ticket(
    2,
    "Problème de connexion Wi-Fi",
    "Impossible de se connecter au réseau Wi-Fi.",
    "normale",
    "ouvert",
    $client
);

$ticket3 = new Ticket(
    3,
    "Accès à la messagerie impossible",
    "La messagerie est inaccessible.",
    "critique",
    "ouvert",
    $client
);

echo "ÉTAT INITIAL\n";

$ticket1->display();
echo "\n";

$ticket2->display();
echo "\n";

$ticket3->display();

// Modifications
$ticket1->changePriority("critique");
$ticket2->changeTitle("Connexion Wi-Fi impossible");
$ticket3->close();

// Affichage final
echo "\nÉTAT FINAL\n";

$ticket1->display();
echo "\n";

$ticket2->display();
echo "\n";

$ticket3->display();
