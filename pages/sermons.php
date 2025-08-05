<!DOCTYPE html><html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sermons | Diet of the Word Int. Church</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; }
    .spiritual-header { font-family: 'Playfair Display', serif; }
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
<?php include '../components/header.php'; ?>
<?php include '../includes/functions.php'; ?>
<?php $live = function_exists('get_youtube_live_broadcast') ? get_youtube_live_broadcast() : null; ?>
<?php
$selected_playlist = isset($_GET['playlist']) ? $_GET['playlist'] : '';
$page_token = isset($_GET['page']) ? $_GET['page'] : '';
$playlists = fetch_youtube_playlists();
$youtube_result = fetch_latest_sermons_from_youtube($page_token, $selected_playlist);
if ($youtube_result && is_array($youtube_result) && isset($youtube_result['sermons'])) {
  $sermons_to_display = $youtube_result['sermons'];
  $nextPageToken = $youtube_result['nextPageToken'] ?? null;
  $prevPageToken = $youtube_result['prevPageToken'] ?? null;
} else {
  $sermons_to_display = $sermons;
  $nextPageToken = null;
  $prevPageToken = null;
}
$featured_sermon = count($sermons_to_display) > 0 ? $sermons_to_display[0] : null;
$grid_sermons = array_slice($sermons_to_display, 1);
?>

<!-- Slim Hero/Banner Section -->
<section class="relative min-h-[30vh] flex items-center justify-center text-center overflow-hidden">
  <img src="/assets/images/hero/samuel-martins-3U7HcqkIbb4-unsplash.jpg" alt="Sermons Banner" class="absolute inset-0 w-full h-full object-cover opacity-60 max-w-full h-auto" loading="lazy">
  <div class="absolute inset-0 bg-black/50"></div>
  <div class="relative z-10 w-full flex flex-col items-center justify-center py-12">
    <h1 class="spiritual-header text-4xl md:text-5xl font-extrabold text-white drop-shadow-xl tracking-tight">Sermons</h1>
  </div>
</section>

<!-- SVG Divider -->
<div class="w-full overflow-hidden"><svg class="w-full h-8" viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="#F3F4F6" d="M0,80L1440,0L1440,80L0,80Z"/></svg></div>

<!-- Playlist Filter -->
<section class="container mx-auto px-4 md:px-8 mt-8">
  <form method="get" class="max-w-xs mx-auto flex flex-col md:flex-row gap-4 items-center">
    <label for="playlist" class="font-semibold text-brandCharcoal">Filter by Playlist:</label>
    <select name="playlist" id="playlist" class="rounded border-brandBlue px-3 py-2 focus:ring-2 focus:ring-brandBlue" onchange="this.form.submit()">
      <option value="">All Sermons</option>
      <?php foreach ($playlists as $pl): ?>
        <option value="<?= htmlspecialchars($pl['id']) ?>" <?= $selected_playlist === $pl['id'] ? 'selected' : '' ?>><?= htmlspecialchars($pl['title']) ?></option>
      <?php endforeach; ?>
    </select>
  </form>
</section>

<!-- SVG Divider -->
<div class="w-full overflow-hidden"><svg class="w-full h-8" viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="#F3F4F6" d="M0,0L1440,80L0,80Z"/></svg></div>

<!-- Featured Sermon -->
<?php if ($featured_sermon): ?>
<section class="container mx-auto px-4 md:px-8 mt-12 mb-16">
  <div class="bg-white rounded-2xl shadow-2xl flex flex-col md:flex-row overflow-hidden hover:shadow-3xl transition-all duration-300 group relative">
    <div class="md:w-2/3 w-full aspect-w-16 aspect-h-9 bg-black flex items-center justify-center relative">
      <?php if (
        isset($live['videoId']) && $featured_sermon['youtube'] === $live['videoId']
      ): ?>
        <span class="absolute top-2 left-2 bg-red-600 text-white px-3 py-1 rounded-full font-bold text-xs z-20 animate-pulse">LIVE</span>
      <?php endif; ?>
      <iframe
        src="https://www.youtube.com/embed/<?= htmlspecialchars($featured_sermon['youtube']) ?>"
        title="<?= htmlspecialchars($featured_sermon['title']) ?> video"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen
        class="w-full h-64 md:h-96 max-w-full"
        loading="eager"
      ></iframe>
    </div>
    <div class="md:w-1/3 w-full p-8 flex flex-col justify-center">
      <h2 class="spiritual-header text-2xl md:text-3xl font-bold mb-2 text-brandCharcoal"><?= htmlspecialchars($featured_sermon['title']) ?></h2>
      <?php if (!empty($featured_sermon['publishedAt'])): ?>
        <p class="text-sm text-gray-500 mb-2">
          <?= date('F j, Y', strtotime($featured_sermon['publishedAt'])) ?>
        </p>
      <?php endif; ?>
      <p class="text-gray-700 mb-6 flex-1 line-clamp-2"><?= htmlspecialchars($featured_sermon['desc']) ?></p>
      <a href="https://www.youtube.com/watch?v=<?= htmlspecialchars($featured_sermon['youtube']) ?>" target="_blank" class="inline-block px-6 py-3 rounded-full bg-brandBlue text-white font-bold text-lg shadow hover:bg-brandGold hover:text-brandCharcoal transition flex items-center gap-2"><i class="fab fa-youtube"></i> Watch Now</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- SVG Divider -->
<div class="w-full overflow-hidden"><svg class="w-full h-8" viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="#F3F4F6" d="M0,80L1440,0L1440,80L0,80Z"/></svg></div>

<!-- Masonry Sermons Grid -->
<section class="container mx-auto pb-16 px-4 md:px-8">
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
    <?php foreach ($grid_sermons as $sermon): ?>
    <div class="group bg-white rounded-2xl shadow-lg flex flex-col overflow-hidden border-t-4 border-brandBlue hover:shadow-2xl transition-all duration-300 hover:scale-105 mb-8">
      <div class="w-full aspect-w-16 aspect-h-9 bg-black relative">
        <?php if (isset($live['videoId']) && $sermon['youtube'] === $live['videoId']): ?>
          <span class="absolute top-2 left-2 bg-red-600 text-white px-3 py-1 rounded-full font-bold text-xs z-20 animate-pulse">LIVE</span>
        <?php endif; ?>
        <iframe
          src="https://www.youtube.com/embed/<?= htmlspecialchars($sermon['youtube']) ?>"
          title="<?= htmlspecialchars($sermon['title']) ?> video"
          frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          allowfullscreen
          class="w-full h-40 md:h-56 lg:h-60 rounded-t-2xl max-w-full"
          loading="lazy"
        ></iframe>
      </div>
      <div class="p-6 flex-1 flex flex-col">
        <h3 class="spiritual-header font-bold text-xl mb-2 text-brandCharcoal"><?= htmlspecialchars($sermon['title']) ?></h3>
        <?php if (!empty($sermon['publishedAt'])): ?>
          <p class="text-xs text-gray-500 mb-2">
            <?= date('F j, Y', strtotime($sermon['publishedAt'])) ?>
          </p>
        <?php endif; ?>
        <p class="text-gray-700 mb-4 flex-1 line-clamp-2"><?= htmlspecialchars($sermon['desc']) ?></p>
        <a href="https://www.youtube.com/watch?v=<?= htmlspecialchars($sermon['youtube']) ?>" target="_blank" class="mt-auto inline-block px-6 py-2 rounded-full bg-brandGold text-brandCharcoal font-bold shadow hover:bg-brandBlue hover:text-white transition flex items-center gap-2"><i class="fab fa-youtube"></i> Watch on YouTube</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Pagination Controls -->
  <div class="flex justify-center gap-4 mt-12">
    <?php if ($prevPageToken): ?>
      <a href="?<?= http_build_query(array_merge($_GET, ['page' => $prevPageToken])) ?>" class="px-6 py-2 rounded-full bg-brandBlue text-white font-bold shadow hover:bg-brandGold hover:text-brandCharcoal transition flex items-center gap-2"><i class="fas fa-arrow-left"></i> Previous</a>
    <?php endif; ?>
    <?php if ($nextPageToken): ?>
      <a href="?<?= http_build_query(array_merge($_GET, ['page' => $nextPageToken])) ?>" class="px-6 py-2 rounded-full bg-brandBlue text-white font-bold shadow hover:bg-brandGold hover:text-brandCharcoal transition flex items-center gap-2">Next <i class="fas fa-arrow-right"></i></a>
    <?php endif; ?>
  </div>
</section>

<!-- SVG Divider -->
<div class="w-full overflow-hidden"><svg class="w-full h-8" viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="#F3F4F6" d="M0,0L1440,80L0,80Z"/></svg></div>

<!-- Call to Action -->
<section class="max-w-3xl mx-auto my-16 px-4">
  <div class="bg-gradient-to-r from-brandBlue to-brandPurple rounded-3xl shadow-xl py-12 px-6 flex flex-col items-center text-center">
    <h2 class="spiritual-header text-3xl md:text-4xl font-extrabold text-white mb-3">Join Us for Worship!</h2>
    <p class="text-white/90 text-lg mb-8">Experience powerful teaching and uplifting worship every week.</p>
    <a href="/pages/contact.php" class="px-8 py-3 rounded-full bg-brandBlue text-white font-bold text-lg shadow hover:bg-brandGold hover:text-brandCharcoal transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-brandGold flex items-center gap-2"><i class="fas fa-calendar-plus"></i> Plan Your Visit</a>
  </div>
</section>

<?php if ($live && isset($live['videoId'])): ?>
  <div id="live-popup" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50" style="display:none;">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full text-center relative animate-bounce-in">
      <button id="close-live-popup" class="absolute top-2 right-2 text-gray-400 hover:text-red-600 text-2xl font-bold focus:outline-none">&times;</button>
      <div class="flex flex-col items-center">
        <span class="mb-4 animate-pulse inline-block px-4 py-1 rounded-full bg-red-600 text-white font-bold text-sm">LIVE NOW</span>
        <img src="<?= htmlspecialchars($live['thumbnail']) ?>" alt="Live Sermon Thumbnail" class="rounded-lg mb-4 w-full h-40 object-cover max-w-full h-auto">
        <h2 class="text-xl font-bold mb-2 text-brandCharcoal"><?= htmlspecialchars($live['title']) ?></h2>
        <a href="https://www.youtube.com/watch?v=<?= htmlspecialchars($live['videoId']) ?>" target="_blank" class="mt-4 inline-block px-6 py-2 rounded-full bg-brandBlue text-white font-bold shadow hover:bg-brandGold hover:text-brandCharcoal transition flex items-center gap-2"><i class="fab fa-youtube"></i> Watch Live on YouTube</a>
      </div>
    </div>
  </div>
  <script>
    window.addEventListener('DOMContentLoaded', function() {
      // Only show if not dismissed this session
      if (!sessionStorage.getItem('livePopupDismissed')) {
        document.getElementById('live-popup').style.display = 'flex';
      }
      document.getElementById('close-live-popup').addEventListener('click', function() {
        document.getElementById('live-popup').style.display = 'none';
        sessionStorage.setItem('livePopupDismissed', '1');
      });
    });
  </script>
<?php endif; ?>

<?php include '../components/footer.php'; ?>
<script src="/assets/js/main.js"></script>
</body>
</html>

