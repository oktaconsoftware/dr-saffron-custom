
<?php
/**
 * Dr. Saffron — Modern Responsive Product Carousel
 * File: template-parts/home/product-carousel.php
 */

if (!defined('ABSPATH')) {
    exit;
}

$ds_products = array();

$ds_shop_url = function_exists('wc_get_page_permalink')
    ? wc_get_page_permalink('shop')
    : home_url('/shop/');


/* =====================================================
   FETCH FEATURED AND LATEST PRODUCTS
===================================================== */

if (function_exists('wc_get_products')) {

    $featured_products = wc_get_products(array(
        'status'   => 'publish',
        'limit'    => 12,
        'featured' => true,
        'orderby'  => 'menu_order',
        'order'    => 'ASC',
    ));

    // Only query latest products when featured products do not fill the carousel.
    $latest_products = array();

    if (count($featured_products) < 12) {
        $latest_products = wc_get_products(array(
            'status'  => 'publish',
            'limit'   => 12,
            'orderby' => 'date',
            'order'   => 'DESC',
        ));
    }

    $seen_products = array();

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

<!-- DR SAFFRON MODERN PRODUCT SHOWCASE -->
<section
    id="ds-most-loved"
    class="w-full overflow-hidden bg-[#EDECFA] py-10 [&_a.added_to_cart]:hidden [&_a.wc-forward]:hidden"
    aria-labelledby="ds-loved-title"
>

    <div class="mx-auto w-full max-w-[1600px] px-3 sm:px-6 lg:px-10 xl:px-12">


        <!-- SECTION HEADER -->
        <div class="mb-6 flex items-end justify-between gap-3 sm:mb-8 lg:mb-10">

            <div class="min-w-0">

               
                <h2
                    id="ds-loved-title"
                    class="m-0 font-serif text-[30px] font-normal leading-tight tracking-tight text-[#342344] sm:text-4xl lg:text-[46px]"
                >
                    Discover Your
                    <span class="italic text-[#5B40A1]">Skincare Ritual.</span>
                </h2>

                <p class="mt-2 max-w-xl text-[11px] leading-6 text-[#78658C] sm:text-sm">
                    Your everyday essentials for naturally radiant skin.
                </p>

            </div>


            <!-- HEADER ACTIONS -->
            <div class="flex shrink-0 items-center gap-2">

                <a
                    href="<?php echo esc_url($ds_shop_url); ?>"
                    class="hidden items-center gap-2 pb-1 text-xs font-bold text-[#5B40A1] transition-colors hover:text-[#342344] sm:inline-flex sm:text-sm"
                >
                    View all products
                    <span class="text-base">↗</span>
                </a>


                <!-- PREVIOUS -->
                <button
                    type="button"
                    class="ds-loved-prev flex size-9 items-center justify-center rounded-lg border border-[#D8D2EA] bg-[#EDECFA] text-[#5B40A1] transition-colors hover:border-[#5B40A1] hover:bg-[#5B40A1] hover:text-white disabled:cursor-not-allowed disabled:opacity-30 sm:size-10"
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


                <!-- NEXT -->
                <button
                    type="button"
                    class="ds-loved-next flex size-9 items-center justify-center rounded-lg border border-[#D8D2EA] bg-[#EDECFA] text-[#5B40A1] transition-colors hover:border-[#5B40A1] hover:bg-[#5B40A1] hover:text-white disabled:cursor-not-allowed disabled:opacity-30 sm:size-10"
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
                class="ds-loved-viewport w-full overflow-x-auto overscroll-x-contain scroll-smooth snap-x snap-mandatory [scrollbar-width:none] [-webkit-overflow-scrolling:touch] [&::-webkit-scrollbar]:hidden"
                tabindex="0"
                role="region"
                aria-label="Browse Dr. Saffron skincare products"
            >

                <div class="ds-loved-track flex w-max min-w-full items-stretch gap-3 pb-3 sm:gap-5 lg:gap-6">


                    <?php foreach ($ds_products as $index => $product) : ?>

                        <?php

                        $product_id   = $product->get_id();
                        $product_name = $product->get_name();
                        $product_url  = get_permalink($product_id);

                        $rating       = (float) $product->get_average_rating();
                        $review_count = (int) $product->get_review_count();

                        /* PRODUCT MAIN IMAGE */

                        $product_image = $product->get_image(
                            'woocommerce_thumbnail',
                            array(
                                'class'        => 'ds-main-image block h-full w-full object-contain object-center transition-opacity duration-300',
                                'alt'          => $product_name,
                                'loading'      => $index === 0 ? 'eager' : 'lazy',
                                'fetchpriority'=> $index === 0 ? 'high' : 'low',
                                'decoding'     => 'async',
                                'sizes'        => '(max-width: 640px) 78vw, (max-width: 1024px) 45vw, 320px',
                            )
                        );


                        /* SECOND PRODUCT IMAGE */

                        $gallery_ids = $product->get_gallery_image_ids();

                        $hover_image = '';

                        if (!empty($gallery_ids)) {

                            $hover_image = wp_get_attachment_image(
                                $gallery_ids[0],
                                'woocommerce_thumbnail',
                                false,
                                array(
                                    'class'        => 'ds-hover-image absolute inset-0 block h-full w-full object-contain object-center opacity-0 transition-opacity duration-300 md:group-hover/image:opacity-100',
                                    'alt'          => $product_name,
                                    'loading'      => 'lazy',
                                    'fetchpriority'=> 'low',
                                    'decoding'     => 'async',
                                    'sizes'        => '(max-width: 640px) 78vw, (max-width: 1024px) 45vw, 320px',
                                )
                            );

                            if ($hover_image) {
                                // Keep gallery image URLs out of the initial page load.
                                $hover_image = preg_replace_callback(
                                    '/\s(src|srcset)=("[^"]*"|\'[^\']*\')/i',
                                    static function ($matches) {
                                        return ' data-' . $matches[1] . '=' . $matches[2];
                                    },
                                    $hover_image
                                );

                                $hover_image = str_replace(
                                    '<img ',
                                    '<img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" ',
                                    $hover_image
                                );
                            }

                        }


                        /* DISCOUNT */

                        $discount      = 0;
                        $regular_price = (float) $product->get_regular_price();
                        $sale_price    = (float) $product->get_sale_price();

                        if (
                            $product->is_on_sale() &&
                            $regular_price > 0 &&
                            $sale_price > 0 &&
                            $regular_price > $sale_price
                        ) {

                            $discount = (int) round(
                                (($regular_price - $sale_price) / $regular_price) * 100
                            );

                        }


                        $is_featured = $product->is_featured();


                        /* ADD TO CART */

                        $can_add = $product->is_purchasable()
                            && $product->is_in_stock();

                        $is_ajax = $can_add
                            && $product->is_type('simple')
                            && $product->supports('ajax_add_to_cart');

                        if ($is_ajax) {

                            $button_url  = $product->add_to_cart_url();
                            $button_text = __('Add to Cart', 'drsaffron-custom');

                        } elseif ($can_add && $product->is_type('variable')) {

                            $button_url  = $product_url;
                            $button_text = __('Choose Options', 'drsaffron-custom');

                        } elseif ($can_add && $product->is_type('grouped')) {

                            $button_url  = $product_url;
                            $button_text = __('View Options', 'drsaffron-custom');

                        } elseif (!$can_add) {

                            $button_url  = $product_url;
                            $button_text = __('View Product', 'drsaffron-custom');

                        } else {

                            $button_url  = $product_url;
                            $button_text = __('View Product', 'drsaffron-custom');

                        }


                        $button_classes = array(
                            'button',
                            'ds-loved-cart-button',
                            'product_type_' . $product->get_type(),
                        );

                        if ($is_ajax) {
                            $button_classes[] = 'add_to_cart_button';
                            $button_classes[] = 'ajax_add_to_cart';
                        }

                        $button_class_string = implode(' ', $button_classes);

                        ?>


                        <!-- PRODUCT CARD -->
                        <article
                            class="ds-loved-card group/product flex w-[78vw] max-w-[340px] shrink-0 snap-start flex-col sm:w-[calc((100vw-5rem)/2)] sm:max-w-none lg:w-[calc((min(100vw,1600px)-10rem)/4)]"
                        >


                            <!-- PRODUCT IMAGE -->
                            <div class="group/image relative isolate aspect-square w-full overflow-hidden rounded-xl bg-[#F6F3FB]" data-ds-product-media>

                                <a
                                    href="<?php echo esc_url($product_url); ?>"
                                    class="relative flex h-full w-full items-center justify-center overflow-hidden p-0"
                                    aria-label="<?php echo esc_attr(sprintf(__('View %s', 'drsaffron-custom'), $product_name)); ?>"
                                >

                                    <?php echo $product_image; ?>

                                    <?php if ($hover_image) : ?>

                                        <?php echo $hover_image; ?>

                                    <?php endif; ?>

                                </a>


                                <!-- PRODUCT BADGES -->
                                <div class="pointer-events-none absolute left-2 top-2 z-10 flex flex-wrap gap-1.5 sm:left-3 sm:top-3">

                                    <?php if ($discount > 0) : ?>

                                        <span class="rounded-md bg-[#5B40A1] px-2.5 py-1 text-[9px] font-bold tracking-wide text-white sm:text-[10px]">
                                            <?php echo esc_html($discount); ?>% OFF
                                        </span>

                                    <?php endif; ?>


                                    <?php if ($is_featured) : ?>

                                        <span class="rounded-md bg-[#D4A43A] px-2.5 py-1 text-[9px] font-bold tracking-wide text-[#342344] sm:text-[10px]">
                                            BESTSELLER
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>


                            <!-- PRODUCT DETAILS -->
                            <div class="flex flex-1 flex-col pt-3 sm:pt-4">


                                <!-- PRODUCT RATING -->
                                <div class="mb-2 flex min-h-5 flex-wrap items-center gap-1.5 text-[11px] sm:text-xs">

                                    <?php if ($review_count > 0) : ?>

                                        <span class="inline-flex items-center [&_.star-rating]:m-0 [&_.star-rating]:text-[#D4A43A]">
                                            <?php
                                            echo wp_kses_post(
                                                wc_get_rating_html($rating, $review_count)
                                            );
                                            ?>
                                        </span>

                                        <span class="font-semibold text-[#342344]">
                                            <?php echo esc_html(number_format_i18n($rating, 1)); ?>
                                        </span>

                                        <span class="text-[#78658C]">
                                            (<?php echo esc_html(number_format_i18n($review_count)); ?>)
                                        </span>

                                    <?php else : ?>

                                        <span class="text-[10px] font-medium text-[#78658C]">
                                            New arrival
                                        </span>

                                    <?php endif; ?>

                                </div>


                                <!-- PRODUCT NAME -->
                                <h3 class="m-0 line-clamp-2 min-h-[2.8em] text-[13px] font-semibold leading-[1.4] text-[#342344] sm:text-base sm:leading-6">

                                    <a
                                        href="<?php echo esc_url($product_url); ?>"
                                        class="no-underline transition-colors duration-200 hover:text-[#5B40A1]"
                                    >
                                        <?php echo esc_html($product_name); ?>
                                    </a>

                                </h3>


                                <!-- PRODUCT PRICE -->
                                <div class="mt-2 flex min-h-7 flex-wrap items-center gap-x-2 gap-y-1 text-[15px] font-bold text-[#342344] sm:text-lg [&_del]:text-xs [&_del]:font-normal [&_del]:text-[#92889D] [&_ins]:text-[#342344] [&_ins]:no-underline">

                                    <?php echo wp_kses_post($product->get_price_html()); ?>


                                    <?php if ($discount > 0) : ?>

                                        <span class="rounded-md bg-[#F1EDF9] px-1.5 py-1 text-[9px] font-bold text-[#5B40A1] sm:text-[10px]">
                                            SAVE <?php echo esc_html($discount); ?>%
                                        </span>

                                    <?php endif; ?>

                                </div>


                                <!-- DESKTOP ADD TO CART
                                     APPEARS BELOW PRICE ON HOVER -->
                                <div class="mt-0 hidden max-h-0 overflow-hidden opacity-0 transition-[max-height,opacity,margin] duration-300 ease-out lg:block lg:group-hover/product:mt-3 lg:group-hover/product:max-h-14 lg:group-hover/product:opacity-100 lg:group-focus-within/product:mt-3 lg:group-focus-within/product:max-h-14 lg:group-focus-within/product:opacity-100">

                                    <?php if ($can_add) : ?>

                                        <a
                                            href="<?php echo esc_url($button_url); ?>"
                                            data-quantity="1"
                                            data-product_id="<?php echo esc_attr($product_id); ?>"
                                            data-product_sku="<?php echo esc_attr($product->get_sku()); ?>"
                                            data-product_type="<?php echo esc_attr($product->get_type()); ?>"
                                            class="<?php echo esc_attr($button_class_string); ?> !flex !min-h-[44px] !w-full !items-center !justify-center !gap-2 !rounded-lg !border-0 !bg-[#5B40A1] !px-3 !py-2.5 !text-xs !font-bold !tracking-wide !text-white !no-underline !transition-colors hover:!bg-[#49327F] hover:!text-white"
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

                                        </a>

                                    <?php else : ?>

                                        <span class="flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#D8D2EA] px-3 text-xs font-bold text-[#78658C]">
                                            Out of Stock
                                        </span>

                                    <?php endif; ?>

                                </div>


                                <!-- MOBILE / TABLET ADD TO CART
                                     ALWAYS VISIBLE BELOW PRICE -->
                                <div class="mt-3 lg:hidden">

                                    <?php if ($can_add) : ?>

                                        <a
                                            href="<?php echo esc_url($button_url); ?>"
                                            data-quantity="1"
                                            data-product_id="<?php echo esc_attr($product_id); ?>"
                                            data-product_sku="<?php echo esc_attr($product->get_sku()); ?>"
                                            data-product_type="<?php echo esc_attr($product->get_type()); ?>"
                                            class="<?php echo esc_attr($button_class_string); ?> !flex !min-h-[43px] !w-full !items-center !justify-center !gap-2 !rounded-lg !border-0 !bg-[#5B40A1] !px-3 !py-2.5 !text-[11px] !font-bold !tracking-wide !text-white !no-underline !transition-colors hover:!bg-[#49327F] hover:!text-white active:!bg-[#49327F]"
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

                                        </a>

                                    <?php else : ?>

                                        <span class="flex min-h-[43px] w-full items-center justify-center rounded-lg bg-[#D8D2EA] px-3 text-xs font-bold text-[#78658C]">
                                            Out of Stock
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>


            <!-- CAROUSEL PROGRESS -->
            <div class="mt-5 h-[2px] w-full overflow-hidden rounded-full bg-[#D8D2EA]">

                <span
                    class="ds-loved-progress-bar block h-full w-0 rounded-full bg-[#5B40A1] transition-all duration-150"
                ></span>

            </div>




        </div>

    </div>

</section>

<?php endif; ?>


<!-- PRODUCT CAROUSEL JAVASCRIPT -->
<script>
(function () {

    'use strict';

    function initDsLovedCarousel() {

        document.querySelectorAll('#ds-most-loved').forEach(function (section) {

            if (section.dataset.initialized === 'true') return;

            var viewport = section.querySelector('.ds-loved-viewport');
            var track = section.querySelector('.ds-loved-track');

            var previous = section.querySelector('.ds-loved-prev');
            var next = section.querySelector('.ds-loved-next');

            var progress = section.querySelector('.ds-loved-progress-bar');

            if (!viewport || !track || !previous || !next || !progress) return;

            section.dataset.initialized = 'true';

            // Load secondary gallery images only on devices with a real hover pointer.
            var canHover = window.matchMedia &&
                window.matchMedia('(hover: hover) and (pointer: fine)').matches;

            if (canHover) {
                section.querySelectorAll('[data-ds-product-media]').forEach(function (media) {
                    var hoverImage = media.querySelector('img.ds-hover-image[data-src], img.ds-hover-image[data-srcset]');
                    if (!hoverImage) return;

                    media.addEventListener('pointerenter', function () {
                        if (hoverImage.dataset.dsLoaded === 'true') return;

                        if (hoverImage.dataset.srcset) {
                            hoverImage.setAttribute('srcset', hoverImage.dataset.srcset);
                            hoverImage.removeAttribute('data-srcset');
                        }

                        if (hoverImage.dataset.src) {
                            hoverImage.setAttribute('src', hoverImage.dataset.src);
                            hoverImage.removeAttribute('data-src');
                        }

                        hoverImage.dataset.dsLoaded = 'true';
                    }, { once: true });
                });
            }

            var reducedMotion = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;


            // CARD WIDTH + GAP
            function getStep() {

                var card = track.querySelector('.ds-loved-card');

                if (!card) {
                    return viewport.clientWidth;
                }

                var styles = window.getComputedStyle(track);

                var gap = parseFloat(styles.columnGap || styles.gap) || 0;

                return card.getBoundingClientRect().width + gap;

            }


            // UPDATE ARROWS AND PROGRESS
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


            // PREVIOUS PRODUCTS
            previous.addEventListener('click', function () {

                viewport.scrollBy({
                    left: -getStep(),
                    behavior: reducedMotion ? 'auto' : 'smooth'
                });

            });


            // NEXT PRODUCTS
            next.addEventListener('click', function () {

                viewport.scrollBy({
                    left: getStep(),
                    behavior: reducedMotion ? 'auto' : 'smooth'
                });

            });


            // TOUCH / TRACKPAD SCROLL
            viewport.addEventListener('scroll', updateControls, {
                passive: true
            });


            // RESPONSIVE RESIZE
            window.addEventListener('resize', updateControls, {
                passive: true
            });


            // OBSERVE CARD / VIEWPORT RESIZING
            if ('ResizeObserver' in window) {

                var observer = new ResizeObserver(updateControls);

                observer.observe(viewport);
                observer.observe(track);

            }


            requestAnimationFrame(updateControls);

        });

    }


    if (document.readyState === 'loading') {

        document.addEventListener('DOMContentLoaded', initDsLovedCarousel, {
            once: true
        });

    } else {

        initDsLovedCarousel();

    }

})();
</script>
