<?php
// A namespace is like a surname for our classes, to avoid name clashes.
namespace App;

use PDO;

// This class has one job: connecting to the database.
class Database
{
    public static function connect(array $config): PDO
    {
        // The DSN tells PDO where the database is.
        $dsn = "mysql:host={$config['host']};port={$config['port']};"
             . "dbname={$config['name']};charset=utf8mb4";

        return new PDO($dsn, $config['user'], $config['password'], [
            // Report problems as errors instead of failing silently.
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            // Return each row with column names as keys.
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}