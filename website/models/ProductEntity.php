<?php
namespace Alimama\Models;

class ProductEntity {
    private int $product_id;
    private int $user_id;
    private string $product_name;
    private string $product_pic;
    private string $product_description;
    private float $product_price;
    private int $product_inventory;
    private string $created_at;
    private string $updated_at;
    private string $user_name;

    public function __construct(array $data) {
        $this->product_id = (int) ($data['product_id'] ?? 0);
        $this->user_id = (int) ($data['user_id'] ?? 0);
        $this->product_name = $data['product_name'] ?? '';
        $this->product_pic = $data['product_pic'] ?? '';
        $this->product_description = $data['product_description'] ?? '';
        $this->product_price = (float) ($data['product_price'] ?? 0);
        $this->product_inventory = (int) ($data['product_inventory'] ?? 0);
        $this->created_at = $data['created_at'] ?? '';
        $this->updated_at = $data['updated_at'] ?? '';
        $this->user_name = $data['user_name'] ?? '';
    }

    // Getters
    public function getProductId(): int {
        return $this->product_id;
    }

    public function getUserId(): int {
        return $this->user_id;
    }

    public function getProductName(): string {
        return $this->product_name;
    }

    public function getProductPic(): string {
        return $this->product_pic;
    }

    public function getProductDescription(): string {
        return $this->product_description;
    }

    public function getProductPrice(): float {
        return $this->product_price;
    }

    public function getProductInventory(): int {
        return $this->product_inventory;
    }

    public function getCreatedAt(): string {
        return $this->created_at;
    }

    public function getUpdatedAt(): string {
        return $this->updated_at;
    }

    public function getUsername(): string {
        return $this->user_name;
    }
}