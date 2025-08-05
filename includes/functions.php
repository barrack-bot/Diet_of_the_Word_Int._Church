<?php
// Helper to get image path from assets/images
function get_image_path($img) {
  $base = '';
  if (strpos($img, $base . '/assets/images/') === 0) {
    return $img;
  }
  if (strpos($img, '/assets/images/') === 0) {
    return $base . $img;
  }
  return $base . '/assets/images/' . ltrim($img, '/');
}
// Function to get events from database
function get_events() {
    global $conn, $events;
    $db_events = [];
    
    // Try to get events from database if connection exists
    if ($conn !== null) {
        try {
            $sql = "SELECT * FROM events WHERE date >= CURDATE() ORDER BY date ASC";
            $result = mysqli_query($conn, $sql);
            
            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $db_events[] = [
                        'id' => $row['id'],
                        'title' => $row['title'],
                        'date' => $row['date'],
                        'time' => $row['time'],
                        'description' => $row['description'],
                        'location' => $row['location'],
                        'image' => $row['image']
                    ];
                }
            }
        } catch (Exception $e) {
            error_log('Error fetching events from database: ' . $e->getMessage());
        }
    }
    
    // If we got events from database, return them
    if (!empty($db_events)) {
        return $db_events;
    }
    
    // Otherwise, fall back to the static events array
    if (isset($events) && !empty($events)) {
        return $events;
    }
    
    // Last resort: return empty array
    return [];
}

// Shared data arrays for events, sermons, and devotions

$events = [
  [
    'date' => 'Sun, Apr 14',
    'time' => '10:00 AM',
    'title' => 'Easter Celebration Service',
    'desc' => 'Join us for a joyful Easter service with worship, a special message, and family activities. All are welcome!',
    'color' => 'brandBlue',
    'month' => 'April',
    'location' => 'Main Sanctuary',
    'category' => 'Worship',
    'img' => '/assets/images/event-easter.jpg',
    'map' => 'https://maps.google.com/?q=Main+Sanctuary',
  ],
  [
    'date' => 'Sat, Apr 20',
    'time' => '2:00 PM',
    'title' => 'Youth Outreach',
    'desc' => 'A fun afternoon of games, music, and community service for teens and young adults. Invite your friends!',
    'color' => 'brandGold',
    'month' => 'April',
    'location' => 'Youth Hall',
    'category' => 'Youth',
    'img' => '/assets/images/event-youth.jpg',
    'map' => 'https://maps.google.com/?q=Youth+Hall',
  ],
  [
    'date' => 'Fri, Apr 26',
    'time' => '7:00 PM',
    'title' => 'Prayer Night',
    'desc' => 'An evening of worship and intercessory prayer for our church, city, and world. Everyone is encouraged to join.',
    'color' => 'brandPurple',
    'month' => 'April',
    'location' => 'Prayer Room',
    'category' => 'Prayer',
    'img' => '/assets/images/event-prayer.jpg',
    'map' => 'https://maps.google.com/?q=Prayer+Room',
  ],
  [
    'date' => 'Sun, May 5',
    'time' => '10:00 AM',
    'title' => 'Family Sunday',
    'desc' => 'A special service for families with activities for all ages.',
    'color' => 'brandBlue',
    'month' => 'May',
    'location' => 'Main Sanctuary',
    'category' => 'Family',
    'img' => '/assets/images/event-family.jpg',
    'map' => 'https://maps.google.com/?q=Main+Sanctuary',
  ],
  [
    'date' => 'Sat, May 18',
    'time' => '3:00 PM',
    'title' => 'Community Clean-Up',
    'desc' => 'Join us as we serve our neighborhood with a community clean-up event.',
    'color' => 'brandGold',
    'month' => 'May',
    'location' => 'Church Parking Lot',
    'category' => 'Outreach',
    'img' => '/assets/images/event-cleanup.jpg',
    'map' => 'https://maps.google.com/?q=Church+Parking+Lot',
  ],
];

// List of Unsplash images for events
$event_unsplash_images = [
  '/assets/images/events/unsplash1.jpg', // Replace with actual downloaded Unsplash images
  '/assets/images/events/unsplash2.jpg',
  '/assets/images/events/unsplash3.jpg',
  '/assets/images/events/unsplash4.jpg',
  '/assets/images/events/unsplash5.jpg',
  '/assets/images/events/unsplash6.jpg',
];
// Assign a random Unsplash image to each event if needed
foreach ($events as $i => $event) {
  if (empty($event['img']) || strpos($event['img'], 'Diet logo') !== false) {
    $events[$i]['img'] = $event_unsplash_images[array_rand($event_unsplash_images)];
  }
}

$sermons = [
  [
    'title' => 'The Power of Faith',
    'desc' => 'Discover how faith can move mountains and transform lives in this inspiring message.',
    'img' => '/assets/images/Diet logo 2.png',
    'alt' => 'The Power of Faith sermon',
    'youtube' => 'dQw4w9WgXcQ', // sample YouTube video ID
  ],
  [
    'title' => 'Walking in Love',
    'desc' => "A practical guide to living out Christ's love in our daily relationships.",
    'img' => '/assets/images/Diet logo 2.png',
    'alt' => 'Walking in Love sermon',
    'youtube' => 'eVTXPUF4Oz4',
  ],
  [
    'title' => 'Hope in Uncertain Times',
    'desc' => "Encouragement and hope from God's Word for challenging seasons.",
    'img' => '/assets/images/Diet logo 2.png',
    'alt' => 'Hope in Uncertain Times sermon',
    'youtube' => 'l482T0yNkeo',
  ],
  [
    'title' => 'Devoted to Prayer',
    'desc' => "The importance and power of prayer in the believer's life.",
    'img' => '/assets/images/Diet logo 2.png',
    'alt' => 'Devoted to Prayer sermon',
    'youtube' => 'VYOjWnS4cMY',
  ],
  [
    'title' => 'Living with Purpose',
    'desc' => 'Find your God-given purpose and live it out with passion and faith.',
    'img' => '/assets/images/Diet logo 2.png',
    'alt' => 'Living with Purpose sermon',
    'youtube' => 'hTWKbfoikeg',
  ],
  [
    'title' => 'Grace for Today',
    'desc' => 'Experience the daily grace of God in every circumstance of life.',
    'img' => '/assets/images/Diet logo 2.png',
    'alt' => 'Grace for Today sermon',
    'youtube' => 'ktvTqknDobU',
  ],
];

$devotions = [
  [
    'title' => 'Sunrise at the Cross',
    'desc' => "A new day dawns with hope at the cross.",
    'img' => '/assets/images/devotions/cross-mountain-sunrise.jpg',
    'alt' => 'Cross on mountain at sunrise',
  ],
  [
    'title' => 'Worship Jesus',
    'desc' => "Lift your hands and heart in worship to Jesus.",
    'img' => '/assets/images/devotions/jesus-worship.jpg', // Make sure this file exists!
    'alt' => 'People worshipping Jesus',
  ],
  [
    'title' => 'Jesus Saves',
    'desc' => "A reminder that Jesus saves, wherever you are.",
    'img' => '/assets/images/devotions/jesus-saves-building.jpg', // Make sure this file exists!
    'alt' => 'Jesus Saves sign on building',
  ],
  [
    'title' => 'Jesus Graffiti',
    'desc' => "The name of Jesus shines everywhere.",
    'img' => '/assets/images/devotions/jesus-graffiti.jpg', // Make sure this file exists!
    'alt' => 'Jesus graffiti wall',
  ],
];

// Helper to get the uploads playlist ID for the channel
function get_uploads_playlist_id() {
    $apiKey = 'AIzaSyB3SeiHHRK5DnyU7WT02jGKD9FPi7zrHN4';
    $channelId = 'UCQs4pC8ZkOYExChGIoQ34lQ';
    $apiUrl = "https://www.googleapis.com/youtube/v3/channels?part=contentDetails&id={$channelId}&key={$apiKey}";
    $response = @file_get_contents($apiUrl);
    if ($response === FALSE) {
        return false;
    }
    $data = json_decode($response, true);
    if (!isset($data['items'][0]['contentDetails']['relatedPlaylists']['uploads'])) {
        return false;
    }
    return $data['items'][0]['contentDetails']['relatedPlaylists']['uploads'];
}

// Fetch latest YouTube videos for sermons with pagination and playlist support
function fetch_latest_sermons_from_youtube($pageToken = '', $playlistId = '') {
    $apiKey = 'AIzaSyB3SeiHHRK5DnyU7WT02jGKD9FPi7zrHN4';
    $channelId = 'UCQs4pC8ZkOYExChGIoQ34lQ';
    $maxResults = 6;
    $params = [
        'key' => $apiKey,
        'part' => 'snippet,contentDetails',
        'maxResults' => $maxResults,
    ];
    $isPlaylist = false;
    // If no playlist is selected, use the uploads playlist for the channel
    if (!$playlistId) {
        $playlistId = get_uploads_playlist_id();
    }
    if ($playlistId) {
        $apiUrl = 'https://www.googleapis.com/youtube/v3/playlistItems';
        $params['playlistId'] = $playlistId;
        $isPlaylist = true;
    } else {
        // fallback: search API (should not be used for 'All Sermons')
        $apiUrl = 'https://www.googleapis.com/youtube/v3/search';
        $params['channelId'] = $channelId;
        $params['order'] = 'date';
        $params['type'] = 'video';
    }
    if ($pageToken) {
        $params['pageToken'] = $pageToken;
    }
    $apiUrl .= '?' . http_build_query($params);
    $response = @file_get_contents($apiUrl);
    if ($response === FALSE) {
        return false;
    }
    $data = json_decode($response, true);
    if (!isset($data['items'])) {
        return false;
    }
    $sermons = [];
    foreach ($data['items'] as $item) {
        $snippet = isset($item['snippet']) ? $item['snippet'] : null;
        if (!$snippet) continue;
        if ($isPlaylist) {
            // playlistItems API
            $videoId = $item['contentDetails']['videoId'] ?? null;
            $publishedAt = $item['contentDetails']['videoPublishedAt'] ?? ($snippet['publishedAt'] ?? null);
        } else {
            // search API
            $videoId = $item['id']['videoId'] ?? null;
            $publishedAt = $snippet['publishedAt'] ?? null;
        }
        if (!$videoId) continue;
        $sermons[] = [
            'title' => $snippet['title'],
            'desc' => $snippet['description'],
            'img' => $snippet['thumbnails']['high']['url'],
            'alt' => $snippet['title'],
            'youtube' => $videoId,
            'publishedAt' => $publishedAt,
        ];
    }
    return [
        'sermons' => $sermons,
        'nextPageToken' => $data['nextPageToken'] ?? null,
        'prevPageToken' => $data['prevPageToken'] ?? null,
        'pageInfo' => $data['pageInfo'] ?? null,
    ];
}

// Fetch playlists from the channel
function fetch_youtube_playlists() {
    $apiKey = 'AIzaSyB3SeiHHRK5DnyU7WT02jGKD9FPi7zrHN4';
    $channelId = 'UCQs4pC8ZkOYExChGIoQ34lQ';
    $apiUrl = "https://www.googleapis.com/youtube/v3/playlists?part=snippet&channelId={$channelId}&maxResults=25&key={$apiKey}";
    $response = @file_get_contents($apiUrl);
    if ($response === FALSE) {
        return [];
    }
    $data = json_decode($response, true);
    if (!isset($data['items'])) {
        return [];
    }
    $playlists = [];
    foreach ($data['items'] as $item) {
        $playlists[] = [
            'id' => $item['id'],
            'title' => $item['snippet']['title'],
        ];
    }
    return $playlists;
}

// Check if the YouTube channel is currently live
function get_youtube_live_broadcast() {
    $apiKey = 'AIzaSyB3SeiHHRK5DnyU7WT02jGKD9FPi7zrHN4';
    $channelId = 'UCQs4pC8ZkOYExChGIoQ34lQ';
    $apiUrl = "https://www.googleapis.com/youtube/v3/search?part=snippet&channelId={$channelId}&eventType=live&type=video&key={$apiKey}";
    $response = @file_get_contents($apiUrl);
    if ($response === FALSE) {
        return false;
    }
    $data = json_decode($response, true);
    if (!isset($data['items'][0])) {
        return false;
    }
    $item = $data['items'][0];
    return [
        'videoId' => $item['id']['videoId'],
        'title' => $item['snippet']['title'],
        'thumbnail' => $item['snippet']['thumbnails']['medium']['url'],
    ];
}
