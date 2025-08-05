<?php
// Set headers for JSON response
header('Content-Type: application/json');

// Include database configuration
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

// Initialize response array
$response = [
    'status' => 'error',
    'message' => 'An error occurred',
    'data' => []
];

try {
    // Create database connection
    $database = new Database();
    $db = $database->getConnection();
    
    // Initialize data array
    $data = [];
    
    // 1. Get user statistics
    $query = "SELECT 
        COUNT(*) as total_users,
        SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_users,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_users,
        SUM(CASE WHEN role = 'admin' OR role = 'super_admin' THEN 1 ELSE 0 END) as admin_users
        FROM users";
    $stmt = $db->query($query);
    $data = array_merge($data, $stmt->fetch(PDO::FETCH_ASSOC));
    
    // 2. Get donation statistics
    $query = "SELECT 
        COALESCE(SUM(amount), 0) as total_donations
        FROM donations";
    $stmt = $db->query($query);
    $data = array_merge($data, $stmt->fetch(PDO::FETCH_ASSOC));
    
    // 3. Get event statistics
    $query = "SELECT 
        COUNT(*) as upcoming_events
        FROM events 
        WHERE event_date >= CURDATE()";
    $stmt = $db->query($query);
    $data = array_merge($data, $stmt->fetch(PDO::FETCH_ASSOC));
    
    // 4. Get sermon statistics
    $query = "SELECT 
        COUNT(*) as total_sermons
        FROM sermons";
    $stmt = $db->query($query);
    $data = array_merge($data, $stmt->fetch(PDO::FETCH_ASSOC));
    
    // 5. Get trends (example with dummy data, replace with actual trend logic)
    $data['trends'] = [
        'users' => rand(0, 1) ? 'up' : 'down',
        'donations' => rand(0, 1) ? 'up' : 'down',
        'events' => rand(0, 1) ? 'up' : 'down'
    ];
    
    // 6. Get recent donations for chart (last 7 days)
    $query = "SELECT 
        DATE(created_at) as date, 
        COALESCE(SUM(amount), 0) as total
        FROM donations 
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        GROUP BY DATE(created_at)
        ORDER BY date ASC";
    $stmt = $db->query($query);
    $donationData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format chart data
    $labels = [];
    $amounts = [];
    
    // Fill in missing dates with 0
    $startDate = new DateTime('-6 days');
    $endDate = new DateTime();
    $interval = new DateInterval('P1D');
    $period = new DatePeriod($startDate, $interval, $endDate);
    
    $donationMap = [];
    foreach ($donationData as $row) {
        $donationMap[$row['date']] = (float)$row['total'];
    }
    
    foreach ($period as $date) {
        $dateStr = $date->format('Y-m-d');
        $labels[] = $date->format('M j');
        $amounts[] = $donationMap[$dateStr] ?? 0;
    }
    
    $data['chart'] = [
        'labels' => $labels,
        'data' => $amounts
    ];
    
    // Set success response
    $response = [
        'status' => 'success',
        'message' => 'Data retrieved successfully',
        'data' => $data
    ];
    
} catch (PDOException $e) {
    // Log error
    error_log('Database Error: ' . $e->getMessage());
    $response['message'] = 'Database error occurred';
    
} catch (Exception $e) {
    // Log error
    error_log('Error: ' . $e->getMessage());
    $response['message'] = 'An error occurred';
}

// Return JSON response
echo json_encode($response);
?>
