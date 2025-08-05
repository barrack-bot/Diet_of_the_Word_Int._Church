<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Diet of the Word Int. Church</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <style>
    .spiritual-font {
      font-family: 'Playfair Display', 'Poppins', serif;
    }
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
<a href="#main-content" class="sr-only focus:not-sr-only absolute top-2 left-2 z-50 bg-brandBlue text-white px-4 py-2 rounded shadow focus:outline-none">Skip to main content</a>
<div id="announcement" class="bg-brandBlue text-white text-center py-2 px-4 flex items-center justify-between" role="region" aria-label="Announcement">
  <span>Join us for our special Easter Service this Sunday at 10am!</span>
  <button onclick="document.getElementById('announcement').style.display='none'" class="ml-4 text-white hover:text-brandGold text-2xl leading-none focus:outline-none focus:ring-2 focus:ring-brandGold rounded" aria-label="Dismiss announcement">&times;</button>
</div>
<?php include_once '../components/header.php'; ?>
<?php include_once '../includes/functions.php'; ?>

<!-- Hero Section with Slideshow -->
<section id="hero" class="relative min-h-screen flex items-center justify-center text-white text-center overflow-hidden spiritual-font">
  <!-- Slideshow Images -->
  <div id="hero-slideshow" class="absolute inset-0 w-full h-full z-0">
    <img src="/assets/images/hero/aaron-burden-c333d6YEhi0-unsplash.jpg" alt="Church Hero 1" class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 max-w-full h-auto" style="opacity:1;" loading="lazy">
    <img src="/assets/images/hero/redcharlie-QrLwwwLdb_I-unsplash.jpg" alt="Church Hero 2" class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 max-w-full h-auto" loading="lazy">
    <img src="/assets/images/hero/rod-long-DRgrzQQsJDA-unsplash.jpg" alt="Church Hero 3" class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000 max-w-full h-auto" loading="lazy">
    <div class="absolute inset-0 bg-black/40"></div>
  </div>
  <!-- Hero Content -->
  <div class="relative z-10 max-w-3xl mx-auto px-4 py-24 flex flex-col items-center gap-6 animate-fade-in w-full">
    <h1 class="text-5xl md:text-7xl font-extrabold mb-2 drop-shadow-xl tracking-tight spiritual-font" style="font-family: 'Playfair Display', 'Poppins', serif;">Diet of the Word International Church</h1>
    <h2 class="text-xl md:text-2xl font-semibold text-brandGold mb-2 tracking-wide">A Place of Healing, Teaching & Kingdom Restoration</h2>
    <div class="flex flex-col sm:flex-row gap-4 mt-4">
      <a href="#schedule" class="px-8 py-3 rounded-full bg-brandBlue text-white font-bold text-lg shadow-lg hover:bg-brandGold hover:text-brandCharcoal transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-brandBlue flex items-center gap-2">Join Us</a>
      <a href="<?= $base ?>/pages/ministries/index.php" class="px-8 py-3 rounded-full bg-brandGold text-brandCharcoal font-bold text-lg shadow-lg hover:bg-brandBlue hover:text-white transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-brandGold flex items-center gap-2">Our Ministries</a>
    </div>
  </div>
</section>
<script>
// Simple vanilla JS slideshow for hero section
const slides = document.querySelectorAll('#hero-slideshow .hero-slide');
let currentSlide = 0;
setInterval(() => {
  slides[currentSlide].style.opacity = 0;
  currentSlide = (currentSlide + 1) % slides.length;
  slides[currentSlide].style.opacity = 1;
}, 5000);
</script>

<!-- About Section Preview -->
<section class="container mx-auto py-16 px-4 md:px-8 text-center bg-gradient-to-br from-brandGold/10 via-white to-brandBlue/10 rounded-3xl shadow-xl mt-16 reveal">
  <h2 class="text-3xl font-bold text-brandPurple mb-8 flex items-center justify-center gap-3"><i class="fas fa-church text-brandGold"></i> About Our Church</h2>
  <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-8 items-center">
    <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-brandGold hover:shadow-2xl transition-all duration-300 group hover:scale-105">
      <p class="text-lg text-brandCharcoal mb-4">Diet of the Word International Church is a Christ-centered community in Nairobi, Kenya, dedicated to worship, discipleship, and service. Join us as we grow in faith and share God's love with the world.</p>
      <ul class="text-left text-brandCharcoal space-y-3 mb-4">
        <li class="flex items-center gap-2"><i class="fas fa-heart text-brandGold"></i> Warm, welcoming community</li>
        <li class="flex items-center gap-2"><i class="fas fa-seedling text-brandBlue"></i> Spiritual growth for all ages</li>
        <li class="flex items-center gap-2"><i class="fas fa-hands-helping text-brandPurple"></i> Compassionate outreach</li>
        <li class="flex items-center gap-2"><i class="fas fa-bible text-brandGold"></i> Rooted in the Word of God</li>
      </ul>
      <a href="<?= $base ?>/pages/about.php" class="mt-2 px-8 py-3 rounded-full bg-brandBlue text-white font-bold text-lg shadow hover:bg-brandGold hover:text-brandCharcoal transition flex items-center gap-2"><i class="fas fa-arrow-right"></i> Learn More</a>
    </div>
    <div class="bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-brandBlue hover:shadow-2xl transition-all duration-300 group hover:scale-105">
      <img src="/assets/images/diet-logo-2.png" alt="Pastor" class="w-24 h-24 rounded-full border-4 border-brandGold mb-4 object-cover">
      <h3 class="font-bold text-xl text-brandBlue mb-1">Meet Our Bishop</h3>
      <p class="italic text-brandCharcoal mb-2">“Our mission is to see lives transformed by the love and power of Jesus Christ.”</p>
      <span class="text-brandGold font-semibold">— Bishop David Mwangi</span>
    </div>
  </div>
</section>

<!-- Ministries Preview Section -->
<section id="ministries" class="container mx-auto py-20 px-4 md:px-8 bg-gradient-to-br from-brandBlue/10 via-brandGold/10 to-brandPurple/10 rounded-3xl shadow-xl mt-16 reveal">
  <h2 class="text-3xl font-extrabold text-brandPurple mb-8 flex items-center gap-2"><i class="fas fa-people-group text-brandBlue"></i> Our Ministries</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8">
    <div class="group bg-white rounded-2xl shadow-lg p-0 flex flex-col items-stretch border-t-4 border-brandBlue hover:border-brandGold transition-all duration-300 min-h-[340px] hover:scale-105 hover:shadow-2xl focus-within:ring-2 focus-within:ring-brandBlue reveal relative" tabindex="0">
      <div class="flex items-center justify-center w-full h-32 rounded-t-2xl bg-brandBlue/10"><i class="fas fa-user-graduate text-4xl text-brandBlue"></i></div>
      <div class="p-8 flex flex-col items-center flex-1">
        <div class="absolute top-4 right-4 bg-brandGold text-brandCharcoal text-xs font-bold px-3 py-1 rounded-full shadow">Featured</div>
        <h3 class="font-bold text-xl text-brandBlue mb-2 mt-2">Youth</h3>
        <p class="text-brandCharcoal mb-2 text-center text-sm">Empowering the next generation to lead and serve.</p>
        <a href="<?= $base ?>/pages/ministries/youth.php" class="mt-auto px-5 py-2 rounded bg-brandBlue text-white font-semibold hover:bg-brandPurple transition focus:outline-none focus:ring-2 focus:ring-brandBlue flex items-center gap-2" role="button"><i class="fas fa-arrow-right"></i> Learn More</a>
      </div>
    </div>
    <div class="group bg-white rounded-2xl shadow-lg p-0 flex flex-col items-stretch border-t-4 border-brandPurple hover:border-brandGold transition-all duration-300 min-h-[340px] hover:scale-105 hover:shadow-2xl focus-within:ring-2 focus-within:ring-brandPurple reveal" tabindex="0">
      <div class="flex items-center justify-center w-full h-32 rounded-t-2xl bg-brandPurple/10"><i class="fas fa-child text-4xl text-brandPurple"></i></div>
      <div class="p-8 flex flex-col items-center flex-1">
        <h3 class="font-bold text-xl text-brandPurple mb-2 mt-2">Teenagers</h3>
        <p class="text-brandCharcoal mb-2 text-center text-sm">A safe space for teens to grow in faith and friendship.</p>
        <a href="<?= $base ?>/pages/ministries/teenagers.php" class="mt-auto px-5 py-2 rounded bg-brandPurple text-white font-semibold hover:bg-brandBlue transition focus:outline-none focus:ring-2 focus:ring-brandPurple flex items-center gap-2" role="button"><i class="fas fa-arrow-right"></i> Learn More</a>
      </div>
    </div>
    <div class="group bg-white rounded-2xl shadow-lg p-0 flex flex-col items-stretch border-t-4 border-brandGold hover:border-brandBlue transition-all duration-300 min-h-[340px] hover:scale-105 hover:shadow-2xl focus-within:ring-2 focus-within:ring-brandBlue reveal" tabindex="0">
      <div class="flex items-center justify-center w-full h-32 rounded-t-2xl bg-brandGold/10"><i class="fas fa-baby text-4xl text-brandGold"></i></div>
      <div class="p-8 flex flex-col items-center flex-1">
        <h3 class="font-bold text-xl text-brandPurple mb-2 mt-2">Toddlers</h3>
        <p class="text-brandCharcoal mb-2 text-center text-sm">Nurturing faith and joy in our youngest members.</p>
        <a href="<?= $base ?>/pages/ministries/toddlers.php" class="mt-auto px-5 py-2 rounded bg-brandBlue text-white font-semibold hover:bg-brandPurple transition focus:outline-none focus:ring-2 focus:ring-brandBlue flex items-center gap-2" role="button"><i class="fas fa-arrow-right"></i> Learn More</a>
      </div>
    </div>
    <div class="group bg-white rounded-2xl shadow-lg p-0 flex flex-col items-stretch border-t-4 border-brandPink hover:border-brandPurple transition-all duration-300 min-h-[340px] hover:scale-105 hover:shadow-2xl focus-within:ring-2 focus-within:ring-brandPurple reveal" tabindex="0">
      <div class="flex items-center justify-center w-full h-32 rounded-t-2xl bg-pink-100"><i class="fas fa-female text-4xl text-pink-500"></i></div>
      <div class="p-8 flex flex-col items-center flex-1">
        <h3 class="font-bold text-xl text-pink-500 mb-2 mt-2">Sunday School Ministry</h3>
        <p class="text-brandCharcoal mb-2 text-center text-sm">Teaching children and youth about God's love and truth.</p>
        <a href="#" class="mt-auto px-5 py-2 rounded bg-pink-500 text-white font-semibold hover:bg-brandBlue transition focus:outline-none focus:ring-2 focus:ring-pink-500 flex items-center gap-2" role="button"><i class="fas fa-arrow-right"></i> Learn More</a>
      </div>
    </div>
    <div class="group bg-white rounded-2xl shadow-lg p-0 flex flex-col items-stretch border-t-4 border-brandGreen hover:border-brandGold transition-all duration-300 min-h-[340px] hover:scale-105 hover:shadow-2xl focus-within:ring-2 focus-within:ring-brandGold reveal" tabindex="0">
      <div class="flex items-center justify-center w-full h-32 rounded-t-2xl bg-green-100"><i class="fas fa-music text-4xl text-green-600"></i></div>
      <div class="p-8 flex flex-col items-center flex-1">
        <h3 class="font-bold text-xl text-green-600 mb-2 mt-2">Music Team</h3>
        <p class="text-brandCharcoal mb-2 text-center text-sm">Leading worship and praise with passion and excellence.</p>
        <a href="#" class="mt-auto px-5 py-2 rounded bg-green-600 text-white font-semibold hover:bg-brandGold transition focus:outline-none focus:ring-2 focus:ring-green-600 flex items-center gap-2" role="button"><i class="fas fa-arrow-right"></i> Learn More</a>
      </div>
    </div>
  </div>
  <div class="flex justify-center mt-10">
    <a href="<?= $base ?>/pages/ministries/index.php" class="px-8 py-3 rounded-full bg-brandGold text-brandCharcoal font-bold text-lg shadow hover:bg-brandBlue hover:text-white transition flex items-center gap-2"><i class="fas fa-list"></i> View All Ministries</a>
  </div>
</section>

<!-- Devotions Preview Section -->
<section id="devotions-preview" class="container mx-auto py-16 px-4 md:px-8 text-center bg-gradient-to-br from-brandBlue/10 via-brandPurple/10 to-brandGold/10 rounded-3xl shadow-xl mt-16 reveal">
  <h2 class="text-3xl font-bold text-brandBlue mb-8 flex items-center justify-center gap-3"><i class="fas fa-book-bible text-brandPurple"></i> Latest Devotions</h2>
  <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
    <div class="group bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-brandBlue hover:shadow-2xl transition-all duration-300 hover:scale-105 relative">
      <div class="absolute top-4 right-4 bg-brandGold text-brandCharcoal text-xs font-bold px-3 py-1 rounded-full shadow">Featured</div>
      <div class="flex items-center justify-center w-16 h-16 rounded-full bg-brandBlue/20 mb-4"><i class="fas fa-book-open text-3xl text-brandBlue"></i></div>
      <h3 class="font-bold text-xl text-brandBlue mb-2">Finding Peace in God’s Presence</h3>
      <p class="text-brandCharcoal mb-2">Experience peace and clarity by spending time with God, even in life’s challenges.</p>
      <div class="text-xs text-gray-500 mb-2">By <span class="font-semibold">Jane Doe</span> • June 2024</div>
      <a href="#latest-devotion" class="px-5 py-2 rounded bg-brandBlue text-white font-semibold hover:bg-brandPurple transition flex items-center gap-2"><i class="fas fa-arrow-right"></i> Read More</a>
    </div>
    <div class="group bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-brandGold hover:shadow-2xl transition-all duration-300 hover:scale-105">
      <div class="flex items-center justify-center w-16 h-16 rounded-full bg-brandGold/20 mb-4"><i class="fas fa-book-open text-3xl text-brandGold"></i></div>
      <h3 class="font-bold text-xl text-brandGold mb-2">Trusting God in Uncertainty</h3>
      <p class="text-brandCharcoal mb-2">Discover how faith in God brings hope and strength in uncertain times.</p>
      <div class="text-xs text-gray-500 mb-2">By <span class="font-semibold">John Mwangi</span> • May 2024</div>
      <a href="#latest-devotion" class="px-5 py-2 rounded bg-brandBlue text-white font-semibold hover:bg-brandPurple transition flex items-center gap-2"><i class="fas fa-arrow-right"></i> Read More</a>
    </div>
    <div class="group bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-brandPurple hover:shadow-2xl transition-all duration-300 hover:scale-105">
      <div class="flex items-center justify-center w-16 h-16 rounded-full bg-brandPurple/20 mb-4"><i class="fas fa-book-open text-3xl text-brandPurple"></i></div>
      <h3 class="font-bold text-xl text-brandPurple mb-2">Walking in God’s Light</h3>
      <p class="text-brandCharcoal mb-2">Let God’s Word guide your steps and fill your life with purpose and joy.</p>
      <div class="text-xs text-gray-500 mb-2">By <span class="font-semibold">Mary A.</span> • April 2024</div>
      <a href="#latest-devotion" class="px-5 py-2 rounded bg-brandBlue text-white font-semibold hover:bg-brandPurple transition flex items-center gap-2"><i class="fas fa-arrow-right"></i> Read More</a>
    </div>
    <div class="group bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-brandGold hover:shadow-2xl transition-all duration-300 hover:scale-105">
      <div class="flex items-center justify-center w-16 h-16 rounded-full bg-brandGold/20 mb-4"><i class="fas fa-paper-plane text-3xl text-brandGold"></i></div>
      <h3 class="font-bold text-xl text-brandGold mb-2">Share Your Devotion</h3>
      <p class="text-brandCharcoal mb-2">Inspire others! Submit your own devotion to encourage the church family.</p>
      <a href="<?= $base ?>/pages/contact.php" class="px-5 py-2 rounded bg-brandGold text-brandCharcoal font-semibold hover:bg-brandBlue hover:text-white transition flex items-center gap-2"><i class="fas fa-paper-plane"></i> Submit Devotion</a>
    </div>
  </div>
  <div class="flex justify-center mt-10">
    <a href="<?= $base ?>/pages/devotions.php" class="px-8 py-3 rounded-full bg-brandGold text-brandCharcoal font-bold text-lg shadow hover:bg-brandBlue hover:text-white transition flex items-center gap-2"><i class="fas fa-list"></i> View All Devotions</a>
  </div>
</section>

<!-- Featured Event Section -->
<section id="events" class="container mx-auto py-16 px-4 md:px-8 bg-brandPurple/5 reveal">
  <h2 class="text-3xl font-bold text-brandPurple mb-8 text-center flex items-center gap-2"><i class="fas fa-calendar-star"></i> Upcoming Events</h2>
  <div class="bg-white rounded-xl shadow-lg p-8 flex flex-col items-center max-w-xl mx-auto hover:shadow-2xl transition-all duration-300 group">
    <span class="text-brandGold font-bold text-lg mb-2 flex items-center gap-2"><i class="fas fa-bell"></i> FEATURED EVENT</span>
    <h3 class="font-bold text-2xl text-brandBlue mb-2 flex items-center gap-2"><i class="fas fa-church"></i> Christmas Celebration</h3>
    <div class="text-brandCharcoal mb-2">15 December</div>
    <p class="text-brandCharcoal mb-4 text-center">Celebrate Christmas with music, drama, and hope.</p>
    <a href="<?= $base ?>/pages/event.php" class="px-8 py-3 rounded-full bg-brandBlue text-white font-bold text-lg shadow hover:bg-brandPurple transition flex items-center gap-2"><i class="fas fa-arrow-right"></i> View All Events</a>
  </div>
</section>

<!-- Weekly Schedule Section with anchor -->
<section id="schedule" class="container mx-auto py-16 px-4 md:px-8 text-center bg-gradient-to-br from-brandBlue/5 via-brandGold/10 to-brandPurple/5 rounded-3xl shadow-xl mt-16 reveal">
  <h2 class="text-3xl font-bold text-brandPurple mb-8 flex items-center justify-center gap-3"><i class="fas fa-calendar-alt text-brandGold"></i> Join Us This Week</h2>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
    <div class="bg-gradient-to-br from-brandBlue/10 via-white to-brandGold/10 rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-brandBlue hover:shadow-2xl transition-all duration-300 group hover:scale-105">
      <div class="flex items-center justify-center w-16 h-16 rounded-full bg-brandBlue/20 mb-4"><i class="fas fa-sun text-3xl text-brandBlue"></i></div>
      <h3 class="font-bold text-xl text-brandBlue mb-2">Sunday Worship</h3>
      <p class="text-brandCharcoal mb-2 font-medium">Main Service: 9:00 AM - 4:00 PM</p>
    </div>
    <div class="bg-gradient-to-br from-brandPurple/10 via-white to-brandGold/10 rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-brandPurple hover:shadow-2xl transition-all duration-300 group hover:scale-105">
      <div class="flex items-center justify-center w-16 h-16 rounded-full bg-brandPurple/20 mb-4"><i class="fas fa-calendar-day text-3xl text-brandPurple"></i></div>
      <h3 class="font-bold text-xl text-brandPurple mb-2">Tuesday</h3>
      <p class="text-brandCharcoal mb-2 font-medium">Service: 9:00 AM - 6:00 PM</p>
      <p class="text-brandCharcoal mb-2 font-medium">Revival: 6:00 PM - 9:00 PM</p>
    </div>
    <div class="bg-gradient-to-br from-brandGold/10 via-white to-brandBlue/10 rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-brandGold hover:shadow-2xl transition-all duration-300 group hover:scale-105">
      <div class="flex items-center justify-center w-16 h-16 rounded-full bg-brandGold/20 mb-4"><i class="fas fa-calendar-day text-3xl text-brandGold"></i></div>
      <h3 class="font-bold text-xl text-brandGold mb-2">Wednesday</h3>
      <p class="text-brandCharcoal mb-2 font-medium">Service: 9:00 AM - 6:00 PM</p>
      <p class="text-brandCharcoal mb-2 font-medium">Revival: 6:00 PM - 9:00 PM</p>
    </div>
    <div class="bg-gradient-to-br from-brandCharcoal/10 via-white to-brandBlue/10 rounded-2xl shadow-lg p-8 flex flex-col items-center border-t-4 border-brandCharcoal hover:shadow-2xl transition-all duration-300 group hover:scale-105">
      <div class="flex items-center justify-center w-16 h-16 rounded-full bg-brandCharcoal/20 mb-4"><i class="fas fa-moon text-3xl text-brandCharcoal"></i></div>
      <h3 class="font-bold text-xl text-brandCharcoal mb-2">Friday</h3>
      <p class="text-brandCharcoal mb-2 font-medium">Service: 9:00 AM - 6:00 PM</p>
      <p class="text-brandCharcoal mb-2 font-medium">Revival: 6:00 PM - 9:00 PM</p>
      <p class="text-brandCharcoal mb-2 font-medium">Kesha: 10:00 PM - 4:00 AM</p>
    </div>
  </div>
  <a href="https://goo.gl/maps/yourchurchlocation" target="_blank" class="px-8 py-3 rounded-full bg-brandGold text-brandCharcoal font-bold text-lg shadow hover:bg-brandBlue hover:text-white transition flex items-center gap-2"><i class="fas fa-map-marker-alt"></i> Get Directions</a>
</section>

<!-- Collapsible FAQ Section -->
<section class="container mx-auto py-16 px-4 md:px-8 max-w-2xl reveal">
  <h2 class="text-3xl font-bold text-brandPurple mb-8 text-center flex items-center gap-2"><i class="fas fa-question-circle"></i> Frequently Asked Questions</h2>
  <div class="divide-y divide-brandGold/30" id="homepage-faq">
    <div>
      <button type="button" class="w-full text-left py-4 font-semibold text-lg text-brandBlue flex justify-between items-center focus:outline-none focus:ring-2 focus:ring-brandGold" aria-expanded="false" aria-controls="faq1" onclick="toggleFaq('faq1')">What time are your Sunday services? <span class="ml-2">+</span></button>
      <div id="faq1" class="hidden pb-4 text-gray-700">Sunday service: 9:00 AM – 4:00 PM. All are welcome!</div>
    </div>
    <div>
      <button type="button" class="w-full text-left py-4 font-semibold text-lg text-brandBlue flex justify-between items-center focus:outline-none focus:ring-2 focus:ring-brandGold" aria-expanded="false" aria-controls="faq2" onclick="toggleFaq('faq2')">How can I get involved in a ministry? <span class="ml-2">+</span></button>
      <div id="faq2" class="hidden pb-4 text-gray-700">Visit our Ministries page or talk to a leader after service to get connected.</div>
    </div>
    <div>
      <button type="button" class="w-full text-left py-4 font-semibold text-lg text-brandBlue flex justify-between items-center focus:outline-none focus:ring-2 focus:ring-brandGold" aria-expanded="false" aria-controls="faq3" onclick="toggleFaq('faq3')">Where is the church located? <span class="ml-2">+</span></button>
      <div id="faq3" class="hidden pb-4 text-gray-700">We’re in Nairobi, next to Co-operative Bank Kibra Branch. See Contact page for map.</div>
    </div>
  </div>
</section>
<script>
function toggleFaq(id) {
  const el = document.getElementById(id);
  const btn = el.previousElementSibling;
  const expanded = btn.getAttribute('aria-expanded') === 'true';
  btn.setAttribute('aria-expanded', !expanded);
  el.classList.toggle('hidden');
  btn.querySelector('span').textContent = expanded ? '+' : '–';
}
</script>
<?php include '../components/footer.php'; ?>

<!-- Main JS for interactivity -->
<script src="/assets/js/main.js"></script>
<!-- Auth Modal (Login/Register) -->
<div id="auth-modal" class="fixed inset-0 bg-black/60 flex items-center justify-center z-50 hidden p-2">
  <div class="bg-white rounded-3xl shadow-2xl p-6 md:p-10 max-w-md w-full relative max-h-[90vh] overflow-y-auto">
    <button onclick="closeAuthModal()" class="absolute top-2 right-2 text-brandPurple text-2xl font-bold">&times;</button>
    <div class="flex justify-center gap-4 mb-6">
      <button id="login-tab" class="px-4 py-2 rounded-t-lg font-bold text-brandBlue border-b-2 border-brandBlue" onclick="showAuthTab('login')">Login</button>
      <button id="register-tab" class="px-4 py-2 rounded-t-lg font-bold text-brandPurple border-b-2 border-transparent" onclick="showAuthTab('register')">Register</button>
    </div>
    <div id="login-form" class="block">
      <form id="loginForm" class="flex flex-col gap-4" onsubmit="return handleLogin(event)">
        <div>
          <label for="login-email" class="block text-sm font-semibold mb-1">Email</label>
          <input type="email" id="login-email" name="email" placeholder="Email" required class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue">
        </div>
        <div>
          <label for="login-password" class="block text-sm font-semibold mb-1">Password</label>
          <div class="relative">
            <input type="password" id="login-password" name="password" placeholder="Password" required class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue pr-10">
            <button type="button" onclick="toggleLoginPassword()" tabindex="-1" class="absolute right-2 top-1/2 -translate-y-1/2 text-brandBlue text-lg focus:outline-none" aria-label="Show Password"><i id="login-eye-icon" class="fas fa-eye"></i></button>
          </div>
        </div>
        <button type="submit" class="w-full px-6 py-3 rounded-full bg-brandBlue text-white font-bold shadow hover:bg-brandPurple transition">Login</button>
        <button type="button" onclick="handleGoogleLogin()" class="w-full px-6 py-3 rounded-full bg-white border border-gray-300 text-brandBlue font-bold shadow hover:bg-blue-50 transition flex items-center justify-center gap-2"><img src="https://developers.google.com/identity/images/g-logo.png" alt="Google" class="w-5 h-5"> Login with Google</button>
      </form>
    </div>
    <div id="register-form" class="hidden">
      <form id="registerForm" class="flex flex-col gap-4" onsubmit="return handleRegister(event)">
        <div>
          <label for="register-name" class="block text-sm font-semibold mb-1">Name</label>
          <input type="text" id="register-name" name="name" placeholder="Full Name" required class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue">
        </div>
        <div>
          <label for="register-email" class="block text-sm font-semibold mb-1">Email</label>
          <input type="email" id="register-email" name="email" placeholder="Email" required class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue">
        </div>
        <div>
          <label for="register-password" class="block text-sm font-semibold mb-1">Password</label>
          <div class="relative">
            <input type="password" id="register-password" name="password" placeholder="Password" required class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue pr-10">
            <button type="button" onclick="toggleRegisterPassword()" tabindex="-1" class="absolute right-2 top-1/2 -translate-y-1/2 text-brandBlue text-lg focus:outline-none" aria-label="Show Password"><i id="register-eye-icon" class="fas fa-eye"></i></button>
          </div>
        </div>
        <div>
          <label for="register-confirm-password" class="block text-sm font-semibold mb-1">Confirm Password</label>
          <input type="password" id="register-confirm-password" name="confirm_password" placeholder="Confirm Password" required class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue">
        </div>
        <button type="submit" class="w-full px-6 py-3 rounded-full bg-brandPurple text-white font-bold shadow hover:bg-brandBlue transition">Register</button>
        <button type="button" onclick="handleGoogleLogin()" class="w-full px-6 py-3 rounded-full bg-white border border-gray-300 text-brandBlue font-bold shadow hover:bg-blue-50 transition flex items-center justify-center gap-2"><img src="https://developers.google.com/identity/images/g-logo.png" alt="Google" class="w-5 h-5"> Register with Google</button>
      </form>
    </div>
  </div>
</div>
<script>
function openAuthModal() {
  document.getElementById('auth-modal').classList.remove('hidden');
}
function closeAuthModal() {
  document.getElementById('auth-modal').classList.add('hidden');
}
function showAuthTab(tab) {
  document.getElementById('login-form').classList.toggle('hidden', tab !== 'login');
  document.getElementById('register-form').classList.toggle('hidden', tab !== 'register');
  document.getElementById('login-tab').classList.toggle('border-b-2', tab === 'login');
  document.getElementById('login-tab').classList.toggle('text-brandBlue', tab === 'login');
  document.getElementById('register-tab').classList.toggle('border-b-2', tab === 'register');
  document.getElementById('register-tab').classList.toggle('text-brandPurple', tab === 'register');
}
function toggleLoginPassword() {
  const pw = document.getElementById('login-password');
  const icon = document.getElementById('login-eye-icon');
  if (pw.type === 'password') {
    pw.type = 'text';
    icon.classList.remove('fa-eye');
    icon.classList.add('fa-eye-slash');
  } else {
    pw.type = 'password';
    icon.classList.remove('fa-eye-slash');
    icon.classList.add('fa-eye');
  }
}
function toggleRegisterPassword() {
  const pw = document.getElementById('register-password');
  const icon = document.getElementById('register-eye-icon');
  if (pw.type === 'password') {
    pw.type = 'text';
    icon.classList.remove('fa-eye');
    icon.classList.add('fa-eye-slash');
  } else {
    pw.type = 'password';
    icon.classList.remove('fa-eye-slash');
    icon.classList.add('fa-eye');
  }
}
// Placeholder for Google login/register
function handleGoogleLogin() {
  alert('Google login/register integration coming soon!');
}
// Placeholder for backend login/register
function handleLogin(e) {
  e.preventDefault();
  // Simulate login success for standard user
  closeAuthModal();
  document.getElementById('login-register-btn').style.display = 'none';
  document.getElementById('user-profile-nav').style.display = 'flex';
  document.getElementById('user-profile-img').src = 'https://randomuser.me/api/portraits/men/32.jpg'; // Placeholder
  document.getElementById('user-profile-img').style.display = 'block';
  document.getElementById('user-profile-name').textContent = 'John Doe';
  return false;
}
function handleRegister(e) {
  e.preventDefault();
  // Simulate registration success for standard user
  closeAuthModal();
  document.getElementById('login-register-btn').style.display = 'none';
  document.getElementById('user-profile-nav').style.display = 'flex';
  document.getElementById('user-profile-img').src = 'https://randomuser.me/api/portraits/women/44.jpg'; // Placeholder
  document.getElementById('user-profile-img').style.display = 'block';
  document.getElementById('user-profile-name').textContent = 'Jane Guest';
  return false;
}
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</body>
</html>
