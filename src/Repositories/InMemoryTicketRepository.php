<?php

namespace App\Repositories;

use App\Entities\Ticket;

class InMemoryTicketRepository implements TicketRepositoryInterface
{
    private array $tickets = [];

    public function save(Ticket $ticket): Ticket
    {
        $this->tickets[$ticket->getId()] = $ticket;

        return $ticket;
    }

    public function findById(int $id): ?Ticket
    {
        return $this->tickets[$id] ?? null;
    }

    public function findAll(): array
    {
        return array_values($this->tickets);
    }

    public function findByUserId(int $userId): array
    {
        return array_values(array_filter(
            $this->tickets,
            fn (Ticket $ticket) =>
                $ticket->getCreator()->getId() === $userId
        ));
    }

public function create(Ticket $ticket): int
{
    $ids = array_keys($this->tickets);
    $id = empty($ids) ? 1 : max($ids) + 1;

    $newTicket = new Ticket(
        $id,
        $ticket->getTitle(),
        $ticket->getDescription(),
        $ticket->getPriority(),
        $ticket->getStatus(),
        $ticket->getCreator()
    );

    $this->save($newTicket);

    return $id;
}

    public function update(Ticket $ticket): bool
    {
        if (!isset($this->tickets[$ticket->getId()])) {
            return false;
        }

        $this->save($ticket);

        return true;
    }

    public function delete(int $id): bool
    {
        if (!isset($this->tickets[$id])) {
            return false;
        }

        unset($this->tickets[$id]);

        return true;
    }
}
