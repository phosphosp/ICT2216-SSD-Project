<?php

use PHPUnit\Framework\TestCase;
use Alimama\Models\OrderItemEntity;

class OrderItemEntityTest extends TestCase
{
    /**
     * Test full initialization with valid and correctly mapped data.
     */
    public function testInitializationWithValidData()
    {
        $data = [
            'order_item_id' => '201',
            'order_id' => '1001',
            'product_id' => '501',
            'product_name' => 'Wireless Mouse',
            'product_quantity' => '2',
            'product_price' => '25.99'
        ];

        $item = new OrderItemEntity($data);

        $this->assertSame(201, $item->getOrderItemId());
        $this->assertSame(1001, $item->getOrderId());
        $this->assertSame(501, $item->getProductId());
        $this->assertSame('Wireless Mouse', $item->getProductName());
        $this->assertSame(2, $item->getQuantity());
        $this->assertSame(25.99, $item->getPriceAtPurchase());
    }

    /**
     * Test default values when no data is passed.
     */
    public function testDefaultsWhenDataIsMissing()
    {
        $item = new OrderItemEntity([]);

        $this->assertSame(0, $item->getOrderItemId());
        $this->assertSame(0, $item->getOrderId());
        $this->assertSame(0, $item->getProductId());
        $this->assertSame('', $item->getProductName());
        $this->assertSame(0, $item->getQuantity());
        $this->assertSame(0.0, $item->getPriceAtPurchase());
    }

    /**
     * Test correct casting of numeric string inputs to int/float.
     */
    public function testMixedTypeInputs()
    {
        $data = [
            'order_item_id' => 123,
            'order_id' => '2002',
            'product_id' => '999',
            'product_name' => 'Gaming Keyboard',
            'product_quantity' => 1,
            'product_price' => '59.50'
        ];

        $item = new OrderItemEntity($data);

        $this->assertSame(123, $item->getOrderItemId());
        $this->assertSame(2002, $item->getOrderId());
        $this->assertSame(999, $item->getProductId());
        $this->assertSame('Gaming Keyboard', $item->getProductName());
        $this->assertSame(1, $item->getQuantity());
        $this->assertSame(59.50, $item->getPriceAtPurchase());
    }

    /**
     * Test that empty strings are cast to default values.
     */
    public function testEmptyStringInputs()
    {
        $data = [
            'order_item_id' => '',
            'order_id' => '',
            'product_id' => '',
            'product_name' => '',
            'product_quantity' => '',
            'product_price' => ''
        ];

        $item = new OrderItemEntity($data);

        $this->assertSame(0, $item->getOrderItemId());
        $this->assertSame(0, $item->getOrderId());
        $this->assertSame(0, $item->getProductId());
        $this->assertSame('', $item->getProductName());
        $this->assertSame(0, $item->getQuantity());
        $this->assertSame(0.0, $item->getPriceAtPurchase());
    }

    /**
     * Test that negative price is accepted (no validation).
     */
    public function testNegativePriceAccepted()
    {
        $item = new OrderItemEntity([
            'product_price' => -19.99
        ]);

        $this->assertSame(-19.99, $item->getPriceAtPurchase());
    }

    /**
     * Test zero quantity edge case.
     */
    public function testZeroQuantity()
    {
        $item = new OrderItemEntity([
            'product_quantity' => '0'
        ]);

        $this->assertSame(0, $item->getQuantity());
    }

    /**
     * Test partial data (some fields missing).
     */
    public function testPartialDataInput()
    {
        $item = new OrderItemEntity([
            'order_item_id' => 999,
            'product_price' => 10.75
        ]);

        $this->assertSame(999, $item->getOrderItemId());
        $this->assertSame(0, $item->getOrderId());
        $this->assertSame(0, $item->getProductId());
        $this->assertSame('', $item->getProductName());
        $this->assertSame(0, $item->getQuantity());
        $this->assertSame(10.75, $item->getPriceAtPurchase());
    }
}
