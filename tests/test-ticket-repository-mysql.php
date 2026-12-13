
<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\TicketRepository;

echo "=== TEST DU TICKET REPOSITORY MYSQL ===\n\n";

$repository = new TicketRepository();

// Utilisateur de test créé dans MySQL (ID 3)
$client = new Client(
    3,
    "Juliano Test",
    "juliano.test@example.com"
);

// 1. Création
echo "=== Création ===\n";

$ticket = new Ticket(
    0,
    "Test repository MySQL",
    "Ticket créé depuis PHP avec PDO",
    "normale",
    "ouvert",
    $client
);

$id = $repository->create($ticket);

echo "ID créé : $id\n";

// 2. Recherche par ID
echo "\n=== Recherche par ID ===\n";

$found = $repository->findById($id);

echo $found?->getTitle() ?? "Introuvable";
echo "\n";

// 3. Recherche de tous les tickets
echo "\n=== Recherche de tous les tickets ===\n";

$tickets = $repository->findAll();

echo "Nombre de tickets : " . count($tickets) . "\n";

// 4. Recherche par utilisateur
echo "\n=== Recherche par utilisateur ===\n";

$userTickets = $repository->findByUserId(3);

echo "Nombre de tickets utilisateur 3 : " . count($userTickets) . "\n";

// 5. Modification
echo "\n=== Modification ===\n";

$updatedTicket = new Ticket(
    $id,
    "Test repository MySQL modifié",
    "Description modifiée",
    "haute",
    "en_cours",
    $client
);

var_dump($repository->update($updatedTicket));

// Vérification de la modification
$found = $repository->findById($id);

echo "Nouveau titre : " . $found->getTitle() . "\n";
echo "Nouvelle priorité : " . $found->getPriority() . "\n";
echo "Nouveau statut : " . $found->getStatus() . "\n";

// 6. Suppression
echo "\n=== Suppression ===\n";

var_dump($repository->delete($id));

// Vérification de la suppression
var_dump($repository->findById($id));

echo "\n=== FIN DES TESTS ===\n";
