<?php
require __DIR__ . '/includes/blog-catalog.php';
require_once __DIR__ . '/includes/seo.php';

$slug = isset($_GET['slug']) && is_string($_GET['slug']) ? trim($_GET['slug']) : '';

if ($slug === '') {
    header('Location: blog.php', true, 301);
    exit;
}

$articles = loadBlogArticles();
$article = findBlogArticle($articles, $slug);

if ($article === null) {
    http_response_code(404);
}

$pageTitle = $article === null ? 'Article Not Found | Terebinth Safaris' : $article['title'] . ' | Terebinth Safaris';
$pageDescription = $article === null
    ? 'The requested travel guide could not be found. Browse all Terebinth Safaris travel guides.'
    : $article['excerpt'];

$relatedArticles = [];
if ($article !== null) {
    foreach ($articles as $candidate) {
        if ($candidate['slug'] !== $article['slug']) {
            $relatedArticles[] = $candidate;
        }
        if (count($relatedArticles) >= 3) {
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= blogEscape($pageTitle); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Terebinth Safaris">
    <meta name="description" content="<?= blogEscape($pageDescription); ?>">
    <?php if ($article !== null): ?>
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="<?= SEO_SITE_URL; ?>/blog-details.php?slug=<?= rawurlencode($article['slug']); ?>">
    <?php else: ?>
        <meta name="robots" content="noindex, follow">
    <?php endif; ?>
    <meta property="og:type" content="article">
    <meta property="og:title" content="<?= blogEscape($pageTitle); ?>">
    <meta property="og:description" content="<?= blogEscape($pageDescription); ?>">
    <meta property="og:image" content="<?= $article !== null ? SEO_SITE_URL . '/' . ltrim($article['image'], '/') : SEO_DEFAULT_IMAGE; ?>">
    <meta property="og:image:alt" content="<?= $article !== null ? blogEscape($article['imageAlt'] ?? $article['title']) : 'Safari traveler overlooking the East African savanna'; ?>">
    <?php if ($article !== null): ?>
        <meta property="og:url" content="<?= SEO_SITE_URL; ?>/blog-details.php?slug=<?= rawurlencode($article['slug']); ?>">
    <?php endif; ?>
    <meta property="og:site_name" content="Terebinth Safaris">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= blogEscape($pageTitle); ?>">
    <meta name="twitter:description" content="<?= blogEscape($pageDescription); ?>">
    <meta name="twitter:image" content="<?= $article !== null ? SEO_SITE_URL . '/' . ltrim($article['image'], '/') : SEO_DEFAULT_IMAGE; ?>">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="page-wraper">
    <?php require __DIR__ . '/includes/site-header.php'; ?>

    <div id="smooth-wrapper">
        <div id="smooth-content">
            <main class="page-content">
                <?php if ($article === null): ?>
                    <section class="xl:pt-44 md:pt-36 pt-28 2xl:pb-40 md:pb-24 pb-16">
                        <div class="container text-center max-w-180 mx-auto">
                            <h1 class="2xxl:text-7xl xl:text-6xl md:text-5xl sm:text-4xl text-3xl uppercase headline mb-4">Article Not Found</h1>
                            <p class="text-base sm:text-lg text-bodycolor mb-6">The requested travel guide is not available. Browse all current Terebinth Safaris articles below.</p>
                            <a href="blog.php" class="btn btn-primary btn-hover"><span>View Travel Guides</span></a>
                        </div>
                    </section>
                <?php else: ?>
                    <article class="xl:pt-44 md:pt-36 pt-28 pb-16">
                        <div class="container">
                            <div class="max-w-220 mx-auto">
                                <nav aria-label="Breadcrumb" class="mb-6 text-sm text-[#5c6f60]">
                                    <a href="blog.php" class="hover:text-[#163020] hover:underline">&larr; Back to Travel Guides</a>
                                </nav>

                                <div class="flex flex-wrap items-center gap-3 mb-4">
                                    <a href="blog.php?category=<?= rawurlencode($article['category']); ?>" class="rounded-full text-xs font-semibold px-3 py-1 bg-[#163020] text-[#FAF8F4]"><?= blogEscape($article['category']); ?></a>
                                    <?php if (!empty($article['date'])): ?>
                                        <span class="text-xs uppercase tracking-wider text-[#5c6f60]"><?= blogEscape($article['date']); ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($article['readTime'])): ?>
                                        <span class="text-xs uppercase tracking-wider text-[#5c6f60]">&middot; <?= blogEscape($article['readTime']); ?></span>
                                    <?php endif; ?>
                                </div>

                                <h1 class="2xxl:text-6xl xl:text-5xl md:text-4xl sm:text-3xxl text-3xl font-semibold headline mb-4"><?= blogEscape($article['title']); ?></h1>
                                <p class="text-lg sm:text-xl text-bodycolor mb-6"><?= blogEscape($article['excerpt']); ?></p>
                                <p class="text-sm text-[#5c6f60] mb-8">By <strong class="text-[#163020]"><?= blogEscape($article['author'] ?? 'Terebinth Safaris'); ?></strong></p>

                                <div class="rounded-2xl overflow-hidden mb-10 max-h-130 bg-[#F4F2EC]">
                                    <img <?= pagePhotoAttributes($article['image'], '(min-width: 1200px) 880px, 100vw'); ?> alt="<?= blogEscape($article['imageAlt'] ?? $article['title']); ?>" class="w-full h-auto object-cover" decoding="async">
                                </div>

                                <div class="space-y-10">
                                    <?php foreach ($article['sections'] as $section): ?>
                                        <section>
                                            <?php if (!empty($section['heading'])): ?>
                                                <h2 class="text-2xl sm:text-3xl font-semibold mb-4 text-[#163020]"><?= blogEscape($section['heading']); ?></h2>
                                            <?php endif; ?>

                                            <?php if (!empty($section['paragraphs']) && is_array($section['paragraphs'])): ?>
                                                <div class="space-y-4 text-base sm:text-lg leading-relaxed text-bodycolor">
                                                    <?php foreach ($section['paragraphs'] as $paragraph): ?>
                                                        <p><?= blogEscape($paragraph); ?></p>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($section['bullets']) && is_array($section['bullets'])): ?>
                                                <ul class="mt-4 space-y-2.5 ps-6 list-disc text-base sm:text-lg text-bodycolor">
                                                    <?php foreach ($section['bullets'] as $bullet): ?>
                                                        <li><?= blogEscape($bullet); ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php endif; ?>

                                            <?php if (!empty($section['table']['headers']) && !empty($section['table']['rows'])): ?>
                                                <div class="mt-6 overflow-x-auto rounded-xl border border-[#E6E0D4]">
                                                    <table class="w-full text-left border-collapse text-sm sm:text-base">
                                                        <thead>
                                                            <tr class="bg-[#163020] text-[#FAF8F4]">
                                                                <?php foreach ($section['table']['headers'] as $header): ?>
                                                                    <th scope="col" class="py-3 px-4 font-semibold"><?= blogEscape($header); ?></th>
                                                                <?php endforeach; ?>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($section['table']['rows'] as $row): ?>
                                                                <tr class="border-t border-[#E6E0D4] odd:bg-[#FAF8F4] even:bg-white">
                                                                    <?php foreach ($row as $cell): ?>
                                                                        <td class="py-3 px-4 text-bodycolor align-top"><?= blogEscape($cell); ?></td>
                                                                    <?php endforeach; ?>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php endif; ?>
                                        </section>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Planning Callout -->
                                <div class="mt-12 p-6 sm:p-8 rounded-2xl bg-[#F4F2EC] border border-[#E6E0D4] flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                                    <div>
                                        <h2 class="text-xl sm:text-2xl font-semibold text-[#163020] mb-1.5">Planning an East Africa Safari?</h2>
                                        <p class="text-sm sm:text-base text-bodycolor mb-0">Browse our safari itineraries or reach out to our team for current travel details.</p>
                                    </div>
                                    <div class="flex flex-wrap gap-3 shrink-0">
                                        <a href="tour-packages.php" class="btn btn-primary btn-hover"><span>Explore Safaris</span></a>
                                        <a href="contact-us-1.php" class="px-5 py-3 rounded-full border border-[#163020] text-[#163020] text-sm font-medium hover:bg-[#163020] hover:text-[#FAF8F4] transition-colors">Contact Us</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>

                    <?php if (!empty($relatedArticles)): ?>
                        <section class="pb-20 pt-6 border-t border-[#E6E0D4]">
                            <div class="container">
                                <div class="flex items-center justify-between mb-8">
                                    <h2 class="text-2xl sm:text-3xl font-semibold headline">More Travel Guides</h2>
                                    <a href="blog.php" class="text-sm font-semibold text-[#163020] hover:underline">All Guides &rarr;</a>
                                </div>
                                <div class="grid grid-cols-12 gap-6">
                                    <?php foreach ($relatedArticles as $related): ?>
                                        <article class="xl:col-span-4 md:col-span-6 col-span-12">
                                            <div class="p-3 h-full bg-[#F4F2EC] border border-[#E6E0D4] rounded-2xl flex flex-col">
                                                <a href="blog-details.php?slug=<?= rawurlencode($related['slug']); ?>" class="rounded-xl w-full h-52 relative overflow-hidden block" aria-label="Read <?= blogEscape($related['title']); ?>">
                                                    <img <?= pagePhotoAttributes($related['image'], 'auto, (min-width: 992px) 33vw, 100vw'); ?> alt="<?= blogEscape($related['imageAlt'] ?? $related['title']); ?>" loading="lazy" decoding="async" class="size-full object-cover">
                                                    <span class="absolute top-3 left-3 rounded-full text-xs font-medium px-3 py-1 bg-[#FAF8F4]/95 text-[#163020]"><?= blogEscape($related['category']); ?></span>
                                                </a>
                                                <div class="p-4 flex flex-col grow">
                                                    <h3 class="text-lg font-semibold mb-2">
                                                        <a href="blog-details.php?slug=<?= rawurlencode($related['slug']); ?>" class="link-hover"><?= blogEscape($related['title']); ?></a>
                                                    </h3>
                                                    <p class="text-sm text-bodycolor mb-4 flex-1"><?= blogEscape($related['excerpt']); ?></p>
                                                    <a href="blog-details.php?slug=<?= rawurlencode($related['slug']); ?>" class="text-sm font-semibold text-[#163020] hover:underline">Read Guide &rarr;</a>
                                                </div>
                                            </div>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </section>
                    <?php endif; ?>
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
