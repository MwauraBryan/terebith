<script src="assets/vendor/three/three.js" defer></script>
<script src="assets/vendor/gsap/gsap.min.js" defer></script>
<script src="assets/vendor/gsap/ScrollSmoother.js" defer></script>
<script src="assets/vendor/SplitText/SplitText.min.js" defer></script>
<script src="assets/vendor/gsap/ScrollTrigger.min.js" defer></script>
<script src="assets/vendor/gsap/Draggable.min.js" defer></script>
<script src="assets/vendor/gsap/InertiaPlugin.min.js" defer></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js" defer></script>
<script src="assets/vendor/masonry/masonry-4.2.2.js" defer></script>
<script src="assets/vendor/masonry/isotope.pkgd.min.js" defer></script>
<script src="assets/vendor/imagesloaded/imagesloaded.js" defer></script>
<script src="assets/vendor/xmenu/xmenu.js" defer></script>
<script src="assets/vendor/hovereffect/hover-effect.js" defer></script>
<script src="assets/js/dz.carousel.js" defer></script>
<script src="assets/js/dz.ajax.js?v=<?= substr(sha1_file(__DIR__ . '/../assets/js/dz.ajax.js'), 0, 10) ?>" defer></script>
<script src="assets/js/custom.carousel.js" defer></script>
<script src="assets/js/animation.js" defer></script>
<script src="assets/js/custom.js?v=<?= substr(sha1_file(__DIR__ . '/../assets/js/custom.js'), 0, 10) ?>" defer></script>
<?php if (!empty($contactRecaptchaEnabled)): ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php endif; ?>
</body>
</html>