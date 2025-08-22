<?php
// The PSR-4 Autoloader
require __DIR__ . '/../vendor/autoload.php';

use Framework\Session;
use Framework\Router;

// Start the session
Session::start();

require '../helpers.php';

// inspectAndDie(session_status());
// Result : int(2) -> Session is activated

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

// Get current URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // Get the path from the URI

// Route the request
$router->route($uri);
