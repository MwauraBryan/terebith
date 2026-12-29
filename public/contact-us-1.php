<?php
require __DIR__ . '/includes/contact-form-setup.php';
require __DIR__ . '/includes/head.php';
?>
<body>
<div class="page-wraper">
    <?php require __DIR__ . '/includes/site-header.php'; ?>
    <div id="smooth-wrapper">
        <div id="smooth-content">
            <main class="page-content contact-page">
                <section class="contact-layout">
                    <div class="container">
                        <header class="contact-intro">
                            <p class="contact-kicker">Contact Terebinth Safaris</p>
                            <h1>Plan Your Safari</h1>
                            <p>Tell us about your travel plans and our safari team will help you explore the options.</p>
                        </header>
                        <div class="contact-columns">
                            <aside class="contact-information" aria-label="Contact information">
                                <img class="contact-photo" data-contact-image <?= pagePhotoAttributes('assets/images/WhatsApp%20Image%202026-11-12%20at%2013.26.17.jpeg', '(min-width: 992px) 50vw, 100vw'); ?> alt="Elephants beneath an acacia tree at sunset">
                                <div class="contact-details">
                                    <h2>Contact details</h2>
                                    <div class="contact-detail">
                                        <span class="contact-detail-icon" aria-hidden="true"><i class="fa-regular fa-envelope"></i></span>
                                        <div><span>Email us</span><a href="mailto:info@terebinth-safaris.com">info@terebinth-safaris.com</a></div>
                                    </div>
                                    <div class="contact-detail">
                                        <span class="contact-detail-icon" aria-hidden="true"><i class="fa-solid fa-phone"></i></span>
                                        <div><span>Call us</span><a href="tel:+254791152713">+254 791 152 713</a></div>
                                    </div>
                                </div>
                            </aside>
                            <section class="contact-card" aria-labelledby="contact-form-heading">
                                <h2 id="contact-form-heading">Send us a message</h2>
                                <p class="contact-form-intro">Add as much detail as you like. Fields marked * are required.</p>
                                <form class="dz-form dzForm contact-form" data-contact-form method="POST" action="forms/contact.php">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($contactFormToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                                    <div class="dzFormMsg" role="status" aria-live="polite"></div>
                                    <div class="absolute -left-[10000px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
                                        <label for="website">Leave this field empty</label>
                                        <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                                    </div>
                                    <div class="contact-fields">
                                        <div class="contact-field">
                                            <label for="fullname">Full name*</label>
                                            <input required type="text" name="name" id="fullname" maxlength="120" autocomplete="name" placeholder="Your full name">
                                        </div>
                                        <div class="contact-field">
                                            <label for="emailaddress">Email address*</label>
                                            <input required type="email" name="email" id="emailaddress" maxlength="254" autocomplete="email" placeholder="you@example.com">
                                        </div>
                                        <div class="contact-field">
                                            <label for="Phone">Phone (optional)</label>
                                            <input type="tel" name="phone" id="Phone" maxlength="40" autocomplete="tel" placeholder="+254">
                                        </div>
                                        <div class="contact-field">
                                            <label for="Subject">Subject*</label>
                                            <input required type="text" name="subject" id="Subject" maxlength="120" placeholder="Safari inquiry">
                                        </div>
                                        <div class="contact-field">
                                            <label for="travel-month">Preferred travel month (optional)</label>
                                            <input type="month" name="travel_month" id="travel-month">
                                        </div>
                                        <div class="contact-field">
                                            <label for="group-size">Group size (optional)</label>
                                            <input type="number" name="group_size" id="group-size" min="1" max="999" placeholder="Number of travelers">
                                        </div>
                                        <div class="contact-field contact-field-wide">
                                            <label for="message">Message*</label>
                                            <textarea required maxlength="5000" name="message" id="message" rows="5" placeholder="Tell us about your destinations, dates or questions"></textarea>
                                        </div>
                                        <?php if ($contactRecaptchaEnabled): ?>
                                            <div class="contact-field-wide input-recaptcha">
                                                <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($contactRecaptchaSiteKey, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"></div>
                                            </div>
                                        <?php endif; ?>
                                        <div class="contact-field-wide">
                                            <button name="submit" type="submit" value="Submit" class="btn btn-primary btn-hover"><span>Send Inquiry</span></button>
                                        </div>
                                    </div>
                                </form>
                            </section>
                        </div>
                    </div>
                </section>
                <script>
                (() => {
                    const image = document.querySelector('[data-contact-image]');
                    const form = document.querySelector('[data-contact-form]');
                    if (!image || !form) return;
                    const resizeImage = () => {
                        image.style.setProperty('--contact-image-height', (form.offsetHeight * 0.75) + 'px');
                    };
                    resizeImage();
                    if ('ResizeObserver' in window) new ResizeObserver(resizeImage).observe(form);
                    else window.addEventListener('resize', resizeImage);
                })();
                </script>
            </main>
            <?php require __DIR__ . '/includes/site-footer.php'; ?>
        </div>
    </div>
</div>
<button id="scrollProgress" title="Scroll to top"
    class="fixed z-999 right-5 bottom-5 size-10 rounded-full bg-bodybg text-white cursor-pointer opacity-0 pointer-events-none duration-500 flex items-center justify-center shadow-1">
    <span class="icon text-xs relative z-1 text-secondary"><i class="fa-solid fa-chevron-up"></i></span>
    <svg class="absolute top-0 left-0 -rotate-90" width="40" height="40" aria-hidden="true">
        <circle cx="20" cy="20" r="16" stroke="#000" stroke-width="2" fill="none" stroke-linecap="round" stroke-dasharray="100.53" stroke-dashoffset="100.53"></circle>
    </svg>
</button>
<?php require __DIR__ . '/includes/site-scripts-contact-us-1.php'; ?>
