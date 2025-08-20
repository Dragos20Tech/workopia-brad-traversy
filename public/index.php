<?php
// The PSR-4 Autoloader
require __DIR__ . '/../vendor/autoload.php';
require '../helpers.php';

use Framework\Router;

/// =================== Custom Autoloader ===================
// spl_autoload_register(function ($class) {
//     $path = basePath("Framework/{$class}.php");
//     if (file_exists($path)) {
//         require $path;
//     }
// });

// Initialize the router
$router = new Router();

// Get routes
$routes = require basePath('routes.php');

// Get current URI and method
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // Get the path from the URI
$method = $_SERVER['REQUEST_METHOD'];

// Route the request
$router->route($method, $uri);
