<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;

$client = new Client(1, "Juliano Petera", "juliano@example.com");
$repository = new InMemoryTicketRepository();

$ticket1 = new Ticket(1, "Panne imprimante", "Description 1", "normale", "ouvert", $client);
$ticket2 = new Ticket(2, "Problème réseau", "Description 2", "haute", "ouvert", $client);

echo "=== Enregistrement ===\n";
$repository->save($ticket1);
$repository->save($ticket2);
echo "Nombre de tickets : " . count($repository->findAll()) . "\n";

echo "\n=== Recherche par ID ===\n";
$found = $repository->findById(1);
echo $found?->getTitle() ?? "Ticket introuvable";
echo "\n";

echo "\n=== Recherche d'un ID inexistant ===\n";
var_dump($repository->findById(99));

echo "\n=== Suppression ===\n";
var_dump($repository->delete(1));
echo "Nombre de tickets restants : " . count($repository->findAll()) . "\n";
var_dump($repository->delete(99));
