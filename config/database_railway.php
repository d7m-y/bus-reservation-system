<?php
/**
 * Railway.app Database Configuration
 * 
 * This configuration uses Railway's environment variables
 * for automatic database connection setup.
 */

class Database {
    // Railway automatically provides these environment variables
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $port;
    public $conn;

    public function __construct() {
        // Railway MySQL service environment variables
        $this->host = $_ENV['MYSQLHOST'] ?? $_ENV['DB_HOST'] ?? 'localhost';
        $this->db_name = $_ENV['MYSQLDATABASE'] ?? $_ENV['DB_NAME'] ?? 'busreservation';
        $this->username = $_ENV['MYSQLUSER'] ?? $_ENV['DB_USER'] ?? 'root';
        $this->password = $_ENV['MYSQLPASSWORD'] ?? $_ENV['DB_PASSWORD'] ?? '';
        $this->port = $_ENV['MYSQLPORT'] ?? $_ENV['DB_PORT'] ?? '3306';
    }

    // Get database connection
    public function getConnection() {
        $this->conn = null;
        try {
            $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;
            $this->conn = new PDO(
                $dsn,
                $this->username,
                $this->password,
                array(
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
                    PDO::ATTR_TIMEOUT => 30
                )
            );
        } catch(PDOException $exception) {
            // Log error for Railway logs
            error_log("Database connection error: " . $exception->getMessage());
            
            // For development, show error. For production, show generic message
            if (isset($_ENV['RAILWAY_ENVIRONMENT']) && $_ENV['RAILWAY_ENVIRONMENT'] === 'production') {
                echo "Database connection failed. Please check your configuration.";
            } else {
                echo "Connection error: " . $exception->getMessage();
            }
        }
        return $this->conn;
    }

    // Test database connection
    public function testConnection() {
        $conn = $this->getConnection();
        if ($conn) {
            echo "✅ Database connection successful!\n";
            echo "Host: " . $this->host . "\n";
            echo "Database: " . $this->db_name . "\n";
            echo "User: " . $this->username . "\n";
            return true;
        } else {
            echo "❌ Database connection failed!\n";
            return false;
        }
    }
}
?>