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

        <div id="smooth-wrapper">
            <div id="smooth-content">
                <main class="page-content">
                    <div class="sm:h-screen h-full overflow-auto bg-no-repeat bg-center flex justify-center items-center bg-cover after:absolute after:inset-0 after:bg-white/10 after:backdrop-blur-sm" style="background-image: url(assets/images/background/bg4.png);">
                        <div class="relative z-1 bg-white rounded-2xl sm:p-10 sm:pb-14.5 px-5 py-7.5 w-full max-w-181.25 m-4">
                            <div class="mb-7.5">
                                <h3 class="xl:text-[38px] lg:text-4xxl sm:text-4xl text-3xl font-bold leading-none headline mb-5">Booking for a Grand World Tour</h3>
                            </div>
                            <form action="#">
                                <div class="grid grid-cols-12 gap-5">
                                    <div class="sm:col-span-6 col-span-12">
                                        <div class="mb-1.25">
                                            <label for="fullname" class="block sm:text-lg text-base mb-1.5">Name*</label>
                                            <input type="text" name="fullname" id="fullname" placeholder="Your name..." class="py-2.5 px-3.5 text-lg bg-black/5 rounded-lg font-normal h-11.25 w-full">
                                        </div>
                                    </div>
                                    <div class="sm:col-span-6 col-span-12">
                                        <div class="mb-1.25">
                                            <label for="phonenumber" class="block sm:text-lg text-base mb-1.5">Phone*</label>
                                            <input type="number" name="phonenumber" id="phonenumber" placeholder="Phone..." class="py-2.5 px-3.5 text-lg bg-black/5 rounded-lg font-normal h-11.25 w-full">
                                        </div>
                                    </div>
                                    <div class="sm:col-span-6 col-span-12">
                                        <div class="mb-1.25">
                                            <label for="emailaddress1" class="block sm:text-lg text-base mb-1.5">Email Address*</label>
                                            <input type="email" name="emailaddress1" id="emailaddress1" placeholder="Email..." class="py-2.5 px-3.5 text-lg bg-black/5 rounded-lg font-normal h-11.25 w-full">
                                        </div>
                                    </div>
                                    <div class="sm:col-span-6 col-span-12">
                                        <div class="mb-1.25">
                                            <label for="Destination" class="block sm:text-lg text-base mb-1.5">Destination*</label>
                                            <div class="relative custom-select">
                                                <div>
                                                    <select name="dzOther[Services]" class="dynamic-select" id="sortingSelect">
                                                        <option value="Jaipur">Jaipur</option>
                                                        <option value="Goa">Goa</option>
                                                        <option value="kerala">kerala</option>
                                                        <option value="Manali">Manali</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-12">
                                        <div class="mb-4.5">
                                            <label for="Comments" class="block text-lg mb-1.5">Message*</label>
                                            <textarea placeholder="Write your message..." name="Comments" id="Comments" class="py-2.5 px-3.5 text-lg bg-black/5 rounded-lg font-normal min-h-50 size-full"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-span-12">
                                        <button name="submit" type="submit" value="Submit" class="btn btn-primary btn-hover w-full justify-center">
                                            <span>Submit Now</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </main>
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