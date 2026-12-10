<?php

namespace App\Entities;

class HardwareTicket extends Ticket
{
    private string $equipmentName;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        Client $creator,
        string $equipmentName
    ) {
        parent::__construct(
            $id,
            $title,
            $description,
            $priority,
            $status,
            $creator
        );

        $this->equipmentName = $equipmentName;
    }

    public function getEquipmentName(): string
    {
        return $this->equipmentName;
    }
}
