<?php
require __DIR__ . '/includes/head.php';
?>
<body>
    <div id="smooth-wrapper">
        <div id="smooth-content">
            <div class="page-wraper">
                <div id="loading-area" class="pxl-loader style-3">
      <div class="loading-dot-spinner">
            <div class="loading-dot"></div>
        </div>
    </div>
                <div class="page-content">
                    <section>
                        <div class="h-screen bg-no-repeat bg-center bg-cover"  style="background-image: url(assets/images/404.png);">
                            <div class="absolute top-1/2 left-1/2 -translate-1/2 max-sm:w-full">
                                <div class="container-sm">
                                    <div class="bg-white text-center xl:p-21.25 p-10 max-w-175">
                                        <span class="text-secondary md:text-xl text-base font-semibold mb-7.5 font-title">Oops! 404 Error</span>
                                        <h1 class="xl:text-10xl lg:text-5xl text-4xl lg:mb-10 mb-5">Page Not Found</h1>
                                        <a href="index.html" class="btn btn-primary btn-hover">
											<span>Back To Home</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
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