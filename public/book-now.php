<?php
require_once __DIR__ . '/includes/tour-catalog.php';
$tours = loadTourCatalog();
$selected = isset($_GET['tour']) && is_string($_GET['tour']) ? $_GET['tour'] : '';
$tourSlugs = array_column($tours, 'slug');
if (!in_array($selected, $tourSlugs, true)) {
    $selected = '';
}
require __DIR__ . '/includes/head.php';
?>
<body>
<div class="page-wraper">
    <?php require __DIR__ . '/includes/site-header.php'; ?>
    <div id="smooth-wrapper"><div id="smooth-content">
        <main class="page-content booking-page">
            <section class="booking-layout">
                <div class="container">
                    <header class="booking-intro">
                        <p class="booking-kicker">Terebinth Safaris</p>
                        <h1>Plan your safari booking</h1>
                        <p>Choose your safari and share your travel details. Review your information before continuing.</p>
                    </header>
                    <div class="booking-card">
                        <ol class="booking-steps" aria-label="Booking steps">
                            <li data-step="details" aria-current="step">1. Travel details</li>
                            <li data-step="review">2. Review</li>
                        </ol>
                        <form id="booking-form">
                            <div id="booking-details">
                                <h2>Travel details</h2>
                                <p>Fields marked * are required.</p>
                                <div class="booking-fields">
                                    <div class="booking-field booking-wide">
                                        <label for="booking-tour">Safari package*</label>
                                        <select id="booking-tour" name="tour" required>
                                            <option value="">Choose a package</option>
                                            <?php foreach ($tours as $tour): ?>
                                                <option value="<?= tourEscape($tour['slug']); ?>" <?= $selected === $tour['slug'] ? 'selected' : ''; ?>><?= tourEscape($tour['title']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="booking-field">
                                        <label for="booking-date">Preferred start date*</label>
                                        <input type="date" id="booking-date" name="date" required min="<?= date('Y-m-d'); ?>">
                                    </div>
                                    <div class="booking-field">
                                        <label for="booking-travelers">Travelers*</label>
                                        <input type="number" id="booking-travelers" name="travelers" required min="1" max="99" step="1" value="1">
                                    </div>
                                    <div class="booking-field">
                                        <label for="booking-name">Full name*</label>
                                        <input id="booking-name" name="name" required maxlength="120" autocomplete="name">
                                    </div>
                                    <div class="booking-field">
                                        <label for="booking-email">Email address*</label>
                                        <input type="email" id="booking-email" name="email" required maxlength="254" autocomplete="email">
                                    </div>
                                    <div class="booking-field booking-wide">
                                        <label for="booking-phone">Phone number*</label>
                                        <input type="tel" id="booking-phone" name="phone" required maxlength="40" autocomplete="tel" placeholder="Include country code">
                                    </div>
                                    <div class="booking-field booking-wide">
                                        <label for="booking-notes">Additional requests (optional)</label>
                                        <textarea id="booking-notes" name="notes" maxlength="1500" rows="4"></textarea>
                                    </div>
                                </div>
                                <button class="btn btn-primary btn-hover" type="submit" disabled id="booking-next"><span>Review details</span></button>
                                <noscript><p>JavaScript is needed to review your booking details.</p></noscript>
                            </div>
                            <section id="booking-review" hidden aria-labelledby="booking-review-heading">
                                <h2 id="booking-review-heading" tabindex="-1">Review your details</h2>
                                <dl id="booking-summary"></dl>
                                <p class="booking-notice">Booking submission and payment will be available when the booking service is connected. No booking has been made.</p>
                                <button class="btn btn-primary btn-hover" id="booking-edit" type="button"><span>Edit details</span></button>
                            </section>
                        </form>
                    </div>
                </div>
            </section>
        </main>
        <?php require __DIR__ . '/includes/site-footer.php'; ?>
    </div></div>
</div>
<?php require __DIR__ . '/includes/site-scripts.php'; ?>
<script src="assets/js/booking.js" defer></script>
</body>
</html>
