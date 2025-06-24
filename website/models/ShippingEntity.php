<?php
namespace Alimama\Models;

class ShippingEntity {
    private int $address_id;
    private int $user_id;
    private string $address;
    private string $unit_number;
    private string $postal_code;
    private string $address_name;

    public function __construct(array $data) {
        $this->address_id = (int) ($data['address_id'] ?? 0);
        $this->user_id = (int) ($data['user_id'] ?? 0);
        $this->address = $data['address'] ?? '';
        $this->unit_number = $data['unit_number'] ?? '';
        $this->postal_code = $data['postal_code'] ?? '';
        $this->address_name = $data['address_name'] ?? '';
    }

    // Getters
    public function getAddressId(): int {
        return $this->address_id;
    }

    public function getUserId(): int {
        return $this->user_id;
    }

    public function getAddress(): string {
        return $this->address;
    }

    public function getUnitNumber(): string {
        return $this->unit_number;
    }

    public function getPostalCode(): string {
        return $this->postal_code;
    }

    public function getAddressName(): string {
        return $this->address_name;
    }

    // Setters
    public function setAddressId(int $address_id): void {
        $this->address_id = $address_id;
    }

    public function setUserId(int $user_id): void {
        $this->user_id = $user_id;
    }

    public function setAddress(string $address): void {
        $this->address = $address;
    }

    public function setUnitNumber(string $unit_number): void {
        $this->unit_number = $unit_number;
    }

    public function setPostalCode(string $postal_code): void {
        $this->postal_code = $postal_code;
    }

    public function setAddressName(string $address_name): void {
        $this->address_name = $address_name;
    }
}
