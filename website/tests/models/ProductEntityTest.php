<?php

use PHPUnit\Framework\TestCase;
use Alimama\Models\ProductEntity;

class ProductEntityTest extends TestCase
{
    /**
     * Test full valid data mapping and type casting.
     */
    public function testInitializationWithValidData()
    {
        $data = [
            'product_id' => '10',
            'user_id' => '5',
            'product_name' => 'Bluetooth Speaker',
            'product_pic' => 'images/speaker.jpg',
            'product_description' => 'Portable wireless speaker',
            'product_price' => '49.99',
            'product_inventory' => '100',
            'created_at' => '2025-07-06 14:00:00',
            'updated_at' => '2025-07-06 14:30:00',
            'user_name' => 'JohnDoe'
        ];

        $product = new ProductEntity($data);

        $this->assertSame(10, $product->getProductId());
        $this->assertSame(5, $product->getUserId());
        $this->assertSame('Bluetooth Speaker', $product->getProductName());
        $this->assertSame('images/speaker.jpg', $product->getProductPic());
        $this->assertSame('Portable wireless speaker', $product->getProductDescription());
        $this->assertSame(49.99, $product->getProductPrice());
        $this->assertSame(100, $product->getProductInventory());
        $this->assertSame('2025-07-06 14:00:00', $product->getCreatedAt());
        $this->assertSame('2025-07-06 14:30:00', $product->getUpdatedAt());
        $this->assertSame('JohnDoe', $product->getUsername());
    }

    /**
     * Test that all default values are applied correctly.
     */
    public function testDefaultsWhenDataIsMissing()
    {
        $product = new ProductEntity([]);

        $this->assertSame(0, $product->getProductId());
        $this->assertSame(0, $product->getUserId());
        $this->assertSame('', $product->getProductName());
        $this->assertSame('', $product->getProductPic());
        $this->assertSame('', $product->getProductDescription());
        $this->assertSame(0.0, $product->getProductPrice());
        $this->assertSame(0, $product->getProductInventory());
        $this->assertSame('', $product->getCreatedAt());
        $this->assertSame('', $product->getUpdatedAt());
        $this->assertSame('', $product->getUsername());
    }

    /**
     * Test mixed types (int, string, float).
     */
    public function testHandlesMixedTypes()
    {
        $data = [
            'product_id' => 50,
            'user_id' => '20',
            'product_price' => 25.5,
            'product_inventory' => '75',
            'product_name' => 'Keyboard'
        ];

        $product = new ProductEntity($data);

        $this->assertSame(50, $product->getProductId());
        $this->assertSame(20, $product->getUserId());
        $this->assertSame('Keyboard', $product->getProductName());
        $this->assertSame(25.5, $product->getProductPrice());
        $this->assertSame(75, $product->getProductInventory());
    }

    /**
     * Test handling of empty strings.
     */
    public function testEmptyStrings()
    {
        $data = [
            'product_name' => '',
            'product_pic' => '',
            'product_description' => '',
            'created_at' => '',
            'updated_at' => '',
            'user_name' => ''
        ];

        $product = new ProductEntity($data);

        $this->assertSame('', $product->getProductName());
        $this->assertSame('', $product->getProductPic());
        $this->assertSame('', $product->getProductDescription());
        $this->assertSame('', $product->getCreatedAt());
        $this->assertSame('', $product->getUpdatedAt());
        $this->assertSame('', $product->getUsername());
    }

    /**
     * Test edge case with large values.
     */
    public function testLargeValues()
    {
        $data = [
            'product_id' => 999999,
            'user_id' => 888888,
            'product_price' => 123456.78,
            'product_inventory' => 1000000
        ];

        $product = new ProductEntity($data);

        $this->assertSame(999999, $product->getProductId());
        $this->assertSame(888888, $product->getUserId());
        $this->assertSame(123456.78, $product->getProductPrice());
        $this->assertSame(1000000, $product->getProductInventory());
    }

    /**
     * Test partial data input (some fields missing).
     */
    public function testPartialInput()
    {
        $product = new ProductEntity([
            'product_id' => 15,
            'product_price' => 9.99,
            'user_name' => 'Tester'
        ]);

        $this->assertSame(15, $product->getProductId());
        $this->assertSame(0, $product->getUserId());
        $this->assertSame(9.99, $product->getProductPrice());
        $this->assertSame('Tester', $product->getUsername());
    }
}
