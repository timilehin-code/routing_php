<?php

// declare(strict_types=1);
// $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// switch ($path) {
//     case '/routing_php/':
//         echo "Home Page";
//         break;
//     case '/routing_php/about':
//         echo "About Page";
//         break;
//     case '/routing_php/contact':
//         require 'contact.php';
//         break;
//     case '/routing_php/test':
//         require 'test.php';
//         break;
//     default:
//         http_response_code(404);
//         require '404.php';

//         break;
// }

// $x = 3;
// $sum = function (int|float ...$numbers) use ($x): int|float {
//     $x = 15;
//     echo $x;
//     return array_sum($numbers);
// };
// echo $sum(1, 2, 3, 4);
// echo $x;