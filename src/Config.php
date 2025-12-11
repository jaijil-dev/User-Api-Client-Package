<?php
namespace UserApiClient;

/**
 * Config class
 */ 
class Config
{
    public function __construct(
        public readonly string $baseUrl = 'https://reqres.in/api', // default base URL
        public readonly ?string $apiToken = null,// optional API token
        public readonly int $maxRetries = 3,// number of retries
        public readonly int $retryDelayMs = 200, // milliseconds
        public readonly float $backoffMultiplier = 2.0 // exponential backoff multiplier
    ) {}
}