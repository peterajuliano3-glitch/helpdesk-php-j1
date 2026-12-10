<?php

namespace App\Controllers;

use App\Services\TicketService;

class TicketController
{
    private TicketService $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    // Afficher la liste des tickets
    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }
    // Afficher un ticket précis
    public function show(int $id): \App\Entities\Ticket
    {
        return $this->ticketService->getTicket($id);
    }
    // Créer un ticket
    public function store(
        string $title,
        string $description,
        \App\Entities\Client $creator
    ): \App\Entities\Ticket {
        return $this->ticketService->createTicket(
            $title,
            $description,
            $creator
        );
    }
    // Fermer un ticket
    public function close(int $id): \App\Entities\Ticket
    {
        return $this->ticketService->closeTicket($id);
    }
}