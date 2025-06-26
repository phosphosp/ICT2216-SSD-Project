<?php
namespace Alimama\Models;

class ReviewEntity {
    private int $review_id;
    private int $user_id;
    private int $product_id;
    private string $review;
    private string $created_at;
    private string $updated_at;
    private string $user_name;

    public function __construct(array $data) {
        $this->review_id = (int) ($data['review_id'] ?? 0);
        $this->user_id = (int) ($data['user_id'] ?? 0);
        $this->product_id = (int) ($data['product_id'] ?? 0);
        $this->review = $data['review'] ?? '';
        $this->created_at = $data['created_at'] ?? '';
        $this->updated_at = $data['updated_at'] ?? '';
        $this->user_name = $data['user_name'] ?? '';
    }

    // Getters
    public function getReviewId(): int {
        return $this->review_id;
    }

    public function getUserId(): int {
        return $this->user_id;
    }

    public function getProductId(): int {
        return $this->product_id;
    }

    public function getReview(): string {
        return $this->review;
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