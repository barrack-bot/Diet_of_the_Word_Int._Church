<?php
require_once 'db_public.php';

// Check if events table exists
$sql = "SHOW TABLES LIKE 'events'";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    // Create events table if it doesn't exist
    $sql = "CREATE TABLE events (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        date DATE NOT NULL,
        time TIME NOT NULL,
        description TEXT,
        location VARCHAR(255),
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (mysqli_query($conn, $sql)) {
        echo "Events table created successfully\n";
    } else {
        echo "Error creating table: " . mysqli_error($conn) . "\n";
    }
} else {
    echo "Events table already exists\n";
}

// Check table structure
$sql = "DESCRIBE events";
$result = mysqli_query($conn, $sql);

if ($result) {
    echo "\nTable structure:\n";
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['Field'] . "\t" . $row['Type'] . "\n";
    }
}

// Insert sample data if table is empty
$sql = "SELECT COUNT(*) as count FROM events";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if ($row['count'] == 0) {
    $sql = "INSERT INTO events (title, date, time, description, location, image) VALUES 
        ('Easter Celebration Service', '2025-04-14', '10:00:00', 'Join us for a joyful Easter service with worship, a special message, and family activities. All are welcome!', 'Main Sanctuary', '/assets/images/event-easter.jpg'),
        ('Youth Outreach', '2025-04-20', '14:00:00', 'A fun afternoon of games, music, and community service for teens and young adults. Invite your friends!', 'Youth Hall', '/assets/images/event-youth.jpg'),
        ('Prayer Night', '2025-04-26', '19:00:00', 'An evening of worship and intercessory prayer for our church, city, and world. Everyone is encouraged to join.', 'Prayer Room', '/assets/images/event-prayer.jpg')";
    
    if (mysqli_query($conn, $sql)) {
        echo "\nSample events added successfully\n";
    } else {
        echo "Error adding sample events: " . mysqli_error($conn) . "\n";
    }
}
?>
