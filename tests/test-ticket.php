<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket = new Ticket(
    3,
    "Problème imprimante",
    "L'imprimante ne fonctionne plus",
    "normale",
    "ouvert"
);

echo "=== Ticket initial ===\n";
$ticket->display();

echo "\n=== Modification du titre ===\n";
$ticket->changeTitle("Imprimante hors service");

$ticket->changePriority("haute");

$ticket->close();

echo "\n=== Ticket après modifications ===\n";
$ticket->display();
echo "\n=== Test des getters ===\n";

echo "ID : " . $ticket->getId() . "\n";
echo "Titre : " . $ticket->getTitle() . "\n";
echo "Description : " . $ticket->getDescription() . "\n";
echo "Priorité : " . $ticket->getPriority() . "\n";
echo "Statut : " . $ticket->getStatus() . "\n";
echo "\n=== Tests des validations ===\n";

try {
    $ticket->changeTitle("   ");
} catch (InvalidArgumentException $e) {
    echo "Titre : " . $e->getMessage() . "\n";
}

try {
    $ticket->changePriority("urgente");
} catch (InvalidArgumentException $e) {
    echo "Priorité : " . $e->getMessage() . "\n";
}

try {
    $ticket->changeStatus("en_attente");
} catch (InvalidArgumentException $e) {
    echo "Statut : " . $e->getMessage() . "\n";
}