<?php

use PHPUnit\Framework\TestCase;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use UserApiClient\Client;
use UserApiClient\Config;
use UserApiClient\DTO\UserDTO;
use UserApiClient\DTO\UserListDTO;
use UserApiClient\Exceptions\ValidationException;
use UserApiClient\Exceptions\ApiRequestException;

/**
 * ClientMockTest
 */
final class ClientMockTest extends TestCase
{
    private Client $client;
    
    /**
     * setUp
     *
     * @return void
     */
    protected function setUp(): void
    {
        // Prepare mock responses
        $mock = new MockHandler([
            // Response for getUser(2)
            new Response(200, [], json_encode([
                'data' => [
                    'id' => 2,
                    'email' => 'jaijil.peter@test.in',
                    'first_name' => 'Jaijil',
                    'last_name' => 'Peter',
                    'avatar' => 'https://reqres.in/img/faces/2-image.jpg'
                ]
            ])),
            // Response for listUsers(1)
            new Response(200, [], json_encode([
                'page' => 1,
                'per_page' => 6,
                'total' => 12,
                'data' => [
                    [
                        'id' => 1,
                        'email' => 'jaijil.peter@test.in',
                        'first_name' => 'Jaijil',
                        'last_name' => 'Peter',
                        'avatar' => 'https://reqres.in/img/faces/1-image.jpg'
                    ]
                ]
            ])),
            // Response for createUser
            new Response(201, [], json_encode([
                'id' => '123',
                'name' => 'Test',
                'job' => 'Developer',
                'createdAt' => '2025-01-01T00:00:00.000Z'
            ]))
        ]);

        $handlerStack = HandlerStack::create($mock);
        $guzzle = new GuzzleClient(['handler' => $handlerStack]);

        $config = new Config(baseUrl: 'https://reqres.in/api', maxRetries: 0);
        $this->client = new Client($config);
        
        // Inject mocked Guzzle client
        $reflection = new ReflectionClass($this->client);
        $prop = $reflection->getProperty('http');
        $prop->setAccessible(true);
        $prop->setValue($this->client, $guzzle);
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
        $this->assertEquals('Janet', $user->firstName);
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
        $this->assertCount(1, $list->users);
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
        $this->assertEquals(123, $user->id);
    }
    
    /**
     * testValidationException
     *
     * @return void
     */
    public function testValidationException(): void
    {
        $this->expectException(ValidationException::class);
        $this->client->createUser('', '');
    }
}