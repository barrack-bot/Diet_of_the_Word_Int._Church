<?php
require_once '../config/db_public.php';
require_once '../includes/functions.php';

// Get all events
$events = get_events();
?>
<?php $page_title = 'Events | Diet of the Word Int. Church'; ?>
<?php include_once '../components/head-public.php'; ?>
    <a href="#main-content" class="sr-only focus:not-sr-only absolute top-2 left-2 z-50 bg-brandBlue text-white px-4 py-2 rounded shadow focus:outline-none">Skip to main content</a>
    <?php include_once '../components/header.php'; ?>

    <main id="main-content" class="container mx-auto px-4 py-8">
        <h1 class="text-3xl md:text-4xl font-bold text-brandBlue mb-8">Upcoming Events</h1>

        <?php if (empty($events)): ?>
            <div class="bg-brandBlue/5 p-6 rounded-lg text-center">
                <p class="text-brandCharcoal">No upcoming events scheduled at this time.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($events as $event): ?>
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                        <div class="relative h-48">
                            <img src="<?= htmlspecialchars($event['image']) ?>" alt="<?= htmlspecialchars($event['title']) ?>" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                <span class="text-white text-xl font-bold"><?= date('M d', strtotime($event['date'])) ?></span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h2 class="text-xl font-bold mb-2"><?= htmlspecialchars($event['title']) ?></h2>
                            <p class="text-brandCharcoal mb-4"><?= htmlspecialchars($event['description']) ?></p>
                            <div class="flex items-center gap-4 text-sm text-brandCharcoal">
                                <span><i class="fas fa-clock"></i> <?= date('h:i A', strtotime($event['time'])) ?></span>
                                <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($event['location']) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?php include_once '../components/footer.php'; ?>
</body>
</html>
