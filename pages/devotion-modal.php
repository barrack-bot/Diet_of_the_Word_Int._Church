<?php
header('Content-Type: application/json');
include '../includes/functions.php';

$index = isset($_GET['index']) ? intval($_GET['index']) : -1;
if (!isset($devotions[$index])) {
    http_response_code(404);
    echo json_encode(['error' => 'Devotion not found']);
    exit;
}
$dev = $devotions[$index];
// If you have a 'content' field, use it; else fallback to desc
$content = isset($dev['content']) ? $dev['content'] : $dev['desc'];
// Sanitize output (allow basic HTML in content)
function safe($str) {
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
echo json_encode([
    'title' => safe($dev['title']),
    'desc' => safe($dev['desc']),
    'content' => $content, // allow HTML if present
    'img' => get_image_path($dev['img']),
    'alt' => safe($dev['alt']),
]); 