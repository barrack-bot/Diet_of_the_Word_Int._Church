<?php
// Enable error logging
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../../logs/php_errors.log');

// Create logs directory if it doesn't exist
if (!is_dir(__DIR__ . '/../../logs')) {
    mkdir(__DIR__ . '/../../logs', 0755, true);
}

header('Content-Type: application/json');

// Start session and check authentication
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'super_admin') {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit();
}

// Include database configuration
require_once __DIR__ . '/../../config/database.php';

$db = new Database();
$conn = $db->getConnection();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle different actions
try {
    $action = $_GET['action'] ?? '';

    if (empty($action)) {
        throw new Exception('No action specified');
    }

    switch ($action) {
        case 'get_events':
            getEvents($conn);
            break;
        case 'add_event':
            addEvent($conn);
            break;
        case 'update_event':
            updateEvent($conn);
            break;
        case 'delete_event':
            deleteEvent($conn);
            break;
        default:
            throw new Exception('Invalid action specified');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
    ]);
}

// Get all events
function getEvents($conn) {
    try {
        // First, verify the table exists
        $tableCheck = $conn->query("SHOW TABLES LIKE 'events'");
        if ($tableCheck->rowCount() == 0) {
            throw new Exception('The events table does not exist in the database.');
        }

        $query = "SELECT * FROM events ORDER BY event_date DESC, event_time DESC";
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception('Failed to prepare query: ' . implode(' ', $conn->errorInfo()));
        }
        
        $stmt->execute();
        
        $events = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $events[] = [
                'id' => $row['id'],
                'title' => htmlspecialchars($row['title'] ?? ''),
                'description' => htmlspecialchars($row['description'] ?? ''),
                'event_date' => $row['event_date'] ?? null,
                'event_time' => $row['event_time'],
                'location' => htmlspecialchars($row['location']),
                'status' => $row['status'],
                'created_at' => $row['created_at']
            ];
        }
        
        echo json_encode(['status' => 'success', 'data' => $events]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
}

// Add a new event
function addEvent($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate input
    if (empty($data['title']) || empty($data['event_date']) || empty($data['event_time'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Title, date, and time are required']);
        return;
    }
    
    try {
        $query = "INSERT INTO events (title, description, event_date, event_time, location, status, created_at) 
                 VALUES (:title, :description, :event_date, :event_time, :location, :status, NOW())";
        
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':description', $data['description'] ?? '');
        $stmt->bindParam(':event_date', $data['event_date']);
        $stmt->bindParam(':event_time', $data['event_time']);
        $stmt->bindParam(':location', $data['location'] ?? '');
        $stmt->bindValue(':status', $data['status'] ?? 'upcoming');
        
        if ($stmt->execute()) {
            $eventId = $conn->lastInsertId();
            echo json_encode([
                'status' => 'success', 
                'message' => 'Event added successfully',
                'event_id' => $eventId
            ]);
        } else {
            throw new Exception('Failed to add event');
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// Update an existing event
function updateEvent($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $eventId = $_GET['id'] ?? 0;
    
    if (empty($eventId)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Event ID is required']);
        return;
    }
    
    try {
        $query = "UPDATE events SET 
                 title = :title,
                 description = :description,
                 event_date = :event_date,
                 event_time = :event_time,
                 location = :location,
                 status = :status
                 WHERE id = :id";
        
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $eventId, PDO::PARAM_INT);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':description', $data['description'] ?? '');
        $stmt->bindParam(':event_date', $data['event_date']);
        $stmt->bindParam(':event_time', $data['event_time']);
        $stmt->bindParam(':location', $data['location'] ?? '');
        $stmt->bindValue(':status', $data['status'] ?? 'upcoming');
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Event updated successfully']);
        } else {
            throw new Exception('Failed to update event');
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// Delete an event
function deleteEvent($conn) {
    $eventId = $_GET['id'] ?? 0;
    
    if (empty($eventId)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Event ID is required']);
        return;
    }
    
    try {
        $query = "DELETE FROM events WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $eventId, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Event deleted successfully']);
        } else {
            throw new Exception('Failed to delete event');
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}
?>
