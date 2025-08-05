<?php $page_title = 'Contact Us | Diet of the Word Int. Church'; ?>
<?php include_once '../components/head-public.php'; ?>
<?php include_once '../components/header.php'; ?>

<!-- Modern Contact Hero -->
<section class="reveal relative min-h-[30vh] flex items-center justify-center text-white text-center overflow-hidden">
  <img src="/assets/images/hero/rosie-sun-rTwhmFSoXC8-unsplash.jpg" alt="Contact background" class="absolute inset-0 w-full h-full object-cover opacity-40 max-w-full h-auto" loading="lazy"/>
  <div class="absolute inset-0 bg-black/60"></div>
  <div class="relative z-10 max-w-2xl mx-auto px-4 py-12 flex flex-col items-center gap-4 animate-fade-in">
    <h1 class="about-hero-font text-5xl md:text-7xl font-extrabold mb-2 drop-shadow-xl tracking-tight animate-slide-in flex items-center gap-3"><i class="fas fa-envelope"></i> Contact Us</h1>
    <blockquote class="italic text-brandGold border-l-4 border-brandBlue pl-4 mb-2">Proverbs 4:23 — "Above all else, guard your heart, for everything you do flows from it."</blockquote>
  </div>
</section>

<!-- Featured Testimonial/Scripture -->
<section class="relative z-10 bg-white py-8 px-4 md:px-0 flex justify-center">
  <div class="max-w-2xl text-center">
    <blockquote class="text-xl md:text-2xl italic text-brandPurple font-semibold mb-2">“Therefore welcome one another as Christ has welcomed you, for the glory of God.”</blockquote>
    <div class="text-brandGold font-bold mb-2">— Romans 15:7</div>
    <div class="text-gray-500 text-sm">We’re here to help, answer your questions, and make you feel at home.</div>
  </div>
</section>

<!-- Enhanced Contact Form & Info -->
<section id="contact-form" class="reveal container mx-auto py-16 px-4 md:px-8 grid md:grid-cols-2 gap-10 items-start">
  <!-- Contact Form -->
  <form class="bg-white rounded-xl shadow-lg p-8 flex flex-col gap-6 aos-init aos-animate" data-aos="fade-up" method="post" action="#">
    <h2 class="about-hero-font text-2xl font-bold text-brandPurple mb-2">Send Us a Message</h2>
    <div>
      <label for="subject" class="block text-sm font-semibold mb-1">Subject</label>
      <select id="subject" name="subject" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandGold" required>
        <option value="">Select a subject</option>
        <option value="general">General Inquiry</option>
        <option value="prayer">Prayer Request</option>
        <option value="visit">Plan a Visit</option>
        <option value="volunteering">Volunteering</option>
        <option value="other">Other</option>
      </select>
    </div>
    <div>
      <label for="name" class="block text-sm font-semibold mb-1">Name</label>
      <input type="text" id="name" name="name" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue" required>
    </div>
    <div>
      <label for="email" class="block text-sm font-semibold mb-1">Email</label>
      <input type="email" id="email" name="email" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue" required>
    </div>
    <div>
      <label for="message" class="block text-sm font-semibold mb-1">Message</label>
      <textarea id="message" name="message" rows="5" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brandBlue" required></textarea>
    </div>
    <div class="flex items-center gap-2">
      <input type="checkbox" id="contact-consent" name="contact-consent" class="rounded border-gray-300 focus:ring-brandGold">
      <label for="contact-consent" class="text-sm">I consent to be contacted for follow-up</label>
    </div>
    <button type="submit" class="px-6 py-3 rounded bg-brandBlue text-white font-bold shadow hover:bg-brandPurple transition">Send Message</button>
    <div id="contact-confirmation" class="hidden text-green-600 font-semibold text-center mt-2">Thank you! Your message has been received.</div>
  </form>
  <!-- Modern Contact Info & Map -->
  <div class="flex flex-col gap-8">
    <div class="bg-brandBlue/10 rounded-xl p-8 flex flex-col items-center aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
      <h2 class="about-hero-font text-2xl font-bold text-brandPurple mb-2">Church Info</h2>
      <ul class="text-brandCharcoal text-md space-y-2">
        <li class="flex items-center gap-2"><svg class="w-5 h-5 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 12.414a2 2 0 10-2.828 2.828l4.243 4.243a8 8 0 111.414-1.414z"/></svg> <span class="font-semibold">Kibra, adjacent to the Co-operative Bank Kibra Branch</span></li>
        <li class="flex items-center gap-2"><svg class="w-5 h-5 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 2v6a2 2 0 0 0 2 2h6"/></svg> info@dietchurch.org</li>
        <li class="flex items-center gap-2"><svg class="w-5 h-5 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 2v6a2 2 0 0 0 2 2h6"/></svg> +123 456 7890</li>
      </ul>
    </div>
    <div class="bg-brandGold/10 rounded-xl p-8 flex flex-col items-center aos-init aos-animate" data-aos="fade-up" data-aos-delay="200">
      <h3 class="font-bold text-xl text-brandGold mb-4">Connect with Us</h3>
      <div class="flex flex-col gap-3 text-lg">
        <a href="https://web.facebook.com/dietofthewordchurch" target="_blank" class="hover:underline flex items-center gap-2"><svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.522-4.478-10-10-10S2 6.478 2 12c0 5.006 3.676 9.128 8.438 9.877v-6.987h-2.54v-2.89h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.242 0-1.63.771-1.63 1.562v1.875h2.773l-.443 2.89h-2.33v6.987C18.324 21.128 22 17.006 22 12z"/></svg> Facebook</a>
        <a href="https://www.instagram.com/dietofthewordchurch/?hl=en" target="_blank" class="hover:underline flex items-center gap-2"><svg class="w-6 h-6 text-pink-500" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5A4.25 4.25 0 0 0 20.5 16.25v-8.5A4.25 4.25 0 0 0 16.25 3.5zm4.25 2.25a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1 0-10.5zm0 1.5a3.75 3.75 0 1 0 0 7.5 3.75 3.75 0 0 0 0-7.5zm6.25 1.25a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/></svg> Instagram</a>
        <a href="https://twitter.com/dietchurchKE" target="_blank" class="hover:underline flex items-center gap-2"><svg class="w-6 h-6 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M22.46 6c-.77.35-1.6.59-2.47.7a4.3 4.3 0 0 0 1.88-2.37 8.59 8.59 0 0 1-2.72 1.04A4.28 4.28 0 0 0 16.11 4c-2.37 0-4.29 1.92-4.29 4.29 0 .34.04.67.1.99C7.69 8.99 4.07 7.13 1.64 4.16c-.37.64-.58 1.39-.58 2.19 0 1.51.77 2.84 1.95 3.62-.72-.02-1.4-.22-1.99-.55v.06c0 2.11 1.5 3.87 3.5 4.27-.36.1-.74.16-1.13.16-.28 0-.54-.03-.8-.08.54 1.7 2.12 2.94 3.99 2.97A8.6 8.6 0 0 1 2 19.54c-.29 0-.57-.02-.85-.05A12.13 12.13 0 0 0 8.29 21.5c7.55 0 11.68-6.26 11.68-11.68 0-.18-.01-.36-.02-.54A8.18 8.18 0 0 0 22.46 6z"/></svg> Twitter</a>
      </div>
    </div>
    <div class="bg-brandGold/10 rounded-xl p-8 flex flex-col items-center aos-init aos-animate" data-aos="fade-up" data-aos-delay="300">
      <h3 class="font-bold text-xl text-brandGold mb-4">Follow Our Upcoming TV Channel</h3>
      <div class="flex flex-col gap-3 text-lg">
        <a href="https://web.facebook.com/wowwowtvkenya" target="_blank" class="hover:underline flex items-center gap-2"><svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.522-4.478-10-10-10S2 6.478 2 12c0 5.006 3.676 9.128 8.438 9.877v-6.987h-2.54v-2.89h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.242 0-1.63.771-1.63 1.562v1.875h2.773l-.443 2.89h-2.33v6.987C18.324 21.128 22 17.006 22 12z"/></svg> Facebook</a>
        <a href="https://www.youtube.com/@wowwowtvkenya" target="_blank" class="hover:underline flex items-center gap-2"><svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M21.8 8.001s-.2-1.4-.8-2c-.7-.8-1.5-.8-1.9-.9C16.2 5 12 5 12 5h-.1s-4.2 0-7.1.1c-.4.1-1.2.1-1.9.9-.6.6-.8 2-.8 2S2 9.6 2 11.2v1.6c0 1.6.2 3.2.2 3.2s.2 1.4.8 2c.7.8 1.7.8 2.1.9 1.5.1 6.9.1 6.9.1s4.2 0 7.1-.1c.4-.1 1.2-.1 1.9-.9.6-.6.8-2 .8-2s.2-1.6.2-3.2v-1.6c0-1.6-.2-3.2-.2-3.2zM9.8 15.1V8.9l6.4 3.1-6.4 3.1z"/></svg> YouTube</a>
      </div>
    </div>
    <!-- Embedded Google Map -->
    <div class="rounded-xl shadow-inner overflow-hidden h-48 flex items-center justify-center aos-init aos-animate" data-aos="fade-up" data-aos-delay="400">
      <iframe class="w-full h-full border-0 max-w-full h-auto" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.835434509374!2d144.953736315904!3d-37.8162797420217!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad65d43f1f1f1f1%3A0x5045675218ce6e0!2s123%20Church%20St%2C%20City%20Country!5e0!3m2!1sen!2sau!4v1680000000000!5m2!1sen!2sau" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Church Location"></iframe>
    </div>
  </div>
</section>

<!-- Hero Content at Bottom -->
<section class="reveal bg-gradient-to-br from-brandBlue via-brandPurple to-brandCharcoal text-white text-center overflow-hidden">
  <div class="relative z-10 max-w-2xl mx-auto px-4 py-12 flex flex-col items-center gap-6 animate-fade-in">
    <p class="text-lg md:text-2xl mb-6 font-medium drop-shadow">Diet of the Word Church, situated in the vibrant community of Kibra, adjacent to the Co-operative Bank Kibra Branch, is a place of spiritual growth, worship, and community. Our mission is to share the transformative power of God's Word and the love of Jesus Christ with all who seek it.</p>
    <a href="#contact-form" class="inline-block px-8 py-3 rounded-full bg-brandGold text-brandCharcoal font-bold text-lg shadow-lg hover:bg-brandBlue hover:text-white transition focus:outline-none focus:ring-2 focus:ring-brandGold flex items-center gap-2 mt-4"><i class="fas fa-arrow-down"></i> Plan Your Visit</a>
  </div>
</section>

<!-- Call to Action -->
<section class="reveal bg-gradient-to-r from-brandBlue to-brandPurple py-16 text-center text-white">
  <h2 class="about-hero-font text-3xl font-bold mb-4">We'd Love to Connect!</h2>
  <p class="mb-6 text-lg">Reach out with any questions, prayer requests, or to plan your visit.</p>
  <a href="/pages/index.php" class="inline-block px-8 py-3 rounded-full bg-brandGold text-brandCharcoal font-bold text-lg shadow hover:bg-white hover:text-brandBlue transition">Back to Home</a>
</section>

<?php include '../components/footer.php'; ?>

<!-- Main JS for interactivity -->
<script src="/assets/js/main.js"></script>
<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({ once: true });
</script>
</body>
</html>
