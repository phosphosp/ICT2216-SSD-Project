<?php
namespace Alimama\Models;

class OrderEntity {
    private int $order_id;
    private int $user_id;
    private float $total_amount;
    private string $order_date; // This will now map to 'created_at' from DB
    private string $status;
    private string $user_name; // To display who placed the order

    public function __construct(array $data) {
        $this->order_id = (int) ($data['order_id'] ?? 0);
        $this->user_id = (int) ($data['user_id'] ?? 0);
        // Corrected: Map 'order_total' from DB to 'total_amount' property
        $this->total_amount = (float) ($data['order_total'] ?? 0.0);
        // Corrected: Map 'created_at' from DB to 'order_date' property
        $this->order_date = $data['created_at'] ?? '';
        // Corrected: Map 'order_status' from DB to 'status' property
        $this->status = $data['order_status'] ?? '';
        $this->user_name = $data['user_name'] ?? '';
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
}