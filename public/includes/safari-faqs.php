<?php

$faqSections = [
    'planning' => [
        'title' => 'Safari planning',
        'items' => [
            ['When is the best time to go on safari?', 'The best time depends on the destination and your interests. Dry months often make wildlife easier to spot, while greener months can offer lush scenery and excellent birding. Tell us what you hope to see and we can discuss suitable dates.'],
            ['How many days should I plan for a safari?', 'A short safari can focus on one reserve. If you want to visit several parks or countries, allow extra time for travel between them. Your ideal length depends on your pace and priorities.'],
            ['Can I combine Kenya and Tanzania in one trip?', 'Yes, routes can combine destinations in both countries. Ask us to plan the border crossings, transfers and overnight stops around your dates.'],
            ['Can I add a beach stay after my safari?', 'A beach stay can be paired with a safari, including options in Zanzibar. Ask about transfers and flights when planning the connection.'],
        ],
    ],
    'packages' => [
        'title' => 'Packages & customization',
        'items' => [
            ['Can I customize a safari itinerary?', 'Share your preferred destinations, dates, budget and interests. We can discuss which changes are possible and how they affect the route and price.'],
            ['Do you offer private safaris?', 'Private options are listed in the safari catalogue. Ask about a private vehicle and guide for your preferred dates and group size.'],
            ['Where can I find the day-by-day itinerary?', 'Open a safari package to see its itinerary, highlights and available inclusions. Select a day to expand its details. If a daily plan is unavailable, contact us for the route.'],
            ['Can I choose my accommodation?', 'Tell us whether you prefer a lodge, tented camp or another style of stay. Options depend on the route, dates and availability.'],
        ],
    ],
    'pricing' => [
        'title' => 'Pricing & inclusions',
        'items' => [
            ['What affects the price of a safari?', 'Dates, accommodation, park fees, transport, trip length and group size can all affect the quote. Share your plans for a price tailored to your trip.'],
            ['Are the listed USD prices a final quote?', 'Where a documented rate is available, the page shows a starting price and may describe the group size it is based on. Contact us to confirm the price and availability for your dates.'],
            ['What is included in a safari package?', 'Inclusions vary by package. Check the Included and Not Included sections on the package page and ask about any items that are unclear.'],
            ['Are there different rates for children?', 'Age rules can vary by accommodation, park and activity. Include the children’s ages when requesting a quote so the applicable rates can be checked.'],
        ],
    ],
    'wildlife' => [
        'title' => 'Wildlife & experiences',
        'items' => [
            ['Where can I experience the Great Migration?', 'The migration moves through the Serengeti and Maasai Mara ecosystems over the year. The best area depends on your travel dates, and wildlife movements vary with conditions.'],
            ['Will I definitely see the Big Five?', 'Wildlife sightings are never guaranteed. Your guide can help you explore areas where animals are often found and make the most of your game drives.'],
            ['Can I plan a photographic safari?', 'Yes. Share your photography interests so we can discuss suitable locations, timing and the pace of game drives.'],
            ['Can I include gorilla or chimpanzee trekking?', 'Some Uganda and Rwanda itineraries include primate trekking. Permits and availability need to be confirmed for your dates and destination.'],
        ],
    ],
    'essentials' => [
        'title' => 'Travel essentials',
        'items' => [
            ['What should I pack for a safari?', 'Consider lightweight layers, a warm layer for cool mornings, a hat, sun protection, comfortable shoes and binoculars. Ask about luggage limits if your route includes small aircraft.'],
            ['Are airport transfers included?', 'Transfers depend on the package. Check its inclusions and itinerary, or send your flight details so we can confirm the arrangements.'],
            ['Where can I check visa and entry requirements?', 'Requirements depend on nationality and destination and may change. Check the relevant official government or embassy guidance before travel.'],
            ['Should I arrange travel insurance?', 'Consider a policy that covers your destinations and planned activities. Check medical and evacuation cover, exclusions and any requirements for trekking with your insurer.'],
        ],
    ],
    'booking' => [
        'title' => 'Booking & payments',
        'items' => [
            ['How do I enquire about a safari?', 'Use the contact form, email info@terebinth-safaris.com or call +254 791 152 713. Include your preferred dates, group size and the package or destinations you have in mind.'],
            ['Does an online enquiry confirm my booking?', 'No. An enquiry does not reserve a place. Wait for direct confirmation of availability and booking arrangements from Terebinth Safaris.'],
            ['Can I pay online or use M-Pesa?', 'Online booking and payment are not available on this website. Confirm payment arrangements directly with Terebinth Safaris. Never send card security codes or M-Pesa PINs by email or through the contact form.'],
            ['What are the cancellation and refund terms?', 'Ask for the applicable booking, cancellation and refund terms in writing before agreeing to a booking or making a payment.'],
        ],
    ],
];

function faqEscape($text)
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<div class="safari-faq" data-faq>
    <section class="faq-hero">
        <img class="faq-hero-image" src="assets/images/savanah.jpg" alt="" width="683" height="449" loading="eager" fetchpriority="high" decoding="async">
        <div class="container faq-hero-inner">
            <p class="faq-kicker">Terebinth Safaris</p>
            <h1>Safari Travel FAQs</h1>
            <p>Practical answers to help you plan your safari, from choosing a route to preparing for departure.</p>
        </div>
    </section>

    <div class="container faq-main">
        <div class="faq-search" data-faq-search-wrap>
            <label for="faq-search">Search questions</label>
            <div class="faq-search-field">
                <input id="faq-search" type="search" placeholder="Try “pricing” or “airport transfers”" data-faq-search>
                <button type="button" data-faq-clear hidden>Clear</button>
            </div>
        </div>
        <noscript><style>.safari-faq .faq-search { display: none; }</style></noscript>

        <nav class="faq-categories" aria-label="FAQ categories">
            <a href="#faq-topics" data-faq-category="all">All topics</a>
            <?php foreach ($faqSections as $key => $section): ?>
                <a href="#faq-<?= faqEscape($key) ?>" data-faq-category="<?= faqEscape($key) ?>"><?= faqEscape($section['title']) ?></a>
            <?php endforeach; ?>
        </nav>
        <p class="faq-status" role="status" aria-live="polite" data-faq-status hidden></p>

        <div id="faq-topics" class="faq-topics">
            <?php foreach ($faqSections as $key => $section): ?>
                <section id="faq-<?= faqEscape($key) ?>" class="faq-section" data-faq-section="<?= faqEscape($key) ?>">
                    <h2><?= faqEscape($section['title']) ?></h2>
                    <div class="faq-items">
                        <?php foreach ($section['items'] as $item): ?>
                            <details class="faq-item" data-faq-item>
                                <summary>
                                    <span><?= faqEscape($item[0]) ?></span>
                                    <span class="faq-icon" aria-hidden="true"></span>
                                </summary>
                                <div class="faq-answer"><p><?= faqEscape($item[1]) ?></p></div>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
        <p class="faq-empty" data-faq-empty hidden>No questions match your search. Try a different term or choose another topic.</p>

        <section class="faq-contact">
            <div>
                <p class="faq-kicker">Terebinth Safaris</p>
                <h2>Still have questions?</h2>
                <p>Tell us about your travel plans and we’ll help you explore the options.</p>
            </div>
            <a href="contact-us-1.php" class="faq-contact-link">Contact our safari team <span aria-hidden="true">&rarr;</span></a>
        </section>
    </div>
</div>
<script src="assets/js/safari-faq.js?v=2" defer></script>
