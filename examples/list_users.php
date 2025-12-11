<?php
require 'bootstrap.php';


$list = $client->listUsers();
print_r($list);