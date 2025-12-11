<?php
namespace UserApiClient\Contracts;

use UserApiClient\DTO\UserDTO;
use UserApiClient\DTO\UserListDTO;

interface ClientInterface
{
    // Get a user by ID
    public function getUser(int $id): UserDTO;
    // List users with pagination
    public function listUsers(int $page = 1): UserListDTO;
    // Create a new user
    public function createUser(string $name, string $job): UserDTO;
}