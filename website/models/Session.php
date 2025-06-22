<?php
namespace Alimama\Models;

class Session {
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function isLoggedIn() {
        return $_SESSION['loggedin'] ?? false;
    }
}
?>