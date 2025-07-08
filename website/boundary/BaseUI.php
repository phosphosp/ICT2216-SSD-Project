<?php
namespace Alimama\Boundary;

abstract class BaseUI {
    public static function showError($message, $code = 409) {
        http_response_code($code);
        echo $message;
    }

    public static function showSuccess($message = "OK") {
        http_response_code(200);
        echo $message;
    }

    public static function redirectTo($path) {
        header("Location: $path");
        exit;
    }

    public static function showUnauthorized() {
        self::showError("Unauthorized", 401);
    }

    public static function showBadRequest($msg = "Bad Request") {
        self::showError($msg, 400);
    }

    public static function showNotFound($msg = "Not Found") {
        self::showError($msg, 404);
    }
}
