<?php require __DIR__ . '/includes/contact-form-setup.php'; ?>
<?php
require __DIR__ . '/includes/head.php';
?>
<body>
<div class="page-wraper">

        <div id="loading-area" class="pxl-loader style-3">
      <div class="loading-dot-spinner">
            <div class="loading-dot"></div>
        </div>
    </div>

    <!-- Header -->
    <?php require __DIR__ . '/includes/site-header.php'; ?>

    <!-- Header END -->

    <div id="smooth-wrapper">
        <div id="smooth-content">
            <main class="page-content">
                <!-- Main Banner -->
                <section class="main-banner overflow-hidden lg:pt-36.25 pt-27.25 lg:pb-23.75 sm:pb-12.5 z-0  before:content-[''] before:absolute before:top-0 before:left-0 before:bg-light before:h-full before:w-[44%] before:-z-1 lg:before:block before:hidden">
                    <div class="container">
                        <div class="grid grid-cols-12 lg:gap-5">
                            <div class="lg:col-span-6 col-span-12 mb-10">
                                <div class="lg:w-[50vw] w-full lg:float-right relative lg:mb-25 mb-7.5 lg:pe-12.5 wow clip-right-animation" data-wow-delay="1s">
                                    <img src="assets/images/about/img12.png" alt="img" class="w-full">
                                </div>
                                <div class="row">
                                    <div class="lg:w-[44%] sm:w-1/3 w-full max-md:mb-2.5">
                                        <div class="">
                                            <h3 class="md:text-2xl text-xl font-semibold md:mb-5 mb-1.25"> Send a message </h3>
                                            <a class="lg:text-lg text-base lg:text-black/60 hover:text-black block hover:underline" href="mailto:info@terebinth-safaris.com">info@terebinth-safaris.com</a>
                                        </div>
                                    </div>
                                    <div class="lg:w-[56%] sm:w-1/3 w-full max-md:mb-2.5">
                                        <div class="">
                                            <h3 class="md:text-2xl text-xl font-semibold md:mb-5 mb-1.25"> Call us </h3>
                                            <a class="lg:text-lg text-base lg:text-black/60 hover:text-black block hover:underline" href="tel:+254791152713">+254 791 152 713</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="lg:col-span-6 col-span-12">
                                <div class="xl:pt-12.5 2xl:ps-5">
                                    <div class="xl:mb-12.5 mb-5">
                                        <h1 class="2xl:text-7xl xl:text-6xl md:text-5xl sm:text-4xl text-3xl font-medium lg:mb-7.5 mb-4 headline">
                                            <span class="lg:block">Get In Touch</span> & Fill Up The Form</h1>
                                            <p class="lg:text-2xl text-xl font-light">Share your vision with us.</p>
                                    </div>
                                    <form class="dz-form dzForm" method="POST" action="forms/contact.php">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($contactFormToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                                        <div class="dzFormMsg" role="status" aria-live="polite"></div>
                                        <div class="absolute -left-[10000px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
                                            <label for="website">Leave this field empty</label>
                                            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                                        </div>
                                        <div class="row">
                                            <div class="sm:w-1/2 w-full">
                                                <div class="mb-7.5">
                                                    <label for="fullname" class="block text-secondary text-base mb-2.5">Full name*</label>
                                                    <input required type="text" name="name" id="fullname" maxlength="120" autocomplete="name" placeholder="Your full name" class="py-2.75 text-lg border-b-2 border-[#383B3F] placeholder:text-bodycolor h-12.5 w-full">
                                                </div>
                                            </div>
                                            <div class="sm:w-1/2 w-full">
                                                <div class="mb-7.5">
                                                    <label for="emailaddress" class="block text-secondary text-base mb-2.5">Email address*</label>
                                                    <input required type="email" name="email" id="emailaddress" maxlength="254" autocomplete="email" placeholder="you@example.com" class="py-2.75 text-lg border-b-2 border-[#383B3F] placeholder:text-bodycolor h-12.5 w-full">
                                                </div>
                                            </div>
                                            <div class="sm:w-1/2 w-full">
                                                <div class="mb-7.5">
                                                    <label for="Phone" class="block text-secondary text-base mb-2.5">Phone (optional)</label>
                                                    <input type="tel" name="phone" id="Phone" maxlength="40" autocomplete="tel" placeholder="+254 791 152 713" class="py-2.75 text-lg border-b-2 border-[#383B3F] placeholder:text-bodycolor h-12.5 w-full">
                                                </div>
                                            </div>
                                            <div class="sm:w-1/2 w-full">
                                                <div class="mb-7.5">
                                                    <label for="Subject" class="block text-secondary text-base mb-2.5">Subject*</label>
                                                    <input required type="text" name="subject" id="Subject" maxlength="120" placeholder="What can we help with?" class="py-2.75 text-lg border-b-2 border-[#383B3F] placeholder:text-bodycolor h-12.5 w-full">
                                                </div>
                                            </div>
                                            <div class="w-full">
                                                <div class="mb-10">
                                                    <label for="message" class="block text-secondary text-base mb-2.5">Message*</label>
                                                    <textarea required maxlength="5000" placeholder="Tell us what you would like to know" name="message" id="message" class="py-2.75 text-lg border-b-2 border-[#383B3F] placeholder:text-bodycolor min-h-37.5 h-full w-full"></textarea>
                                                </div>
                                            </div>
                                            <?php if ($contactRecaptchaEnabled): ?>
                                            <div class="w-full">
                                                <div class="input-recaptcha mb-10">
                                                    <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($contactRecaptchaSiteKey, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"></div>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                            <div class="w-full">
                                                <button name="submit" type="submit" value="Submit" class="btn btn-primary btn-hover">
                                                   <span>Submit Now</span>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="relative">
                    <div class="hidden">
                        <h2 class="xl:text-6xl md:text-5xl text-4xl">Our Work</h2>
                    </div>
                    <div class="container-full">
                        <div class="relative overflow-hidden">
                            <img src="assets/images/about/large/img3.png" alt="" class="size-full min-h-75 object-cover" data-speed="0.7">
                        </div>
                    </div>
                </section>


            </main>
            
            <!-- footer -->
            <?php require __DIR__ . '/includes/site-footer.php'; ?>
            <!-- footer END -->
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
    
    <?php require __DIR__ . '/includes/site-scripts-contact-us-2.php'; ?>