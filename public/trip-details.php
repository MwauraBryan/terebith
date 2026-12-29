<?php
require __DIR__ . '/includes/tour-catalog.php';
require_once __DIR__ . '/includes/itinerary.php';
require_once __DIR__ . '/includes/seo.php';

$slug = isset($_GET['slug']) && is_string($_GET['slug']) ? $_GET['slug'] : '';

if ($slug === '') {
    header('Location: tour-packages.php', true, 301);
    exit;
}

$tours = loadTourCatalog();
$tour = null;

foreach ($tours as $catalogTour) {
    if ($catalogTour['slug'] === $slug) {
        $tour = $catalogTour;
        break;
    }
}

if ($tour === null) {
    http_response_code(404);
}

$pageTitle = $tour === null ? 'Safari Not Found | Terebinth Safaris' : $tour['title'] . ' | Terebinth Safaris';
$pageDescription = $tour === null
    ? 'The safari package could not be found. Browse all Terebinth Safaris packages.'
    : $tour['cardSummary'];
$detailImage = $tour === null ? null : tourDetailImageSources($tour);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= tourEscape($pageTitle); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Terebinth Safaris">
    <meta name="description" content="<?= tourEscape($pageDescription); ?>">
    <?php if ($tour !== null): ?>
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="<?= SEO_SITE_URL; ?>/trip-details.php?slug=<?= rawurlencode($tour['slug']); ?>">
    <?php else: ?>
        <meta name="robots" content="noindex, follow">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= tourEscape($pageTitle); ?>">
    <meta property="og:description" content="<?= tourEscape($pageDescription); ?>">
    <meta property="og:image" content="<?= SEO_DEFAULT_IMAGE; ?>">
    <meta property="og:image:alt" content="Safari traveler overlooking the East African savanna">
    <?php if ($tour !== null): ?>
        <meta property="og:url" content="<?= SEO_SITE_URL; ?>/trip-details.php?slug=<?= rawurlencode($tour['slug']); ?>">
    <?php endif; ?>
    <meta property="og:site_name" content="Terebinth Safaris">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= tourEscape($pageTitle); ?>">
    <meta name="twitter:description" content="<?= tourEscape($pageDescription); ?>">
    <meta name="twitter:image" content="<?= SEO_DEFAULT_IMAGE; ?>">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/itinerary.css">
</head>
<body>
<div class="page-wraper">
    <?php require __DIR__ . '/includes/site-header.php'; ?>

    <div id="smooth-wrapper">
        <div id="smooth-content">
            <main class="page-content">
                <?php if ($tour === null): ?>
                    <section class="xl:pt-50 md:pt-40 pt-25 2xl:pb-60 md:pb-30 pb-20">
                        <div class="container text-center">
                            <h1 class="2xxl:text-10xl lg:text-8xl md:text-5xxl sm:text-4xl text-3xxl uppercase headline">Safari Not Found</h1>
                            <p>The requested package is not available. Browse the current safari catalogue.</p>
                            <a href="tour-packages.php" class="btn btn-primary btn-hover"><span>View Safari Packages</span></a>
                        </div>
                    </section>
                <?php else: ?>
                    <section class="xl:pt-50 md:pt-40 pt-25 pb-10">
                        <div class="container">
                            <div class="grid grid-cols-12 gap-7.5 items-center">
                                <div class="lg:col-span-6 col-span-12">
                                    <img src="<?= tourEscape($detailImage['src']); ?>" srcset="<?= tourEscape($detailImage['srcset']); ?>"
                                         sizes="(min-width: 1400px) 700px, (min-width: 1200px) 555px, (min-width: 993px) 465px, (min-width: 768px) 690px, (min-width: 576px) 510px, calc(100vw - 30px)" width="<?= $detailImage['width']; ?>" height="<?= $detailImage['height']; ?>"
                                         alt="<?= tourEscape($tour['title']); ?>" loading="eager" fetchpriority="high" decoding="async" class="w-full h-auto rounded-xxl object-cover">
                                </div>
                                <div class="lg:col-span-6 col-span-12">
                                    <p class="font-semibold uppercase mb-2"><?= tourEscape($tour['destination']); ?> &middot; <?= tourEscape($tour['duration']); ?></p>
                                    <h1 class="2xxl:text-7xl xl:text-6xl md:text-5xl sm:text-4xl text-3xl uppercase headline mb-5"><?= tourEscape($tour['title']); ?></h1>
                                    <p class="xl:text-xl sm:text-lg"><?= tourEscape($tour['cardSummary'] ?? 'Explore this itinerary with Terebinth Safaris.'); ?></p>
                                    <p class="text-2xl font-semibold mb-2"><?= tourEscape(tourPriceLabel($tour)); ?></p>
                                    <?php if (!empty($tour['priceBasis'])): ?>
                                        <p><?= tourEscape($tour['priceBasis']); ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($tour['priceNote'])): ?>
                                        <p class="text-sm"><?= tourEscape($tour['priceNote']); ?></p>
                                    <?php endif; ?>
                                    <a href="mailto:info@terebinth-safaris.com?subject=<?= rawurlencode('Inquiry: ' . $tour['title']); ?>" class="btn btn-primary btn-hover"><span>Ask about this safari</span></a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <?php if (!empty($tour['highlights'])): ?>
                        <section class="py-10">
                            <div class="container">
                                <h2 class="xl:text-5xl md:text-4xl text-3xl font-semibold mb-5">Highlights</h2>
                                <ul class="list-disc ps-6 space-y-2">
                                    <?php foreach ($tour['highlights'] as $highlight): ?>
                                        <li><?= tourEscape($highlight); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </section>
                    <?php endif; ?>

                    <?php if (!empty($tour['itinerary'])): ?>
                        <section class="safari-itinerary py-10" aria-labelledby="itinerary-heading">
                            <div class="container">
                                <header class="itinerary-header">
                                    <p class="itinerary-eyebrow">Your safari</p>
                                    <h2 id="itinerary-heading" class="xl:text-5xl md:text-4xl text-3xl font-semibold">Day-by-day itinerary</h2>
                                    <p>Explore the journey. Select a day to see its details.</p>
                                </header>
                                <div class="itinerary-timeline">
                                    <?php foreach (tourItinerarySections($tour['itinerary']) as $index => $section): ?>
                                        <div class="itinerary-step">
                                            <span class="itinerary-marker" aria-hidden="true"></span>
                                            <?php if (empty($section['notes'])): ?>
                                                <div class="itinerary-card itinerary-static">
                                                    <span class="itinerary-label"><?= tourEscape($section['label']); ?></span>
                                                    <h3><?= tourEscape($section['title'] ?: $section['label']); ?></h3>
                                                </div>
                                            <?php else: ?>
                                                <details class="itinerary-card" <?= $index === 0 ? 'open' : ''; ?>>
                                                    <summary>
                                                        <span class="itinerary-heading">
                                                            <?php if ($section['label'] !== ''): ?>
                                                                <span class="itinerary-label"><?= tourEscape($section['label']); ?></span>
                                                            <?php endif; ?>
                                                            <span class="itinerary-title"><?= tourEscape($section['title'] ?: $section['label']); ?></span>
                                                        </span>
                                                        <span class="itinerary-toggle" aria-hidden="true"></span>
                                                    </summary>
                                                    <div class="itinerary-notes">
                                                        <?php foreach ($section['notes'] as $note): ?>
                                                            <p><?= tourEscape($note); ?></p>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </details>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </section>
                    <?php else: ?>
                        <section class="py-10 bg-[#F4F4F4]">
                            <div class="container">
                                <h2 class="xl:text-5xl md:text-4xl text-3xl font-semibold mb-5">Itinerary</h2>
                                <p>A day-by-day itinerary was not included in the source material. Please contact us to confirm the travel plan before making arrangements.</p>
                            </div>
                        </section>
                    <?php endif; ?>

                    <?php if (!empty($tour['included']) || !empty($tour['excluded'])): ?>
                        <section class="py-10">
                            <div class="container grid grid-cols-12 gap-7.5">
                                <?php if (!empty($tour['included'])): ?>
                                    <div class="md:col-span-6 col-span-12">
                                        <h2 class="xl:text-4xl md:text-3xl text-2xl font-semibold mb-5">Included</h2>
                                        <ul class="list-disc ps-6 space-y-2">
                                            <?php foreach ($tour['included'] as $item): ?>
                                                <li><?= tourEscape(tourListItemText($item)); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($tour['excluded'])): ?>
                                    <div class="md:col-span-6 col-span-12">
                                        <h2 class="xl:text-4xl md:text-3xl text-2xl font-semibold mb-5">Not Included</h2>
                                        <ul class="list-disc ps-6 space-y-2">
                                            <?php foreach ($tour['excluded'] as $item): ?>
                                                <li><?= tourEscape(tourListItemText($item)); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </section>
                    <?php else: ?>
                        <section class="py-10">
                            <div class="container">
                                <p>Package inclusions and exclusions have not been confirmed in the source material. Please enquire before making travel arrangements.</p>
                            </div>
                        </section>
                    <?php endif; ?>

                    <section class="py-10">
                        <div class="container">
                            <p class="text-sm">Package details and prices are based on the supplied itinerary and are subject to confirmation by Terebinth Safaris.</p>
                            <a href="tour-packages.php" class="link-hover">Browse all safari packages</a>
                        </div>
                    </section>
                <?php endif; ?>
            </main>
            <?php require __DIR__ . '/includes/site-footer.php'; ?>
        </div>
    </div>
</div>
<button id="scrollProgress" title="Scroll to top" class="fixed z-999 right-5 bottom-5 size-10 rounded-full bg-bodybg text-white cursor-pointer opacity-0 pointer-events-none duration-500 flex items-center justify-center shadow-1">
    <span class="icon text-xs relative z-1 text-secondary"><i class="fa-solid fa-chevron-up"></i></span>
    <svg class="absolute top-0 left-0 -rotate-90" width="40" height="40"><circle cx="20" cy="20" r="17" stroke="#000" stroke-width="2" fill="none" stroke-linecap="round" stroke-dasharray="100.53" stroke-dashoffset="100.53"></circle></svg>
</button>
<?php require __DIR__ . '/includes/site-scripts.php'; ?>
