
<?php
/**
 * Dr. Saffron — Integrated Shoppable Video Gallery
 * Location: template-parts/home/video-showcase.php
 */

if (!defined('ABSPATH')) {
 exit;
}

$ds_video_base = trailingslashit(get_template_directory_uri()) . 'assets/videos/';

$ds_shop_url = function_exists('wc_get_page_permalink')
 ? wc_get_page_permalink('shop')
 : home_url('/shop/');


/*
|--------------------------------------------------------------------------
| VIDEO AND PRODUCT MAPPING
|--------------------------------------------------------------------------
*/

$ds_video_items = array(

 array(
 'video' => 'bodywash.mp4',
 'title' => 'Our Skincare Ritual',
 'product_id' => 27,
 ),

 array(
 'video' => 'fashwash2.mp4',
 'title' => 'Glow Every Day',
 'product_id' => 40,
 ),

  array(
 'video' => 'sunscreen.mp4',
 'title' => 'Meet Your Essentials',
 'product_id' => 54,
 ),

 array(
 'video' => 'bodywash2.mp4',
 'title' => 'A Little Self Care',
 'product_id' => 27,
 ),

 array(
 'video' => 'sunscreen2.mp4',
 'title' => 'Everyday Sun Care',
 'product_id' => 54,
 ),

);

$ds_video_count = count($ds_video_items);

// Reuse WooCommerce product objects when multiple videos feature the same product.
$ds_product_cache = array();

?>

<!-- DR SAFFRON INTEGRATED SHOPPABLE VIDEOS -->
<section
 id="ds-video-stories"
 class="w-full overflow-hidden bg-[#EDECFA] py-1 pb-10"
 aria-label="Dr. Saffron shoppable videos"
>

 <div class="mx-auto w-full max-w-[1800px] px-3 sm:px-6 lg:px-10 xl:px-12">


 <!-- SECTION HEADING -->
 <div class="mb-4 flex items-end justify-between gap-3 ">

 <div class="min-w-0">

 

 <h2 class="m-0 font-serif text-[30px] font-normal leading-tight tracking-tight text-[#342344] sm:text-4xl lg:text-[44px]">
 Watch.
 <span class="italic text-[#5B40A1]">Discover. Shop.</span>
 </h2>

 </div>

 <a
 href="<?php echo esc_url($ds_shop_url); ?>"
 class="hidden shrink-0 items-center gap-2 pb-1 text-xs font-bold text-[#5B40A1] transition-colors hover:text-[#342344] sm:inline-flex"
 >
 View all products
 <span class="text-base">→</span>
 </a>

 </div>


 <!-- VIDEO GALLERY -->
 <div data-ds-vs-gallery>


 <!-- GALLERY CONTROLS -->
 <div class="mb-3 flex items-center justify-between gap-2 sm:mb-4">

 <span class="text-[8px] font-bold uppercase tracking-[1.5px] text-[#78658C] sm:text-[10px]">
 VIDEO SHOPPING EXPERIENCE
 </span>

 <div class="flex shrink-0 items-center gap-2">

 <span class="mr-1 flex items-center gap-1.5 text-[10px] tabular-nums text-[#78658C]">
 <strong class="ds-vs-current text-sm text-[#5B40A1]">01</strong>
 /
 <span><?php echo esc_html(str_pad((string) $ds_video_count, 2, '0', STR_PAD_LEFT)); ?></span>
 </span>

 <button
 type="button"
 class="ds-vs-prev flex size-8 items-center justify-center rounded-lg bg-[#EDECFA] text-[#5B40A1] transition hover:bg-[#5B40A1] hover:text-white disabled:cursor-not-allowed disabled:opacity-30 sm:size-9"
 aria-label="Previous videos"
 disabled
 >
 <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
 <path d="M19 12H5M12 19l-7-7 7-7"/>
 </svg>
 </button>

 <button
 type="button"
 class="ds-vs-next flex size-8 items-center justify-center rounded-lg bg-[#EDECFA] text-[#5B40A1] transition hover:bg-[#5B40A1] hover:text-white disabled:cursor-not-allowed disabled:opacity-30 sm:size-9"
 aria-label="Next videos"
 >
 <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
 <path d="M5 12h14m-7-7 7 7-7 7"/>
 </svg>
 </button>

 </div>

 </div>


 <!-- HORIZONTAL VIDEO VIEWPORT -->
 <div
 class="ds-vs-viewport w-full overflow-x-auto overflow-y-hidden overscroll-x-contain scroll-smooth snap-x snap-mandatory [scrollbar-width:none] [-webkit-overflow-scrolling:touch] [&::-webkit-scrollbar]:hidden"
 tabindex="0"
 role="region"
 aria-label="Dr. Saffron shoppable videos. Swipe horizontally to browse."
 >

 <div class="ds-vs-track flex w-max min-w-full items-start gap-3 sm:gap-4 lg:gap-4">


 <?php foreach ($ds_video_items as $ds_video_index => $ds_video_item) : ?>

 <?php

 $ds_product_id = absint($ds_video_item['product_id']);

 if ($ds_product_id > 0 && function_exists('wc_get_product')) {

     if (!array_key_exists($ds_product_id, $ds_product_cache)) {
         $ds_product_cache[$ds_product_id] = wc_get_product($ds_product_id);
     }

     $ds_product = $ds_product_cache[$ds_product_id];

 } else {
     $ds_product = false;
 }

 $ds_product_available = (
 $ds_product &&
 $ds_product->exists() &&
 $ds_product->is_purchasable() &&
 $ds_product->is_in_stock()
 );

 $ds_simple_ajax = (
 $ds_product_available &&
 $ds_product->is_type('simple')
 );

 ?>


 <!-- INTEGRATED VIDEO + PRODUCT CARD -->
 <article
 class="ds-vs-card relative w-[min(82vw,320px)] shrink-0 snap-center overflow-hidden rounded-lg"
 data-video-index="<?php echo esc_attr($ds_video_index); ?>"
>


 <!-- VIDEO FRAME -->
 <div class="relative isolate aspect-[9/16] w-full overflow-hidden rounded-lg bg-[#D8D2EA]">

 <video
 class="ds-vs-video absolute inset-0 size-full object-cover"
 muted
 playsinline
 loop
 preload="none"
 disablepictureinpicture
 disableremoteplayback
 aria-label="<?php echo esc_attr($ds_video_item['title']); ?>"
 >
 <source
 data-src="<?php echo esc_url($ds_video_base . $ds_video_item['video']); ?>"
 type="video/mp4"
 >
 </video>


 


 <!-- VIDEO BOTTOM GRADIENT -->
 
 
 <?php if ($ds_product && $ds_product->exists()) : ?>

 <?php

 $ds_product_url = get_permalink($ds_product_id);

 $ds_product_image = $ds_product->get_image(
 'woocommerce_thumbnail',
 array(
 'class' => 'block size-full object-contain',
 'loading' => 'lazy',
 )
 );

 $ds_regular_price = (float) $ds_product->get_regular_price();
 $ds_sale_price = (float) $ds_product->get_sale_price();

 $ds_discount_percent = 0;

 if (
 $ds_product->is_on_sale() &&
 $ds_regular_price > 0 &&
 $ds_sale_price > 0 &&
 $ds_sale_price < $ds_regular_price
 ) {

 $ds_discount_percent = (int) round(
 (($ds_regular_price - $ds_sale_price) / $ds_regular_price) * 100
 );

 }

 $ds_add_url = $ds_simple_ajax
 ? $ds_product->add_to_cart_url()
 : $ds_product_url;

 ?>


 <!-- PRODUCT OVERLAY AT VIDEO BOTTOM -->
 


<!-- MINIMAL WHITE-WASH PRODUCT OVERLAY -->
<div data-ds-vs-product-overlay class="absolute inset-x-0 bottom-[12px] z-10 px-3 sm:px-3.5">

 <!-- SMALL LOCAL GRADIENT: ONLY BEHIND PRODUCT -->
 <div class="pointer-events-none absolute inset-x-0 -bottom-[12px] h-[112px] bg-gradient-to-t from-white/90 via-white/55 to-transparent"></div>

 <div data-ds-vs-product-content class="relative flex items-center gap-2.5 sm:gap-3">

 <!-- PRODUCT IMAGE -->
 <a
 href="<?php echo esc_url($ds_product_url); ?>"
 aria-label="<?php echo esc_attr($ds_product->get_name()); ?>"
 class="flex size-[48px] shrink-0 items-center justify-center rounded-lg overflow-hidden sm:size-[54px]"
 >
 <?php echo wp_kses_post($ds_product_image); ?>
 </a>


 <!-- PRODUCT NAME AND PRICE -->
 <div class="min-w-0 flex-1">

 <a
 href="<?php echo esc_url($ds_product_url); ?>"
 class="line-clamp-2 block text-[11px] font-semibold leading-snug text-[#342344] no-underline transition-colors hover:text-[#5B40A1] sm:text-xs"
 >
 <?php echo esc_html($ds_product->get_name()); ?>
 </a>

 <div class="mt-1.5 flex flex-wrap items-center gap-x-1.5 gap-y-1 text-[11px] font-semibold text-[#342344] sm:text-xs [&_del]:text-[9px] [&_del]:font-normal [&_del]:text-[#92889D] [&_ins]:text-[#342344] [&_ins]:no-underline">

 <?php echo wp_kses_post($ds_product->get_price_html()); ?>

 <?php if ($ds_discount_percent > 0) : ?>

 <span class="text-[9px] font-semibold text-[#398B50]">
 <?php echo esc_html($ds_discount_percent); ?>% OFF
 </span>

 <?php endif; ?>

 </div>

 </div>


 <!-- CART ICON -->
 <?php if ($ds_product_available) : ?>

 <a
 href="<?php echo esc_url($ds_add_url); ?>"
 data-quantity="1"
 data-product_id="<?php echo esc_attr($ds_product_id); ?>"
 data-product_sku="<?php echo esc_attr($ds_product->get_sku()); ?>"
 data-product_type="<?php echo esc_attr($ds_product->get_type()); ?>"
 rel="nofollow"
 aria-label="<?php echo esc_attr(($ds_simple_ajax ? 'Add ' : 'Choose options for ') . $ds_product->get_name()); ?>"
 title="<?php echo esc_attr($ds_simple_ajax ? 'Add to Cart' : 'Choose Options'); ?>"
 class="ds-vs-cart-icon flex size-10 shrink-0 items-center justify-center rounded-lg bg-[#bda7f4] text-white no-underline transition-all duration-200 hover:scale-105 hover:bg-[#49327F] active:scale-95 sm:size-11 <?php echo $ds_simple_ajax ? 'add_to_cart_button ajax_add_to_cart' : ''; ?>"
 >

 <svg
 class="size-5"
 viewBox="0 0 24 24"
 fill="none"
 stroke="currentColor"
 stroke-width="1.7"
 stroke-linecap="round"
 stroke-linejoin="round"
 aria-hidden="true"
 >
 <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h9.1a2 2 0 0 0 2-1.6L22 7H6"/>
 <circle cx="10" cy="21" r="1"/>
 <circle cx="19" cy="21" r="1"/>
 <path d="M12 9v6m-3-3h6"/>
 </svg>

 </a>

 <?php endif; ?>

 </div>

</div>





 <?php elseif (current_user_can('manage_woocommerce')) : ?>

 <!-- ADMIN-ONLY MAPPING NOTICE -->
 <div class="absolute inset-x-2 bottom-2 z-10 rounded-lg bg-[#EDECFA]/95 p-3 text-[10px] text-[#78658C] shadow-lg backdrop-blur-lg">

 Assign a valid WooCommerce product ID to video <?php echo esc_html($ds_video_index + 1); ?>.

 </div>

 <?php endif; ?>


 </div>

 </article>

 <?php endforeach; ?>


 </div>

 </div>


 <!-- GALLERY FOOTER -->
 <div class="mt-5 flex items-center justify-between gap-4 sm:mt-6">

 <span class="flex items-center gap-2 text-[8px] font-bold uppercase tracking-[1.4px] text-[#78658C] sm:text-[9px]">
 SWIPE TO DISCOVER
 <span class="text-sm text-[#5B40A1]">→</span>
 </span>

 <div class="h-[2px] w-[30%] max-w-[240px] overflow-hidden rounded-full bg-[#D8D2EA]">

 <span
 class="ds-vs-progress-fill block h-full w-0 rounded-full bg-[#5B40A1] transition-[width] duration-200"
 aria-hidden="true"
 ></span>

 </div>

 </div>

 </div>


 <!-- FULL-SCREEN VIDEO VIEWER: opened only when a video is clicked or tapped. -->
 <div
 data-ds-vs-modal
 hidden
 aria-hidden="true"
 role="dialog"
 aria-modal="true"
 aria-label="Full-screen shoppable video viewer"
 tabindex="-1"
 class="fixed inset-0 z-[99999] flex items-center justify-center bg-black/90 p-0 sm:p-4"
 >
 <div class="relative flex h-full w-full items-center justify-center">

 <button
 type="button"
 data-ds-vs-modal-close
 aria-label="Close video viewer"
 class="absolute right-3 top-3 z-50 flex size-10 items-center justify-center rounded-lg bg-white/15 text-white shadow-lg transition hover:bg-white/25 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
 >
 <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
 <path d="M18 6 6 18M6 6l12 12"/>
 </svg>
 </button>

 <button
 type="button"
 data-ds-vs-modal-prev
 aria-label="Previous video"
 class="absolute left-2 top-1/2 z-40 flex size-10 -translate-y-1/2 items-center justify-center rounded-lg bg-white/90 text-[#342344] shadow-lg transition hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#BDA7F4] sm:left-4 sm:size-11"
 >
 <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
 <path d="M15 18 9 12l6-6"/>
 </svg>
 </button>

 <div class="relative h-[100dvh] max-h-[900px] w-full max-w-[480px] overflow-hidden rounded-lg bg-black sm:h-[min(92dvh,900px)] sm:w-[min(88vw,480px)]">
 <div
 data-ds-vs-modal-video-container
 class="absolute inset-0 overflow-hidden rounded-lg"
 ></div>

 <div
 data-ds-vs-modal-product
 class="absolute inset-x-0 bottom-0 z-20 bg-gradient-to-t from-white/95 via-white/85 to-transparent px-3 pb-3 pt-12"
 ></div>


 </div>

 <button
 type="button"
 data-ds-vs-modal-next
 aria-label="Next video"
 class="absolute right-2 top-1/2 z-40 flex size-10 -translate-y-1/2 items-center justify-center rounded-lg bg-white/90 text-[#342344] shadow-lg transition hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#BDA7F4] sm:right-4 sm:size-11"
 >
 <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
 <path d="m9 18 6-6-6-6"/>
 </svg>
 </button>

 </div>
 </div>

 </div>

</section>


<!-- VIEWPORT-BASED VIDEO LOADING + STAGGERED AUTOPLAY + CAROUSEL -->
<script>
(function () {

 'use strict';

 function initDsShoppableVideos() {

 document.querySelectorAll('[data-ds-vs-gallery]').forEach(function (gallery) {

 if (gallery.dataset.initialized === 'true') return;

 var viewport = gallery.querySelector('.ds-vs-viewport');

 var cards = Array.prototype.slice.call(
 gallery.querySelectorAll('.ds-vs-card')
 );

 var previous = gallery.querySelector('.ds-vs-prev');
 var next = gallery.querySelector('.ds-vs-next');
 var current = gallery.querySelector('.ds-vs-current');
 var progress = gallery.querySelector('.ds-vs-progress-fill');

 if (!viewport || !cards.length) return;

 gallery.dataset.initialized = 'true';

 var videos = cards.map(function (card) {
 return card.querySelector('.ds-vs-video');
 });

 // Reuse the actual gallery video element inside the modal.
 // This preserves its already-buffered media and avoids assigning the same
 // large MP4 URL to a second video element when the viewer opens.
 var activeIndex = 0;
 var modal = gallery.parentElement.querySelector('[data-ds-vs-modal]');
 var modalVideoContainer = modal ? modal.querySelector('[data-ds-vs-modal-video-container]') : null;
 var modalVideo = null;
 var modalVideoRestore = null;
 var modalProduct = modal ? modal.querySelector('[data-ds-vs-modal-product]') : null;
 var modalPrevious = modal ? modal.querySelector('[data-ds-vs-modal-prev]') : null;
 var modalNext = modal ? modal.querySelector('[data-ds-vs-modal-next]') : null;
 var modalClose = modal ? modal.querySelector('[data-ds-vs-modal-close]') : null;
 var modalCount = modal ? modal.querySelector('[data-ds-vs-modal-count]') : null;
 var modalOpen = false;
 var lastFocusedElement = null;

 function restoreModalVideo() {
 if (!modalVideo || !modalVideoRestore) return;

 var video = modalVideo;
 var restore = modalVideoRestore;

 video.pause();
 video.className = restore.className;
 video.controls = restore.controls;
 video.muted = restore.muted;
 video.defaultMuted = restore.defaultMuted;
 video.volume = restore.volume;
 video.playsInline = restore.playsInline;
 video.preload = restore.preload;
 if (restore.role !== null) video.setAttribute('role', restore.role);
 else video.removeAttribute('role');
 if (restore.tabindex !== null) video.setAttribute('tabindex', restore.tabindex);
 else video.removeAttribute('tabindex');

 if (restore.parent && restore.parent.isConnected) {
     if (restore.nextSibling && restore.nextSibling.parentNode === restore.parent) {
         restore.parent.insertBefore(video, restore.nextSibling);
     } else {
         restore.parent.appendChild(video);
     }
 }

 modalVideo = null;
 modalVideoRestore = null;
 }

 function loadModalVideo(index) {
 if (!modal || !modalVideoContainer || !cards.length) return;

 // Wrap navigation so Previous/Next can move through every video.
 activeIndex = (index + cards.length) % cards.length;

 // Return the previously displayed video to its original gallery card.
 if (modalVideo) {
     restoreModalVideo();
 }

 var card = cards[activeIndex];
 var sourceVideo = videos[activeIndex];
 var sourceElement = sourceVideo ? sourceVideo.querySelector('source') : null;
 if (!sourceVideo || !sourceElement) return;

 // Load the source only if this gallery card has not been loaded before.
 // Do not call load() again for an already-buffering/loaded video.
 if (sourceVideo.dataset.loaded !== 'true') {
     var lazyUrl = sourceElement.getAttribute('data-src');
     if (lazyUrl) {
         sourceElement.src = lazyUrl;
         sourceVideo.dataset.loaded = 'true';
         sourceVideo.preload = 'auto';
         sourceVideo.load();
     }
 }

 // Remember where and how the inline video was displayed.
 modalVideoRestore = {
     parent: sourceVideo.parentNode,
     nextSibling: sourceVideo.nextSibling,
     className: sourceVideo.className,
     controls: sourceVideo.controls,
     muted: sourceVideo.muted,
     defaultMuted: sourceVideo.defaultMuted,
     volume: sourceVideo.volume,
     playsInline: sourceVideo.playsInline,
     preload: sourceVideo.preload,
     role: sourceVideo.getAttribute('role'),
     tabindex: sourceVideo.getAttribute('tabindex')
 };

 sourceVideo.pause();
 sourceVideo.className = 'ds-vs-video absolute inset-0 size-full rounded-lg object-contain';
 sourceVideo.controls = true;
 sourceVideo.muted = false;
 sourceVideo.defaultMuted = false;
 sourceVideo.volume = 1;
 sourceVideo.playsInline = true;
 sourceVideo.removeAttribute('role');
 sourceVideo.removeAttribute('tabindex');

 modalVideoContainer.appendChild(sourceVideo);
 modalVideo = sourceVideo;

 // Keep the product details and cart action from the matching gallery card.
 if (modalProduct) {
     modalProduct.replaceChildren();
     var productContent = card.querySelector('[data-ds-vs-product-content]');
     if (productContent) {
         modalProduct.appendChild(productContent.cloneNode(true));
     }
 }

 if (modalCount) {
     modalCount.textContent =
         String(activeIndex + 1).padStart(2, '0') +
         ' / ' +
         String(cards.length).padStart(2, '0');
 }

 // Reuse the same video element and its existing buffer. Calling play() in
 // the click handler lets the browser begin playback without a second fetch.
 var playPromise = sourceVideo.play();
 if (playPromise && typeof playPromise.catch === 'function') {
     playPromise.catch(function () {
         // If audible autoplay is restricted, native video controls remain available.
     });
 }
 }

 function openModal(index) {
 if (!modal || !modalVideoContainer) return;

 lastFocusedElement = document.activeElement;
 modalOpen = true;
 modal.hidden = false;
 modal.removeAttribute('hidden');
 modal.setAttribute('aria-hidden', 'false');
 document.body.classList.add('overflow-hidden');

 // Pause all other inline videos. The selected video is moved into the modal.
 videos.forEach(function (video) {
     if (video) video.pause();
 });

 loadModalVideo(index);

 if (modalClose) modalClose.focus();
 }

 function closeModal() {
 if (!modal || !modalOpen) return;

 modalOpen = false;
 restoreModalVideo();

 if (modalProduct) modalProduct.replaceChildren();

 modal.hidden = true;
 modal.setAttribute('aria-hidden', 'true');
 document.body.classList.remove('overflow-hidden');

 // Resume only gallery videos that were already visible.
 visibleVideos.forEach(function (video) {
     tryPlay(video);
 });

 loadNextVideo();

 if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
     lastFocusedElement.focus();
 }
 }

 videos.forEach(function (video, index) {
 if (!video) return;

 video.style.cursor = 'pointer';
 video.setAttribute('tabindex', '0');
 video.setAttribute('role', 'button');
 video.setAttribute('aria-label', 'Open video ' + (index + 1) + ' in full view');

 video.addEventListener('click', function () {
 if (!modalOpen) openModal(index);
 });

 video.addEventListener('keydown', function (event) {
 if (modalOpen) return;
 if (event.key === 'Enter' || event.key === ' ') {
 event.preventDefault();
 openModal(index);
 }
 });
 });

 if (modalPrevious) {
 modalPrevious.addEventListener('click', function () {
 loadModalVideo(activeIndex - 1);
 });
 }

 if (modalNext) {
 modalNext.addEventListener('click', function () {
 loadModalVideo(activeIndex + 1);
 });
 }

 if (modalClose) {
 modalClose.addEventListener('click', closeModal);
 }

 if (modal) {
 modal.addEventListener('click', function (event) {
 if (event.target === modal) closeModal();
 });

 document.addEventListener('keydown', function (event) {
 if (!modalOpen) return;

 if (event.key === 'Escape') {
 closeModal();
 } else if (event.key === 'ArrowLeft') {
 loadModalVideo(activeIndex - 1);
 } else if (event.key === 'ArrowRight') {
 loadModalVideo(activeIndex + 1);
 }
 });
 }

 var scrollFrame = null;

 var visibleVideos = new Set();
 var pendingVideos = [];
 var queuedVideos = new Set();

 var queueTimer = null;


 // PLAY VIDEO WHEN READY.
 function tryPlay(video) {

 if (
 !video ||
 document.hidden ||
 modalOpen ||
 !visibleVideos.has(video)
 ) {
 return;
 }

 if (video.readyState < 2) return;

 // Keep autoplay muted unless the user explicitly enabled audio.
 var audioEnabled = video.dataset.dsAudioEnabled === 'true';
 video.muted = !audioEnabled;
 video.defaultMuted = !audioEnabled;
 video.playsInline = true;

 var promise = video.play();

 if (promise && typeof promise.catch === 'function') {
 promise.catch(function () {
 // Browser autoplay policy may prevent playback.
 });
 }

 }


 // LOAD ONE VIDEO AT A TIME.
 function loadNextVideo() {

 if (queueTimer || document.hidden || modalOpen) return;

 var video = pendingVideos.shift();

 if (!video) return;

 if (!visibleVideos.has(video)) {

 queuedVideos.delete(video);
 loadNextVideo();
 return;

 }

 if (video.dataset.loaded === 'true') {

 queuedVideos.delete(video);
 tryPlay(video);
 loadNextVideo();
 return;

 }

 var source = video.querySelector('source[data-src]');

 if (!source) {

 queuedVideos.delete(video);
 loadNextVideo();
 return;

 }

 // Attach the playback listener before starting the download.
 video.addEventListener('canplay', function () {
 tryPlay(video);
 });

 source.src = source.dataset.src;

 video.dataset.loaded = 'true';
 video.preload = 'auto';

 video.load();

 queuedVideos.delete(video);

 // Stagger requests instead of starting all downloads together.
 queueTimer = window.setTimeout(function () {
 queueTimer = null;
 loadNextVideo();
 }, 850);

 }


 // ADD VISIBLE VIDEO TO THE LOADING QUEUE.
 function enqueueVideo(video) {

 if (!video) return;

 visibleVideos.add(video);

 if (modalOpen) return;

 if (video.dataset.loaded === 'true') {

 tryPlay(video);
 return;

 }

 if (queuedVideos.has(video)) return;

 queuedVideos.add(video);
 pendingVideos.push(video);

 loadNextVideo();

 }


 // PAUSE VIDEO WHEN IT LEAVES VIEW.
 function pauseVideo(video) {

 if (!video) return;

 if (!video.paused) {
 video.pause();
 }

 }


 // ACTIVE CARD.
 function getActiveIndex() {

 var viewportRect = viewport.getBoundingClientRect();
 var center = viewportRect.left + viewportRect.width / 2;

 var closestIndex = 0;
 var closestDistance = Infinity;

 cards.forEach(function (card, index) {

 var rect = card.getBoundingClientRect();

 var distance = Math.abs(
 (rect.left + rect.width / 2) - center
 );

 if (distance < closestDistance) {
 closestDistance = distance;
 closestIndex = index;
 }

 });

 return closestIndex;

 }


 // UPDATE CONTROLS.
 function updateControls() {

 var maxScroll = Math.max(
 0,
 viewport.scrollWidth - viewport.clientWidth
 );

 var scroll = Math.max(
 0,
 Math.min(viewport.scrollLeft, maxScroll)
 );

 activeIndex = getActiveIndex();

 if (current) {
 current.textContent = String(activeIndex + 1).padStart(2, '0');
 }

 if (progress) {
 progress.style.width = maxScroll > 2
 ? Math.max(8, (scroll / maxScroll) * 100) + '%'
 : '100%';
 }

 if (previous) {
 previous.disabled = scroll <= 2;
 }

 if (next) {
 next.disabled = scroll >= maxScroll - 2;
 }

 }


 // CAROUSEL NAVIGATION.
 function moveTo(index) {

 index = Math.max(
 0,
 Math.min(index, cards.length - 1)
 );

 var card = cards[index];

 if (!card) return;

 var cardRect = card.getBoundingClientRect();
 var viewportRect = viewport.getBoundingClientRect();

 var target = viewport.scrollLeft +
 (cardRect.left - viewportRect.left) -
 (viewport.clientWidth - cardRect.width) / 2;

 viewport.scrollTo({
 left: Math.max(0, target),
 behavior: 'smooth'
 });

 }


 if (previous) {
 previous.addEventListener('click', function () {
 moveTo(activeIndex - 1);
 });
 }

 if (next) {
 next.addEventListener('click', function () {
 moveTo(activeIndex + 1);
 });
 }


 // DETECT VISIBLE VIDEOS.
 if ('IntersectionObserver' in window) {

 var observer = new IntersectionObserver(

 function (entries) {

 entries.forEach(function (entry) {

 var video = entry.target;

 if (entry.isIntersecting && entry.intersectionRatio >= 0.15) {

 enqueueVideo(video);

 } else {

 visibleVideos.delete(video);
 pauseVideo(video);

 }

 });

 },

 {
 root: null,
 threshold: [0, 0.15, 0.4, 0.7],
 rootMargin: '0px'
 }

 );


 videos.forEach(function (video) {

 if (video) {
 observer.observe(video);
 }

 });

 } else {

 videos.forEach(function (video) {
 enqueueVideo(video);
 });

 }


 // HORIZONTAL SCROLL.
 viewport.addEventListener('scroll', function () {

 if (scrollFrame) return;

 scrollFrame = window.requestAnimationFrame(function () {

 scrollFrame = null;

 updateControls();

 });

 }, { passive: true });


 // TAB VISIBILITY.
 document.addEventListener('visibilitychange', function () {

 if (document.hidden) {

 videos.forEach(pauseVideo);
 if (modalVideo) modalVideo.pause();

 } else if (!modalOpen) {

 visibleVideos.forEach(tryPlay);
 loadNextVideo();

 }

 });


 // WINDOW RESIZE.
 window.addEventListener('resize', function () {

 updateControls();

 }, { passive: true });


 // INITIALISATION.
 updateControls();

 });

 }


 if (document.readyState === 'loading') {

 document.addEventListener(
 'DOMContentLoaded',
 initDsShoppableVideos,
 { once: true }
 );

 } else {

 initDsShoppableVideos();

 }

})();
</script>
