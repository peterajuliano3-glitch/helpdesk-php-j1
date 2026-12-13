<?php

namespace App\Repositories;

use App\Database\Database;
use PDO;

class UserRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Recherche un utilisateur par son adresse e-mail.
     */
    public function findByEmail(string $email): ?array
    {
        $query = $this->pdo->prepare(
            "SELECT id, firstname, lastname, email, password, role
             FROM users
             WHERE email = :email
             LIMIT 1"
        );

        $query->execute([
            'email' => $email
        ]);

        $user = $query->fetch();

        return $user ?: null;
    }

    /**
     * Recherche un utilisateur par son identifiant.
     */
    public function findById(int $id): ?array
    {
        $query = $this->pdo->prepare(
            "SELECT id, firstname, lastname, email, password, role
             FROM users
             WHERE id = :id
             LIMIT 1"
        );

        $query->execute([
            'id' => $id
        ]);

        $user = $query->fetch();

        return $user ?: null;
    }

    /**
     * Crée un nouvel utilisateur.
     */
    public function create(
        string $firstname,
        string $lastname,
        string $email,
        string $passwordHash,
        string $role = 'user'
    ): int {
        $query = $this->pdo->prepare(
            "INSERT INTO users
                (firstname, lastname, email, password, role)
             VALUES
                (:firstname, :lastname, :email, :password, :role)"
        );

        $query->execute([
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'password' => $passwordHash,
            'role' => $role
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}
