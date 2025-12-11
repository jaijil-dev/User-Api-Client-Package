<?php
namespace UserApiClient;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Log\LoggerInterface;
use UserApiClient\Contracts\ClientInterface;
use UserApiClient\DTO\UserDTO;
use UserApiClient\DTO\UserListDTO;
use UserApiClient\Exceptions\ApiOfflineException;
use UserApiClient\Exceptions\ApiRequestException;
use UserApiClient\Helpers\Validator;

/**
 * Client class
 */
class Client implements ClientInterface
{
    // Guzzle HTTP client
    private GuzzleClient $http;
    
    /**
     * __construct
     *
     * @param  mixed $config
     * @param  mixed $logger
     * @return void
     */
    public function __construct(private readonly Config $config, private readonly ? LoggerInterface $logger = null)
    {
        //initialize Guzzle client
        $this->http = new GuzzleClient([
            'base_uri' => $config->baseUrl,
            'headers' => $config->apiToken ? ['Authorization' => 'Bearer ' . $config->apiToken] : []
        ]);
    }
    
    /**
     * request
     *
     * @param  mixed $uri
     * @param  mixed $method
     * @param  mixed $options
     * @return array
     */
    private function request(string $uri, string $method = 'GET', array $options = []): array
    {
        $attempt = 0;
        $delay = $this->config->retryDelayMs;

        //retry loop
        while ($attempt <= $this->config->maxRetries) {
            try {
                //log request
                $this->logger?->info("Requesting {$method} {$uri}", ['options' => $options]);

                //call the API
                $response = $this->http->request($method, $uri, $options);

                //parse response
                $data = json_decode($response->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR);
                
                return $data;

            } catch (GuzzleException $e) {
                
                // Check if the error is due to connectivity issues
                $isOffline = str_contains($e->getMessage(), 'Connection') || str_contains($e->getMessage(), 'cURL');
                
                // Retry logic
                if ($isOffline && $attempt < $this->config->maxRetries) {
                    $this->logger?->warning('Retrying due to API offline', ['attempt' => $attempt, 'delay_ms' => $delay]);
                    usleep($delay * 1000);
                    $delay *= $this->config->backoffMultiplier;
                    $attempt++;
                    continue;
                }

                // If we've exhausted retries and the API is still offline, throw ApiOfflineException
                if ($isOffline) {
                    throw new ApiOfflineException('API unreachable after retries', 0, $e);
                }

                // For other HTTP errors, throw ApiRequestException
                throw new ApiRequestException('HTTP request failed: ' . $e->getMessage(), 0, $e);
            }
        }

        // If we exit the loop without returning, something went wrong
        throw new ApiOfflineException('Unknown API failure');
    }
    
    /**
     * getUser
     *
     * @param  mixed $id
     * @return UserDTO
     */
    public function getUser(int $id): UserDTO
    {
        //fetch user data
        $data = $this->request("users/{$id}");
        $u = $data['data'];

        return new UserDTO(
            id: $u['id'],
            email: $u['email'],
            firstName: $u['first_name'],
            lastName: $u['last_name'],
            avatar: $u['avatar']
            );
    }

    
    /**
     * listUsers
     *
     * @param  mixed $page
     * @return UserListDTO
     */
    public function listUsers(int $page = 1): UserListDTO
    {
        //fetch users data
        $data = $this->request('users', 'GET', ['query' => ['page' => $page]]);

        //map users
        $users = array_map(fn($u) => new UserDTO(
                id: $u['id'],
                email: $u['email'],
                firstName: $u['first_name'],
                lastName: $u['last_name'],
                avatar: $u['avatar']
            ), $data['data']);

        return new UserListDTO(
            page: $data['page'],
            total: $data['total'],
            perPage: $data['per_page'],
            users: $users
        );
    }

    
    /**
     * createUser
     *
     * @param  mixed $name
     * @param  mixed $job
     * @return UserDTO
     */
    public function createUser(string $name, string $job): UserDTO
    {
        //validate inputs
        Validator::string($name, 'name');
        Validator::string($job, 'job');

        //create user
        $data = $this->request('users', 'POST', ['json' => ['name' => $name, 'job' => $job]]);

        return new UserDTO(
            id: (int) ($data['id'] ?? 0),
            email: $name . '@example.com',
            firstName: $name,
            lastName: $job,
            avatar: ''
        );
    }
}