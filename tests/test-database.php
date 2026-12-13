<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;

try {
    $pdo1 = Database::getConnection();

    echo "Connexion MySQL réussie !\n";

    $pdo2 = Database::getConnection();

    if ($pdo1 === $pdo2) {
        echo "Réutilisation de la connexion : OK\n";
    } else {
        echo "Réutilisation de la connexion : ECHEC\n";
    }

} catch (RuntimeException $exception) {
    echo "Erreur : " . $exception->getMessage() . "\n";
}
