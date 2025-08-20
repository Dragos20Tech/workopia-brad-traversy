<?php
require '../helpers.php';
require basePath('Framework/Database.php');
require basePath('Framework/Router.php');

// Initialize the router
$router = new Router();

// Get routes
$routes = require basePath('routes.php');

// Get current URI and method
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // Get the path from the URI
$method = $_SERVER['REQUEST_METHOD'];

// Route the request
$router->route($method, $uri);
