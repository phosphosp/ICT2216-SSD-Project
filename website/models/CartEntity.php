<?php
namespace Alimama\Models;

class CartEntity {
    private int $cart_id;
    private int $user_id;
    private int $product_id;
    private int $product_quantity;
    private string $product_name;
    private float $product_price;

    public function __construct(array $data) {
        $this->cart_id = (int)($data['cart_id'] ?? 0);
        $this->user_id = (int)($data['user_id'] ?? 0);
        $this->product_id = (int)($data['product_id'] ?? 0);
        $this->product_quantity = (int)($data['product_quantity'] ?? 0);
        $this->product_name = $data['product_name'] ?? '';
        $this->product_price = (float)($data['product_price'] ?? 0.0);
    }

    // Getters
    public function getCartId(): int {
        return $this->cart_id;
    }

    public function getUserId(): int {
        return $this->user_id;
    }

    public function getProductId(): int {
        return $this->product_id;
    }

    public function getProductQuantity(): int {
        return $this->product_quantity;
    }

    public function getProductName(): string {
        return $this->product_name;
    }

    public function getProductPrice(): string {
        return $this->product_price;
    }
}
?>