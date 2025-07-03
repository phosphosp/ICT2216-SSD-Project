<?php
namespace Alimama\Models;

class Session {
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            // secure session cookie settings
            session_set_cookie_params([
                'lifetime' => 86400, // equivalent to 1 day
                'path' => '/',
                'domain' => '', // default to current domain
                'secure' => isset($_SERVER['HTTPS']), // HTTPS only
                'httponly' => true, // JS cannot access
                'samesite' => 'Lax' // helps protect against CSRF
            ]);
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
            // clear session data
            $_SESSION = [];

            // remove session cookie
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(), // session name
                    '', // cookie value
                    time() - 3600, // expire 1 hour in the past to force deletion
                    $params["path"],
                    $params["domain"], 
                    $params["secure"], 
                    $params["httponly"]
                );
            }

            session_destroy();
        }
    }
}
?>