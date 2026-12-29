<?php
require_once __DIR__ . '/seo.php';
require_once __DIR__ . '/page-photo.php';

$pageSeo = getPageSeo(basename($_SERVER['SCRIPT_NAME'] ?? ''));
$canonicalUrl = $pageSeo['canonical'] === null ? null : SEO_SITE_URL . $pageSeo['canonical'];
$escapedTitle = htmlspecialchars($pageSeo['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$escapedDescription = htmlspecialchars($pageSeo['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$robotsDirective = $canonicalUrl === null ? 'noindex, follow' : 'index, follow';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= $escapedTitle; ?></title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="author" content="Terebinth Safaris">
    <meta name="robots" content="<?= $robotsDirective; ?>">
    <meta name="format-detection" content="telephone=no">
    <meta name="description" content="<?= $escapedDescription; ?>">
    <?php if ($canonicalUrl !== null): ?>
        <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= $escapedTitle; ?>">
    <meta property="og:description" content="<?= $escapedDescription; ?>">
    <meta property="og:image" content="<?= SEO_DEFAULT_IMAGE; ?>">
    <meta property="og:image:alt" content="Safari traveler overlooking the East African savanna">
    <?php if ($canonicalUrl !== null): ?>
        <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
    <?php endif; ?>
    <meta property="og:site_name" content="Terebinth Safaris">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $escapedTitle; ?>">
    <meta name="twitter:description" content="<?= $escapedDescription; ?>">
    <meta name="twitter:image" content="<?= SEO_DEFAULT_IMAGE; ?>">
    <?php if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php'): ?>
        <script type="application/ld+json">
        <?= json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => SEO_SITE_URL . '/#organization',
                    'name' => 'Terebinth Safaris',
                    'url' => SEO_SITE_URL . '/',
                    'logo' => SEO_SITE_URL . '/assets/images/logo/logo3.png',
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => SEO_SITE_URL . '/#website',
                    'url' => SEO_SITE_URL . '/',
                    'name' => 'Terebinth Safaris',
                    'publisher' => ['@id' => SEO_SITE_URL . '/#organization'],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP); ?>
        </script>
    <?php endif; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png">
    <?php if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'post-catalogue.php'): ?>
        <link rel="stylesheet" href="assets/vendor/star-rating/css/star-rating.min.css">
    <?php endif; ?>
    <link rel="preload" href="assets/icons/font-awesome/css/all.min.css" onload="this.rel='stylesheet'" as="style">
    <link rel="preload" href="assets/icons/line-awesome/css/line-awesome.min.css" onload="this.rel='stylesheet'" as="style">
    <link rel="preload" href="assets/icons/feather/css/iconfont.css" onload="this.rel='stylesheet'" as="style">
    <link rel="preload" href="assets/vendor/swiper/swiper-bundle.min.css" onload="this.rel='stylesheet'" as="style">
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'book-now.php'): ?>
        <link rel="stylesheet" href="assets/css/booking.css">
    <?php endif; ?>
    <?php if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php'): ?>
        <link rel="stylesheet" href="assets/css/home-refinements.css">
    <?php endif; ?>
    <?php if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'contact-us-1.php'): ?>
        <link rel="stylesheet" href="assets/css/contact-layout.css?v=1">
    <?php endif; ?>
    <?php if (in_array(basename($_SERVER['SCRIPT_NAME'] ?? ''), ['faqs-1.php', 'faqs-2.php'], true)): ?>
        <link rel="stylesheet" href="assets/css/safari-faq.css?v=2">
        <link rel="preload" href="assets/fonts/poppins/Poppins-Regular.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="assets/fonts/Oswald/static/Oswald-SemiBold.woff" as="font" type="font/woff" crossorigin>
    <?php endif; ?>
</head>
