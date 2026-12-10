<?php

use App\Entities\Ticket;
use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Comment;

require_once __DIR__ . '/../vendor/autoload.php';

// Création du client
$client = new Client(
    1,
    "Juliano Petera",
    "juliano@example.com"
);

// Création du ticket avec son créateur
$ticket = new Ticket(
    3,
    "Problème imprimante",
    "L'imprimante ne fonctionne plus",
    "normale",
    "ouvert",
    $client
);

echo "=== Ticket initial ===\n";
$ticket->display();

echo "\n=== Vérification du créateur ===\n";
echo $ticket->getCreator()->getName() . "\n";

echo "\n=== Modification du ticket ===\n";
$ticket->changeTitle("Imprimante hors service");
$ticket->changePriority("haute");
$ticket->close();

$ticket->display();

echo "\n=== Tests des getters ===\n";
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

// Vérification que le ticket conserve bien la référence du client
echo "\n=== Identité du créateur ===\n";
var_dump($ticket->getCreator() === $client);


echo "\n=== Test d'assignation du technicien ===\n";

$technician = new Technician(
    2,
    "Jean Dupont",
    "jean@example.com",
    "Réseaux"
);

// Au départ, aucun technicien n'est assigné
var_dump($ticket->getAssignedTechnician());

// Assignation
$ticket->assignTo($technician);

echo "Technicien assigné : ";
echo $ticket->getAssignedTechnician()->getName() . "\n";

// Vérification de l'identité de l'objet
var_dump($ticket->getAssignedTechnician() === $technician);

// Désassignation
$ticket->unassign();

echo "Après désassignation : ";
var_dump($ticket->getAssignedTechnician());


echo "\n=== Test des commentaires ===\n";

$comment1 = new Comment(
    1,
    "J'ai redémarré l'imprimante sans succès.",
    $client
);

$comment2 = new Comment(
    2,
    "Je vais vérifier le pilote de l'imprimante.",
    $technician
);

// Ajout des commentaires au ticket
$ticket->addComment($comment1);
$ticket->addComment($comment2);

// Récupération des commentaires
$comments = $ticket->getComments();

echo "Nombre de commentaires : " . count($comments) . "\n";

foreach ($comments as $comment) {
    echo "Commentaire #" . $comment->getId() . "\n";
    echo "Auteur : " . $comment->getAuthor()->getName() . "\n";
    echo "Contenu : " . $comment->getContent() . "\n";
}

// Vérification des références
var_dump($comments[0] === $comment1);
var_dump($comments[1] === $comment2);
