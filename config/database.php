<?php

class Database {
    // Local development credentials (e.g., XAMPP)
    private $host = '127.0.0.1';
    private $db_name = 'family_tree_app';
    private $username = 'root';
    private $password = '';
    
    public $conn;

    /**
     * Get the database connection
     * * @return PDO|null
     */
    public function getConnection() {
        $this->conn = null;

        try {
            // Define the Data Source Name (DSN)
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            
            // Create a new PDO instance
            $this->conn = new PDO($dsn, $this->username, $this->password);
            
            // Set PDO error mode to exception for easier debugging
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Set default fetch mode to associative array
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch(PDOException $exception) {
            // In a production environment, you would log this error rather than outputting it directly
            echo "Database Connection Error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}