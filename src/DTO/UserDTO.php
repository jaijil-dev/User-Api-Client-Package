<?php
namespace UserApiClient\DTO;

/**
 * UserDTO
 */
class UserDTO implements \JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly string $email,
        public readonly string $firstName,
        public readonly string $lastName,
        public readonly string $avatar
    ) {}

    
    /**
     * jsonSerialize
     *
     * @return array
     */
    public function jsonSerialize(): array
    {
        //serialize user data
        return [
            'id' => $this->id,
            'email' => $this->email,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'avatar' => $this->avatar,
        ];
    }
}