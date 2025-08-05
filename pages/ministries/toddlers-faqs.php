<?php
include_once '../../components/header.php';
?>
<section class="min-h-[30vh] flex items-center justify-center text-center bg-gradient-to-br from-blue-100 via-pink-100 to-purple-100 py-12">
  <div>
    <h1 class="text-4xl md:text-5xl font-extrabold text-green-700 mb-2" style="font-family: 'Fredoka One', cursive;">Parent FAQs</h1>
    <p class="text-lg text-green-600 mb-4">Answers to common questions about our Toddlers Ministry.</p>
    <a href="/ministries/toddlers.php" class="inline-block mt-2 px-4 py-2 rounded bg-blue-600 text-white font-bold hover:bg-blue-700 transition">Back to Toddlers Ministry</a>
  </div>
</section>
<section class="max-w-3xl mx-auto py-12 px-4">
  <div class="space-y-4">
    <div class="bg-white rounded-xl shadow p-4">
      <button class="w-full text-left font-bold text-blue-700 text-lg focus:outline-none" onclick="toggleFaq('faq1')">What ages are welcome in the Toddlers Ministry?</button>
      <div id="faq1" class="hidden mt-2 text-gray-700">Children ages 1-3 are welcome in our Toddlers Ministry.</div>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
      <button class="w-full text-left font-bold text-blue-700 text-lg focus:outline-none" onclick="toggleFaq('faq2')">How do you ensure safety and security?</button>
      <div id="faq2" class="hidden mt-2 text-gray-700">All volunteers are background-checked and trained. Our rooms are secure and designed for little ones.</div>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
      <button class="w-full text-left font-bold text-blue-700 text-lg focus:outline-none" onclick="toggleFaq('faq3')">Can parents stay with their child?</button>
      <div id="faq3" class="hidden mt-2 text-gray-700">Yes, parents are welcome to stay and help their child adjust.</div>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
      <button class="w-full text-left font-bold text-blue-700 text-lg focus:outline-none" onclick="toggleFaq('faq4')">What should my child bring?</button>
      <div id="faq4" class="hidden mt-2 text-gray-700">Please bring a labeled bag with diapers, a change of clothes, and any comfort items.</div>
    </div>
  </div>
</section>
<script>
function toggleFaq(id) {
  var el = document.getElementById(id);
  el.classList.toggle('hidden');
}
</script>
<?php
include_once '../../components/footer.php';
?> 