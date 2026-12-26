
<?php
/**
 * Dr. Saffron — Modern Editorial Product Showcase
 * Location: template-parts/home/editorial-products.php
 */

if (!defined('ABSPATH')) {
    exit;
}

$ds_edit_products = array();

$ds_edit_shop_url = function_exists('wc_get_page_permalink')
    ? wc_get_page_permalink('shop')
    : home_url('/shop/');


/* =====================================================
   FETCH FEATURED AND LATEST PRODUCTS
===================================================== */

if (function_exists('wc_get_products')) {

    $ds_edit_featured_products = wc_get_products(array(
        'status'   => 'publish',
        'limit'    => 4,
        'featured' => true,
        'orderby'  => 'menu_order',
        'order'    => 'ASC',
    ));

    if (count($ds_edit_featured_products) < 4) {

        $ds_edit_latest_products = wc_get_products(array(
            'status'  => 'publish',
            'limit'   => 8,
            'orderby' => 'date',
            'order'   => 'DESC',
        ));

        $ds_edit_seen_ids = array();

        foreach ($ds_edit_featured_products as $product) {

            if ($product instanceof WC_Product) {
                $ds_edit_seen_ids[] = $product->get_id();
            }

        }

        foreach ($ds_edit_latest_products as $ds_edit_latest_product) {

            if (!$ds_edit_latest_product instanceof WC_Product) {
                continue;
            }

            if (!in_array($ds_edit_latest_product->get_id(), $ds_edit_seen_ids, true)) {

                $ds_edit_featured_products[] = $ds_edit_latest_product;
                $ds_edit_seen_ids[] = $ds_edit_latest_product->get_id();

            }

            if (count($ds_edit_featured_products) >= 4) {
                break;
            }

        }

    }


    foreach ($ds_edit_featured_products as $ds_edit_product_candidate) {

        if (
            $ds_edit_product_candidate instanceof WC_Product &&
            $ds_edit_product_candidate->is_visible()
        ) {

            $ds_edit_products[] = $ds_edit_product_candidate;

        }

        if (count($ds_edit_products) >= 4) {
            break;
        }

    }


    if (!empty($ds_edit_products)) {
        wp_enqueue_script('wc-add-to-cart');
    }

}


/* =====================================================
   WOOCOMMERCE BUTTON CONFIGURATION
===================================================== */

$ds_edit_get_button = static function ($product) {

    $is_available = (
        $product->is_purchasable() &&
        $product->is_in_stock()
    );

    $is_simple_ajax = (
        $is_available &&
        $product->is_type('simple') &&
        $product->supports('ajax_add_to_cart')
    );


    if (!$is_available) {

        $url = get_permalink($product->get_id());
        $button_text = __('View product', 'woocommerce');

    } elseif ($is_simple_ajax) {

        $url = $product->add_to_cart_url();
        $button_text = __('Add to Cart', 'drsaffron-custom');

    } else {

        $url = get_permalink($product->get_id());

        $button_text = $product->is_type('variable')
            ? __('Choose Options', 'woocommerce')
            : __('View Options', 'woocommerce');

    }


    $classes = array(
        'button',
        'ds-edit-cart-button',
        'product_type_' . $product->get_type(),
    );

    if ($is_simple_ajax) {

        $classes[] = 'add_to_cart_button';
        $classes[] = 'ajax_add_to_cart';

    }


    return array(
        'url'     => $url,
        'text'    => $button_text,
        'classes' => implode(' ', $classes),
        'ajax'    => $is_simple_ajax,
        'available' => $is_available,
    );

};

?>


<?php if (!empty($ds_edit_products)) : ?>

<!-- DR SAFFRON EDITORIAL PRODUCT SHOWCASE -->
<section
    id="ds-editorial-products"
    class="w-full overflow-hidden bg-[#EDECFA] py-10 [&_a.added_to_cart]:hidden [&_a.wc-forward]:hidden"
    aria-labelledby="ds-editorial-title"
    data-interval="5000"
>

    <div class="mx-auto w-full max-w-[1600px] px-3 sm:px-6 lg:px-10 xl:px-12">


        <!-- SECTION HEADER -->
        <header class="mb-6 flex flex-col gap-5 sm:mb-8 lg:mb-10 lg:flex-row lg:items-end lg:justify-between">

            <div class="max-w-3xl">

   


                <h2
                    id="ds-editorial-title"
                    class="m-0 font-serif text-[32px] font-normal leading-[1.12] tracking-tight text-[#342344] sm:text-4xl lg:text-[48px]"
                >
                    Find Your
                    <span class="italic text-[#5B40A1]">Skin Essential.</span>
                </h2>


                <p class="mb-0 mt-2 max-w-xl text-[11px] leading-6 text-[#78658C] sm:text-sm sm:leading-7">
                    Thoughtfully selected skincare essentials to elevate your everyday routine.
                </p>

            </div>



        </header>


        <!-- EDITORIAL CAROUSEL -->
        <div
            data-editorial-carousel
            class="w-full"
        >

            <!-- PRODUCT SLIDE STAGE -->
            <div class="grid grid-cols-1 overflow-hidden" aria-live="off">


                <?php foreach ($ds_edit_products as $ds_edit_index => $ds_edit_product) : ?>

                    <?php

                    $ds_edit_id = $ds_edit_product->get_id();

                    $ds_edit_url = get_permalink($ds_edit_id);

                    $ds_edit_button = $ds_edit_get_button($ds_edit_product);


                    /* PRODUCT DESCRIPTION */

                    $ds_edit_description = $ds_edit_product->get_short_description();

                    if (empty($ds_edit_description)) {
                        $ds_edit_description = $ds_edit_product->get_description();
                    }

                    $ds_edit_description = wp_trim_words(
                        wp_strip_all_tags($ds_edit_description),
                        24,
                        '…'
                    );


                    /* PRODUCT RATING */

                    $ds_edit_rating = (float) $ds_edit_product->get_average_rating();

                    $ds_edit_reviews = (int) $ds_edit_product->get_review_count();

                    $ds_edit_rating_html = $ds_edit_reviews > 0
                        ? wc_get_rating_html($ds_edit_rating, $ds_edit_reviews)
                        : '';


                    /* PRODUCT DISCOUNT */

                    $ds_edit_regular_price = (float) $ds_edit_product->get_regular_price();

                    $ds_edit_sale_price = (float) $ds_edit_product->get_sale_price();

                    $ds_edit_discount = 0;

                    if (
                        $ds_edit_product->is_on_sale() &&
                        $ds_edit_regular_price > 0 &&
                        $ds_edit_sale_price > 0 &&
                        $ds_edit_sale_price < $ds_edit_regular_price
                    ) {

                        $ds_edit_discount = (int) round(
                            (($ds_edit_regular_price - $ds_edit_sale_price) / $ds_edit_regular_price) * 100
                        );

                    }


                    $ds_edit_slide_active = ($ds_edit_index === 0);


                    /* COMPLETE PRODUCT IMAGE */

                    $ds_edit_image = $ds_edit_product->get_image(
                        'woocommerce_single',
                        array(
                            'class'        => 'block size-full max-h-full max-w-full object-contain object-center',
                            'alt'          => $ds_edit_product->get_name(),
                            'loading'      => $ds_edit_slide_active ? 'eager' : 'lazy',
                            'fetchpriority'=> $ds_edit_slide_active ? 'high' : 'low',
                            'decoding'     => 'async',
                            'sizes'        => '(max-width: 1023px) 100vw, 52vw',
                        )
                    );

                    // Do not download hidden carousel slides during the initial page load.
                    if (!$ds_edit_slide_active && $ds_edit_image) {
                        $ds_edit_image = preg_replace_callback(
                            '/\s(src|srcset)=("[^"]*"|\'[^\']*\')/i',
                            static function ($matches) {
                                return ' data-' . $matches[1] . '=' . $matches[2];
                            },
                            $ds_edit_image
                        );

                        $ds_edit_image = str_replace(
                            '<img ',
                            '<img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" ',
                            $ds_edit_image
                        );
                    }

                    ?>


                    <!-- PRODUCT SLIDE -->
                    <article
                        class="<?php echo $ds_edit_slide_active ? 'visible pointer-events-auto translate-x-0 opacity-100' : 'invisible pointer-events-none translate-x-4 opacity-0'; ?> col-start-1 row-start-1 grid min-w-0 grid-cols-1 overflow-hidden transition-[opacity,transform,visibility] duration-500 ease-out lg:grid-cols-[1.05fr_0.95fr]"
                        data-slide-index="<?php echo esc_attr((string) $ds_edit_index); ?>"
                        aria-hidden="<?php echo $ds_edit_slide_active ? 'false' : 'true'; ?>"
                        <?php echo $ds_edit_slide_active ? '' : 'inert'; ?>
                    >


                        <!-- LEFT: PRODUCT IMAGE -->
                        <a
                            href="<?php echo esc_url($ds_edit_url); ?>"
                            aria-label="<?php echo esc_attr(sprintf(__('View %s', 'drsaffron-custom'), $ds_edit_product->get_name())); ?>"
                            tabindex="<?php echo $ds_edit_slide_active ? '0' : '-1'; ?>"
                            class="group relative flex aspect-square min-h-0 w-full items-center justify-center overflow-hidden bg-[#EDECFA] p-0 sm:aspect-[1.05/1] lg:aspect-square"
                        >

                            <!-- PRODUCT IMAGE: NO BORDER, NO PADDING -->
                            <?php echo $ds_edit_image; ?>


                            <!-- PRODUCT BADGE -->
                            <?php if ($ds_edit_discount > 0) : ?>

                                <span class="absolute left-3 top-3 z-10 inline-flex items-center rounded-full bg-[#5B40A1] px-3 py-1.5 text-[9px] font-bold uppercase tracking-wide text-white sm:left-5 sm:top-5 sm:text-[10px]">
                                    <?php echo esc_html($ds_edit_discount); ?>% OFF
                                </span>

                            <?php elseif ($ds_edit_product->is_featured()) : ?>

                                <span class="absolute left-3 top-3 z-10 inline-flex items-center rounded-full bg-[#D4A43A] px-3 py-1.5 text-[9px] font-bold uppercase tracking-wide text-[#342344] sm:left-5 sm:top-5">
                                    Featured Formula
                                </span>

                            <?php endif; ?>


                            <!-- IMAGE INDEX -->
                            <span class="pointer-events-none absolute bottom-3 right-3 text-[9px] font-bold tracking-[1.5px] text-[#5B40A1]/70 sm:bottom-5 sm:right-5">
                                DR. SAFFRON
                                <span class="ml-2 text-[#D4A43A]">
                                    <?php echo esc_html(sprintf('%02d', $ds_edit_index + 1)); ?>
                                </span>
                            </span>

                        </a>


                        <!-- RIGHT: PRODUCT DETAILS -->
                        <div class="flex min-w-0 flex-col justify-between gap-8 bg-[#EDECFA] px-5 py-7 sm:px-8 sm:py-9 lg:px-10 lg:py-12 xl:px-16 xl:py-16">


                            <!-- PRODUCT TOPLINE -->
                            <div class="flex items-center justify-between gap-3">

                                <span class="text-[8px] font-bold uppercase tracking-[1.6px] text-[#5B40A1] sm:text-[10px] sm:tracking-[1.9px]">
                                    CURATED FOR YOUR SKIN
                                </span>

                                <span class="shrink-0 text-xs font-bold tabular-nums text-[#5B40A1] sm:text-sm">
                                    <?php echo esc_html(sprintf('%02d', $ds_edit_index + 1)); ?>

                                    <span class="font-medium text-[#A494B5]">
                                        / <?php echo esc_html(sprintf('%02d', count($ds_edit_products))); ?>
                                    </span>
                                </span>

                            </div>


                            <!-- PRODUCT CONTENT -->
                            <div class="my-auto py-4 sm:py-8 lg:py-10">

                                <!-- SMALL ACCENT -->
                                <div class="mb-5 flex items-center gap-2">

                                    <span class="h-px w-8 bg-[#D4A43A]"></span>

                                    <span class="text-[9px] font-semibold uppercase tracking-[1.4px] text-[#78658C]">
                                        EVERYDAY SKINCARE
                                    </span>

                                </div>


                                <!-- PRODUCT NAME -->
                                <h3 class="m-0 max-w-[600px] font-serif text-[29px] font-normal leading-[1.18] tracking-tight text-[#342344] sm:text-4xl lg:text-[42px] xl:text-[48px]">

                                    <a
                                        href="<?php echo esc_url($ds_edit_url); ?>"
                                        class="text-inherit no-underline transition-colors hover:text-[#5B40A1]"
                                        tabindex="<?php echo $ds_edit_slide_active ? '0' : '-1'; ?>"
                                    >
                                        <?php echo esc_html($ds_edit_product->get_name()); ?>
                                    </a>

                                </h3>


                                <!-- DESCRIPTION -->
                                <?php if (!empty($ds_edit_description)) : ?>

                                    <p class="mb-0 mt-4 max-w-[460px] text-[11px] leading-7 text-[#78658C] sm:mt-5 sm:text-sm sm:leading-8">
                                        <?php echo esc_html($ds_edit_description); ?>
                                    </p>

                                <?php endif; ?>


                                <!-- PRODUCT RATING -->
                                <?php if ($ds_edit_reviews > 0 && $ds_edit_rating_html) : ?>

                                    <div
                                        class="mt-5 flex flex-wrap items-center gap-2 text-[11px] text-[#78658C] [&_.star-rating]:m-0 [&_.star-rating]:text-[#5B40A1]"
                                        aria-label="<?php
                                            echo esc_attr(
                                                sprintf(
                                                    __('%1$s out of 5 from %2$s reviews', 'drsaffron-custom'),
                                                    number_format_i18n($ds_edit_rating, 1),
                                                    number_format_i18n($ds_edit_reviews)
                                                )
                                            );
                                        ?>"
                                    >

                                        <?php echo wp_kses_post($ds_edit_rating_html); ?>

                                        <span class="font-bold text-[#b073e9]">
                                            <?php echo esc_html(number_format_i18n($ds_edit_rating, 1)); ?>
                                        </span>

                                        <span>
                                            (<?php echo esc_html(number_format_i18n($ds_edit_reviews)); ?> reviews)
                                        </span>

                                    </div>

                                <?php endif; ?>

                            </div>


                            <!-- BOTTOM: PRICE + CART -->
                            <div class="flex flex-col gap-4 border-t border-[#D8D2EA] pt-5 sm:pt-6">


                                <!-- PRICE -->
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-2">

                                    <div class="text-[22px] font-bold text-[#342344] sm:text-2xl lg:text-3xl [&_del]:mr-2 [&_del]:text-sm [&_del]:font-normal [&_del]:text-[#92889D] [&_ins]:text-[#5B40A1] [&_ins]:no-underline">

                                        <?php echo wp_kses_post($ds_edit_product->get_price_html()); ?>

                                    </div>


                                    <?php if ($ds_edit_discount > 0) : ?>

                                        <span class="rounded-full bg-[#5B40A1]/10 px-3 py-1.5 text-[9px] font-bold text-[#5B40A1] sm:text-[10px]">
                                            SAVE <?php echo esc_html($ds_edit_discount); ?>%
                                        </span>

                                    <?php endif; ?>

                                </div>


                                <!-- ACTIONS -->
                            
<div class="flex flex-wrap items-center gap-3 sm:gap-4">

    <?php if ($ds_edit_button['available']) : ?>

        <!-- COMPACT ADD TO CART -->
        <a
            href="<?php echo esc_url($ds_edit_button['url']); ?>"
            data-quantity="1"
            data-product_id="<?php echo esc_attr($ds_edit_id); ?>"
            data-product_sku="<?php echo esc_attr($ds_edit_product->get_sku()); ?>"
            data-product_type="<?php echo esc_attr($ds_edit_product->get_type()); ?>"
            class="<?php echo esc_attr($ds_edit_button['classes']); ?> inline-flex min-h-[40px] min-w-[145px] items-center justify-center gap-2 rounded-lg bg-[#DEA4F4] px-5 py-2 text-[10px] font-bold tracking-wide text-white no-underline transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#49327F] hover:shadow-md sm:min-h-[42px] sm:min-w-[160px] sm:px-6 sm:py-2 sm:text-xs"
            rel="nofollow"
            aria-label="<?php echo esc_attr($ds_edit_button['text'] . ' ' . $ds_edit_product->get_name()); ?>"
            tabindex="<?php echo $ds_edit_slide_active ? '0' : '-1'; ?>"
        >

            <span>
                <?php echo esc_html($ds_edit_button['text']); ?>
            </span>

            <svg
                class="size-3.5 transition-transform duration-200"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="M5 12h14m-7-7 7 7-7 7"/>
            </svg>

        </a>

    <?php else : ?>

        <span class="inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#D8D2EA] px-5 py-2 text-[10px] font-bold text-[#78658C] sm:text-xs">
            Currently Unavailable
        </span>

    <?php endif; ?>


    <!-- DISCOVER PRODUCT -->
    <a
        href="<?php echo esc_url($ds_edit_url); ?>"
        class="group inline-flex items-center gap-1.5 text-[10px] font-bold text-[#5B40A1] no-underline transition-colors hover:text-[#342344] sm:text-xs"
        tabindex="<?php echo $ds_edit_slide_active ? '0' : '-1'; ?>"
    >
        Discover Product

        <span class="text-sm transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">
            ↗
        </span>

    </a>

</div>


                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>


            </div>


            <?php if (count($ds_edit_products) > 1) : ?>

                <!-- CAROUSEL CONTROLS -->
                <div class="mt-5 flex flex-wrap items-center justify-between gap-4 sm:mt-7">


                    <!-- NAVIGATION -->
                    <div class="flex items-center gap-2">

                        <!-- PREVIOUS -->
                        <button
                            type="button"
                            class="ds-editorial-prev flex size-9 items-center justify-center rounded-lg bg-[#5B40A1]/10 text-[#5B40A1] transition-colors hover:bg-[#5B40A1] hover:text-white sm:size-10"
                            aria-label="Previous product"
                        >

                            <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M19 12H5M12 19l-7-7 7-7"/>
                            </svg>

                        </button>


                        <!-- NEXT -->
                        <button
                            type="button"
                            class="ds-editorial-next flex size-9 items-center justify-center rounded-lg bg-[#5B40A1]/10 text-[#5B40A1] transition-colors hover:bg-[#5B40A1] hover:text-white sm:size-10"
                            aria-label="Next product"
                        >

                            <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14m-7-7 7 7-7 7"/>
                            </svg>

                        </button>


                        <!-- PAUSE / PLAY -->
                        <button
                            type="button"
                            class="ds-editorial-toggle flex size-9 items-center justify-center rounded-lg bg-[#5B40A1]/10 text-[#5B40A1] transition-colors hover:bg-[#5B40A1] hover:text-white sm:size-10"
                            aria-label="Pause automatic product rotation"
                            aria-pressed="false"
                        >

                            <svg class="ds-editorial-pause-icon size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                <path d="M8 5v14M16 5v14"/>
                            </svg>

                            <svg class="ds-editorial-play-icon hidden size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="m8 5 11 7-11 7z"/>
                            </svg>

                        </button>

                    </div>


                    <!-- DOT PAGINATION -->
                    <div class="ds-editorial-pagination flex items-center justify-center gap-2" aria-label="Choose a product">

                        <?php foreach ($ds_edit_products as $ds_edit_dot_index => $ds_edit_dot_product) : ?>

                            <button
                                type="button"
                                class="<?php echo $ds_edit_dot_index === 0 ? 'w-6 bg-[#5B40A1]' : 'w-2 bg-[#CFC4E0]'; ?> ds-editorial-dot h-2 rounded-full transition-all duration-300"
                                data-go-to="<?php echo esc_attr((string) $ds_edit_dot_index); ?>"
                                aria-label="<?php echo esc_attr(sprintf(__('Show product %d', 'drsaffron-custom'), $ds_edit_dot_index + 1)); ?>"
                                aria-current="<?php echo $ds_edit_dot_index === 0 ? 'true' : 'false'; ?>"
                            ></button>

                        <?php endforeach; ?>

                    </div>


                    <!-- ROTATION PROGRESS -->
                    <div class="h-[2px] w-full overflow-hidden rounded-full bg-[#D8D2EA] sm:w-28">

                        <span class="ds-editorial-timer-fill block h-full w-0 rounded-full bg-[#5B40A1]"></span>

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php endif; ?>


<!-- EDITORIAL PRODUCT CAROUSEL JAVASCRIPT -->
<script>
(function () {

    'use strict';

    function initDsEditorialCarousel() {

        document.querySelectorAll('[data-editorial-carousel]').forEach(function (carousel) {

            if (carousel.dataset.initialized === 'true') return;

            var section = carousel.closest('.ds-editorial-section');

            if (!section) {
                section = document.getElementById('ds-editorial-products');
            }

            var slides = Array.prototype.slice.call(
                section ? section.querySelectorAll('[data-slide-index]') : []
            );

            var dots = Array.prototype.slice.call(
                carousel.querySelectorAll('.ds-editorial-dot')
            );

            var previous = carousel.querySelector('.ds-editorial-prev');
            var next = carousel.querySelector('.ds-editorial-next');
            var toggle = carousel.querySelector('.ds-editorial-toggle');
            var timerFill = carousel.querySelector('.ds-editorial-timer-fill');

            if (!section || slides.length < 2 || !previous || !next || !toggle || !timerFill) {
                return;
            }

            carousel.dataset.initialized = 'true';

            var interval = Math.max(
                3000,
                parseInt(section.getAttribute('data-interval'), 10) || 5000
            );

            var activeIndex = 0;
            var timer = null;
            var userPaused = false;
            var pageHidden = document.hidden;
            var sectionVisible = true;
            var remaining = interval;
            var startedAt = 0;


            // STOP TIMER.
            function clearTimer() {

                if (timer) {
                    window.clearTimeout(timer);
                    timer = null;
                }

                if (startedAt) {

                    var elapsed = Date.now() - startedAt;

                    remaining = Math.max(0, remaining - elapsed);

                    startedAt = 0;

                }

            }


            // RESET TIMER VISUAL.
            function resetTimerVisual() {

                timerFill.style.transition = 'none';
                timerFill.style.width = '0%';

                void timerFill.offsetWidth;

            }


            // UPDATE PLAY / PAUSE BUTTON.
            function updatePauseButton() {

                var isPaused = userPaused;

                toggle.classList.toggle('is-paused', isPaused);

                toggle.setAttribute(
                    'aria-pressed',
                    isPaused ? 'true' : 'false'
                );

                toggle.setAttribute(
                    'aria-label',
                    isPaused
                        ? 'Play automatic product rotation'
                        : 'Pause automatic product rotation'
                );

                var pauseIcon = toggle.querySelector('.ds-editorial-pause-icon');
                var playIcon = toggle.querySelector('.ds-editorial-play-icon');

                if (pauseIcon) {
                    pauseIcon.classList.toggle('hidden', isPaused);
                }

                if (playIcon) {
                    playIcon.classList.toggle('hidden', !isPaused);
                }

            }


            // Activate the actual image URL only when a slide is becoming visible.
            function loadSlideImages(slide) {
                if (!slide) return;

                slide.querySelectorAll('img[data-src], img[data-srcset]').forEach(function (image) {
                    if (image.dataset.dsLoaded === 'true') return;

                    if (image.dataset.srcset) {
                        image.setAttribute('srcset', image.dataset.srcset);
                        image.removeAttribute('data-srcset');
                    }

                    if (image.dataset.src) {
                        image.setAttribute('src', image.dataset.src);
                        image.removeAttribute('data-src');
                    }

                    image.dataset.dsLoaded = 'true';
                });
            }

            // Warm only the next slide, after the initial screen has rendered.
            function preloadNextSlideImage() {
                if (slides.length < 2) return;

                var nextSlide = slides[(activeIndex + 1) % slides.length];
                var preload = function () { loadSlideImages(nextSlide); };

                if ('requestIdleCallback' in window) {
                    window.requestIdleCallback(preload, { timeout: 1800 });
                } else {
                    window.setTimeout(preload, 900);
                }
            }

            // UPDATE CURRENT PRODUCT.
            function showSlide(index, resetRotation) {

                activeIndex = (index + slides.length) % slides.length;
                loadSlideImages(slides[activeIndex]);
                preloadNextSlideImage();

                slides.forEach(function (slide, slideIndex) {

                    var active = slideIndex === activeIndex;

                    slide.classList.toggle('visible', active);
                    slide.classList.toggle('invisible', !active);

                    slide.classList.toggle('pointer-events-auto', active);
                    slide.classList.toggle('pointer-events-none', !active);

                    slide.classList.toggle('translate-x-0', active);
                    slide.classList.toggle('translate-x-4', !active);

                    slide.classList.toggle('opacity-100', active);
                    slide.classList.toggle('opacity-0', !active);

                    slide.setAttribute('aria-hidden', active ? 'false' : 'true');

                    if (active) {
                        slide.removeAttribute('inert');
                    } else {
                        slide.setAttribute('inert', '');
                    }

                    slide.querySelectorAll('a, button, input, select, textarea, [tabindex]').forEach(function (element) {
                        element.setAttribute('tabindex', active ? '0' : '-1');
                    });

                });


                // UPDATE DOTS.
                dots.forEach(function (dot, dotIndex) {

                    var active = dotIndex === activeIndex;

                    dot.classList.toggle('w-6', active);
                    dot.classList.toggle('w-2', !active);

                    dot.classList.toggle('bg-[#5B40A1]', active);
                    dot.classList.toggle('bg-[#CFC4E0]', !active);

                    dot.setAttribute('aria-current', active ? 'true' : 'false');

                });


                if (resetRotation !== false) {
                    remaining = interval;
                    scheduleNext();
                }

            }


            // AUTOMATIC ROTATION.
            function scheduleNext() {

                clearTimer();

                if (userPaused || pageHidden || !sectionVisible) {
                    return;
                }

                if (remaining <= 0) {
                    remaining = interval;
                }

                resetTimerVisual();

                timerFill.style.transition =
                    'width ' + remaining + 'ms linear';

                requestAnimationFrame(function () {
                    timerFill.style.width = '100%';
                });

                startedAt = Date.now();

                timer = window.setTimeout(function () {

                    remaining = interval;

                    showSlide(activeIndex + 1, false);

                    scheduleNext();

                }, remaining);

            }


            // PREVIOUS PRODUCT.
            previous.addEventListener('click', function () {

                remaining = interval;

                showSlide(activeIndex - 1, true);

            });


            // NEXT PRODUCT.
            next.addEventListener('click', function () {

                remaining = interval;

                showSlide(activeIndex + 1, true);

            });


            // DIRECT DOT NAVIGATION.
            dots.forEach(function (dot) {

                dot.addEventListener('click', function () {

                    var index = parseInt(
                        dot.getAttribute('data-go-to'),
                        10
                    );

                    if (!Number.isNaN(index)) {

                        remaining = interval;

                        showSlide(index, true);

                    }

                });

            });


            // PAUSE / RESUME.
            toggle.addEventListener('click', function () {

                userPaused = !userPaused;

                updatePauseButton();

                if (userPaused) {

                    clearTimer();

                    timerFill.style.transition = 'none';

                } else {

                    remaining = remaining > 0 ? remaining : interval;

                    scheduleNext();

                }

            });


            // PAUSE WHEN THE BROWSER TAB IS HIDDEN.
            document.addEventListener('visibilitychange', function () {

                pageHidden = document.hidden;

                if (pageHidden) {

                    clearTimer();

                    timerFill.style.transition = 'none';

                } else if (!userPaused && sectionVisible) {

                    scheduleNext();

                }

            });


            // PAUSE WHEN THE SECTION IS OUT OF VIEW.
            if ('IntersectionObserver' in window) {

                var sectionObserver = new IntersectionObserver(function (entries) {

                    entries.forEach(function (entry) {

                        sectionVisible = entry.isIntersecting;

                        if (!sectionVisible) {

                            clearTimer();

                            timerFill.style.transition = 'none';

                        } else if (!userPaused && !pageHidden) {

                            scheduleNext();

                        }

                    });

                }, {
                    threshold: 0.08
                });

                sectionObserver.observe(section);

            }


            // INITIALISE.
            showSlide(0, false);

            updatePauseButton();

            if (!userPaused && !pageHidden) {
                scheduleNext();
            }

        });

    }


    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initDsEditorialCarousel,
            { once: true }
        );

    } else {

        initDsEditorialCarousel();

    }

})();
</script>
