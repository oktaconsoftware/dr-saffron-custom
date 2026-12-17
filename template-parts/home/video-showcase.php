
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
        'video'       => 'bodywash.MP4',
        'title'       => 'Our Skincare Ritual',
        'product_id'  => 27,
    ),

    array(
        'video'       => 'fashwash2.mp4',
        'title'       => 'Glow Every Day',
        'product_id'  => 40,
    ),

    array(
        'video'       => 'fashwash.MP4',
        'title'       => 'A Little Self Care',
        'product_id'  => 40,
    ),

    array(
        'video'       => 'sunscreen.mp4',
        'title'       => 'Meet Your Essentials',
        'product_id'  => 54,
    ),

    array(
        'video'       => 'sunscreen2.mp4',
        'title'       => 'Everyday Sun Care',
        'product_id'  => 54,
    ),

);

$ds_video_count = count($ds_video_items);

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
                        class="ds-vs-prev flex size-8 items-center justify-center rounded-lg border border-[#D8D2EA] bg-[#EDECFA] text-[#5B40A1] transition hover:border-[#5B40A1] hover:bg-[#5B40A1] hover:text-white disabled:cursor-not-allowed disabled:opacity-30 sm:size-9"
                        aria-label="Previous videos"
                        disabled
                    >
                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5M12 19l-7-7 7-7"/>
                        </svg>
                    </button>

                    <button
                        type="button"
                        class="ds-vs-next flex size-8 items-center justify-center rounded-lg border border-[#D8D2EA] bg-[#EDECFA] text-[#5B40A1] transition hover:border-[#5B40A1] hover:bg-[#5B40A1] hover:text-white disabled:cursor-not-allowed disabled:opacity-30 sm:size-9"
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

                        $ds_product = (
                            $ds_product_id > 0 &&
                            function_exists('wc_get_product')
                        )
                            ? wc_get_product($ds_product_id)
                            : false;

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
    class="ds-vs-card relative w-[min(82vw,320px)] shrink-0 snap-center overflow-hidden"
    data-video-index="<?php echo esc_attr($ds_video_index); ?>"
>


                            <!-- VIDEO FRAME -->
                            <div class="relative isolate aspect-[9/16] w-full overflow-hidden bg-[#D8D2EA]">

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
<div class="absolute inset-x-0 bottom-[12px] z-10 px-3 sm:px-3.5">

    <!-- SMALL LOCAL GRADIENT: ONLY BEHIND PRODUCT -->
    <div class="pointer-events-none absolute inset-x-0 -bottom-[12px] h-[112px] bg-gradient-to-t from-white/90 via-white/55 to-transparent"></div>

    <div class="relative flex items-center gap-2.5 sm:gap-3">

        <!-- PRODUCT IMAGE -->
        <a
            href="<?php echo esc_url($ds_product_url); ?>"
            aria-label="<?php echo esc_attr($ds_product->get_name()); ?>"
            class="flex size-[48px] shrink-0 items-center justify-center  rounded-lg overflow-hidden sm:size-[54px]"
        >
            <?php
            echo wp_kses_post(
                $ds_product->get_image(
                    'woocommerce_thumbnail',
                    array(
                        'class' => 'block size-full object-contain',
                        'loading' => 'lazy',
                    )
                )
            );
            ?>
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
                class="ds-vs-cart-icon flex size-10 shrink-0 items-center justify-center rounded-full bg-[#bda7f4] text-white no-underline transition-all duration-200 hover:scale-105 hover:bg-[#49327F] active:scale-95 sm:size-11 <?php echo $ds_simple_ajax ? 'add_to_cart_button ajax_add_to_cart' : ''; ?>"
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
                                    <div class="absolute inset-x-2 bottom-2 z-10 rounded-lg border border-white/70 bg-[#EDECFA]/95 p-3 text-[10px] text-[#78658C] shadow-lg backdrop-blur-lg">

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

    </div>

</section>


<!-- VIDEO LAZY LOADING + STAGGERED AUTOPLAY + CAROUSEL -->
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

            // CLICK A VIDEO TO ENABLE / DISABLE ITS AUDIO.
            // Only one video can play with sound at a time.
            videos.forEach(function (video) {
                if (!video) return;

                video.style.cursor = 'pointer';
                video.dataset.dsAudioEnabled = 'false';

                video.addEventListener('click', function () {
                    var enableAudio = video.dataset.dsAudioEnabled !== 'true';

                    videos.forEach(function (otherVideo) {
                        if (!otherVideo || otherVideo === video) return;

                        otherVideo.dataset.dsAudioEnabled = 'false';
                        otherVideo.muted = true;
                        otherVideo.defaultMuted = true;
                    });

                    video.dataset.dsAudioEnabled = enableAudio ? 'true' : 'false';
                    video.muted = !enableAudio;
                    video.defaultMuted = !enableAudio;
                    video.playsInline = true;

                    if (enableAudio) {
                        // Ensure the video is in the loading/visible queue.
                        enqueueVideo(video);

                        if (video.readyState >= 2) {
                            var playPromise = video.play();
                            if (playPromise && typeof playPromise.catch === 'function') {
                                playPromise.catch(function () {
                                    // Browser may block audio playback.
                                });
                            }
                        }
                    }
                });
            });

            var activeIndex = 0;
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

                if (queueTimer || document.hidden) return;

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
                        rootMargin: '80px 0px'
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

                } else {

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
