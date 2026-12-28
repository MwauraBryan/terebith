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
                <?php require __DIR__ . '/includes/safari-faqs.php'; ?>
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
    
    <?php require __DIR__ . '/includes/site-scripts.php'; ?>