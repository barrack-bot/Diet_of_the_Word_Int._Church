<?php
$base = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Youth Ministry | Diet of the Word Int. Church</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; }
    .spiritual-header, .about-hero-font { font-family: 'Playfair Display', serif; }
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
<?php include_once '../../components/header.php'; ?>

<!-- Hero Section -->
<section class="reveal relative min-h-[30vh] flex items-center justify-center text-white text-center overflow-hidden">
  <img src="/assets/images/gallery/helena-lopes-e3OUQGT9bWU-unsplash.jpg" alt="Youth group having fun" class="absolute inset-0 w-full h-full object-cover opacity-70 pointer-events-none max-w-full h-auto" aria-hidden="true" loading="eager">
  <div class="absolute inset-0 bg-black/60"></div>
  <div class="relative z-10 max-w-2xl mx-auto px-4 py-10 flex flex-col items-center gap-6">
    <h1 class="about-hero-font text-5xl md:text-7xl font-extrabold mb-2 drop-shadow-xl tracking-tight animate-slide-in flex items-center gap-3"><i class="fas fa-user-graduate"></i> Youth Ministry</h1>
    <h2 class="text-xl md:text-2xl font-semibold text-brandGold mb-2 tracking-wide flex items-center gap-2"><i class="fas fa-users"></i> Connecting, serving, and growing together</h2>
    <p class="text-lg md:text-xl mb-2 text-white/90">A vibrant community for young adults ages 18-25 to connect, serve, and grow in faith and purpose.</p>
    <a href="#philosophy" class="inline-block px-8 py-3 rounded-full bg-gradient-to-r from-brandPurple to-brandBlue text-white font-bold text-lg shadow hover:from-brandBlue hover:to-brandPurple transition flex items-center gap-2 mt-4"><i class="fas fa-arrow-down"></i> Learn More</a>
  </div>
</section>

<!-- About the Ministry -->
<section id="philosophy" class="reveal container mx-auto py-16 px-4 md:px-8 grid md:grid-cols-2 gap-12 items-center">
  <div>
    <h2 class="about-hero-font text-3xl font-extrabold text-brandCharcoal mb-4">Our Philosophy</h2>
    <ul class="space-y-4 mb-6">
      <li class="flex items-start gap-4"><span class="text-3xl text-brandBlue"><i class="fas fa-users"></i></span><span class="text-lg text-gray-800">Peer-led small groups and discussions</span></li>
      <li class="flex items-start gap-4"><span class="text-3xl text-brandPurple"><i class="fas fa-hands-helping"></i></span><span class="text-lg text-gray-800">Mentorship from caring adults</span></li>
      <li class="flex items-start gap-4"><span class="text-3xl text-brandGold"><i class="fas fa-star"></i></span><span class="text-lg text-gray-800">Leadership and service opportunities</span></li>
      <li class="flex items-start gap-4"><span class="text-3xl text-emerald-600"><i class="fas fa-heart"></i></span><span class="text-lg text-gray-800">Safe, inclusive, and welcoming environment</span></li>
      <li class="flex items-start gap-4"><span class="text-3xl text-pink-600"><i class="fas fa-seedling"></i></span><span class="text-lg text-gray-800">Real-world faith and life skills</span></li>
    </ul>
    <h3 class="text-xl font-semibold text-brandBlue mb-2 mt-6">Meet Our Team</h3>
    <div class="grid grid-cols-1 gap-4">
      <div class="flex items-center gap-4 bg-blue-50 rounded-xl p-4 shadow"><img src="/assets/images/gallery/helena-lopes-e3OUQGT9bWU-unsplash.jpg" alt="Pastor Grace" class="w-14 h-14 rounded-full object-cover border-2 border-brandBlue"><div><div class="font-bold text-brandBlue">Pastor Grace</div><div class="text-gray-700 text-sm">Young Adults Pastor</div></div></div>
      <div class="flex items-center gap-4 bg-purple-50 rounded-xl p-4 shadow"><img src="/assets/images/gallery/priscilla-du-preez-XkKCui44iM0-unsplash.jpg" alt="Mr. Alex" class="w-14 h-14 rounded-full object-cover border-2 border-brandPurple"><div><div class="font-bold text-brandPurple">Mr. Alex</div><div class="text-gray-700 text-sm">Small Groups</div></div></div>
      <div class="flex items-center gap-4 bg-yellow-50 rounded-xl p-4 shadow"><img src="/assets/images/gallery/naassom-azevedo-Q_Sei-TqSlc-unsplash.jpg" alt="Ms. Ruth" class="w-14 h-14 rounded-full object-cover border-2 border-brandGold"><div><div class="font-bold text-brandGold">Ms. Ruth</div><div class="text-gray-700 text-sm">Service & Outreach</div></div></div>
    </div>
  </div>
  <div class="flex flex-col items-center gap-6">
    <img src="/assets/images/gallery/helena-lopes-e3OUQGT9bWU-unsplash.jpg" alt="Youth group" class="rounded-xl shadow-lg w-full max-w-xs mb-2 max-w-full h-auto" loading="lazy">
    <blockquote class="italic text-brandCharcoal border-l-4 border-brandGold pl-4 mb-2 bg-white/80 rounded-xl p-4 shadow">“Youth Ministry has helped me find real friends and grow closer to God.”<br><span class="font-semibold">– Young Adult</span></blockquote>
  </div>
</section>

<!-- Team Section (modern cards with modal bios) -->
<section class="reveal container mx-auto py-12 px-4 md:px-8">
  <h2 class="about-hero-font text-2xl md:text-4xl font-extrabold text-brandBlue mb-8 text-center">Meet Our Leaders</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 justify-center">
    <div class="bg-white rounded-2xl shadow-xl p-8 flex flex-col items-center text-center hover:scale-105 transition-transform group aos-init aos-animate" data-aos="fade-up">
      <img src="/assets/images/gallery/helena-lopes-e3OUQGT9bWU-unsplash.jpg" alt="Pastor Grace" class="w-24 h-24 rounded-full border-4 border-brandBlue object-cover mb-4 shadow-lg max-w-full h-auto">
      <h3 class="font-extrabold text-xl text-brandBlue mb-1">Pastor Grace</h3>
      <p class="font-semibold text-brandBlue mb-2">Young Adults Pastor</p>
      <button onclick="openLeaderModal('grace')" class="mt-4 px-6 py-2 rounded bg-brandBlue text-white font-bold shadow hover:bg-brandPurple transition">View Bio</button>
    </div>
    <div class="bg-white rounded-2xl shadow-xl p-8 flex flex-col items-center text-center hover:scale-105 transition-transform group aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
      <img src="/assets/images/gallery/priscilla-du-preez-XkKCui44iM0-unsplash.jpg" alt="Mr. Alex" class="w-24 h-24 rounded-full border-4 border-brandPurple object-cover mb-4 shadow-lg max-w-full h-auto">
      <h3 class="font-extrabold text-xl text-brandPurple mb-1">Mr. Alex</h3>
      <p class="font-semibold text-brandPurple mb-2">Small Groups</p>
      <button onclick="openLeaderModal('alex')" class="mt-4 px-6 py-2 rounded bg-brandPurple text-white font-bold shadow hover:bg-brandBlue transition">View Bio</button>
    </div>
    <div class="bg-white rounded-2xl shadow-xl p-8 flex flex-col items-center text-center hover:scale-105 transition-transform group aos-init aos-animate" data-aos="fade-up" data-aos-delay="200">
      <img src="/assets/images/gallery/naassom-azevedo-Q_Sei-TqSlc-unsplash.jpg" alt="Ms. Ruth" class="w-24 h-24 rounded-full border-4 border-brandGold object-cover mb-4 shadow-lg max-w-full h-auto">
      <h3 class="font-extrabold text-xl text-brandGold mb-1">Ms. Ruth</h3>
      <p class="font-semibold text-brandGold mb-2">Service & Outreach</p>
      <button onclick="openLeaderModal('ruth')" class="mt-4 px-6 py-2 rounded bg-brandGold text-brandCharcoal font-bold shadow hover:bg-brandBlue transition">View Bio</button>
    </div>
  </div>
  <div id="leader-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden p-2">
    <div class="bg-white rounded-2xl shadow-lg p-4 md:p-8 max-w-md w-full relative max-h-[90vh] overflow-y-auto">
      <button onclick="closeLeaderModal()" class="absolute top-2 right-2 text-brandPurple text-2xl font-bold">&times;</button>
      <div id="leader-modal-content"></div>
    </div>
  </div>
</section>
<script>
const leaderBios = {
  grace: {
    name: 'Pastor Grace',
    role: 'Young Adults Pastor',
    img: '/assets/images/gallery/helena-lopes-e3OUQGT9bWU-unsplash.jpg',
    bio: 'Pastor Grace is passionate about empowering young adults to live out their faith and purpose. She brings years of experience in youth and young adult ministry, and loves seeing lives transformed.'
  },
  alex: {
    name: 'Mr. Alex',
    role: 'Small Groups',
    img: '/assets/images/gallery/priscilla-du-preez-XkKCui44iM0-unsplash.jpg',
    bio: 'Mr. Alex leads our small groups, helping young adults connect, grow, and support one another in their faith journeys.'
  },
  ruth: {
    name: 'Ms. Ruth',
    role: 'Service & Outreach',
    img: '/assets/images/gallery/naassom-azevedo-Q_Sei-TqSlc-unsplash.jpg',
    bio: 'Ms. Ruth coordinates service and outreach projects, inspiring young adults to make a difference in the community.'
  }
};
function openLeaderModal(key) {
  const t = leaderBios[key];
  document.getElementById('leader-modal-content').innerHTML = `
    <img src="${t.img}" alt="${t.name}" class="w-20 h-20 rounded-full border-4 mb-4 mx-auto object-cover">
    <h3 class="font-bold text-2xl text-brandPurple mb-1">${t.name}</h3>
    <p class="font-semibold mb-2">${t.role}</p>
    <p class="text-brandCharcoal mb-2">${t.bio}</p>
  `;
  document.getElementById('leader-modal').classList.remove('hidden');
}
function closeLeaderModal() {
  document.getElementById('leader-modal').classList.add('hidden');
}
</script>

<!-- Programs & Activities Section (modern card grid) -->
<section class="reveal container mx-auto py-12 px-4 md:px-8">
  <h2 class="about-hero-font text-2xl md:text-4xl font-extrabold text-brandPurple mb-8 text-center">Programs & Activities</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
    <div class="program-card bg-white rounded-2xl shadow-xl p-0 flex flex-col items-center text-center hover:scale-105 transition-transform group overflow-hidden aos-init aos-animate" data-aos="fade-up">
      <div class="w-full h-44 flex items-center justify-center bg-gradient-to-br from-blue-600 to-purple-600 relative overflow-hidden">
        <span class="text-5xl z-10">📖</span>
        <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
      </div>
      <div class="p-6 flex-1 flex flex-col justify-between">
        <h3 class="text-xl font-bold mb-2 text-indigo-900">Bible Study</h3>
        <p class="text-gray-600 mb-4">Weekly deep dives into Scripture and real-life application.</p>
      </div>
    </div>
    <div class="program-card bg-white rounded-2xl shadow-xl p-0 flex flex-col items-center text-center hover:scale-105 transition-transform group overflow-hidden aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
      <div class="w-full h-44 flex items-center justify-center bg-gradient-to-br from-pink-600 to-rose-600 relative overflow-hidden">
        <span class="text-5xl z-10">🎶</span>
        <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
      </div>
      <div class="p-6 flex-1 flex flex-col justify-between">
        <h3 class="text-xl font-bold mb-2 text-pink-700">Worship Nights</h3>
        <p class="text-gray-600 mb-4">Experience God’s presence through music and creative arts.</p>
      </div>
    </div>
    <div class="program-card bg-white rounded-2xl shadow-xl p-0 flex flex-col items-center text-center hover:scale-105 transition-transform group overflow-hidden aos-init aos-animate" data-aos="fade-up" data-aos-delay="200">
      <div class="w-full h-44 flex items-center justify-center bg-gradient-to-br from-green-600 to-emerald-600 relative overflow-hidden">
        <span class="text-5xl z-10">🤝</span>
        <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
      </div>
      <div class="p-6 flex-1 flex flex-col justify-between">
        <h3 class="text-xl font-bold mb-2 text-green-700">Service Projects</h3>
        <p class="text-gray-600 mb-4">Make a difference in the community together.</p>
      </div>
    </div>
    <div class="program-card bg-white rounded-2xl shadow-xl p-0 flex flex-col items-center text-center hover:scale-105 transition-transform group overflow-hidden aos-init aos-animate" data-aos="fade-up" data-aos-delay="300">
      <div class="w-full h-44 flex items-center justify-center bg-gradient-to-br from-yellow-500 to-yellow-300 relative overflow-hidden">
        <span class="text-5xl z-10">🌱</span>
        <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
      </div>
      <div class="p-6 flex-1 flex flex-col justify-between">
        <h3 class="text-xl font-bold mb-2 text-yellow-700">Mentoring</h3>
        <p class="text-gray-600 mb-4">Grow with guidance from caring mentors and leaders.</p>
      </div>
    </div>
    <div class="program-card bg-white rounded-2xl shadow-xl p-0 flex flex-col items-center text-center hover:scale-105 transition-transform group overflow-hidden aos-init aos-animate" data-aos="fade-up" data-aos-delay="400">
      <div class="w-full h-44 flex items-center justify-center bg-gradient-to-br from-indigo-600 to-blue-600 relative overflow-hidden">
        <span class="text-5xl z-10">🎉</span>
        <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
      </div>
      <div class="p-6 flex-1 flex flex-col justify-between">
        <h3 class="text-xl font-bold mb-2 text-indigo-700">Events & Hangouts</h3>
        <p class="text-gray-600 mb-4">Fun, faith-filled events and social nights for all.</p>
      </div>
    </div>
    <div class="program-card bg-white rounded-2xl shadow-xl p-0 flex flex-col items-center text-center hover:scale-105 transition-transform group overflow-hidden aos-init aos-animate" data-aos="fade-up" data-aos-delay="500">
      <div class="w-full h-44 flex items-center justify-center bg-gradient-to-br from-purple-600 to-pink-600 relative overflow-hidden">
        <span class="text-5xl z-10">🏕️</span>
        <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
      </div>
      <div class="p-6 flex-1 flex flex-col justify-between">
        <h3 class="text-xl font-bold mb-2 text-purple-700">Retreats & Camps</h3>
        <p class="text-gray-600 mb-4">Unforgettable getaways for spiritual growth and fun.</p>
      </div>
  </div>
  </div>
</section>

<!-- Gallery Section (real images) -->
<section class="reveal container mx-auto py-12 px-4 md:px-8">
  <h2 class="about-hero-font text-2xl md:text-4xl font-extrabold text-brandCharcoal mb-8 text-center">Gallery</h2>
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <img src="/assets/images/gallery/ivana-cajina-dnL6ZIpht2s-unsplash.jpg" alt="Youth activity 1" class="rounded-lg shadow-md object-cover h-32 w-full max-w-full h-auto" loading="lazy">
    <img src="/assets/images/gallery/bruce-mars-8YG31Xn4dSw-unsplash.jpg" alt="Youth activity 2" class="rounded-lg shadow-md object-cover h-32 w-full max-w-full h-auto" loading="lazy">
    <img src="/assets/images/gallery/priscilla-du-preez-XkKCui44iM0-unsplash.jpg" alt="Youth activity 3" class="rounded-lg shadow-md object-cover h-32 w-full max-w-full h-auto" loading="lazy">
    <img src="/assets/images/gallery/helena-lopes-PGnqT0rXWLs-unsplash.jpg" alt="Youth activity 4" class="rounded-lg shadow-md object-cover h-32 w-full max-w-full h-auto" loading="lazy">
  </div>
</section>

<!-- FAQ Accordion (upgraded) -->
<section class="reveal container mx-auto py-12 px-4 md:px-8">
  <h2 class="about-hero-font text-2xl md:text-4xl font-extrabold text-brandBlue mb-8 text-center">Frequently Asked Questions</h2>
  <div class="max-w-2xl mx-auto divide-y divide-brandCharcoal/30 rounded-2xl bg-white/80 shadow-lg" id="faq-accordion">
    <div>
      <button type="button" class="w-full text-left py-4 font-semibold text-lg text-brandBlue flex justify-between items-center focus:outline-none focus:ring-2 focus:ring-brandGold" aria-expanded="false" aria-controls="faq1" onclick="toggleFaq('faq1')">Can I join if I’m new to church? <span class="ml-2">+</span></button>
      <div id="faq1" class="hidden pb-4 text-gray-700">Absolutely! Everyone is welcome, no matter your background or experience.</div>
    </div>
    <div>
      <button type="button" class="w-full text-left py-4 font-semibold text-lg text-brandBlue flex justify-between items-center focus:outline-none focus:ring-2 focus:ring-brandGold" aria-expanded="false" aria-controls="faq2" onclick="toggleFaq('faq2')">What if I don’t know anyone? <span class="ml-2">+</span></button>
      <div id="faq2" class="hidden pb-4 text-gray-700">You’ll make friends quickly! Our leaders and members are excited to welcome you.</div>
    </div>
    <div>
      <button type="button" class="w-full text-left py-4 font-semibold text-lg text-brandBlue flex justify-between items-center focus:outline-none focus:ring-2 focus:ring-brandGold" aria-expanded="false" aria-controls="faq3" onclick="toggleFaq('faq3')">How do I get updates? <span class="ml-2">+</span></button>
      <div id="faq3" class="hidden pb-4 text-gray-700">Sign up for our newsletter or contact us at youth@dietchurch.org for updates and info.</div>
    </div>
    <div>
      <button type="button" class="w-full text-left py-4 font-semibold text-lg text-brandBlue flex justify-between items-center focus:outline-none focus:ring-2 focus:ring-brandGold" aria-expanded="false" aria-controls="faq4" onclick="toggleFaq('faq4')">How do I get involved? <span class="ml-2">+</span></button>
      <div id="faq4" class="hidden pb-4 text-gray-700">Just show up to a meeting or event, or contact us in advance at youth@dietchurch.org.</div>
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

<!-- Call to Action (modernized) -->
<section class="reveal bg-gradient-to-r from-brandCharcoal to-brandBlue py-16 text-center text-white">
  <h2 class="about-hero-font text-3xl font-bold mb-4">Ready to find your place and purpose?</h2>
  <p class="mb-6 text-lg">Contact our Youth Ministry team or join us for an event. We can’t wait to welcome you!</p>
  <a href="<?= $base ?>/pages/contact.php" class="inline-block px-8 py-3 rounded-full bg-brandGold text-brandCharcoal font-bold text-lg shadow hover:bg-white hover:text-brandBlue transition">Contact Us</a>
</section>

<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({ once: true });
</script>
<?php include '../../components/footer.php'; ?>
<script src="/assets/js/main.js"></script>
</body>
</html>
