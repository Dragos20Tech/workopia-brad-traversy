<?php

namespace App\Controllers;

use Framework\Database;
use Framework\Validation;

class AuthController
{

    protected $db;

    protected $validation;

    /**
     * Initializes the AuthController by setting up a database connection and
     * validation object.
     *
     * @return void
     */
    public function __construct()
    {
        $config = require basePath('App/config/db.php');
        $this->db = new Database($config);
        $this->validation = new Validation();
    }

    /**
     * Display the login form.
     *
     * @return void
     */
    public function login()
    {
        loadView('auth/login');
    }

    /**
     * Handles the login form submission.
     *
     * @return void
     */
    public function authenticate()
    {
        // Handle login form submission
    }

    /**
     * Displays the registration form.
     *
     * @return void
     */
    public function register()
    {
        loadView('auth/register');
    }

    /**
     * Handles the registration form submission.
     *
     * @return void
     */
    public function store()
    {
        // Handle registration form submission
        $data = $_POST;

        // Validation
        if (Validation::validateString($data['name'], 3, 50) === false) {
            $errors['name'] = "Name must be between 3 and 50 characters.";
        }

        if (Validation::validateEmail($data['email']) === false) {
            $errors['email'] = "Invalid email address.";
        }

        if (Validation::validateString($data['city'], 2, 100) === false) {
            $errors['city'] = "City must be between 2 and 100 characters.";
        }

        if (Validation::validateString($data['state'], 2, 100) === false) {
            $errors['state'] = "State must be between 2 and 100 characters.";
        }

        if (Validation::validateString($data['password'], 6) === false) {
            $errors['password'] = "Password must be at least 6 characters.";
        }

        if (Validation::validateString($data['password_confirmation'], 6) === false) {
            $errors['password_confirmation'] = "Password confirmation must be at least 6 characters.";
        }

        // Check for password confirmation
        if ($data['password'] !== $data['password_confirmation']) {
            $errors['password_confirmation'] = "Passwords do not match.";
        }

        // If validation fails, reload the registration form with errors
        if (!empty($errors)) {
            loadView('auth/register', ['errors' => $errors, 'user' => [
                'name' => $data['name'],
                'email' => $data['email'],
                'city' => $data['city'],
                'state' => $data['state'],
            ]]);
            return;
        }
    }

    /**
     * Logs the user out of the system and redirects them to the login page.
     *
     * @return void
     */
    public function logout()
    {
        // Handle user logout
    }
}