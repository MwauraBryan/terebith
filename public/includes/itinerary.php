<?php

// Some older catalogues contain UTF-8 punctuation decoded as Windows-1252
// one or more times. Recover those sequences before displaying itinerary text.
function tourNormalizeItineraryText($text)
{
    $western = 'Windows-1252';
    if (!function_exists('iconv')) {
        return $text;
    }

    static $replacements = null;
    if ($replacements === null) {
        $replacements = array();
        foreach (array('–', '—', '‘', '’', '“', '”', '…', '•', ' ') as $character) {
            $broken = $character;
            for ($pass = 0; $pass < 4; $pass++) {
                $broken = @iconv($western, 'UTF-8', $broken);
                if ($broken === false || $broken === $character) {
                    break;
                }
                $replacements[$broken] = $character;
            }
        }
    }
    return strtr($text, $replacements);
}

// Keep source headings and paragraphs intact, including unnumbered notes.
function tourItinerarySections(array $items)
{
    $sections = array();
    $current = -1;

    foreach ($items as $item) {
        if (!is_string($item) || trim($item) === '') {
            continue;
        }

        $item = trim(tourNormalizeItineraryText($item));
        if (preg_match('/^(Day\s*0*\d+\b|Arrival Day\b|Departure Day\b)\s*(?:[:.\-]|\x{2013}|\x{2014})?\s*(.*)$/iu', $item, $match)) {
            $label = trim($match[1]);
            $title = trim($match[2], " \t\n\r\0\x0B:");
            $sections[] = array('label' => $label, 'title' => $title, 'notes' => array());
            $current = count($sections) - 1;
        } else {
            if ($current < 0) {
                $sections[] = array('label' => '', 'title' => 'Itinerary overview', 'notes' => array());
                $current = 0;
            }
            $sections[$current]['notes'][] = $item;
        }
    }

    return $sections;
}
