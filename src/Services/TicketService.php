<?php

namespace App\Services;

use App\Entities\Client;
use App\Entities\Ticket;
use App\Exceptions\TicketNotFoundException;
use App\Interfaces\NotifierInterface;
use App\Repositories\TicketRepositoryInterface;

class TicketService
{
    private TicketRepositoryInterface $repository;
    private ?NotifierInterface $notifier;

    public function __construct(
        TicketRepositoryInterface $repository,
        ?NotifierInterface $notifier = null
    ) {
        $this->repository = $repository;
        $this->notifier = $notifier;
    }

    // Créer un ticket
    public function createTicket(
        string $title,
        string $description,
        Client $creator
    ): Ticket {
        if (trim($description) === "") {
            throw new \InvalidArgumentException(
                "La description ne peut pas être vide."
            );
        }

        $nextId = 1;

        foreach ($this->repository->findAll() as $ticket) {
            $nextId = max($nextId, $ticket->getId() + 1);
        }

        $ticket = new Ticket(
            $nextId,
            $title,
            $description,
            "normale",
            "ouvert",
            $creator
        );

        return $this->repository->save($ticket);
    }

    // Récupérer un ticket par son ID
    public function getTicket(int $id): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new TicketNotFoundException(
                "Le ticket #$id est introuvable."
            );
        }

        return $ticket;
    }

    // Récupérer tous les tickets
    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    // Fermer un ticket
    public function closeTicket(int $id): Ticket
    {
        $ticket = $this->getTicket($id);

        $ticket->close();

        return $this->repository->save($ticket);
    }

    // Supprimer un ticket
    public function deleteTicket(int $id): bool
    {
        $this->getTicket($id);

        return $this->repository->delete($id);
    }

    // Envoyer une notification (fonctionnalité du TP2)
    public function notifyTicketCreation(
        Ticket $ticket,
        string $recipient
    ): bool {
        if ($this->notifier === null) {
            throw new \LogicException(
                "Aucun système de notification n'a été configuré."
            );
        }

        $message = $ticket->getNotificationMessage();

        return $this->notifier->send($message, $recipient);
    }
}
