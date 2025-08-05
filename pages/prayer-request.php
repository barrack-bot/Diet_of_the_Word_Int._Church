<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Prayer Request | Diet of the Word Int. Church</title>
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
<?php include_once '../components/header.php'; ?>

<!-- Slim Hero/Banner Section -->
<section class="relative min-h-[30vh] flex items-center justify-center text-center overflow-hidden">
  <img src="/assets/images/prayer-hero.jpg" alt="Prayer Request Banner" class="absolute inset-0 w-full h-full object-cover opacity-60 max-w-full h-auto" loading="lazy">
  <div class="absolute inset-0 bg-black/50"></div>
  <div class="relative z-10 w-full flex flex-col items-center justify-center py-12">
    <h1 class="spiritual-header text-4xl md:text-5xl font-extrabold text-white drop-shadow-xl tracking-tight">Prayer Request</h1>
  </div>
</section>

<!-- SVG Divider -->
<div class="w-full overflow-hidden"><svg class="w-full h-8" viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="#F3F4F6" d="M0,80L1440,0L1440,80L0,80Z"/></svg></div>

<!-- Featured Testimonial/Scripture -->
<section class="reveal relative z-10 bg-white py-8 px-4 md:px-0 flex justify-center">
  <div class="max-w-2xl text-center">
    <blockquote class="text-xl md:text-2xl italic text-brandPurple font-semibold mb-2">“Do not be anxious about anything, but in every situation, by prayer and petition, with thanksgiving, present your requests to God.”</blockquote>
    <div class="text-brandGold font-bold mb-2">— Philippians 4:6</div>
    <div class="text-gray-500 text-sm">Your requests are confidential and handled with care by our prayer team.</div>
  </div>
</section>

<!-- Enhanced Prayer Request Form -->
<section id="prayer-form" class="reveal container mx-auto py-16 px-4 md:px-8 flex justify-center">
  <form class="bg-white rounded-xl shadow-lg p-8 flex flex-col gap-6 w-full max-w-xl" method="post" action="#">
    <h2 class="text-2xl font-bold text-brandPurple mb-2">Submit a Prayer Request</h2>
    <div class="flex flex-col md:flex-row gap-4">
      <div class="flex-1">
        <label for="prayer-name" class="block text-sm font-semibold mb-1">Name <span class="text-gray-400">(optional)</span></label>
        <input type="text" id="prayer-name" name="prayer-name" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue">
      </div>
      <div class="flex-1">
        <label for="prayer-email" class="block text-sm font-semibold mb-1">Email <span class="text-gray-400">(optional)</span></label>
        <input type="email" id="prayer-email" name="prayer-email" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue">
      </div>
    </div>
    <div>
      <label for="prayer-message" class="block text-sm font-semibold mb-1">Prayer Request <span class="text-red-500">*</span></label>
      <textarea id="prayer-message" name="prayer-message" rows="5" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue" required></textarea>
    </div>
    <div class="flex flex-col md:flex-row gap-4">
      <div class="flex-1">
        <label for="prayer-type" class="block text-sm font-semibold mb-1">Request Type <span class="text-gray-400">(optional)</span></label>
        <select id="prayer-type" name="prayer-type" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandGold">
          <option value="">Select type</option>
          <option value="healing">Healing</option>
          <option value="family">Family</option>
          <option value="guidance">Guidance</option>
          <option value="thanksgiving">Thanksgiving</option>
          <option value="other">Other</option>
        </select>
      </div>
      <div class="flex-1 flex items-center gap-2 mt-4 md:mt-0">
        <input type="checkbox" id="prayer-anonymous" name="prayer-anonymous" class="rounded border-gray-300 focus:ring-brandGold">
        <label for="prayer-anonymous" class="text-sm">Submit anonymously</label>
      </div>
    </div>
    <div class="flex flex-col md:flex-row gap-4">
      <div class="flex-1 flex items-center gap-2">
        <input type="checkbox" id="prayer-consent" name="prayer-consent" class="rounded border-gray-300 focus:ring-brandGold">
        <label for="prayer-consent" class="text-sm">I consent to share this request with the prayer team</label>
      </div>
      <div class="flex-1 flex items-center gap-2">
        <input type="checkbox" id="prayer-followup" name="prayer-followup" class="rounded border-gray-300 focus:ring-brandGold">
        <label for="prayer-followup" class="text-sm">I would like a follow-up from a pastor</label>
      </div>
    </div>
    <button type="submit" class="px-6 py-3 rounded bg-brandBlue text-white font-bold shadow hover:bg-brandPurple transition">Send Prayer Request</button>
    <!-- Confirmation message placeholder -->
    <div id="prayer-confirmation" class="hidden text-green-600 font-semibold text-center mt-2">Thank you! Your prayer request has been received.</div>
  </form>
</section>

<!-- Enhanced Encouragement Section -->
<section class="reveal relative bg-gradient-to-r from-brandBlue to-brandPurple py-20 text-center text-white overflow-hidden">
  <img src="/assets/images/prayer-encouragement.jpg" alt="Encouragement background" class="absolute inset-0 w-full h-full object-cover opacity-30 max-w-full h-auto" loading="lazy"/>
  <div class="absolute inset-0 bg-black/40"></div>
  <div class="relative z-10 max-w-2xl mx-auto px-4">
    <h2 class="text-4xl font-extrabold mb-4 drop-shadow">You're Not Alone</h2>
    <p class="mb-6 text-lg font-medium drop-shadow">Our prayer team is here for you. Whatever you're facing, we care and will lift you up in prayer.</p>
    <blockquote class="italic text-brandGold text-xl font-semibold mb-6">“When I reached out for prayer, I felt so supported and encouraged. Thank you for standing with me!”<br><span class="block text-sm text-white/80 mt-2">— A Grateful Member</span></blockquote>
    <div class="flex flex-col sm:flex-row gap-4 justify-center mt-8">
      <a href="/pages/contact.php" class="px-8 py-3 rounded-full bg-brandGold text-brandCharcoal font-bold text-lg shadow hover:bg-white hover:text-brandBlue transition">Join the Prayer Team</a>
      <a href="#prayer-form" class="px-8 py-3 rounded-full bg-white text-brandBlue font-bold text-lg shadow hover:bg-brandGold hover:text-brandCharcoal transition">Submit Another Request</a>
    </div>
  </div>
</section>

<?php include '../components/footer.php'; ?>

<!-- Main JS for interactivity -->
<script src="/assets/js/main.js"></script>
<script>
// Optional: Show confirmation message on submit (client-side demo only)
document.querySelector('form').addEventListener('submit', function(e) {
  e.preventDefault();
  document.getElementById('prayer-confirmation').classList.remove('hidden');
  this.reset();
});
</script>
</body>
</html> 