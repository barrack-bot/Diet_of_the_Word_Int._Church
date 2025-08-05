<?php $page_title = 'Devotions | Diet of the Word Int. Church'; ?>
<?php include_once '../components/head-public.php'; ?>
<?php include_once '../components/header.php'; ?>
<?php include '../includes/functions.php'; ?>

<!-- Slim Hero/Banner Section -->
<section class="relative min-h-[30vh] flex items-center justify-center text-center overflow-hidden">
  <img src="/assets/images/hero/rosie-sun-rTwhmFSoXC8-unsplash.jpg" alt="Devotions Banner" class="absolute inset-0 w-full h-full object-cover opacity-60 max-w-full h-auto" loading="lazy">
  <div class="absolute inset-0 bg-black/50"></div>
  <div class="relative z-10 w-full flex flex-col items-center justify-center py-12">
    <h1 class="spiritual-header text-4xl md:text-5xl font-extrabold text-white drop-shadow-xl tracking-tight">Devotions</h1>
  </div>
</section>

<!-- SVG Divider -->
<div class="w-full overflow-hidden"><svg class="w-full h-8" viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="#F3F4F6" d="M0,80L1440,0L1440,80L0,80Z"/></svg></div>

<!-- Filter/Search Bar -->
<section class="container mx-auto px-4 md:px-8 mt-8">
  <form class="max-w-2xl mx-auto flex flex-col md:flex-row gap-4 items-center">
    <input id="devotion-search" type="text" placeholder="Search devotions..." class="w-full md:w-64 px-4 py-2 rounded border border-brandBlue focus:outline-none focus:ring-2 focus:ring-brandBlue text-brandCharcoal" />
    <button type="submit" class="px-6 py-2 rounded-full bg-brandBlue text-white font-bold shadow hover:bg-brandGold hover:text-brandCharcoal transition-all duration-300">Search</button>
  </form>
</section>

<!-- SVG Divider -->
<div class="w-full overflow-hidden"><svg class="w-full h-8" viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="#F3F4F6" d="M0,0L1440,80L0,80Z"/></svg></div>

<!-- Devotions Grid Section -->
<section class="container mx-auto py-16 px-4 md:px-8">
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
    <?php foreach ($devotions as $i => $devotion): ?>
    <?php
      $imgPath = get_image_path($devotion['img']);
      $imgFile = $_SERVER['DOCUMENT_ROOT'] . $imgPath;
      $placeholder = '/assets/images/devotions/placeholder.jpg';
      if (!file_exists($imgFile) || !is_file($imgFile)) {
        $imgPath = $placeholder;
      }
    ?>
    <div class="group bg-white rounded-2xl shadow-lg flex flex-col overflow-hidden border-t-4 border-brandBlue hover:shadow-2xl transition-all duration-300 hover:scale-105 mb-8">
      <img src="<?= htmlspecialchars($imgPath) ?>" alt="<?= htmlspecialchars($devotion['alt']) ?>" class="w-full h-44 object-cover rounded-t-2xl mb-4 group-hover:scale-105 transition-transform max-w-full h-auto" loading="lazy" onerror="this.onerror=null;this.src='<?= $placeholder ?>';">
      <div class="p-6 flex-1 flex flex-col">
        <h3 class="spiritual-header font-bold text-xl mb-2 text-brandCharcoal"><?= htmlspecialchars($devotion['title']) ?></h3>
        <p class="text-xs text-gray-500 mb-2">By <span class="font-semibold">John Doe</span> • <?= date('F Y') ?></p>
        <p class="text-gray-700 mb-4 flex-1 line-clamp-2"><?= htmlspecialchars($devotion['desc']) ?></p>
        <button 
          class="mt-auto inline-block px-6 py-2 rounded-full bg-brandBlue text-white font-bold shadow hover:bg-brandGold hover:text-brandCharcoal transition flex items-center gap-2 read-more-btn"
          data-index="<?= $i ?>"
        >
          <i class="fas fa-book-open"></i> Read More
        </button>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- SVG Divider -->
<div class="w-full overflow-hidden"><svg class="w-full h-8" viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="#F3F4F6" d="M0,0L1440,80L0,80Z"/></svg></div>

<!-- Devotion Modal -->
<div id="devotion-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden" aria-modal="true" role="dialog">
  <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-8 relative" role="document">
    <button id="close-modal" class="absolute top-3 right-3 text-gray-400 hover:text-gray-700 text-2xl font-bold" aria-label="Close modal">&times;</button>
    <div id="modal-image-container" class="mb-4"></div>
    <h2 id="modal-title" class="spiritual-header text-2xl font-bold mb-4"></h2>
    <div id="modal-content" class="text-gray-700"></div>
    <div id="modal-loading" class="flex items-center justify-center py-8 hidden"><svg class="animate-spin h-8 w-8 text-brandBlue" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg></div>
  </div>
</div>

<!-- Call to Action -->
<section class="max-w-3xl mx-auto my-16 px-4">
  <div class="bg-gradient-to-r from-brandBlue to-brandPurple rounded-3xl shadow-xl py-12 px-6 flex flex-col items-center text-center">
    <h2 class="spiritual-header text-3xl md:text-4xl font-extrabold text-white mb-3">Share Your Devotion!</h2>
    <p class="text-white/90 text-lg mb-8">Inspire others! Submit your own devotion to encourage the church family.</p>
    <a href="/pages/contact.php" class="px-8 py-3 rounded-full bg-brandGold text-brandCharcoal font-bold text-lg shadow hover:bg-white hover:text-brandBlue transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-brandGold flex items-center gap-2"><i class="fas fa-paper-plane"></i> Submit Devotion</a>
  </div>
</section>

<?php include '../components/footer.php'; ?>
<script src="/assets/js/main.js"></script>
<script>
// Modal logic for devotions with AJAX
const modal = document.getElementById('devotion-modal');
const modalTitle = document.getElementById('modal-title');
const modalContent = document.getElementById('modal-content');
const modalImage = document.getElementById('modal-image-container');
const modalLoading = document.getElementById('modal-loading');
const closeModalBtn = document.getElementById('close-modal');

Array.from(document.getElementsByClassName('read-more-btn')).forEach(btn => {
  btn.addEventListener('click', function() {
    const index = this.dataset.index;
    modalTitle.textContent = '';
    modalContent.innerHTML = '';
    modalImage.innerHTML = '';
    modalLoading.classList.remove('hidden');
    modal.classList.remove('hidden');
    closeModalBtn.focus();
    // AJAX fetch
    fetch(`/pages/devotion-modal.php?index=${index}`)
      .then(res => res.json())
      .then(data => {
        modalLoading.classList.add('hidden');
        if (data && data.title) {
          modalTitle.textContent = data.title;
          if (data.img) {
            modalImage.innerHTML = `<img src="${data.img}" alt="${data.alt || ''}" class="w-full h-44 object-cover rounded-xl mb-4 max-w-full h-auto">`;
          }
          modalContent.innerHTML = data.content || data.desc || '';
        } else {
          modalContent.innerHTML = '<span class="text-red-500">Devotion not found.</span>';
        }
      })
      .catch(() => {
        modalLoading.classList.add('hidden');
        modalContent.innerHTML = '<span class="text-red-500">Error loading devotion.</span>';
      });
  });
});
closeModalBtn.addEventListener('click', function() {
  modal.classList.add('hidden');
});
modal.addEventListener('click', function(e) {
  if (e.target === modal) {
    modal.classList.add('hidden');
  }
});
window.addEventListener('keydown', function(e) {
  if (!modal.classList.contains('hidden') && e.key === 'Escape') {
    modal.classList.add('hidden');
  }
});
</script>
</body>
</html>
