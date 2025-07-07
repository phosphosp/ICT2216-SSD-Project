<?php
namespace Alimama\Models;

class DB {
    private static $connection = null;

    public static function getConnection() {
        if (self::$connection === null) {
            $host = $_ENV['MYSQL_HOST'] ?? 'db';
            $user = $_ENV['MYSQL_USER'] ?? 'alimama_user';
            $pass = $_ENV['MYSQL_PASSWORD'] ?? '';
            $db   = $_ENV['MYSQL_DATABASE'] ?? 'ict2216db';

            self::$connection = new \mysqli($host, $user, $pass, $db);

            if (self::$connection->connect_error) {
                die("Database connection failed: " . self::$connection->connect_error);
            }
        }

        return self::$connection;
    }
}
?>