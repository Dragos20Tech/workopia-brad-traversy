<?php
require '../helpers.php';

require basePath('Database.php');
require basePath('Router.php');


// Initialize the router
$router = new Router();

// Get routes
$routes = require basePath('routes.php');

// Get current URI and method
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Route the request
$router->route($method, $uri);
