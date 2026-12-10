<?php

namespace App\Entities;

class NetworkTicket extends Ticket
{
    private string $serviceName;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        Client $creator,
        string $serviceName
    ) {
        parent::__construct(
            $id,
            $title,
            $description,
            $priority,
            $status,
            $creator
        );

        $this->serviceName = $serviceName;
    }

    public function getServiceName(): string
    {
        return $this->serviceName;
    }
}
