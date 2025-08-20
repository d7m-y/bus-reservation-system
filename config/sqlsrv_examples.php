<?php
/**
 * Native SQLSRV Functions Examples
 * Bus Seat Reservation Web Application
 */

class SQLSRVExamples {
    private $serverName = 'localhost';
    private $database = 'BusSeatReservation';
    private $username = '';
    private $password = '';
    private $connection;
    
    /**
     * Establish connection using native SQLSRV functions
     * @return resource|false
     */
    public function connect() {
        $connectionInfo = array(
            "Database" => $this->database,
            "UID" => $this->username,
            "PWD" => $this->password,
            "CharacterSet" => "UTF-8"
        );
        
        $this->connection = sqlsrv_connect($this->serverName, $connectionInfo);
        
        if ($this->connection === false) {
            die(print_r(sqlsrv_errors(), true));
        }
        
        return $this->connection;
    }
    
    /**
     * Close the connection
     */
    public function disconnect() {
        if ($this->connection) {
            sqlsrv_close($this->connection);
        }
    }
    
    /**
     * Example: Get all buses using SQLSRV
     * @return array
     */
    public function getAllBuses() {
        $this->connect();
        
        $sql = "SELECT id, bus_number, route, total_seats, departure_time FROM buses ORDER BY bus_number";
        $stmt = sqlsrv_query($this->connection, $sql);
        
        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }
        
        $buses = array();
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $buses[] = $row;
        }
        
        sqlsrv_free_stmt($stmt);
        $this->disconnect();
        
        return $buses;
    }
    
    /**
     * Example: Get available seats using prepared statement
     * @param int $busId
     * @return array
     */
    public function getAvailableSeats($busId) {
        $this->connect();
        
        $sql = "SELECT seat_number FROM seats WHERE bus_id = ? AND is_reserved = 0 ORDER BY seat_number";
        $params = array($busId);
        
        $stmt = sqlsrv_prepare($this->connection, $sql, $params);
        
        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }
        
        if (sqlsrv_execute($stmt) === false) {
            die(print_r(sqlsrv_errors(), true));
        }
        
        $seats = array();
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $seats[] = $row;
        }
        
        sqlsrv_free_stmt($stmt);
        $this->disconnect();
        
        return $seats;
    }
    
    /**
     * Example: Reserve seat with transaction using SQLSRV
     * @param int $busId
     * @param int $seatNumber
     * @param string $passengerName
     * @param string $passengerEmail
     * @return bool
     */
    public function reserveSeat($busId, $seatNumber, $passengerName, $passengerEmail) {
        $this->connect();
        
        // Begin transaction
        if (sqlsrv_begin_transaction($this->connection) === false) {
            die(print_r(sqlsrv_errors(), true));
        }
        
        try {
            // Check if seat is available
            $checkSql = "SELECT COUNT(*) as count FROM seats WHERE bus_id = ? AND seat_number = ? AND is_reserved = 0";
            $checkParams = array($busId, $seatNumber);
            $checkStmt = sqlsrv_prepare($this->connection, $checkSql, $checkParams);
            
            if (sqlsrv_execute($checkStmt) === false) {
                throw new Exception("Error checking seat availability");
            }
            
            $row = sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC);
            if ($row['count'] == 0) {
                throw new Exception("Seat is not available");
            }
            
            sqlsrv_free_stmt($checkStmt);
            
            // Reserve the seat
            $reserveSql = "UPDATE seats SET is_reserved = 1, passenger_name = ?, passenger_email = ?, reservation_date = GETDATE() WHERE bus_id = ? AND seat_number = ?";
            $reserveParams = array($passengerName, $passengerEmail, $busId, $seatNumber);
            $reserveStmt = sqlsrv_prepare($this->connection, $reserveSql, $reserveParams);
            
            if (sqlsrv_execute($reserveStmt) === false) {
                throw new Exception("Error reserving seat");
            }
            
            sqlsrv_free_stmt($reserveStmt);
            
            // Commit transaction
            if (sqlsrv_commit($this->connection) === false) {
                throw new Exception("Error committing transaction");
            }
            
            $this->disconnect();
            return true;
            
        } catch (Exception $e) {
            // Rollback transaction
            sqlsrv_rollback($this->connection);
            echo "Reservation Error: " . $e->getMessage();
            $this->disconnect();
            return false;
        }
    }
    
    /**
     * Example: Get bus statistics using SQLSRV
     * @return array
     */
    public function getBusStatistics() {
        $this->connect();
        
        $sql = "SELECT 
                    b.id,
                    b.bus_number,
                    b.route,
                    b.total_seats,
                    COUNT(s.id) as reserved_seats,
                    (b.total_seats - COUNT(s.id)) as available_seats,
                    CAST(COUNT(s.id) * 100.0 / b.total_seats AS DECIMAL(5,2)) as occupancy_rate
                FROM buses b
                LEFT JOIN seats s ON b.id = s.bus_id AND s.is_reserved = 1
                GROUP BY b.id, b.bus_number, b.route, b.total_seats
                ORDER BY b.bus_number";
        
        $stmt = sqlsrv_query($this->connection, $sql);
        
        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }
        
        $statistics = array();
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $statistics[] = $row;
        }
        
        sqlsrv_free_stmt($stmt);
        $this->disconnect();
        
        return $statistics;
    }
    
    /**
     * Example: Search reservations with date filtering
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getReservationsByDateRange($startDate, $endDate) {
        $this->connect();
        
        $sql = "SELECT 
                    s.seat_number,
                    s.passenger_name,
                    s.passenger_email,
                    s.reservation_date,
                    b.bus_number,
                    b.route
                FROM seats s
                INNER JOIN buses b ON s.bus_id = b.id
                WHERE s.is_reserved = 1 
                AND s.reservation_date >= ? 
                AND s.reservation_date <= ?
                ORDER BY s.reservation_date DESC";
        
        $params = array($startDate, $endDate);
        $stmt = sqlsrv_prepare($this->connection, $sql, $params);
        
        if (sqlsrv_execute($stmt) === false) {
            die(print_r(sqlsrv_errors(), true));
        }
        
        $reservations = array();
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            // Format date for display
            if ($row['reservation_date']) {
                $row['reservation_date'] = $row['reservation_date']->format('Y-m-d H:i:s');
            }
            $reservations[] = $row;
        }
        
        sqlsrv_free_stmt($stmt);
        $this->disconnect();
        
        return $reservations;
    }
    
    /**
     * Example: Cancel reservation
     * @param int $busId
     * @param int $seatNumber
     * @return bool
     */
    public function cancelReservation($busId, $seatNumber) {
        $this->connect();
        
        $sql = "UPDATE seats SET 
                is_reserved = 0, 
                passenger_name = NULL, 
                passenger_email = NULL, 
                reservation_date = NULL 
                WHERE bus_id = ? AND seat_number = ? AND is_reserved = 1";
        
        $params = array($busId, $seatNumber);
        $stmt = sqlsrv_prepare($this->connection, $sql, $params);
        
        if (sqlsrv_execute($stmt) === false) {
            echo "Error canceling reservation: ";
            print_r(sqlsrv_errors());
            $this->disconnect();
            return false;
        }
        
        $rowsAffected = sqlsrv_rows_affected($stmt);
        sqlsrv_free_stmt($stmt);
        $this->disconnect();
        
        return $rowsAffected > 0;
    }
}

// Usage examples:
/*
$sqlsrv = new SQLSRVExamples();

// Get all buses
$buses = $sqlsrv->getAllBuses();
echo "Buses: " . json_encode($buses) . "\n";

// Get available seats for bus ID 1
$availableSeats = $sqlsrv->getAvailableSeats(1);
echo "Available seats: " . json_encode($availableSeats) . "\n";

// Reserve a seat
$success = $sqlsrv->reserveSeat(1, 10, 'Jane Smith', 'jane@example.com');
echo "Reservation success: " . ($success ? 'Yes' : 'No') . "\n";

// Get bus statistics
$stats = $sqlsrv->getBusStatistics();
echo "Bus statistics: " . json_encode($stats) . "\n";

// Get reservations for date range
$reservations = $sqlsrv->getReservationsByDateRange('2024-01-01', '2024-12-31');
echo "Reservations: " . json_encode($reservations) . "\n";

// Cancel a reservation
$canceled = $sqlsrv->cancelReservation(1, 10);
echo "Cancellation success: " . ($canceled ? 'Yes' : 'No') . "\n";
*/
?>