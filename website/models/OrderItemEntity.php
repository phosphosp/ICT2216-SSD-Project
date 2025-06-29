<?php
namespace Alimama\Models;

class OrderItemEntity {
    private int $order_item_id;
    private int $order_id;
    private int $product_id;
    private string $product_name;
    private int $quantity;
    private float $price_at_purchase;

    public function __construct(array $data) {
        $this->order_item_id = (int) ($data['order_item_id'] ?? 0);
        $this->order_id = (int) ($data['order_id'] ?? 0);
        $this->product_id = (int) ($data['product_id'] ?? 0);
        $this->product_name = $data['product_name'] ?? '';
        // Corrected mapping: Use 'product_quantity' from DB to populate 'quantity' property
        $this->quantity = (int) ($data['product_quantity'] ?? 0);
        // Corrected mapping: Use 'product_price' from DB to populate 'price_at_purchase' property
        $this->price_at_purchase = (float) ($data['product_price'] ?? 0.0);
    }

    // Getters
    public function getOrderItemId(): int {
        return $this->order_item_id;
    }

    public function getOrderId(): int {
        return $this->order_id;
    }

    public function getProductId(): int {
        return $this->product_id;
    }

    public function getProductName(): string {
        return $this->product_name;
    }

    public function getQuantity(): int {
        return $this->quantity;
    }

    public function getPriceAtPurchase(): float {
        return $this->price_at_purchase;
    }
}