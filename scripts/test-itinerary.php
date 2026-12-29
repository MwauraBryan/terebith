<?php

require __DIR__ . '/../public/includes/itinerary.php';
require __DIR__ . '/../public/includes/tour-catalog.php';

function checkItinerary($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$sections = tourItinerarySections(array(
    'Arrival arrangements',
    'Day 01: Nairobi',
    'Game drive',
    'Meals: Lunch',
    'Day 2: Return',
    'Departure transfer',
));
checkItinerary(count($sections) === 3, 'Expected overview and two days.');
checkItinerary($sections[1]['label'] === 'Day 01', 'Original day numbering should be preserved.');
checkItinerary($sections[1]['notes'] === array('Game drive', 'Meals: Lunch'), 'Notes should stay with their day.');
checkItinerary(tourItinerarySections(array()) === array(), 'Empty itineraries should remain empty.');

// Older exports may contain a dash decoded with the wrong character set.
if (function_exists('iconv')) {
    $dash = "\xE2\x80\x93";
    $broken = $dash;
    for ($pass = 0; $pass < 3; $pass++) {
        $broken = iconv('Windows-1252', 'UTF-8', $broken);
        checkItinerary(tourNormalizeText($broken) === $dash, 'Corrupted dashes should be restored.');
        checkItinerary(tourListItemText($broken . ' Airport transfer') === 'Airport transfer', 'Duplicate bullets should be removed.');
    }
}
checkItinerary(tourListItemText('-Accommodation') === 'Accommodation', 'Leading list dashes should be removed.');

foreach (loadTourCatalog() as $tour) {
    foreach (['included', 'excluded'] as $field) {
        foreach ($tour[$field] ?? [] as $item) {
            checkItinerary(!preg_match('/\A[\x{2013}\x{2014}\x{2022}*\-]/u', tourListItemText($item)), 'Duplicate list marker in ' . $tour['slug']);
        }
    }
    $items = array_values(array_filter($tour['itinerary'] ?? array(), function ($item) {
        return is_string($item) && trim($item) !== '';
    }));
    $sections = tourItinerarySections($items);
    $noteCount = 0;
    foreach ($sections as $section) {
        $noteCount += count($section['notes']);
    }
    checkItinerary($noteCount + count(array_filter($sections, function ($section) {
        return $section['label'] !== '';
    })) === count($items), 'Every source entry should be represented for ' . $tour['slug']);
}

echo "Itinerary checks passed.\n";
