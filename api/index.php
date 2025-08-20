<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once '../config/database_mysql.php';

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

$database = new Database();
$db = $database->getConnection();

$request_method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Handle both direct API calls and calls through index.php
if (strpos($path, '/api/index.php/') !== false) {
    // Extract path after /api/index.php/
    $path = substr($path, strpos($path, '/api/index.php/') + 15);
} elseif (strpos($path, '/api/') !== false) {
    // Extract path after /api/
    $path = substr($path, strpos($path, '/api/') + 5);
}

$path_parts = explode('/', trim($path, '/'));

// Remove empty parts
$path_parts = array_filter($path_parts, function($part) {
    return $part !== '';
});
$path_parts = array_values($path_parts); // Re-index array

try {
    switch ($request_method) {
        case 'POST':
            if ($path_parts[0] === 'bus' && count($path_parts) === 1) {
                // POST /bus - Create new bus
                createBus($db);
            } elseif ($path_parts[0] === 'bus' && count($path_parts) === 3 && $path_parts[2] === 'reserve') {
                // POST /bus/:id/reserve - Reserve seats
                $bus_id = intval($path_parts[1]);
                reserveSeats($db, $bus_id);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Endpoint not found']);
            }
            break;
            
        case 'GET':
            if (count($path_parts) === 1 && $path_parts[0] === 'buses') {
                // GET /buses - Get all buses
                getAllBuses($db);
            } elseif ($path_parts[0] === 'bus' && count($path_parts) === 2) {
                // GET /bus/:id - Get bus details
                $bus_id = intval($path_parts[1]);
                getBusDetails($db, $bus_id);
            } elseif ($path_parts[0] === 'bus' && count($path_parts) === 3 && $path_parts[2] === 'reservations') {
                // GET /bus/:id/reservations - Get bus reservations
                $bus_id = intval($path_parts[1]);
                getBusReservations($db, $bus_id);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Endpoint not found']);
            }
            break;
            
        case 'DELETE':
            if ($path_parts[0] === 'bus' && count($path_parts) === 2) {
                // DELETE /bus/:id - Delete bus
                $bus_id = intval($path_parts[1]);
                deleteBus($db, $bus_id);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Endpoint not found']);
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error: ' . $e->getMessage()]);
}

function createBus($db) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['name']) || empty(trim($input['name']))) {
        http_response_code(400);
        echo json_encode(['error' => 'Bus name is required']);
        return;
    }
    
    $name = trim($input['name']);
    
    try {
        $query = "INSERT INTO buses (name) VALUES (:name)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $name);
        
        if ($stmt->execute()) {
            $bus_id = $db->lastInsertId();
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'bus_id' => $bus_id,
                'url' => '/reserve/bus/' . $bus_id,
                'message' => 'Bus created successfully'
            ]);
        } else {
            throw new Exception('Failed to create bus');
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

function getBusDetails($db, $bus_id) {
    try {
        // Get bus information
        $query = "SELECT * FROM buses WHERE id = :bus_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':bus_id', $bus_id);
        $stmt->execute();
        
        $bus = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$bus) {
            http_response_code(404);
            echo json_encode(['error' => 'Bus not found']);
            return;
        }
        
        // Get reserved seats
        $query = "SELECT seat_number FROM reservations WHERE bus_id = :bus_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':bus_id', $bus_id);
        $stmt->execute();
        
        $reserved_seats = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $reserved_seats[] = intval($row['seat_number']);
        }
        
        echo json_encode([
            'success' => true,
            'bus' => $bus,
            'reserved_seats' => $reserved_seats,
            'total_seats' => 45
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

function reserveSeats($db, $bus_id) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate input
    $required_fields = ['first_name', 'last_name', 'id_number', 'phone_number'];
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty(trim($input[$field]))) {
            http_response_code(400);
            echo json_encode(['error' => ucfirst(str_replace('_', ' ', $field)) . ' is required']);
            return;
        }
    }
    
    // Validate seats separately since it's an array
    if (!isset($input['seats']) || !is_array($input['seats']) || empty($input['seats'])) {
        http_response_code(400);
        echo json_encode(['error' => 'At least one seat must be selected']);
        return;
    }
    
    $seats = $input['seats'];
    $first_name = trim($input['first_name']);
    $last_name = trim($input['last_name']);
    $id_number = trim($input['id_number']);
    $phone_number = trim($input['phone_number']);
    
    try {
        // Check if bus exists
        $query = "SELECT id FROM buses WHERE id = :bus_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':bus_id', $bus_id);
        $stmt->execute();
        
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['error' => 'Bus not found']);
            return;
        }
        
        // Start transaction
        $db->beginTransaction();
        
        // Check if any seats are already reserved
        $placeholders = str_repeat('?,', count($seats) - 1) . '?';
        $query = "SELECT seat_number FROM reservations WHERE bus_id = ? AND seat_number IN ($placeholders)";
        $stmt = $db->prepare($query);
        $params = array_merge([$bus_id], $seats);
        $stmt->execute($params);
        
        $already_reserved = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $already_reserved[] = $row['seat_number'];
        }
        
        if (!empty($already_reserved)) {
            $db->rollBack();
            http_response_code(409);
            echo json_encode([
                'error' => 'Some seats are already reserved',
                'reserved_seats' => $already_reserved
            ]);
            return;
        }
        
        // Reserve all seats
        $query = "INSERT INTO reservations (bus_id, seat_number, first_name, last_name, id_number, phone_number) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        
        foreach ($seats as $seat) {
            $stmt->execute([$bus_id, $seat, $first_name, $last_name, $id_number, $phone_number]);
        }
        
        $db->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Seats reserved successfully',
            'reserved_seats' => $seats,
            'passenger' => [
                'name' => $first_name . ' ' . $last_name,
                'id_number' => $id_number,
                'phone_number' => $phone_number
            ]
        ]);
        
    } catch (Exception $e) {
        $db->rollBack();
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

function deleteBus($db, $bus_id) {
    try {
        // Check if bus exists
        $query = "SELECT id FROM buses WHERE id = :bus_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':bus_id', $bus_id);
        $stmt->execute();
        
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['error' => 'Bus not found']);
            return;
        }
        
        // Start transaction
        $db->beginTransaction();
        
        // Delete all reservations for this bus first
        $query = "DELETE FROM reservations WHERE bus_id = :bus_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':bus_id', $bus_id);
        $stmt->execute();
        
        // Delete the bus
        $query = "DELETE FROM buses WHERE id = :bus_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':bus_id', $bus_id);
        $stmt->execute();
        
        $db->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Bus and all its reservations deleted successfully'
        ]);
        
    } catch (Exception $e) {
        $db->rollBack();
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

function getBusReservations($db, $bus_id) {
    try {
        // Check if bus exists
        $query = "SELECT name FROM buses WHERE id = :bus_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':bus_id', $bus_id);
        $stmt->execute();
        
        $bus = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$bus) {
            http_response_code(404);
            echo json_encode(['error' => 'Bus not found']);
            return;
        }
        
        // Get all reservations for this bus
        $query = "SELECT seat_number, first_name, last_name, id_number, phone_number, created_at 
                  FROM reservations 
                  WHERE bus_id = :bus_id 
                  ORDER BY seat_number ASC";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':bus_id', $bus_id);
        $stmt->execute();
        
        $reservations = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $reservations[] = [
                'seat_number' => intval($row['seat_number']),
                'first_name' => $row['first_name'],
                'last_name' => $row['last_name'],
                'id_number' => $row['id_number'],
                'phone_number' => $row['phone_number'],
                'created_at' => $row['created_at']
            ];
        }
        
        echo json_encode([
            'success' => true,
            'bus_name' => $bus['name'],
            'reservations' => $reservations,
            'total_reservations' => count($reservations)
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

function getAllBuses($db) {
    try {
        $query = "SELECT id, name, created_at FROM buses ORDER BY created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $buses = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $buses[] = [
                'id' => intval($row['id']),
                'name' => $row['name'],
                'created_at' => $row['created_at']
            ];
        }
        
        echo json_encode([
            'success' => true,
            'buses' => $buses,
            'total_buses' => count($buses)
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}
?>