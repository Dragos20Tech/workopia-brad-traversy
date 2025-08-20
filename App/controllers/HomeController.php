<?php

namespace App\Controllers;

use Framework\Database;

class HomeController
{
    protected $db;

    public function __construct()
    {
        // Initialize any required resources
        $config = require basePath('App/config/db.php');
        $this->db = new Database($config);
    }

    public function index()
    {
        $listings = $this->db->query("SELECT * FROM listings LIMIT 6")->fetchAll();
        // Load the home view
        loadView('home', ['listings' => $listings]);
    }
}
