<?php include_once '../components/header.php'; ?>

<!-- Prayer Hero Section -->
<section class="reveal relative min-h-screen flex items-center justify-center bg-gradient-to-br from-brandBlue via-brandPurple to-brandCharcoal text-white text-center overflow-hidden">
  <img src="/assets/images/prayer-hero.jpg" alt="Prayer background" class="absolute inset-0 w-full h-full object-cover opacity-40" loading="lazy"/>
  <div class="absolute inset-0 bg-black/60"></div>
  <div class="relative z-10 max-w-2xl mx-auto px-4 py-24 flex flex-col items-center gap-6 animate-fade-in">
    <h1 class="text-5xl md:text-7xl font-extrabold mb-2 drop-shadow-xl tracking-tight animate-slide-in flex items-center gap-3"><i class="fas fa-praying-hands"></i> Prayer</h1>
    <p class="text-lg md:text-2xl mb-6 font-medium drop-shadow">Experience the power, peace, and presence of God through prayer.</p>
    <div class="mt-10 animate-bounce">
      <a href="#power-of-prayer" aria-label="Scroll down">
        <svg class="w-8 h-8 mx-auto text-brandGold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
      </a>
    </div>
  </div>
</section>

<!-- Power of Prayer Section -->
<section id="power-of-prayer" class="reveal container mx-auto py-20 px-4 md:px-8 flex flex-col items-center text-center">
  <div class="max-w-2xl">
    <h2 class="text-3xl font-bold text-brandPurple mb-4 flex items-center gap-2 justify-center"><i class="fas fa-dove"></i> The Power of Prayer</h2>
    <blockquote class="italic text-brandGold border-l-4 border-brandBlue pl-4 mb-6">“Do not be anxious about anything, but in every situation, by prayer and petition, with thanksgiving, present your requests to God.”<br><span class="block text-brandGold font-bold mt-2">— Philippians 4:6</span></blockquote>
    <p class="text-lg text-brandCharcoal mb-6">Prayer is our direct line to God—bringing hope, healing, and strength. Whether you’re celebrating, struggling, or seeking guidance, you’re never alone. Our church family is here to pray with and for you.</p>
  </div>
</section>

<!-- Call to Action Section -->
<section class="reveal bg-gradient-to-r from-brandBlue to-brandPurple py-16 text-center text-white">
  <div class="max-w-2xl mx-auto px-4">
    <h2 class="text-3xl font-bold mb-4 flex items-center gap-2 justify-center"><i class="fas fa-hands-praying"></i> Need Prayer?</h2>
    <p class="mb-8 text-lg font-medium drop-shadow">Let us stand with you in faith. Submit a prayer request or join our prayer team to support others.</p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="/pages/prayer-request.php" class="px-8 py-3 rounded-full bg-brandGold text-brandCharcoal font-bold text-lg shadow hover:bg-white hover:text-brandBlue transition flex items-center gap-2"><i class="fas fa-paper-plane"></i> Submit a Prayer Request</a>
      <a href="/pages/contact.php" class="px-8 py-3 rounded-full bg-white text-brandBlue font-bold text-lg shadow hover:bg-brandGold hover:text-brandCharcoal transition flex items-center gap-2"><i class="fas fa-users"></i> Join the Prayer Team</a>
    </div>
  </div>
</section>

<?php include '../components/footer.php'; ?>
<script src="/assets/js/main.js"></script>



