<?php
namespace Alimama\Models;

class DB {
    private static $connection = null;

    public static function getConnection() {
        if (self::$connection === null) {
            $envType = getenv('APP_ENV') ?: 'production';  // default to production

            if ($envType === 'ci') {
                $user = getenv('MYSQL_USER') ?: 'root';
                $pass = getenv('MYSQL_ROOT_PASSWORD') ?: 'root';
            } else {
                $user = getenv('MYSQL_USER') ?: 'root';
                $pass = getenv('MYSQL_PASSWORD') ?: 'password';
            }

            $host = getenv('MYSQL_HOST') ?: '127.0.0.1';
            $db = getenv('MYSQL_DATABASE') ?: 'ict2216db';

            self::$connection = new \mysqli($host, $user, $pass, $db);

            if (self::$connection->connect_error) {
                die("Database connection failed: " . self::$connection->connect_error);
            }
        }

        return self::$connection;
    }
}
?>