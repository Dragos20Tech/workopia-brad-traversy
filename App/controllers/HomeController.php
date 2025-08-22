<?php

namespace App\Controllers;

use Framework\Database;

class HomeController
{
    protected $db;

    /**
     * Initializes the HomeController by setting up a database connection.
     *
     * @return void
     */
    public function __construct()
    {
        // Initialize any required resources
        $config = require basePath('App/config/db.php');
        $this->db = new Database($config);
    }

    /**
     * Shows the homepage with 6 job listings.
     *
     * @return void
     */
    public function index()
    {
        $listings = $this->db->query("SELECT * FROM listings ORDER BY created_at DESC LIMIT 6")->fetchAll();
        // Load the home view
        loadView('home', ['listings' => $listings]);
    }
}
