<?php

namespace App\Controllers;

// $router->get('/', 'controllers/home.php');
$router->get('/','HomeController@index');
$router->get('/listings', 'ListingController@index');
$router->get('/listings/create', 'ListingController@create');
$router->get('/listings/{id}', 'ListingController@show');
$router->get('/404', 'ErrorController@notFound');
$router->get('/403', 'ErrorController@forbidden');

$router->post('/listings/store', 'ListingController@store');

$router->delete('/listings/{id}', 'ListingController@destroy');