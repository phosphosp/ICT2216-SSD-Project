<?php

use PHPUnit\Framework\TestCase;
use Alimama\Models\ReviewEntity;

class ReviewEntityTest extends TestCase
{
    /**
     * Test full valid data mapping and type casting.
     */
    public function testInitializationWithValidData()
    {
        $data = [
            'review_id' => '10',
            'user_id' => '5',
            'product_id' => '42',
            'review' => 'This is a great product!',
            'created_at' => '2025-07-06 14:00:00',
            'updated_at' => '2025-07-06 14:30:00',
            'user_name' => 'Alice'
        ];

        $review = new ReviewEntity($data);

        $this->assertSame(10, $review->getReviewId());
        $this->assertSame(5, $review->getUserId());
        $this->assertSame(42, $review->getProductId());
        $this->assertSame('This is a great product!', $review->getReview());
        $this->assertSame('2025-07-06 14:00:00', $review->getCreatedAt());
        $this->assertSame('2025-07-06 14:30:00', $review->getUpdatedAt());
        $this->assertSame('Alice', $review->getUsername());
    }

    /**
     * Test that default values are used when data is missing.
     */
    public function testDefaultsWhenDataIsMissing()
    {
        $review = new ReviewEntity([]);

        $this->assertSame(0, $review->getReviewId());
        $this->assertSame(0, $review->getUserId());
        $this->assertSame(0, $review->getProductId());
        $this->assertSame('', $review->getReview());
        $this->assertSame('', $review->getCreatedAt());
        $this->assertSame('', $review->getUpdatedAt());
        $this->assertSame('', $review->getUsername());
    }

    /**
     * Test partial data is handled correctly.
     */
    public function testPartialInput()
    {
        $data = [
            'review_id' => 7,
            'review' => 'Decent',
            'user_name' => 'Bob'
        ];

        $review = new ReviewEntity($data);

        $this->assertSame(7, $review->getReviewId());
        $this->assertSame(0, $review->getUserId());
        $this->assertSame(0, $review->getProductId());
        $this->assertSame('Decent', $review->getReview());
        $this->assertSame('', $review->getCreatedAt());
        $this->assertSame('', $review->getUpdatedAt());
        $this->assertSame('Bob', $review->getUsername());
    }

    /**
     * Test mixed types (string IDs cast to int).
     */
    public function testMixedTypes()
    {
        $data = [
            'review_id' => '123',
            'user_id' => 456,
            'product_id' => '789',
            'review' => 'Solid quality.',
            'user_name' => 'Charlie'
        ];

        $review = new ReviewEntity($data);

        $this->assertSame(123, $review->getReviewId());
        $this->assertSame(456, $review->getUserId());
        $this->assertSame(789, $review->getProductId());
        $this->assertSame('Solid quality.', $review->getReview());
        $this->assertSame('Charlie', $review->getUsername());
    }

    /**
     * Test with empty string fields.
     */
    public function testEmptyStrings()
    {
        $data = [
            'review' => '',
            'created_at' => '',
            'updated_at' => '',
            'user_name' => ''
        ];

        $review = new ReviewEntity($data);

        $this->assertSame('', $review->getReview());
        $this->assertSame('', $review->getCreatedAt());
        $this->assertSame('', $review->getUpdatedAt());
        $this->assertSame('', $review->getUsername());
    }

    /**
     * Test with a very long review string.
     */
    public function testLongReviewText()
    {
        $longText = str_repeat('Great! ', 100); // 700+ characters

        $review = new ReviewEntity([
            'review' => $longText
        ]);

        $this->assertSame($longText, $review->getReview());
    }
}
