<?php

namespace App\Database;

use PDO;
use PDOException;
use RuntimeException;
use Dotenv\Dotenv;

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
{
    if (self::$connection === null) {

        // Charger les variables du fichier .env
        $dotenv = Dotenv::createImmutable(dirname(__DIR__, 2));
        $dotenv->safeLoad();

        // Récupérer les variables de configuration
        $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
        $port = $_ENV['DB_PORT'] ?? '3306';
        $name = $_ENV['DB_NAME'] ?? 'helpdesk';
        $user = $_ENV['DB_USER'] ?? 'helpdesk_user';
        $password = $_ENV['DB_PASSWORD'] ?? '';

        $dsn = "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4";

        // Le reste de ton code reste inchangé

            try {
                self::$connection = new PDO(
                    $dsn,
                    $user,
                    $password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } catch (PDOException $exception) {
                error_log($exception->getMessage());

                throw new RuntimeException(
                    'Connexion à la base de données impossible.'
                );
            }
        }

        return self::$connection;
    }
}
