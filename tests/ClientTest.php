<?php

use PHPUnit\Framework\TestCase;
use UserApiClient\Client;
use UserApiClient\Config;
use UserApiClient\DTO\UserDTO;
use UserApiClient\DTO\UserListDTO;
use UserApiClient\Exceptions\ValidationException;

/**
 * ClientTest
 */
final class ClientTest extends TestCase
{
    private Client $client;
    
    /**
     * setUp
     *
     * @return void
     */
    protected function setUp(): void
    {
        // Create a Guzzle-based client pointing to the dummy API
        $config = new Config(
            baseUrl: 'https://reqres.in/api',
            maxRetries: 1,          // reduce retries for tests
            retryDelayMs: 100       // fast retry
        );

        $this->client = new Client($config);
    }
    
    /**
     * testGetUserReturnsUserDTO
     *
     * @return void
     */
    public function testGetUserReturnsUserDTO(): void
    {
        $user = $this->client->getUser(2);

        $this->assertInstanceOf(UserDTO::class, $user);
        $this->assertEquals(2, $user->id);
        $this->assertNotEmpty($user->email);
        $this->assertNotEmpty($user->firstName);
        $this->assertNotEmpty($user->lastName);
    }
    
    /**
     * testListUsersReturnsUserListDTO
     *
     * @return void
     */
    public function testListUsersReturnsUserListDTO(): void
    {
        $list = $this->client->listUsers(1);

        $this->assertInstanceOf(UserListDTO::class, $list);
        $this->assertEquals(1, $list->page);
        $this->assertNotEmpty($list->users);
        $this->assertInstanceOf(UserDTO::class, $list->users[0]);
    }
    
    /**
     * testCreateUserReturnsUserDTO
     *
     * @return void
     */
    public function testCreateUserReturnsUserDTO(): void
    {
        $user = $this->client->createUser('Test', 'Engineer');

        $this->assertInstanceOf(UserDTO::class, $user);
        $this->assertEquals('Test', $user->firstName);
        $this->assertEquals('Engineer', $user->lastName);
        $this->assertStringContainsString('@example.com', $user->email);
    }
    
    /**
     * testCreateUserEmptyNameThrowsValidationException
     *
     * @return void
     */
    public function testCreateUserEmptyNameThrowsValidationException(): void
    {
        $this->expectException(ValidationException::class);
        $this->client->createUser('', 'Engineer');
    }
    
    /**
     * testCreateUserEmptyJobThrowsValidationException
     *
     * @return void
     */
    public function testCreateUserEmptyJobThrowsValidationException(): void
    {
        $this->expectException(ValidationException::class);
        $this->client->createUser('Test', '');
    }
    
    /**
     * testGetUserNonExistentThrowsException
     *
     * @return void
     */
    public function testGetUserNonExistentThrowsException(): void
    {
        $this->expectException(\UserApiClient\Exceptions\ApiRequestException::class);
        $this->client->getUser(99999); // assuming this ID does not exist
    }
    
    /**
     * testListUsersInvalidPageDoesNotFail
     *
     * @return void
     */
    public function testListUsersInvalidPageDoesNotFail(): void
    {
        $list = $this->client->listUsers(9999); // likely empty page
        $this->assertInstanceOf(UserListDTO::class, $list);
        $this->assertIsArray($list->users);
    }
}