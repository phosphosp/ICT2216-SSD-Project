<?php
namespace Alimama\Models;

class PaymentEntity {
    private int $card_id;
    private int $user_id;
    private string $card_type;
    private string $card_name;
    private string $card_number;
    private string $card_expiry;

    public function __construct(array $data) {
        $this->card_id = (int)($data['card_id'] ?? 0);
        $this->user_id = (int)($data['user_id'] ?? 0);
        $this->card_type = $data['card_type'] ?? '';
        $this->card_name = $data['card_name'] ?? '';
        $this->card_number = $data['card_number'] ?? '';
        $this->card_expiry = $data['card_expiry'] ?? '';
    }

    // Getters
    public function getCardId(): int {
        return $this->card_id;
    }

    public function getUserId(): int {
        return $this->user_id;
    }

    public function getCardType(): string {
        return $this->card_type;
    }

    public function getCardName(): string {
        return $this->card_name;
    }

    public function getCardNumber(): string {
        return $this->card_number;
    }

    public function getCardExpiry(): string {
        return $this->card_expiry;
    }

    // Setters
    public function setCardId(int $card_id): void {
        $this->card_id = $card_id;
    }

    public function setUserId(int $user_id): void {
        $this->user_id = $user_id;
    }

    public function setCardType(string $card_type): void {
        $this->card_type = $card_type;
    }

    public function setCardName(string $card_name): void {
        $this->card_name = $card_name;
    }

    public function setCardNumber(string $card_number): void {
        $this->card_number = $card_number;
    }

    public function setCardExpiry(string $card_expiry): void {
        $this->card_expiry = $card_expiry;
    }
}


?>