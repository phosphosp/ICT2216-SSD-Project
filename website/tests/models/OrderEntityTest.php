<?php

use PHPUnit\Framework\TestCase;
use Alimama\Models\OrderEntity;

class OrderEntityTest extends TestCase
{
    /**
     * Test that all fields are correctly mapped and cast when valid data is provided.
     */
    public function testInitializationWithValidData()
    {
        $data = [
            'order_id' => '1001',
            'user_id' => '42',
            'order_total' => '199.95',
            'created_at' => '2025-07-06 13:45:00',
            'order_status' => 'Shipped',
            'user_name' => 'Alice'
        ];

        $order = new OrderEntity($data);

        $this->assertSame(1001, $order->getOrderId());
        $this->assertSame(42, $order->getUserId());
        $this->assertSame(199.95, $order->getTotalAmount());
        $this->assertSame('2025-07-06 13:45:00', $order->getOrderDate());
        $this->assertSame('Shipped', $order->getStatus());
        $this->assertSame('Alice', $order->getUserName());
    }

    /**
     * Test that default values are assigned when data is missing.
     */
    public function testDefaultsWhenDataIsMissing()
    {
        $order = new OrderEntity([]);

        $this->assertSame(0, $order->getOrderId());
        $this->assertSame(0, $order->getUserId());
        $this->assertSame(0.0, $order->getTotalAmount());
        $this->assertSame('', $order->getOrderDate());
        $this->assertSame('', $order->getStatus());
        $this->assertSame('', $order->getUserName());
    }

    /**
     * Test mixed-type inputs (some strings, some numbers).
     */
    public function testHandlesMixedInputTypes()
    {
        $data = [
            'order_id' => 555,
            'user_id' => '88',
            'order_total' => 349.90,
            'created_at' => '2025-01-01 09:00:00',
            'order_status' => 'Processing',
            'user_name' => 'Bob'
        ];

        $order = new OrderEntity($data);

        $this->assertSame(555, $order->getOrderId());
        $this->assertSame(88, $order->getUserId());
        $this->assertSame(349.90, $order->getTotalAmount());
        $this->assertSame('2025-01-01 09:00:00', $order->getOrderDate());
        $this->assertSame('Processing', $order->getStatus());
        $this->assertSame('Bob', $order->getUserName());
    }

    /**
     * Test that negative total amounts are preserved (no validation).
     */
    public function testNegativeTotalAmount()
    {
        $order = new OrderEntity([
            'order_total' => -25.00
        ]);

        $this->assertSame(-25.00, $order->getTotalAmount());
    }

    /**
     * Test handling of empty strings for all fields.
     */
    public function testEmptyStringInputs()
    {
        $order = new OrderEntity([
            'order_id' => '',
            'user_id' => '',
            'order_total' => '',
            'created_at' => '',
            'order_status' => '',
            'user_name' => ''
        ]);

        // All empty strings should cast to 0 or ''
        $this->assertSame(0, $order->getOrderId());
        $this->assertSame(0, $order->getUserId());
        $this->assertSame(0.0, $order->getTotalAmount());
        $this->assertSame('', $order->getOrderDate());
        $this->assertSame('', $order->getStatus());
        $this->assertSame('', $order->getUserName());
    }

    /**
     * Test large numeric values for order total and ID.
     */
    public function testLargeValues()
    {
        $data = [
            'order_id' => '999999999',
            'user_id' => '123456789',
            'order_total' => '1000000.99',
            'created_at' => '2025-12-31 23:59:59',
            'order_status' => 'Delivered',
            'user_name' => 'MegaUser'
        ];

        $order = new OrderEntity($data);

        $this->assertSame(999999999, $order->getOrderId());
        $this->assertSame(123456789, $order->getUserId());
        $this->assertSame(1000000.99, $order->getTotalAmount());
        $this->assertSame('2025-12-31 23:59:59', $order->getOrderDate());
        $this->assertSame('Delivered', $order->getStatus());
        $this->assertSame('MegaUser', $order->getUserName());
    }

    /**
     * Test partial data input (only some fields present).
     */
    public function testPartialInputData()
    {
        $order = new OrderEntity([
            'order_id' => 321,
            'order_total' => 150.00
        ]);

        $this->assertSame(321, $order->getOrderId());
        $this->assertSame(0, $order->getUserId()); // default
        $this->assertSame(150.00, $order->getTotalAmount());
        $this->assertSame('', $order->getOrderDate()); // default
        $this->assertSame('', $order->getStatus());    // default
        $this->assertSame('', $order->getUserName());  // default
    }
}
