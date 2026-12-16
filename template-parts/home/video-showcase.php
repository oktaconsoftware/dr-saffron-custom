
<?php
/**
 * Dr. Saffron — Modern Shoppable Video Gallery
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
| VIDEO AND PRODUCT CONFIGURATION
|--------------------------------------------------------------------------
| Assign the actual WooCommerce product ID to each video.
| Product information is automatically fetched from WooCommerce.
*/

$ds_video_items = array(

    array(
        'video'       => 'bodywash.mp4',
        'title'       => 'Our Skincare Ritual',
        'description' => 'Make skincare part of your everyday routine.',
        'product_id'  => 27,
    ),

    array(
        'video'       => 'fashwash2.mp4',
        'title'       => 'Glow Every Day',
        'description' => 'Discover your daily skincare essentials.',
        'product_id'  => 40,
    ),

    array(
        'video'       => 'fashwash.mp4',
        'title'       => 'A Little Self Care',
        'description' => 'Take a moment for yourself.',
        'product_id'  => 40,
    ),

    array(
        'video'       => 'sunscreen.mp4',
        'title'       => 'Meet Your Essentials',
        'description' => 'Explore the Dr. Saffron collection.',
        'product_id'  => 54,
    ),

    array(
        'video'       => 'sunscreen2.mp4',
        'title'       => 'Beauty in Every Detail',
        'description' => 'A closer look at our skincare.',
        'product_id'  => 54,
    ),

);

$ds_video_count = count($ds_video_items);

?>

<!-- DR SAFFRON SHOPPABLE VIDEOS -->
<section
    id="ds-video-stories"
    class="w-full overflow-hidden bg-[#EDECFA] py-9 sm:py-12 lg:py-16"
    aria-label="Dr. Saffron shoppable videos"
>

    <div class="mx-auto w-full max-w-[1800px] px-3 sm:px-6 lg:px-10">


        <!-- SECTION HEADING -->
        <div class="mb-6 flex items-end justify-between gap-3 sm:mb-8">

            <div class="min-w-0">

                <div class="mb-2 flex items-center gap-2">

                    <span class="size-1.5 rounded-full bg-[#5B40A1]"></span>

                    <span class="text-[9px] font-bold uppercase tracking-[1.7px] text-[#5B40A1] sm:text-[10px]">
                        DR. SAFFRON
                    </span>

                </div>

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

                        <strong class="ds-vs-current text-sm text-[#5B40A1]">
                            01
                        </strong>

                        <span>/</span>

                        <span>
                            <?php echo esc_html(str_pad((string) $ds_video_count, 2, '0', STR_PAD_LEFT)); ?>
                        </span>

                    </span>


                    <!-- PREVIOUS -->
                    <button
                        type="button"
                        class="ds-vs-prev flex size-8 items-center justify-center rounded-lg border border-[#D8D2EA] bg-[#EDECFA] text-[#5B40A1] transition-colors hover:border-[#5B40A1] hover:bg-[#5B40A1] hover:text-white disabled:cursor-not-allowed disabled:opacity-30 sm:size-9"
                        aria-label="Previous videos"
                        disabled
                    >

                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5M12 19l-7-7 7-7"/>
                        </svg>

                    </button>


                    <!-- NEXT -->
                    <button
                        type="button"
                        class="ds-vs-next flex size-8 items-center justify-center rounded-lg border border-[#D8D2EA] bg-[#EDECFA] text-[#5B40A1] transition-colors hover:border-[#5B40A1] hover:bg-[#5B40A1] hover:text-white disabled:cursor-not-allowed disabled:opacity-30 sm:size-9"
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

                <div class="ds-vs-track flex w-max min-w-full items-start gap-3.5 sm:gap-4 lg:gap-4">


                    <?php foreach ($ds_video_items as $ds_video_index => $ds_video_item) : ?>

                        <?php

                        $ds_product_id = absint($ds_video_item['product_id']);

                        $ds_product = (
                            $ds_product_id > 0 &&
                            function_exists('wc_get_product')
                        )
                            ? wc_get_product($ds_product_id)
                            : false;

                        ?>


                        <!-- INDIVIDUAL VIDEO CARD -->
                        <article
                            class="ds-vs-card w-[min(78vw,330px)] shrink-0 snap-start sm:w-[min(43vw,300px)] md:w-[min(31vw,290px)] lg:w-[min(23vw,280px)] 2xl:w-[clamp(220px,calc((100vw-160px)/5),320px)]"
                            data-video-index="<?php echo esc_attr($ds_video_index); ?>"
                        >


                            <!-- VIDEO -->
                            <div class="group relative isolate aspect-[9/16] w-full overflow-hidden rounded-xl bg-[#D8D2EA] shadow-sm">

                                <video
                                    class="ds-vs-video absolute inset-0 block size-full object-cover"
                                    autoplay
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


                                <!-- SUBTLE TOP BRAND LABEL -->
                                <div class="pointer-events-none absolute inset-x-0 top-0 z-[2] flex items-center justify-end p-3">

                                    <span class="rounded-full border border-white/20 bg-black/30 px-2.5 py-1.5 text-[8px] font-bold tracking-[1.1px] text-white backdrop-blur-md">
                                        DR. SAFFRON
                                    </span>

                                </div>


                                <!-- VIDEO GRADIENT -->
                                <div class="pointer-events-none absolute inset-0 z-[1] bg-gradient-to-b from-black/10 via-transparent to-black/10"></div>

                            </div>


                            <?php if ($ds_product && $ds_product->exists()) : ?>

                                <?php

                                $ds_product_url = get_permalink($ds_product_id);

                                $ds_product_available = (
                                    $ds_product->is_purchasable() &&
                                    $ds_product->is_in_stock()
                                );

                                $ds_simple_ajax = (
                                    $ds_product->is_type('simple') &&
                                    $ds_product_available
                                );

                                $ds_regular_price = (float) $ds_product->get_regular_price();
                                $ds_sale_price    = (float) $ds_product->get_sale_price();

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

                                $ds_product_image = $ds_product->get_image(
                                    'woocommerce_thumbnail',
                                    array(
                                        'class'   => 'block size-full object-contain',
                                        'loading' => 'lazy',
                                    )
                                );

                                $ds_add_url = $ds_simple_ajax
                                    ? $ds_product->add_to_cart_url()
                                    : $ds_product_url;

                                ?>


                                <!-- PRODUCT INFORMATION -->
                                <div class="mt-2.5 flex min-h-[70px] w-full items-center gap-2.5 [&_a.added_to_cart]:hidden [&_a.wc-forward]:hidden sm:mt-3">


                                    <!-- PRODUCT THUMBNAIL -->
                                    <a
                                        href="<?php echo esc_url($ds_product_url); ?>"
                                        aria-label="<?php echo esc_attr($ds_product->get_name()); ?>"
                                        class="flex size-[62px] shrink-0 items-center justify-center overflow-hidden rounded-lg border border-[#D8D2EA] bg-white p-1 sm:size-[68px]"
                                    >

                                        <?php echo wp_kses_post($ds_product_image); ?>

                                    </a>


                                    <!-- PRODUCT NAME AND PRICE -->
                                    <div class="min-w-0 flex-1">

                                        <a
                                            href="<?php echo esc_url($ds_product_url); ?>"
                                            class="line-clamp-2 block text-[11px] font-semibold leading-[1.45] text-[#342344] no-underline transition-colors hover:text-[#5B40A1] sm:text-xs"
                                        >

                                            <?php echo esc_html($ds_product->get_name()); ?>

                                        </a>


                                        <div class="mt-1.5 flex flex-wrap items-center gap-x-1.5 gap-y-1 text-[11px] leading-none text-[#342344] sm:text-xs [&_del]:text-[9px] [&_del]:font-normal [&_del]:text-[#92889D] [&_ins]:font-bold [&_ins]:text-[#342344] [&_ins]:no-underline [&_.woocommerce-Price-currencySymbol]:text-inherit">

                                            <?php echo wp_kses_post($ds_product->get_price_html()); ?>

                                            <?php if ($ds_discount_percent > 0) : ?>

                                                <span class="text-[9px] font-semibold text-[#398B50]">
                                                    <?php echo esc_html($ds_discount_percent); ?>% OFF
                                                </span>

                                            <?php endif; ?>

                                        </div>

                                    </div>


                                    <!-- COMPACT CART BUTTON -->
                                    <div class="flex shrink-0 items-center text-white justify-center">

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
                                                class="ds-vs-cart-icon flex size-[45px] items-center justify-center rounded-lg bg-[#49327F] text-white no-underline transition-all duration-200 hover:bg-[#49327F] hover:shadow-md active:scale-95 sm:size-[43px] <?php echo $ds_simple_ajax ? 'add_to_cart_button ajax_add_to_cart' : ''; ?>"
                                            >

                                                <svg
                                                    class="size-[22px] sm:size-5"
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

                                        <?php else : ?>

                                            <span
                                                class="flex size-[39px] cursor-not-allowed items-center justify-center rounded-lg bg-[#D8D2EA] text-[#78658C] sm:size-[43px]"
                                                title="Currently unavailable"
                                            >

                                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                                    <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h9.1a2 2 0 0 0 2-1.6L22 7H6"/>
                                                </svg>

                                            </span>

                                        <?php endif; ?>

                                    </div>

                                </div>


                            <?php elseif (current_user_can('manage_woocommerce')) : ?>

                                <!-- ADMIN PRODUCT MAPPING NOTICE -->
                                <div class="mt-3 rounded-lg border border-dashed border-[#D8D2EA] bg-[#EDECFA] p-3 text-[10px] leading-relaxed text-[#78658C]">

                                    Assign a WooCommerce product ID to video <?php echo esc_html($ds_video_index + 1); ?> in this template.

                                </div>

                            <?php endif; ?>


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

    </div>

</section>


<!-- VIDEO AUTOPLAY + CAROUSEL INTERACTIONS -->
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

            var activeIndex = 0;
            var scrollFrame = null;


            // LAZY LOAD VIDEO.
            function loadVideo(video) {

                if (!video || video.dataset.loaded === 'true') return;

                var source = video.querySelector('source[data-src]');

                if (!source) return;

                source.src = source.dataset.src;
                video.dataset.loaded = 'true';
                video.load();

            }


            // PLAY MUTED VIDEO.
            function playVideo(video) {

                if (!video || document.hidden) return;

                loadVideo(video);

                video.muted = true;
                video.defaultMuted = true;
                video.playsInline = true;

                var playPromise = video.play();

                if (playPromise && typeof playPromise.catch === 'function') {
                    playPromise.catch(function () {
                        // Browser/device autoplay restrictions may prevent playback.
                    });
                }

            }


            // PAUSE VIDEO OUTSIDE THE VISIBLE GALLERY AREA.
            function pauseVideo(video) {

                if (video && !video.paused) {
                    video.pause();
                }

            }


            // CHECK HOW MUCH OF EACH VIDEO IS VISIBLE.
            function isVideoVisible(video) {

                if (!video) return false;

                var videoRect = video.getBoundingClientRect();
                var viewportRect = viewport.getBoundingClientRect();

                var visibleLeft = Math.max(videoRect.left, viewportRect.left, 0);
                var visibleRight = Math.min(videoRect.right, viewportRect.right, window.innerWidth);

                var visibleTop = Math.max(videoRect.top, 0);
                var visibleBottom = Math.min(videoRect.bottom, window.innerHeight);

                var visibleWidth = Math.max(0, visibleRight - visibleLeft);
                var visibleHeight = Math.max(0, visibleBottom - visibleTop);

                var totalArea = Math.max(1, videoRect.width * videoRect.height);

                return (visibleWidth * visibleHeight) / totalArea >= 0.15;

            }


            // ALL VISIBLE VIDEOS AUTOPLAY.
            function refreshPlayback() {

                videos.forEach(function (video) {

                    if (!video) return;

                    if (document.hidden) {
                        pauseVideo(video);
                        return;
                    }

                    if (isVideoVisible(video)) {
                        playVideo(video);
                    } else {
                        pauseVideo(video);
                    }

                });

            }


            // FIND THE NEAREST CARD.
            function getActiveIndex() {

                var viewportRect = viewport.getBoundingClientRect();
                var viewportCenter = viewportRect.left + viewportRect.width / 2;

                var closestIndex = 0;
                var closestDistance = Infinity;

                cards.forEach(function (card, index) {

                    var rect = card.getBoundingClientRect();
                    var center = rect.left + rect.width / 2;
                    var distance = Math.abs(center - viewportCenter);

                    if (distance < closestDistance) {
                        closestDistance = distance;
                        closestIndex = index;
                    }

                });

                return closestIndex;

            }


            // UPDATE COUNTER AND ARROWS.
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


            // MOVE TO NEXT/PREVIOUS CARD.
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


            // AUTOPLAY ALL VISIBLE VIDEOS.
            if ('IntersectionObserver' in window) {

                var observer = new IntersectionObserver(

                    function (entries) {

                        entries.forEach(function (entry) {

                            var video = entry.target;

                            if (entry.isIntersecting && entry.intersectionRatio >= 0.15) {

                                playVideo(video);

                            } else {

                                pauseVideo(video);

                            }

                        });

                    },

                    {
                        root: viewport,
                        threshold: [0, 0.15, 0.4, 0.7],
                        rootMargin: '0px'
                    }

                );


                videos.forEach(function (video) {

                    if (video) observer.observe(video);

                });

            } else {

                refreshPlayback();

            }


            // HORIZONTAL SCROLL.
            viewport.addEventListener('scroll', function () {

                if (scrollFrame) return;

                scrollFrame = window.requestAnimationFrame(function () {

                    scrollFrame = null;

                    updateControls();
                    refreshPlayback();

                });

            }, { passive: true });


            // PAGE SCROLL.
            window.addEventListener('scroll', refreshPlayback, { passive: true });


            // PAUSE WHEN TAB IS HIDDEN.
            document.addEventListener('visibilitychange', function () {

                if (document.hidden) {

                    videos.forEach(pauseVideo);

                } else {

                    refreshPlayback();

                }

            });


            // RESPONSIVE RESIZE.
            window.addEventListener('resize', function () {

                updateControls();
                refreshPlayback();

            }, { passive: true });


            // INITIALISE.
            updateControls();
            refreshPlayback();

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
