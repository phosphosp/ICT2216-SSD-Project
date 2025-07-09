<?php

use PHPUnit\Framework\TestCase;
use Alimama\Models\PaymentEntity;

class PaymentEntityTest extends TestCase
{
    /**
     * Test initialization with all valid values.
     */
    public function testInitializationWithValidData()
    {
        $data = [
            'card_id' => '101',
            'user_id' => '42',
            'card_type' => 'Visa',
            'card_name' => 'Alice Doe',
            'card_number' => '4111111111111111',
            'card_expiry' => '12/27'
        ];

        $payment = new PaymentEntity($data);

        $this->assertSame(101, $payment->getCardId());
        $this->assertSame(42, $payment->getUserId());
        $this->assertSame('Visa', $payment->getCardType());
        $this->assertSame('Alice Doe', $payment->getCardName());
        $this->assertSame('4111111111111111', $payment->getCardNumber());
        $this->assertSame('12/27', $payment->getCardExpiry());
    }

    /**
     * Test initialization when data is missing (defaults apply).
     */
    public function testDefaultsWhenDataIsMissing()
    {
        $payment = new PaymentEntity([]);

        $this->assertSame(0, $payment->getCardId());
        $this->assertSame(0, $payment->getUserId());
        $this->assertSame('', $payment->getCardType());
        $this->assertSame('', $payment->getCardName());
        $this->assertSame('', $payment->getCardNumber());
        $this->assertSame('', $payment->getCardExpiry());
    }

    /**
     * Test that setters properly override the initial values.
     */
    public function testSettersOverrideValues()
    {
        $payment = new PaymentEntity([]);

        $payment->setCardId(555);
        $payment->setUserId(77);
        $payment->setCardType('MasterCard');
        $payment->setCardName('John Smith');
        $payment->setCardNumber('5500000000000004');
        $payment->setCardExpiry('11/29');

        $this->assertSame(555, $payment->getCardId());
        $this->assertSame(77, $payment->getUserId());
        $this->assertSame('MasterCard', $payment->getCardType());
        $this->assertSame('John Smith', $payment->getCardName());
        $this->assertSame('5500000000000004', $payment->getCardNumber());
        $this->assertSame('11/29', $payment->getCardExpiry());
    }

    /**
     * Test mixed input types to ensure proper casting.
     */
    public function testMixedTypeInput()
    {
        $data = [
            'card_id' => 222,
            'user_id' => '33',
            'card_type' => 'Amex',
            'card_name' => 'Charlie',
            'card_number' => 1234567890123456, // Int (treated as string)
            'card_expiry' => '01/26'
        ];

        $payment = new PaymentEntity($data);

        $this->assertSame(222, $payment->getCardId());
        $this->assertSame(33, $payment->getUserId());
        $this->assertSame('Amex', $payment->getCardType());
        $this->assertSame('Charlie', $payment->getCardName());
        $this->assertSame('1234567890123456', $payment->getCardNumber()); // PHP casts to string
        $this->assertSame('01/26', $payment->getCardExpiry());
    }

    /**
     * Test that empty string values are stored as empty strings.
     */
    public function testEmptyStringInputs()
    {
        $data = [
            'card_id' => '',
            'user_id' => '',
            'card_type' => '',
            'card_name' => '',
            'card_number' => '',
            'card_expiry' => ''
        ];

        $payment = new PaymentEntity($data);

        $this->assertSame(0, $payment->getCardId());
        $this->assertSame(0, $payment->getUserId());
        $this->assertSame('', $payment->getCardType());
        $this->assertSame('', $payment->getCardName());
        $this->assertSame('', $payment->getCardNumber());
        $this->assertSame('', $payment->getCardExpiry());
    }

    /**
     * Test using a very long cardholder name and card number.
     */
    public function testLongCardNameAndNumber()
    {
        $payment = new PaymentEntity([
            'card_name' => str_repeat('A', 100),
            'card_number' => str_repeat('9', 32)
        ]);

        $this->assertSame(str_repeat('A', 100), $payment->getCardName());
        $this->assertSame(str_repeat('9', 32), $payment->getCardNumber());
    }
}
