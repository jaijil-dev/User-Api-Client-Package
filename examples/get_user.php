<?php
require 'bootstrap.php';


$user = $client->getUser(2);
print_r($user);