<?php

// $router->get('/', 'controllers/home.php');
$router->get('/','HomeController@index');
$router->get('/listings', 'ListingsController@index');
$router->get('/listings/create', 'ListingsController@create');
$router->get('/listing', 'ListingsController@show');
$router->get('/404', 'ErrorController@notFound');
$router->get('/403', 'ErrorController@forbidden');
