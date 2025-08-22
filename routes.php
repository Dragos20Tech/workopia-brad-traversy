<?php

namespace App\Controllers;

// $router->get('/', 'controllers/home.php');
$router->get('/','HomeController@index');

// Listings routes
$router->get('/listings', 'ListingController@index');
$router->get('/listings/search', 'ListingController@search');
$router->get('/listings/create', 'ListingController@create', ['auth']);
$router->get('/listings/edit/{id}', 'ListingController@edit', ['auth']);
$router->get('/listings/{id}', 'ListingController@show');

$router->post('/listings/store', 'ListingController@store', ['auth']);

$router->put('/listings/{id}', 'ListingController@update', ['auth']);

$router->delete('/listings/{id}', 'ListingController@destroy', ['auth']);

// Auth routes
$router->get('/login', 'AuthController@login',['guest']);
$router->post('/login', 'AuthController@authenticate', ['guest']);
$router->get('/register', 'AuthController@register',['guest']);
$router->post('/register', 'AuthController@store',['guest']);
$router->post('/logout', 'AuthController@logout', ['auth']);

// Error handling routes
$router->get('/404', 'ErrorController@notFound');
$router->get('/403', 'ErrorController@forbidden');