<?php
require 'bootstrap.php';


$newUser = $client->createUser('Jaijil Peter', 'Developer');
print_r($newUser);