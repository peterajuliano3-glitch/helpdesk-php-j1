<?php

namespace App\Repositories;

use App\Database\Database;
use App\Entities\Client;
use App\Entities\Ticket;
use PDO;
use UnexpectedValueException;

class TicketRepository implements TicketRepositoryInterface
{
    private PDO $pdo;

    private const PRIORITY_TO_DB = [
        'basse' => 'low',
        'normale' => 'normal',
        'haute' => 'high',
        'critique' => 'urgent',
    ];

    private const PRIORITY_FROM_DB = [
        'low' => 'basse',
        'normal' => 'normale',
        'high' => 'haute',
        'urgent' => 'critique',
    ];

    private const STATUS_TO_DB = [
        'ouvert' => 'open',
        'en_cours' => 'in_progress',
        'ferme' => 'closed',
    ];

    private const STATUS_FROM_DB = [
        'open' => 'ouvert',
        'in_progress' => 'en_cours',
        'closed' => 'ferme',
    ];

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    // Récupérer tous les tickets
    public function findAll(): array
    {
        $sql = "
            SELECT t.*, u.firstname, u.lastname, u.email
            FROM tickets t
            INNER JOIN users u ON t.user_id = u.id
            ORDER BY t.created_at DESC
        ";

        $statement = $this->pdo->query($sql);
        $rows = $statement->fetchAll();

        return array_map(
            fn(array $row) => $this->hydrateTicket($row),
            $rows
        );
    }

    // Récupérer un ticket par son ID
    public function findById(int $id): ?Ticket
    {
        $sql = "
            SELECT t.*, u.firstname, u.lastname, u.email
            FROM tickets t
            INNER JOIN users u ON t.user_id = u.id
            WHERE t.id = :id
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        $row = $statement->fetch();

        return $row ? $this->hydrateTicket($row) : null;
    }

    // Récupérer les tickets d'un utilisateur
    public function findByUserId(int $userId): array
    {
        $sql = "
            SELECT t.*, u.firstname, u.lastname, u.email
            FROM tickets t
            INNER JOIN users u ON t.user_id = u.id
            WHERE t.user_id = :user_id
            ORDER BY t.created_at DESC
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['user_id' => $userId]);

        $rows = $statement->fetchAll();

        return array_map(
            fn(array $row) => $this->hydrateTicket($row),
            $rows
        );
    }

    // Créer un ticket
    public function create(Ticket $ticket): int
    {
        $sql = "
            INSERT INTO tickets
                (title, description, priority, status, user_id)
            VALUES
                (:title, :description, :priority, :status, :user_id)
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => self::PRIORITY_TO_DB[$ticket->getPriority()],
            'status' => self::STATUS_TO_DB[$ticket->getStatus()],
            'user_id' => $ticket->getCreator()->getId(),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // Modifier un ticket
    public function update(Ticket $ticket): bool
    {
        $sql = "
            UPDATE tickets
            SET title = :title,
                description = :description,
                priority = :priority,
                status = :status
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => self::PRIORITY_TO_DB[$ticket->getPriority()],
            'status' => self::STATUS_TO_DB[$ticket->getStatus()],
            'id' => $ticket->getId(),
        ]);

        return $statement->rowCount() > 0;
    }

    // Supprimer un ticket
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM tickets WHERE id = :id";

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    // Transformer une ligne SQL en objet Ticket
    private function hydrateTicket(array $row): Ticket
    {
        if (!isset(self::PRIORITY_FROM_DB[$row['priority']])) {
            throw new UnexpectedValueException(
                "Priorité inconnue : " . $row['priority']
            );
        }

        if (!isset(self::STATUS_FROM_DB[$row['status']])) {
            throw new UnexpectedValueException(
                "Statut non pris en charge par Ticket : " . $row['status']
            );
        }

        $creator = new Client(
            (int) $row['user_id'],
            trim($row['firstname'] . ' ' . $row['lastname']),
            $row['email']
        );

        return new Ticket(
            (int) $row['id'],
            $row['title'],
            $row['description'],
            self::PRIORITY_FROM_DB[$row['priority']],
            self::STATUS_FROM_DB[$row['status']],
            $creator
        );
    }
}
