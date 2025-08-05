<?php
$base = '';
// Unsplash images for hero, about, parent, gallery
$hero_img = '/assets/images/gallery/ivana-cajina-dnL6ZIpht2s-unsplash.jpg';
$about_img = '/assets/images/gallery/priscilla-du-preez-XkKCui44iM0-unsplash.jpg';
$parent_img = '/assets/images/gallery/helena-lopes-e3OUQGT9bWU-unsplash.jpg';
$gallery_imgs = [
  '/assets/images/gallery/bruce-mars-8YG31Xn4dSw-unsplash.jpg',
  '/assets/images/gallery/designecologist-y91FmfcmYYw-unsplash.jpg',
  '/assets/images/gallery/naassom-azevedo-Q_Sei-TqSlc-unsplash.jpg',
  '/assets/images/gallery/helena-lopes-PGnqT0rXWLs-unsplash.jpg',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Toddlers Ministry | Diet of the Word Int. Church</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
  <style>
    .fade-in-up { opacity: 0; transform: translateY(40px); transition: opacity 0.8s cubic-bezier(.4,0,.2,1), transform 0.8s cubic-bezier(.4,0,.2,1); }
    .fade-in-up.visible { opacity: 1; transform: none; }
    .fredoka { font-family: 'Fredoka One', cursive; }
    .bounce { animation: bounce 2s infinite; }
    @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-16px); } }
    .float { animation: float 6s ease-in-out infinite; }
    @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
    .bg-hero-pattern { background-image: url('data:image/svg+xml;utf8,<svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="40" fill="%23fff" fill-opacity="0.08"/></svg>'); background-repeat: repeat; }
    .animate-fade-in-up { opacity: 0; animation: fadeInUpHero 1.2s cubic-bezier(.4,0,.2,1) 0.2s forwards; }
    @keyframes fadeInUpHero { 0% { opacity: 0; transform: translateY(40px); } 100% { opacity: 1; transform: none; } }
  </style>
  <script src="https://cdn.tailwindcss.com"></script>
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
<body class="bg-gray-50 text-gray-800 overflow-x-hidden">
<?php include_once '../../components/header.php'; ?>

<!-- Hero Section (About-style, consistent font and background) -->
<section class="relative min-h-[30vh] flex items-center justify-center text-center overflow-hidden">
  <img src="/assets/images/hero/rod-long-DRgrzQQsJDA-unsplash.jpg" alt="Toddlers Hero Banner" class="absolute inset-0 w-full h-full object-cover opacity-60 max-w-full h-auto" loading="lazy">
  <div class="absolute inset-0 bg-black/50"></div>
  <div class="relative z-10 w-full flex flex-col items-center justify-center py-12">
    <h1 class="text-4xl md:text-5xl font-extrabold text-white drop-shadow-xl tracking-tight" style="font-family: 'Fredoka One', cursive;">Toddlers Ministry</h1>
  </div>
</section>

<!-- Playful Welcome Section (as previously designed) -->
<section class="relative py-16 px-4 md:px-8 bg-gradient-to-br from-[#1e2a78] via-brandBlue/80 to-brandPurple/80 text-center overflow-hidden">
  <!-- Clouds, stars, mascots, and playful heading as before -->
  <div class="absolute left-8 top-8 float" style="animation-delay:1.5s">
    <svg width="60" height="30" viewBox="0 0 60 30" fill="none"><ellipse cx="20" cy="20" rx="20" ry="10" fill="#e0f2fe"/><ellipse cx="40" cy="15" rx="15" ry="8" fill="#bae6fd"/></svg>
  </div>
  <div class="absolute right-8 top-16 float" style="animation-delay:2.5s">
    <svg width="50" height="25" viewBox="0 0 50 25" fill="none"><ellipse cx="15" cy="15" rx="15" ry="8" fill="#fce7f3"/><ellipse cx="35" cy="10" rx="12" ry="6" fill="#fbcfe8"/></svg>
  </div>
  <div class="absolute left-1/2 top-4 float" style="animation-delay:3s">
    <svg width="30" height="30" viewBox="0 0 30 30" fill="none"><circle cx="15" cy="15" r="10" fill="#fef9c3"/></svg>
  </div>
  <div class="relative z-10 flex flex-col items-center justify-center w-full px-4 py-20 text-center animate-fade-in-up">
    <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight text-yellow-300 drop-shadow-lg mb-4 fredoka">Welcome to Toddlers Ministry</h1>
    <ul class="list-disc list-inside text-xl md:text-2xl text-white/90 mb-6 max-w-xl mx-auto text-left bg-yellow-100/30 rounded-xl p-6 shadow-lg" style="font-family: 'Poppins', sans-serif;">
      <li class="mb-2 flex items-center"><span class="mr-2">🧸</span>Safe, nurturing environment for ages 1-3</li>
      <li class="mb-2 flex items-center"><span class="mr-2">🎨</span>Fun, faith-filled activities and play</li>
      <li class="flex items-center"><span class="mr-2">🤗</span>Loving volunteers and small group care</li>
    </ul>
    <p class="text-lg md:text-xl text-white/90 max-w-2xl mx-auto bg-blue-900/40 rounded-lg p-4 shadow-md" style="font-family: 'Poppins', sans-serif;">
      We introduce toddlers to Jesus through play, music, stories, and gentle guidance, helping them feel safe, valued, and loved as part of God's family.
    </p>
  </div>
  <!-- Mascot Row -->
  <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 flex gap-8 z-20 mb-[-60px]">
    <!-- Lamb Mascot -->
    <div class="bounce" aria-label="Cartoon Lamb" title="Lamb Mascot">
      <svg width="90" height="90" viewBox="0 0 90 90" fill="none" xmlns="http://www.w3.org/2000/svg" class="drop-shadow-xl">
        <ellipse cx="45" cy="60" rx="28" ry="18" fill="#fff"/>
        <ellipse cx="45" cy="40" rx="22" ry="18" fill="#fff"/>
        <ellipse cx="35" cy="38" rx="6" ry="7" fill="#f9e2b3"/>
        <ellipse cx="55" cy="38" rx="6" ry="7" fill="#f9e2b3"/>
        <ellipse cx="45" cy="50" rx="10" ry="8" fill="#fff"/>
        <ellipse cx="45" cy="45" rx="5" ry="4" fill="#f9e2b3"/>
        <ellipse cx="38" cy="44" rx="1.5" ry="2" fill="#333"/>
        <ellipse cx="52" cy="44" rx="1.5" ry="2" fill="#333"/>
        <ellipse cx="45" cy="48" rx="1.5" ry="1" fill="#333"/>
        <ellipse cx="32" cy="60" rx="3" ry="6" fill="#f9e2b3"/>
        <ellipse cx="58" cy="60" rx="3" ry="6" fill="#f9e2b3"/>
      </svg>
    </div>
    <!-- Teddy Bear Mascot -->
    <div class="bounce" style="animation-delay:1s" aria-label="Cartoon Teddy Bear" title="Teddy Bear Mascot">
      <svg width="90" height="90" viewBox="0 0 90 90" fill="none" xmlns="http://www.w3.org/2000/svg" class="drop-shadow-xl">
        <ellipse cx="45" cy="60" rx="28" ry="18" fill="#fbe6d4"/>
        <ellipse cx="45" cy="40" rx="22" ry="18" fill="#fbe6d4"/>
        <ellipse cx="35" cy="38" rx="6" ry="7" fill="#eabf9f"/>
        <ellipse cx="55" cy="38" rx="6" ry="7" fill="#eabf9f"/>
        <ellipse cx="45" cy="50" rx="10" ry="8" fill="#fbe6d4"/>
        <ellipse cx="45" cy="45" rx="5" ry="4" fill="#eabf9f"/>
        <ellipse cx="38" cy="44" rx="1.5" ry="2" fill="#333"/>
        <ellipse cx="52" cy="44" rx="1.5" ry="2" fill="#333"/>
        <ellipse cx="45" cy="48" rx="1.5" ry="1" fill="#333"/>
        <ellipse cx="32" cy="60" rx="3" ry="6" fill="#eabf9f"/>
        <ellipse cx="58" cy="60" rx="3" ry="6" fill="#eabf9f"/>
        <ellipse cx="25" cy="30" rx="7" ry="7" fill="#fbe6d4"/>
        <ellipse cx="65" cy="30" rx="7" ry="7" fill="#fbe6d4"/>
        <ellipse cx="25" cy="30" rx="4" ry="4" fill="#eabf9f"/>
        <ellipse cx="65" cy="30" rx="4" ry="4" fill="#eabf9f"/>
      </svg>
    </div>
    <!-- Sun Mascot -->
    <div class="float" style="animation-delay:2s" aria-label="Cartoon Sun" title="Sun Mascot">
      <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg" class="drop-shadow-xl">
        <circle cx="35" cy="35" r="18" fill="#ffe066"/>
        <ellipse cx="35" cy="35" rx="10" ry="10" fill="#fffbe6"/>
        <ellipse cx="30" cy="33" rx="2" ry="3" fill="#f9c846"/>
        <ellipse cx="40" cy="33" rx="2" ry="3" fill="#f9c846"/>
        <ellipse cx="35" cy="40" rx="3" ry="2" fill="#f9c846"/>
        <g stroke="#ffe066" stroke-width="3">
          <line x1="35" y1="7" x2="35" y2="0"/>
          <line x1="35" y1="63" x2="35" y2="70"/>
          <line x1="7" y1="35" x2="0" y2="35"/>
          <line x1="63" y1="35" x2="70" y2="35"/>
          <line x1="15" y1="15" x2="7" y2="7"/>
          <line x1="55" y1="15" x2="63" y2="7"/>
          <line x1="15" y1="55" x2="7" y2="63"/>
          <line x1="55" y1="55" x2="63" y2="63"/>
        </g>
      </svg>
    </div>
  </div>
  <!-- Wavy SVG Divider -->
  <div aria-hidden="true" class="-mt-8 mb-8">
    <svg viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-16 md:h-20">
      <path d="M0 40 Q 360 80 720 40 T 1440 40 V80 H0Z" fill="#fce7f3"/>
    </svg>
  </div>
</section>

<!-- Tabbed Layout for Main Sections -->
<section class="max-w-5xl mx-auto py-12 px-4">
  <div class="mb-8 flex flex-wrap gap-2 justify-center">
    <button class="tab-btn px-4 py-2 rounded-full font-bold text-lg bg-yellow-100 text-yellow-700 hover:bg-yellow-200 focus:bg-yellow-300 transition" data-tab="programs">Programs</button>
    <button class="tab-btn px-4 py-2 rounded-full font-bold text-lg bg-pink-100 text-pink-700 hover:bg-pink-200 focus:bg-pink-300 transition" data-tab="lessons">Lessons</button>
    <button class="tab-btn px-4 py-2 rounded-full font-bold text-lg bg-green-100 text-green-700 hover:bg-green-200 focus:bg-green-300 transition" data-tab="special">What Makes Us Special?</button>
    <button class="tab-btn px-4 py-2 rounded-full font-bold text-lg bg-purple-100 text-purple-700 hover:bg-purple-200 focus:bg-purple-300 transition" data-tab="team">Meet Our Team</button>
  </div>
  <div id="tab-programs" class="tab-content">
    <h2 class="text-2xl font-bold mb-4 text-yellow-700 fredoka">Our Programs & Activities</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="bg-white rounded-xl shadow p-4">
        <h3 class="font-bold text-blue-700 mb-2">Bible Story Time</h3>
        <ul class="list-disc list-inside text-gray-700 mb-2">
          <li>Engaging stories with visuals and props</li>
          <li>Interactive lessons and take-home sheets</li>
        </ul>
      </div>
      <div class="bg-white rounded-xl shadow p-4">
        <h3 class="font-bold text-pink-700 mb-2">Music & Movement</h3>
        <ul class="list-disc list-inside text-gray-700 mb-2">
          <li>Songs, dance, and rhythm games</li>
          <li>Encourages joy and participation</li>
        </ul>
      </div>
      <div class="bg-white rounded-xl shadow p-4">
        <h3 class="font-bold text-green-700 mb-2">Creative Crafts</h3>
        <ul class="list-disc list-inside text-gray-700 mb-2">
          <li>Simple crafts and coloring</li>
          <li>Hands-on learning and fun</li>
        </ul>
      </div>
      <div class="bg-white rounded-xl shadow p-4">
        <h3 class="font-bold text-purple-700 mb-2">Play & Social Time</h3>
        <ul class="list-disc list-inside text-gray-700 mb-2">
          <li>Free play and group games</li>
          <li>Builds friendships and confidence</li>
        </ul>
      </div>
    </div>
  </div>
  <div id="tab-lessons" class="tab-content hidden">
    <h2 class="text-2xl font-bold mb-4 text-pink-700 fredoka">Lesson Resources</h2>
    <div class="grid gap-6 md:grid-cols-2">
      <!-- Only 2-3 lessons shown -->
      <div class="bg-white rounded-2xl shadow-xl border-2 border-pink-300 p-6">
        <div class="flex items-center gap-4 mb-4">
          <span class="text-4xl">🌈</span>
          <div>
            <h3 class="font-bold text-blue-700 text-lg mb-1">God's Promises <span class="ml-2 bg-pink-500 text-white text-xs font-bold px-2 py-1 rounded-full align-middle">New</span> <span class="ml-2 bg-yellow-200 text-yellow-800 text-xs font-bold px-2 py-1 rounded-full align-middle">Bible Story</span></h3>
            <div class="text-sm text-purple-600 mb-1">Week 3 • May 2024</div>
          </div>
        </div>
        <button onclick="openLessonModal('God/'s Promises')" class="inline-block px-4 py-2 rounded bg-blue-100 text-blue-700 font-semibold hover:bg-blue-200 transition w-max">More Info</button>
      </div>
      <div class="bg-white rounded-2xl shadow-xl border-2 border-blue-200 p-6">
        <div class="flex items-center gap-4 mb-4">
          <span class="text-4xl">🦒</span>
          <div>
            <h3 class="font-bold text-purple-700 text-lg mb-1">Noah's Ark <span class="ml-2 bg-green-200 text-green-800 text-xs font-bold px-2 py-1 rounded-full align-middle">Craft</span></h3>
            <div class="text-sm text-blue-600 mb-1">Week 2 • April 2024</div>
          </div>
        </div>
        <button onclick="openLessonModal('Noah/'s Ark')" class="inline-block px-4 py-2 rounded bg-purple-100 text-purple-700 font-semibold hover:bg-purple-200 transition w-max">More Info</button>
      </div>
    </div>
    <div class="mt-6 text-center">
      <a href="/ministries/toddlers-lessons.php" class="text-blue-600 underline font-bold">See All Lessons</a>
    </div>
  </div>
  <div id="tab-special" class="tab-content hidden">
    <h2 class="text-2xl font-bold mb-4 text-green-700 fredoka">What Makes Toddlers Ministry Special?</h2>
    <ul class="list-disc list-inside text-lg text-gray-800 mb-6">
      <li>Playful, faith-filled environment</li>
      <li>Dedicated, background-checked volunteers</li>
      <li>Parent communication and support</li>
      <li>Safe, clean, and fun spaces</li>
    </ul>
  </div>
  <div id="tab-team" class="tab-content hidden">
    <h2 class="text-2xl font-bold mb-4 text-purple-700 fredoka">Meet Our Toddler Team</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-white rounded-xl shadow p-4 flex flex-col items-center">
        <img src="/assets/images/gallery/priscilla-du-preez-XkKCui44iM0-unsplash.jpg" alt="Team Member" class="w-20 h-20 rounded-full mb-2 max-w-full h-auto" loading="lazy">
        <div class="font-bold text-blue-900">Ms. Priscilla</div>
        <div class="text-sm text-gray-600 mb-2">Lead Teacher</div>
        <button onclick="openTeamModal('Ms. Priscilla')" class="text-pink-600 underline text-sm">View Bio</button>
      </div>
      <div class="bg-white rounded-xl shadow p-4 flex flex-col items-center">
        <img src="/assets/images/gallery/helena-lopes-e3OUQGT9bWU-unsplash.jpg" alt="Team Member" class="w-20 h-20 rounded-full mb-2 max-w-full h-auto" loading="lazy">
        <div class="font-bold text-blue-900">Ms. Helena</div>
        <div class="text-sm text-gray-600 mb-2">Assistant</div>
        <button onclick="openTeamModal('Ms. Helena')" class="text-pink-600 underline text-sm">View Bio</button>
      </div>
      <div class="bg-white rounded-xl shadow p-4 flex flex-col items-center">
        <img src="/assets/images/gallery/naassom-azevedo-Q_Sei-TqSlc-unsplash.jpg" alt="Team Member" class="w-20 h-20 rounded-full mb-2 max-w-full h-auto" loading="lazy">
        <div class="font-bold text-blue-900">Mr. Naassom</div>
        <div class="text-sm text-gray-600 mb-2">Helper</div>
        <button onclick="openTeamModal('Mr. Naassom')" class="text-pink-600 underline text-sm">View Bio</button>
      </div>
    </div>
    <div class="mt-6 text-center">
      <a href="/ministries/toddlers-team.php" class="text-blue-600 underline font-bold">See Full Team</a>
    </div>
  </div>
</section>

<!-- Modals for Team Bios and Lesson Details -->
<div id="modal-overlay" class="fixed inset-0 bg-black/50 z-50 hidden"></div>
<div id="modal-content" class="fixed left-1/2 top-1/2 z-50 bg-white rounded-xl shadow-xl p-8 max-w-md w-full transform -translate-x-1/2 -translate-y-1/2 hidden">
  <button onclick="closeModal()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
  <div id="modal-body"></div>
</div>

<script>
// Tab content as HTML strings
const tabContentsData = {

  programs: `<h2 class="text-2xl font-bold mb-4 text-yellow-700 fredoka">Our Programs & Activities</h2>
    <div class=/"grid grid-cols-1 md:grid-cols-2 gap-6/">
      <div class=/"bg-white rounded-xl shadow p-4/">
        <h3 class=/"font-bold text-blue-700 mb-2/">Bible Story Time</h3>
        <ul class=/"list-disc list-inside text-gray-700 mb-2/">
          <li>Engaging stories with visuals and props</li>
          <li>Interactive lessons and take-home sheets</li>
        </ul>
      </div>
      <div class=/"bg-white rounded-xl shadow p-4/">
        <h3 class=/"font-bold text-pink-700 mb-2/">Music & Movement</h3>
        <ul class=/"list-disc list-inside text-gray-700 mb-2/">
          <li>Songs, dance, and rhythm games</li>
          <li>Encourages joy and participation</li>
        </ul>
      </div>
      <div class=/"bg-white rounded-xl shadow p-4/">
        <h3 class=/"font-bold text-green-700 mb-2/">Creative Crafts</h3>
        <ul class=/"list-disc list-inside text-gray-700 mb-2/">
          <li>Simple crafts and coloring</li>
          <li>Hands-on learning and fun</li>
        </ul>
      </div>
      <div class=/"bg-white rounded-xl shadow p-4/">
        <h3 class=/"font-bold text-purple-700 mb-2/">Play & Social Time</h3>
        <ul class=/"list-disc list-inside text-gray-700 mb-2/">
          <li>Free play and group games</li>
          <li>Builds friendships and confidence</li>
        </ul>
      </div>
    </div>`,
  lessons: `<h2 class=/"text-2xl font-bold mb-4 text-pink-700 fredoka/">Lesson Resources</h2>
    <div class=/"grid gap-6 md:grid-cols-2/">
      <div class=/"bg-white rounded-2xl shadow-xl border-2 border-pink-300 p-6/">
        <div class=/"flex items-center gap-4 mb-4/">
          <span class=/"text-4xl/">🌈</span>
          <div>
            <h3 class=/"font-bold text-blue-700 text-lg mb-1/">God's Promises <span class=/"ml-2 bg-pink-500 text-white text-xs font-bold px-2 py-1 rounded-full align-middle/">New</span> <span class=/"ml-2 bg-yellow-200 text-yellow-800 text-xs font-bold px-2 py-1 rounded-full align-middle/">Bible Story</span></h3>
            <div class=/"text-sm text-purple-600 mb-1/">Week 3 • May 2024</div>
          </div>
        </div>
        <button onclick=/"openLessonModal('God//'s Promises')/" class=/"inline-block px-4 py-2 rounded bg-blue-100 text-blue-700 font-semibold hover:bg-blue-200 transition w-max/">More Info</button>
      </div>
      <div class=/"bg-white rounded-2xl shadow-xl border-2 border-blue-200 p-6/">
        <div class=/"flex items-center gap-4 mb-4/">
          <span class=/"text-4xl/">🦒</span>
          <div>
            <h3 class=/"font-bold text-purple-700 text-lg mb-1/">Noah's Ark <span class=/"ml-2 bg-green-200 text-green-800 text-xs font-bold px-2 py-1 rounded-full align-middle/">Craft</span></h3>
            <div class=/"text-sm text-blue-600 mb-1/">Week 2 • April 2024</div>
          </div>
        </div>
        <button onclick=/"openLessonModal('Noah//'s Ark')/" class=/"inline-block px-4 py-2 rounded bg-purple-100 text-purple-700 font-semibold hover:bg-purple-200 transition w-max/">More Info</button>
      </div>
    </div>
    <div class=/"mt-6 text-center/">
      <a href=/"/ministries/toddlers-lessons.php/" class=/"text-blue-600 underline font-bold/">See All Lessons</a>
    </div>`,
  special: `<h2 class=/"text-2xl font-bold mb-4 text-green-700 fredoka/">What Makes Toddlers Ministry Special?</h2>
    <ul class=/"list-disc list-inside text-lg text-gray-800 mb-6/">
      <li>Playful, faith-filled environment</li>
      <li>Dedicated, background-checked volunteers</li>
      <li>Parent communication and support</li>
      <li>Safe, clean, and fun spaces</li>
    </ul>`,
  team: `<h2 class=/"text-2xl font-bold mb-4 text-purple-700 fredoka/">Meet Our Toddler Team</h2>
    <div class=/"grid grid-cols-1 md:grid-cols-3 gap-6/">
      <div class=/"bg-white rounded-xl shadow p-4 flex flex-col items-center/">
        <img src=/"/assets/images/gallery/priscilla-du-preez-XkKCui44iM0-unsplash.jpg/" alt=/"Team Member/" class=/"w-20 h-20 rounded-full mb-2 max-w-full h-auto/" loading=/"lazy/">
        <div class=/"font-bold text-blue-900/">Ms. Priscilla</div>
        <div class=/"text-sm text-gray-600 mb-2/">Lead Teacher</div>
        <button onclick=/"openTeamModal('Ms. Priscilla')/" class=/"text-pink-600 underline text-sm/">View Bio</button>
      </div>
      <div class=/"bg-white rounded-xl shadow p-4 flex flex-col items-center/">
        <img src=/"/assets/images/gallery/helena-lopes-e3OUQGT9bWU-unsplash.jpg/" alt=/"Team Member/" class=/"w-20 h-20 rounded-full mb-2 max-w-full h-auto/" loading=/"lazy/">
        <div class=/"font-bold text-blue-900/">Ms. Helena</div>
        <div class=/"text-sm text-gray-600 mb-2/">Assistant</div>
        <button onclick=/"openTeamModal('Ms. Helena')/" class=/"text-pink-600 underline text-sm/">View Bio</button>
      </div>
      <div class=/"bg-white rounded-xl shadow p-4 flex flex-col items-center/">
        <img src=/"/assets/images/gallery/naassom-azevedo-Q_Sei-TqSlc-unsplash.jpg/" alt=/"Team Member/" class=/"w-20 h-20 rounded-full mb-2 max-w-full h-auto/" loading=/"lazy/">
        <div class=/"font-bold text-blue-900/">Mr. Naassom</div>
        <div class=/"text-sm text-gray-600 mb-2/">Helper</div>
        <button onclick=/"openTeamModal('Mr. Naassom')/" class=/"text-pink-600 underline text-sm/">View Bio</button>
      </div>
    </div>
    <div class=/"mt-6 text-center/">
      <a href=/"/ministries/toddlers-team.php/" class=/"text-blue-600 underline font-bold/">See Full Team</a>
    </div>`
};

const tabBtns = document.querySelectorAll('.tab-btn');
const tabContentContainer = document.createElement('div');
tabContentContainer.id = 'tab-content-dynamic';
tabContentContainer.className = 'tab-content';
const tabSection = document.querySelector('.max-w-5xl.mx-auto.py-12.px-4');
tabSection.appendChild(tabContentContainer);

function renderTab(tab) {
  tabContentContainer.innerHTML = tabContentsData[tab] || '';
}

// Initial render
renderTab('welcome');

// Tab switching logic
tabBtns.forEach(btn => {
  btn.addEventListener('click', () => {
    tabBtns.forEach(b => b.classList.remove('bg-blue-300', 'bg-yellow-300', 'bg-pink-300', 'bg-green-300', 'bg-purple-300'));
    btn.classList.add('bg-' + btn.dataset.tab + '-300');
    renderTab(btn.dataset.tab);
  });
});

// Modal logic for team bios and lessons
function openTeamModal(name) {
  let bios = {
    'Ms. Priscilla': '<h3 class="font-bold text-xl mb-2">Ms. Priscilla</h3><p>Lead Teacher with 10+ years experience nurturing little ones. Loves music, crafts, and helping kids discover God/'s love.</p>',
    'Ms. Helena': '<h3 class="font-bold text-xl mb-2">Ms. Helena</h3><p>Assistant with a passion for creative play and storytelling. Always ready with a smile and a helping hand.</p>',
    'Mr. Naassom': '<h3 class="font-bold text-xl mb-2">Mr. Naassom</h3><p>Helper who brings energy and fun to every class. Loves games, building, and making kids laugh.</p>'
  };
  document.getElementById('modal-body').innerHTML = bios[name] || '<p>No bio available.</p>';
  document.getElementById('modal-overlay').classList.remove('hidden');
  document.getElementById('modal-content').classList.remove('hidden');
}
function openLessonModal(title) {
  let lessons = {
    "God's Promises": '<h3 class="font-bold text-xl mb-2">God/'s Promises</h3><p>Week 3 • May 2024<br>"For the Lord is good and his love endures forever." (Psalm 100:5)</p><a href="#" class="block mt-4 px-4 py-2 rounded bg-blue-100 text-blue-700 font-semibold hover:bg-blue-200 transition w-max">Download Notes (PDF)</a><a href="#" class="block mt-2 px-4 py-2 rounded bg-pink-100 text-pink-700 font-semibold hover:bg-pink-200 transition w-max">Watch Video</a>',
    "Noah's Ark": '<h3 class="font-bold text-xl mb-2">Noah/'s Ark</h3><p>Week 2 • April 2024<br>"Obey the Lord your God and follow his commands." (Deut. 27:10)</p><a href="#" class="block mt-4 px-4 py-2 rounded bg-purple-100 text-purple-700 font-semibold hover:bg-purple-200 transition w-max">Download Notes (DOCX)</a><a href="#" class="block mt-2 px-4 py-2 rounded bg-blue-100 text-blue-700 font-semibold hover:bg-blue-200 transition w-max">Watch Video</a>'
  };
  document.getElementById('modal-body').innerHTML = lessons[title] || '<p>No details available.</p>';
  document.getElementById('modal-overlay').classList.remove('hidden');
  document.getElementById('modal-content').classList.remove('hidden');
}
function closeModal() {
  document.getElementById('modal-overlay').classList.add('hidden');
  document.getElementById('modal-content').classList.add('hidden');
}
</script>

<!-- Ministry Leadership Section (Clean Card-Based) -->
<section class="bg-gray-50 py-16 px-4">
  <div class="max-w-4xl mx-auto text-center mb-16">
    <h2 class="text-4xl md:text-5xl font-extrabold text-blue-900 mb-4" style="font-family: 'Fredoka One', cursive;">Why Choose Our Toddlers Ministry?</h2>
    <div class="w-24 h-1 bg-gradient-to-r from-blue-600 to-purple-600 mx-auto mb-8"></div>
    <p class="text-lg md:text-xl text-gray-800 max-w-2xl mx-auto mb-8">Discover a place where your child is celebrated, nurtured, and encouraged to grow in faith and friendship every week. Our team is dedicated to making every Sunday a joyful, safe, and memorable experience for your little one.</p>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
    <!-- Loving Care -->
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center flex flex-col items-center">
      <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6">
        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
      </div>
      <h3 class="text-xl font-bold text-blue-900 mb-2">Loving Care</h3>
      <p class="text-gray-700 mb-4">Trained volunteers provide attentive, gentle care so every child feels safe and cherished.</p>
    </div>
    <!-- Play & Learn -->
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center flex flex-col items-center">
      <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mb-6">
        <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
      </div>
      <h3 class="text-xl font-bold text-blue-900 mb-2">Play & Learn</h3>
      <p class="text-gray-700 mb-4">Songs, stories, and play introduce toddlers to God's love in a fun, age-appropriate way.</p>
    </div>
    <!-- Safe Environment -->
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center flex flex-col items-center">
      <div class="w-16 h-16 bg-pink-100 rounded-full flex items-center justify-center mb-6">
        <svg class="w-8 h-8 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
      </div>
      <h3 class="text-xl font-bold text-blue-900 mb-2">Safe Environment</h3>
      <p class="text-gray-700 mb-4">Clean, secure spaces designed for little ones to explore, play, and learn safely.</p>
    </div>
  </div>
</section>

<!-- Testimonial Section -->
<section class="py-12 bg-white">
  <div class="container mx-auto px-4 max-w-2xl text-center">
    <blockquote class="text-xl italic text-purple-800 mb-4">"The Toddlers Ministry is a blessing! My child loves coming every week and always leaves with a smile and a new Bible story."</blockquote>
    <div class="text-pink-700 font-bold">— A Happy Parent</div>
  </div>
</section>

<!-- What Makes Toddlers Ministry Special? -->
<section class="py-16 px-4 bg-gradient-to-b from-blue-50 via-pink-50 to-purple-50">
  <div class="max-w-6xl mx-auto text-center mb-12">
    <h2 class="text-4xl md:text-5xl font-extrabold mb-4" style="font-family: 'Fredoka One', cursive; color: #d72660;">What Makes Toddlers Ministry Special?</h2>
    <div class="w-24 h-1 bg-gradient-to-r from-pink-400 to-purple-400 mx-auto mb-8"></div>
  </div>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 max-w-6xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center flex flex-col items-center">
      <span class="text-4xl mb-4">📖</span>
      <h3 class="text-lg font-bold text-blue-900 mb-2">Bible Stories</h3>
      <p class="text-gray-700">Simple, engaging stories that plant seeds of faith.</p>
    </div>
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center flex flex-col items-center">
      <span class="text-4xl mb-4">🎶</span>
      <h3 class="text-lg font-bold text-pink-700 mb-2">Music & Songs</h3>
      <p class="text-gray-700">Joyful singing and movement to praise God together.</p>
    </div>
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center flex flex-col items-center">
      <span class="text-4xl mb-4">🎨</span>
      <h3 class="text-lg font-bold text-purple-700 mb-2">Crafts</h3>
      <p class="text-gray-700">Creative hands-on fun to reinforce each lesson.</p>
    </div>
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center flex flex-col items-center">
      <span class="text-4xl mb-4">🤸‍♂️</span>
      <h3 class="text-lg font-bold text-blue-700 mb-2">Playtime</h3>
      <p class="text-gray-700">Safe, supervised play to build friendships and joy.</p>
    </div>
    <div class="bg-white rounded-2xl shadow-lg p-8 text-center flex flex-col items-center">
      <span class="text-4xl mb-4">🍎</span>
      <h3 class="text-lg font-bold text-pink-600 mb-2">Snacks</h3>
      <p class="text-gray-700">Nutritious snacks for happy, healthy little ones.</p>
    </div>
  </div>
</section>

<!-- Meet Our Toddler Team -->
<section class="py-16 px-4 bg-white">
  <div class="max-w-4xl mx-auto text-center mb-12">
    <h2 class="text-4xl md:text-5xl font-extrabold mb-4" style="font-family: 'Fredoka One', cursive; color: #2d3a8c;">Meet Our Toddler Team</h2>
    <div class="w-24 h-1 bg-gradient-to-r from-blue-600 to-purple-600 mx-auto mb-8"></div>
  </div>
  <div class="flex flex-col md:flex-row justify-center items-center gap-12 max-w-4xl mx-auto">
    <div class="flex flex-col items-center">
      <img src="/assets/images/gallery/helena-lopes-e3OUQGT9bWU-unsplash.jpg" alt="Ms. Grace Kimani" class="w-28 h-28 object-cover rounded-full border-4 border-pink-200 mb-4 max-w-full h-auto">
      <h3 class="font-bold text-lg text-pink-700 mb-1">Ms. Grace Kimani</h3>
      <p class="text-blue-700 font-semibold mb-2">Lead Caregiver</p>
    </div>
    <div class="flex flex-col items-center">
      <img src="/assets/images/gallery/priscilla-du-preez-XkKCui44iM0-unsplash.jpg" alt="Mr. Peter Otieno" class="w-28 h-28 object-cover rounded-full border-4 border-blue-200 mb-4 max-w-full h-auto">
      <h3 class="font-bold text-lg text-blue-700 mb-1">Mr. Peter Otieno</h3>
      <p class="text-purple-700 font-semibold mb-2">Music & Play Leader</p>
    </div>
    <div class="flex flex-col items-center">
      <img src="/assets/images/gallery/ivana-cajina-dnL6ZIpht2s-unsplash.jpg" alt="Ms. Faith Wairimu" class="w-28 h-28 object-cover rounded-full border-4 border-pink-200 mb-4 max-w-full h-auto">
      <h3 class="font-bold text-lg text-pink-700 mb-1">Ms. Faith Wairimu</h3>
      <p class="text-blue-700 font-semibold mb-2">Crafts & Snacks</p>
    </div>
  </div>
</section>

<!-- Lesson Resources Section -->
<section class="py-16 px-4 bg-gradient-to-b from-blue-50 via-pink-50 to-purple-50">
  <div class="max-w-5xl mx-auto mb-10">
    <div class="flex flex-col md:flex-row items-center gap-6 mb-6">
      <img src="/assets/images/gallery/priscilla-du-preez-XkKCui44iM0-unsplash.jpg" alt="Lesson Leader" class="w-20 h-20 rounded-full border-4 border-pink-300 shadow-lg object-cover mb-3 md:mb-0 max-w-full h-auto">
    <div>
        <h2 class="text-3xl md:text-4xl font-extrabold mb-2 flex items-center gap-2" style="font-family: 'Fredoka One', cursive; color: #6B2D91;">
          <span class="text-pink-400 text-4xl">📚</span> Lesson Resources
        </h2>
        <p class="text-purple-700">Welcome! Here you'll find our latest lesson notes and videos. Download, watch, and enjoy learning together at home. New lessons are added every week!</p>
      </div>
    </div>
    <!-- Filter Pills -->
    <div class="flex flex-wrap gap-3 mb-4 items-center justify-center">
      <button class="px-4 py-2 rounded-full bg-blue-100 text-blue-700 font-semibold hover:bg-blue-200 focus:ring-2 focus:ring-blue-400 transition">All</button>
      <button class="px-4 py-2 rounded-full bg-pink-100 text-pink-700 font-semibold hover:bg-pink-200 focus:ring-2 focus:ring-pink-400 transition">May 2024</button>
      <button class="px-4 py-2 rounded-full bg-purple-100 text-purple-700 font-semibold hover:bg-purple-200 focus:ring-2 focus:ring-purple-400 transition">April 2024</button>
      <button class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 font-semibold hover:bg-yellow-200 focus:ring-2 focus:ring-yellow-400 transition">Bible Stories</button>
      <button class="px-4 py-2 rounded-full bg-green-100 text-green-700 font-semibold hover:bg-green-200 focus:ring-2 focus:ring-green-400 transition">Crafts</button>
      <button class="px-4 py-2 rounded-full bg-indigo-100 text-indigo-700 font-semibold hover:bg-indigo-200 focus:ring-2 focus:ring-indigo-400 transition">Music</button>
    </div>
    <!-- Search Bar -->
    <div class="flex justify-center mb-8">
      <input type="text" placeholder="Search lessons..." class="w-full max-w-md px-4 py-2 rounded-full border-2 border-blue-200 focus:ring-2 focus:ring-blue-400 outline-none text-lg" />
    </div>
    <!-- Show/Collapse All Buttons -->
    <div class="flex gap-4 justify-center mb-8">
      <button class="px-5 py-2 rounded-full bg-blue-600 text-white font-bold shadow hover:bg-blue-700 transition">Show All</button>
      <button class="px-5 py-2 rounded-full bg-pink-600 text-white font-bold shadow hover:bg-pink-700 transition">Collapse All</button>
    </div>
    <!-- Lesson Cards Grid -->
    <div class="grid gap-8 md:grid-cols-2">
      <!-- Lesson 1 -->
      <div class="bg-white rounded-2xl shadow-xl border-2 border-pink-300 p-6">
        <div class="flex items-center gap-4 mb-4">
          <span class="text-4xl">🌈</span>
          <div>
            <h3 class="font-bold text-blue-700 text-lg mb-1">God's Promises <span class="ml-2 bg-pink-500 text-white text-xs font-bold px-2 py-1 rounded-full align-middle">New</span> <span class="ml-2 bg-yellow-200 text-yellow-800 text-xs font-bold px-2 py-1 rounded-full align-middle">Bible Story</span></h3>
            <div class="text-sm text-purple-600 mb-1">Week 3 • May 2024</div>
            <div class="text-xs text-gray-500 italic">"For the Lord is good and his love endures forever." (Psalm 100:5)</div>
          </div>
        </div>
        <a href="#" class="inline-block px-4 py-2 rounded bg-blue-100 text-blue-700 font-semibold hover:bg-blue-200 transition w-max">Download Notes (PDF)</a>
        <a href="#" class="inline-flex items-center gap-2 px-4 py-2 rounded bg-pink-100 text-pink-700 font-semibold hover:bg-pink-200 transition w-max ml-2">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M6.5 5.5v9l8-4.5-8-4.5z"/></svg>
          Watch Video
        </a>
      </div>
      <!-- Lesson 2 -->
      <div class="bg-white rounded-2xl shadow-xl border-2 border-blue-200 p-6">
        <div class="flex items-center gap-4 mb-4">
          <span class="text-4xl">🦒</span>
          <div>
            <h3 class="font-bold text-purple-700 text-lg mb-1">Noah's Ark <span class="ml-2 bg-green-200 text-green-800 text-xs font-bold px-2 py-1 rounded-full align-middle">Craft</span></h3>
            <div class="text-sm text-blue-600 mb-1">Week 2 • April 2024</div>
            <div class="text-xs text-gray-500 italic">"Obey the Lord your God and follow his commands." (Deut. 27:10)</div>
          </div>
        </div>
        <a href="#" class="inline-block px-4 py-2 rounded bg-purple-100 text-purple-700 font-semibold hover:bg-purple-200 transition w-max">Download Notes (DOCX)</a>
        <a href="#" class="inline-flex items-center gap-2 px-4 py-2 rounded bg-blue-100 text-blue-700 font-semibold hover:bg-blue-200 transition w-max ml-2">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M6.5 5.5v9l8-4.5-8-4.5z"/></svg>
          Watch Video
        </a>
      </div>
      <!-- Lesson 3 -->
      <div class="bg-white rounded-2xl shadow-xl border-2 border-purple-200 p-6">
        <div class="flex items-center gap-4 mb-4">
          <span class="text-4xl">🌍</span>
    <div>
            <h3 class="font-bold text-pink-700 text-lg mb-1">Creation Story <span class="ml-2 bg-indigo-200 text-indigo-800 text-xs font-bold px-2 py-1 rounded-full align-middle">Music</span></h3>
            <div class="text-sm text-pink-600 mb-1">Week 1 • April 2024</div>
            <div class="text-xs text-gray-500 italic">"In the beginning, God created the heavens and the earth." (Genesis 1:1)</div>
          </div>
        </div>
        <a href="#" class="inline-block px-4 py-2 rounded bg-pink-100 text-pink-700 font-semibold hover:bg-pink-200 transition w-max">Download Notes (PDF)</a>
        <a href="#" class="inline-flex items-center gap-2 px-4 py-2 rounded bg-purple-100 text-purple-700 font-semibold hover:bg-purple-200 transition w-max ml-2">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M6.5 5.5v9l8-4.5-8-4.5z"/></svg>
          Watch Video
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Call to Action Section -->
<section class="py-12 bg-gradient-to-r from-pink-500 via-purple-500 to-blue-600 text-white text-center relative overflow-hidden">
  <div class="container mx-auto px-4 relative z-10">
    <h2 class="text-3xl font-bold mb-4 fredoka">Ready to Join the Fun?</h2>
    <p class="mb-6 text-lg">We'd love to welcome your little one! Reach out to learn more or register.</p>
    <a href="<?= $base ?>/pages/contact.php" class="inline-block px-8 py-3 rounded-full bg-white/20 border border-white/30 text-white font-bold shadow hover:bg-white/30 transition">Contact the Toddlers Team</a>
  </div>
  <!-- Playful SVG shapes -->
  <svg class="absolute left-0 top-0 w-32 h-32 opacity-30 animate-bounce" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="#fff"/></svg>
  <svg class="absolute right-0 bottom-0 w-40 h-40 opacity-20 animate-float" viewBox="0 0 100 100"><rect x="20" y="20" width="60" height="60" rx="20" fill="#fff"/></svg>
</section>

<?php include '../../components/footer.php'; ?>
<script src="/assets/js/main.js"></script>
<!-- Move all JS logic here as in your HTML -->
<script>
// ... (accordion, filter, search, fade-in-up, etc. logic from your HTML) ...
</script>
</body>
</html>
