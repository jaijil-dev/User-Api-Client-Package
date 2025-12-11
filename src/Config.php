<?php
namespace UserApiClient;


class Config
{
    public function __construct(
        public readonly string $baseUrl = 'https://reqres.in/api',
        public readonly ?string $apiToken = null,
        public readonly int $maxRetries = 3,
        public readonly int $retryDelayMs = 200,
        public readonly float $backoffMultiplier = 2.0
    ) {}
}