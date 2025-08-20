<?php

namespace Framework;

/**
 * Imports the PDO (PHP Data Objects) class into the current namespace.
 * 
 * This allows the use of the PDO class for database interactions without needing to specify the full namespace.
 */
use PDO;
use PDOException;

class Database
{
    public $conn;

    /**
     * Database constructor.
     * Initializes a new PDO connection using the provided configuration.
     *
     * @param array $config Database connection settings (host, port, dbname, user, pass)
     */
    public function __construct($config)
    {
        // Build the DSN (Data Source Name) string for MySQL connection
        $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset=utf8mb4";

        // Set PDO options for error handling, fetch mode, and prepared statements
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
            // Here you have 2 options. You either fetch results as objects or associative arrays. That's down to your preference.
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ, // Fetch results as objects
            // PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Fetch results as associative arrays
            PDO::ATTR_EMULATE_PREPARES => false, // Use real prepared statements
        ];

        try {
            // Attempt to create a new PDO connection with the given DSN and options
            $this->conn = new PDO($dsn, $config['user'], $config['pass'], $options);
        } catch (PDOException $e) {
            // If connection fails, terminate script and display error message
            die("Connection failed: " . $e->getMessage());
        }
    }

    /**
     * Query the database
     * 
     * @param string $query
     * @return PDOStatement
     * @throws PDOException
     */
    public function query(string $query, array $params = [])
    {
        try {
            // Prepare the SQL query
            $stmt = $this->conn->prepare($query);

            // Bind named params
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }

            // Execute the prepared statement with parameters
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            // If execution fails, throw an exception with the error message
            throw new PDOException("Query failed: " . $e->getMessage());
        }
    }

    /**
     * Close the database connection by setting the PDO instance to null.
     */
    public function close()
    {
        $this->conn = null;
    }
}