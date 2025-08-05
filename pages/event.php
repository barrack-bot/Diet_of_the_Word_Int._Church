<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Events | Diet of the Word Int. Church</title>
  <script src="https://cdn.tailwindcss.com"></script>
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
<?php include '../includes/functions.php'; ?>

<?php
// Pick a random hero image for the event hero section
$event_hero_images = [
  '/assets/images/event-hero.jpg',
  '/assets/images/hero/rosie-sun-rTwhmFSoXC8-unsplash.jpg',
  '/assets/images/hero/rod-long-DRgrzQQsJDA-unsplash.jpg',
  '/assets/images/hero/samuel-martins-3U7HcqkIbb4-unsplash.jpg',
];
$event_hero_img = $event_hero_images[array_rand($event_hero_images)];
?>
<!-- Modern Events Hero -->
<section class="relative min-h-[30vh] flex items-center justify-center text-center overflow-hidden">
  <img src="<?= htmlspecialchars($event_hero_img) ?>" alt="Events Banner" class="absolute inset-0 w-full h-full object-cover opacity-60 max-w-full h-auto" loading="lazy">
  <div class="absolute inset-0 bg-black/50"></div>
  <div class="relative z-10 w-full flex flex-col items-center justify-center py-12">
    <h1 class="spiritual-header text-4xl md:text-5xl font-extrabold text-white drop-shadow-xl tracking-tight flex items-center gap-3"><i class="fas fa-calendar-star"></i> Events at Diet of the Word</h1>
    <p class="text-lg md:text-2xl mb-6 font-medium drop-shadow text-white">Be part of our vibrant community—see what’s coming up and get involved!</p>
    <!-- Removed scroll down arrow -->
  </div>
</section>

<?php
// Find the next upcoming event (assume $events is sorted by date ascending, otherwise sort by date)
function parse_event_date($event) {
  // Try to parse date like 'Sun, Apr 14' with current year
  $parts = date_parse($event['date'] . ' ' . date('Y'));
  if ($parts['month'] && $parts['day']) {
    return mktime(0, 0, 0, $parts['month'], $parts['day'], date('Y'));
  }
  return strtotime('+1 year'); // fallback: far future
}
$now = time();
$next_event = null;
foreach ($events as $ev) {
  $ev_time = parse_event_date($ev);
  if ($ev_time >= $now) {
    $next_event = $ev;
    break;
  }
}
?>
<?php if ($next_event): ?>
<!-- Featured Upcoming Event -->
<section class="relative z-20 -mt-16 mb-12 max-w-3xl mx-auto px-4">
  <div class="bg-white rounded-3xl shadow-2xl border-t-8 border-brandGold flex flex-col md:flex-row items-center gap-8 p-8 md:p-12">
    <img src="<?= htmlspecialchars(get_image_path($next_event['img'])) ?>" alt="<?= htmlspecialchars($next_event['title']) ?> image" class="w-full md:w-64 h-48 object-cover rounded-2xl shadow-lg mb-4 md:mb-0 max-w-full h-auto" loading="lazy">
    <div class="flex-1 text-left">
      <span class="inline-block bg-brandGold text-brandCharcoal text-xs font-bold px-4 py-1 rounded-full mb-2">Next Up</span>
      <h2 class="text-2xl md:text-3xl font-extrabold text-brandBlue mb-2"><?= htmlspecialchars($next_event['title']) ?></h2>
      <div class="flex flex-wrap items-center gap-3 mb-2 text-sm">
        <span class="inline-flex items-center gap-1 bg-brandBlue text-white px-3 py-1 rounded-full font-semibold"><svg xmlns='http://www.w3.org/2000/svg' class='h-4 w-4' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'/></svg> <?= htmlspecialchars($next_event['date']) ?></span>
        <span class="inline-flex items-center gap-1 bg-brandPurple text-white px-3 py-1 rounded-full font-semibold"><svg xmlns='http://www.w3.org/2000/svg' class='h-4 w-4' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 8v4l3 3'/></svg> <?= htmlspecialchars($next_event['time']) ?></span>
        <span class="inline-flex items-center gap-1 bg-brandGold text-brandCharcoal px-3 py-1 rounded-full font-semibold"><svg xmlns='http://www.w3.org/2000/svg' class='h-4 w-4' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M17.657 16.657L13.414 12.414a2 2 0 10-2.828 2.828l4.243 4.243a8 8 0 111.414-1.414z'/></svg> <?= htmlspecialchars($next_event['location']) ?></span>
      </div>
      <p class="mb-4 text-brandCharcoal text-base md:text-lg"><?= htmlspecialchars($next_event['desc']) ?></p>
      <div class="flex flex-wrap gap-3">
        <a href="#" onclick="openEventDetailModal(<?= array_search($next_event, $events) ?>); return false;" class="px-6 py-2 rounded-full bg-brandBlue text-white font-bold text-base shadow hover:bg-brandPurple transition focus:outline-none focus:ring-2 focus:ring-brandBlue">Register</a>
        <a href="<?= htmlspecialchars($next_event['map']) ?>" target="_blank" rel="noopener" class="px-6 py-2 rounded-full bg-brandGold text-brandCharcoal font-bold text-base shadow hover:bg-brandBlue hover:text-white transition focus:outline-none focus:ring-2 focus:ring-brandGold">View Map</a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
$months = array_unique(array_map(function($e){return $e['month'];}, $events));
sort($months);
$categories = array_unique(array_map(function($e){return $e['category'];}, $events));
sort($categories);
?>
<!-- Redesigned Event Grid Section -->
<section class="relative py-16 px-4 md:px-8 bg-gradient-to-br from-brandBlue/5 via-brandGold/10 to-brandPurple/5 overflow-hidden">
  <!-- Optional SVG pattern/decorative element -->
  <svg class="absolute left-0 top-0 w-64 h-64 opacity-10 z-0" viewBox="0 0 200 200" fill="none"><circle cx="100" cy="100" r="100" fill="#00A1FF"/></svg>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10 z-10 relative">
    <?php foreach ($events as $i => $event): ?>
    <div class="group relative bg-white/70 backdrop-blur-lg rounded-2xl shadow-xl border-t-4 border-brandBlue hover:shadow-2xl hover:border-brandGold transition-all duration-300 hover:scale-105 mb-8 overflow-hidden" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
      <!-- Date Badge -->
      <div class="absolute top-4 left-4 z-10 bg-brandBlue text-white font-bold px-4 py-1 rounded-full shadow-lg text-xs">
        <?= htmlspecialchars($event['date']) ?>
      </div>
      <!-- Featured Badge -->
      <?php if ($i === 0): ?>
        <span class="absolute top-4 right-4 bg-brandGold text-brandCharcoal text-xs font-bold px-3 py-1 rounded-full shadow">Featured</span>
      <?php endif; ?>
      <!-- Event Image -->
      <img src="<?= htmlspecialchars(get_image_path($event['img'])) ?>" alt="<?= htmlspecialchars($event['title']) ?> image" class="w-full h-48 object-cover rounded-t-2xl group-hover:scale-105 transition-transform duration-300 max-w-full h-auto" loading="lazy">
      <!-- Card Content -->
      <div class="p-6 flex-1 flex flex-col">
        <div class="flex gap-2 mb-2">
          <span class="inline-block bg-brandGold text-brandCharcoal text-xs font-bold px-3 py-1 rounded-full"><?= htmlspecialchars($event['location']) ?></span>
          <span class="inline-block bg-brandPurple text-white text-xs font-bold px-3 py-1 rounded-full"><?= htmlspecialchars($event['category']) ?></span>
        </div>
        <h3 class="spiritual-header font-bold text-xl mb-2 text-brandCharcoal"><?= htmlspecialchars($event['title']) ?></h3>
        <p class="text-gray-700 mb-4 flex-1 line-clamp-2"><?= htmlspecialchars($event['desc']) ?></p>
        <div class="flex gap-2 mt-auto">
          <a href="#" class="px-5 py-2 rounded-full bg-brandBlue text-white font-bold shadow hover:bg-brandGold hover:text-brandCharcoal transition" onclick="openEventDetailModal(<?= $i ?>); return false;">Details</a>
          <a href="<?= htmlspecialchars($event['map']) ?>" target="_blank" class="px-5 py-2 rounded-full bg-brandGold text-brandCharcoal font-bold shadow hover:bg-brandBlue hover:text-white transition">Map</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<!-- SVG Divider -->
<div class="w-full overflow-hidden my-12"><svg class="w-full h-8" viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="#F3F4F6" d="M0,0L1440,80L0,80Z"/></svg></div>
<!-- Call to Action Section -->
<section class="max-w-3xl mx-auto my-16 px-4">
  <div class="bg-gradient-to-r from-brandBlue to-brandPurple rounded-3xl shadow-xl py-12 px-6 flex flex-col items-center text-center">
    <h2 class="spiritual-header text-3xl md:text-4xl font-extrabold text-white mb-3">Join Our Next Event!</h2>
    <p class="text-white/90 text-lg mb-8">Be part of our vibrant community. Register for upcoming events and stay connected!</p>
    <a href="/pages/contact.php" class="px-8 py-3 rounded-full bg-brandGold text-brandCharcoal font-bold text-lg shadow hover:bg-white hover:text-brandBlue transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-brandGold flex items-center gap-2"><i class="fas fa-calendar-plus"></i> Register Now</a>
  </div>
</section>
<!-- No events found message -->
<div id="no-events-msg" class="hidden text-center text-lg text-brandPurple font-semibold mt-12">No events found. Try adjusting your filters or search.</div>
</div>
</section>

<!-- Event Detail Modal (with registration form, image, map) -->
<div id="event-detail-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden" role="dialog" aria-modal="true" aria-labelledby="event-detail-modal-title">
  <div class="bg-white rounded-xl shadow-lg max-w-lg w-full p-8 relative">
    <button onclick="closeEventDetailModal()" class="absolute top-3 right-3 text-brandCharcoal text-2xl focus:outline-none focus:ring-2 focus:ring-brandBlue rounded" aria-label="Close">&times;</button>
    <div id="event-detail-content"></div>
    <form id="event-registration-form" class="flex flex-col gap-4 mt-6" autocomplete="off" onsubmit="return submitEventRegistration();">
      <input type="text" id="reg-name" name="name" required placeholder="Your Name" class="px-3 py-2 rounded bg-gray-100 focus:outline-none focus:ring-2 focus:ring-brandBlue" aria-label="Name">
      <input type="email" id="reg-email" name="email" required placeholder="Your Email" class="px-3 py-2 rounded bg-gray-100 focus:outline-none focus:ring-2 focus:ring-brandBlue" aria-label="Email">
      <input type="tel" id="reg-phone" name="phone" placeholder="Your Phone (optional)" class="px-3 py-2 rounded bg-gray-100 focus:outline-none focus:ring-2 focus:ring-brandBlue" aria-label="Phone">
      <button type="submit" class="px-4 py-2 rounded bg-brandBlue text-white font-bold hover:bg-brandPurple transition focus:outline-none focus:ring-2 focus:ring-brandBlue">Register</button>
      <div id="reg-success" class="hidden text-green-600 font-semibold mt-2">Thank you for registering! We look forward to seeing you.</div>
      <div id="reg-error" class="hidden text-red-600 font-semibold mt-2">Please fill in all required fields correctly.</div>
    </form>
  </div>
</div>
<script>
const events = <?php echo json_encode($events); ?>;
// View Toggle
const gridBtn = document.getElementById('toggle-grid');
const calBtn = document.getElementById('toggle-calendar');
const gridView = document.getElementById('event-grid');
const calView = document.getElementById('event-calendar');
gridBtn.addEventListener('click', () => {
  gridBtn.setAttribute('aria-pressed', 'true');
  calBtn.setAttribute('aria-pressed', 'false');
  gridView.classList.remove('hidden');
  calView.classList.add('hidden');
});
calBtn.addEventListener('click', () => {
  gridBtn.setAttribute('aria-pressed', 'false');
  calBtn.setAttribute('aria-pressed', 'true');
  gridView.classList.add('hidden');
  calView.classList.remove('hidden');
  renderCalendar();
});
// Filtering
const monthFilter = document.getElementById('month-filter');
const categoryFilter = document.getElementById('category-filter'); // legacy, not used
const categoryPills = document.querySelectorAll('.category-pill');
function filterEvents() {
  const monthVal = monthFilter.value;
  const catVal = document.querySelector('.category-pill[aria-pressed="true"]').getAttribute('data-cat');
  const searchVal = searchInput.value.trim().toLowerCase();
  let shown = 0;
  document.querySelectorAll('.event-card').forEach(card => {
    const matchesMonth = (monthVal === 'All' || card.getAttribute('data-month') === monthVal);
    const matchesCat = (catVal === 'All' || card.getAttribute('data-category') === catVal);
    const matchesSearch = (
      card.getAttribute('data-title').includes(searchVal) ||
      card.getAttribute('data-desc').includes(searchVal)
    );
    const show = matchesMonth && matchesCat && matchesSearch;
    card.style.display = show ? '' : 'none';
    if (show) shown++;
  });
  document.getElementById('no-events-msg').classList.toggle('hidden', shown > 0);
  renderCalendar && renderCalendar();
}
monthFilter.addEventListener('change', filterEvents);
searchInput.addEventListener('input', filterEvents);
categoryPills.forEach(pill => {
  pill.addEventListener('click', function() {
    categoryPills.forEach(p => p.classList.remove('bg-brandPurple', 'text-white', 'aria-pressed'));
    categoryPills.forEach(p => p.classList.add('bg-brandGold', 'text-brandCharcoal'));
    this.classList.remove('bg-brandGold', 'text-brandCharcoal');
    this.classList.add('bg-brandPurple', 'text-white');
    categoryPills.forEach(p => p.setAttribute('aria-pressed', 'false'));
    this.setAttribute('aria-pressed', 'true');
    filterEvents();
  });
});
// Event Detail Modal
let currentEventIdx = 0;
function openEventDetailModal(idx) {
  currentEventIdx = idx;
  const e = events[idx];
  document.getElementById('event-detail-content').innerHTML = `
    <img src='${e.img}' alt='${e.title} image' class='w-full h-48 object-cover rounded mb-4 max-w-full h-auto' loading='lazy'>
    <h3 id='event-detail-modal-title' class='text-2xl font-bold mb-2 text-${e.color}'>${e.title}</h3>
    <div class='mb-2 text-sm text-gray-500'>${e.date} &middot; ${e.time} &middot; <span class='font-semibold'>${e.location}</span> &middot; <span class='italic'>${e.category}</span></div>
    <div class='mb-4 text-brandCharcoal'>${e.desc}</div>
    <a href='${e.map}' target='_blank' rel='noopener' class='inline-block mb-4 px-4 py-2 rounded bg-brandGold text-brandCharcoal font-semibold hover:bg-brandBlue hover:text-white transition focus:outline-none focus:ring-2 focus:ring-brandGold'>View Map</a>
  `;
  document.getElementById('event-detail-modal').classList.remove('hidden');
  document.getElementById('reg-success').classList.add('hidden');
  document.getElementById('reg-error').classList.add('hidden');
  document.getElementById('event-registration-form').reset();
  document.getElementById('reg-name').focus();
}
function closeEventDetailModal() {
  document.getElementById('event-detail-modal').classList.add('hidden');
}
function submitEventRegistration() {
  const name = document.getElementById('reg-name').value.trim();
  const email = document.getElementById('reg-email').value.trim();
  if (!name || !email || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) {
    document.getElementById('reg-error').classList.remove('hidden');
    document.getElementById('reg-success').classList.add('hidden');
    return false;
  }
  document.getElementById('reg-error').classList.add('hidden');
  document.getElementById('reg-success').classList.remove('hidden');
  setTimeout(closeEventDetailModal, 2000);
  return false;
}
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeEventDetailModal();
});
// Simple Calendar View
let calMonth = new Date().getMonth();
let calYear = new Date().getFullYear();
const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
function renderCalendar() {
  const calBody = document.getElementById('calendar-body');
  const calMonthLabel = document.getElementById('calendar-month');
  if (!calBody || !calMonthLabel) return;
  calBody.innerHTML = '';
  calMonthLabel.textContent = monthNames[calMonth] + ' ' + calYear;
  // Get events for this month (filtered)
  const monthVal = monthFilter.value === 'All' ? monthNames[calMonth] : monthFilter.value;
  const catVal = document.querySelector('.category-pill[aria-pressed="true"]').getAttribute('data-cat');
  const evs = events.filter(e =>
    e.month === monthVal && (catVal === 'All' || e.category === catVal)
  );
  // Find first day of month
  const firstDay = new Date(calYear, calMonth, 1).getDay();
  const daysInMonth = new Date(calYear, calMonth + 1, 0).getDate();
  let day = 1;
  for (let i = 0; i < 6; i++) {
    let row = '<tr>';
    for (let j = 0; j < 7; j++) {
      if (i === 0 && j < firstDay) {
        row += '<td class="py-2"></td>';
      } else if (day > daysInMonth) {
        row += '<td class="py-2"></td>';
      } else {
        // Check if event on this day
        const ev = evs.find(e => {
          const d = new Date(e.date + ' ' + calYear);
          return d.getDate() === day;
        });
        if (ev) {
          row += `<td class='py-2'>
            <button onclick='openEventDetailModal(${events.indexOf(ev)})' class='w-full px-2 py-1 rounded bg-${ev.color} text-${ev.color === 'brandGold' ? 'brandCharcoal' : 'white'} font-bold hover:bg-brandPurple focus:outline-none focus:ring-2 focus:ring-${ev.color}' title='${ev.title}'>${day}</button>
          </td>`;
        } else {
          row += `<td class='py-2 text-gray-400'>${day}</td>`;
        }
        day++;
      }
    }
    row += '</tr>';
    calBody.innerHTML += row;
    if (day > daysInMonth) break;
  }
}
document.getElementById('prev-month').addEventListener('click', () => {
  calMonth--;
  if (calMonth < 0) { calMonth = 11; calYear--; }
  renderCalendar();
});
document.getElementById('next-month').addEventListener('click', () => {
  calMonth++;
  if (calMonth > 11) { calMonth = 0; calYear++; }
  renderCalendar();
});
// Initial render
filterEvents();
</script>

<?php include '../components/footer.php'; ?>
</body>
</html> 