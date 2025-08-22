<?php

namespace App\Controllers;

/**
 * Import necessary classes
 * 
 * These are PHP use statements, which import classes or namespaces 
 * so you can reference them without their full namespace path.
 */
use Error;
use Framework\Database;
use Framework\Session;
use Framework\Authorization;
use Framework\Validation;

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
        $listings = $this->db->query("SELECT * FROM listings ORDER BY created_at DESC");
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
     * Store data in DB
     *
     * @return void
     */
    public function store()
    {
        // First layer of security 
        $allowedFields = ['title', 'description', 'salary', 'requirements', 'benefits', 'company', 'address', 'city', 'state', 'phone', 'email'];

        $newListingData = array_intersect_key($_POST, array_flip($allowedFields));

        $newListingData['user_id'] = Session::get('user')['id'];

        // Second layer of security
        $newListingData = array_map('sanitize', $newListingData);

        // Validate required fields
        $requiredFields = ['title', 'description', 'email', 'city', 'state'];

        $errors = [];
        foreach ($requiredFields as $field) {
            if (empty($newListingData[$field]) || !Validation::validateString($newListingData[$field])) {
                $errors[$field] = ucfirst($field) . " is required.";
            }
        }

        if (!empty($errors)) {
            // If there are validation errors, load the create view with errors
            loadView('listings/create', ['errors' => $errors, 'listing' => $newListingData]);
            return;
        }

        // Prepare the keys
        $keys = [];
        foreach ($newListingData as $key => $value) {
            $keys[] = $key;
        }
        $keys = implode(', ', $keys);

        // Prepare the values
        $values = [];
        foreach ($newListingData as $key => $value) {
            // Convert empty string to null
            if ($value === '') {
                $newListingData[$key] = null;
            }
            $values[] = ':' . $key;
        }
        $values = implode(', ', $values);

        // Prepare the query
        $query = "INSERT INTO listings ({$keys}) VALUES ({$values})";

        // Execute the query
        $this->db->query($query, $newListingData);

        // Set flash success message
        Session::setFlashMessage('success_message', 'Listing created successfully');

        // Redirect or show success message
        redirect('/listings');
    }

    /**
     * Edit an existing listing
     * 
     * @return void
     */
    public function edit($params)
    {
        $id = $params['id'] ?? null;

        if (!$id) {
            // Set error message
            Session::setFlashMessage('error_message', 'Listing not found');
            return;
        }

        // Fetch the listing from the database
        $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", ['id' => $id])->fetch();

        // Check if listing exists
        if (!$listing) {
            Session::setFlashMessage('error_message', 'Listing not found');
            return;
        }

        // Authorization
        if (!Authorization::isOwner($listing->user_id)) {
            Session::setFlashMessage('error_message', 'You are not authorized to edit this listing');
            redirect("/listings/{$id}");
            return;
        }

        loadView('listings/edit', ['listing' => $listing]);
    }

    /**
     * Update a job listing
     *
     * @return void
     */
    public function update($params)
    {
        $id = $params['id'] ?? null;

        if (!$id) {
            // Set error message
            ErrorController::notFound('Listing not found');
            return;
        }

        // Fetch the listing from the database (Fetches the listing as an object stdClass)
        $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", ['id' => $id])->fetch();

        // DEBUG to check out how the listing looks like
        // inspectAndDie($listing);

        // Check if listing exists
        if (!$listing) {
            ErrorController::notFound('Listing not found');
            return;
        }

        $allowedFields = ['title', 'description', 'salary', 'requirements', 'benefits', 'company', 'address', 'city', 'state', 'phone', 'email'];

        $updateValues = array_intersect_key($_POST, array_flip($allowedFields));

        // Sanitize the data
        $updateValues = array_map('sanitize', $updateValues);

        // Required fields
        $requiredFields = ['title', 'description', 'salary', 'company', 'email'];

        $errors = [];
        foreach ($requiredFields as $field) {
            if (empty($updateValues[$field])) {
                $errors[$field] = ucfirst($field) . ' is required';
            }
        }

        // If there are validation errors, load the edit view with errors
        if (!empty($errors)) {
            loadView('listings/edit', ['errors' => $errors, 'listing' => $listing]);
            return;
        }

        // Authorization
        if (!Authorization::isOwner($listing->user_id)) {
            Session::setFlashMessage('error_message', 'You are not authorized to edit this listing');
            redirect("/listings/{$id}");
            return;
        }

        // Prepare the SET clause for the update query
        $setClause = [];
        foreach ($updateValues as $field => $value) {
            // Bind the value to the placeholder
            $setClause[] = "{$field} = :{$field}"; // e.g. title = :title, description = :description
        }
        // Array to string conversion for the SQL query
        $setClause = implode(', ', $setClause); // e.g. From [title = :title, description = :description] to "title = :title, description = :description"

        // Prepare the query
        $query = "UPDATE listings SET {$setClause} WHERE id = :id";

        // Bind the id to the placeholder
        $updateValues['id'] = $id;

        // Execute the query
        $this->db->query($query, $updateValues);

        // Set flash success message
        Session::setFlashMessage('success_message', 'Listing updated successfully');

        // Redirect or show success message
        redirect("/listings/{$id}");
    }

    /**
     * Shows a single job listing by id
     *
     * @param int $id The id of the job listing to show
     *
     * @return void
     */
    public function show($params)
    {
        $id = $params['id'] ?? null;

        // inspect($id);

        // ================= It's safer and prevents SQL injections ================= 
        $params = [
            'id' => $id,
        ];

        $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", $params)->fetch();
        // ================= It's safer and prevents SQL injections =================

        // Check if listing exists
        if (!$listing) {
            Session::setFlashMessage('error_message', 'Listing not found');
            return;
        }

        loadView('listings/show', [
            'listing' => $listing
        ]);
    }

    /**
     * Deletes a job listing
     *
     * @param mixed $params
     * @return void
     */
    public function destroy($params)
    {
        $id = $params['id'] ?? null;

        if (!$id) {
            // Set error message
            $_SESSION['error_message'] = 'Listing not found';
            ErrorController::notFound('Listing not found');
            return;
        }

        // Authorization
        $listingUserId = $this->db->query("SELECT user_id FROM listings WHERE id = :id", ['id' => $id])->fetchColumn();
        if (!Authorization::isOwner($listingUserId)) {
            Session::setFlashMessage('error_message', 'You are not authorized to delete this listing');
            redirect('/listings/' . $id);
            return;
        }

        // Delete the listing
        $this->db->query("DELETE FROM listings WHERE id = :id", ['id' => $id]);

        // Set flash success message
        Session::setFlashMessage('success_message', 'Listing deleted successfully');

        // Redirect or show success message
        redirect('/listings');
    }

    /**
     * Searches for job listings by keywords/location
     *
     * @return void
     */
    public function search()
    {
        $keywords = isset($_GET['keywords']) ? trim($_GET['keywords']) : '';
        $location = isset($_GET['location']) ? trim($_GET['location']) : '';

        $query = "SELECT * FROM listings WHERE 
        (title LIKE :keywords1 OR description LIKE :keywords2 OR tags LIKE :keywords3 OR company LIKE :keywords4)
        AND (city LIKE :location1 OR state LIKE :location2)";

        $queryParams = [
            'keywords1' => '%' . $keywords . '%',
            'keywords2' => '%' . $keywords . '%',
            'keywords3' => '%' . $keywords . '%',
            'keywords4' => '%' . $keywords . '%',
            'location1' => '%' . $location . '%',
            'location2' => '%' . $location . '%',
        ];

        $listings = $this->db->query($query, $queryParams)->fetchAll();

        // inspectAndDie($listings);

        loadView('listings/index', [
            'listings' => $listings,
            'keywords' => $keywords,
            'location' => $location
        ]);
    }
}
