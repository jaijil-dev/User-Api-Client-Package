# User-Api-Client-Package
A fully standalone, framework‑agnostic PHP API client built for interacting with REST APIs (example default: reqres.in). Includes:

* Modern PHP 8.1+ typed design

* DTOs (Data Transfer Objects)

* Automatic retries + exponential backoff

* Optional PSR‑3 logging

* API authentication (Bearer tokens)

* Guzzle-powered HTTP requests

* PHPUnit tests (unit + integration stubs)

* Easy integration with Laravel, Symfony, Drupal, WordPress

This package is designed to be reusable, configurable, and production‑ready.

# Installation
Install via Composer:

    composer require userapiclient/package

Include Composer autoload in your project:

    require_once __DIR__ . '/vendor/autoload.php';

# Usage 
**Instantiate Client**

    use UserApiClient\Client;
    use UserApiClient\Config;


    $config = new Config(
    baseUrl: 'https://reqres.in/api',
    apiToken: 'YOUR_API_TOKEN',
    maxRetries: 3
    );

    $client = new Client($config);

**Get a User**

    $user = $client->getUser(2);
    print_r($user);

**List Users**

    $list = $client->listUsers(1);
    print_r($list);

**Create a User**

    $newUser = $client->createUser('Jaijil Peter', 'Developer');
    print_r($newUser);

# Framework Integration Examples

* **Laravel**: Inject Client into controllers or services.

* **Drupal**: Instantiate in a controller with Config and optional logger.

* **WordPress**: Instantiate in a shortcode, plugin, or theme.

Refer to the examples/ folder for ready-to-run scripts.

# Testing

Run PHPUnit tests:

    composer install
    composer test

* tests/ClientTest.php → real API integration tests

* tests/ClientMockTest.php → mocked Guzzle tests for CI

# Notes

* All users returned are DTO objects (UserDTO, UserListDTO) and implement JsonSerializable.

* Logging is optional via any PSR-3 compatible logger.

* Works out-of-the-box with Laravel, Drupal, WordPress, or any plain PHP project.

# License

MIT License
