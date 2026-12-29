<?php
$isOverlayHeader = $isOverlayHeader ?? false;
$headerModifier = $isOverlayHeader ? 'tere-header--overlay' : 'tere-header--solid';
$togglerBgClass = $isOverlayHeader
    ? 'bg-[#FAF8F4]/95 [.sticky-header-wrapper.is-fixed_&]:bg-[#163020]'
    : 'bg-[#163020]';
$togglerBarClass = $isOverlayHeader
    ? 'bg-[#163020] [.sticky-header-wrapper.is-fixed_&]:bg-[#FAF8F4]'
    : 'bg-[#FAF8F4]';
?>
<header class="site-header sticky-header-wrapper tere-header <?= $headerModifier; ?> fixed top-0 left-0 w-full z-999 py-3 lg:py-3.5 [.sticky-header-wrapper.is-fixed]:py-2.5">
	<div class="main-bar relative w-full">
		<div class="container-fluid flex items-center justify-between gap-4">

			<!-- Website Logo -->
			<div class="flex items-center shrink-0 xl:w-40 w-33 h-11.5 sm:h-12 logo-dark overflow-hidden transition-all duration-300">
				<a aria-label="Terebinth Safaris home" href="index.php" class="block w-full h-full">
					<?php if ($isOverlayHeader): ?>
						<img src="assets/images/logo/logo3-white-160.png" srcset="assets/images/logo/logo3-white-160.png 160w, assets/images/logo/logo3-white-240.png 240w, assets/images/logo/logo3-white-320.png 320w, assets/images/logo/logo3-white.png 480w" sizes="(min-width: 1200px) 160px, 132px" alt="Terebinth Safaris" width="480" height="206" class="h-full w-full object-contain [.sticky-header-wrapper.is-fixed_&]:hidden">
						<img src="assets/images/logo/logo3-160.png" srcset="assets/images/logo/logo3-160.png 160w, assets/images/logo/logo3-240.png 240w, assets/images/logo/logo3-320.png 320w, assets/images/logo/logo3.png 480w" sizes="(min-width: 1200px) 160px, 132px" alt="Terebinth Safaris" width="480" height="206" class="h-full w-full object-contain hidden [.sticky-header-wrapper.is-fixed_&]:block">
					<?php else: ?>
						<img src="assets/images/logo/logo3-160.png" srcset="assets/images/logo/logo3-160.png 160w, assets/images/logo/logo3-240.png 240w, assets/images/logo/logo3-320.png 320w, assets/images/logo/logo3.png 480w" sizes="(min-width: 1200px) 160px, 132px" alt="Terebinth Safaris" width="480" height="206" class="h-full w-full object-contain">
					<?php endif; ?>
				</a>
			</div>

			<!-- Mobile Menu Toggle -->
			<button aria-label="Open menu" aria-expanded="false" aria-controls="primary-navigation" class="xmenu-toggler lg:hidden ml-auto size-10.5 rounded-md relative cursor-pointer max-lg:order-2 transition-colors duration-200 <?= $togglerBgClass; ?>" type="button">
				<span class="block absolute left-2.25 h-0.5 rounded-px duration-300 top-3 w-6 <?= $togglerBarClass; ?>"></span>
				<span class="block absolute left-2.25 h-0.5 rounded-px duration-0 top-5 w-6 <?= $togglerBarClass; ?>"></span>
				<span class="block absolute left-2.25 h-0.5 rounded-px duration-300 top-7 w-4.5 <?= $togglerBarClass; ?>"></span>
			</button>

			<!-- Mobile Backdrop -->
			<div class="lg:hidden fixed top-0 left-0 bg-black size-full duration-300 z-999 opacity-0 invisible pointer-events-none menu-close fade-overlay"></div>

			<!-- Primary Navigation (Desktop centered, Mobile slide-out drawer) -->
			<nav aria-label="Primary navigation" class="flex lg:basis-auto lg:mx-auto max-lg:flex-col lg:justify-center justify-between lg:items-center max-lg:fixed max-lg:h-screen max-lg:px-6 max-lg:pb-8 max-lg:top-0 max-lg:-left-80 max-lg:z-9999 max-lg:w-80 max-lg:max-w-[85vw] max-lg:overflow-y-auto max-lg:duration-500 header-nav custom-scroll max-lg:bg-[#FAF8F4] max-lg:border-r max-lg:border-[#E6E0D4] max-lg:shadow-2xl [.header-nav.show]:left-0">
				<div class="w-full lg:w-auto">
					<div class="flex items-center justify-between py-5 mb-2 border-b border-[#E6E0D4] lg:hidden">
						<a aria-label="Terebinth Safaris home" href="index.php" class="block w-32 h-11">
							<img src="assets/images/logo/logo3-160.png" srcset="assets/images/logo/logo3-160.png 160w, assets/images/logo/logo3-240.png 240w, assets/images/logo/logo3-320.png 320w, assets/images/logo/logo3.png 480w" sizes="128px" alt="Terebinth Safaris" width="480" height="206" loading="lazy" class="h-full w-full object-contain">
						</a>
						<button type="button" aria-label="Close menu" class="menu-close size-9 flex items-center justify-center rounded-md text-[#163020] hover:bg-[#163020]/10 cursor-pointer">
							<i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
						</button>
					</div>
					<?php require __DIR__ . '/navigation.php'; ?>
				</div>

				<!-- Mobile Drawer CTA & Contact -->
				<div class="lg:hidden pt-6 mt-6 border-t border-[#E6E0D4] w-full">
					<p class="text-xs uppercase tracking-[0.08em] text-[#5c6f60] font-semibold mb-3">Plan Your Safari</p>
					<a href="contact-us-1.php" class="tere-cta-btn w-full inline-flex items-center justify-center gap-2.5 px-5 py-3 rounded-md bg-[#163020] text-[#FAF8F4] text-sm font-medium tracking-wide hover:bg-[#1f422c] transition-colors">
						<span>Contact Us</span>
						<span class="size-2 rounded-full bg-[#C8F31D]" aria-hidden="true"></span>
					</a>
					<div class="mt-4 space-y-1.5 text-sm text-[#3d4f41]">
						<a href="mailto:info@terebinth-safaris.com" class="block hover:text-[#163020] hover:underline">info@terebinth-safaris.com</a>
						<a href="tel:+254791152713" class="block hover:text-[#163020] hover:underline">+254 791 152 713</a>
					</div>
				</div>
			</nav>

			<!-- Desktop Contact Us CTA -->
			<div class="extra-nav hidden lg:flex items-center shrink-0">
				<a href="contact-us-1.php" class="tere-cta-btn inline-flex items-center gap-2.5 px-5 py-2.5 rounded-md bg-[#163020] text-[#FAF8F4] text-[13.5px] font-medium tracking-[0.03em] border border-[#163020] hover:bg-[#1f422c] hover:border-[#C8F31D]/70 transition-all duration-200 shadow-xs">
					<span>Contact Us</span>
					<span class="size-2 rounded-full bg-[#C8F31D] shrink-0" aria-hidden="true"></span>
				</a>
			</div>

		</div>
	</div>
</header>
