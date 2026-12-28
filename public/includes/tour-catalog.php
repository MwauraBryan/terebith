<?php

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
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function tourPriceLabel(array $tour)
{
    if (!isset($tour['priceUsd']) || !is_numeric($tour['priceUsd'])) {
        return 'USD rate on request';
    }

    return 'From USD ' . number_format((float) $tour['priceUsd']) . ' per person';
}
