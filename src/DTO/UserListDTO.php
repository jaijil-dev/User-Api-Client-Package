<?php
namespace UserApiClient\DTO;


class UserListDTO implements \JsonSerializable
{
    /**
     * __construct
     *
     * @return void
     */
    public function __construct(
        public readonly int $page,
        public readonly int $total,
        public readonly int $perPage,
        public readonly array $users
    ) {}

    
    /**
     * jsonSerialize
     *
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [
            'page' => $this->page,
            'total' => $this->total,
            'per_page' => $this->perPage,
            'users' => $this->users,
        ];
    }
}