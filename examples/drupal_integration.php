<?php

use UserApiClient\Client;
use UserApiClient\Config;


$config = new Config(apiToken: getenv('REQRES_API_TOKEN'));
$client = new Client($config, \Drupal::logger('user_api_client'));


$user = $client->getUser(2);
print_r($user);