<?php

use PHPUnit\Framework\TestCase;
use Alimama\Models\UserEntity;

class UserEntityTest extends TestCase
{
    /**
     * Test full initialization with all fields provided.
     */
    public function testInitializationWithValidData()
    {
        $data = [
            'user_id' => '10',
            'user_name' => 'john_doe',
            'email' => 'john@example.com',
            'contact_number' => 91234567,
            'profile_pic' => 'https://example.com/pic.jpg'
        ];

        $user = new UserEntity($data);

        $this->assertSame(10, $user->getid());
        $this->assertSame('john_doe', $user->getUsername());
        $this->assertSame('john@example.com', $user->getEmail());
        $this->assertSame(91234567, $user->getContactNumber());
        $this->assertSame('https://example.com/pic.jpg', $user->getProfilePicUrl());
        $this->assertSame('John_doe', $user->getDisplayName());
    }

    /**
     * Test missing optional fields (contact number and profile picture).
     */
    public function testMissingOptionalFields()
    {
        $data = [
            'user_id' => 5,
            'user_name' => 'jane',
            'email' => 'jane@example.com'
            // No contact_number or profile_pic
        ];

        $user = new UserEntity($data);

        $this->assertSame(5, $user->getid());
        $this->assertSame('jane', $user->getUsername());
        $this->assertSame('jane@example.com', $user->getEmail());
        $this->assertNull($user->getContactNumber());
        $this->assertSame('https://www.w3schools.com/howto/img_avatar.png', $user->getProfilePicUrl());
        $this->assertSame('Jane', $user->getDisplayName());
    }

    /**
     * Test null profile picture falls back to default avatar.
     */
    public function testDefaultProfilePicWhenMissing()
    {
        $user = new UserEntity([
            'user_id' => 7,
            'user_name' => 'guest',
            'email' => 'guest@example.com',
            'profile_pic' => null
        ]);

        $this->assertSame('https://www.w3schools.com/howto/img_avatar.png', $user->getProfilePicUrl());
    }

    /**
     * Test numeric string as contact number.
     */
    public function testContactNumberStringInput()
    {
        $user = new UserEntity([
            'user_id' => 8,
            'user_name' => 'numberman',
            'email' => 'num@example.com',
            'contact_number' => '81234567'
        ]);

        $this->assertSame(81234567, $user->getContactNumber());
    }

    /**
     * Test edge case with capitalized username.
     */
    public function testCapitalizedUsernameDisplay()
    {
        $user = new UserEntity([
            'user_id' => 99,
            'user_name' => 'AlreadyCapital',
            'email' => 'test@example.com'
        ]);

        $this->assertSame('AlreadyCapital', $user->getDisplayName());
    }

    /**
     * Test empty string username fallback in display.
     */
    public function testEmptyUsernameDisplay()
    {
        $user = new UserEntity([
            'user_id' => 13,
            'user_name' => '',
            'email' => 'blank@example.com'
        ]);

        $this->assertSame('', $user->getDisplayName());
    }
}
