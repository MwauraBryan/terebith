<?php

// Recover punctuation from UTF-8 text previously read as Windows-1252.
function tourNormalizeText($text)
{
    static $replacements = null;
    if ($replacements === null) {
        $replacements = [];
        if (function_exists('iconv')) {
            $punctuation = [
                "\xE2\x80\x93", "\xE2\x80\x94", "\xE2\x80\x98",
                "\xE2\x80\x99", "\xE2\x80\x9C", "\xE2\x80\x9D",
                "\xE2\x80\xA6", "\xE2\x80\xA2", "\xC2\xA0",
            ];
            foreach ($punctuation as $character) {
                $broken = $character;
                for ($pass = 0; $pass < 5; $pass++) {
                    $broken = @iconv('Windows-1252', 'UTF-8', $broken);
                    if ($broken === false || $broken === $character) {
                        break;
                    }
                    $replacements[$broken] = $character;
                }
            }
        }
    }
    return strtr((string) $text, $replacements);
}

// Lists already have their own bullets in the page markup.
function tourListItemText($text)
{
    $text = trim(tourNormalizeText($text));
    return preg_replace('/\A(?:[\x{2013}\x{2014}\x{2022}*\-]\s*)+/u', '', $text);
}
