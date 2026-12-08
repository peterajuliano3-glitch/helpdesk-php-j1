<?php

require_once __DIR__ . '/src/Ticket.php';

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne démarre pas.",
    "haute",
    "ouvert"
);

$ticket2 = new Ticket(
    2,
    "Problème de connexion Wi-Fi",
    "Impossible de se connecter au réseau Wi-Fi.",
    "normale",
    "ouvert"
);

$ticket3 = new Ticket(
    3,
    "Accès à la messagerie impossible",
    "La messagerie est inaccessible.",
    "critique",
    "ouvert"
);

echo "ÉTAT INITIAL";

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
echo "ÉTAT FINAL ";

$ticket1->display();
echo "";

$ticket2->display();
echo "";

$ticket3->display();