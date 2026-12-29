<?php

require_once __DIR__ . '/tour-text.php';

function loadTourCatalog()
{
    $candidates = array(
        dirname(__DIR__, 2) . '/content/tours.json',
        __DIR__ . '/data/tours.json',
    );

    $catalogPath = null;
    foreach ($candidates as $candidate) {
        if (is_file($candidate)) {
            $catalogPath = $candidate;
            break;
        }
    }

    if ($catalogPath === null) {
        throw new RuntimeException('Unable to locate the tour catalogue.');
    }

    $catalogJson = file_get_contents($catalogPath);

    if ($catalogJson === false) {
        throw new RuntimeException('Unable to read the tour catalogue.');
    }

    $tours = json_decode($catalogJson, true, 512, JSON_THROW_ON_ERROR);

    if (!is_array($tours)) {
        throw new UnexpectedValueException('The tour catalogue must contain a list.');
    }

    $images = array(
        'tanzania-photographic-safari' => 'assets/images/Tarangire.jpg',
        'kenya-tanzania-budget-safari' => 'assets/images/ngorongoro.jpg',
        'kilimanjaro-wildlife-safari' => 'assets/images/mt_kilimanjaro.jpg',
        'rwanda-uganda-discovery' => 'assets/images/rwanda_landscape.jpg',
        'egypt-kenya-tanzania-adventure' => 'assets/images/Great-Pyramid-of-Cheops-Giza-Egypt.jpg',
        'maasai-mara-private-safari' => 'assets/images/maasai_mara.jpg',
        'maasai-mara-serengeti-safari' => 'assets/images/serengeti1.jpg',
        'chimpanzee-gorilla-safari' => 'assets/images/gorilla_trecking.jpg',
        'maasai-mara-lake-naivasha' => 'assets/images/lake_naivasha.jpg',
        'zanzibar-island-escape' => 'assets/images/zanzibar_beach2.jpg',
        'maasai-mara-serengeti-migration' => 'assets/images/migration.jpg',
        'rwanda-highlights' => 'assets/images/rwanda_highlands.jpg',
        'east-africa-grand-discovery' => 'assets/images/savanah.jpg',
        'kilimanjaro-safari-zanzibar' => 'assets/images/stone_town.jpg',
    );

    foreach ($tours as &$tour) {
        if (
            !is_array($tour)
            || !isset($tour['slug'], $tour['title'], $tour['duration'], $tour['destination'])
            || !is_string($tour['slug'])
            || !preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $tour['slug'])
        ) {
            throw new UnexpectedValueException('The tour catalogue contains an invalid entry.');
        }

        if (!isset($images[$tour['slug']])) {
            throw new UnexpectedValueException('The tour catalogue has no image assigned to an entry.');
        }

        $tour['image'] = $images[$tour['slug']];
    }
    unset($tour);

    return $tours;
}

function tourEscape($value)
{
    return htmlspecialchars(tourNormalizeText($value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function tourCardImageSources(array $tour): array
{
    $base = 'assets/images/tour-cards/' . pathinfo($tour['image'], PATHINFO_FILENAME);
    $widths = [480, 640];
    if (in_array($tour['slug'], ['tanzania-photographic-safari', 'egypt-kenya-tanzania-adventure'], true)) {
        $widths[] = 800;
    }
    $sources = [];
    foreach ($widths as $width) {
        $sources[] = $base . '-' . $width . '.jpg ' . $width . 'w';
    }
    return ['src' => $base . '-480.jpg', 'srcset' => implode(', ', $sources)];
}

function tourDetailImageSources(array $tour): array
{
    // Intrinsic dimensions of the original photographs.
    $dimensions = [
        'tanzania-photographic-safari' => [2400, 1200],
        'kenya-tanzania-budget-safari' => [678, 452],
        'kilimanjaro-wildlife-safari' => [727, 422],
        'rwanda-uganda-discovery' => [678, 452],
        'egypt-kenya-tanzania-adventure' => [1600, 1041],
        'maasai-mara-private-safari' => [698, 440],
        'maasai-mara-serengeti-safari' => [678, 452],
        'chimpanzee-gorilla-safari' => [672, 456],
        'maasai-mara-lake-naivasha' => [680, 451],
        'zanzibar-island-escape' => [640, 479],
        'maasai-mara-serengeti-migration' => [701, 438],
        'rwanda-highlights' => [712, 431],
        'east-africa-grand-discovery' => [683, 449],
        'kilimanjaro-safari-zanzibar' => [679, 452],
    ];
    [$width, $height] = $dimensions[$tour['slug']];
    $name = pathinfo($tour['image'], PATHINFO_FILENAME);
    $cardBase = 'assets/images/tour-cards/' . $name;
    $detailBase = 'assets/images/tour-details/' . $name;
    $sources = [$cardBase . '-480.jpg 480w', $cardBase . '-640.jpg 640w'];
    $src = $cardBase . '-640.jpg';
    if ($width > 800) {
        $sources[] = $cardBase . '-800.jpg 800w';
        $sources[] = $detailBase . '-960.jpg 960w';
        $sources[] = $detailBase . '-1440.jpg 1440w';
        $src = $detailBase . '-960.jpg';
    } elseif ($width > 640) {
        $sources[] = $tour['image'] . ' ' . $width . 'w';
    }
    return ['src' => $src, 'srcset' => implode(', ', $sources), 'width' => $width, 'height' => $height];
}

function tourPortraitCardSources(array $tour): array
{
    $dimensions = tourDetailImageSources($tour);
    $maxWidth = min(640, $dimensions['width'], (int) ($dimensions['height'] * 0.8));
    $base = 'assets/images/tour-portraits/' . pathinfo($tour['image'], PATHINFO_FILENAME);
    $sources = [];
    foreach (array_unique([320, 480, $maxWidth]) as $width) {
        if ($width <= $maxWidth) $sources[] = $base . '-' . $width . '.jpg ' . $width . 'w';
    }
    return ['src' => $base . '-' . min(320, $maxWidth) . '.jpg', 'srcset' => implode(', ', $sources)];
}

function tourPriceLabel(array $tour)
{
    if (!isset($tour['priceUsd']) || !is_numeric($tour['priceUsd'])) {
        return 'USD rate on request';
    }

    return 'From USD ' . number_format((float) $tour['priceUsd']) . ' per person';
}
