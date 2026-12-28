<?php

const SEO_SITE_URL = 'https://terebinth-safaris.com';
const SEO_DEFAULT_IMAGE = SEO_SITE_URL . '/assets/images/WhatsApp%20Image%202026-10-25%20at%2010.11.27.jpeg';

function getPageSeo(string $scriptName): array
{
    $pages = [
        'index.php' => [
            'title' => 'Kenya & East Africa Safaris | Terebinth Safaris',
            'description' => 'Discover safari packages across Kenya and East Africa with Terebinth Safaris. Explore wildlife, cultural and island journeys, then contact us to plan your trip.',
            'canonical' => '/',
        ],
        'about-us-1.php' => [
            'title' => 'About Terebinth Safaris | East Africa Safaris',
            'description' => 'Learn about Terebinth Safaris and explore wildlife, cultural and island journeys across Kenya and East Africa.',
            'canonical' => '/about-us-1.php',
        ],
        'faqs-1.php' => [
            'title' => 'Safari FAQs | Terebinth Safaris',
            'description' => 'Find answers about Terebinth Safaris packages, destinations, itineraries and how to contact us about a trip.',
            'canonical' => '/faqs-1.php',
        ],
        'contact-us-1.php' => [
            'title' => 'Contact Terebinth Safaris | Safari Inquiries',
            'description' => 'Contact Terebinth Safaris by email or phone, or send an inquiry about our safari packages and itineraries.',
            'canonical' => '/contact-us-1.php',
        ],
        'blog.php' => [
            'title' => 'Travel Guides & Safari Articles | Terebinth Safaris',
            'description' => 'Explore destination guides, park entry updates, travel preparation advice, and safari planning articles from Terebinth Safaris.',
            'canonical' => '/blog.php',
        ],
    ];

    if (isset($pages[$scriptName])) {
        return $pages[$scriptName];
    }

    $pageLabel = ucwords(str_replace('-', ' ', pathinfo($scriptName, PATHINFO_FILENAME)));

    return [
        'title' => ($pageLabel === '' ? 'Page' : $pageLabel) . ' | Terebinth Safaris',
        'description' => 'Explore safari journeys with Terebinth Safaris across Kenya and East Africa.',
        'canonical' => null,
    ];
}
