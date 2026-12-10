<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

// Création du repository
$repository = new InMemoryTicketRepository();

// Création du service
$service = new TicketService($repository);

// Création du contrôleur
$controller = new TicketController($service);

// Création du demandeur
$client = new Client(
    1,
    "Juliano Petera",
    "juliano@example.com"
);

echo "=== APPLICATION HELPDESK ===\n";
// Création des deux tickets
$firstTicket = $controller->store(
    "Écran noir au démarrage",
    "L'ordinateur affiche un écran noir au démarrage.",
    $client
);

$secondTicket = $controller->store(
    "Problème de messagerie",
    "Impossible d'envoyer et de recevoir des e-mails.",
    $client
);

echo "\n=== TICKETS CRÉÉS ===\n";
echo "Ticket #{$firstTicket->getId()} : {$firstTicket->getTitle()}\n";
echo "Ticket #{$secondTicket->getId()} : {$secondTicket->getTitle()}\n";
// Affichage de tous les tickets
echo "\n=== LISTE DES TICKETS ===\n";

$tickets = $controller->index();

foreach ($tickets as $ticket) {
    echo "Ticket #{$ticket->getId()} : {$ticket->getTitle()}";
    echo " | Statut : {$ticket->getStatus()}\n";
}
// Consultation du premier ticket
echo "\n=== DÉTAIL DU PREMIER TICKET ===\n";

$ticket = $controller->show($firstTicket->getId());

echo "Identifiant : {$ticket->getId()}\n";
echo "Titre : {$ticket->getTitle()}\n";
echo "Description : {$ticket->getDescription()}\n";
echo "Statut : {$ticket->getStatus()}\n";

// Fermeture du premier ticket
echo "\n=== FERMETURE DU PREMIER TICKET ===\n";

$closedTicket = $controller->close($firstTicket->getId());

echo "Ticket #{$closedTicket->getId()} : {$closedTicket->getTitle()}\n";
echo "Nouveau statut : {$closedTicket->getStatus()}\n";
// Affichage de la liste après fermeture
echo "\n=== LISTE APRÈS FERMETURE ===\n";

$tickets = $controller->index();

foreach ($tickets as $ticket) {
    echo "Ticket #{$ticket->getId()} : {$ticket->getTitle()}";
    echo " | Statut : {$ticket->getStatus()}\n";
}
// Tentative de fermeture une deuxième fois
echo "\n=== DEUXIÈME TENTATIVE DE FERMETURE ===\n";

try {
    $controller->close($firstTicket->getId());

    echo "Erreur : le ticket aurait dû être refusé.\n";
} catch (\App\Exceptions\TicketAlreadyClosedException $e) {
    echo "Fermeture refusée : {$e->getMessage()}\n";
}