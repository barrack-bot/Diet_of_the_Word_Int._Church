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
    
    // Get recent activities (last 10)
    $query = "SELECT 
        a.id,
        a.user_id,
        u.full_name as user_name,
        a.activity_type as type,
        a.description,
        a.created_at,
        a.metadata
        FROM activities a
        JOIN users u ON a.user_id = u.id
        ORDER BY a.created_at DESC
        LIMIT 10";
    
    $stmt = $db->query($query);
    $activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Map activity types to icons and titles
    $activityMap = [
        'login' => [
            'icon' => 'sign-in-alt',
            'title' => 'User Login',
            'class' => 'bg-green-100 text-green-800'
        ],
        'user_created' => [
            'icon' => 'user-plus',
            'title' => 'New User',
            'class' => 'bg-blue-100 text-blue-800'
        ],
        'donation' => [
            'icon' => 'donate',
            'title' => 'New Donation',
            'class' => 'bg-purple-100 text-purple-800'
        ],
        'event' => [
            'icon' => 'calendar-alt',
            'title' => 'Event Update',
            'class' => 'bg-yellow-100 text-yellow-800'
        ],
        'sermon' => [
            'icon' => 'file-audio',
            'title' => 'New Sermon',
            'class' => 'bg-indigo-100 text-indigo-800'
        ]
    ];
    
    // Format activities
    $formattedActivities = [];
    foreach ($activities as $activity) {
        $metadata = json_decode($activity['metadata'] ?? '[]', true);
        $activityType = $activity['type'];
        $activityInfo = $activityMap[$activityType] ?? [
            'icon' => 'info-circle',
            'title' => 'Activity',
            'class' => 'bg-gray-100 text-gray-800'
        ];
        
        $description = $activity['description'];
        if (empty($description) && isset($metadata['description'])) {
            $description = $metadata['description'];
        }
        
        $formattedActivities[] = [
            'id' => $activity['id'],
            'user_id' => $activity['user_id'],
            'user_name' => $activity['user_name'],
            'type' => $activityType,
            'icon' => $activityInfo['icon'],
            'title' => $activityInfo['title'],
            'description' => $description,
            'created_at' => $activity['created_at'],
            'class' => $activityInfo['class']
        ];
    }
    
    // Set success response
    $response = [
        'status' => 'success',
        'message' => 'Activities retrieved successfully',
        'data' => $formattedActivities
    ];
    
} catch (PDOException $e) {
    // Log error
    error_log('Database Error: ' . $e->getMessage());
    $response['message'] = 'Database error occurred';
    
    // Return sample data in case of error
    $response['data'] = getSampleActivities();
    
} catch (Exception $e) {
    // Log error
    error_log('Error: ' . $e->getMessage());
    $response['message'] = 'An error occurred';
    
    // Return sample data in case of error
    $response['data'] = getSampleActivities();
}

// Return JSON response
echo json_encode($response);

/**
 * Generate sample activities for fallback
 */
function getSampleActivities() {
    $sampleActivities = [
        [
            'id' => 1,
            'user_id' => 1,
            'user_name' => 'System',
            'type' => 'system',
            'icon' => 'info-circle',
            'title' => 'System Notification',
            'description' => 'Welcome to your new dashboard!',
            'created_at' => date('Y-m-d H:i:s'),
            'class' => 'bg-gray-100 text-gray-800'
        ],
        [
            'id' => 2,
            'user_id' => 1,
            'user_name' => 'Admin',
            'type' => 'login',
            'icon' => 'sign-in-alt',
            'title' => 'User Login',
            'description' => 'Successfully logged in',
            'created_at' => date('Y-m-d H:i:s', strtotime('-5 minutes')),
            'class' => 'bg-green-100 text-green-800'
        ]
    ];
    
    return $sampleActivities;
}
?>
