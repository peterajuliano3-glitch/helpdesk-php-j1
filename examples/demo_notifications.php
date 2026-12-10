<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Ticket;
use App\Entities\Comment;
use App\Interfaces\NotifiableInterface;

// Création des utilisateurs
$client = new Client(
    1,
    "Juliano Petera",
    "juliano@example.com"
);

$technician = new Technician(
    2,
    "Jean Dupont",
    "jean@example.com",
    "Réseaux"
);

// Création du ticket
$ticket = new Ticket(
    3,
    "Problème imprimante",
    "L'imprimante ne fonctionne plus",
    "normale",
    "ouvert",
    $client
);

// Création d'un commentaire
$comment = new Comment(
    1,
    "J'ai redémarré l'imprimante sans succès.",
    $client
);

// Fonction polymorphe
function sendNotification(NotifiableInterface $element): void
{
    echo $element->getNotificationMessage() . "\n";
}

// Collection de différents objets
$notifications = [
    $ticket,
    $comment
];

// Parcours de la collection
foreach ($notifications as $notification) {
    sendNotification($notification);
}
