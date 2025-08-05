<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Get page title from parameter or use default
$page_title = isset($page_title) ? $page_title : 'Diet of the Word Int. Church';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; }
    .spiritual-header, .spiritual-font, .about-hero-font { font-family: 'Playfair Display', serif; }
  </style>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brandBlue: '#00A1FF',
            brandPurple: '#6B2D91',
            brandGold: '#D2B48C',
            brandCharcoal: '#2D2D2D',
          }
        }
      }
    }
  </script>
</head>
<body class="antialiased bg-white text-brandCharcoal overflow-x-hidden">
