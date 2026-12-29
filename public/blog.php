<?php
require __DIR__ . '/includes/blog-catalog.php';
require_once __DIR__ . '/includes/seo.php';

$articles = loadBlogArticles();
$categories = getBlogCategories($articles);

$selectedCategory = isset($_GET['category']) && is_string($_GET['category']) ? trim($_GET['category']) : '';
if ($selectedCategory !== '' && !in_array($selectedCategory, $categories, true)) {
    $selectedCategory = '';
}

$filteredArticles = $selectedCategory === ''
    ? $articles
    : array_values(array_filter($articles, static fn(array $a): bool => $a['category'] === $selectedCategory));

$featuredArticle = null;
$gridArticles = $filteredArticles;

if ($selectedCategory === '' && count($filteredArticles) > 1) {
    foreach ($filteredArticles as $idx => $candidate) {
        if (!empty($candidate['featured'])) {
            $featuredArticle = $candidate;
            unset($gridArticles[$idx]);
            $gridArticles = array_values($gridArticles);
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Travel Guides &amp; Safari Articles | Terebinth Safaris</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Terebinth Safaris">
    <meta name="description" content="Explore destination guides, park entry updates, travel preparation advice, and safari planning articles from Terebinth Safaris.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= SEO_SITE_URL; ?>/blog.php">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Travel Guides &amp; Safari Articles | Terebinth Safaris">
    <meta property="og:description" content="Explore destination guides, park entry updates, travel preparation advice, and safari planning articles from Terebinth Safaris.">
    <meta property="og:image" content="<?= SEO_DEFAULT_IMAGE; ?>">
    <meta property="og:image:alt" content="Safari traveler overlooking the East African savanna">
    <meta property="og:url" content="<?= SEO_SITE_URL; ?>/blog.php">
    <meta property="og:site_name" content="Terebinth Safaris">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Travel Guides &amp; Safari Articles | Terebinth Safaris">
    <meta name="twitter:description" content="Explore destination guides, park entry updates, travel preparation advice, and safari planning articles from Terebinth Safaris.">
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
                <section class="xl:pt-44 md:pt-36 pt-28 2xl:pb-40 md:pb-24 pb-16">
                    <div class="container">
                        <div class="xl:mb-12 md:mb-10 mb-6 text-center max-w-200 mx-auto">
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3d4f41] mb-2">Terebinth Journal</p>
                            <h1 class="2xxl:text-7xl xl:text-6xl md:text-5xl sm:text-4xl text-3xl font-semibold headline mb-4">Travel Guides &amp; Articles</h1>
                            <p class="text-base sm:text-lg text-bodycolor">Practical advice on park entry updates, destination highlights, travel requirements, and planning your East Africa journey.</p>
                        </div>

                        <!-- Category Filter Navigation -->
                        <nav aria-label="Article categories" class="flex flex-wrap items-center justify-center gap-2.5 mb-10">
                            <a href="blog.php" <?= $selectedCategory === '' ? 'aria-current="page"' : ''; ?> class="px-4 py-2 rounded-full text-sm font-medium border transition-colors <?= $selectedCategory === '' ? 'bg-[#163020] text-[#FAF8F4] border-[#163020]' : 'bg-[#FAF8F4] text-[#163020] border-[#E6E0D4] hover:border-[#163020]'; ?>">All Guides</a>
                            <?php foreach ($categories as $category): ?>
                                <?php $isActive = ($selectedCategory === $category); ?>
                                <a href="blog.php?category=<?= rawurlencode($category); ?>" <?= $isActive ? 'aria-current="page"' : ''; ?> class="px-4 py-2 rounded-full text-sm font-medium border transition-colors <?= $isActive ? 'bg-[#163020] text-[#FAF8F4] border-[#163020]' : 'bg-[#FAF8F4] text-[#163020] border-[#E6E0D4] hover:border-[#163020]'; ?>"><?= blogEscape($category); ?></a>
                            <?php endforeach; ?>
                        </nav>

                        <?php if ($featuredArticle !== null): ?>
                            <article class="mb-10 rounded-2xl overflow-hidden bg-[#F4F2EC] border border-[#E6E0D4] grid grid-cols-12 items-stretch">
                                <a href="blog-details.php?slug=<?= rawurlencode($featuredArticle['slug']); ?>" class="lg:col-span-6 col-span-12 block min-h-72 relative overflow-hidden" aria-label="Read <?= blogEscape($featuredArticle['title']); ?>">
                                    <img <?= pagePhotoAttributes($featuredArticle['image'], '(min-width: 992px) 50vw, 100vw'); ?> alt="<?= blogEscape($featuredArticle['imageAlt'] ?? $featuredArticle['title']); ?>" class="size-full object-cover" decoding="async">
                                </a>
                                <div class="lg:col-span-6 col-span-12 p-6 sm:p-10 flex flex-col justify-center">
                                    <div class="flex flex-wrap items-center gap-3 mb-3">
                                        <span class="rounded-full text-xs font-semibold px-3 py-1 bg-[#163020] text-[#FAF8F4]"><?= blogEscape($featuredArticle['category']); ?></span>
                                        <span class="text-xs uppercase tracking-wider text-[#5c6f60]"><?= blogEscape($featuredArticle['readTime'] ?? ''); ?></span>
                                    </div>
                                    <h2 class="xl:text-3xl sm:text-2xl text-xl font-semibold mb-3">
                                        <a href="blog-details.php?slug=<?= rawurlencode($featuredArticle['slug']); ?>" class="link-hover"><?= blogEscape($featuredArticle['title']); ?></a>
                                    </h2>
                                    <p class="text-base text-bodycolor mb-6"><?= blogEscape($featuredArticle['excerpt']); ?></p>
                                    <div>
                                        <a href="blog-details.php?slug=<?= rawurlencode($featuredArticle['slug']); ?>" class="btn btn-primary btn-hover"><span>Read Guide</span></a>
                                    </div>
                                </div>
                            </article>
                        <?php endif; ?>

                        <div class="grid grid-cols-12 gap-6">
                            <?php foreach ($gridArticles as $article): ?>
                                <article class="xl:col-span-4 md:col-span-6 col-span-12">
                                    <div class="p-3 h-full bg-[#F4F2EC] border border-[#E6E0D4] rounded-2xl flex flex-col">
                                        <a href="blog-details.php?slug=<?= rawurlencode($article['slug']); ?>" class="rounded-xl w-full h-60 relative overflow-hidden block" aria-label="Read <?= blogEscape($article['title']); ?>">
                                            <img <?= pagePhotoAttributes($article['image'], 'auto, (min-width: 1200px) 33vw, (min-width: 768px) 50vw, 100vw'); ?> alt="<?= blogEscape($article['imageAlt'] ?? $article['title']); ?>" loading="lazy" decoding="async" class="size-full object-cover">
                                            <span class="absolute top-4 left-4 rounded-full text-xs font-medium px-3 py-1 bg-[#FAF8F4]/95 text-[#163020]"><?= blogEscape($article['category']); ?></span>
                                        </a>
                                        <div class="sm:p-5 p-3.5 flex flex-col grow">
                                            <div class="flex items-center justify-between text-xs uppercase tracking-wider text-[#5c6f60] mb-2">
                                                <span><?= blogEscape($article['date'] ?? 'Travel Guide'); ?></span>
                                                <span><?= blogEscape($article['readTime'] ?? ''); ?></span>
                                            </div>
                                            <h2 class="xl:text-xl text-lg font-semibold mb-2.5">
                                                <a href="blog-details.php?slug=<?= rawurlencode($article['slug']); ?>" class="link-hover"><?= blogEscape($article['title']); ?></a>
                                            </h2>
                                            <p class="text-sm text-bodycolor mb-5 flex-1"><?= blogEscape($article['excerpt']); ?></p>
                                            <div class="flex items-center justify-between pt-3 border-t border-[#E6E0D4]">
                                                <span class="text-xs font-medium text-[#3d4f41]"><?= blogEscape($article['author'] ?? 'Terebinth Safaris'); ?></span>
                                                <a href="blog-details.php?slug=<?= rawurlencode($article['slug']); ?>" class="text-sm font-semibold text-[#163020] hover:underline">Read Guide &rarr;</a>
                                            </div>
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
