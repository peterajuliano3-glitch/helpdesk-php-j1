<?php

namespace App\Services;

use App\Interfaces\NotifierInterface;

class EmailNotifier implements NotifierInterface
{
    public function send(string $message, string $recipient): bool
    {
        echo "=== Notification par e-mail ===\n";
        echo "Destinataire : {$recipient}\n";
        echo "Message : {$message}\n";

        return true;
    }
}
