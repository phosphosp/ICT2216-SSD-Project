<?php
namespace Alimama\Models;

class Session {
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function isLoggedIn() {
        return $_SESSION['logged_in'] ?? false;
    }

    public static function set(string $key, $value): void {
        self::start(); // ensures session is active
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, $default = null) {
        self::start(); // ensures session is active
        return $_SESSION[$key] ?? $default;
    }

    public static function destroy(): void {
        if (session_status() !== PHP_SESSION_NONE) {
            session_destroy();
        }
    }
}
?>