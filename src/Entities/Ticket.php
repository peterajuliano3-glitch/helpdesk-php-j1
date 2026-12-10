<?php
namespace App\Entities;
use App\Interfaces\NotifiableInterface;

use App\Exceptions\TicketAlreadyClosedException;

class Ticket implements NotifiableInterface
{

    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    private User $creator;
    private ?Technician $assignedTechnician = null;
    private array $comments = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        Client $creator
    ) {
        $this->validateTitle($title);
        $this->validatePriority($priority);
        $this->validateStatus($status);

        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
        $this->creator = $creator;
    }

    public function display(): void
    {
        echo "Ticket #{$this->id}\n";
        echo "Titre : {$this->title}\n";
        echo "Description : {$this->description}\n";
        echo "Priorité : {$this->priority}\n";
        echo "Statut : {$this->status}\n";
    }

    public function changeTitle(string $newTitle): void
    {
        $this->validateTitle($newTitle);
        $this->title = $newTitle;
    }

    public function changePriority(string $newPriority): void
    {
        $this->validatePriority($newPriority);
        $this->priority = $newPriority;
    }

    public function close(): void
    {
        if ($this->status === "ferme") {
            throw new TicketAlreadyClosedException("Le ticket est déjà fermé.");
        }

        $this->changeStatus("ferme");
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
    private function validatePriority(string $priority): void
    {
        $allowedPriorities = ["basse", "normale", "haute", "critique"];

        if (!in_array($priority, $allowedPriorities, true)) {
            throw new \InvalidArgumentException("Priorité invalide.");
        }
    }

    private function validateStatus(string $status): void
    {
        $allowedStatuses = ["ouvert", "en_cours", "ferme"];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new \InvalidArgumentException("Statut invalide.");
        }
    }
    public function changeStatus(string $newStatus): void
    {
        $this->validateStatus($newStatus);
        $this->status = $newStatus;
    }
    private function validateTitle(string $title): void
    {
        if (trim($title) === "") {
            throw new \InvalidArgumentException("Le titre ne peut pas être vide.");
        }
    }


    public function getCreator(): User
    {
        return $this->creator;
    }

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }

    public function getComments(): array
    {
        return $this->comments;
    }
    public function getNotificationMessage(): string
    {
        return "Ticket #{$this->id} : {$this->title} - Statut : {$this->status}";
    }
}
