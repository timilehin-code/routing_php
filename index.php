<?php

declare(strict_types=1);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path =  trim($path, '/');  // Remove leading and trailing 
$path = ltrim(str_replace('routing_php', '', $path), '/');
// echo $path . "<br>";
require 'router.php';

$router = new Router();

$index = "" ?? "index.php";
$router->add($index, function () {
    echo "This is the home page";
});

$router->add("about", function () {
    echo "This is the about page";
});

$router->add("contact", function () {
    echo "This is the contact page";
});

$router->add("products/{id}", function($id){
    echo "this is the page for product $id";
});

$router->dispatch($path);
// switch ($path) {
//     case '':              
//     case 'index.php':
//         echo "home page";
//         break;
//     case 'about':
//         echo "about page";
//         break;
//     default:
//         echo "page not found";
//         break;
// }

