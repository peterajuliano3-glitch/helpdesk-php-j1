<?php

namespace App\Services;

class SessionManager
{
    /**
     * Démarre une session sécurisée.
     */
    public function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (headers_sent()) {
            throw new \RuntimeException(
                "Impossible de démarrer la session : les en-têtes sont déjà envoyés."
            );
        }

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        session_start();
    }

    /**
     * Enregistre l'utilisateur connecté.
     */
    public function login(array $user): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            $this->start();
        }

        if (
            !isset($user['id'], $user['email'], $user['role'])
            || !in_array($user['role'], ['user', 'technician', 'admin'], true)
        ) {
            throw new \InvalidArgumentException(
                "Informations utilisateur invalides."
            );
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'firstname' => $user['firstname'] ?? '',
            'lastname' => $user['lastname'] ?? '',
            'email' => $user['email'],
            'role' => $user['role']
        ];
    }

    /**
     * Récupère l'utilisateur connecté.
     */
    public function getUser(): ?array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
             return null;
        }

        return $_SESSION['user'] ?? null;
    }

    /**
     * Vérifie si un utilisateur est connecté.
     */
    public function isAuthenticated(): bool
    {
        return $this->getUser() !== null;
    }

    /**
     * Déconnecte l'utilisateur.
     */
    public function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            $this->start();
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax'
                ]
            );
        }

        session_destroy();
    }
}
