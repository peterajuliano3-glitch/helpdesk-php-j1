<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket = new Ticket(
    3,
    "Problème imprimante",
    "L'imprimante ne fonctionne plus",
    "normale",
    "ouvert"
);

// 1. Afficher le ticket initial
echo "=== Ticket initial ===\n";
$ticket->display();

// 2. Modifier le titre
echo "\n=== Modification du titre ===\n";
$ticket->changeTitle("Imprimante hors service");

// 3. Modifier la priorité
$ticket->changePriority("haute");

// 4. Fermer le ticket
$ticket->close();

// 5. Afficher le ticket après modifications
echo "\n=== Ticket après modifications ===\n";
$ticket->display();
echo "\n=== Test des getters ===\n";

echo "ID : " . $ticket->getId() . "\n";
echo "Titre : " . $ticket->getTitle() . "\n";
echo "Description : " . $ticket->getDescription() . "\n";
echo "Priorité : " . $ticket->getPriority() . "\n";
echo "Statut : " . $ticket->getStatus() . "\n";
echo "\n=== Tests des validations ===\n";

// Test 1 : titre vide
try {
    $ticket->changeTitle("   ");
} catch (InvalidArgumentException $e) {
    echo "Titre : " . $e->getMessage() . "\n";
}

// Test 2 : priorité invalide
try {
    $ticket->changePriority("urgente");
} catch (InvalidArgumentException $e) {
    echo "Priorité : " . $e->getMessage() . "\n";
}

// Test 3 : statut invalide
try {
    $ticket->changeStatus("en_attente");
} catch (InvalidArgumentException $e) {
    echo "Statut : " . $e->getMessage() . "\n";
}