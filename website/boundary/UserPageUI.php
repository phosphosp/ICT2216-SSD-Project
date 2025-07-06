<?php
namespace Alimama\Boundary;


class UserPageUI extends BaseUI
{
    /** Registration form */
    public static function showRegisterForm(): void
    {
        include __DIR__ . '/../views/register.php';
    }

    /** Login form */
    public static function showLoginForm(): void
    {
        include __DIR__ . '/../views/login.php';
    }

    public static function displayUserInfo($user, array $shippingEntities, $clientSecret, $customerId, $paymentEntities): void {
        include __DIR__ . '/../views/userpage.php';
    }
}