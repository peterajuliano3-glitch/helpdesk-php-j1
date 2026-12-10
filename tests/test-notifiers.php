<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Services\EmailNotifier;
use App\Services\InAppNotifier;

$emailNotifier = new EmailNotifier();
$inAppNotifier = new InAppNotifier();

echo "=== Test notification par e-mail ===\n";

$emailNotifier->send(
    "Votre ticket a bien été créé.",
    "juliano@example.com"
);

echo "\n=== Test notification dans l'application ===\n";

$inAppNotifier->send(
    "Votre ticket a bien été créé.",
    "Juliano"
);
