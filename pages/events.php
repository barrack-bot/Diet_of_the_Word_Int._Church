<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

// Get all events using the function from functions.php
$events = get_events();

// Function to get appropriate event image based on title
function getEventImage($title) {
    $title_lower = strtolower($title);
    
    if (strpos($title_lower, 'youth') !== false) {
        return get_image_path('event-youth.jpg');
    } elseif (strpos($title_lower, 'worship') !== false) {
        return get_image_path('event-worship.jpg');
    } elseif (strpos($title_lower, 'prayer') !== false) {
        return get_image_path('event-prayer.jpg');
    } elseif (strpos($title_lower, 'training') !== false || strpos($title_lower, 'school') !== false) {
        return get_image_path('event-training.jpg');
    } elseif (strpos($title_lower, 'easter') !== false) {
        return get_image_path('event-easter.jpg');
    } elseif (strpos($title_lower, 'family') !== false) {
        return get_image_path('event-family.jpg');
    } elseif (strpos($title_lower, 'community') !== false || strpos($title_lower, 'clean') !== false) {
        return get_image_path('event-cleanup.jpg');
    } else {
        return get_image_path('Diet logo 2.png');
    }
}
?>
<?php $page_title = 'Events | Diet of the Word Int. Church'; ?>
<?php include_once '../components/head-public.php'; ?>
<body class="bg-gray-50">
    <a href="#main-content" class="sr-only focus:not-sr-only absolute top-2 left-2 z-50 bg-brandBlue text-white px-4 py-2 rounded shadow focus:outline-none">Skip to main content</a>
    <?php include_once '../components/header.php'; ?>

    <main id="main-content" class="container mx-auto px-4 py-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-brandBlue mb-4">Upcoming Events</h1>
            <p class="text-lg text-brandCharcoal max-w-2xl mx-auto">Join us for these special gatherings as we grow together in faith and fellowship</p>
        </div>

        <?php if (empty($events)): ?>
            <div class="bg-white border border-gray-200 rounded-lg p-8 text-center shadow-sm">
                <div class="mb-4">
                    <i class="fas fa-calendar-alt text-4xl text-gray-400"></i>
                </div>
                <h2 class="text-xl font-semibold text-brandCharcoal mb-2">No Upcoming Events</h2>
                <p class="text-gray-600">Check back soon for new events and activities!</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($events as $event): ?>
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <div class="relative h-48 overflow-hidden">
                            <?php 
                            // Handle different data sources (database vs static array)
                            $event_image = '';
                            if (isset($event['img']) && !empty($event['img'])) {
                                $event_image = get_image_path($event['img']);
                            } elseif (isset($event['image']) && !empty($event['image'])) {
                                $event_image = get_image_path($event['image']);
                            } else {
                                $event_image = getEventImage($event['title']);
                            }
                            
                            // Handle date formatting from different sources
                            $event_date = '';
                            if (isset($event['event_date'])) {
                                $event_date = $event['event_date'];
                            } elseif (isset($event['date'])) {
                                $event_date = $event['date'];
                            }
                            
                            // Handle time formatting
                            $event_time = '';
                            if (isset($event['event_time'])) {
                                $event_time = $event['event_time'];
                            } elseif (isset($event['time'])) {
                                $event_time = $event['time'];
                            }
                            
                            // Handle description
                            $event_description = '';
                            if (isset($event['description']) && !empty($event['description'])) {
                                $event_description = $event['description'];
                            } elseif (isset($event['desc']) && !empty($event['desc'])) {
                                $event_description = $event['desc'];
                            }
                            ?>
                            
                            <img src="<?= htmlspecialchars($event_image) ?>" 
                                 alt="<?= htmlspecialchars($event['title']) ?>" 
                                 class="w-full h-full object-cover transition-transform duration-300 hover:scale-105"
                                 onerror="this.src='<?= get_image_path('Diet logo 2.png') ?>'">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            <div class="absolute top-4 right-4 bg-brandBlue text-white px-3 py-1 rounded-full text-sm font-semibold">
                                <?php if ($event_date): ?>
                                    <?php if (strpos($event_date, ',') !== false): ?>
                                        <?= htmlspecialchars($event_date) ?>
                                    <?php else: ?>
                                        <?= date('M j', strtotime($event_date)) ?>
                                    <?php endif; ?>
                                <?php else: ?>
                                    TBD
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <h2 class="text-xl font-bold text-brandCharcoal mb-3 leading-tight">
                                <?= htmlspecialchars($event['title']) ?>
                            </h2>
                            
                            <?php if (!empty($event_description)): ?>
                                <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                                    <?= htmlspecialchars(substr($event_description, 0, 120)) ?>
                                    <?= strlen($event_description) > 120 ? '...' : '' ?>
                                </p>
                            <?php endif; ?>
                            
                            <div class="space-y-2">
                                <?php if ($event_date): ?>
                                    <div class="flex items-center text-sm text-brandCharcoal">
                                        <i class="fas fa-calendar-day w-4 text-brandBlue mr-3"></i>
                                        <span class="font-medium">
                                            <?php if (strpos($event_date, ',') !== false): ?>
                                                <?= htmlspecialchars($event_date) ?>
                                            <?php else: ?>
                                                <?= date('l, F j, Y', strtotime($event_date)) ?>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($event_time)): ?>
                                    <div class="flex items-center text-sm text-brandCharcoal">
                                        <i class="fas fa-clock w-4 text-brandBlue mr-3"></i>
                                        <span>
                                            <?php if (strpos($event_time, ':') !== false && strlen($event_time) <= 8): ?>
                                                <?= date('g:i A', strtotime($event_time)) ?>
                                            <?php else: ?>
                                                <?= htmlspecialchars($event_time) ?>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($event['location'])): ?>
                                    <div class="flex items-center text-sm text-brandCharcoal">
                                        <i class="fas fa-map-marker-alt w-4 text-brandBlue mr-3"></i>
                                        <span><?= htmlspecialchars($event['location']) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mt-6 pt-4 border-t border-gray-100">
                                <?php if (isset($event['map']) && !empty($event['map'])): ?>
                                    <a href="<?= htmlspecialchars($event['map']) ?>" 
                                       target="_blank" 
                                       class="w-full bg-brandBlue text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium text-center block">
                                        View Location
                                    </a>
                                <?php else: ?>
                                    <button class="w-full bg-brandBlue text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium">
                                        Learn More
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Call to Action Section -->
        <div class="mt-16 bg-brandBlue rounded-lg p-8 text-center text-white">
            <h2 class="text-2xl font-bold mb-4">Stay Connected</h2>
            <p class="mb-6 opacity-90">Don't miss out on upcoming events and special announcements. Join our community!</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="../pages/contact.php" class="bg-white text-brandBlue px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                    Contact Us
                </a>
                <a href="../pages/about.php" class="border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-brandBlue transition-colors">
                    Learn More About Us
                </a>
            </div>
        </div>
    </main>

    <?php include_once '../components/footer.php'; ?>
    
    <script>
        // Add some interactivity for better user experience
        document.addEventListener('DOMContentLoaded', function() {
            // Add click handlers for event cards
            const eventCards = document.querySelectorAll('.bg-white.rounded-lg.shadow-lg');
            eventCards.forEach(card => {
                card.addEventListener('click', function(e) {
                    // Don't trigger if clicking on the button or link
                    if (!e.target.closest('button') && !e.target.closest('a')) {
                        const button = this.querySelector('button, a');
                        if (button) {
                            button.click();
                        }
                    }
                });
                
                // Add cursor pointer
                card.style.cursor = 'pointer';
            });
        });
    </script>
</body>
</html>