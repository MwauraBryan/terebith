<?php

function pagePhotoAttributes(string $image, string $sizes): string
{
    static $dimensions = null;
    if ($dimensions === null) {
        $dimensions = json_decode(file_get_contents(__DIR__ . '/data/page-photo-dimensions.json'), true);
    }
    $escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    if (!isset($dimensions[$image])) {
        return 'src="' . $escape($image) . '"';
    }

    [$width, $height] = $dimensions[$image];
    $name = rawurlencode(pathinfo(rawurldecode($image), PATHINFO_FILENAME));
    $sources = [];
    $src = $image;
    $lastWidth = 0;
    $candidates = str_starts_with($name, 'portrait') ? [160, 320, 480] : [480, 800, 1200];
    foreach ($candidates as $candidate) {
        if ($candidate > $width) continue;
        $url = 'assets/images/page-photos/' . $name . '-' . $candidate . '.jpg';
        $sources[] = $url . ' ' . $candidate . 'w';
        $lastWidth = $candidate;
        if ($candidate <= 800) $src = $url;
    }
    if ($width > $lastWidth) $sources[] = $image . ' ' . $width . 'w';
    return 'src="' . $escape($src) . '" srcset="' . $escape(implode(', ', $sources))
        . '" sizes="' . $escape($sizes) . '" width="' . $width . '" height="' . $height . '"';
}
