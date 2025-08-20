<?php
/**
 * SQL Server Database Configuration
 * Bus Seat Reservation Web Application
 */

class Database {
    private $host = 'localhost';
    private $database = 'bus_reservation';
    private $username = ''; // Leave empty for Windows Authentication
    private $password = ''; // Leave empty for Windows Authentication
    private $connection;
    
    /**
     * Get PDO connection to SQL Server
     * @return PDO|null
     */
    public function getConnection() {
        if ($this->connection !== null) {
            return $this->connection;
        }
        
        try {
            // Try Windows Authentication first
            $dsn = "sqlsrv:Server={$this->host};Database={$this->database};TrustServerCertificate=true";
            
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
            
            // Initialize database tables if they don't exist
            $this->initializeTables();
            
        } catch(PDOException $e) {
            // If Windows Auth fails, try SQL Server Authentication with 'sa'
            try {
                $this->username = 'sa';
                $this->password = 'YourPassword123'; // Change this to your SQL Server password
                $this->connection = new PDO($dsn, $this->username, $this->password, $options);
                $this->initializeTables();
            } catch(PDOException $e2) {
                echo "Connection Error: " . $e2->getMessage();
                return null;
            }
        }
        
        return $this->connection;
    }
    
    /**
     * Initialize database tables
     */
    private function initializeTables() {
        $conn = $this->connection;
        
        try {
            // Create buses table
            $busesTable = "
                IF NOT EXISTS (SELECT * FROM sysobjects WHERE name='buses' AND xtype='U')
                CREATE TABLE buses (
                    id INT IDENTITY(1,1) PRIMARY KEY,
                    name NVARCHAR(100) NOT NULL,
                    total_seats INT DEFAULT 40,
                    created_at DATETIME DEFAULT GETDATE()
                )
            ";
            $conn->exec($busesTable);
            
            // Create reservations table
            $reservationsTable = "
                IF NOT EXISTS (SELECT * FROM sysobjects WHERE name='reservations' AND xtype='U')
                CREATE TABLE reservations (
                    id INT IDENTITY(1,1) PRIMARY KEY,
                    bus_id INT NOT NULL,
                    seat_number INT NOT NULL,
                    passenger_name NVARCHAR(100) NOT NULL,
                    passenger_email NVARCHAR(100),
                    passenger_phone NVARCHAR(20),
                    reservation_date DATETIME DEFAULT GETDATE(),
                    status NVARCHAR(20) DEFAULT 'confirmed',
                    FOREIGN KEY (bus_id) REFERENCES buses(id)
                )
            ";
            $conn->exec($reservationsTable);
            
            // Insert sample buses if table is empty
            $checkBuses = $conn->query("SELECT COUNT(*) as count FROM buses")->fetch();
            if ($checkBuses['count'] == 0) {
                $sampleBuses = [
                    "Express Bus A - Route: City Center to Airport",
                    "Express Bus B - Route: Downtown to University",
                    "Express Bus C - Route: Mall to Beach Resort",
                    "Express Bus D - Route: Station to Business District"
                ];
                
                $stmt = $conn->prepare("INSERT INTO buses (name) VALUES (?)");
                foreach ($sampleBuses as $busName) {
                    $stmt->execute([$busName]);
                }
            }
            
        } catch(PDOException $e) {
            echo "Table initialization error: " . $e->getMessage();
        }
    }
    
    /**
     * Get all buses
     * @return array
     */
    public function getAllBuses() {
        try {
            $stmt = $this->getConnection()->query("SELECT id, name, total_seats, created_at FROM buses ORDER BY name");
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            echo "Query Error: " . $e->getMessage();
            return [];
        }
    }
    
    /**
     * Get reservations for a specific bus
     * @param int $busId
     * @return array
     */
    public function getReservations($busId = null) {
        try {
            if ($busId) {
                $stmt = $this->getConnection()->prepare(
                    "SELECT r.*, b.name as bus_name 
                     FROM reservations r 
                     JOIN buses b ON r.bus_id = b.id 
                     WHERE r.bus_id = ? 
                     ORDER BY r.seat_number"
                );
                $stmt->execute([$busId]);
            } else {
                $stmt = $this->getConnection()->query(
                    "SELECT r.*, b.name as bus_name 
                     FROM reservations r 
                     JOIN buses b ON r.bus_id = b.id 
                     ORDER BY r.reservation_date DESC"
                );
            }
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            echo "Query Error: " . $e->getMessage();
            return [];
        }
    }
    
    /**
     * Create a new reservation
     * @param array $data
     * @return bool
     */
    public function createReservation($data) {
        try {
            $stmt = $this->getConnection()->prepare(
                "INSERT INTO reservations (bus_id, seat_number, passenger_name, passenger_email, passenger_phone) 
                 VALUES (?, ?, ?, ?, ?)"
            );
            return $stmt->execute([
                $data['bus_id'],
                $data['seat_number'],
                $data['passenger_name'],
                $data['passenger_email'] ?? '',
                $data['passenger_phone'] ?? ''
            ]);
        } catch(PDOException $e) {
            echo "Insert Error: " . $e->getMessage();
            return false;
        }
    }
    
    /**
     * Check if seat is available
     * @param int $busId
     * @param int $seatNumber
     * @return bool
     */
    public function isSeatAvailable($busId, $seatNumber) {
        try {
            $stmt = $this->getConnection()->prepare(
                "SELECT COUNT(*) as count FROM reservations WHERE bus_id = ? AND seat_number = ?"
            );
            $stmt->execute([$busId, $seatNumber]);
            $result = $stmt->fetch();
            return $result['count'] == 0;
        } catch(PDOException $e) {
            echo "Query Error: " . $e->getMessage();
            return false;
        }
    }
}
?>