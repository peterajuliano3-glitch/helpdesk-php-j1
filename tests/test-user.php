<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\User;
use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Admin;

$admin = new Admin(
    3,
    "Administrateur",
    "admin@example.com"
);

// Création des objets
$client = new Client(1, "Juliano Petera", "juliano@example.com");

$technician = new Technician(
    2,
    "Jean Dupont",
    "jean@example.com",
    "Réseaux"
);

// Vérification des rôles
echo "=== Rôles affichés ===\n";
echo $client->getRole() . "\n";
echo $technician->getRole() . "\n";
echo $admin->getRole() . "\n";

echo "\n=== Rôles en base de données ===\n";
echo $client->getDatabaseRole() . "\n";
echo $technician->getDatabaseRole() . "\n";
echo $admin->getDatabaseRole() . "\n";

// Vérification des informations héritées
echo "\n=== Informations du client ===\n";
echo $client->getId() . "\n";
echo $client->getName() . "\n";
echo $client->getEmail() . "\n";
echo $client->getDisplayName() . "\n";

// Vérification de la spécialité
echo "\n=== Technicien ===\n";
echo $technician->getSpeciality() . "\n";

// Vérification de l'héritage
echo "\n=== Héritage ===\n";
var_dump($client instanceof User);
var_dump($technician instanceof User);
var_dump($admin instanceof User);

echo "\n=== Test de la classe abstraite ===\n";

try {
    $user = new User(3, "Test", "test@example.com");
} catch (Error $e) {
    echo "Impossible d'instancier User : classe abstraite.\n";
}
