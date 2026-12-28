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

        <main class="page-content">
            <div class="h-screen bg-no-repeat bg-center bg-cover after:absolute after:inset-0 after:bg-black/20" style="background-image: url(assets/images/background/bg5.png);">
                <div class="relative z-1 flex flex-col h-full">
                    <div class="lg:py-7.5 py-5 lg:px-20 sm:px-10 px-4 w-full">
                        <div class="w-45 overflow-hidden rounded-md bg-white">
                            <a href="index.html"><img loading="lazy" src="assets/images/logo/logo3.png" alt="Terebinth Safaris" width="1493" height="640"></a>
                        </div>
                    </div>
                    <div class="text-center flex-1 flex flex-col justify-center sm:p-5 p-4 max-w-250 mx-auto">
                        <h2 class="2xxl:text-10xl lg:text-8xl md:text-5xxl sm:text-4xl text-3xxl uppercase text-white lg:mb-5 mb-2.5">We Are Coming Soon</h2>
                        <div class="flex justify-center align-middle relative z-1 lg:mb-7.5 mb-5" id="countdown">
                            <div class="xl:px-6.25 px-3.75 text-center date">
                                <span class="xl:text-6xl text-4xl align-middle text-white font-semibold leading-[1.1] days" id="day">00</span>
                                <span class="block font-medium uppercase xl:text-2sm text-2xs text-white"> Days</span>
                            </div>
                            <div class="xl:px-6.25 px-3.75 text-center date">
                                <span class="xl:text-6xl text-4xl align-middle text-white font-semibold leading-[1.1] hours" id="hour">00</span>
                                <span class="block font-medium uppercase xl:text-2sm text-2xs text-white">Hours</span>
                            </div>
                            <div class="xl:px-6.25 px-3.75 text-center date">
                                <span class="xl:text-6xl text-4xl align-middle text-white font-semibold leading-[1.1] minutes" id="min">00</span>
                                <span class="block font-medium uppercase xl:text-2sm text-2xs text-white">Minutes</span>
                            </div>
                            <div class="xl:px-6.25 px-3.75 text-center date">
                                <div class="xl:text-6xl text-4xl align-middle text-white font-semibold leading-[1.1] seconds" id="second">00</div>
                                <span class="block font-medium uppercase xl:text-2sm text-2xs text-white">Seconds</span>
                            </div>
                        </div>
                        <p class="sm:text-lg text-base font-normal text-white mx-auto max-w-165 lg:mb-12.5 mb-6">Big things are coming! Terebinth Safaris will be opening its doors soon. Be the first to experience something special!</p>
                        <form class="dzSubscribe style-1" action="assets/script/mailchamp.php" method="post">
                            <div class="dzSubscribeMsg"></div>
                            <div class="relative flex flex-wrap items-stretch w-full mb-5 max-w-137 mx-auto">
                                <input name="dzEmail" required="required" type="email" class="relative flex-1 w-[1%] h-15 rounded-10xl text-bodycolor bg-white text-base md:pr-46.25 md:pl-7.5 py-3.75 pr-20 pl-5 z-0 placeholder:text-bodycolor" placeholder="Enter Your Email Address">
                                <div class="absolute right-1.25 top-1/2 -translate-y-1/2 z-1">
                                    <button name="submit" value="Submit" type="submit" aria-label="Subscribe Now" class="btn btn-primary btn-hover max-md:px-5!">
                                        <span class="md:block hidden">Subscribe</span>
                                        <span class="md:hidden">
                                            <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="footer-bottom">
                        <div class="container relative z-1">
                            <div class="py-5 text-center">
                                <div class="row">
                                    <div class="w-full">
                                        <p class="text-base text-white mb-0">Â© Copyright <span class="current-year">2026</span> By <a href="#" target="_blank" class="font-semibold">Terebinth Safaris</a>. All Rights Reserved.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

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