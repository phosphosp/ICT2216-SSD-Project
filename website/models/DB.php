<?php
namespace Alimama\Models;

class DB {
    private static $connection = null;

    public static function getConnection() {
        if (self::$connection === null) {
            $env = parse_ini_file('/var/www/.env');
            $host = $env['MYSQL_HOST'] ?? 'db';
            $user = $env['MYSQL_USER'] ?? 'root';
            $pass = $env['MYSQL_ROOT_PASSWORD'] ?? 'root';
            $db   = $env['MYSQL_DATABASE'] ?? 'ict2216db';

            self::$connection = new \mysqli($host, $user, $pass, $db);

            if (self::$connection->connect_error) {
                die("Database connection failed: " . self::$connection->connect_error);
            }
        }

        return self::$connection;
    }
}
?>