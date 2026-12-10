<?php

namespace App\Entities;

class SoftwareTicket extends Ticket
{
    private string $softwareName;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        Client $creator,
        string $softwareName
    ) {
        parent::__construct(
            $id,
            $title,
            $description,
            $priority,
            $status,
            $creator
        );

        $this->softwareName = $softwareName;
    }

    public function getSoftwareName(): string
    {
        return $this->softwareName;
    }
}
