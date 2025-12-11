<?php
namespace UserApiClient\Contracts;


use UserApiClient\DTO\UserDTO;
use UserApiClient\DTO\UserListDTO;


interface ClientInterface
{
    public function getUser(int $id): UserDTO;
    public function listUsers(int $page = 1): UserListDTO;
    public function createUser(string $name, string $job): UserDTO;
}