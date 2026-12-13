<?php
/**
 * Singleton design pattern: only ONE database connection exists in the whole application.
 * Everyone gets it with Database::getInstance()->getConnection().
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    // private constructor: nobody can write "new Database()" from outside
    private function __construct()
    {
        $c = require __DIR__ . '/../config/config.php';
        $dsn = "mysql:host={$c['db_host']};port={$c['db_port']};dbname={$c['db_name']};charset=utf8mb4";
        $this->connection = new PDO($dsn, $c['db_user'], $c['db_pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,   // real prepared statements
        ]);
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
