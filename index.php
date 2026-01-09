<?php

declare(strict_types=1);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path =  trim($path, '/');  // Remove leading and trailing 
$path = ltrim(str_replace('routing_php', '', $path), '/');
// echo $path . "<br>";
require 'vendor/autoload.php';

use Phroute\Phroute\RouteCollector;
use Phroute\Phroute\Dispatcher;


$router = new RouteCollector();

$router->get("", function(){
    return 'this is the home page';
});

$router->get("products/{id}", function($id){
    return "this is the page for product $id";
});

$dispatcher =  new Dispatcher($router->getData());

 $response = $dispatcher->dispatch($_SERVER['REQUEST_METHOD'], $path);

 echo $response;