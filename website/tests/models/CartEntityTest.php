<?php

use PHPUnit\Framework\TestCase;
use Alimama\Models\CartEntity;

class CartEntityTest extends TestCase
{
    public function testEntityInitializationWithValidData()
    {
        $data = [
            'cart_id' => '1',
            'user_id' => '42',
            'product_id' => '99',
            'product_quantity' => '3',
            'product_name' => 'Test Product',
            'product_price' => '12.50'
        ];

        $cart = new CartEntity($data);

        $this->assertSame(1, $cart->getCartId());
        $this->assertSame(42, $cart->getUserId());
        $this->assertSame(99, $cart->getProductId());
        $this->assertSame(3, $cart->getProductQuantity());
        $this->assertSame('Test Product', $cart->getProductName());
        $this->assertSame(12.5, $cart->getProductPrice()); // Expect float
    }

    public function testEntityDefaultsWhenDataIsMissing()
    {
        $cart = new CartEntity([]);

        $this->assertSame(0, $cart->getCartId());
        $this->assertSame(0, $cart->getUserId());
        $this->assertSame(0, $cart->getProductId());
        $this->assertSame(0, $cart->getProductQuantity());
        $this->assertSame('', $cart->getProductName());
        $this->assertSame(0.0, $cart->getProductPrice()); // Expect float
    }

    public function testProductPriceCastsCorrectlyFromString()
    {
        $cart = new CartEntity([
            'product_price' => '99.99'
        ]);

        $this->assertSame(99.99, $cart->getProductPrice()); // Expect float
    }

    public function testProductQuantityHandlesZeroCorrectly()
    {
        $cart = new CartEntity([
            'product_quantity' => '0'
        ]);

        $this->assertSame(0, $cart->getProductQuantity());
    }

    public function testEntityHandlesMixedTypesGracefully()
    {
        $data = [
            'cart_id' => 123,
            'user_id' => '42',
            'product_id' => 99,
            'product_quantity' => '5',
            'product_name' => 'Mixed Product',
            'product_price' => 15.75
        ];

        $cart = new CartEntity($data);

        $this->assertSame(123, $cart->getCartId());
        $this->assertSame(42, $cart->getUserId());
        $this->assertSame(99, $cart->getProductId());
        $this->assertSame(5, $cart->getProductQuantity());
        $this->assertSame('Mixed Product', $cart->getProductName());
        $this->assertSame(15.75, $cart->getProductPrice()); // Expect float
    }
}
