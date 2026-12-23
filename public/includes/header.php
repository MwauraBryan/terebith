<body>
    <div class="page-wraper">

        <div id="loading-area" class="pxl-loader style-3">
      <div class="loading-dot-spinner">
            <div class="loading-dot"></div>
        </div>
    </div>

        <!-- Header Start -->
        <header class="site-header sticky-header-wrapper absolute top-0 left-0 w-full z-999 lg:pt-7.5 [.sticky-header-wrapper.is-fixed]:fixed [.sticky-header-wrapper.is-fixed]:bg-white lg:[.sticky-header-wrapper.is-fixed]:pb-4 lg:[.sticky-header-wrapper.is-fixed]:pt-4 [.sticky-header-wrapper.is-fixed]:animate-headerSlideDown">

	<div class="main-bar relative lg:text-white text-secondary w-full">
		<div class="container-fluid flex items-center">

			<!-- Website Logo -->
			<div class="flex items-center align-middle xl:w-41.25 w-33.75 sm:h-12.5 h-15.25 xl:me-7.5 me-2 logo-dark">
				<a aria-label="Go to homepage" href="index.html" class="table-cell align-middle">
					<img src="assets/images/terebinth-logo-white.svg" alt="Terebinth" class="object-contain duration-500 block [.sticky-header-wrapper.is-fixed_&]:hidden">
					<img src="assets/images/terebinth-logo.svg" alt="Terebinth" class="object-contain duration-500 [.sticky-header-wrapper.is-fixed_&]:block hidden">
				</a>
			</div>

			<button aria-label="Open menu" class="xmenu-toggler lg:hidden float-right sm:mt-4.5 sm:mb-4 sm:ml-7 ml-4 my-2.5 size-11 bg-white rounded-md relative cursor-pointer max-lg:order-1 [.sticky-header-wrapper.is-fixed_&]:bg-secondary" type="button">
				<span class="block absolute left-2.5 h-0.5 rounded-px bg-secondary [.sticky-header-wrapper.is-fixed_&]:bg-white duration-300 top-3.25 w-5.5"></span>
				<span class="block absolute left-2.5 h-0.5 rounded-px bg-secondary [.sticky-header-wrapper.is-fixed_&]:bg-white duration-0 top-5.5 w-6.25"></span>
				<span class="block absolute left-2.5 h-0.5 rounded-px bg-secondary [.sticky-header-wrapper.is-fixed_&]:bg-white duration-300 top-8 w-4"></span>
			</button>
			<div class="lg:hidden fixed top-0 left-0 bg-black size-full duration-300 z-999 opacity-0 visible pointer-events-none menu-close fade-overlay"></div>
			<div class="flex lg:basis-auto lg:mx-auto max-lg:flex-col lg:justify-center justify-start lg:items-center max-lg:fixed max-lg:h-screen max-lg:px-5 max-lg:top-0 max-lg:-left-75 max-lg:z-9999 max-lg:w-72 max-lg:overflow-auto max-lg:duration-700 header-nav custom-scroll lg:rounded-6xl lg:bg-secondary/40 bg-white p-1.5 [.header-nav.show]:left-0">
				<div class="flex items-center relative z-9 py-6.25 lg:hidden w-33.75 h-15.25">
					<a aria-label="Go to homepage" href="index.html" class="table-cell align-middle">
						<img src="assets/images/terebinth-logo.svg" alt="Terebinth" class="object-contain duration-500">
					</a>
				</div>
				<ul class="lg:flex flex-wrap navbar-nav nav-wrapper">
					<li class="nav-indicator"></li>

					<li class="lg:inline-block block max-lg:border-b max-lg:border-gray-200 group">
						<a class="lg:py-2.5 py-2 xl:px-4 lg:px-2 relative z-1 lg:inline-block block xl:text-base text-2sm leading-none! font-medium rounded-8xl lg:group-hover:text-heading nav-link active" href="index.html">
							<span class="inline-block lg:leading-5 leading-7.5">Home</span>
						</a>
					</li>
					<li class="lg:inline-block block max-lg:border-b max-lg:border-gray-200 relative group">
						<a class="lg:py-2.5 py-2 xl:px-4 lg:px-2 relative z-1 lg:inline-block block xl:text-base text-2sm leading-none! font-medium rounded-8xl lg:group-hover:text-heading nav-link" href="about-us-1.html">
							<span class="inline-block lg:leading-5 leading-7.5">Pages</span>
							<i class="fas fa-chevron-right lg:hidden! block! size-7 leading-7! text-center text-xs bg-secondary rounded text-white float-end"></i>
						</a>
						<ul class="lg:absolute bg-white block lg:left-0 lg:py-5 max-lg:py-2.5 max-lg:border-t max-lg:border-gray-200 w-full lg:w-55 lg:opacity-0 lg:invisible lg:translate-y-10 z-10 mt-0 text-left duration-500 lg:group-hover:opacity-100 lg:group-hover:visible lg:group-hover:translate-y-1 max-lg:hidden sub-menu">
							<li class="relative">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="about-us-1.html"><span>About Us</span></a>
							</li>
							<li class="relative">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="team-1.html"><span>Team 1</span></a>
							</li>
							<li class="relative">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="team-2.html"><span>Team 2</span></a>
							</li>
							<li class="relative">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="faqs-1.html"><span>FAQs</span></a>
							</li>
							<li class="relative">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="error-404.html"><span>Error 404</span></a>
							</li>
						</ul>
					</li>
					<li class="lg:inline-block block max-lg:border-b max-lg:border-gray-200 relative group">
						<a class="lg:py-2.5 py-2 xl:px-4 lg:px-2 relative z-1 lg:inline-block block xl:text-base text-2sm leading-none! font-medium rounded-8xl lg:group-hover:text-heading nav-link" href="services.html">
							<span class="inline-block lg:leading-5 leading-7.5">Services</span>
							<i class="fas fa-chevron-right lg:hidden! block! size-7 leading-7! text-center text-xs bg-secondary rounded text-white float-end"></i>
						</a>
						<ul class="lg:absolute bg-white block lg:left-0 lg:py-5 max-lg:py-2.5 max-lg:border-t max-lg:border-gray-200 w-full lg:w-55 lg:opacity-0 lg:invisible lg:translate-y-10 z-10 mt-0 text-left duration-500 lg:group-hover:opacity-100 lg:group-hover:visible lg:group-hover:translate-y-1 max-lg:hidden mega-menu">
							<li class="relative">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="services.html"><span>Services</span></a>
							</li>
							<li class="relative">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="service-detail.html"><span>Services Detail</span></a>
							</li>
						</ul>
					</li>
					<li class="lg:inline-block block max-lg:border-b max-lg:border-gray-200 relative group">
						<a class="lg:py-2.5 py-2 xl:px-4 lg:px-2 relative z-1 lg:inline-block block xl:text-base text-2sm leading-none! font-medium rounded-8xl lg:group-hover:text-heading nav-link" href="tour-packages.html">
							<span class="inline-block lg:leading-5 leading-7.5">Package</span>
							<i class="fas fa-chevron-right lg:hidden! block! size-7 leading-7! text-center text-xs bg-secondary rounded text-white float-end"></i>
						</a>
						<ul class="lg:absolute bg-white block lg:left-0 lg:py-5 max-lg:py-2.5 max-lg:border-t max-lg:border-gray-200 w-full lg:w-55 lg:opacity-0 lg:invisible lg:translate-y-10 z-10 mt-0 text-left duration-500 lg:group-hover:opacity-100 lg:group-hover:visible lg:group-hover:translate-y-1 max-lg:hidden mega-menu">
							<li class="relative">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="tour-packages.html"><span>Packages</span></a>
							</li>
							<li class="relative">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="upcoming-trips.html"><span>Upcoming Trips</span></a>
							</li>
							<li class="relative">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="trip-details.html"><span>Trip Details</span></a>
							</li>
							<li class="relative">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="book-now.html"><span>Book Now</span></a>
							</li>
						</ul>
					</li>
					<li class="lg:inline-block block max-lg:border-b max-lg:border-gray-200 relative group">
						<a class="lg:py-2.5 py-2 xl:px-4 lg:px-2 relative z-1 lg:inline-block block xl:text-base text-2sm leading-none! font-medium rounded-8xl lg:group-hover:text-heading nav-link" href="blog.html">
							<span class="inline-block lg:leading-5 leading-7.5">Blogs</span>
							<i class="fas fa-chevron-right lg:hidden! block! size-7 leading-7! text-center text-xs bg-secondary rounded text-white float-end"></i>
						</a>
						<ul class="lg:absolute bg-white block lg:left-0 lg:py-5 max-lg:py-2.5 max-lg:border-t max-lg:border-gray-200 lg:shadow-1 w-full lg:w-55 lg:opacity-0 lg:invisible lg:translate-y-10 z-10 mt-0 text-left duration-500 lg:group-hover:opacity-100 lg:group-hover:visible lg:group-hover:translate-y-1 max-lg:hidden sub-menu">
							<li class="group/second relative sub-menu-down">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary after:content-['\f054'] after:inline-block after:font-black after:font-['Font_Awesome_5_Free'] after:text-tiny after:float-right after:duration-500 max-lg:after:size-7 max-lg:after:leading-7 max-lg:after:text-center max-lg:after:text-xs max-lg:after:rounded max-lg:after:bg-secondary max-lg:after:text-white" href="blog.html"><span>Blog Grid</span></a>
								<ul class="bg-white lg:py-5 lg:w-55 2xl:left-55 lg:-left-55 lg:top-0 lg:shadow-1 lg:absolute lg:opacity-0 lg:invisible lg:translate-y-10 z-10 mt-0 text-left duration-500 lg:group-hover/second:opacity-100 lg:group-hover/second:visible lg:group-hover/second:translate-y-0 max-lg:hidden max-lg:pl-5 sub-menu">						
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog.html"><span>Blog</span></a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-grid-2.html"><span>Blog Column 2</span></a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-grid-3.html"><span>Blog Column 3</span></a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-grid-4.html"><span>Blog Column 4</span></a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-card.html"><span>Blog Card</span></a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-collage.html"><span>Blog Collage</span></a>
									</li>
								</ul>
							</li>
							<li class="group/second relative sub-menu-down">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary after:content-['\f054'] after:inline-block after:font-black after:font-['Font_Awesome_5_Free'] after:text-tiny after:float-right after:duration-500 max-lg:after:size-7 max-lg:after:leading-7 max-lg:after:text-center max-lg:after:text-xs max-lg:after:rounded max-lg:after:bg-secondary max-lg:after:text-white" href="blog-list-no-sidebar"><span>Blog List</span></a>
								<ul class="bg-white lg:py-5 lg:w-55 2xl:left-55 lg:-left-55 lg:top-0 lg:shadow-1 lg:absolute lg:opacity-0 lg:invisible lg:translate-y-10 z-10 mt-0 text-left duration-500 lg:group-hover/second:opacity-100 lg:group-hover/second:visible lg:group-hover/second:translate-y-0 max-lg:hidden max-lg:pl-5 sub-menu">						
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-list-no-sidebar.html"><span>No Sidebar</span></a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-list-left-sidebar.html"><span>Left Sidebar</span></a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-list-right-sidebar.html"><span>Right Sidebar</span></a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-list-both-sidebar.html"><span>Both Sidebar</span></a>
									</li>
								</ul>
							</li>
							<li class="group/second relative sub-menu-down">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary after:content-['\f054'] after:inline-block after:font-black after:font-['Font_Awesome_5_Free'] after:text-tiny after:float-right after:duration-500 max-lg:after:size-7 max-lg:after:leading-7 max-lg:after:text-center max-lg:after:text-xs max-lg:after:rounded max-lg:after:bg-secondary max-lg:after:text-white" href="blog-details.html"><span>Blog Details</span></a>
								<ul class="bg-white lg:py-5 lg:w-55 2xl:left-55 lg:-left-55 lg:top-0 lg:shadow-1 lg:absolute lg:opacity-0 lg:invisible lg:translate-y-10 z-10 mt-0 text-left duration-500 lg:group-hover/second:opacity-100 lg:group-hover/second:visible lg:group-hover/second:translate-y-0 max-lg:hidden max-lg:pl-5 sub-menu">						
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-details.html"><span>Default</span></a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="post-catalogue.html"><span>post Catalogue</span></a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-details-no-sidebar.html"><span>No Sidebar</span></a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-details-left-sidebar.html"><span>Left Sidebar</span></a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-details-right-sidebar.html"><span>Right Sidebar</span></a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="blog-details-both-sidebar.html"><span>Both Sidebar</span></a>
									</li>
								</ul>
							</li>
							<li class="group/second relative sub-menu-down">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary after:content-['\f054'] after:inline-block after:font-black after:font-['Font_Awesome_5_Free'] after:text-tiny after:float-right after:duration-500 max-lg:after:size-7 max-lg:after:leading-7 max-lg:after:text-center max-lg:after:text-xs max-lg:after:rounded max-lg:after:bg-secondary max-lg:after:text-white" href="standard-post.html"><span>Post Layout</span></a>
								<ul class="bg-white lg:py-5 lg:w-55 2xl:left-55 lg:-left-55 lg:top-0 lg:shadow-1 lg:absolute lg:opacity-0 lg:invisible lg:translate-y-10 z-10 mt-0 text-left duration-500 lg:group-hover/second:opacity-100 lg:group-hover/second:visible lg:group-hover/second:translate-y-0 max-lg:hidden max-lg:pl-5 sub-menu">						
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="standard-post.html"><span>Standard Post</span> </a>
									</li>
									<li class="relative">
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="corner-post.html"><span>Corner Post</span> </a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="side-post.html"><span>Side Post</span> </a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="tutorial-post.html"><span>Tutorial Post</span> </a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="post-slider.html"><span>Post Slider</span> </a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="post-quote.html"><span>Post Quote</span> </a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="post-gallery.html"><span> Post Gallery </span> </a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="header-image.html"><span>Header Image </span> </a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="post-image.html"><span> Post Image </span> </a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="link-post.html"><span>Link Post</span> </a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="video-post.html"><span>Video Post</span> </a>
									</li>
									<li class="relative">
										<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="audio-post.html"><span>Audio Post</span> </a>
									</li>
								</ul>
							</li>
						</ul>
					</li>
					<li class="lg:inline-block block max-lg:border-b max-lg:border-gray-200 relative group">
						<a class="lg:py-2.5 py-2 xl:px-4 lg:px-2 relative z-1 lg:inline-block block xl:text-base text-2sm leading-none! font-medium rounded-8xl lg:group-hover:text-heading nav-link" href="contact-us-1.html">
							<span class="inline-block lg:leading-5 leading-7.5">Contact Us</span>
							<i class="fas fa-chevron-right lg:hidden! block! size-7 leading-7! text-center text-xs bg-secondary rounded text-white float-end"></i>
						</a>
						<ul class="lg:absolute bg-white block lg:left-0 lg:py-5 max-lg:py-2.5 max-lg:border-t max-lg:border-gray-200 w-full lg:w-55 lg:opacity-0 lg:invisible lg:translate-y-10 z-10 mt-0 text-left duration-500 lg:group-hover:opacity-100 lg:group-hover:visible lg:group-hover:translate-y-1 max-lg:hidden mega-menu">
							<li class="relative">
								<a class="block relative text-sm text-gray-600 font-normal py-1.25 lg:px-7.5 duration-500 hover:text-secondary nav-link" href="contact-us-1.html"><span>Contact Us</span></a>
							</li>
						</ul>
					</li>
				</ul>
				<div class="lg:hidden block max-lg:p-5 text-center mt-auto">
					<ul>
						<li class="inline-block mx-0.5">
							<a rel="noopener noreferrer" aria-label="Terebinth Safaris on Facebook" class="size-10 leading-10! border border-black/10 text-center text-secondary hover:bg-primary hover:border-primary fab fa-facebook-f" target="_blank" href="#"></a>
						</li>
						<li class="inline-block mx-0.5">
							<a rel="noopener noreferrer" aria-label="Terebinth Safaris on Twitter" class="size-10 leading-10! border border-black/10 text-center text-secondary hover:bg-primary hover:border-primary fab fa-twitter" target="_blank" href="#"></a>
						</li>
						<li class="inline-block mx-0.5">
							<a rel="noopener noreferrer" aria-label="Terebinth Safaris on Linkedin" class="size-10 leading-10! border border-black/10 text-center text-secondary hover:bg-primary hover:border-primary fab fa-linkedin-in" target="_blank" href="https://www.linkedin.com/showcase/3686700/admin/"></a>
						</li>
						<li class="inline-block mx-0.5">
							<a rel="noopener noreferrer" aria-label="Terebinth Safaris on Instagram" class="size-10 leading-10! border border-black/10 text-center text-secondary hover:bg-primary hover:border-primary fab fa-instagram" target="_blank" href="#"></a>
						</li>
					</ul>
				</div>
			</div>
			<div class="extra-nav flex items-center h-12.5 3xl:pl-7.5 max-lg:ms-auto">
				<div class="flex items-center w-full">
					<ul class="lg:ml-5 sm:ml-3.75 flex items-center gap-5 w-full justify-between">
						<li class="inline-block">
							<button aria-label="Open search" type="button" class="md:size-12.5 size-10.5 flex items-center justify-center rounded-full cursor-pointer text-white bg-white/10 backdrop-blur-md [.sticky-header-wrapper.is-fixed_&]:bg-secondary/30 quick-search" data-target="#searchOverlay1">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M21 21L16.66 16.66" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
									<path d="M11 19C15.4183 19 19 15.4183 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11C3 15.4183 6.58172 19 11 19Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</button>
						</li>
						<li class="inline-block max-xl:hidden">
							<a href="book-now.html" class="btn btn-primary btn-hover light">
								<span>Book Now</span>
							</a>
						</li>
					</ul>
				</div>
			</div>
			<div class="fixed -top-full left-0 w-full h-screen bg-white z-999 flex items-center justify-center p-8 duration-500 xmenu-search [.xmenu-search.show]:top-0" id="searchOverlay1">
				<div class="container">
					<form class="w-full text-primary text-3xl font-light text-left outline-none p-1.5 duration-500" action="#">
						<div class="relative flex flex-wrap items-stretch w-full mb-5 border-b-2 border-secondary">
							<input type="text" class="block relative flex-1 w-[1%] h-12.5 py-2.5 px-5 font-normal text-xl text-secondary duration-300" aria-label="Text input with dropdown button" placeholder="Search Product">
							<button class="relative z-2" type="button" aria-label="Search">
								<svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
								  <g clip-path="url(#clip0_1362_3437)">
									<path d="M16.4562 15.4843L12.4102 11.2762C13.4505 10.0396 14.0205 8.48359 14.0205 6.86374C14.0205 3.07913 10.9413 0 7.15671 0C3.3721 0 0.292969 3.07913 0.292969 6.86374C0.292969 10.6484 3.3721 13.7275 7.15671 13.7275C8.57751 13.7275 9.93145 13.299 11.089 12.4854L15.1658 16.7255C15.3362 16.9024 15.5654 17 15.811 17C16.0435 17 16.264 16.9114 16.4314 16.7502C16.7871 16.4079 16.7985 15.8403 16.4562 15.4843ZM7.15671 1.79054C9.95413 1.79054 12.2299 4.06632 12.2299 6.86374C12.2299 9.66117 9.95413 11.9369 7.15671 11.9369C4.35929 11.9369 2.08351 9.66117 2.08351 6.86374C2.08351 4.06632 4.35929 1.79054 7.15671 1.79054Z" fill="#000"></path>
								  </g>
								  <defs>
									<clipPath id="clip0_1362_3437">
									  <rect width="17" height="17" fill="white"></rect>
									</clipPath>
								  </defs>
								</svg>
							</button>
						</div>
					</form>
					<button type="button" aria-label="Close search" class="absolute right-8 top-8 text-gray-600 text-lg size-10 cursor-pointer rounded search-remove"><i class="fa fa-close"></i></button>
				</div>
			</div>
		</div>
	</div>

</header>

        <!-- Header End -->

        <div id="smooth-wrapper">
            <div id="smooth-content">
                