<?php

namespace App\Services;

use App\Interfaces\NotifierInterface;

class InAppNotifier implements NotifierInterface
{
    public function send(string $message, string $recipient): bool
    {
        echo "=== Notification dans l'application ===\n";
        echo "Utilisateur : {$recipient}\n";
        echo "Message : {$message}\n";

        return true;
    }
}
