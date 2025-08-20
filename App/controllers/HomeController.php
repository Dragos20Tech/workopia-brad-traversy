<?php

namespace App\Controllers;

class HomeController
{
    public function __construct()
    {
        // Constructor code here
        // die();
    }

    public function index()
    {
        // Load the home view
        loadView('home',);
    }
}
