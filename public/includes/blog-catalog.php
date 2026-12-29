<?php
require_once __DIR__ . '/page-photo.php';

function loadBlogArticles(): array
{
    $candidates = [
        dirname(__DIR__, 2) . '/content/articles.json',
        __DIR__ . '/data/articles.json',
    ];

    $articlesPath = null;
    foreach ($candidates as $candidate) {
        if (is_file($candidate)) {
            $articlesPath = $candidate;
            break;
        }
    }

    if ($articlesPath === null) {
        throw new RuntimeException('Unable to locate the travel guides catalogue.');
    }

    $articlesJson = file_get_contents($articlesPath);

    if ($articlesJson === false) {
        throw new RuntimeException('Unable to read the travel guides catalogue.');
    }

    $articles = json_decode($articlesJson, true, 512, JSON_THROW_ON_ERROR);

    if (!is_array($articles)) {
        throw new UnexpectedValueException('The travel guides catalogue must contain a list.');
    }

    foreach ($articles as $article) {
        if (
            !is_array($article)
            || !isset($article['slug'], $article['title'], $article['category'], $article['excerpt'])
            || !is_string($article['slug'])
            || !preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $article['slug'])
        ) {
            throw new UnexpectedValueException('The travel guides catalogue contains an invalid entry.');
        }
    }

    return $articles;
}

function findBlogArticle(array $articles, string $slug): ?array
{
    foreach ($articles as $article) {
        if ($article['slug'] === $slug) {
            return $article;
        }
    }

    return null;
}

function getBlogCategories(array $articles): array
{
    $categories = [];
    foreach ($articles as $article) {
        if (!empty($article['category']) && !in_array($article['category'], $categories, true)) {
            $categories[] = $article['category'];
        }
    }
    return $categories;
}

function blogEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
