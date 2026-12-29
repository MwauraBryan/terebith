<?php
require __DIR__ . '/includes/tour-catalog.php';
require_once __DIR__ . '/includes/seo.php';

$tours = loadTourCatalog();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Safari Packages | Terebinth Safaris</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Terebinth Safaris">
    <meta name="description" content="Explore safari packages across Kenya, Tanzania, Uganda, Rwanda, Egypt and Zanzibar with Terebinth Safaris.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= SEO_SITE_URL; ?>/tour-packages.php">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Safari Packages | Terebinth Safaris">
    <meta property="og:description" content="Explore safari packages across Kenya, Tanzania, Uganda, Rwanda, Egypt and Zanzibar with Terebinth Safaris.">
    <meta property="og:image" content="<?= SEO_DEFAULT_IMAGE; ?>">
    <meta property="og:image:alt" content="Safari traveler overlooking the East African savanna">
    <meta property="og:url" content="<?= SEO_SITE_URL; ?>/tour-packages.php">
    <meta property="og:site_name" content="Terebinth Safaris">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Safari Packages | Terebinth Safaris">
    <meta name="twitter:description" content="Explore safari packages across Kenya, Tanzania, Uganda, Rwanda, Egypt and Zanzibar with Terebinth Safaris.">
    <meta name="twitter:image" content="<?= SEO_DEFAULT_IMAGE; ?>">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="page-wraper">
    <?php require __DIR__ . '/includes/site-header.php'; ?>

    <div id="smooth-wrapper">
        <div id="smooth-content">
            <main class="page-content">
                <section class="xl:pt-50 md:pt-40 pt-25 2xl:pb-60 md:pb-30 pb-20">
                    <div class="container">
                        <div class="xl:mb-15 md:mb-10 mb-4 text-center">
                            <h1 class="2xxl:text-10xl lg:text-8xl md:text-5xxl sm:text-4xl text-3xxl uppercase headline">Safari Packages</h1>
                            <p class="max-w-180 mx-auto">Explore wildlife, culture and island journeys across East Africa and beyond.</p>
                        </div>
                        <div class="grid grid-cols-12 gap-5">
                            <?php foreach ($tours as $index => $tour): ?>
                                <?php $cardImage = tourCardImageSources($tour); ?>
                                <article class="xl:col-span-4 md:col-span-6 col-span-12">
                                    <div class="relative z-1 p-2.5 h-full duration-200 bg-[#F4F4F4] rounded-2xl flex flex-col group">
                                        <a href="trip-details.php?slug=<?= rawurlencode($tour['slug']); ?>" class="rounded-xxl w-full h-62.5 relative overflow-hidden" aria-label="View <?= tourEscape($tour['title']); ?>">
                                            <img src="<?= tourEscape($cardImage['src']); ?>" srcset="<?= tourEscape($cardImage['srcset']); ?>"
                                                 sizes="<?= $index >= 3 ? 'auto, ' : ''; ?>(min-width: 1400px) 415px, (min-width: 1200px) 350px, (min-width: 992px) 440px, (min-width: 768px) 340px, (min-width: 576px) 510px, calc(100vw - 30px)"
                                                 alt="<?= tourEscape($tour['title']); ?>" width="480" height="384"
                                                 loading="<?= $index < 3 ? 'eager' : 'lazy'; ?>"<?= $index === 1 ? ' fetchpriority="high"' : ''; ?>
                                                 decoding="async" class="size-full object-cover">
                                            <span class="absolute top-5 left-5 rounded-3xl text-xs font-medium px-2.5 py-1.5 bg-green text-secondary"><?= tourEscape($tour['destination']); ?></span>
                                        </a>
                                        <div class="sm:p-7 sm:pe-5 sm:pb-5 p-4 relative flex flex-col grow">
                                            <div class="mb-5 flex-1">
                                                <ul class="flex flex-wrap items-center gap-1.25 mb-1.5">
                                                    <li class="font-semibold text-xs uppercase"><?= tourEscape($tour['duration']); ?></li>
                                                </ul>
                                                <h2 class="xl:text-2xl text-xl uppercase mb-2.5">
                                                    <a href="trip-details.php?slug=<?= rawurlencode($tour['slug']); ?>" class="link-hover"><?= tourEscape($tour['title']); ?></a>
                                                </h2>
                                                <p class="text-sm"><?= tourEscape($tour['cardSummary'] ?? 'Explore this itinerary and contact us for details.'); ?></p>
                                            </div>
                                            <div class="flex items-center justify-between gap-3">
                                                <p class="text-lg font-semibold mb-0"><?= tourEscape(tourPriceLabel($tour)); ?></p>
                                                <a href="trip-details.php?slug=<?= rawurlencode($tour['slug']); ?>" aria-label="View <?= tourEscape($tour['title']); ?>" class="size-12.5 shrink-0 flex items-center justify-center rounded-full bg-primary">&rarr;</a>
                                            </div>
                                            <?php if (!empty($tour['minimumGroupSize'])): ?>
                                                <p class="text-xs mt-2 mb-0">Lowest listed rate for <?= tourEscape($tour['minimumGroupSize']); ?> people sharing.</p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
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
