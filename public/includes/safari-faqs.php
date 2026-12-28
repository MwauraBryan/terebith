<?php

$faqSections = [
    [
        'title' => 'Tour packages',
        'items' => [
            [
                'question' => 'Where can I find the tour itineraries and inclusions?',
                'answer' => 'Open a package from the Tours page to review its route, duration, itinerary, inclusions, exclusions, and price notes. If a detail is not shown, contact us before making plans.',
            ],
            [
                'question' => 'Are the displayed USD prices a confirmed quote?',
                'answer' => 'The displayed prices use the lowest documented group-rate basis where one was available. They are not live availability or a final quote for every group and date. Contact us to confirm the current price for your plans.',
            ],
            [
                'question' => 'What if a package says a price or itinerary is available on request?',
                'answer' => 'Please contact us for the current details. Do not assume a price, daily schedule, or availability when the package page says it is on request or does not provide that information.',
            ],
        ],
    ],
    [
        'title' => 'Planning your trip',
        'items' => [
            [
                'question' => 'How do I ask about a safari?',
                'answer' => 'Use the contact form, email info@terebinth-safaris.com, or call +254 791 152 713. Include the package you are interested in, your preferred dates, and group size so we can respond with relevant information.',
            ],
            [
                'question' => 'Does the website show live availability or confirm a booking?',
                'answer' => 'No. The website currently accepts general inquiries only. A message does not reserve a place or confirm availability; please wait for direct confirmation from Terebinth Safaris.',
            ],
            [
                'question' => 'Where can I check visa and entry requirements?',
                'answer' => 'Entry requirements depend on your nationality and destination and may change. Check current guidance from the relevant official government or embassy before travel, and contact us if you need help understanding how a package itinerary affects your plans.',
            ],
        ],
    ],
    [
        'title' => 'Payments and policies',
        'items' => [
            [
                'question' => 'Can I book or pay online, including with M-Pesa?',
                'answer' => 'Online booking and payment are not available on this website yet. Do not send card numbers, security codes, or M-Pesa PINs through the contact form or email. Any payment arrangements must be confirmed directly with Terebinth Safaris.',
            ],
            [
                'question' => 'What are the cancellation and refund terms?',
                'answer' => 'Cancellation, refund, and booking terms have not yet been published here as approved policies. Ask for the applicable terms in writing before agreeing to a booking or making a payment.',
            ],
        ],
    ],
];
?>
<section class="main-banner overflow-hidden lg:pt-50 sm:pt-40 pt-25 xl:pb-50 pb-22.5 z-0">
    <div class="container-sm">
        <div class="xl:mb-16 sm:mb-10 mb-6 text-center max-w-180 mx-auto">
            <h1 class="2xl:text-7xl xl:text-6xl md:text-5xl sm:text-4xl text-3xl font-medium">Safari Travel FAQs</h1>
            <p class="mt-4 text-base sm:text-lg text-bodycolor">Answers about Terebinth Safaris packages, trip planning, inquiries, and current website services.</p>
        </div>
        <div class="grid lg:grid-cols-2 gap-x-15 gap-y-12 sm:px-6.5">
            <?php foreach ($faqSections as $sectionIndex => $section): ?>
                <section>
                    <h2 class="xl:text-3xl text-2xl font-semibold mb-4">
                        <?= htmlspecialchars($section['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </h2>
                    <div class="custom-accordion style-2 myAccordion">
                        <?php foreach ($section['items'] as $itemIndex => $item): ?>
                            <?php $answerId = 'faq-answer-' . $sectionIndex . '-' . $itemIndex; ?>
                            <div class="accordion-item">
                                <button type="button" class="accordion-header" aria-expanded="false" aria-controls="<?= $answerId ?>">
                                    <span class="xl:text-2xxl text-lg font-normal normal-case" role="heading" aria-level="3">
                                        <?= htmlspecialchars($item['question'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                                    </span>
                                    <span class="arrow" aria-hidden="true">
                                        <i class="fa-solid fa-plus"></i>
                                        <i class="fa-solid fa-minus"></i>
                                    </span>
                                </button>
                                <div class="accordion-content" id="<?= $answerId ?>" aria-hidden="true">
                                    <div class="content-inner">
                                        <?= htmlspecialchars($item['answer'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-12">
            <p class="text-bodycolor mb-4">Need help with a specific package?</p>
            <a class="btn btn-primary btn-hover" href="contact-us-1.php"><span>Contact Terebinth Safaris</span></a>
        </div>
    </div>
</section>
