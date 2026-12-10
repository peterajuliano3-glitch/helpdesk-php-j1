<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Ticket;
use App\Entities\Comment;

// 1. Création du client
$client = new Client(
    1,
    "Juliano Petera",
    "juliano@example.com"
);

// 2. Création du technicien
$technician = new Technician(
    2,
    "Jean Dupont",
    "jean@example.com",
    "Réseaux"
);

// 3. Création du ticket avec son créateur
$ticket = new Ticket(
    3,
    "Problème imprimante",
    "L'imprimante ne fonctionne plus",
    "normale",
    "ouvert",
    $client
);

// 4. Assignation du technicien
$ticket->assignTo($technician);

// 5. Création de deux commentaires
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

// 6. Ajout des commentaires au ticket
$ticket->addComment($comment1);
$ticket->addComment($comment2);

// 7. Affichage des informations
echo "========== TICKET ==========\n";
$ticket->display();

echo "\nCréateur : " . $ticket->getCreator()->getName() . "\n";

echo "Technicien assigné : "
    . $ticket->getAssignedTechnician()->getName() . "\n";

echo "\n========== COMMENTAIRES ==========\n";

foreach ($ticket->getComments() as $comment) {
    echo "\nCommentaire #" . $comment->getId() . "\n";
    echo "Auteur : " . $comment->getAuthor()->getName() . "\n";
    echo "Contenu : " . $comment->getContent() . "\n";
}

echo "\nNombre total de commentaires : "
    . count($ticket->getComments()) . "\n";
