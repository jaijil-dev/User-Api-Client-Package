<?php

use UserApiClient\Client;
use UserApiClient\Config;
use Psr\Log\LoggerInterface;


$config = new Config(apiToken: env('REQRES_API_TOKEN'));
$client = new Client($config, app(LoggerInterface::class));


$user = $client->getUser(2);
print_r($user);