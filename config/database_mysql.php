<?php
/**
 * MySQL Database Configuration
 * 
 * This file automatically detects the environment and uses appropriate database settings.
 * - Railway.app: Uses environment variables
 * - Local development: Uses local settings
 * - Other hosting: Uses manual configuration
 */

// Check if running on Railway.app
if (isset($_ENV['RAILWAY_ENVIRONMENT']) || isset($_ENV['MYSQLHOST'])) {
    // Use Railway configuration
    require_once 'database_railway.php';
    return;
}

class Database {
    // Database configuration - Update these for your hosting provider
    private $host = "localhost";  // Your MySQL server
    private $db_name = "busreservation";  // Your database name
    private $username = "root";  // Your database username
    private $password = "";  // Your database password
    public $conn;

    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
}
?>