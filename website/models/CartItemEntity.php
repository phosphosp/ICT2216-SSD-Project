<?php
namespace Alimama\Models;

class CartItemEntity {
    private int $product_id;
    private string $product_name;
    private float $product_price;
    private int $product_quantity; // Changed from 'quantity' to 'product_quantity' for clarity based on DB schema

    public function __construct(array $data) {
        $this->product_id = (int) ($data['product_id'] ?? 0);
        $this->product_name = $data['product_name'] ?? '';
        $this->product_price = (float) ($data['product_price'] ?? 0.0);
        $this->product_quantity = (int) ($data['product_quantity'] ?? 0);
    }

    public function getProductId(): int {
        return $this->product_id;
    }

    public function getProductName(): string {
        return $this->product_name;
    }

    public function getProductPrice(): float {
        return $this->product_price;
    }

    public function getProductQuantity(): int {
        return $this->product_quantity;
    }
}