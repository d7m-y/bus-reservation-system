<?php
/**
 * SQL Server Database Configuration using PDO
 * Bus Seat Reservation Web Application
 */

class DatabaseSQLServer {
    private $host = 'localhost';
    private $database = 'bus_reservation';
    private $username = ''; // Leave empty for Windows Authentication, or set 'sa' for SQL Server auth
    private $password = ''; // Set your SQL Server password here if using SQL Server auth
    private $connection;
    
    /**
     * Get PDO connection to SQL Server
     * @return PDO|null
     */
    public function getConnection() {
        $this->connection = null;
        
        try {
            // PDO connection string for SQL Server
            $dsn = "sqlsrv:Server={$this->host};Database={$this->database}";
            
            // PDO options for SQL Server
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch(PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
        }
        
        return $this->connection;
    }
    
    /**
     * Example: Get all buses using PDO
     * @return array
     */
    public function getAllBuses() {
        $query = "SELECT id, name as bus_number, name as route, total_seats, created_at as departure_time FROM buses ORDER BY name";
        
        try {
            $stmt = $this->getConnection()->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            echo "Query Error: " . $e->getMessage();
            return [];
        }
    }
    
    /**
     * Example: Get available seats for a specific bus
     * @param int $busId
     * @return array
     */
    public function getAvailableSeats($busId) {
        $query = "SELECT seat_number FROM seats 
                 WHERE bus_id = :bus_id AND is_reserved = 0 
                 ORDER BY seat_number";
        
        try {
            $stmt = $this->getConnection()->prepare($query);
            $stmt->bindParam(':bus_id', $busId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            echo "Query Error: " . $e->getMessage();
            return [];
        }
    }
    
    /**
     * Example: Reserve a seat using PDO transaction
     * @param int $busId
     * @param int $seatNumber
     * @param string $passengerName
     * @param string $passengerEmail
     * @return bool
     */
    public function reserveSeat($busId, $seatNumber, $passengerName, $passengerEmail) {
        $conn = $this->getConnection();
        
        try {
            // Start transaction
            $conn->beginTransaction();
            
            // Check if seat is available
            $checkQuery = "SELECT COUNT(*) FROM seats 
                          WHERE bus_id = :bus_id AND seat_number = :seat_number AND is_reserved = 0";
            $checkStmt = $conn->prepare($checkQuery);
            $checkStmt->bindParam(':bus_id', $busId, PDO::PARAM_INT);
            $checkStmt->bindParam(':seat_number', $seatNumber, PDO::PARAM_INT);
            $checkStmt->execute();
            
            if ($checkStmt->fetchColumn() == 0) {
                throw new Exception("Seat is not available");
            }
            
            // Reserve the seat
            $reserveQuery = "UPDATE seats SET is_reserved = 1, passenger_name = :passenger_name, 
                            passenger_email = :passenger_email, reservation_date = GETDATE() 
                            WHERE bus_id = :bus_id AND seat_number = :seat_number";
            $reserveStmt = $conn->prepare($reserveQuery);
            $reserveStmt->bindParam(':bus_id', $busId, PDO::PARAM_INT);
            $reserveStmt->bindParam(':seat_number', $seatNumber, PDO::PARAM_INT);
            $reserveStmt->bindParam(':passenger_name', $passengerName, PDO::PARAM_STR);
            $reserveStmt->bindParam(':passenger_email', $passengerEmail, PDO::PARAM_STR);
            $reserveStmt->execute();
            
            // Commit transaction
            $conn->commit();
            return true;
            
        } catch(Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            echo "Reservation Error: " . $e->getMessage();
            return false;
        }
    }
    
    /**
     * Example: Get reservation details
     * @param int $busId
     * @param int $seatNumber
     * @return array|null
     */
    public function getReservationDetails($busId, $seatNumber) {
        $query = "SELECT s.*, b.bus_number, b.route 
                 FROM seats s 
                 INNER JOIN buses b ON s.bus_id = b.id 
                 WHERE s.bus_id = :bus_id AND s.seat_number = :seat_number AND s.is_reserved = 1";
        
        try {
            $stmt = $this->getConnection()->prepare($query);
            $stmt->bindParam(':bus_id', $busId, PDO::PARAM_INT);
            $stmt->bindParam(':seat_number', $seatNumber, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch(PDOException $e) {
            echo "Query Error: " . $e->getMessage();
            return null;
        }
    }
}

// Usage example:
/*
$db = new DatabaseSQLServer();

// Get all buses
$buses = $db->getAllBuses();

// Get available seats for bus ID 1
$availableSeats = $db->getAvailableSeats(1);

// Reserve a seat
$success = $db->reserveSeat(1, 15, 'John Doe', 'john@example.com');

// Get reservation details
$reservation = $db->getReservationDetails(1, 15);
*/
?>