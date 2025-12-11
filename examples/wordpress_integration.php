<?php 

require_once __DIR__ . '/../vendor/autoload.php';
use UserApiClient\Client;
use UserApiClient\Config;


$config = new Config(apiToken: defined('REQRES_API_TOKEN') ? REQRES_API_TOKEN : null);
$client = new Client($config);