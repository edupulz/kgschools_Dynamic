<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $instance = null;

    private function __construct()
    {
    }

    /**
     * Return a shared PDO instance with prepared statement emulation disabled.
     */
    public static function connection(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $host = (string) config('db.host', '127.0.0.1');
        $port = (int) config('db.port', 3306);
        $database = (string) config('db.database', 'kg_schools');
        $username = (string) config('db.username', 'root');
        $password = (string) config('db.password', '');
        $charset = (string) config('db.charset', 'utf8mb4');

        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $database, $charset);

        try {
            self::$instance = new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_STRINGIFY_FETCHES => false,
            ]);
        } catch (PDOException $e) {
            log_error('Database connection failed', ['error' => $e->getMessage()]);
            throw $e;
        }

        return self::$instance;
    }

    /**
     * Connect to the MySQL server without selecting a database (used by migrate.php).
     */
    public static function serverConnection(): PDO
    {
        $host = (string) config('db.host', '127.0.0.1');
        $port = (int) config('db.port', 3306);
        $username = (string) config('db.username', 'root');
        $password = (string) config('db.password', '');
        $charset = (string) config('db.charset', 'utf8mb4');

        $dsn = sprintf('mysql:host=%s;port=%d;charset=%s', $host, $port, $charset);

        return new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
