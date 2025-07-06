<?php

use PHPUnit\Framework\TestCase;
use Alimama\Models\ShippingEntity;

class ShippingEntityTest extends TestCase
{
    /**
     * Test initialization with all fields set.
     */
    public function testInitializationWithValidData()
    {
        $data = [
            'address_id' => '101',
            'user_id' => '5',
            'address' => '123 Street Name',
            'unit_number' => '#05-123',
            'postal_code' => '123456',
            'address_name' => 'Home'
        ];

        $shipping = new ShippingEntity($data);

        $this->assertSame(101, $shipping->getAddressId());
        $this->assertSame(5, $shipping->getUserId());
        $this->assertSame('123 Street Name', $shipping->getAddress());
        $this->assertSame('#05-123', $shipping->getUnitNumber());
        $this->assertSame('123456', $shipping->getPostalCode());
        $this->assertSame('Home', $shipping->getAddressName());
    }

    /**
     * Test default values when no data is passed.
     */
    public function testDefaultsWhenDataIsMissing()
    {
        $shipping = new ShippingEntity([]);

        $this->assertSame(0, $shipping->getAddressId());
        $this->assertSame(0, $shipping->getUserId());
        $this->assertSame('', $shipping->getAddress());
        $this->assertSame('', $shipping->getUnitNumber());
        $this->assertSame('', $shipping->getPostalCode());
        $this->assertSame('', $shipping->getAddressName());
    }

    /**
     * Test partial input — some fields missing.
     */
    public function testPartialInput()
    {
        $data = [
            'address_id' => 22,
            'address' => '456 Another Road',
            'postal_code' => '654321'
        ];

        $shipping = new ShippingEntity($data);

        $this->assertSame(22, $shipping->getAddressId());
        $this->assertSame(0, $shipping->getUserId());
        $this->assertSame('456 Another Road', $shipping->getAddress());
        $this->assertSame('', $shipping->getUnitNumber());
        $this->assertSame('654321', $shipping->getPostalCode());
        $this->assertSame('', $shipping->getAddressName());
    }

    /**
     * Test setters after object creation.
     */
    public function testSettersWorkCorrectly()
    {
        $shipping = new ShippingEntity([]);

        $shipping->setAddressId(999);
        $shipping->setUserId(777);
        $shipping->setAddress('789 Example Blvd');
        $shipping->setUnitNumber('#01-777');
        $shipping->setPostalCode('777000');
        $shipping->setAddressName('Office');

        $this->assertSame(999, $shipping->getAddressId());
        $this->assertSame(777, $shipping->getUserId());
        $this->assertSame('789 Example Blvd', $shipping->getAddress());
        $this->assertSame('#01-777', $shipping->getUnitNumber());
        $this->assertSame('777000', $shipping->getPostalCode());
        $this->assertSame('Office', $shipping->getAddressName());
    }

    /**
     * Test mixed input types (e.g. strings and integers).
     */
    public function testMixedTypes()
    {
        $shipping = new ShippingEntity([
            'address_id' => '111',
            'user_id' => 888,
            'postal_code' => 987654
        ]);

        $this->assertSame(111, $shipping->getAddressId());
        $this->assertSame(888, $shipping->getUserId());
        $this->assertSame('987654', $shipping->getPostalCode()); // casted to string internally
    }

    /**
     * Test with empty strings.
     */
    public function testEmptyStrings()
    {
        $shipping = new ShippingEntity([
            'address' => '',
            'unit_number' => '',
            'postal_code' => '',
            'address_name' => ''
        ]);

        $this->assertSame('', $shipping->getAddress());
        $this->assertSame('', $shipping->getUnitNumber());
        $this->assertSame('', $shipping->getPostalCode());
        $this->assertSame('', $shipping->getAddressName());
    }

    /**
     * Test edge case with long address and unit number.
     */
    public function testLongValues()
    {
        $longAddress = str_repeat('LongStreet ', 10);
        $longUnit = str_repeat('#99-', 10);

        $shipping = new ShippingEntity([
            'address' => $longAddress,
            'unit_number' => $longUnit
        ]);

        $this->assertSame($longAddress, $shipping->getAddress());
        $this->assertSame($longUnit, $shipping->getUnitNumber());
    }
}
