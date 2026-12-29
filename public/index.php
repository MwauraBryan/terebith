<?php
require_once __DIR__ . '/includes/tour-catalog.php';
$homeTours = array_column(loadTourCatalog(), null, 'slug');
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<main class="page-content">
                    <div class="home-hero relative z-1 overflow-hidden 2xxl:h-250 xl:h-230 lg:h-162.5 sm:h-150 h-130 after:absolute after:inset-0 md:after:bg-gradient-to-b after:bg-gradient-to-t after:from-black/70 after:to-transparent">
                        <div class="relative z-1 h-full">
                            <div class="h-full xl:pt-0 lg:pt-7.5 sm:pt-37.75 pt-40">
                                <div class="row items-end h-full">
                                    <div class="md:w-2/3 w-full">
                                        <div class="home-hero-content relative z-1 xl:p-20 lg:p-15 md:py-12.5 py-6 md:px-5 px-5 sm:pe-20">
                                            <h1 class="3xl:text-15xl 2xxl:text-12xl xl:text-10xl md:text-8xl sm:text-6xl text-4xxl font-bold mb-2.5 text-white leading-none! uppercase wow fadeInUp" data-wow-delay="0.2s" data-wow duration="0.8s">Kenya &amp; East Africa Safaris</h1>
                                            <div class="home-hero-actions">
                                                <p>Safari Dreams, Wild Realities. Explore tailor-made journeys with local guides.</p>
                                                <div class="home-hero-buttons">
                                                    <a href="tour-packages.php" class="btn btn-primary btn-hover"><span>Explore Safaris</span></a>
                                                    <a href="contact-us-1.php" class="home-hero-outline"><span>Plan Your Safari</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <img src="assets/images/home-hero-960.jpg"
                             srcset="assets/images/home-hero-640.jpg 640w, assets/images/home-hero-960.jpg 960w, assets/images/home-hero-1024.jpg 1024w, assets/images/home-hero-1200.jpg 1200w, assets/images/home-hero-1280.jpg 1280w, assets/images/Home_image.jpeg 1536w"
                             sizes="100vw" alt="Safari traveler overlooking the East African savanna" width="1536" height="1024"
                             class="absolute inset-0 w-full h-full object-cover max-sm:object-[70%]" loading="eager" fetchpriority="high" decoding="async">
                        <div class="absolute right-7.5 bottom-20 flex flex-col gap-2.5 items-center z-1 max-sm:hidden">
                            <span class="block text-white text-2sm font-medium uppercase [writing-mode:tb]">Scroll Down</span>
                            <button type="button" aria-label="Scroll to next section" class="scroll-down-arrow size-12 flex items-center justify-center rounded-full bg-white text-black cursor-pointer" data-scroll-target="#nextSection">
                                <svg width="14" height="23" viewBox="0 0 14 23" fill="none">
                                    <path d="M6.83 0.75V21.32" stroke="black" stroke-width="1.5" stroke-linecap="round"/>
                                    <path d="M12.67 15.49L6.83 21.33L1 15.49" stroke="black" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    

                    <section id="nextSection" class="relative md:py-20 py-15 before:absolute before:top-0 before:right-[21%] before:bg-[#EEEEEE] before:w-[22.35%] before:h-full before:-z-1 max-lg:before:hidden
after:absolute after:-bottom-47.5 lg:after:-left-72.5 after:left-0 after:size-full after:bg-no-repeat after:bg-bottom-left after:bg-[url(../images/background/bg1.png)] after:-z-1">
                        <div class="container">
                            <div class="row">
                                <div class="lg:w-1/2 w-full">
                                    <div class="lg:pt-20 relative mb-10">
                                        <div class="sm:mb-10 mb-5">
                                            <span class="block lg:text-3xl sm:text-2xl text-xl leading-none font-semibold font-title text-primary uppercase mb-2.5">Time To Travel </span>
                                            <h2 class="2xxl:text-10xl lg:text-8xl md:text-5xxl sm:text-4xl text-3xxl uppercase max-w-100">explore with us</h2>
                                        </div>
                                        <div class="sm:mb-10 mb-7.5">
                                            <span class="xl:text-xl sm:text-lg text-sm font-semibold font-title text-secondary/70 uppercase block mb-2.5">What We Arrange</span>
                                            <ul class="flex flex-wrap text-secondary grid-2 font-medium mb-7.5">
                                                <li class="w-1/2 relative p-1.25 ps-9.5 xl:text-xl text-sm font-normal before:absolute before:left-0 before:bg-no-repeat before:size-7 before:bg-check before:top-1">Custom Safari Itineraries</li>
                                                <li class="w-1/2 relative p-1.25 ps-9.5 xl:text-xl text-sm font-normal before:absolute before:left-0 before:bg-no-repeat before:size-7 before:bg-check before:top-1">4&times;4 Safari Transport</li>
                                                <li class="w-1/2 relative p-1.25 ps-9.5 xl:text-xl text-sm font-normal before:absolute before:left-0 before:bg-no-repeat before:size-7 before:bg-check before:top-1">Lodges &amp; Tented Camps</li>
                                                <li class="w-1/2 relative p-1.25 ps-9.5 xl:text-xl text-sm font-normal before:absolute before:left-0 before:bg-no-repeat before:size-7 before:bg-check before:top-1">Experienced Safari Guides</li>
                                                <li class="w-1/2 relative p-1.25 ps-9.5 xl:text-xl text-sm font-normal before:absolute before:left-0 before:bg-no-repeat before:size-7 before:bg-check before:top-1">Airport Transfers</li>
                                                <li class="w-1/2 relative p-1.25 ps-9.5 xl:text-xl text-sm font-normal before:absolute before:left-0 before:bg-no-repeat before:size-7 before:bg-check before:top-1">Multi-Country Planning</li>
                                            </ul>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-5 sm:gap-7.5">
                                            <a href="contact-us-1.php" class="btn btn-primary btn-hover">
                                                <span>Contact Us</span>
                                            </a>
                                            <a href="tour-packages.php" class="btn btn-outline-secondary btn-hover">
                                                <span>Browse Safaris</span>
                                            </a>
                                            <div class="inline-flex items-center gap-3.75">
                                                <div class="widget-media text-primary">
                                                    <svg class="animate-dzRing" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_2517_6201)">
                                                        <path d="M1.09214 16.968C0.385482 15.0592 -0.126239 13.1098 0.0280892 11.0386C0.12556 9.76331 0.60479 8.67489 1.53888 7.78141C2.5542 6.82295 3.51266 5.81575 4.51174 4.84104C5.81135 3.55768 7.44398 3.5658 8.74359 4.84104C9.54772 5.62893 10.3437 6.43306 11.1397 7.2372C11.9114 8.00884 12.6911 8.78048 13.4628 9.56025C14.8193 10.933 14.8274 12.5331 13.4709 13.8977C12.4962 14.8724 11.5296 15.8552 10.5387 16.8137C10.2788 17.0655 10.2544 17.2767 10.3925 17.5935C11.0423 19.153 11.9845 20.5419 13.0404 21.8415C15.1685 24.457 17.5728 26.7801 20.4401 28.5751C21.0574 28.9569 21.7316 29.2412 22.3732 29.5905C22.7063 29.7692 22.9256 29.7123 23.1936 29.4361C24.1602 28.4371 25.1511 27.4542 26.1421 26.4714C27.4417 25.188 29.0662 25.1799 30.3658 26.4714C31.9578 28.0472 33.5417 29.6311 35.1175 31.2231C36.4415 32.5552 36.4334 34.1878 35.1013 35.528C34.1997 36.4378 33.2493 37.2988 32.4046 38.2491C31.17 39.6299 29.6104 40.0848 27.8397 39.9873C25.2567 39.8492 22.8768 38.9883 20.5781 37.8755C15.4772 35.3981 11.1235 31.9622 7.47647 27.6248C4.77978 24.4083 2.5542 20.9156 1.09214 16.968ZM39.9992 19.8759C39.9992 8.91856 31.0806 0 20.1233 0V3.78511C28.9931 3.78511 36.2141 11.0061 36.2141 19.8759H39.9992ZM29.115 19.8759H32.9001C32.9001 12.8336 27.1655 7.09911 20.1233 7.09911V10.8842C22.5276 10.8842 24.7856 11.8183 26.4832 13.5159C28.1809 15.2135 29.115 17.4716 29.115 19.8759Z" fill="#C8F31D"/>
                                                        </g>
                                                        <defs>
                                                        <clipPath id="clip0_2517_6201">
                                                        <rect width="40" height="40" fill="white"/>
                                                        </clipPath>
                                                        </defs>
                                                    </svg>
                                                </div>
                                                <div class="widget-content">
                                                    <a href="tel:+254791152713" class="sm:text-2xl text-base font-title font-semibold text-secondary">+254 791 152 713</a>
                                                    <span class="text-sm font-semibold uppercase block">Call Now</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="lg:w-1/2 w-full">
                                    <div class="relative max-2xl:flex max-2xl:flex-col max-2xl:gap-5">
                                        <div class="flex items-center justify-start wow fadeInDown" data-wow-delay="1s">
                                            <div class="-rotate-6 bg-white p-2.5 shadow-1 w-full max-w-md aspect-[4/3] overflow-hidden">
                                                <img <?= pagePhotoAttributes('assets/images/WhatsApp%20Image%202026-11-12%20at%2013.26.16%20(3).jpeg', 'auto, (min-width: 992px) 440px, 100vw'); ?> alt="Sunset view from an airplane" class="size-full object-cover" loading="lazy" decoding="async">
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-end sm:-mt-10 wow fadeInRight" data-wow-delay="1s">
                                            <div class="rotate-2 bg-white p-2.5 shadow-1 w-full max-w-md aspect-[4/3] overflow-hidden">
                                                <img <?= pagePhotoAttributes('assets/images/WhatsApp%20Image%202026-11-12%20at%2013.26.15.jpeg', 'auto, (min-width: 992px) 440px, 100vw'); ?> alt="Drummers performing traditional music" class="size-full object-cover" loading="lazy" decoding="async">
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-start sm:-mt-10 relative">
                                            <div class="rotate-6 bg-white p-2.5 shadow-1 w-full max-w-md aspect-[4/3] overflow-hidden">
                                                <img <?= pagePhotoAttributes('assets/images/WhatsApp%20Image%202026-11-12%20at%2013.26.16%20(4).jpeg', 'auto, (min-width: 992px) 440px, 100vw'); ?> alt="Traditional cooking over an open fire" class="size-full object-cover wow fadeInUp" data-wow-delay="1s" loading="lazy" decoding="async">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="destination-section home-destinations lg:py-37.5 sm:py-25 py-18 relative overflow-hidden">
    <?php $destinations = array(
        array('name' => 'Maasai Mara National Reserve', 'region' => 'Kenya, East Africa', 'image' => 'assets/images/WhatsApp%20Image%202026-11-12%20at%2013.26.16.jpeg', 'slug' => 'maasai-mara-private-safari'),
        array('name' => 'Serengeti National Park', 'region' => 'Tanzania, East Africa', 'image' => 'assets/images/serengeti1.jpg', 'slug' => 'maasai-mara-serengeti-migration'),
        array('name' => 'Lake Nakuru National Park', 'region' => 'Kenya, East Africa', 'image' => 'assets/images/lake_nakuru.jpg', 'slug' => 'kenya-tanzania-budget-safari'),
        array('name' => 'Zanzibar', 'region' => 'Tanzania, East Africa', 'image' => 'assets/images/stone_town.jpg', 'slug' => 'zanzibar-island-escape')
    ); ?>
    <div class="destination-bg bg-1 is-active" style="background-image: url('<?= tourEscape($destinations[0]['image']); ?>')" aria-hidden="true"></div>
    <div class="destination-bg bg-2" aria-hidden="true"></div>
    <div class="container relative z-1">
        <h2 class="2xxl:text-10xl lg:text-8xl md:text-5xxl sm:text-4xl text-3xxl uppercase text-white xl:mb-10 sm:mb-5 mb-2.5">Destinations</h2>
        <div class="row">
            <div class="xl:w-1/3 w-full">
                <div class="home-destination-intro">
                    <p>Explore East Africa’s wildlife reserves, national parks and coastal escapes.</p>
                    <a href="tour-packages.php" class="btn btn-primary btn-hover light"><span>Explore All Safaris</span></a>
                </div>
            </div>
            <div class="xl:w-2/3 w-full">
                <div class="home-destination-grid">
                    <?php foreach ($destinations as $index => $destination): ?>
                    <a class="destination-card home-destination-card<?= $index === 0 ? ' active' : ''; ?>" data-img="<?= tourEscape($destination['image']); ?>" href="trip-details.php?slug=<?= rawurlencode($destination['slug']); ?>" aria-label="View safari itinerary for <?= tourEscape($destination['name']); ?>">
                        <?php if ($index === 0): ?>
                            <img <?= pagePhotoAttributes($destination['image'], 'auto, (min-width: 768px) 30vw, 100vw'); ?> alt="" loading="lazy" decoding="async">
                        <?php else: ?>
                            <?php $destinationImage = tourCardImageSources(['image' => $destination['image'], 'slug' => '']); ?>
                            <img src="<?= tourEscape($destinationImage['src']); ?>" srcset="<?= tourEscape($destinationImage['srcset']); ?>"
                                 sizes="auto, (min-width: 768px) 30vw, 100vw" width="640" height="426" alt="" loading="lazy" decoding="async">
                        <?php endif; ?>
                        <div class="home-destination-caption">
                            <div><h3><?= tourEscape($destination['name']); ?></h3><span><?= tourEscape($destination['region']); ?></span></div>
                            <span class="home-destination-arrow" aria-hidden="true">→</span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

                    <section class="home-featured lg:pt-40 lg:pb-45 sm:py-25 py-18 overflow-hidden">
    <div class="container-left relative z-1">
        <div class="lg:mb-10 sm:mb-5 mb-2.5">
            <h2 class="2xxl:text-10xl lg:text-8xl md:text-5xxl sm:text-4xl text-3xxl uppercase font-medium headline">Featured Safaris</h2>
        </div>
        <div class="row">
            <div class="lg:w-[27%] w-full">
                <div class="mb-10">
                    <p class="xl:text-xl sm:text-lg text-sm lg:mb-10 sm:mb-5 mb-2.5">Discover handpicked East African journeys. Contact us to confirm dates and availability.</p>
                    <a href="tour-packages.php" class="btn btn-primary btn-hover"><span>View All Safaris</span></a>
                </div>
            </div>
            <div class="lg:w-[73%] w-full">
                <div class="swiper tour-swiper">
                    <div class="swiper-wrapper">
                        <?php foreach (array('maasai-mara-private-safari', 'maasai-mara-serengeti-migration', 'tanzania-photographic-safari', 'chimpanzee-gorilla-safari', 'zanzibar-island-escape', 'kenya-tanzania-budget-safari') as $slug): $tour = $homeTours[$slug]; $cardImage = tourPortraitCardSources($tour); ?>
                        <div class="swiper-slide">
                            <div class="relative tour-card">
                                <div class="relative aspect-[4/5] w-full overflow-hidden rounded-xxl before:absolute before:inset-0 before:z-1 before:bg-linear-to-b before:from-transparent before:to-black/80">
                                    <img src="<?= tourEscape($cardImage['src']); ?>" srcset="<?= tourEscape($cardImage['srcset']); ?>"
                                         sizes="auto, (min-width: 992px) 30vw, 70vw" width="320" height="400" alt="" loading="lazy" decoding="async" class="size-full object-cover">
                                </div>
                                <div class="home-featured-caption">
                                    <h3><?= tourEscape($tour['title']); ?></h3>
                                    <p><?= tourEscape($tour['duration']); ?> · <?= tourEscape($tour['destination']); ?></p>
                                    <p class="home-featured-price"><?= tourEscape(tourPriceLabel($tour)); ?></p>
                                    <a href="trip-details.php?slug=<?= rawurlencode($slug); ?>">View Itinerary <span aria-hidden="true">→</span></a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="home-carousel-controls">
                    <button type="button" class="home-carousel-prev" aria-label="Previous featured safari">←</button>
                    <button type="button" class="home-carousel-next" aria-label="Next featured safari">→</button>
                </div>
            </div>
        </div>
    </div>
</section>

                    <section class="2xl:py-40 lg:py-30 sm:py-25 py-18 bg-light relative z-1 overflow-hidden">
    <div class="container">
        <h2 class="2xxl:text-10xl lg:text-8xl md:text-5xxl sm:text-4xl text-3xxl uppercase lg:mb-7.5 headline">Popular Packages</h2>
        <div class="home-packages">
            <?php foreach (array('maasai-mara-serengeti-safari', 'maasai-mara-lake-naivasha', 'tanzania-photographic-safari', 'zanzibar-island-escape') as $slug): $tour = $homeTours[$slug]; $cardImage = tourCardImageSources($tour); ?>
            <article class="home-package">
                <a href="trip-details.php?slug=<?= rawurlencode($slug); ?>" class="home-package-image" aria-label="View <?= tourEscape($tour['title']); ?>">
                    <img src="<?= tourEscape($cardImage['src']); ?>" srcset="<?= tourEscape($cardImage['srcset']); ?>"
                         sizes="auto, (min-width: 768px) 20vw, 40vw" width="480" height="384" alt="" loading="lazy" decoding="async">
                </a>
                <div class="home-package-body">
                    <p class="home-package-meta"><?= tourEscape($tour['destination']); ?> · <?= tourEscape($tour['duration']); ?></p>
                    <h3><a href="trip-details.php?slug=<?= rawurlencode($slug); ?>" class="link-hover"><?= tourEscape($tour['title']); ?></a></h3>
                    <p><?= tourEscape(tourPriceLabel($tour)); ?></p>
                    <a href="trip-details.php?slug=<?= rawurlencode($slug); ?>" class="home-package-link">View Itinerary <span aria-hidden="true">→</span></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <a href="tour-packages.php" class="btn btn-primary btn-hover mt-5"><span>View All Packages</span></a>
    </div>
</section>

                    <section class="2xl:py-40 lg:py-30 sm:py-25 py-18 relative z-1">
    <div class="container">
        <div class="xl:mb-10 sm:mb-5 mb-2.5">
          <h2 class="2xxl:text-10xl lg:text-8xl md:text-5xxl sm:text-4xl text-3xxl uppercase headline">Enjoy Your Holiday</h2>
      </div>
        <div class="row">
          <div class="xl:w-1/3 w-full">
                  <div class="mb-10 relative after:absolute after:top-full after:right-[20%] after:w-px xl:after:h-100 after:h-60 after:bg-black/50 max-xl:after:hidden">
                  <p class="xl:text-xl sm:text-lg text-sm font-normal lg:mb-10 sm:mb-5 mb-2.5 sm:pe-7.5">Enjoy your holiday with unforgettable moments, scenic views, local flavors, and carefree, joyful travel experiences.</p>
              </div>
          </div>
          <div class="xl:w-2/3 w-full">
              <div class="row">
                  <div class="lg:w-2/5 md:w-1/2 w-full mb-5">
                    <div class="p-5 rounded-2lg bg-[#F2EFEA]">
                        <div class="relative overflow-hidden rounded-2lg">
                            <img <?= pagePhotoAttributes('assets/images/restaurant.jpg', 'auto, (min-width: 992px) 300px, 100vw'); ?> alt="Local dining and restaurants" class="size-full object-cover" loading="lazy" decoding="async">
                        </div>
                        <div class="pb-2.5 pt-4 px-7.5 text-center">
                            <h3 class="text-2xl font-medium mb-2.5 uppercase">Restaurants</h3>
                            <p class="text-base">Savor local flavors at top-rated spots.</p>
                        </div>
                    </div>
                  </div>
                  <div class="lg:w-2/5 md:w-1/2 w-full mb-5">
                    <div class="p-5 rounded-2lg bg-[#F2EFEA]">
                        <div class="relative overflow-hidden rounded-2lg">
                            <img src="assets/images/sights-to-see.webp" width="1920" height="1278" alt="Sightseeing and iconic landmarks" class="size-full object-cover" loading="lazy" decoding="async">
                        </div>
                        <div class="pb-2.5 pt-4 px-7.5 text-center">
                            <h3 class="text-2xl font-medium mb-2.5 uppercase">Sightseeing</h3>
                            <p class="text-base">Explore iconic sights and hidden gems.</p>
                        </div>
                    </div>
                  </div>
              </div>
              <div class="row justify-end">
                  <div class="lg:w-2/5 md:w-1/2 w-full mb-5">
                    <div class="p-5 rounded-2lg bg-[#F2EFEA]">
                        <div class="relative overflow-hidden rounded-2lg">
                            <img <?= pagePhotoAttributes('assets/images/lodge.jpg', 'auto, (min-width: 992px) 300px, 100vw'); ?> alt="Safari lodges and places to stay" class="size-full object-cover" loading="lazy" decoding="async">
                        </div>
                        <div class="pb-2.5 pt-4 px-7.5 text-center">
                            <h3 class="text-2xl font-medium mb-2.5 uppercase">Where to Stay</h3>
                            <p class="text-base">Find comfort in top-rated stays.</p>
                        </div>
                    </div>
                  </div>
                  <div class="lg:w-2/5 md:w-1/2 w-full mb-5">
                    <div class="p-5 rounded-2lg bg-[#F2EFEA]">
                        <div class="relative overflow-hidden rounded-2lg">
                            <img <?= pagePhotoAttributes('assets/images/maasai_market.jpg', 'auto, (min-width: 992px) 300px, 100vw'); ?> alt="Local shops and boutiques" class="size-full object-cover" loading="lazy" decoding="async">
                        </div>
                        <div class="pb-2.5 pt-4 px-7.5 text-center">
                            <h3 class="text-2xl font-medium mb-2.5 uppercase">Shops & Boutiques</h3>
                            <p class="text-base">Discover unique finds and local treasures.</p>
                        </div>
                    </div>
                  </div>
              </div>
          </div>
      </div>
    </div>
</section>
                    
                    <section class="2xl:py-40 lg:py-30 sm:py-25 py-18 bg-light relative max-sm:px-4">
    <div class="container">
        <div class="mb-10 max-lg:text-center">
          <h2 class="2xxl:text-10xl lg:text-8xl md:text-5xxl sm:text-4xl text-3xxl uppercase headline">Client Feedback</h2>
        </div>
        <div class="row">
            <div class="swiper testimonial-swiper xl:w-[93%] w-full !px-0 mb-10">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="flex items-center justify-between max-lg:flex-col max-lg:gap-5">
                            <div class="relative overflow-hidden rounded-full md:border-10 border-4 border-white md:min-w-78.75 md:size-78.75 sm:min-w-60 sm:size-60 min-w-40 size-40">
                                <img <?= pagePhotoAttributes('assets/images/portrait1.jpeg', 'auto, (min-width: 768px) 315px, (min-width: 576px) 240px, 160px'); ?> alt="Client testimonial portrait" class="size-full object-cover" loading="lazy" decoding="async">
                            </div>
                            <div class="2xl:ps-16.5 2xl:ms-16.5 lg:ps-10 lg:ms-10 lg:pe-20 max-lg:px-5 max-lg:text-center relative before:absolute before:inset-y-0 before:left-0 before:w-px before:h-full before:bg-black/30 lg:before:block before:hidden">
                                <div class="sm:mb-7.5 mb-4 max-lg:text-center">
                                    <svg class="inline-block" width="66" height="50" viewBox="0 0 66 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.93259 45.9559C2.22472 41.9118 1.5891e-06 37.5 1.5891e-06 30.1471C1.5891e-06 17.2794 9.26966 5.88235 22.2472 -1.85125e-07L25.5843 4.77941C13.3483 11.3971 10.7528 19.8529 10.0112 25.3676C11.8652 24.2647 14.4607 23.8971 17.0562 24.2647C23.7303 25 28.9213 30.1471 28.9213 37.1324C28.9213 40.4412 27.4382 43.75 25.2135 46.3235C22.618 48.8971 19.6517 50 15.9438 50C11.8652 50 8.15731 48.1618 5.93259 45.9559ZM43.0112 45.9559C39.3034 41.9118 37.0787 37.5 37.0787 30.1471C37.0787 17.2794 46.3483 5.88235 59.3258 -1.85125e-07L62.6629 4.77941C50.427 11.3971 47.8315 19.8529 47.0899 25.3676C48.9438 24.2647 51.5393 23.8971 54.1348 24.2647C60.809 25 66 30.5147 66 37.1324C66 40.4412 64.5169 43.75 62.2921 46.3235C59.6966 48.8971 56.7303 50 53.0225 50C48.9438 50 45.236 48.1618 43.0112 45.9559Z" fill="#ACE601"/>
                                    </svg>
                                </div>
                                <p class="2xl:text-2xl md:text-xl sm:text-lg text-base leading-normal font-light text-black/80 mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
                                <div class="">
                                    <h3 class="text-xl font-bold mb-2.5 uppercase">Olivia Mitchell</h3>
                                    <span class="block text-base">Student</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="flex items-center justify-between max-lg:flex-col max-lg:gap-5">
                            <div class="relative overflow-hidden rounded-full md:border-10 border-4 border-white md:min-w-78.75 md:size-78.75 sm:min-w-60 sm:size-60 min-w-40 size-40">
                                <img <?= pagePhotoAttributes('assets/images/portrait2.jpeg', 'auto, (min-width: 768px) 315px, (min-width: 576px) 240px, 160px'); ?> alt="Client testimonial portrait" class="size-full object-cover" loading="lazy" decoding="async">
                            </div>
                            <div class="2xl:ps-16.5 2xl:ms-16.5 lg:ps-10 lg:ms-10 lg:pe-20 max-lg:px-5 max-lg:text-center relative before:absolute before:inset-y-0 before:left-0 before:w-px before:h-full before:bg-black/30 lg:before:block before:hidden">
                                <div class="sm:mb-7.5 mb-4 max-lg:text-center">
                                    <svg class="inline-block" width="66" height="50" viewBox="0 0 66 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.93259 45.9559C2.22472 41.9118 1.5891e-06 37.5 1.5891e-06 30.1471C1.5891e-06 17.2794 9.26966 5.88235 22.2472 -1.85125e-07L25.5843 4.77941C13.3483 11.3971 10.7528 19.8529 10.0112 25.3676C11.8652 24.2647 14.4607 23.8971 17.0562 24.2647C23.7303 25 28.9213 30.1471 28.9213 37.1324C28.9213 40.4412 27.4382 43.75 25.2135 46.3235C22.618 48.8971 19.6517 50 15.9438 50C11.8652 50 8.15731 48.1618 5.93259 45.9559ZM43.0112 45.9559C39.3034 41.9118 37.0787 37.5 37.0787 30.1471C37.0787 17.2794 46.3483 5.88235 59.3258 -1.85125e-07L62.6629 4.77941C50.427 11.3971 47.8315 19.8529 47.0899 25.3676C48.9438 24.2647 51.5393 23.8971 54.1348 24.2647C60.809 25 66 30.5147 66 37.1324C66 40.4412 64.5169 43.75 62.2921 46.3235C59.6966 48.8971 56.7303 50 53.0225 50C48.9438 50 45.236 48.1618 43.0112 45.9559Z" fill="#ACE601"/>
                                    </svg>
                                </div>
                                <p class="2xl:text-2xl md:text-xl sm:text-lg text-base leading-normal font-light text-black/80 mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
                                <div class="">
                                    <h3 class="text-xl font-bold mb-2.5 uppercase">Olivia Mitchell</h3>
                                    <span class="block text-base">Student</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="flex items-center justify-between max-lg:flex-col max-lg:gap-5">
                            <div class="relative overflow-hidden rounded-full md:border-10 border-4 border-white md:min-w-78.75 md:size-78.75 sm:min-w-60 sm:size-60 min-w-40 size-40">
                                <img <?= pagePhotoAttributes('assets/images/portrait3.jpeg', 'auto, (min-width: 768px) 315px, (min-width: 576px) 240px, 160px'); ?> alt="Client testimonial portrait" class="size-full object-cover" loading="lazy" decoding="async">
                            </div>
                            <div class="2xl:ps-16.5 2xl:ms-16.5 lg:ps-10 lg:ms-10 lg:pe-20 max-lg:px-5 max-lg:text-center relative before:absolute before:inset-y-0 before:left-0 before:w-px before:h-full before:bg-black/30 lg:before:block before:hidden">
                                <div class="sm:mb-7.5 mb-4 max-lg:text-center">
                                    <svg class="inline-block" width="66" height="50" viewBox="0 0 66 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.93259 45.9559C2.22472 41.9118 1.5891e-06 37.5 1.5891e-06 30.1471C1.5891e-06 17.2794 9.26966 5.88235 22.2472 -1.85125e-07L25.5843 4.77941C13.3483 11.3971 10.7528 19.8529 10.0112 25.3676C11.8652 24.2647 14.4607 23.8971 17.0562 24.2647C23.7303 25 28.9213 30.1471 28.9213 37.1324C28.9213 40.4412 27.4382 43.75 25.2135 46.3235C22.618 48.8971 19.6517 50 15.9438 50C11.8652 50 8.15731 48.1618 5.93259 45.9559ZM43.0112 45.9559C39.3034 41.9118 37.0787 37.5 37.0787 30.1471C37.0787 17.2794 46.3483 5.88235 59.3258 -1.85125e-07L62.6629 4.77941C50.427 11.3971 47.8315 19.8529 47.0899 25.3676C48.9438 24.2647 51.5393 23.8971 54.1348 24.2647C60.809 25 66 30.5147 66 37.1324C66 40.4412 64.5169 43.75 62.2921 46.3235C59.6966 48.8971 56.7303 50 53.0225 50C48.9438 50 45.236 48.1618 43.0112 45.9559Z" fill="#ACE601"/>
                                    </svg>
                                </div>
                                <p class="2xl:text-2xl md:text-xl sm:text-lg text-base leading-normal font-light text-black/80 mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
                                <div class="">
                                    <h3 class="text-xl font-bold mb-2.5 uppercase">Olivia Mitchell</h3>
                                    <span class="block text-base">Student</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="flex items-center justify-between max-lg:flex-col max-lg:gap-5">
                            <div class="relative overflow-hidden rounded-full md:border-10 border-4 border-white md:min-w-78.75 md:size-78.75 sm:min-w-60 sm:size-60 min-w-40 size-40">
                                <img <?= pagePhotoAttributes('assets/images/portrait1.jpeg', 'auto, (min-width: 768px) 315px, (min-width: 576px) 240px, 160px'); ?> alt="Client testimonial portrait" class="size-full object-cover" loading="lazy" decoding="async">
                            </div>
                            <div class="2xl:ps-16.5 2xl:ms-16.5 lg:ps-10 lg:ms-10 lg:pe-20 max-lg:px-5 max-lg:text-center relative before:absolute before:inset-y-0 before:left-0 before:w-px before:h-full before:bg-black/30 lg:before:block before:hidden">
                                <div class="sm:mb-7.5 mb-4 max-lg:text-center">
                                    <svg class="inline-block" width="66" height="50" viewBox="0 0 66 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.93259 45.9559C2.22472 41.9118 1.5891e-06 37.5 1.5891e-06 30.1471C1.5891e-06 17.2794 9.26966 5.88235 22.2472 -1.85125e-07L25.5843 4.77941C13.3483 11.3971 10.7528 19.8529 10.0112 25.3676C11.8652 24.2647 14.4607 23.8971 17.0562 24.2647C23.7303 25 28.9213 30.1471 28.9213 37.1324C28.9213 40.4412 27.4382 43.75 25.2135 46.3235C22.618 48.8971 19.6517 50 15.9438 50C11.8652 50 8.15731 48.1618 5.93259 45.9559ZM43.0112 45.9559C39.3034 41.9118 37.0787 37.5 37.0787 30.1471C37.0787 17.2794 46.3483 5.88235 59.3258 -1.85125e-07L62.6629 4.77941C50.427 11.3971 47.8315 19.8529 47.0899 25.3676C48.9438 24.2647 51.5393 23.8971 54.1348 24.2647C60.809 25 66 30.5147 66 37.1324C66 40.4412 64.5169 43.75 62.2921 46.3235C59.6966 48.8971 56.7303 50 53.0225 50C48.9438 50 45.236 48.1618 43.0112 45.9559Z" fill="#ACE601"/>
                                    </svg>
                                </div>
                                <p class="2xl:text-2xl md:text-xl sm:text-lg text-base leading-normal font-light text-black/80 mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
                                <div class="">
                                    <h3 class="text-xl font-bold mb-2.5 uppercase">Olivia Mitchell</h3>
                                    <span class="block text-base">Student</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="flex items-center justify-between max-lg:flex-col max-lg:gap-5">
                            <div class="relative overflow-hidden rounded-full md:border-10 border-4 border-white md:min-w-78.75 md:size-78.75 sm:min-w-60 sm:size-60 min-w-40 size-40">
                                <img <?= pagePhotoAttributes('assets/images/portrait2.jpeg', 'auto, (min-width: 768px) 315px, (min-width: 576px) 240px, 160px'); ?> alt="Client testimonial portrait" class="size-full object-cover" loading="lazy" decoding="async">
                            </div>
                            <div class="2xl:ps-16.5 2xl:ms-16.5 lg:ps-10 lg:ms-10 lg:pe-20 max-lg:px-5 max-lg:text-center relative before:absolute before:inset-y-0 before:left-0 before:w-px before:h-full before:bg-black/30 lg:before:block before:hidden">
                                <div class="sm:mb-7.5 mb-4 max-lg:text-center">
                                    <svg class="inline-block" width="66" height="50" viewBox="0 0 66 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.93259 45.9559C2.22472 41.9118 1.5891e-06 37.5 1.5891e-06 30.1471C1.5891e-06 17.2794 9.26966 5.88235 22.2472 -1.85125e-07L25.5843 4.77941C13.3483 11.3971 10.7528 19.8529 10.0112 25.3676C11.8652 24.2647 14.4607 23.8971 17.0562 24.2647C23.7303 25 28.9213 30.1471 28.9213 37.1324C28.9213 40.4412 27.4382 43.75 25.2135 46.3235C22.618 48.8971 19.6517 50 15.9438 50C11.8652 50 8.15731 48.1618 5.93259 45.9559ZM43.0112 45.9559C39.3034 41.9118 37.0787 37.5 37.0787 30.1471C37.0787 17.2794 46.3483 5.88235 59.3258 -1.85125e-07L62.6629 4.77941C50.427 11.3971 47.8315 19.8529 47.0899 25.3676C48.9438 24.2647 51.5393 23.8971 54.1348 24.2647C60.809 25 66 30.5147 66 37.1324C66 40.4412 64.5169 43.75 62.2921 46.3235C59.6966 48.8971 56.7303 50 53.0225 50C48.9438 50 45.236 48.1618 43.0112 45.9559Z" fill="#ACE601"/>
                                    </svg>
                                </div>
                                <p class="2xl:text-2xl md:text-xl sm:text-lg text-base leading-normal font-light text-black/80 mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
                                <div class="">
                                    <h3 class="text-xl font-bold mb-2.5 uppercase">Olivia Mitchell</h3>
                                    <span class="block text-base">Student</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="flex items-center justify-between max-lg:flex-col max-lg:gap-5">
                            <div class="relative overflow-hidden rounded-full md:border-10 border-4 border-white md:min-w-78.75 md:size-78.75 sm:min-w-60 sm:size-60 min-w-40 size-40">
                                <img <?= pagePhotoAttributes('assets/images/portrait3.jpeg', 'auto, (min-width: 768px) 315px, (min-width: 576px) 240px, 160px'); ?> alt="Client testimonial portrait" class="size-full object-cover" loading="lazy" decoding="async">
                            </div>
                            <div class="2xl:ps-16.5 2xl:ms-16.5 lg:ps-10 lg:ms-10 lg:pe-20 max-lg:px-5 max-lg:text-center relative before:absolute before:inset-y-0 before:left-0 before:w-px before:h-full before:bg-black/30 lg:before:block before:hidden">
                                <div class="sm:mb-7.5 mb-4 max-lg:text-center">
                                    <svg class="inline-block" width="66" height="50" viewBox="0 0 66 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5.93259 45.9559C2.22472 41.9118 1.5891e-06 37.5 1.5891e-06 30.1471C1.5891e-06 17.2794 9.26966 5.88235 22.2472 -1.85125e-07L25.5843 4.77941C13.3483 11.3971 10.7528 19.8529 10.0112 25.3676C11.8652 24.2647 14.4607 23.8971 17.0562 24.2647C23.7303 25 28.9213 30.1471 28.9213 37.1324C28.9213 40.4412 27.4382 43.75 25.2135 46.3235C22.618 48.8971 19.6517 50 15.9438 50C11.8652 50 8.15731 48.1618 5.93259 45.9559ZM43.0112 45.9559C39.3034 41.9118 37.0787 37.5 37.0787 30.1471C37.0787 17.2794 46.3483 5.88235 59.3258 -1.85125e-07L62.6629 4.77941C50.427 11.3971 47.8315 19.8529 47.0899 25.3676C48.9438 24.2647 51.5393 23.8971 54.1348 24.2647C60.809 25 66 30.5147 66 37.1324C66 40.4412 64.5169 43.75 62.2921 46.3235C59.6966 48.8971 56.7303 50 53.0225 50C48.9438 50 45.236 48.1618 43.0112 45.9559Z" fill="#ACE601"/>
                                    </svg>
                                </div>
                                <p class="2xl:text-2xl md:text-xl sm:text-lg text-base leading-normal font-light text-black/80 mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Sed cursus ante dapibus diam. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero. Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
                                <div class="">
                                    <h3 class="text-xl font-bold mb-2.5 uppercase">Olivia Mitchell</h3>
                                    <span class="block text-base">Student</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div thumbsSlider="" class="swiper testimonial-thumbs xl:w-[7%] w-full bg-white rounded-xxl 2xl:px-4.5! px-2.5! xl:py-6! py-4! xl:h-85.5 max-xl:max-w-125!">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="relative overflow-hidden rounded-full size-15.25 min-w-15.25 border-[3px] border-transparent [.swiper-slide.swiper-slide-thumb-active_&]:border-[#E6E6E6]">
                            <img <?= pagePhotoAttributes('assets/images/portrait1.jpeg', 'auto, (min-width: 768px) 315px, (min-width: 576px) 240px, 160px'); ?> class="size-full object-cover" alt="" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="relative overflow-hidden rounded-full size-15.25 min-w-15.25 border-[3px] border-transparent [.swiper-slide.swiper-slide-thumb-active_&]:border-[#E6E6E6]">
                            <img <?= pagePhotoAttributes('assets/images/portrait2.jpeg', 'auto, (min-width: 768px) 315px, (min-width: 576px) 240px, 160px'); ?> class="size-full object-cover" alt="" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="relative overflow-hidden rounded-full size-15.25 min-w-15.25 border-[3px] border-transparent [.swiper-slide.swiper-slide-thumb-active_&]:border-[#E6E6E6]">
                            <img <?= pagePhotoAttributes('assets/images/portrait3.jpeg', 'auto, (min-width: 768px) 315px, (min-width: 576px) 240px, 160px'); ?> class="size-full object-cover" alt="" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="relative overflow-hidden rounded-full size-15.25 min-w-15.25 border-[3px] border-transparent [.swiper-slide.swiper-slide-thumb-active_&]:border-[#E6E6E6]">
                            <img <?= pagePhotoAttributes('assets/images/portrait1.jpeg', 'auto, (min-width: 768px) 315px, (min-width: 576px) 240px, 160px'); ?> class="size-full object-cover" alt="" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="relative overflow-hidden rounded-full size-15.25 min-w-15.25 border-[3px] border-transparent [.swiper-slide.swiper-slide-thumb-active_&]:border-[#E6E6E6]">
                            <img <?= pagePhotoAttributes('assets/images/portrait2.jpeg', 'auto, (min-width: 768px) 315px, (min-width: 576px) 240px, 160px'); ?> class="size-full object-cover" alt="" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="relative overflow-hidden rounded-full size-15.25 min-w-15.25 border-[3px] border-transparent [.swiper-slide.swiper-slide-thumb-active_&]:border-[#E6E6E6]">
                            <img <?= pagePhotoAttributes('assets/images/portrait3.jpeg', 'auto, (min-width: 768px) 315px, (min-width: 576px) 240px, 160px'); ?> class="size-full object-cover" alt="" loading="lazy" decoding="async">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

                    <section class="2xl:py-40 lg:py-30 sm:py-25 py-18 relative z-1">
    <div class="container">
        <div class="lg:mb-10 sm:mb-5 mb-2.5">
          <h2 class="2xxl:text-10xl lg:text-8xl md:text-5xxl sm:text-4xl text-3xxl uppercase headline">Latest News</h2>
      </div>
        <div class="row">
          <div class="lg:w-1/3 w-full">
                <div class="mb-10 relative after:absolute after:top-full after:right-[20%] after:w-px xl:after:h-100 after:h-60 after:bg-black/50 max-lg:after:hidden">
                <p class="xl:text-xl sm:text-lg text-sm font-normal lg:mb-10 sm:mb-5 mb-2.5">Exciting upcoming trips to beaches, mountains, cities, and wildlife spots. Adventure, culture, and unforgettable memories await you soon!</p>
                <a href="blog.php" class="btn btn-primary btn-hover">
                    <span>View All</span>
                </a>
            </div>
          </div>
          <div class="lg:w-2/3 w-full">
            <div class="relative z-1 duration-200 md:pb-5 border-b border-black/15 md:flex group mb-5">
                <div class="rounded-xxl xl:w-73.75 md:w-62.5 w-full xl:min-w-73.75 md:min-w-62.5 min-w-full md:h-auto sm:h-62.5 h-50 relative overflow-hidden before:absolute before:top-0 before:-left-[75%] before:z-0 before:block before:w-1/2 before:h-full before:skew-x-[-25deg] before:bg-linear-(--img-hover-gradient) group-hover:before:animate-dzShine">
                    <img <?= pagePhotoAttributes('assets/images/WhatsApp%20Image%202026-10-25%20at%2010.11.33.jpeg', 'auto, (min-width: 992px) 300px, 100vw'); ?> alt="Lion resting in the East African savanna" class="size-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="md:ps-7.5 py-2.5 md:pe-0 relative flex flex-col">
                    <div class="mb-2.5 flex-1">
                    <span class="rounded-2lg text-sm font-normal px-2.5 py-1.25 bg-[#EBEBEB] text-secondary inline-block mb-3">Mountains</span>
                        <h3 class="xl:text-3xl text-xl font-medium mb-2.5 uppercase"><a href="blog.php">Why Booking with a Travel Agency Saves You Time & Money.</a></h3>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                          <img src="assets/images/logo/logo3-160.png" srcset="assets/images/logo/logo3-160.png 160w, assets/images/logo/logo3-240.png 240w" sizes="40px" alt="Terebinth Safaris" class="size-10 rounded-full object-contain bg-white p-1" loading="lazy" decoding="async">
                          <ul class="flex items-center gap-2.5">
                            <li class="text-base text-black/40 ">By <a href="blog.php" class="text-black">Admin</a></li>
                            <li class="text-base text-black/40 ">|  25 Jun 2025</li>
                          </ul>
                        </div>
                        <a href="blog.php" aria-label="Read blog post" class="size-12.5 flex items-center justify-center rounded-full bg-primary">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 17L17 7" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M7 7H17V17" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="relative z-1 duration-200 md:pb-5 border-b border-black/15 md:flex group mb-5">
                <div class="rounded-xxl xl:w-73.75 md:w-62.5 w-full xl:min-w-73.75 md:min-w-62.5 min-w-full md:h-auto sm:h-62.5 h-50 relative overflow-hidden before:absolute before:top-0 before:-left-[75%] before:z-0 before:block before:w-1/2 before:h-full before:skew-x-[-25deg] before:bg-linear-(--img-hover-gradient) group-hover:before:animate-dzShine">
                    <img <?= pagePhotoAttributes('assets/images/WhatsApp%20Image%202026-10-25%20at%2010.12.05.jpeg', 'auto, (min-width: 992px) 300px, 100vw'); ?> alt="Elephant herd walking across the East African savanna" class="size-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="md:ps-7.5 py-2.5 md:pe-0 relative flex flex-col">
                    <div class="mb-2.5 flex-1">
                    <span class="rounded-2lg text-sm font-normal px-2.5 py-1.25 bg-[#EBEBEB] text-secondary inline-block mb-3">Forest</span>
                        <h3 class="xl:text-3xl text-xl font-medium mb-2.5 uppercase"><a href="blog.php">Hidden Gems: Offbeat Locations You Should Explore This Year.</a></h3>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                          <img src="assets/images/logo/logo3-160.png" srcset="assets/images/logo/logo3-160.png 160w, assets/images/logo/logo3-240.png 240w" sizes="40px" alt="Terebinth Safaris" class="size-10 rounded-full object-contain bg-white p-1" loading="lazy" decoding="async">
                          <ul class="flex items-center gap-2.5">
                            <li class="text-base text-black/40 ">By <a href="blog.php" class="text-black">Admin</a></li>
                            <li class="text-base text-black/40 ">|  25 Jun 2025</li>
                          </ul>
                        </div>
                        <a href="blog.php" aria-label="Read blog post" class="size-12.5 flex items-center justify-center rounded-full bg-primary">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 17L17 7" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M7 7H17V17" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="relative z-1 duration-200 md:pb-5 border-b border-black/15 md:flex group mb-5">
                <div class="rounded-xxl xl:w-73.75 md:w-62.5 w-full xl:min-w-73.75 md:min-w-62.5 min-w-full md:h-auto sm:h-62.5 h-50 relative overflow-hidden before:absolute before:top-0 before:-left-[75%] before:z-0 before:block before:w-1/2 before:h-full before:skew-x-[-25deg] before:bg-linear-(--img-hover-gradient) group-hover:before:animate-dzShine">
                    <img <?= pagePhotoAttributes('assets/images/WhatsApp%20Image%202026-11-12%20at%2013.26.16.jpeg', 'auto, (min-width: 992px) 300px, 100vw'); ?> alt="Wildebeest crossing a river on the Maasai Mara and Serengeti plains" class="size-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="md:ps-7.5 py-2.5 md:pe-0 relative flex flex-col">
                    <div class="mb-2.5 flex-1">
                    <span class="rounded-2lg text-sm font-normal px-2.5 py-1.25 bg-[#EBEBEB] text-secondary inline-block mb-3">Desert</span>
                        <h3 class="xl:text-3xl text-xl font-medium mb-2.5 uppercase"><a href="blog.php">Travel Smarter: Essential Tips for Hassle-Free Holidays.</a></h3>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                          <img src="assets/images/logo/logo3-160.png" srcset="assets/images/logo/logo3-160.png 160w, assets/images/logo/logo3-240.png 240w" sizes="40px" alt="Terebinth Safaris" class="size-10 rounded-full object-contain bg-white p-1" loading="lazy" decoding="async">
                          <ul class="flex items-center gap-2.5">
                            <li class="text-base text-black/40 ">By <a href="blog.php" class="text-black">Admin</a></li>
                            <li class="text-base text-black/40 ">|  25 Jun 2025</li>
                          </ul>
                        </div>
                        <a href="blog.php" aria-label="Read blog post" class="size-12.5 flex items-center justify-center rounded-full bg-primary">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 17L17 7" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M7 7H17V17" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
          </div>
      </div>
    </div>
</section>
                </main>
<?php
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>
