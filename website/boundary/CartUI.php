<?php
namespace Alimama\Boundary;

class CartUI extends BaseUI {
    public static function viewCart($cartItems = [], $shippingEntities = [], $paymentEntities = []) {
        include __DIR__ . '/../views/cart.php';
    }
} 