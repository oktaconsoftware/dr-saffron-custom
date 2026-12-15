
<?php
/**
 * Dr. Saffron — Premium Responsive Product Carousel
 * File: template-parts/home/product-carousel.php
 */

if (!defined('ABSPATH')) {
    exit;
}

$ds_products = [];

$ds_shop_url = function_exists('wc_get_page_permalink')
    ? wc_get_page_permalink('shop')
    : home_url('/shop/');

/* ======================================================
   FETCH PRODUCTS
====================================================== */

if (function_exists('wc_get_products')) {

    $featured_products = wc_get_products([
        'status'   => 'publish',
        'limit'    => 12,
        'featured' => true,
        'orderby'  => 'menu_order',
        'order'    => 'ASC',
    ]);

    $latest_products = wc_get_products([
        'status'  => 'publish',
        'limit'   => 12,
        'orderby' => 'date',
        'order'   => 'DESC',
    ]);

    $seen_products = [];

    foreach (array_merge($featured_products, $latest_products) as $product) {

        if (!$product instanceof WC_Product || !$product->is_visible()) {
            continue;
        }

        $product_id = $product->get_id();

        if (isset($seen_products[$product_id])) {
            continue;
        }

        $ds_products[] = $product;
        $seen_products[$product_id] = true;

        if (count($ds_products) >= 12) {
            break;
        }
    }

    if (!empty($ds_products)) {
        wp_enqueue_script('wc-add-to-cart');
    }
}
?>

<?php if (!empty($ds_products)) : ?>

<section
    id="ds-most-loved"
    class="w-full overflow-hidden bg-white py-10 sm:py-14 lg:py-16"
    aria-labelledby="ds-loved-title"
>

    <div class="mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-10">

        <!-- SECTION HEADER -->
        <div class="mb-7 flex items-end justify-between gap-4 sm:mb-9">

            <div class="min-w-0">

                <span class="mb-2 inline-flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.2em] text-[#6D28D9] sm:text-xs">
                    <span class="size-1.5 rounded-full bg-[#D4A43A]"></span>
                    THE DR. SAFFRON EDIT
                </span>

                <h2
                    id="ds-loved-title"
                    class="font-serif text-[29px] font-medium leading-tight tracking-tight text-[#2E1065] sm:text-4xl lg:text-[46px]"
                >
                    Discover Your
                    <span class="text-[#6D28D9]">Skincare Ritual.</span>
                </h2>

                <p class="mt-2 text-xs leading-6 text-[#78658C] sm:text-sm">
                    Your everyday essentials for naturally radiant skin.
                </p>

            </div>

            <!-- HEADER CONTROLS -->
            <div class="flex shrink-0 items-center gap-2">

                <a
                    href="<?php echo esc_url($ds_shop_url); ?>"
                    class="hidden items-center gap-2 text-sm font-bold text-[#6D28D9] transition hover:text-[#2E1065] sm:inline-flex"
                >
                    View all products
                    <span aria-hidden="true">↗</span>
                </a>

                <button
                    type="button"
                    class="ds-loved-prev flex size-9 items-center justify-center border border-[#E9D5FF] bg-white text-[#2E1065] transition hover:border-[#6D28D9] hover:bg-[#6D28D9] hover:text-white disabled:cursor-not-allowed disabled:opacity-30 sm:size-10"
                    aria-label="Previous products"
                    disabled
                >
                    <svg
                        viewBox="0 0 24 24"
                        class="size-4"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M19 12H5m7 7-7-7 7-7"/>
                    </svg>
                </button>

                <button
                    type="button"
                    class="ds-loved-next flex size-9 items-center justify-center border border-[#E9D5FF] bg-white text-[#2E1065] transition hover:border-[#6D28D9] hover:bg-[#6D28D9] hover:text-white disabled:cursor-not-allowed disabled:opacity-30 sm:size-10"
                    aria-label="Next products"
                >
                    <svg
                        viewBox="0 0 24 24"
                        class="size-4"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M5 12h14m-7-7 7 7-7 7"/>
                    </svg>
                </button>

            </div>

        </div>


        <!-- PRODUCT CAROUSEL -->
        <div class="ds-loved-carousel">

            <div
                class="ds-loved-viewport w-full overflow-x-auto overscroll-x-contain scroll-smooth"
                tabindex="0"
                role="region"
                aria-label="Browse Dr. Saffron products"
            >

                <div class="ds-loved-track flex w-max min-w-full items-stretch gap-3 pb-3 sm:gap-5 lg:gap-6">

                    <?php foreach ($ds_products as $index => $product) : ?>

                        <?php
                        $product_id = $product->get_id();
                        $product_name = $product->get_name();
                        $product_url = get_permalink($product_id);

                        $rating = (float) $product->get_average_rating();
                        $review_count = (int) $product->get_review_count();

                        /* MAIN PRODUCT IMAGE */

                        $product_image = $product->get_image(
                            'woocommerce_single',
                            [
                                'class' => 'ds-main-image block h-full w-full object-contain object-center transition-opacity duration-300',
                                'alt' => $product_name,
                                'loading' => $index === 0 ? 'eager' : 'lazy',
                                'decoding' => 'async',
                            ]
                        );

                        /* SECOND GALLERY IMAGE */

                        $gallery_ids = $product->get_gallery_image_ids();
                        $hover_image = '';

                        if (!empty($gallery_ids)) {

                            $hover_image = wp_get_attachment_image(
                                $gallery_ids[0],
                                'woocommerce_single',
                                false,
                                [
                                    'class' => 'ds-hover-image absolute inset-0 block h-full w-full object-contain object-center opacity-0 transition-opacity duration-300',
                                    'alt' => $product_name,
                                    'loading' => 'lazy',
                                    'decoding' => 'async',
                                ]
                            );
                        }

                        /* DISCOUNT CALCULATION */

                        $discount = 0;

                        $regular_price = (float) $product->get_regular_price();
                        $sale_price = (float) $product->get_sale_price();

                        if (
                            $product->is_on_sale()
                            && $regular_price > 0
                            && $sale_price > 0
                            && $regular_price > $sale_price
                        ) {
                            $discount = (int) round(
                                (($regular_price - $sale_price) / $regular_price) * 100
                            );
                        }

                        /* PRODUCT STATUS */

                        $is_featured = $product->is_featured();

                        /* ADD TO CART */

                        $can_add = $product->is_purchasable()
                            && $product->is_in_stock();

                        $is_ajax = $can_add
                            && $product->is_type('simple')
                            && $product->supports('ajax_add_to_cart');

                        if ($is_ajax) {

                            $button_url = $product->add_to_cart_url();
                            $button_text = __('Add to cart', 'drsaffron-custom');

                        } elseif ($can_add && $product->is_type('variable')) {

                            $button_url = $product_url;
                            $button_text = __('Choose options', 'drsaffron-custom');

                        } else {

                            $button_url = $product_url;
                            $button_text = __('View product', 'drsaffron-custom');
                        }

                        $button_classes = [
                            'button',
                            'ds-loved-cart-button',
                            'product_type_' . $product->get_type(),
                        ];

                        if ($is_ajax) {
                            $button_classes[] = 'add_to_cart_button';
                            $button_classes[] = 'ajax_add_to_cart';
                        }
                        ?>


                        <!-- PRODUCT CARD -->
                        <article class="ds-loved-card flex w-[78vw] max-w-[340px] shrink-0 flex-col bg-white sm:w-[calc((100vw-5rem)/2)] sm:max-w-none lg:w-[calc((min(100vw,1600px)-10rem)/4)]">


                            <!-- PRODUCT IMAGE AREA -->
                            <div class="ds-loved-image-wrap group/image relative isolate aspect-square overflow-hidden bg-[#FAF7FF]">

                                <a
                                    href="<?php echo esc_url($product_url); ?>"
                                    class="relative flex h-full w-full items-center justify-center overflow-hidden p-0"
                                    aria-label="<?php echo esc_attr(sprintf(__('View %s', 'drsaffron-custom'), $product_name)); ?>"
                                >

                                    <!-- MAIN IMAGE -->
                                    <?php echo $product_image; ?>

                                    <!-- SECOND IMAGE ON DESKTOP HOVER -->
                                    <?php if ($hover_image) : ?>

                                        <span class="pointer-events-none absolute inset-0 z-[1] hidden md:block">

                                            <?php echo $hover_image; ?>

                                        </span>

                                    <?php endif; ?>

                                </a>


                                <!-- IMAGE BADGES -->
                                <div class="pointer-events-none absolute left-2 top-2 z-10 flex flex-wrap gap-1.5 sm:left-3 sm:top-3 sm:gap-2">

                                    <?php if ($discount > 0) : ?>

                                        <span class="bg-[#E9A0AA] px-2.5 py-1 text-[9px] font-bold tracking-wide text-white sm:px-3 sm:text-[11px]">
                                            <?php echo esc_html($discount); ?>% OFF
                                        </span>

                                    <?php endif; ?>

                                    <?php if ($is_featured) : ?>

                                        <span class="bg-[#2E1065] px-2.5 py-1 text-[9px] font-bold tracking-wide text-white sm:px-3 sm:text-[11px]">
                                            BESTSELLER
                                        </span>

                                    <?php endif; ?>

                                </div>


                                <!-- DESKTOP HOVER ADD TO CART -->
                                <div class="pointer-events-none invisible absolute inset-x-3 bottom-3 z-20 hidden translate-y-3 opacity-0 transition-all duration-300 ease-out group-hover/image:visible group-hover/image:translate-y-0 group-hover/image:opacity-100 group-focus-within/image:visible group-focus-within/image:translate-y-0 group-focus-within/image:opacity-100 md:block">

                                    <a
                                        href="<?php echo esc_url($button_url); ?>"
                                        data-quantity="1"
                                        data-product_id="<?php echo esc_attr($product_id); ?>"
                                        data-product_sku="<?php echo esc_attr($product->get_sku()); ?>"
                                        class="<?php echo esc_attr(implode(' ', $button_classes)); ?> pointer-events-auto !flex !min-h-[52px] !w-full !items-center !justify-center !gap-3 !border !border-[#E9D5FF] !bg-[#2E1065] !px-5 !py-3 !text-sm !font-bold !tracking-wide !text-white !no-underline !shadow-[0_8px_25px_rgba(46,16,101,0.25)] !transition-colors hover:!border-[#D4A43A] hover:!bg-[#6D28D9] hover:!text-white"
                                        rel="nofollow"
                                        aria-label="<?php echo esc_attr($button_text . ' - ' . $product_name); ?>"
                                    >

                                        <svg
                                            viewBox="0 0 24 24"
                                            class="size-[18px]"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h9.1a2 2 0 0 0 2-1.6L22 7H6"/>
                                            <circle cx="10" cy="21" r="1"/>
                                            <circle cx="19" cy="21" r="1"/>
                                        </svg>

                                        <span>
                                            <?php echo esc_html($button_text); ?>
                                        </span>

                                        <span aria-hidden="true">→</span>

                                    </a>

                                </div>

                            </div>


                            <!-- PRODUCT DETAILS -->
                            <div class="flex flex-1 flex-col pt-3 sm:pt-4">


                                <!-- PRODUCT RATING -->
                                <div class="mb-2 flex min-h-5 flex-wrap items-center gap-1.5 text-[11px] sm:text-sm">

                                    <?php if ($review_count > 0) : ?>

                                        <?php
                                        $rating_html = wc_get_rating_html(
                                            $rating,
                                            $review_count
                                        );
                                        ?>

                                        <?php if ($rating_html) : ?>

                                            <span class="ds-loved-rating inline-flex items-center">
                                                <?php echo wp_kses_post($rating_html); ?>
                                            </span>

                                        <?php endif; ?>

                                        <span class="font-semibold text-[#342344]">
                                            <?php echo esc_html(number_format_i18n($rating, 1)); ?>
                                        </span>

                                        <span class="text-[#78658C]">
                                            (<?php echo esc_html(number_format_i18n($review_count)); ?>
                                            <?php echo $review_count === 1 ? 'Review' : 'Reviews'; ?>)
                                        </span>

                                    <?php else : ?>

                                        <span class="text-[11px] font-medium text-[#927FA5]">
                                            New arrival
                                        </span>

                                    <?php endif; ?>

                                </div>


                                <!-- PRODUCT NAME -->
                                <h3 class="line-clamp-2 min-h-[2.8em] text-[13px] font-semibold leading-[1.4] text-[#342344] sm:text-base sm:leading-6">

                                    <a
                                        href="<?php echo esc_url($product_url); ?>"
                                        class="transition-colors hover:text-[#6D28D9]"
                                    >
                                        <?php echo esc_html($product_name); ?>
                                    </a>

                                </h3>


                                <!-- PRODUCT PRICE -->
                                <div class="mt-2 flex min-h-7 flex-wrap items-center gap-x-2 gap-y-1 text-[15px] font-extrabold text-[#2E1065] sm:text-lg [&_del]:text-xs [&_del]:font-normal [&_del]:text-[#A89BAF] [&_ins]:text-[#2E1065] [&_ins]:no-underline">

                                    <?php echo wp_kses_post($product->get_price_html()); ?>

                                    <?php if ($discount > 0) : ?>

                                        <span class="bg-[#F0E8F7] px-1.5 py-0.5 text-[10px] font-bold text-[#6D28D9] sm:text-xs">
                                            SAVE <?php echo esc_html($discount); ?>%
                                        </span>

                                    <?php endif; ?>

                                </div>


                                <!-- MOBILE ADD TO CART BELOW PRICE -->
                                <div class="mt-3 md:hidden">

                                    <a
                                        href="<?php echo esc_url($button_url); ?>"
                                        data-quantity="1"
                                        data-product_id="<?php echo esc_attr($product_id); ?>"
                                        data-product_sku="<?php echo esc_attr($product->get_sku()); ?>"
                                        class="<?php echo esc_attr(implode(' ', $button_classes)); ?> !flex !min-h-[46px] !w-full !items-center !justify-center !gap-2 !border !border-[#6D28D9] !bg-[#6D28D9] !px-4 !py-3 !text-xs !font-bold !tracking-wide !text-white !no-underline !shadow-[0_5px_15px_rgba(109,40,217,0.16)] !transition-all active:!scale-[0.98] hover:!border-[#2E1065] hover:!bg-[#2E1065] hover:!text-white"
                                        rel="nofollow"
                                        aria-label="<?php echo esc_attr($button_text . ' - ' . $product_name); ?>"
                                    >

                                        <svg
                                            viewBox="0 0 24 24"
                                            class="size-4"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h9.1a2 2 0 0 0 2-1.6L22 7H6"/>
                                            <circle cx="10" cy="21" r="1"/>
                                            <circle cx="19" cy="21" r="1"/>
                                        </svg>

                                        <span>
                                            <?php echo esc_html($button_text); ?>
                                        </span>

                                        <span aria-hidden="true">→</span>

                                    </a>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>


            <!-- CAROUSEL PROGRESS -->
            <div class="mt-5 h-[3px] w-full overflow-hidden bg-[#F0E8F7]">
                <span class="ds-loved-progress-bar block h-full w-0 bg-[#6D28D9] transition-all duration-150"></span>
            </div>


            <!-- MOBILE FOOTER -->
            <div class="mt-3 flex items-center justify-between sm:hidden">

                <a
                    href="<?php echo esc_url($ds_shop_url); ?>"
                    class="text-xs font-bold text-[#6D28D9]"
                >
                    View all products →
                </a>

                <span class="text-[9px] font-semibold tracking-wider text-[#927FA5]">
                    SWIPE TO EXPLORE
                </span>

            </div>

        </div>

    </div>

</section>

<?php endif; ?>


<!-- =====================================================
     CAROUSEL JAVASCRIPT
===================================================== -->

<script>
(function () {

    'use strict';

    function initDsLovedCarousel() {

        document.querySelectorAll('#ds-most-loved').forEach(function (section) {

            if (section.dataset.initialized === 'true') {
                return;
            }

            var viewport = section.querySelector('.ds-loved-viewport');
            var track = section.querySelector('.ds-loved-track');
            var previous = section.querySelector('.ds-loved-prev');
            var next = section.querySelector('.ds-loved-next');
            var progress = section.querySelector('.ds-loved-progress-bar');

            if (!viewport || !track || !previous || !next || !progress) {
                return;
            }

            section.dataset.initialized = 'true';

            var reducedMotion = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;


            /* CARD SCROLL DISTANCE */
            function getStep() {

                var card = track.querySelector('.ds-loved-card');

                if (!card) {
                    return viewport.clientWidth;
                }

                var styles = window.getComputedStyle(track);

                var gap = parseFloat(styles.columnGap || styles.gap) || 0;

                return card.getBoundingClientRect().width + gap;
            }


            /* UPDATE CONTROLS */
            function updateControls() {

                var maxScroll = Math.max(
                    0,
                    viewport.scrollWidth - viewport.clientWidth
                );

                var current = Math.max(
                    0,
                    Math.min(viewport.scrollLeft, maxScroll)
                );

                previous.disabled = current <= 2;

                next.disabled = maxScroll <= 2 || current >= maxScroll - 2;

                progress.style.width = maxScroll > 2
                    ? ((current / maxScroll) * 100) + '%'
                    : '100%';
            }


            /* PREVIOUS */
            previous.addEventListener('click', function () {

                viewport.scrollBy({
                    left: -getStep(),
                    behavior: reducedMotion ? 'auto' : 'smooth'
                });

            });


            /* NEXT */
            next.addEventListener('click', function () {

                viewport.scrollBy({
                    left: getStep(),
                    behavior: reducedMotion ? 'auto' : 'smooth'
                });

            });


            /* SCROLL */
            viewport.addEventListener('scroll', updateControls, {
                passive: true
            });


            /* RESIZE */
            window.addEventListener('resize', updateControls, {
                passive: true
            });


            /* OBSERVE LAYOUT CHANGES */
            if ('ResizeObserver' in window) {

                var observer = new ResizeObserver(updateControls);

                observer.observe(viewport);
                observer.observe(track);
            }


            requestAnimationFrame(updateControls);

        });
    }


    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initDsLovedCarousel,
            { once: true }
        );

    } else {

        initDsLovedCarousel();

    }

})();
</script>
