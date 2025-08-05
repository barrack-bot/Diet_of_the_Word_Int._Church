<?php
include_once '../../components/header.php';
?>
<section class="min-h-[30vh] flex items-center justify-center text-center bg-gradient-to-br from-blue-100 via-pink-100 to-purple-100 py-12">
  <div>
    <h1 class="text-4xl md:text-5xl font-extrabold text-pink-700 mb-2" style="font-family: 'Fredoka One', cursive;">All Toddler Lesson Resources</h1>
    <p class="text-lg text-pink-600 mb-4">Browse all our lesson notes, crafts, and videos for toddlers!</p>
    <a href="/ministries/toddlers.php" class="inline-block mt-2 px-4 py-2 rounded bg-blue-600 text-white font-bold hover:bg-blue-700 transition">Back to Toddlers Ministry</a>
  </div>
</section>
<section class="max-w-5xl mx-auto py-12 px-4">
  <div class="flex flex-wrap gap-3 mb-4 items-center justify-center">
    <button class="px-4 py-2 rounded-full bg-blue-100 text-blue-700 font-semibold hover:bg-blue-200">All</button>
    <button class="px-4 py-2 rounded-full bg-pink-100 text-pink-700 font-semibold hover:bg-pink-200">May 2024</button>
    <button class="px-4 py-2 rounded-full bg-purple-100 text-purple-700 font-semibold hover:bg-purple-200">April 2024</button>
    <button class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 font-semibold hover:bg-yellow-200">Bible Stories</button>
    <button class="px-4 py-2 rounded-full bg-green-100 text-green-700 font-semibold hover:bg-green-200">Crafts</button>
    <button class="px-4 py-2 rounded-full bg-indigo-100 text-indigo-700 font-semibold hover:bg-indigo-200">Music</button>
  </div>
  <div class="flex justify-center mb-8">
    <input type="text" placeholder="Search lessons..." class="w-full max-w-md px-4 py-2 rounded-full border-2 border-blue-200 focus:ring-2 focus:ring-blue-400 outline-none text-lg" />
  </div>
  <div class="grid gap-8 md:grid-cols-2">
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
</section>
<?php
include_once '../../components/footer.php';
?> 