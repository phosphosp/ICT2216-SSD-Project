<?php
namespace Alimama\Models;

use Alimama\Models\DB;

class UserEntity {
    public int $id;
    public string $username;
    public string $email;
    public ?int $contactNumber;
    public ?string $profilePic;

    public function __construct(array $data) {
        $this->id = (int) $data['user_id'];
        $this->username = $data['user_name'];
        $this->email = $data['email'];
        $this->contactNumber = $data['contact_number'] ?? null;
        $this->profilePic = $data['profile_pic'] ?? null;
    }

    public function getDisplayName(): string {
        return ucfirst($this->username);
    }

    public function getUsername(): string {
        return $this->username;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getContactNumber(): string {
        return $this->contactNumber;
    }

    public function getProfilePicUrl(): string {
        return $this->profilePic ?: 'https://www.w3schools.com/howto/img_avatar.png';
    }

    public function hasProfilePic(): bool {
        return !empty($this->profilePic);
    }

    public function getid(): int {
        return $this->id;
    }
}
?>