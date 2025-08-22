<?php

namespace App\Controllers;

use Framework\Database;
use Framework\Validation;
use Framework\Session;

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
        $data = $_POST;

        // inspectAndDie($data);

        // Validation
        if (Validation::validateEmail($data['email']) === false) {
            $errors['email'] = "Invalid email address.";
        }

        if (Validation::validateString($data['password'], 6) === false) {
            $errors['password'] = "Password must be at least 6 characters.";
        }

        // If validation fails, reload the login form with errors
        if (!empty($errors)) {
            loadView('auth/login', ['errors' => $errors, 'user' => [
                'email' => $data['email'],
            ]]);
            return;
        }

        // Check user credentials
        $query = 'SELECT * FROM users WHERE email = :email';
        $stmt = $this->db->query($query, [
            ':email' => $data['email']
        ]);
        $user = $stmt->fetch();

        // var_dump($user);

        // Check if password matches
        if (!$user || !password_verify(trim($data['password']), $user->password)) {
            $errors['credentials'] = "Incorrect credentials!";
            loadView('auth/login', ['errors' => $errors]);
            return;
        }

        // Set user ID in session
        Session::set('user', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'city' => $user->city,
            'state' => $user->state
        ]);

        // Redirect to dashboard
        redirect('/');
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

        // Check if email exists
        $query = 'SELECT * FROM users WHERE email = :email';
        $stmt = $this->db->query($query, [
            ':email' => $data['email']
        ]);
        // Check for duplicate email
        $duplicateEmail = $stmt->fetch(); 

        if ($duplicateEmail) {
            $errors['email'] = "Email is already registered.";
            loadView('auth/register', ['errors' => $errors]);
            return;
        }

        // Insert new user into the database
        $query = 'INSERT INTO users (name, email, city, state, password) VALUES (:name, :email, :city, :state, :password)';
        $this->db->query($query, [
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':city' => $data['city'],
            ':state' => $data['state'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT)
        ]);

        // Set user ID in session
        $userId = $this->db->conn->lastInsertId();
        Session::set('user', [
            'id' => $userId,
            'name' => $data['name'],
            'email' => $data['email'],
            'city' => $data['city'],
            'state' => $data['state']
        ]);

        // Redirect to login page
        redirect('/');
    }

    /**
     * Logs the user out of the system and redirects them to the login page.
     *
     * @return void
     */
    public function logout()
    {
        // Handle user logout
        Session::destroy('user');

        $params = session_get_cookie_params();

        setcookie('PHPSESSID', '', time() - 86400,
            $params["path"], $params["domain"], $params["secure"], $params["httponly"]
        );

        redirect('/login');
    }
}