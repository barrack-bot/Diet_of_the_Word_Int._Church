<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_logged_in = isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
$user_email = $user_logged_in ? $_SESSION['user_email'] : '';
$user_role = $user_logged_in ? $_SESSION['user_role'] : '';
?>


<?php
$live = $live ?? ''; // If $live is not set, default to empty string
?>

<?php if ($live && isset($live['videoId'])): ?>
  <style>
    @keyframes livePopupFadeIn {
      0% { opacity: 0; transform: scale(0.95); }
      100% { opacity: 1; transform: scale(1); }
    }
    #live-popup {
      animation: livePopupFadeIn 0.4s cubic-bezier(0.4,0,0.2,1);
    }
    @media (max-width: 600px) {
      #live-popup .popup-content { padding: 1.5rem; }
      #live-popup img { height: 120px; }
    }
  </style>
  <div id="live-popup" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="live-popup-title">
    <div class="popup-content bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full text-center relative" tabindex="-1">
      <button id="close-live-popup" aria-label="Close live popup" class="absolute top-2 right-2 text-gray-400 hover:text-red-600 text-2xl font-bold focus:outline-none focus:ring-2 focus:ring-brandBlue rounded">&times;</button>
      <div class="flex flex-col items-center">
        <span class="mb-4 animate-pulse inline-block px-4 py-1 rounded-full bg-red-600 text-white font-bold text-sm">LIVE NOW</span>
        <img src="<?= htmlspecialchars($live['thumbnail']) ?>" alt="Live Sermon Thumbnail" class="rounded-lg mb-4 w-full h-40 object-cover">
        <h2 id="live-popup-title" class="text-xl font-bold mb-2 text-brandCharcoal"><?= htmlspecialchars($live['title']) ?></h2>
        <a href="https://www.youtube.com/watch?v=<?= htmlspecialchars($live['videoId']) ?>" target="_blank" class="mt-4 inline-block px-6 py-2 rounded-full bg-brandBlue text-white font-bold shadow hover:bg-brandGold hover:text-brandCharcoal transition flex items-center gap-2"><i class="fab fa-youtube"></i> Watch Live on YouTube</a>
      </div>
    </div>
  </div>
  <script>
    function trapFocus(element) {
      const focusableEls = element.querySelectorAll('a, button, textarea, input, select, [tabindex]:not([tabindex="-1"])');
      const firstFocusableEl = focusableEls[0];
      const lastFocusableEl = focusableEls[focusableEls.length - 1];
      element.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
          if (e.shiftKey) { // shift + tab
            if (document.activeElement === firstFocusableEl) {
              e.preventDefault();
              lastFocusableEl.focus();
            }
          } else { // tab
            if (document.activeElement === lastFocusableEl) {
              e.preventDefault();
              firstFocusableEl.focus();
            }
          }
        } else if (e.key === 'Escape') {
          document.getElementById('close-live-popup').click();
        }
      });
    }
    window.addEventListener('DOMContentLoaded', function() {
      if (!sessionStorage.getItem('livePopupDismissed')) {
        document.getElementById('live-popup').style.display = 'flex';
        document.body.style.overflow = 'hidden';
        // Focus trap
        const popup = document.querySelector('#live-popup .popup-content');
        popup.focus();
        trapFocus(document.getElementById('live-popup'));
      }
      document.getElementById('close-live-popup').addEventListener('click', function() {
        document.getElementById('live-popup').style.display = 'none';
        document.body.style.overflow = '';
        sessionStorage.setItem('livePopupDismissed', '1');
      });
    });
  </script>
<?php endif; ?>
  <header id="main-header" class="sticky top-0 z-50 bg-brandPurple/90 backdrop-blur-md border-b border-brandPurple/30 transition-all duration-300 shadow-sm" style="position:sticky;top:0;z-index:50;">
    <noscript>
      <style>
        #main-header { position: sticky; top: 0; z-index: 50; }
      </style>
    </noscript>
    <div class="container mx-auto max-w-7xl flex items-center justify-between py-3 px-4 md:px-6">
      <!-- Logo/Brand -->
      <div class="flex items-center gap-1">
        <a href="<?= $_SERVER['REQUEST_URI'] == '/' ? '#' : '/' ?>" class="flex items-center gap-1 focus:outline-none focus:ring-2 focus:ring-brandBlue rounded-lg p-1 transition-all duration-200 hover:bg-brandBlue/5" aria-label="Home">
          <img src="<?php echo function_exists('get_image_path') ? get_image_path('diet-logo-2.png') : '/assets/images/diet-logo-2.png'; ?>" alt="Church Logo" class="h-8 w-8 object-contain rounded-full border-2 border-brandBlue shadow-lg transition-transform duration-200 hover:scale-105" loading="lazy">
          <div class="hidden sm:block text-white leading-tight min-w-[140px]">
            <span class="block text-base font-bold whitespace-nowrap">Diet of the Word</span>
            <span class="block text-xs font-medium opacity-90">International Church</span>
          </div>
        </a>
      </div>
      <!-- Desktop Nav -->
      <nav class="hidden md:flex flex-1 justify-center gap-1 items-center text-base font-medium text-white" aria-label="Main navigation">
        <a href="<?= $_SERVER['REQUEST_URI'] == 'index.php' ? '#' : 'index.php' ?>" class="px-4 py-2 rounded-lg hover:text-white hover:bg-white/10 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-white relative group" tabindex="0">
          Home
          <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-white transition-all duration-200 group-hover:w-8 transform -translate-x-1/2"></span>
        </a>
        <a href="<?= $_SERVER['REQUEST_URI'] == 'about.php' ? '#' : 'about.php' ?>" class="px-4 py-2 rounded-lg hover:text-white hover:bg-white/10 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-white relative group" tabindex="0">
          About
          <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-white transition-all duration-200 group-hover:w-8 transform -translate-x-1/2"></span>
        </a>
        <div class="relative" tabindex="0">
          <button class="px-4 py-2 rounded-lg hover:text-white hover:bg-white/10 transition-all duration-200 flex items-center gap-1 focus:outline-none focus:ring-2 focus:ring-white relative" aria-haspopup="true" aria-expanded="false" aria-controls="ministries-menu" id="ministries-dropdown-btn">
            Ministries
            <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 9l-7 7-7-7"/></svg>
            <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-white transition-all duration-200 group-hover:w-8 transform -translate-x-1/2"></span>
          </button>
          <ul id="ministries-menu" role="menu" aria-labelledby="ministries-dropdown-btn" class="absolute left-0 mt-2 w-56 bg-brandPurple/95 backdrop-blur-md rounded-xl shadow-xl border border-white/20 opacity-0 scale-95 pointer-events-none transition-all duration-300 transform z-20 text-white">
            <li><a href="<?= $_SERVER['REQUEST_URI'] == '../pages/ministries/toddlers.php' ? '#' : '../pages/ministries/toddlers.php' ?>" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 focus:outline-none focus:bg-white/10 transition-colors duration-200 first:rounded-t-xl text-white" role="menuitem" tabindex="-1"><span class="text-white">👶</span> Toddlers</a></li>
            <li><a href="<?= $_SERVER['REQUEST_URI'] == '../ministries/sunday-school.php' ? '#' : '../pages/ministries/sunday-school.php' ?>" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 focus:outline-none focus:bg-white/10 transition-colors duration-200 text-white" role="menuitem" tabindex="-1"><span class="text-white">📚</span> Sunday School</a></li>
            <li><a href="<?= $_SERVER['REQUEST_URI'] == '../ministries/teenagers.php' ? '#' : '../pages/ministries/teenagers.php' ?>" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 focus:outline-none focus:bg-white/10 transition-colors duration-200 text-white" role="menuitem" tabindex="-1"><span class="text-white">🧑‍🎓</span> Teenagers</a></li>
            <li><a href="<?= $_SERVER['REQUEST_URI'] == '../ministries/youth.php' ? '#' : '../pages/ministries/youth.php' ?>" class="flex items-center gap-3 px-4 py-3 hover:bg-white/10 focus:outline-none focus:bg-white/10 transition-colors duration-200 last:rounded-b-xl text-white" role="menuitem" tabindex="-1"><span class="text-white">👥</span> Youth</a></li>
          </ul>
        </div>
        <a href="<?= $_SERVER['REQUEST_URI'] == 'events.php' ? '#' : 'events.php' ?>" class="px-4 py-2 rounded-lg hover:text-brandBlue hover:bg-brandBlue/5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-brandBlue relative group" tabindex="0">
          Events
          <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-brandBlue transition-all duration-200 group-hover:w-8 transform -translate-x-1/2"></span>
        </a>
        <a href="<?= $_SERVER['REQUEST_URI'] == 'sermons.php' ? '#' : 'sermons.php' ?>" class="px-4 py-2 rounded-lg hover:text-brandBlue hover:bg-brandBlue/5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-brandBlue relative group" tabindex="0">
          Sermons
          <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-brandBlue transition-all duration-200 group-hover:w-8 transform -translate-x-1/2"></span>
        </a>
        <a href="<?= $_SERVER['REQUEST_URI'] == 'devotions.php' ? '#' : 'devotions.php' ?>" class="px-4 py-2 rounded-lg hover:text-brandBlue hover:bg-brandBlue/5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-brandBlue relative group" tabindex="0">
          Devotions
          <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-brandBlue transition-all duration-200 group-hover:w-8 transform -translate-x-1/2"></span>
        </a>
        <a href="<?= $_SERVER['REQUEST_URI'] == 'prayer-request.php' ? '#' : 'prayer-request.php' ?>" class="px-4 py-2 rounded-lg hover:text-brandBlue hover:bg-brandBlue/5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-brandBlue relative group" tabindex="0">
          Prayer Request
          <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-brandBlue transition-all duration-200 group-hover:w-8 transform -translate-x-1/2"></span>
        </a>
        <a href="<?= $_SERVER['REQUEST_URI'] == 'contact.php' ? '#' : 'contact.php' ?>" class="px-4 py-2 rounded-lg hover:text-brandBlue hover:bg-brandBlue/5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-brandBlue relative group" tabindex="0">
          Contact
          <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-brandBlue transition-all duration-200 group-hover:w-8 transform -translate-x-1/2"></span>
        </a>
      </nav>

      <!-- User Actions (right) -->
      <div class="flex items-center gap-3">
        <?php if ($user_logged_in): ?>
          <!-- User is logged in -->
          <div class="hidden md:flex items-center gap-3">
            <!-- User Profile Badge -->
            <div class="flex items-center gap-3 px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 text-white">
              <div class="w-8 h-8 bg-gradient-to-br from-white/30 to-white/10 rounded-full flex items-center justify-center text-sm font-bold">
                <?= strtoupper(substr(explode('@', $user_email)[0], 0, 1)) ?>
              </div>
              <div class="flex flex-col">
                <span class="text-sm font-semibold"><?= htmlspecialchars(explode('@', $user_email)[0]) ?></span>
                <span class="text-xs opacity-80 capitalize"><?= str_replace('_', ' ', $user_role) ?></span>
              </div>
            </div>
            
            <!-- Dashboard Button (Admin Only) -->
            <?php if (in_array($user_role, ['super_admin', 'bishop', 'instructor'])): ?>
              <a href="/admin/dashboard.php" class="group relative inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold shadow-lg hover:shadow-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 focus:ring-offset-transparent" role="button">
                <svg class="w-4 h-4 transition-transform group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Dashboard
                <div class="absolute inset-0 rounded-full bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
              </a>
            <?php endif; ?>
            
            <!-- Logout Button -->
            <a href="/pages/logout.php" class="group relative inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-gradient-to-r from-red-500 to-red-600 text-white font-semibold shadow-lg hover:shadow-xl hover:from-red-600 hover:to-red-700 transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2 focus:ring-offset-transparent" role="button">
              <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
              </svg>
              Logout
            </a>
          </div>
        <?php else: ?>
                      
            <!-- Login Button -->
            <a href="../login.php" class="group relative inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/95 backdrop-blur-sm text-brandPurple font-semibold shadow-lg hover:shadow-xl hover:bg-white transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-transparent border border-white/50" role="button">
              <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
              </svg>
              Sign In
              <div class="absolute inset-0 rounded-full bg-brandPurple/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </a>
          </div>
        <?php endif; ?>
        <a href="<?= $_SERVER['REQUEST_URI'] == '/donate' ? '#' : '/donate' ?>" class="hidden md:inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-gradient-to-r from-brandBlue to-brandPurple text-white font-bold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-brandBlue focus:ring-offset-2" role="button">
          <span>💝</span> Donate
        </a>
        <!-- Hamburger -->
        <button id="menu-btn" class="md:hidden flex flex-col gap-1.5 group focus:outline-none focus:ring-2 focus:ring-brandBlue rounded p-2 touch-manipulation" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu" style="min-width: 44px; min-height: 44px; align-items: center; justify-content: center;">
          <div class="flex flex-col gap-1.5">
            <span class="block w-7 h-1 rounded bg-brandCharcoal transition-all duration-300 group-aria-expanded:rotate-45 group-aria-expanded:translate-y-2"></span>
            <span class="block w-7 h-1 rounded bg-brandCharcoal transition-all duration-300 group-aria-expanded:opacity-0"></span>
            <span class="block w-7 h-1 rounded bg-brandCharcoal transition-all duration-300 group-aria-expanded:-rotate-45 group-aria-expanded:-translate-y-2"></span>
          </div>
        </button>
      </div>
    </div>
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white/95 backdrop-blur-md border-b border-gray-200 shadow-xl px-6 py-6 relative z-50 transition-all duration-300" role="dialog" aria-modal="true" aria-label="Mobile menu" style="position: relative; z-index: 50;">
      <nav class="flex flex-col gap-1 text-base font-medium" aria-label="Mobile navigation">
        <a href="<?= $_SERVER['REQUEST_URI'] == '/' ? '#' : '/' ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:text-brandBlue hover:bg-brandBlue/5 focus:outline-none focus:ring-2 focus:ring-brandBlue transition-all duration-200">
          <span class="text-brandBlue">🏠</span> Home
        </a>
        <a href="<?= $_SERVER['REQUEST_URI'] == '/about' ? '#' : '/about' ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:text-brandBlue hover:bg-brandBlue/5 focus:outline-none focus:ring-2 focus:ring-brandBlue transition-all duration-200">
          <span class="text-brandBlue">ℹ️</span> About
        </a>
        <div class="relative group">
          <button class="flex items-center justify-between w-full px-4 py-3 rounded-lg hover:text-brandBlue hover:bg-brandBlue/5 focus:outline-none focus:ring-2 focus:ring-brandBlue transition-all duration-200" aria-haspopup="true" aria-expanded="false" aria-controls="ministries-menu-mobile" id="ministries-menu-mobile-btn">
            <span class="flex items-center gap-3">
              <span class="text-brandBlue">⛪</span> Ministries
            </span>
            <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 9l-7 7-7-7"/></svg>
          </button>
          <ul id="ministries-menu-mobile" role="menu" aria-labelledby="ministries-menu-mobile-btn" class="hidden bg-gray-50 rounded-lg shadow-inner mt-2 ml-4 border-l-2 border-brandBlue/20 transition-all duration-200">
            <li><a href="<?= $_SERVER['REQUEST_URI'] == '/pages/ministries/toddlers.php' ? '#' : '/pages/ministries/toddlers.php' ?>" class="flex items-center gap-3 px-4 py-2 hover:bg-brandBlue/5 focus:outline-none focus:bg-brandBlue/5 transition-colors duration-200 rounded" role="menuitem" tabindex="-1"><span class="text-brandBlue">👶</span> Toddlers</a></li>
            <li><a href="<?= $_SERVER['REQUEST_URI'] == '/pages/ministries/sunday-school.php' ? '#' : '/pages/ministries/sunday-school.php' ?>" class="flex items-center gap-3 px-4 py-2 hover:bg-brandBlue/5 focus:outline-none focus:bg-brandBlue/5 transition-colors duration-200 rounded" role="menuitem" tabindex="-1"><span class="text-brandBlue">📚</span> Sunday School</a></li>
            <li><a href="<?= $_SERVER['REQUEST_URI'] == '/pages/ministries/teenagers.php' ? '#' : '/pages/ministries/teenagers.php' ?>" class="flex items-center gap-3 px-4 py-2 hover:bg-brandBlue/5 focus:outline-none focus:bg-brandBlue/5 transition-colors duration-200 rounded" role="menuitem" tabindex="-1"><span class="text-brandBlue">🧑‍🎓</span> Teenagers</a></li>
            <li><a href="<?= $_SERVER['REQUEST_URI'] == '/pages/ministries/youth.php' ? '#' : '/pages/ministries/youth.php' ?>" class="flex items-center gap-3 px-4 py-2 hover:bg-brandBlue/5 focus:outline-none focus:bg-brandBlue/5 transition-colors duration-200 rounded" role="menuitem" tabindex="-1"><span class="text-brandBlue">👥</span> Youth</a></li>
          </ul>
        </div>
        <a href="<?= $_SERVER['REQUEST_URI'] == '/events' ? '#' : '/events' ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:text-brandBlue hover:bg-brandBlue/5 focus:outline-none focus:ring-2 focus:ring-brandBlue transition-all duration-200">
          <span class="text-brandBlue">📅</span> Events
        </a>
        <a href="<?= $_SERVER['REQUEST_URI'] == '/sermons' ? '#' : '/sermons' ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:text-brandBlue hover:bg-brandBlue/5 focus:outline-none focus:ring-2 focus:ring-brandBlue transition-all duration-200">
          <span class="text-brandBlue">🎤</span> Sermons
        </a>
        <a href="<?= $_SERVER['REQUEST_URI'] == '/devotions' ? '#' : '/devotions' ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:text-brandBlue hover:bg-brandBlue/5 focus:outline-none focus:ring-2 focus:ring-brandBlue transition-all duration-200">
          <span class="text-brandBlue">📖</span> Devotions
        </a>
        <a href="<?= $_SERVER['REQUEST_URI'] == '/prayer-request' ? '#' : '/prayer-request' ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:text-brandBlue hover:bg-brandBlue/5 focus:outline-none focus:ring-2 focus:ring-brandBlue transition-all duration-200">
          <span class="text-brandBlue">🙏</span> Prayer Request
        </a>
        <a href="<?= $_SERVER['REQUEST_URI'] == '/contact' ? '#' : '/contact' ?>" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:text-brandBlue hover:bg-brandBlue/5 focus:outline-none focus:ring-2 focus:ring-brandBlue transition-all duration-200">
          <span class="text-brandBlue">📞</span> Contact
        </a>

        <div class="mt-6 pt-6 border-t border-gray-200/50">
          <?php if ($user_logged_in): ?>
            <!-- User is logged in - Mobile -->
            <div class="mb-4">
              <div class="flex items-center gap-3 p-4 rounded-2xl bg-gradient-to-r from-brandBlue/10 to-brandPurple/10 border border-brandBlue/20">
                <div class="w-10 h-10 bg-gradient-to-br from-brandBlue to-brandPurple rounded-full flex items-center justify-center text-white font-bold text-lg">
                  <?= strtoupper(substr(explode('@', $user_email)[0], 0, 1)) ?>
                </div>
                <div class="flex flex-col">
                  <span class="font-semibold text-gray-800"><?= htmlspecialchars(explode('@', $user_email)[0]) ?></span>
                  <span class="text-sm text-gray-600 capitalize"><?= str_replace('_', ' ', $user_role) ?></span>
                </div>
              </div>
            </div>
            <?php if (in_array($user_role, ['super_admin', 'bishop', 'instructor'])): ?>
              <a href="/pages/login.php" class="flex items-center justify-center gap-2 w-full py-3 mb-2 rounded-xl bg-blue-600 text-white font-bold shadow hover:shadow-lg hover:scale-105 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500" role="button">
                <span>⚡</span> Login
              </a>
            <?php endif; ?>
            <a href="/pages/logout.php" class="flex items-center justify-center gap-2 w-full py-3 mb-2 rounded-xl bg-red-600 text-white font-bold shadow hover:shadow-lg hover:scale-105 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500" role="button">
              <span>🚪</span> Logout
            </a>
          <?php else: ?>
            <!-- User is not logged in - Mobile -->
            <!-- Login Button - Mobile -->
            <a href="/pages/login.php" class="group flex items-center justify-center gap-3 w-full py-4 rounded-2xl bg-white border-2 border-brandPurple text-brandPurple font-semibold shadow-lg hover:shadow-xl hover:bg-brandPurple/5 transition-all duration-300 transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-brandPurple" role="button">
              <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
              </svg>
              Sign In
            </a>
          <?php endif; ?>
          <a href="<?= $_SERVER['REQUEST_URI'] == '/donate' ? '#' : '/donate' ?>" class="flex items-center justify-center gap-2 w-full py-3 mt-2 rounded-xl bg-gradient-to-r from-brandBlue to-brandPurple text-white font-bold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-brandBlue" role="button">
            <span>💝</span> Donate
          </a>
        </div>
      </nav>
    </div>
    <script>
      // Hamburger menu toggle with aria-expanded and improved mobile support
      document.addEventListener('DOMContentLoaded', function() {
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (menuBtn && mobileMenu) {
          // Handle both click and touch events for better mobile support
          const toggleMenu = (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            const expanded = menuBtn.getAttribute('aria-expanded') === 'true';
            menuBtn.setAttribute('aria-expanded', !expanded);
            mobileMenu.classList.toggle('hidden');
            menuBtn.classList.toggle('aria-expanded');
            
            // Update aria-label
            menuBtn.setAttribute('aria-label', expanded ? 'Open menu' : 'Close menu');
          };
          
          menuBtn.addEventListener('click', toggleMenu);
          menuBtn.addEventListener('touchend', toggleMenu);
          
          // Close menu when clicking outside
          document.addEventListener('click', (e) => {
            if (!menuBtn.contains(e.target) && !mobileMenu.contains(e.target)) {
              if (!mobileMenu.classList.contains('hidden')) {
                menuBtn.setAttribute('aria-expanded', 'false');
                mobileMenu.classList.add('hidden');
                menuBtn.classList.remove('aria-expanded');
                menuBtn.setAttribute('aria-label', 'Open menu');
              }
            }
          });
          
          // Close menu on escape key
          document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
              menuBtn.setAttribute('aria-expanded', 'false');
              mobileMenu.classList.add('hidden');
              menuBtn.classList.remove('aria-expanded');
              menuBtn.setAttribute('aria-label', 'Open menu');
            }
          });
        }
      });

      // Mobile Ministries Dropdown Toggle
      const mobileDropdownBtn = document.getElementById('ministries-menu-mobile-btn');
      const mobileDropdownMenu = document.getElementById('ministries-menu-mobile');
      const mobileDropdownIcon = mobileDropdownBtn?.querySelector('svg');
      
      if (mobileDropdownBtn && mobileDropdownMenu) {
        mobileDropdownBtn.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          
          const isExpanded = mobileDropdownBtn.getAttribute('aria-expanded') === 'true';
          
          // Toggle the dropdown
          mobileDropdownBtn.setAttribute('aria-expanded', !isExpanded);
          mobileDropdownMenu.classList.toggle('hidden');
          
          // Rotate the arrow icon
          if (mobileDropdownIcon) {
            mobileDropdownIcon.style.transform = !isExpanded ? 'rotate(180deg)' : 'rotate(0deg)';
          }
        });
      }
      
      // Desktop Ministries Dropdown Toggle
      const desktopDropdownBtn = document.getElementById('ministries-dropdown-btn');
      const desktopDropdownMenu = document.getElementById('ministries-menu');
      const desktopDropdownIcon = desktopDropdownBtn?.querySelector('svg');
      
      if (desktopDropdownBtn && desktopDropdownMenu) {
        desktopDropdownBtn.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          
          const isExpanded = desktopDropdownBtn.getAttribute('aria-expanded') === 'true';
          
          // Toggle the dropdown
          desktopDropdownBtn.setAttribute('aria-expanded', !isExpanded);
          
          if (!isExpanded) {
            desktopDropdownMenu.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
            desktopDropdownMenu.classList.add('opacity-100', 'scale-100');
          } else {
            desktopDropdownMenu.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            desktopDropdownMenu.classList.remove('opacity-100', 'scale-100');
          }
          
          // Rotate the arrow icon
          if (desktopDropdownIcon) {
            desktopDropdownIcon.style.transform = !isExpanded ? 'rotate(180deg)' : 'rotate(0deg)';
          }
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
          if (!desktopDropdownBtn.contains(e.target) && !desktopDropdownMenu.contains(e.target)) {
            desktopDropdownBtn.setAttribute('aria-expanded', 'false');
            desktopDropdownMenu.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            desktopDropdownMenu.classList.remove('opacity-100', 'scale-100');
            if (desktopDropdownIcon) {
              desktopDropdownIcon.style.transform = 'rotate(0deg)';
            }
          }
        });
      }
      
      // Close dropdowns on escape key
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
          // Close mobile dropdown
          if (mobileDropdownBtn && mobileDropdownMenu) {
            mobileDropdownBtn.setAttribute('aria-expanded', 'false');
            mobileDropdownMenu.classList.add('hidden');
            if (mobileDropdownIcon) {
              mobileDropdownIcon.style.transform = 'rotate(0deg)';
            }
          }
          
          // Close desktop dropdown
          if (desktopDropdownBtn && desktopDropdownMenu) {
            desktopDropdownBtn.setAttribute('aria-expanded', 'false');
            desktopDropdownMenu.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            desktopDropdownMenu.classList.remove('opacity-100', 'scale-100');
            if (desktopDropdownIcon) {
              desktopDropdownIcon.style.transform = 'rotate(0deg)';
            }
          }
        }
      });
      
      // Removed scroll-based shadow/bg/blur changes for always-sticky header
    </script>
  </header>
