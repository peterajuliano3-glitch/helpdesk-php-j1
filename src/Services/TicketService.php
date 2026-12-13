<?php

namespace App\Services;

use App\Entities\Client;
use App\Entities\Ticket;
use App\Entities\User;
use App\Exceptions\TicketNotFoundException;
use App\Exceptions\UnauthorizedAccessException;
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
        if (trim($description) === '') {
            throw new \InvalidArgumentException(
                "La description ne peut pas être vide."
            );
        }

        $ticket = new Ticket(
    0,
    $title,
    $description,
    'normale',
    'ouvert',
    $creator
);

$id = $this->repository->create($ticket);

$ticket = new Ticket(
    $id,
    $title,
    $description,
    'normale',
    'ouvert',
    $creator
);
        return $ticket;
    }

    // Récupérer un ticket avec vérification des droits
    public function getTicket(int $id, User $actor): Ticket
    {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new TicketNotFoundException(
                "Le ticket #$id est introuvable."
            );
        }

        $role = $actor->getDatabaseRole();

        if (!in_array($role, ['user', 'technician', 'admin'], true)) {
            throw new UnauthorizedAccessException(
                "Rôle non autorisé."
            );
        }

        if (
            $role === 'user'
            && $ticket->getCreator()->getId() !== $actor->getId()
        ) {
            throw new UnauthorizedAccessException(
                "Vous ne pouvez pas consulter ce ticket."
            );
        }

        return $ticket;
    }

    // Récupérer les tickets selon le rôle
    public function getAllTickets(User $actor): array
    {
        $role = $actor->getDatabaseRole();

        if ($role === 'user') {
            return $this->repository->findByUserId($actor->getId());
        }

        if (in_array($role, ['technician', 'admin'], true)) {
            return $this->repository->findAll();
        }

        throw new UnauthorizedAccessException(
            "Accès à la liste des tickets interdit."
        );
    }

    // Fermer un ticket : technicien ou administrateur
    public function closeTicket(int $id, User $actor): Ticket
    {
        $role = $actor->getDatabaseRole();

        if (!in_array($role, ['technician', 'admin'], true)) {
            throw new UnauthorizedAccessException(
                "Vous n'avez pas le droit de fermer ce ticket."
            );
        }

        $ticket = $this->getTicket($id, $actor);

        $ticket->close();

        if (!$this->repository->update($ticket)) {
            throw new \RuntimeException(
                "Impossible de mettre à jour le ticket."
            );
        }

        return $ticket;
    }

    // Supprimer un ticket : administrateur uniquement
    public function deleteTicket(int $id, User $actor): bool
    {
        if ($actor->getDatabaseRole() !== 'admin') {
            throw new UnauthorizedAccessException(
                "Seul un administrateur peut supprimer un ticket."
            );
        }

        $this->getTicket($id, $actor);

        return $this->repository->delete($id);
    }

    // Envoyer une notification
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
