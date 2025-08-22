<?php

namespace App\Controllers;

use Framework\Database;
use Framework\Validation;

class AuthController {

    protected $db;

    protected $validation;

    public function __construct() {
        $config = require basePath('App/config/db.php');
        $this->db = new Database($config);
        $this->validation = new Validation();
    }

    public function login() {
        loadView('auth/login');
    }

    public function authenticate() {
        // Handle login form submission
    }

    public function register() {
        loadView('auth/register');
    }

    public function store() {
        // Handle registration form submission
    }

    public function logout() {
        // Handle user logout
    }
}