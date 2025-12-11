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


class Client implements ClientInterface
{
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


        while ($attempt <= $this->config->maxRetries) {
            try {
                $this->logger?->info("Requesting {$method} {$uri}", ['options' => $options]);


                $response = $this->http->request($method, $uri, $options);


                $data = json_decode($response->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR);
                return $data;


            } catch (GuzzleException $e) {
                $isOffline = str_contains($e->getMessage(), 'Connection') || str_contains($e->getMessage(), 'cURL');


                if ($isOffline && $attempt < $this->config->maxRetries) {
                    $this->logger?->warning('Retrying due to API offline', ['attempt' => $attempt, 'delay_ms' => $delay]);
                    usleep($delay * 1000);
                    $delay *= $this->config->backoffMultiplier;
                    $attempt++;
                    continue;
                }

                if ($isOffline) {
                    throw new ApiOfflineException('API unreachable after retries', 0, $e);
                }

                throw new ApiRequestException('HTTP request failed: ' . $e->getMessage(), 0, $e);
            }
        }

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
        $data = $this->request('users', 'GET', ['query' => ['page' => $page]]);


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
        Validator::string($name, 'name');
        Validator::string($job, 'job');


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