<?php
$base = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sunday School | Diet of the Word Int. Church</title>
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
<?php include_once '../../components/header.php'; ?>

<!-- Hero Section (Consistent Style) -->
<section class="relative min-h-[30vh] flex items-center justify-center text-center overflow-hidden">
  <img src="/assets/images/hero/rosie-sun-rTwhmFSoXC8-unsplash.jpg" alt="Sunday School Banner" class="absolute inset-0 w-full h-full object-cover opacity-60 max-w-full h-auto" loading="lazy">
  <div class="absolute inset-0 bg-black/50"></div>
  <div class="relative z-10 w-full flex flex-col items-center justify-center py-12">
    <h1 class="spiritual-header text-4xl md:text-5xl font-extrabold text-white drop-shadow-xl tracking-tight flex items-center gap-3"><i class="fas fa-chalkboard-teacher"></i> Sunday School</h1>
    <h2 class="spiritual-header text-xl md:text-2xl font-semibold text-brandBlue mb-2 tracking-wide flex items-center gap-2"><i class="fas fa-child"></i> Building faith, one lesson at a time</h2>
    <p class="text-lg md:text-xl mb-2 text-white/90">A fun, interactive environment for children ages 5-11 to learn about God’s Word and grow in faith.</p>
    <span class="inline-block bg-brandBlue/20 text-brandBlue px-4 py-2 rounded-full font-medium text-base flex items-center gap-2"><i class="fas fa-seedling"></i> Why it matters: Early Bible teaching shapes a child’s heart for life.</span>
  </div>
</section>
<!-- SVG Divider -->
<div class="w-full overflow-hidden"><svg class="w-full h-8" viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="#F3F4F6" d="M0,80L1440,0L1440,80L0,80Z"/></svg></div>

<!-- Welcome Section (Advanced Professional Style) -->
<section class="container mx-auto py-16 px-4 md:px-8 text-center">
  <h2 class="spiritual-header text-4xl md:text-5xl font-extrabold text-brandBlue mb-2">Welcome to Sunday School</h2>
  <div class="w-24 h-1 bg-brandPurple mx-auto mb-8"></div>
  <p class="max-w-3xl mx-auto text-lg md:text-xl text-brandCharcoal mb-12">Our Sunday School ministry is dedicated to nurturing children (ages 3-12) in a safe, loving, and faith-filled environment. We partner with parents to lay a strong spiritual foundation, teaching biblical truths through creative lessons, worship, and hands-on activities. Every child is valued, known, and encouraged to grow in their relationship with Jesus.</p>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="bg-white rounded-2xl shadow p-8 flex flex-col items-center">
      <img src="/assets/images/custom/hands-bible.jpg" alt="Creative Bible Lessons" class="w-16 h-16 rounded-full object-cover shadow mb-4 max-w-full h-auto">
      <h3 class="font-bold text-xl text-brandBlue mb-2">Creative Bible Lessons</h3>
      <p class="text-brandCharcoal">Children learn foundational Bible stories and truths in a creative, age-appropriate environment.</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-8 flex flex-col items-center">
      <img src="/assets/images/custom/golden-music-note.jpg" alt="Worship & Music" class="w-16 h-16 rounded-full object-cover shadow mb-4 max-w-full h-auto">
      <h3 class="font-bold text-xl text-brandGold mb-2">Worship & Music</h3>
      <p class="text-brandCharcoal">Kids enjoy lively worship, singing, and music that helps them express their love for God.</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-8 flex flex-col items-center">
      <img src="/assets/images/custom/swing-ride.jpg" alt="Fun Activities" class="w-16 h-16 rounded-full object-cover shadow mb-4 max-w-full h-auto">
      <h3 class="font-bold text-xl text-emerald-600 mb-2">Fun Activities</h3>
      <p class="text-brandCharcoal">Games, crafts, and hands-on activities make learning about God fun and memorable.</p>
    </div>
  </div>
</section>

<!-- Programs & Activities Section (Advanced Professional Style) -->
<section class="container mx-auto py-16 px-4 md:px-8 text-center">
  <h2 class="spiritual-header text-4xl md:text-5xl font-extrabold text-brandBlue mb-2">Our Programs & Activities</h2>
  <div class="w-24 h-1 bg-brandPurple mx-auto mb-8"></div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="rounded-2xl shadow-lg bg-gradient-to-b from-brandBlue/80 to-brandBlue/40 p-8 flex flex-col items-start">
      <img src="/assets/images/custom/hands-bible.jpg" alt="Bible Story Time" class="w-14 h-14 rounded-full object-cover shadow mb-4 max-w-full h-auto">
      <h3 class="font-bold text-xl text-brandBlue mb-2">Bible Story Time</h3>
      <p class="text-brandCharcoal mb-3">Engaging storytelling brings the Bible to life for children of all ages.</p>
      <ul class="text-left text-brandCharcoal text-sm mb-4 pl-4 list-disc">
        <li>Age-graded classes (3-5, 6-8, 9-12)</li>
        <li>Interactive lessons & crafts</li>
        <li>Take-home devotionals</li>
    </ul>
      <a href="#" class="mt-auto px-6 py-2 rounded bg-brandBlue text-white font-bold shadow hover:bg-brandPurple transition">Learn More</a>
    </div>
    <div class="rounded-2xl shadow-lg bg-gradient-to-b from-brandGold/80 to-brandGold/40 p-8 flex flex-col items-start">
      <img src="/assets/images/custom/golden-music-note.jpg" alt="Worship & Music" class="w-14 h-14 rounded-full object-cover shadow mb-4 max-w-full h-auto">
      <h3 class="font-bold text-xl text-brandGold mb-2">Worship & Music</h3>
      <p class="text-brandCharcoal mb-3">Children participate in joyful worship, singing, and musical activities.</p>
      <ul class="text-left text-brandCharcoal text-sm mb-4 pl-4 list-disc">
        <li>Children's choir</li>
        <li>Worship with motions</li>
        <li>Instrument play</li>
    </ul>
      <a href="#" class="mt-auto px-6 py-2 rounded bg-brandGold text-white font-bold shadow hover:bg-brandBlue transition">Join Choir</a>
  </div>
    <div class="rounded-2xl shadow-lg bg-gradient-to-b from-emerald-200/80 to-emerald-100/40 p-8 flex flex-col items-start">
      <img src="/assets/images/custom/swing-ride.jpg" alt="Crafts & Games" class="w-14 h-14 rounded-full object-cover shadow mb-4 max-w-full h-auto">
      <h3 class="font-bold text-xl text-emerald-600 mb-2">Crafts & Games</h3>
      <p class="text-brandCharcoal mb-3">Hands-on crafts and fun games reinforce Bible lessons and build friendships.</p>
      <ul class="text-left text-brandCharcoal text-sm mb-4 pl-4 list-disc">
        <li>Weekly themed crafts</li>
        <li>Group games & relays</li>
        <li>Bible memory challenges</li>
      </ul>
      <a href="#" class="mt-auto px-6 py-2 rounded bg-emerald-500 text-white font-bold shadow hover:bg-brandBlue transition">See Activities</a>
    </div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
    <div class="rounded-2xl shadow-lg bg-gradient-to-b from-pink-400/80 to-pink-200/40 p-8 flex flex-col items-start">
      <div class="w-14 h-14 rounded-full bg-white/80 flex items-center justify-center mb-4"><i class="fas fa-people-arrows text-3xl text-pink-600"></i></div>
      <h3 class="font-bold text-xl text-pink-600 mb-2">Parent Connection</h3>
      <p class="text-brandCharcoal mb-3">We partner with parents through regular updates, resources, and family events.</p>
      <ul class="text-left text-brandCharcoal text-sm mb-4 pl-4 list-disc">
        <li>Parent newsletters</li>
        <li>Family worship Sundays</li>
        <li>Parenting workshops</li>
      </ul>
      <a href="#" class="mt-auto px-6 py-2 rounded bg-pink-600 text-white font-bold shadow hover:bg-brandBlue transition">Connect with Us</a>
    </div>
    <div class="rounded-2xl shadow-lg bg-gradient-to-b from-brandBlue/80 to-brandBlue/40 p-8 flex flex-col items-start">
      <div class="w-14 h-14 rounded-full bg-white/80 flex items-center justify-center mb-4"><i class="fas fa-calendar-alt text-3xl text-brandBlue"></i></div>
      <h3 class="font-bold text-xl text-brandBlue mb-2">Special Events</h3>
      <p class="text-brandCharcoal mb-3">Seasonal events, holiday programs, and outreach opportunities for families.</p>
      <ul class="text-left text-brandCharcoal text-sm mb-4 pl-4 list-disc">
        <li>Christmas & Easter programs</li>
        <li>Vacation Bible School</li>
        <li>Community outreach</li>
      </ul>
      <a href="#" class="mt-auto px-6 py-2 rounded bg-brandBlue text-white font-bold shadow hover:bg-brandGold transition">View Events</a>
    </div>
  </div>
</section>

<!-- Sunday School Leadership Section -->
<section class="container mx-auto py-16 px-4 md:px-8 text-center">
  <h2 class="spiritual-header text-4xl md:text-5xl font-extrabold text-brandBlue mb-2">Sunday School Leadership</h2>
  <div class="w-24 h-1 bg-brandPurple mx-auto mb-8"></div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="bg-white rounded-2xl shadow p-8 flex flex-col items-center">
      <img src="/assets/images/leadership/esther-mwangi.jpg" alt="Mrs. Esther Mwangi" class="w-24 h-24 rounded-full border-4 border-brandBlue object-cover mb-4 max-w-full h-auto">
      <h3 class="font-bold text-xl text-brandBlue mb-1">Mrs. Esther Mwangi</h3>
      <p class="text-brandBlue font-semibold mb-2">Sunday School Director</p>
      <p class="text-brandCharcoal mb-4">Mrs. Esther is passionate about teaching children and has over 15 years of experience in children's ministry.</p>
      <a href="#" class="px-6 py-2 rounded bg-brandBlue text-white font-bold shadow hover:bg-brandGold transition">Contact Mrs. Esther</a>
    </div>
    <div class="bg-white rounded-2xl shadow p-8 flex flex-col items-center">
      <img src="/assets/images/leadership/john-otieno.jpg" alt="Mr. John Otieno" class="w-24 h-24 rounded-full border-4 border-brandGold object-cover mb-4 max-w-full h-auto">
      <h3 class="font-bold text-xl text-brandGold mb-1">Mr. John Otieno</h3>
      <p class="text-brandGold font-semibold mb-2">Assistant Director</p>
      <p class="text-brandCharcoal mb-4">John supports the team and ensures every child feels welcome and included.</p>
      <a href="#" class="px-6 py-2 rounded bg-brandGold text-white font-bold shadow hover:bg-brandBlue transition">Contact John</a>
    </div>
    <div class="bg-white rounded-2xl shadow p-8 flex flex-col items-center">
      <img src="/assets/images/leadership/grace-wairimu.jpg" alt="Ms. Grace Wairimu" class="w-24 h-24 rounded-full border-4 border-emerald-400 object-cover mb-4 max-w-full h-auto">
      <h3 class="font-bold text-xl text-emerald-600 mb-1">Ms. Grace Wairimu</h3>
      <p class="text-emerald-600 font-semibold mb-2">Lead Teacher</p>
      <p class="text-brandCharcoal mb-4">Grace brings creativity and energy to every lesson, making learning about Jesus fun for all ages.</p>
      <a href="#" class="px-6 py-2 rounded bg-emerald-500 text-white font-bold shadow hover:bg-brandBlue transition">Contact Grace</a>
  </div>
  </div>
</section>

<!-- What Parents & Kids Say Section (Testimonial Carousel) -->
<section class="container mx-auto py-16 px-4 md:px-8 text-center">
  <h2 class="spiritual-header text-4xl md:text-5xl font-extrabold text-brandBlue mb-2">What Parents & Kids Say</h2>
  <div class="w-24 h-1 bg-brandPurple mx-auto mb-8"></div>
  <div class="max-w-2xl mx-auto">
    <div id="testimonial-carousel" class="bg-white rounded-2xl shadow p-8 flex flex-col items-center relative">
      <button id="testimonial-prev" class="absolute left-0 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white border shadow flex items-center justify-center text-brandBlue hover:bg-brandBlue hover:text-white transition"><i class="fas fa-chevron-left"></i></button>
      <div id="testimonial-content" class="flex flex-col items-center">
        <img src="/assets/images/testimonials/mary-njeri.jpg" alt="Mary Njeri" class="w-20 h-20 rounded-full border-4 border-brandBlue object-cover mb-4 max-w-full h-auto">
        <h3 class="font-bold text-lg text-brandBlue mb-1">Mary Njeri</h3>
        <p class="text-brandBlue font-semibold mb-2">Parent</p>
        <p class="italic text-brandCharcoal mb-4">"Sunday School has been a blessing for our family. My kids look forward to church every week and always come home excited to share what they've learned!"</p>
      </div>
      <button id="testimonial-next" class="absolute right-0 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white border shadow flex items-center justify-center text-brandBlue hover:bg-brandBlue hover:text-white transition"><i class="fas fa-chevron-right"></i></button>
      <div class="flex justify-center gap-2 mt-4" id="testimonial-dots">
        <span class="w-3 h-3 rounded-full bg-brandBlue"></span>
        <span class="w-3 h-3 rounded-full bg-brandBlue/30"></span>
        <span class="w-3 h-3 rounded-full bg-brandBlue/30"></span>
      </div>
    </div>
  </div>
</section>
<script>
const testimonials = [
  {
    img: '/assets/images/testimonials/mary-njeri.jpg',
    name: 'Mary Njeri',
    role: 'Parent',
    text: '"Sunday School has been a blessing for our family. My kids look forward to church every week and always come home excited to share what they\'ve learned!"',
    border: 'border-brandBlue',
  },
  {
    img: '/assets/images/testimonials/james-kamau.jpg',
    name: 'James Kamau',
    role: 'Parent',
    text: '"The teachers are so caring and creative. My son loves the crafts and music!"',
    border: 'border-brandGold',
  },
  {
    img: '/assets/images/testimonials/faith-wanjiku.jpg',
    name: 'Faith Wanjiku',
    role: 'Student',
    text: '"I love learning about Jesus and singing with my friends!"',
    border: 'border-emerald-400',
  },
];
let testimonialIndex = 0;
const testimonialContent = document.getElementById('testimonial-content');
const testimonialDots = document.getElementById('testimonial-dots');
function renderTestimonial(idx) {
  const t = testimonials[idx];
  testimonialContent.innerHTML = `
    <img src="${t.img}" alt="${t.name}" class="w-20 h-20 rounded-full border-4 ${t.border} object-cover mb-4">
    <h3 class="font-bold text-lg text-brandBlue mb-1">${t.name}</h3>
    <p class="text-brandBlue font-semibold mb-2">${t.role}</p>
    <p class="italic text-brandCharcoal mb-4">${t.text}</p>
  `;
  testimonialDots.innerHTML = testimonials.map((_, i) => `<span class="w-3 h-3 rounded-full ${i === idx ? 'bg-brandBlue' : 'bg-brandBlue/30'} cursor-pointer" data-dot="${i}"></span>`).join('');
}
function nextTestimonial() {
  testimonialIndex = (testimonialIndex + 1) % testimonials.length;
  renderTestimonial(testimonialIndex);
}
function prevTestimonial() {
  testimonialIndex = (testimonialIndex - 1 + testimonials.length) % testimonials.length;
  renderTestimonial(testimonialIndex);
}
document.getElementById('testimonial-next').onclick = nextTestimonial;
document.getElementById('testimonial-prev').onclick = prevTestimonial;
testimonialDots.onclick = function(e) {
  if (e.target.dataset.dot) {
    testimonialIndex = parseInt(e.target.dataset.dot);
    renderTestimonial(testimonialIndex);
  }
};
// Auto-slide every 5 seconds
setInterval(nextTestimonial, 5000);
renderTestimonial(testimonialIndex);
</script>

<!-- FAQ Accordion -->
<section class="reveal container mx-auto py-12 px-4 md:px-8">
  <h2 class="text-2xl font-bold text-brandGold mb-8 text-center">Frequently Asked Questions</h2>
  <div class="max-w-2xl mx-auto divide-y divide-brandBlue/30" id="faq-accordion">
    <div>
      <button type="button" class="w-full text-left py-4 font-semibold text-lg text-brandBlue flex justify-between items-center focus:outline-none focus:ring-2 focus:ring-brandGold" aria-expanded="false" aria-controls="faq1" onclick="toggleFaq('faq1')">What should my child bring? <span class="ml-2">+</span></button>
      <div id="faq1" class="hidden pb-4 text-gray-700">Just bring your child! We provide all materials and nut-free snacks. If your child has special needs or allergies, let us know.</div>
    </div>
    <div>
      <button type="button" class="w-full text-left py-4 font-semibold text-lg text-brandBlue flex justify-between items-center focus:outline-none focus:ring-2 focus:ring-brandGold" aria-expanded="false" aria-controls="faq2" onclick="toggleFaq('faq2')">Can I stay with my child? <span class="ml-2">+</span></button>
      <div id="faq2" class="hidden pb-4 text-gray-700">Absolutely! Parents are welcome to stay and observe or help your child adjust.</div>
    </div>
    <div>
      <button type="button" class="w-full text-left py-4 font-semibold text-lg text-brandBlue flex justify-between items-center focus:outline-none focus:ring-2 focus:ring-brandGold" aria-expanded="false" aria-controls="faq3" onclick="toggleFaq('faq3')">How do you handle emergencies? <span class="ml-2">+</span></button>
      <div id="faq3" class="hidden pb-4 text-gray-700">All volunteers are trained in emergency procedures and first aid. We will contact you immediately if needed.</div>
    </div>
    <div>
      <button type="button" class="w-full text-left py-4 font-semibold text-lg text-brandBlue flex justify-between items-center focus:outline-none focus:ring-2 focus:ring-brandGold" aria-expanded="false" aria-controls="faq4" onclick="toggleFaq('faq4')">How do I register my child? <span class="ml-2">+</span></button>
      <div id="faq4" class="hidden pb-4 text-gray-700">You can register at check-in on Sunday or contact us in advance at sundayschool@dietchurch.org.</div>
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

<!-- Call to Action -->
<section class="reveal bg-gradient-to-r from-brandGold to-brandBlue py-16 text-center text-white">
  <h2 class="text-3xl font-bold mb-4">Ready to help your child grow in faith?</h2>
  <p class="mb-6 text-lg">Contact our Sunday School team or register your child today. We can’t wait to welcome you!</p>
  <a href="<?= $base ?>/pages/contact.php" class="inline-block px-8 py-3 rounded bg-brandBlue text-white font-bold text-lg shadow hover:bg-brandGold hover:text-brandCharcoal transition">Contact Us</a>
</section>

<?php include '../../components/footer.php'; ?>
<script src="/assets/js/main.js"></script>
</body>
</html>
