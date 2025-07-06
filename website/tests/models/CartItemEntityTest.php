<?php

use PHPUnit\Framework\TestCase;
use Alimama\Models\CartItemEntity;

class CartItemEntityTest extends TestCase
{
    /**
     * Test entity initialization with fully valid data
     */
    public function testInitializationWithValidData()
    {
        $data = [
            'product_id' => '101',
            'product_name' => 'Cool Hat',
            'product_price' => '19.99',
            'product_quantity' => '2'
        ];

        $item = new CartItemEntity($data);

        $this->assertSame(101, $item->getProductId());
        $this->assertSame('Cool Hat', $item->getProductName());
        $this->assertSame(19.99, $item->getProductPrice());
        $this->assertSame(2, $item->getProductQuantity());
    }

    /**
     * Test entity when all fields are missing (defaults apply)
     */
    public function testDefaultsWhenDataIsMissing()
    {
        $item = new CartItemEntity([]);

        $this->assertSame(0, $item->getProductId());
        $this->assertSame('', $item->getProductName());
        $this->assertSame(0.0, $item->getProductPrice());
        $this->assertSame(0, $item->getProductQuantity());
    }

    /**
     * Test that float price is preserved when passed directly
     */
    public function testProductPriceWithFloatInput()
    {
        $item = new CartItemEntity([
            'product_price' => 45.75
        ]);

        $this->assertSame(45.75, $item->getProductPrice());
    }

    /**
     * Test that zero quantity is handled correctly (not treated as false)
     */
    public function testZeroQuantityHandledProperly()
    {
        $item = new CartItemEntity([
            'product_quantity' => '0'
        ]);

        $this->assertSame(0, $item->getProductQuantity());
    }

    /**
     * Test with a mix of numeric and string inputs
     */
    public function testHandlesMixedTypeInputs()
    {
        $data = [
            'product_id' => 202,
            'product_name' => 'Sneakers',
            'product_price' => '75.50',
            'product_quantity' => 3
        ];

        $item = new CartItemEntity($data);

        $this->assertSame(202, $item->getProductId());
        $this->assertSame('Sneakers', $item->getProductName());
        $this->assertSame(75.5, $item->getProductPrice());
        $this->assertSame(3, $item->getProductQuantity());
    }

    /**
     * Test that negative prices are stored as-is (no validation logic)
     */
    public function testNegativePriceAccepted()
    {
        $item = new CartItemEntity([
            'product_price' => -5.99
        ]);

        $this->assertSame(-5.99, $item->getProductPrice());
    }

    /**
     * Test empty string inputs where applicable
     */
    public function testEmptyStringInputs()
    {
        $data = [
            'product_id' => '',
            'product_name' => '',
            'product_price' => '',
            'product_quantity' => ''
        ];

        $item = new CartItemEntity($data);

        // Empty strings cast to 0 or ''
        $this->assertSame(0, $item->getProductId());
        $this->assertSame('', $item->getProductName());
        $this->assertSame(0.0, $item->getProductPrice());
        $this->assertSame(0, $item->getProductQuantity());
    }
}
