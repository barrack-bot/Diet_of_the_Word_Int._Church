<?php
$base = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Ministries | Diet of the Word Int. Church</title>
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

<!-- Slim Hero/Banner Section -->
<section class="relative min-h-[30vh] flex items-center justify-center text-center overflow-hidden">
  <img src="/assets/images/hero/rod-long-DRgrzQQsJDA-unsplash.jpg" alt="Ministries Banner" class="absolute inset-0 w-full h-full object-cover opacity-60 max-w-full h-auto" loading="lazy">
  <div class="absolute inset-0 bg-black/50"></div>
  <div class="relative z-10 w-full flex flex-col items-center justify-center py-12">
    <h1 class="spiritual-header text-4xl md:text-5xl font-extrabold text-white drop-shadow-xl tracking-tight">Our Ministries</h1>
  </div>
</section>

<!-- Ministries Grid Section -->
<section class="relative py-16 px-4 md:px-8 bg-gradient-to-br from-brandBlue/5 via-brandGold/10 to-brandPurple/5 overflow-hidden">
  <!-- Optional SVG pattern/decorative element -->
  <svg class="absolute left-0 top-0 w-64 h-64 opacity-10 z-0" viewBox="0 0 200 200" fill="none"><circle cx="100" cy="100" r="100" fill="#00A1FF"/></svg>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10 z-10 relative">
    <?php
    $ministry_images = [
      '/assets/images/gallery/ivana-cajina-dnL6ZIpht2s-unsplash.jpg',
      '/assets/images/gallery/bruce-mars-8YG31Xn4dSw-unsplash.jpg',
      '/assets/images/gallery/priscilla-du-preez-XkKCui44iM0-unsplash.jpg',
      '/assets/images/gallery/helena-lopes-e3OUQGT9bWU-unsplash.jpg',
    ];
    $i = 0;
    ?>
    <?php foreach ([
      ['title' => 'Youth', 'desc' => 'Empowering the next generation to lead and serve.', 'link' => '/pages/ministries/youth.php'],
      ['title' => 'Teenagers', 'desc' => 'A safe space for teens to grow in faith and friendship.', 'link' => '/pages/ministries/teenagers.php'],
      ['title' => 'Toddlers', 'desc' => 'Nurturing faith and joy in our youngest members.', 'link' => '/pages/ministries/toddlers.php'],
      ['title' => 'Sunday School', 'desc' => 'Bible teaching and activities for kids.', 'link' => '/pages/ministries/sunday-school.php'],
    ] as $ministry): ?>
    <div class="group relative bg-white/70 backdrop-blur-lg rounded-2xl shadow-xl border-t-4 border-brandBlue hover:shadow-2xl hover:border-brandGold transition-all duration-300 hover:scale-105 mb-8 overflow-hidden" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
      <!-- Featured Badge -->
      <?php if ($i === 0): ?>
        <span class="absolute top-4 right-4 bg-brandGold text-brandCharcoal text-xs font-bold px-3 py-1 rounded-full shadow">Featured</span>
      <?php endif; ?>
      <!-- Ministry Image -->
      <div class="relative w-full h-48 overflow-hidden">
        <img src="<?= $ministry_images[$i] ?>" alt="<?= $ministry['title'] ?> ministry image" class="w-full h-full object-cover rounded-t-2xl shadow-lg group-hover:scale-110 transition-transform duration-500 max-w-full h-auto">
        <div class="absolute bottom-0 left-0 w-full bg-white/60 backdrop-blur-md py-2 px-4 rounded-b-2xl">
          <h3 class="spiritual-header font-bold text-lg text-brandCharcoal mb-0"><?= $ministry['title'] ?></h3>
        </div>
      </div>
      <div class="p-6 flex-1 flex flex-col items-center">
        <p class="text-gray-700 mb-4 text-center"><?= $ministry['desc'] ?></p>
        <a href="<?= $base . $ministry['link'] ?>" class="mt-auto px-6 py-2 rounded-full bg-brandBlue text-white font-bold shadow hover:bg-brandGold hover:text-brandCharcoal transition flex items-center gap-2"><i class="fas fa-arrow-right"></i> Learn More</a>
      </div>
    </div>
    <?php $i++; endforeach; ?>
  </div>
</section>
<!-- SVG Divider -->
<div class="w-full overflow-hidden my-12"><svg class="w-full h-8" viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="#F3F4F6" d="M0,0L1440,80L0,80Z"/></svg></div>
<!-- Call to Action Section -->
<section class="max-w-3xl mx-auto my-16 px-4">
  <div class="bg-gradient-to-r from-brandBlue to-brandPurple rounded-3xl shadow-xl py-12 px-6 flex flex-col items-center text-center">
    <h2 class="spiritual-header text-3xl md:text-4xl font-extrabold text-white mb-3">Get Involved!</h2>
    <p class="text-white/90 text-lg mb-8">Join a ministry and be part of a loving, growing community. There’s a place for everyone!</p>
    <a href="/pages/contact.php" class="px-8 py-3 rounded-full bg-brandGold text-brandCharcoal font-bold text-lg shadow hover:bg-white hover:text-brandBlue transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-brandGold flex items-center gap-2"><i class="fas fa-hands-helping"></i> Contact Us</a>
  </div>
</section>

<?php include '../../components/footer.php'; ?>
<script src="/assets/js/main.js"></script>
</body>
</html> 