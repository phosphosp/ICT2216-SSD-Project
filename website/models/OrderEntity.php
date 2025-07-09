<?php
namespace Alimama\Models;

class OrderEntity {
    private int $order_id;
    private int $user_id;
    private float $total_amount;
    private string $order_date;
    private string $status;
    private string $user_name;

    private int $address_id;
    private int $card_id;

    public function __construct(array $data) {
        $this->order_id = (int) ($data['order_id'] ?? 0);
        $this->user_id = (int) ($data['user_id'] ?? 0);
        $this->total_amount = (float) ($data['order_total'] ?? 0.0);
        $this->order_date = $data['created_at'] ?? '';
        $this->status = $data['order_status'] ?? '';
        $this->user_name = $data['user_name'] ?? '';
        $this->address_id = (int) ($data['address_id'] ?? 0);
        $this->card_id = (int) ($data['card_id'] ?? 0);
    }

    // Getters
    public function getOrderId(): int {
        return $this->order_id;
    }

    public function getUserId(): int {
        return $this->user_id;
    }

    public function getTotalAmount(): float {
        return $this->total_amount;
    }

    public function getOrderDate(): string {
        return $this->order_date;
    }

    public function getStatus(): string {
        return $this->status;
    }

    public function getUserName(): string {
        return $this->user_name;
    }

    public function getAddressId(): int {
        return $this->address_id;
    }

    public function getCardId(): int {
        return $this->card_id;
    }
}