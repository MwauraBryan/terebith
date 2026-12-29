<?php

require_once __DIR__ . '/tour-text.php';

function tourItinerarySections(array $items)
{
    $sections = [];
    $current = -1;

    foreach ($items as $item) {
        if (!is_string($item) || trim($item) === '') {
            continue;
        }

        $item = trim(tourNormalizeText($item));
        if (preg_match('/^(Day\s*0*\d+\b|Arrival Day\b|Departure Day\b)\s*(?:[:.\-]|\x{2013}|\x{2014})?\s*(.*)$/iu', $item, $match)) {
            $sections[] = ['label' => trim($match[1]), 'title' => trim($match[2], " \t\n\r\0\x0B:"), 'notes' => []];
            $current = count($sections) - 1;
        } else {
            if ($current < 0) {
                $sections[] = ['label' => '', 'title' => 'Itinerary overview', 'notes' => []];
                $current = 0;
            }
            $sections[$current]['notes'][] = $item;
        }
    }

    return $sections;
}
