<?php

// $router->get('/', 'controllers/home.php');
$router->get('/','HomeController@index');
$router->get('/listings', 'ListingController@index');
$router->get('/listings/create', 'ListingController@create');
$router->post('/listings/create', 'ListingController@store');
$router->get('/listing/{id}', 'ListingController@show');
$router->get('/404', 'ErrorController@notFound');
$router->get('/403', 'ErrorController@forbidden');
