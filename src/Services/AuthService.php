<?php

namespace App\Services;

use App\Repositories\UserRepository;
use InvalidArgumentException;
use PDOException;

class AuthService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Inscription d'un nouvel utilisateur.
     */
    public function register(
        string $firstname,
        string $lastname,
        string $email,
        string $password
    ): int {
        $firstname = trim($firstname);
        $lastname = trim($lastname);
        $email = strtolower(trim($email));

        if ($firstname === '' || $lastname === '') {
            throw new InvalidArgumentException(
                "Le prénom et le nom sont obligatoires."
            );
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException(
                "Adresse e-mail invalide."
            );
        }

        if (strlen($password) < 8) {
            throw new InvalidArgumentException(
                "Le mot de passe doit contenir au moins 8 caractères."
            );
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        if ($passwordHash === false) {
            throw new \RuntimeException(
                "Impossible de sécuriser le mot de passe."
            );
        }

        try {
            return $this->userRepository->create(
                $firstname,
                $lastname,
                $email,
                $passwordHash,
                'user'
            );
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                throw new InvalidArgumentException(
                    "Cette adresse e-mail est déjà utilisée."
                );
            }

            throw $exception;
        }
    }

    /**
     * Vérification des identifiants.
     */
    public function login(string $email, string $password): ?array
    {
        $email = strtolower(trim($email));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return null;
        }

        $user = $this->userRepository->findByEmail($email);

        if ($user === null) {
            return null;
        }

        if (!password_verify($password, $user['password'])) {
            return null;
        }

        unset($user['password']);

        return $user;
    }
}
