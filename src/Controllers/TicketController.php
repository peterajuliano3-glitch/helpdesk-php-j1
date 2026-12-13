<?php

namespace App\Controllers;

use App\Entities\Admin;
use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\User;
use App\Exceptions\UnauthorizedAccessException;
use App\Services\SessionManager;
use App\Services\TicketService;

class TicketController
{
    private TicketService $ticketService;
    private SessionManager $session;

    public function __construct(
        TicketService $ticketService,
        SessionManager $session
    ) {
        $this->ticketService = $ticketService;
        $this->session = $session;
    }

    // Récupérer l'utilisateur connecté sous forme d'objet métier
    private function getCurrentUser(): User
    {
        $data = $this->session->getUser();

        if ($data === null) {
            throw new UnauthorizedAccessException(
                "Vous devez être connecté."
            );
        }

        $id = (int) $data['id'];
        $name = trim($data['firstname'] . ' ' . $data['lastname']);
        $email = $data['email'];

        return match ($data['role']) {
            'user' => new Client($id, $name, $email),
            'technician' => new Technician(
                $id,
                $name,
                $email,
                'Non spécifiée'
            ),
            'admin' => new Admin($id, $name, $email),
            default => throw new UnauthorizedAccessException(
                "Rôle utilisateur inconnu."
            )
        };
    }

    // Afficher les tickets autorisés pour l'utilisateur
    public function index(): array
    {
        return $this->ticketService->getAllTickets(
            $this->getCurrentUser()
        );
    }

    // Afficher un ticket précis
    public function show(int $id): \App\Entities\Ticket
    {
        return $this->ticketService->getTicket(
            $id,
            $this->getCurrentUser()
        );
    }

    // Créer un ticket pour un client connecté
    public function store(
        string $title,
        string $description
    ): \App\Entities\Ticket {
        $user = $this->getCurrentUser();

        if (!$user instanceof Client) {
            throw new UnauthorizedAccessException(
                "Seul un client peut créer un ticket."
            );
        }

        return $this->ticketService->createTicket(
            $title,
            $description,
            $user
        );
    }

    // Fermer un ticket
    public function close(int $id): \App\Entities\Ticket
    {
        return $this->ticketService->closeTicket(
            $id,
            $this->getCurrentUser()
        );
    }

    // Supprimer un ticket
    public function delete(int $id): bool
    {
        return $this->ticketService->deleteTicket(
            $id,
            $this->getCurrentUser()
        );
    }
}
