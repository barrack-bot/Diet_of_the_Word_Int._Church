<?php $page_title = 'Donate | Diet of the Word Int. Church'; ?>
<?php include_once '../components/head-public.php'; ?>
<?php include_once '../components/header.php'; ?>

<!-- Donate Hero -->
<section class="reveal relative min-h-[30vh] flex items-center justify-center text-white text-center overflow-hidden">
  <img src="/assets/images/hero/sam-balye-WNVnnHHcBeM-unsplash.jpg" alt="Donate background" class="absolute inset-0 w-full h-full object-cover opacity-50 max-w-full h-auto" loading="lazy"/>
  <div class="absolute inset-0 bg-black/60"></div>
  <div class="relative z-10 max-w-2xl mx-auto px-4 py-12 flex flex-col items-center gap-4 animate-fade-in">
    <h1 class="about-hero-font text-5xl md:text-7xl font-extrabold mb-2 drop-shadow-xl tracking-tight animate-slide-in flex items-center gap-3"><i class="fas fa-hand-holding-heart"></i> Support Our Ministry</h1>
    <p class="text-lg md:text-xl mb-2 font-medium drop-shadow">Your generosity helps us reach more people and serve our community.</p>
  </div>
</section>

<!-- Giving Options -->
<section id="giving-options" class="reveal container mx-auto py-16 px-4 md:px-8">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16">
    <div class="bg-white rounded-3xl shadow-2xl p-10 flex flex-col items-center border-t-8 border-brandBlue hover:shadow-3xl hover:-translate-y-2 transition-all duration-300 group aos-init aos-animate" data-aos="fade-up">
      <div class="w-16 h-16 flex items-center justify-center rounded-full bg-gradient-to-br from-brandBlue to-brandPurple mb-4 shadow-lg">
        <i class="fas fa-globe text-3xl text-white"></i>
      </div>
      <h2 class="about-hero-font text-2xl font-bold text-brandPurple mb-4">Give Online</h2>
      <p class="text-gray-700 mb-4 text-center">Use our secure online giving platform to make a one-time or recurring donation.</p>
      <button type="button" onclick="openGiveModal()" class="px-6 py-3 rounded-full bg-brandBlue text-white font-bold shadow hover:bg-brandPurple transition mb-2 flex items-center gap-2"><i class="fas fa-donate"></i> Give Now</button>
      <span class="text-xs text-gray-400">(Online giving integration coming soon)</span>
    </div>
    <div class="bg-white rounded-3xl shadow-2xl p-10 flex flex-col items-center border-t-8 border-brandGold hover:shadow-3xl hover:-translate-y-2 transition-all duration-300 group aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
      <div class="w-16 h-16 flex items-center justify-center rounded-full bg-gradient-to-br from-brandGold to-brandPurple mb-4 shadow-lg">
        <i class="fas fa-hand-holding-usd text-3xl text-white"></i>
      </div>
      <h2 class="about-hero-font text-2xl font-bold text-brandPurple mb-4">Other Ways to Give</h2>
      <div class="bg-brandBlue/10 rounded-xl p-8 flex flex-col items-center w-full">
        <h3 class="font-bold text-xl text-brandBlue mb-4 flex items-center gap-2"><i class="fas fa-gift"></i> Offering, Tithe, & General Support</h3>
        <div class="text-lg mb-2">M-PESA Till Number: <span class="font-bold" id="mpesa">831821</span> <button onclick="copyToClipboard('mpesa')" class="ml-2 px-2 py-1 rounded bg-brandGold text-brandCharcoal text-xs font-bold hover:bg-brandPurple hover:text-white transition" aria-label="Copy M-PESA Till Number"><i class="fas fa-copy"></i></button></div>
        <div class="text-lg">Co-operative Bank Account Number: <span class="font-bold" id="bank">01128595667000</span> <button onclick="copyToClipboard('bank')" class="ml-2 px-2 py-1 rounded bg-brandGold text-brandCharcoal text-xs font-bold hover:bg-brandPurple hover:text-white transition" aria-label="Copy Bank Account Number"><i class="fas fa-copy"></i></button></div>
      </div>
    </div>
  </div>
</section>
<!-- Give Modal -->
<div id="give-modal" class="fixed inset-0 bg-black/60 flex items-center justify-center z-50 hidden p-2">
  <div class="bg-white rounded-2xl shadow-lg p-6 md:p-10 max-w-md w-full relative max-h-[90vh] overflow-y-auto">
    <button onclick="closeGiveModal()" class="absolute top-2 right-2 text-brandPurple text-2xl font-bold">&times;</button>
    <h2 class="about-hero-font text-2xl font-bold text-brandPurple mb-4 flex items-center gap-2"><i class="fas fa-donate"></i> Give Online</h2>
    <form id="give-form" class="flex flex-col gap-4" onsubmit="return submitGiveForm(event)">
      <div>
        <label for="give-amount" class="block text-sm font-semibold mb-1">Amount (KES)</label>
        <input type="number" id="give-amount" name="amount" min="1" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue" required>
      </div>
      <div>
        <label for="give-name" class="block text-sm font-semibold mb-1">Name</label>
        <input type="text" id="give-name" name="name" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue" required>
      </div>
      <div>
        <label for="give-email" class="block text-sm font-semibold mb-1">Email</label>
        <input type="email" id="give-email" name="email" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue" required>
      </div>
      <div>
        <label for="give-method" class="block text-sm font-semibold mb-1">Payment Method</label>
        <select id="give-method" name="method" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandGold" required onchange="togglePaymentFields()">
          <option value="">Select a method</option>
          <option value="mpesa">M-PESA</option>
          <option value="bank">Bank</option>
          <option value="card">Card</option>
        </select>
      </div>
      <div id="mpesa-fields" class="hidden">
        <label for="mpesa-phone" class="block text-sm font-semibold mb-1">M-PESA Phone Number</label>
        <input type="tel" id="mpesa-phone" name="mpesa-phone" pattern="[0-9]{10,13}" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue">
      </div>
      <div id="bank-fields" class="hidden">
        <label for="bank-ref" class="block text-sm font-semibold mb-1">Bank Reference Number</label>
        <input type="text" id="bank-ref" name="bank-ref" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue">
      </div>
      <div id="card-fields" class="hidden">
        <label for="card-number" class="block text-sm font-semibold mb-1">Card Number</label>
        <input type="text" id="card-number" name="card-number" maxlength="19" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue">
        <div class="flex gap-2 mt-2">
          <div class="flex-1">
            <label for="card-expiry" class="block text-sm font-semibold mb-1">Expiry</label>
            <input type="text" id="card-expiry" name="card-expiry" placeholder="MM/YY" maxlength="5" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue">
          </div>
          <div class="flex-1">
            <label for="card-cvc" class="block text-sm font-semibold mb-1">CVC</label>
            <input type="text" id="card-cvc" name="card-cvc" maxlength="4" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue">
          </div>
        </div>
      </div>
      <button type="submit" class="px-6 py-3 rounded bg-brandBlue text-white font-bold shadow hover:bg-brandPurple transition">Submit Payment</button>
      <div id="give-confirmation" class="hidden text-green-600 font-semibold text-center mt-2">Thank you! Your donation has been received.</div>
    </form>
  </div>
</div>
<script>
function copyToClipboard(id) {
  const el = document.getElementById(id);
  navigator.clipboard.writeText(el.textContent);
  el.classList.add('bg-green-100');
  setTimeout(() => el.classList.remove('bg-green-100'), 1000);
}
function openGiveModal() {
  document.getElementById('give-modal').classList.remove('hidden');
}
function closeGiveModal() {
  document.getElementById('give-modal').classList.add('hidden');
}
function togglePaymentFields() {
  const method = document.getElementById('give-method').value;
  document.getElementById('mpesa-fields').classList.toggle('hidden', method !== 'mpesa');
  document.getElementById('bank-fields').classList.toggle('hidden', method !== 'bank');
  document.getElementById('card-fields').classList.toggle('hidden', method !== 'card');
}
function submitGiveForm(e) {
  e.preventDefault();
  document.getElementById('give-confirmation').classList.remove('hidden');
  setTimeout(() => {
    document.getElementById('give-confirmation').classList.add('hidden');
    closeGiveModal();
  }, 2000);
  return false;
}
</script>

<!-- Call to Action -->
<section class="reveal bg-gradient-to-r from-brandBlue to-brandPurple py-16 text-center text-white">
  <h2 class="about-hero-font text-3xl font-bold mb-4">Thank You for Your Support!</h2>
  <p class="mb-6 text-lg">Your giving makes a difference. We are grateful for your partnership in ministry.</p>
  <a href="/pages/index.php" class="inline-block px-8 py-3 rounded-full bg-brandGold text-brandCharcoal font-bold text-lg shadow hover:bg-white hover:text-brandBlue transition">Back to Home</a>
</section>
<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({ once: true });
</script>

<?php include '../components/footer.php'; ?>

<!-- Main JS for interactivity -->
<script src="/assets/js/main.js"></script>
</body>
</html>
