<?php
require __DIR__ . '/includes/head.php';
?>
<body>
    <div class="page-wraper">

        <!-- Header Start -->
        <?php require __DIR__ . '/includes/site-header-alternate.php'; ?>
        <!-- Header End -->

        <div id="smooth-wrapper">
            <div id="smooth-content">
                <main class="page-content">
                    <!-- Hero Banner -->
                    <section class="2xxl:min-h-140 lg:min-h-115 sm:min-h-95 min-h-80 flex items-center justify-center text-center relative pt-20 before:absolute before:inset-0 before:z-1 before:bg-[#112218]/55">
                        <img src="assets/images/home-hero-960.jpg" srcset="assets/images/home-hero-640.jpg 640w, assets/images/home-hero-960.jpg 960w, assets/images/home-hero-1024.jpg 1024w, assets/images/home-hero-1200.jpg 1200w, assets/images/home-hero-1280.jpg 1280w, assets/images/Home_image.jpeg 1536w"
                             sizes="100vw" width="1536" height="1024" alt="" loading="eager" fetchpriority="high" decoding="async" class="absolute inset-0 size-full object-cover">
                        <div class="container relative z-1 py-12 max-w-210 mx-auto">
                            <p class="text-xs sm:text-sm font-semibold uppercase tracking-[0.14em] text-[#C8F31D] mb-3">Kenyan-Based Safari Operator</p>
                            <h1 class="2xxl:text-9xl xl:text-8xl sm:text-6xl text-4xl font-semibold text-white uppercase mb-4">About Terebinth Safaris</h1>
                            <p class="text-base sm:text-xl text-[#FAF8F4]/90 max-w-170 mx-auto">Crafting private, flexible safaris across Kenya and East Africa—guided by local specialists who know the land, wildlife, and culture firsthand.</p>
                        </div>
                    </section>

                    <!-- 1. Who We Are -->
                    <section id="who-we-are" class="relative md:py-24 py-16 bg-white">
                        <div class="container">
                            <div class="grid grid-cols-12 gap-8 lg:gap-12 items-center">
                                <div class="lg:col-span-6 col-span-12">
                                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3d4f41] mb-2">Who We Are</p>
                                    <h2 class="xl:text-5xl lg:text-4xl sm:text-3xxl text-3xl font-semibold headline mb-5">Rooted in Kenya, Built Around Your Journey</h2>
                                    <div class="space-y-4 text-base sm:text-lg text-bodycolor leading-relaxed mb-8">
                                        <p>Terebinth Safaris is a Kenyan-based tour company shaped by the spirit of adventure and respect for nature rooted in our founder's Kamba heritage. We design itineraries that showcase Kenya's national parks and extend across East Africa and beyond.</p>
                                        <p>At the heart of every trip are our Kenyan driver-guides—born and raised in the region, and trained to share deep knowledge of local wildlife, flora, and culture. Behind the scenes, our in-house mechanics inspect and service our vehicles before and after every safari, while our multilingual team supports guests in English, Spanish, French, and German.</p>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-4">
                                        <a href="tour-packages.php" class="btn btn-primary btn-hover">
                                            <span>Explore Safaris</span>
                                        </a>
                                        <a href="contact-us-1.php" class="px-6 py-3 rounded-full border border-[#163020] text-[#163020] text-sm font-medium hover:bg-[#163020] hover:text-[#FAF8F4] transition-colors">
                                            Plan Your Trip
                                        </a>
                                    </div>
                                </div>
                                <div class="lg:col-span-6 col-span-12">
                                    <div class="grid grid-cols-12 gap-4">
                                        <div class="col-span-7">
                                            <div class="rounded-2xl overflow-hidden h-64 sm:h-80 shadow-1">
                                                <img <?= pagePhotoAttributes('assets/images/WhatsApp%20Image%202026-10-25%20at%2010.11.40.jpeg', 'auto, (min-width: 992px) 35vw, 70vw'); ?> alt="Wildlife and safari landscapes in East Africa" loading="lazy" decoding="async" class="size-full object-cover">
                                            </div>
                                        </div>
                                        <div class="col-span-5 flex flex-col gap-4">
                                            <div class="rounded-2xl overflow-hidden h-30 sm:h-38 shadow-1">
                                                <img <?= pagePhotoAttributes('assets/images/WhatsApp%20Image%202026-11-12%20at%2013.26.16%20(3).jpeg', 'auto, (min-width: 992px) 35vw, 70vw'); ?> alt="Aerial view at sunset en route to safari" loading="lazy" decoding="async" class="size-full object-cover">
                                            </div>
                                            <div class="rounded-2xl overflow-hidden h-30 sm:h-38 shadow-1">
                                                <img <?= pagePhotoAttributes('assets/images/WhatsApp%20Image%202026-10-25%20at%2010.11.43.jpeg', 'auto, (min-width: 992px) 35vw, 70vw'); ?> alt="East Africa safari wildlife" loading="lazy" decoding="async" class="size-full object-cover">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- 2. What We Offer -->
                    <section class="md:py-24 py-16 bg-[#FAF8F4] border-y border-[#E6E0D4]">
                        <div class="container">
                            <div class="max-w-190 mb-12">
                                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3d4f41] mb-2">What We Offer</p>
                                <h2 class="xl:text-5xl lg:text-4xl sm:text-3xxl text-3xl font-semibold headline mb-3">Safari Packages &amp; Travel Experiences</h2>
                                <p class="text-base sm:text-lg text-bodycolor">From solo travelers and honeymooners to families, student groups, and private parties, our journeys are tailored around how you want to travel.</p>
                            </div>
                            <div class="grid grid-cols-12 gap-6">
                                <div class="lg:col-span-3 md:col-span-6 col-span-12">
                                    <div class="p-6 rounded-2xl bg-white border border-[#E6E0D4] h-full">
                                        <span class="inline-block text-xs font-semibold uppercase tracking-wider text-[#163020] bg-[#C8F31D]/35 px-3 py-1 rounded-full mb-4">01 &middot; Core Safaris</span>
                                        <h3 class="text-xl font-semibold text-[#163020] mb-2.5">Kenya Wildlife Circuits</h3>
                                        <p class="text-sm sm:text-base text-bodycolor leading-relaxed">Curated safaris through Kenya's renowned national parks and reserves, including Mount Kenya climbs and Kenyan coastal stays.</p>
                                    </div>
                                </div>
                                <div class="lg:col-span-3 md:col-span-6 col-span-12">
                                    <div class="p-6 rounded-2xl bg-white border border-[#E6E0D4] h-full">
                                        <span class="inline-block text-xs font-semibold uppercase tracking-wider text-[#163020] bg-[#C8F31D]/35 px-3 py-1 rounded-full mb-4">02 &middot; Extensions</span>
                                        <h3 class="text-xl font-semibold text-[#163020] mb-2.5">East Africa &amp; Beyond</h3>
                                        <p class="text-sm sm:text-base text-bodycolor leading-relaxed">Cross-border itineraries to Tanzania, gorilla tracking in Uganda and Rwanda, plus extensions to Egypt and Southern Africa.</p>
                                    </div>
                                </div>
                                <div class="lg:col-span-3 md:col-span-6 col-span-12">
                                    <div class="p-6 rounded-2xl bg-white border border-[#E6E0D4] h-full">
                                        <span class="inline-block text-xs font-semibold uppercase tracking-wider text-[#163020] bg-[#C8F31D]/35 px-3 py-1 rounded-full mb-4">03 &middot; Stays</span>
                                        <h3 class="text-xl font-semibold text-[#163020] mb-2.5">Lodges &amp; Tented Camps</h3>
                                        <p class="text-sm sm:text-base text-bodycolor leading-relaxed">Accommodation matched to your trip style—ranging from comfortable safari lodges and luxury tented camps to fly-camping safaris.</p>
                                    </div>
                                </div>
                                <div class="lg:col-span-3 md:col-span-6 col-span-12">
                                    <div class="p-6 rounded-2xl bg-white border border-[#E6E0D4] h-full">
                                        <span class="inline-block text-xs font-semibold uppercase tracking-wider text-[#163020] bg-[#C8F31D]/35 px-3 py-1 rounded-full mb-4">04 &middot; Activities</span>
                                        <h3 class="text-xl font-semibold text-[#163020] mb-2.5">Tailored Experiences</h3>
                                        <p class="text-sm sm:text-base text-bodycolor leading-relaxed">Optional add-ons including cultural tours, scenic flights, hot-air balloon safaris, walking safaris, field talks, and bush picnics.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- 3. Why Travel With Terebinth -->
                    <section class="md:py-24 py-16 bg-white">
                        <div class="container">
                            <div class="grid grid-cols-12 gap-8 lg:gap-12 items-center">
                                <div class="lg:col-span-5 col-span-12">
                                    <div class="rounded-2xl overflow-hidden h-80 sm:h-115 shadow-1">
                                        <img <?= pagePhotoAttributes('assets/images/WhatsApp%20Image%202026-10-25%20at%2010.11.56.jpeg', 'auto, (min-width: 992px) 35vw, 70vw'); ?> alt="4x4 safari expedition across the East African plains" loading="lazy" decoding="async" class="size-full object-cover">
                                    </div>
                                </div>
                                <div class="lg:col-span-7 col-span-12">
                                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#3d4f41] mb-2">Why Travel With Us</p>
                                    <h2 class="xl:text-5xl lg:text-4xl sm:text-3xxl text-3xl font-semibold headline mb-6">A Safari Paced Around You</h2>
                                    <div class="grid sm:grid-cols-2 gap-6">
                                        <div class="p-5 rounded-xl bg-[#FAF8F4] border border-[#E6E0D4]">
                                            <h3 class="text-lg font-semibold text-[#163020] mb-2">Private 4&times;4 Vehicles</h3>
                                            <p class="text-sm sm:text-base text-bodycolor">Specially equipped 4&times;4 Land Cruisers or Land Rovers with no mixed groups—giving you unhurried wildlife viewing and full flexibility.</p>
                                        </div>
                                        <div class="p-5 rounded-xl bg-[#FAF8F4] border border-[#E6E0D4]">
                                            <h3 class="text-lg font-semibold text-[#163020] mb-2">Unlimited Game Drives</h3>
                                            <p class="text-sm sm:text-base text-bodycolor">No mileage restrictions and early-morning sunrise departures with packed bush breakfasts, timed to seasonal wildlife movements.</p>
                                        </div>
                                        <div class="p-5 rounded-xl bg-[#FAF8F4] border border-[#E6E0D4]">
                                            <h3 class="text-lg font-semibold text-[#163020] mb-2">Local Support &amp; Safety</h3>
                                            <p class="text-sm sm:text-base text-bodycolor">Fully escorted and chauffeured from arrival to departure, backed by our Kenya office and pre-/post-safari mechanical checks.</p>
                                        </div>
                                        <div class="p-5 rounded-xl bg-[#FAF8F4] border border-[#E6E0D4]">
                                            <h3 class="text-lg font-semibold text-[#163020] mb-2">Responsible Tourism</h3>
                                            <p class="text-sm sm:text-base text-bodycolor">We work to minimize disruption to wildlife and habitats while supporting local community projects across the regions we visit.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Call to Action -->
                    <section class="py-16 bg-[#163020] text-[#FAF8F4]">
                        <div class="container">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                                <div class="max-w-180">
                                    <h2 class="xl:text-4xl sm:text-3xl text-2xl font-semibold text-white mb-2">Ready to Start Planning Your Safari?</h2>
                                    <p class="text-base text-[#FAF8F4]/85 mb-0">Explore our current safari packages or contact our team directly at <a href="mailto:info@terebinth-safaris.com" class="underline text-[#C8F31D]">info@terebinth-safaris.com</a> or <a href="tel:+254791152713" class="underline text-[#C8F31D]">+254 791 152 713</a>.</p>
                                </div>
                                <div class="flex flex-wrap gap-3 shrink-0">
                                    <a href="tour-packages.php" class="btn btn-primary btn-hover"><span>Browse Safari Packages</span></a>
                                    <a href="contact-us-1.php" class="px-6 py-3 rounded-full border border-[#FAF8F4]/60 text-[#FAF8F4] text-sm font-medium hover:bg-[#FAF8F4] hover:text-[#163020] transition-colors">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </section>
                </main>

                <!-- Footer -->
                <?php require __DIR__ . '/includes/site-footer.php'; ?>
                <!-- Footer End -->
            </div>
        </div>
    </div>

    <button id="scrollProgress" title="Scroll to top"
        class="fixed z-999 right-5 bottom-5 size-10 rounded-full bg-bodybg text-white cursor-pointer opacity-0 pointer-events-none duration-500 flex items-center justify-center shadow-1">
        <span class="icon text-xs relative z-1 text-secondary"><i class="fa-solid fa-chevron-up"></i></span>
        <svg class="absolute top-0 left-0 -rotate-90" width="40" height="40">
            <circle cx="20" cy="20" r="17" stroke="#000" stroke-width="2" fill="none"
                stroke-linecap="round" stroke-dasharray="100.53" stroke-dashoffset="100.53"></circle>
        </svg>
    </button>

    <?php require __DIR__ . '/includes/site-scripts.php'; ?>
