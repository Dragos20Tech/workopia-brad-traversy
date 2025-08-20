<?php

namespace App\Controllers;

use Framework\Database;

class ListingController
{
    protected $db;

    /**
     * Initializes the ListingController by setting up a database connection.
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
     * Shows a list of all job listings
     *
     * @return void
     */
    public function index()
    {
        $listings = $this->db->query("SELECT * FROM listings");
        // Load the listings view
        loadView('listings/index', ['listings' => $listings]);
    }

    /**
     * Creates a new listing
     *
     * @return void
     */
    public function create()
    {
        // Logic for creating a listing
        loadView('listings/create');
    }

    /**
     * Shows a single job listing by id
     *
     * @param int $id The id of the job listing to show
     *
     * @return void
     */
    public function show()
    {
        $id = $_GET['id'] ?? null;

        // inspect($id);

        // ================= It's safer and prevents SQL injections ================= 
        $params = [
            'id' => $id,
        ];

        $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", $params)->fetch();
        // ================= It's safer and prevents SQL injections =================

        loadView('listings/show', [
            'listing' => $listing
        ]);
    }
}
