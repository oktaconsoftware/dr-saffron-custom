<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();


$hero_desktop = get_template_directory_uri() . '/assets/images/hero-desktop.png';
$hero_mobile  = get_template_directory_uri() . '/assets/images/hero-mobile.png';

// Change this to your product URL
$hero_product_url = home_url('https://drsaffron.in/shop/bestseller/dr-saffrons-bodywash/');


$ds_loved_products = [];

if (function_exists('wc_get_products')) {

    $ds_loved_products = wc_get_products([
        'status'   => 'publish',
        'limit'    => 12,
        'featured' => true,
        'orderby'  => 'menu_order',
        'order'    => 'ASC',
    ]);

    // Fallback to latest products
    if (empty($ds_loved_products)) {

        $ds_loved_products = wc_get_products([
            'status'  => 'publish',
            'limit'   => 12,
            'orderby' => 'date',
            'order'   => 'DESC',
        ]);
    }
}

?>




<!-- =========================================
     DR SAFFRON HERO SECTION
========================================= -->

<section class="ds-hero-wrapper">

    <!-- HERO BANNER -->
    <div class="ds-fullscreen-hero">

        <a
            href="<?php echo esc_url($hero_product_url); ?>"
            class="ds-fullscreen-hero-link"
            aria-label="Explore Dr. Saffron product"
        >

            <picture class="ds-fullscreen-hero-picture">

                <!-- MOBILE BANNER -->
                <source
                    media="(max-width: 767px)"
                    srcset="<?php echo esc_url($hero_mobile); ?>"
                >

                <!-- DESKTOP BANNER -->
                <img
                    src="<?php echo esc_url($hero_desktop); ?>"
                    alt="Dr. Saffron skincare collection"
                    class="ds-fullscreen-hero-image"
                    fetchpriority="high"
                >

            </picture>

        </a>

    </div>


    <!-- =========================================
         RUNNING ANNOUNCEMENT STRIP
    ========================================== -->

    <div class="ds-running-strip">

        <div class="ds-running-track">

            <!-- FIRST SET -->
            <div class="ds-running-content">

                <span>✨ PREMIUM SKINCARE FOR YOUR SKIN</span>
                <span class="ds-running-separator">✦</span>

                <span>YOUR SKIN DESERVES DAILY SUNSCREEN</span>
                <span class="ds-running-separator">✦</span>

                <span>DISCOVER YOUR DAILY SKINCARE ESSENTIALS</span>
                <span class="ds-running-separator">✦</span>

                <span>✨ PREMIUM SKINCARE FOR YOUR SKIN</span>
                <span class="ds-running-separator">✦</span>

            </div>

            <!-- DUPLICATE SET FOR INFINITE SCROLL -->
            <div class="ds-running-content" aria-hidden="true">

                <span>✨ PREMIUM SKINCARE FOR YOUR SKIN</span>
                <span class="ds-running-separator">✦</span>

                <span>YOUR SKIN DESERVES DAILY SUNSCREEN</span>
                <span class="ds-running-separator">✦</span>

                <span>DISCOVER YOUR DAILY SKINCARE ESSENTIALS</span>
                <span class="ds-running-separator">✦</span>

                <span>✨ PREMIUM SKINCARE FOR YOUR SKIN</span>
                <span class="ds-running-separator">✦</span>

            </div>

        </div>

    </div>

</section>


<style>

/* =========================================
   HERO WRAPPER
========================================= */

.ds-hero-wrapper {
    display: block;
    width: 100%;
    max-width: 100%;
    margin: 0;
    padding: 0;
    overflow: hidden;
}


/* =========================================
   DESKTOP HERO BANNER
   Show Complete Image - No Cropping
========================================= */

.ds-fullscreen-hero {
    display: block;
    position: relative;
    width: 100%;
    height: auto;
    min-height: 0;
    max-height: none;
    margin: 0;
    padding: 0;
    overflow: hidden;
    line-height: 0;
}

.ds-fullscreen-hero-link {
    display: block;
    width: 100%;
    height: auto;
    margin: 0;
    padding: 0;
    line-height: 0;
    text-decoration: none;
}

.ds-fullscreen-hero-picture {
    display: block;
    width: 100%;
    height: auto;
    margin: 0;
    padding: 0;
    line-height: 0;
}

.ds-fullscreen-hero-image {
    display: block;
    width: 100% !important;
    max-width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0;
    object-fit: unset;
    object-position: center center;
    vertical-align: middle;
}


/* =========================================
   RUNNING ANNOUNCEMENT STRIP
========================================= */

.ds-running-strip {
    display: block;
    position: relative;
    width: 100%;
    max-width: 100%;
    margin: 0;
    padding: 14px 0;
    overflow: hidden;
    background: #9740db;
    color: #ffffff;
    white-space: nowrap;
    line-height: normal;
    box-sizing: border-box;
}

.ds-running-track {
    display: flex;
    align-items: center;
    width: max-content;
    max-width: none;
    animation: ds-running-animation 28s linear infinite;
    will-change: transform;
}

.ds-running-content {
    display: flex;
    align-items: center;
    flex-shrink: 0;
    width: max-content;
    gap: 45px;
    padding-right: 45px;
    box-sizing: border-box;
}

.ds-running-content span {
    display: inline-block;
    flex-shrink: 0;
    margin: 0;
    padding: 0;
    color: #ffffff;
    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 1.5px;
    line-height: 1.5;
    text-transform: uppercase;
}

.ds-running-content .ds-running-separator {
    color: #e8c9ff;
    font-size: 15px;
}


/* =========================================
   INFINITE RUNNING ANIMATION
========================================= */

@keyframes ds-running-animation {

    0% {
        transform: translateX(0);
    }

    100% {
        transform: translateX(-50%);
    }

}


/* =========================================
   DESKTOP RESPONSIVE
========================================= */

@media screen and (min-width: 768px) {

    .ds-fullscreen-hero,
    .ds-fullscreen-hero-link,
    .ds-fullscreen-hero-picture {
        height: auto !important;
        min-height: 0 !important;
    }

    .ds-fullscreen-hero-image {
        width: 100% !important;
        height: auto !important;
        object-fit: unset !important;
    }

}


/* =========================================
   MOBILE RESPONSIVE
========================================= */

@media screen and (max-width: 767px) {

    .ds-fullscreen-hero {
        display: block;
        width: 100%;
        height: auto !important;
        min-height: 0 !important;
        max-height: none;
        overflow: hidden;
    }

    .ds-fullscreen-hero-link {
        display: block;
        width: 100%;
        height: auto !important;
    }

    .ds-fullscreen-hero-picture {
        display: block;
        width: 100%;
        height: auto !important;
    }

    .ds-fullscreen-hero-image {
        display: block;
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;
        object-fit: unset !important;
        object-position: center;
    }


    /* MOBILE RUNNING STRIP */

    .ds-running-strip {
        padding: 12px 0;
    }

    .ds-running-content {
        gap: 28px;
        padding-right: 28px;
    }

    .ds-running-content span {
        font-size: 11px;
        letter-spacing: 1px;
    }

    .ds-running-content .ds-running-separator {
        font-size: 13px;
    }

}


/* =========================================
   TABLET RESPONSIVE
========================================= */

@media screen and (min-width: 768px) and (max-width: 1024px) {

    .ds-fullscreen-hero {
        width: 100%;
        height: auto !important;
        min-height: 0 !important;
    }

    .ds-fullscreen-hero-image {
        width: 100% !important;
        height: auto !important;
    }

}


/* =========================================
   PAUSE ANIMATION ON HOVER
========================================= */

.ds-running-strip:hover .ds-running-track {
    animation-play-state: paused;
}


/* =========================================
   ACCESSIBILITY
========================================= */

@media (prefers-reduced-motion: reduce) {

    .ds-running-track {
        animation: none;
        transform: none;
    }

}

</style>





<?php
/* =========================================
   DR SAFFRON PRODUCT SHOWCASE
========================================= */

$ds_loved_products = [];

if (function_exists('wc_get_products')) {

    // Load featured products
    $ds_loved_products = wc_get_products([
        'status'   => 'publish',
        'limit'    => 12,
        'featured' => true,
        'orderby'  => 'menu_order',
        'order'    => 'ASC',
    ]);

    // Fallback to latest products
    if (empty($ds_loved_products)) {

        $ds_loved_products = wc_get_products([
            'status'  => 'publish',
            'limit'   => 12,
            'orderby' => 'date',
            'order'   => 'DESC',
        ]);
    }

    // Load WooCommerce add-to-cart script
    wp_enqueue_script('wc-add-to-cart');
}
?>

<?php if (!empty($ds_loved_products)) : ?>

<!-- =========================================
     DR SAFFRON MOST-LOVED PRODUCTS
========================================= -->

<section class="ds-loved-section" id="ds-most-loved">

    <div class="ds-loved-container">

        <!-- SECTION HEADING -->
        <div class="ds-loved-heading">

            <span class="ds-loved-eyebrow">
                DISCOVER DR. SAFFRON
            </span>

            <h2>Our Most-Loved Formulas</h2>

            <p>
                Discover skincare essentials thoughtfully designed
                for your everyday beauty ritual.
            </p>

        </div>


        <!-- PRODUCT CAROUSEL -->
        <div class="ds-loved-carousel">

            <!-- PREVIOUS ARROW -->
            <button
                type="button"
                class="ds-loved-arrow ds-loved-prev"
                aria-label="Previous products"
                disabled
            >
                &#8592;
            </button>


            <!-- PRODUCT VIEWPORT -->
            <div class="ds-loved-viewport">

                <div class="ds-loved-track">

                    <?php foreach ($ds_loved_products as $ds_loved_index => $ds_loved_product) : ?>

                        <?php
                        if (!($ds_loved_product instanceof WC_Product)) {
                            continue;
                        }

                        /* PRODUCT INFORMATION */

                        $ds_loved_id = $ds_loved_product->get_id();

                        $ds_loved_url = get_permalink($ds_loved_id);

                        $ds_loved_name = $ds_loved_product->get_name();


                        /* PRODUCT DESCRIPTION */

                        $ds_loved_description = $ds_loved_product->get_short_description();

                        if (empty($ds_loved_description)) {
                            $ds_loved_description = $ds_loved_product->get_description();
                        }

                        $ds_loved_description = wp_trim_words(
                            wp_strip_all_tags($ds_loved_description),
                            18,
                            '...'
                        );


                        /* PRODUCT IMAGE */

                        $ds_loved_image = $ds_loved_product->get_image(
                            'woocommerce_single',
                            [
                                'class'    => 'ds-loved-image',
                                'loading'  => $ds_loved_index === 0 ? 'eager' : 'lazy',
                                'decoding' => 'async',
                            ]
                        );


                        /* PRODUCT PRICE */

                        $ds_loved_price = $ds_loved_product->get_price_html();


                        /* PRODUCT RATING */

                        $ds_loved_rating = (float) $ds_loved_product->get_average_rating();

                        $ds_loved_review_count = (int) $ds_loved_product->get_review_count();

                        $ds_loved_rating_html = wc_get_rating_html(
                            $ds_loved_rating,
                            $ds_loved_review_count
                        );


                        /* ADD TO CART */

                        $ds_loved_can_add_to_cart =
                            $ds_loved_product->is_purchasable() &&
                            $ds_loved_product->is_in_stock();

                        $ds_loved_cart_url = $ds_loved_can_add_to_cart
                            ? $ds_loved_product->add_to_cart_url()
                            : $ds_loved_url;

                        $ds_loved_cart_text = $ds_loved_can_add_to_cart
                            ? $ds_loved_product->add_to_cart_text()
                            : __('View Product', 'woocommerce');


                        /* WOO COMMERCE BUTTON CLASSES */

                        $ds_loved_cart_classes = [
                            'button',
                            'ds-loved-cart-button',
                            'product_type_' . $ds_loved_product->get_type(),
                        ];

                        // Simple products can use WooCommerce AJAX
                        if (
                            $ds_loved_can_add_to_cart &&
                            $ds_loved_product->is_type('simple')
                        ) {

                            $ds_loved_cart_classes[] = 'add_to_cart_button';

                            if ($ds_loved_product->supports('ajax_add_to_cart')) {
                                $ds_loved_cart_classes[] = 'ajax_add_to_cart';
                            }
                        }
                        ?>


                        <!-- =================================
                             PRODUCT CARD
                        ================================== -->

                        <article class="ds-loved-card">

                            <!-- PRODUCT IMAGE -->
                            <div class="ds-loved-image-wrapper">

                                <a
                                    href="<?php echo esc_url($ds_loved_url); ?>"
                                    class="ds-loved-image-link"
                                    aria-label="<?php echo esc_attr('View ' . $ds_loved_name); ?>"
                                >

                                    <?php echo $ds_loved_image; ?>

                                </a>


                                <!-- SALE BADGE -->
                                <?php if ($ds_loved_product->is_on_sale()) : ?>

                                    <span class="ds-loved-sale">
                                        SALE
                                    </span>

                                <?php endif; ?>


                                <!-- DESKTOP HOVER ADD TO CART -->
                                <div class="ds-loved-cart-overlay">

                                    <a
                                        href="<?php echo esc_url($ds_loved_cart_url); ?>"
                                        data-quantity="1"
                                        data-product_id="<?php echo esc_attr($ds_loved_id); ?>"
                                        data-product_sku="<?php echo esc_attr($ds_loved_product->get_sku()); ?>"
                                        class="<?php echo esc_attr(implode(' ', $ds_loved_cart_classes)); ?>"
                                        rel="nofollow"
                                        aria-label="<?php echo esc_attr($ds_loved_cart_text . ' ' . $ds_loved_name); ?>"
                                    >

                                        <span class="ds-loved-cart-icon" aria-hidden="true">
                                            +
                                        </span>

                                        <span>
                                            <?php echo esc_html($ds_loved_cart_text); ?>
                                        </span>

                                    </a>

                                </div>

                            </div>


                            <!-- =================================
                                 PRODUCT DETAILS
                            ================================== -->

                            <div class="ds-loved-details">

                                <!-- PRODUCT NAME -->
                                <h3 class="ds-loved-name">

                                    <a href="<?php echo esc_url($ds_loved_url); ?>">
                                        <?php echo esc_html($ds_loved_name); ?>
                                    </a>

                                </h3>


                                <!-- PRODUCT DESCRIPTION -->
                                <?php if (!empty($ds_loved_description)) : ?>

                                    <p class="ds-loved-description">
                                        <?php echo esc_html($ds_loved_description); ?>
                                    </p>

                                <?php else : ?>

                                    <p class="ds-loved-description ds-loved-description-empty">
                                        Discover your new skincare essential.
                                    </p>

                                <?php endif; ?>


                                <!-- PRODUCT RATING -->
                                <?php if ($ds_loved_review_count > 0 && $ds_loved_rating_html) : ?>

                                    <div class="ds-loved-rating">

                                        <span class="ds-loved-stars">
                                            <?php echo wp_kses_post($ds_loved_rating_html); ?>
                                        </span>

                                        <span class="ds-loved-rating-number">
                                            <?php echo esc_html(number_format($ds_loved_rating, 1)); ?>
                                        </span>

                                        <span class="ds-loved-review-count">
                                            (<?php echo esc_html(number_format_i18n($ds_loved_review_count)); ?> Reviews)
                                        </span>

                                    </div>

                                <?php endif; ?>


                                <!-- PRODUCT PRICE -->
                                <div class="ds-loved-price">
                                    <?php echo wp_kses_post($ds_loved_price); ?>
                                </div>


                                <!-- MOBILE COMPACT ADD TO CART -->
                                <div class="ds-loved-mobile-cart">

                                    <a
                                        href="<?php echo esc_url($ds_loved_cart_url); ?>"
                                        data-quantity="1"
                                        data-product_id="<?php echo esc_attr($ds_loved_id); ?>"
                                        data-product_sku="<?php echo esc_attr($ds_loved_product->get_sku()); ?>"
                                        class="<?php echo esc_attr(implode(' ', $ds_loved_cart_classes)); ?>"
                                        rel="nofollow"
                                        aria-label="<?php echo esc_attr($ds_loved_cart_text . ' ' . $ds_loved_name); ?>"
                                    >

                                        <span aria-hidden="true">+</span>

                                        <?php echo esc_html($ds_loved_cart_text); ?>

                                    </a>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>


            <!-- NEXT ARROW -->
            <button
                type="button"
                class="ds-loved-arrow ds-loved-next"
                aria-label="Next products"
            >
                &#8594;
            </button>

        </div>

    </div>

</section>

<?php endif; ?>


<style>

/* =========================================
   SECTION BASE
========================================= */

.ds-loved-section,
.ds-loved-section * {
    box-sizing: border-box;
}

.ds-loved-section {
    display: block;
    width: 100%;
    margin: 0;
    padding: 75px 0 85px;
    overflow: hidden;
    background: #ffffff;
}

.ds-loved-container {
    width: 100%;
    max-width: 1600px;
    margin: 0 auto;
    padding: 0 35px;
}


/* =========================================
   SECTION HEADING
========================================= */

.ds-loved-heading {
    margin: 0 0 48px;
    text-align: center;
}

.ds-loved-eyebrow {
    display: block;
    margin-bottom: 13px;
    color: #9740db;
    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2.5px;
    text-transform: uppercase;
}

.ds-loved-heading h2 {
    margin: 0;
    padding: 0;
    color: #29252b;
    font-family: 'DM Serif Display', serif;
    font-size: clamp(34px, 4vw, 54px);
    font-weight: 400;
    line-height: 1.2;
}

.ds-loved-heading p {
    max-width: 550px;
    margin: 13px auto 0;
    color: #806f82;
    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    line-height: 1.8;
}


/* =========================================
   PRODUCT CAROUSEL
========================================= */

.ds-loved-carousel {
    position: relative;
    width: 100%;
}

.ds-loved-viewport {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
    scroll-behavior: smooth;
    scroll-snap-type: x mandatory;
    scrollbar-width: none;
    -ms-overflow-style: none;
    overscroll-behavior-x: contain;
}

.ds-loved-viewport::-webkit-scrollbar {
    display: none;
}

.ds-loved-track {
    display: flex;
    align-items: flex-start;
    gap: 25px;
    width: 100%;
}


/* =========================================
   PRODUCT CARD
========================================= */

.ds-loved-card {
    position: relative;
    flex: 0 0 calc((100% - 75px) / 4);
    min-width: 0;
    margin: 0;
    padding: 0;
    background: transparent;
    scroll-snap-align: start;
}


/* =========================================
   PRODUCT IMAGE
========================================= */

.ds-loved-image-wrapper {
    position: relative;
    display: block;
    width: 100%;
    aspect-ratio: 1 / 1.04;
    overflow: hidden;
    border-radius: 12px;
    background: #f8f5f9;
}

.ds-loved-image-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    overflow: hidden;
    border-radius: inherit;
}

.ds-loved-image {
    display: block;
    width: 100% !important;
    height: 100% !important;
    max-width: 100% !important;
    max-height: 100%;
    margin: 0 !important;
    padding: 0;
    border: 0;
    border-radius: inherit;
    object-fit: contain !important;
    object-position: center;
    transition: transform 0.5s ease;
}

.ds-loved-card:hover .ds-loved-image {
    transform: scale(1.045);
}


/* =========================================
   SALE BADGE
========================================= */

.ds-loved-sale {
    position: absolute;
    top: 13px;
    left: 13px;
    z-index: 4;
    display: inline-block;
    padding: 7px 12px;
    border-radius: 30px;
    background: #9740db;
    color: #ffffff;
    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.8px;
}


/* =========================================
   DESKTOP HOVER ADD TO CART
========================================= */

.ds-loved-cart-overlay {
    position: absolute;
    right: 0;
    bottom: 0;
    left: 0;
    z-index: 3;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    padding: 17px;

    background: linear-gradient(
        to top,
        rgba(35, 15, 48, 0.25),
        transparent
    );

    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translateY(10px);

    transition:
        opacity 0.3s ease,
        visibility 0.3s ease,
        transform 0.3s ease;
}


/* Only reveal overlay on devices with real hover */

@media (hover: hover) and (pointer: fine) {

    .ds-loved-card:hover .ds-loved-cart-overlay,
    .ds-loved-card:focus-within .ds-loved-cart-overlay {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0);
    }

}


/* =========================================
   ADD TO CART BUTTON
========================================= */

.ds-loved-cart-button {
    display: flex !important;
    align-items: center;
    justify-content: center;
    gap: 9px;

    width: 100%;
    min-height: 46px;

    margin: 0 !important;
    padding: 12px 15px !important;

    border: 1px solid #9740db !important;
    border-radius: 8px !important;

    background: #9740db !important;
    color: #ffffff !important;

    font-family: 'Manrope', sans-serif;
    font-size: 13px !important;
    font-weight: 700 !important;
    line-height: 1.3;

    text-align: center;
    text-decoration: none !important;

    box-shadow: 0 5px 18px rgba(53, 0, 94, 0.12);

    transition:
        background 0.25s ease,
        border-color 0.25s ease,
        transform 0.25s ease;
}

.ds-loved-cart-button:hover {
    background: #8230c3 !important;
    border-color: #8230c3 !important;
    color: #ffffff !important;
}

.ds-loved-cart-icon {
    font-size: 21px;
    font-weight: 400;
    line-height: 1;
}


/* =========================================
   PRODUCT DETAILS
========================================= */

.ds-loved-details {
    width: 100%;
    padding: 16px 2px 5px;
}


/* PRODUCT NAME */

.ds-loved-name {
    margin: 0 0 7px;
    padding: 0;
    color: #29252b;
    font-family: 'Manrope', sans-serif;
    font-size: 16px;
    font-weight: 700;
    line-height: 1.5;
}

.ds-loved-name a {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s ease;
}

.ds-loved-name a:hover {
    color: #9740db;
}


/* PRODUCT DESCRIPTION */

.ds-loved-description {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;

    min-height: 38px;
    overflow: hidden;

    margin: 0 0 10px;
    padding: 0;

    color: #807582;
    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    font-weight: 400;
    line-height: 1.6;
}

.ds-loved-description-empty {
    color: #a49aa7;
}


/* =========================================
   PRODUCT RATING
========================================= */

.ds-loved-rating {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    min-height: 19px;
    margin: 0 0 9px;
    font-family: 'Manrope', sans-serif;
}

.ds-loved-stars {
    display: inline-flex;
    align-items: center;
}

.ds-loved-stars .star-rating {
    float: none;
    margin: 0;
    color: #ed969e;
    font-size: 13px;
}

.ds-loved-stars .star-rating::before {
    color: #edc6c9;
}

.ds-loved-stars .star-rating span::before {
    color: #ed969e;
}

.ds-loved-rating-number {
    color: #39343a;
    font-size: 12px;
    font-weight: 500;
}

.ds-loved-review-count {
    color: #807582;
    font-size: 11px;
    font-weight: 400;
}


/* =========================================
   PRODUCT PRICE
========================================= */

.ds-loved-price {
    margin-top: 8px;
    color: #35005e;
    font-family: 'Manrope', sans-serif;
    font-size: 18px;
    font-weight: 800;
    line-height: 1.5;
}

.ds-loved-price .amount {
    color: #35005e;
}

.ds-loved-price del {
    margin-right: 7px;
    color: #a59da7;
    font-size: 13px;
    font-weight: 400;
}

.ds-loved-price del .amount {
    color: #a59da7;
}

.ds-loved-price ins {
    color: #9740db;
    text-decoration: none;
}

.ds-loved-price ins .amount {
    color: #9740db;
}


/* =========================================
   MOBILE ADD TO CART
   Hidden on desktop
========================================= */

.ds-loved-mobile-cart {
    display: none;
}


/* =========================================
   CAROUSEL ARROWS
========================================= */

.ds-loved-arrow {
    position: absolute;
    top: 39%;
    z-index: 5;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 44px;
    height: 44px;

    margin: 0;
    padding: 0;

    border: 0;
    border-radius: 50%;

    background: #f7f5f7;
    color: #9740db;

    font-size: 23px;
    font-weight: 400;

    cursor: pointer;
    transform: translateY(-50%);

    transition:
        background 0.3s ease,
        color 0.3s ease,
        opacity 0.3s ease;
}

.ds-loved-prev {
    left: -17px;
}

.ds-loved-next {
    right: -17px;
}

.ds-loved-arrow:hover:not(:disabled) {
    background: #9740db;
    color: #ffffff;
}

.ds-loved-arrow:disabled {
    opacity: 0.3;
    cursor: default;
    pointer-events: none;
}


/* =========================================
   TABLET RESPONSIVE
========================================= */

@media screen and (max-width: 1100px) {

    .ds-loved-container {
        padding: 0 26px;
    }

    .ds-loved-card {
        flex-basis: calc((100% - 50px) / 3);
    }

    .ds-loved-track {
        gap: 25px;
    }

}


/* =========================================
   MOBILE RESPONSIVE
========================================= */

@media screen and (max-width: 767px) {

    .ds-loved-section {
        padding: 48px 0 55px;
    }

    .ds-loved-container {
        padding: 0 18px;
    }

    .ds-loved-heading {
        margin-bottom: 30px;
    }

    .ds-loved-eyebrow {
        font-size: 9px;
        letter-spacing: 2px;
    }

    .ds-loved-heading h2 {
        font-size: 34px;
    }

    .ds-loved-heading p {
        max-width: 330px;
        margin: 10px auto 0;
        font-size: 12px;
    }


    /* PRODUCT GRID / CAROUSEL */

    .ds-loved-track {
        gap: 16px;
    }

    .ds-loved-card {
        flex: 0 0 calc((100% - 16px) / 2);
    }


    /* PRODUCT IMAGE */

    .ds-loved-image-wrapper,
    .ds-loved-image-link,
    .ds-loved-image {
        border-radius: 10px;
    }

    .ds-loved-sale {
        top: 9px;
        left: 9px;
        padding: 5px 8px;
        font-size: 9px;
    }


    /* HIDE IMAGE OVERLAY COMPLETELY */

    .ds-loved-cart-overlay {
        display: none !important;
    }


    /* COMPACT MOBILE ADD TO CART */

    .ds-loved-mobile-cart {
        display: block;
        width: 100%;
        margin-top: 11px;
    }

    .ds-loved-mobile-cart .ds-loved-cart-button {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 5px;

        width: auto;
        max-width: 100%;
        min-height: 32px;

        margin: 0 !important;
        padding: 7px 12px !important;

        border: 1px solid #9740db !important;
        border-radius: 6px !important;

        background: #ffffff !important;
        color: #9740db !important;

        font-family: 'Manrope', sans-serif;
        font-size: 10px !important;
        font-weight: 700 !important;

        line-height: 1.2;
        box-shadow: none;
    }

    .ds-loved-mobile-cart .ds-loved-cart-button:hover,
    .ds-loved-mobile-cart .ds-loved-cart-button:active {
        background: #9740db !important;
        color: #ffffff !important;
    }

    .ds-loved-mobile-cart .ds-loved-cart-button span {
        font-size: 15px;
        line-height: 1;
    }


    /* PRODUCT DETAILS */

    .ds-loved-details {
        padding: 12px 1px 5px;
    }

    .ds-loved-name {
        margin-bottom: 6px;
        font-size: 12px;
        line-height: 1.5;
    }

    .ds-loved-description {
        min-height: 35px;
        margin-bottom: 7px;
        font-size: 10px;
        line-height: 1.55;
    }

    .ds-loved-rating {
        gap: 4px;
        margin-bottom: 7px;
    }

    .ds-loved-stars .star-rating {
        font-size: 10px;
    }

    .ds-loved-rating-number {
        font-size: 10px;
    }

    .ds-loved-review-count {
        font-size: 9px;
    }

    .ds-loved-price {
        margin-top: 6px;
        font-size: 15px;
    }

    .ds-loved-price del {
        font-size: 10px;
    }


    /* MOBILE CAROUSEL ARROWS */

    .ds-loved-arrow {
        top: 35%;
        width: 34px;
        height: 34px;
        font-size: 18px;
    }

    .ds-loved-prev {
        left: -10px;
    }

    .ds-loved-next {
        right: -10px;
    }

}


/* =========================================
   SMALL MOBILE
========================================= */

@media screen and (max-width: 380px) {

    .ds-loved-container {
        padding: 0 14px;
    }

    .ds-loved-heading h2 {
        font-size: 29px;
    }

    .ds-loved-card {
        flex-basis: 82%;
    }

    .ds-loved-name {
        font-size: 13px;
    }

    .ds-loved-description {
        font-size: 11px;
    }

    .ds-loved-mobile-cart .ds-loved-cart-button {
        min-height: 30px;
        padding: 6px 10px !important;
        font-size: 9px !important;
    }

}


/* =========================================
   ACCESSIBILITY
========================================= */

.ds-loved-cart-button:focus-visible,
.ds-loved-arrow:focus-visible,
.ds-loved-name a:focus-visible,
.ds-loved-image-link:focus-visible {
    outline: 2px solid #9740db;
    outline-offset: 4px;
}

@media (prefers-reduced-motion: reduce) {

    .ds-loved-viewport {
        scroll-behavior: auto;
    }

    .ds-loved-image,
    .ds-loved-cart-overlay,
    .ds-loved-cart-button,
    .ds-loved-arrow {
        transition: none;
    }

}

</style>


<script>
/* =========================================
   DR SAFFRON PRODUCT CAROUSEL
========================================= */

(function () {

    function initDsLovedCarousel() {

        const sections = document.querySelectorAll('.ds-loved-section');

        sections.forEach(function (section) {

            if (section.dataset.carouselInitialized === 'true') {
                return;
            }

            section.dataset.carouselInitialized = 'true';

            const viewport = section.querySelector('.ds-loved-viewport');
            const track = section.querySelector('.ds-loved-track');

            const prevButton = section.querySelector('.ds-loved-prev');
            const nextButton = section.querySelector('.ds-loved-next');

            if (!viewport || !track || !prevButton || !nextButton) {
                return;
            }


            // Calculate one product card scroll distance
            function getScrollAmount() {

                const card = track.querySelector('.ds-loved-card');

                if (!card) {
                    return viewport.clientWidth;
                }

                const trackStyle = window.getComputedStyle(track);
                const gap = parseFloat(trackStyle.gap) || 0;

                return card.getBoundingClientRect().width + gap;

            }


            // Update carousel buttons
            function updateButtons() {

                const maxScroll = Math.max(
                    0,
                    viewport.scrollWidth - viewport.clientWidth
                );

                prevButton.disabled = viewport.scrollLeft <= 2;

                nextButton.disabled =
                    maxScroll <= 2 ||
                    viewport.scrollLeft >= maxScroll - 2;

            }


            // Previous products
            prevButton.addEventListener('click', function () {

                viewport.scrollBy({
                    left: -getScrollAmount(),
                    behavior: 'smooth'
                });

            });


            // Next products
            nextButton.addEventListener('click', function () {

                viewport.scrollBy({
                    left: getScrollAmount(),
                    behavior: 'smooth'
                });

            });


            // Update after scrolling
            viewport.addEventListener('scroll', updateButtons, {
                passive: true
            });


            // Update after resizing
            window.addEventListener('resize', updateButtons);


            // Initial update
            requestAnimationFrame(updateButtons);

        });

    }


    if (document.readyState === 'loading') {

        document.addEventListener('DOMContentLoaded', initDsLovedCarousel);

    } else {

        initDsLovedCarousel();

    }

})();
</script>





<?php
/* =========================================
   DR SAFFRON VIDEO SHOWCASE
========================================= */

$ds_video_base = get_template_directory_uri() . '/assets/videos/';

$ds_video_items = [

    [
        'video' => 'skincare-video-1.mp4',
        'title' => 'Our Skincare Ritual',
        'description' => 'Make skincare part of your everyday routine.',
        'views' => 'WATCH',
    ],

    [
        'video' => 'skincare-video-2.mp4',
        'title' => 'Glow Every Day',
        'description' => 'Discover your daily skincare essentials.',
        'views' => 'WATCH',
    ],

    [
        'video' => 'skincare-video-3.mp4',
        'title' => 'A Little Self Care',
        'description' => 'Take a moment for yourself.',
        'views' => 'WATCH',
    ],

    [
        'video' => 'skincare-video-4.mp4',
        'title' => 'Meet Your Essentials',
        'description' => 'Explore the Dr. Saffron collection.',
        'views' => 'WATCH',
    ],

    [
        'video' => 'skincare-video-5.mp4',
        'title' => 'Beauty in Every Detail',
        'description' => 'A closer look at our skincare.',
        'views' => 'WATCH',
    ],

    [
        'video' => 'skincare-video-6.mp4',
        'title' => 'Your Daily Glow',
        'description' => 'Create a ritual that feels like you.',
        'views' => 'WATCH',
    ],

];
?>

<!-- =========================================
     DR SAFFRON VIDEO SHOWCASE
========================================= -->


<?php
/* =========================================
   DR SAFFRON VIDEO SHOWCASE
========================================= */

$ds_video_base = get_template_directory_uri() . '/assets/videos/';

$ds_video_items = [
    [
        'video'       => 'skincare-video-1.mp4',
        'title'       => 'Our Skincare Ritual',
        'description' => 'Make skincare part of your everyday routine.',
    ],
    [
        'video'       => 'skincare-video-2.mp4',
        'title'       => 'Glow Every Day',
        'description' => 'Discover your daily skincare essentials.',
    ],
    [
        'video'       => 'skincare-video-3.mp4',
        'title'       => 'A Little Self Care',
        'description' => 'Take a moment for yourself.',
    ],
    [
        'video'       => 'skincare-video-4.mp4',
        'title'       => 'Meet Your Essentials',
        'description' => 'Explore the Dr. Saffron collection.',
    ],
    [
        'video'       => 'skincare-video-5.mp4',
        'title'       => 'Beauty in Every Detail',
        'description' => 'A closer look at our skincare.',
    ],
    [
        'video'       => 'skincare-video-6.mp4',
        'title'       => 'Your Daily Glow',
        'description' => 'Create a ritual that feels like you.',
    ],
];
?>

<!-- =========================================
     DR SAFFRON VIDEO SHOWCASE
========================================= -->

<section class="ds-video-section" id="ds-video-stories">

    <div class="ds-video-container">

        <!-- SECTION HEADER -->
        <div class="ds-video-header">

            <div class="ds-video-heading-content">

                <span class="ds-video-eyebrow">
                    THE DR. SAFFRON EXPERIENCE
                </span>

                <h2 class="ds-video-title">
                    Beauty in Every Moment
                </h2>

                <p class="ds-video-subtitle">
                    Discover our skincare rituals, product stories
                    and everyday beauty inspiration.
                </p>

            </div>

            <!-- NAVIGATION -->
            <div class="ds-video-navigation">

                <button
                    type="button"
                    class="ds-video-arrow ds-video-prev"
                    aria-label="Previous videos"
                    disabled
                >
                    &#8592;
                </button>

                <button
                    type="button"
                    class="ds-video-arrow ds-video-next"
                    aria-label="Next videos"
                >
                    &#8594;
                </button>

            </div>

        </div>


        <!-- VIDEO CAROUSEL -->
        <div class="ds-video-viewport">

            <div class="ds-video-track">

                <?php foreach ($ds_video_items as $ds_video_index => $ds_video_item) : ?>

                    <article
                        class="ds-video-card"
                        data-video-index="<?php echo esc_attr($ds_video_index); ?>"
                    >

                        <!-- VIDEO FRAME -->
                        <div class="ds-video-frame">

                            <video
                                class="ds-auto-video"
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

                        </div>


                        <!-- VIDEO DETAILS -->
                        <div class="ds-video-info">

                            <h3>
                                <?php echo esc_html($ds_video_item['title']); ?>
                            </h3>

                            <p>
                                <?php echo esc_html($ds_video_item['description']); ?>
                            </p>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>


        <!-- MOBILE DOT NAVIGATION -->
        <div class="ds-video-dots" aria-label="Select a video">

            <?php foreach ($ds_video_items as $ds_dot_index => $ds_video_item) : ?>

                <button
                    type="button"
                    class="ds-video-dot"
                    data-slide="<?php echo esc_attr($ds_dot_index); ?>"
                    aria-label="<?php echo esc_attr('Show video ' . ($ds_dot_index + 1)); ?>"
                    <?php echo $ds_dot_index === 0 ? 'aria-current="true"' : ''; ?>
                ></button>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<style>

/* =========================================
   SECTION BASE
========================================= */

.ds-video-section,
.ds-video-section * {
    box-sizing: border-box;
}

.ds-video-section {
    display: block;
    width: 100%;
    margin: 0;
    padding: 75px 0 80px;
    overflow: hidden;
    background: #fbf5ff;
}

.ds-video-container {
    width: 100%;
    max-width: 1550px;
    margin: 0 auto;
    padding: 0 35px;
}


/* =========================================
   SECTION HEADER
========================================= */

.ds-video-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 25px;
    margin-bottom: 35px;
}

.ds-video-heading-content {
    max-width: 650px;
}

.ds-video-eyebrow {
    display: block;
    margin-bottom: 12px;
    color: #9740db;
    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.ds-video-title {
    margin: 0;
    padding: 0;
    color: #35005e;
    font-family: 'DM Serif Display', serif;
    font-size: clamp(34px, 4vw, 50px);
    font-weight: 400;
    line-height: 1.2;
}

.ds-video-subtitle {
    margin: 12px 0 0;
    color: #73558a;
    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    line-height: 1.8;
}


/* =========================================
   NAVIGATION
========================================= */

.ds-video-navigation {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.ds-video-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    margin: 0;
    padding: 0;

    border: 1px solid #e5d1f4;
    border-radius: 50%;

    background: #ffffff;
    color: #9740db;

    font-size: 21px;
    line-height: 1;
    cursor: pointer;

    transition:
        background 0.25s ease,
        color 0.25s ease,
        opacity 0.25s ease;
}

.ds-video-arrow:hover:not(:disabled) {
    background: #9740db;
    color: #ffffff;
}

.ds-video-arrow:disabled {
    opacity: 0.3;
    cursor: not-allowed;
}


/* =========================================
   VIDEO VIEWPORT
========================================= */

.ds-video-viewport {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;

    scroll-behavior: smooth;
    scroll-snap-type: x mandatory;

    scrollbar-width: none;
    -ms-overflow-style: none;

    overscroll-behavior-x: contain;
}

.ds-video-viewport::-webkit-scrollbar {
    display: none;
}


/* =========================================
   VIDEO TRACK
========================================= */

.ds-video-track {
    display: flex;
    align-items: flex-start;
    gap: 22px;
    width: max-content;
    min-width: 100%;
}


/* =========================================
   VIDEO CARD
========================================= */

.ds-video-card {
    flex: 0 0 clamp(190px, 19vw, 245px);
    width: clamp(190px, 19vw, 245px);
    min-width: 0;

    margin: 0;
    padding: 0;

    scroll-snap-align: start;
}


/* =========================================
   VIDEO FRAME
   NO BADGES / NO BORDER / NO SHADOW
========================================= */

.ds-video-frame {
    position: relative;
    display: block;

    width: 100%;
    aspect-ratio: 9 / 16;

    overflow: hidden;

    border: 0;
    border-radius: 12px;

    background: #eee7f3;
    box-shadow: none;
}


/* =========================================
   ACTUAL VIDEO
========================================= */

.ds-auto-video {
    display: block;

    width: 100%;
    height: 100%;

    margin: 0;
    padding: 0;

    border: 0;
    border-radius: 12px;
    outline: none;

    background: #eee7f3;

    object-fit: cover;
    object-position: center;

    -webkit-appearance: none;
    appearance: none;
}


/* =========================================
   VIDEO DETAILS
========================================= */

.ds-video-info {
    padding: 14px 2px 5px;
}

.ds-video-info h3 {
    margin: 0 0 6px;
    padding: 0;

    color: #35005e;

    font-family: 'Manrope', sans-serif;
    font-size: 14px;
    font-weight: 700;

    line-height: 1.5;
}

.ds-video-info p {
    margin: 0;
    padding: 0;

    color: #806f82;

    font-family: 'Manrope', sans-serif;
    font-size: 11px;
    line-height: 1.7;
}


/* =========================================
   VIDEO DOTS
========================================= */

.ds-video-dots {
    display: none;
}


/* =========================================
   TABLET
========================================= */

@media screen and (max-width: 1024px) {

    .ds-video-container {
        padding: 0 25px;
    }

    .ds-video-card {
        flex-basis: 220px;
        width: 220px;
    }

}


/* =========================================
   MOBILE CENTER-FOCUSED CAROUSEL
========================================= */

@media screen and (max-width: 767px) {

    .ds-video-section {
        padding: 48px 0 55px;
    }

    .ds-video-container {
        padding: 0;
    }


    /* HEADER */

    .ds-video-header {
        align-items: flex-end;
        padding: 0 18px;
        margin-bottom: 25px;
        gap: 10px;
    }

    .ds-video-heading-content {
        max-width: 100%;
        min-width: 0;
    }

    .ds-video-eyebrow {
        font-size: 9px;
        letter-spacing: 1.5px;
    }

    .ds-video-title {
        font-size: 31px;
        line-height: 1.2;
    }

    .ds-video-subtitle {
        max-width: 290px;
        margin-top: 9px;
        font-size: 11px;
        line-height: 1.7;
    }

    .ds-video-navigation {
        gap: 6px;
    }

    .ds-video-arrow {
        width: 33px;
        height: 33px;
        font-size: 16px;
    }


    /* MOBILE VIEWPORT */

    .ds-video-viewport {
        width: 100%;
        overflow-x: auto;
        overflow-y: hidden;

        scroll-behavior: smooth;
        scroll-snap-type: x mandatory;

        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
    }


    /* CENTER THE FIRST AND LAST VIDEOS */

    .ds-video-track {
        --ds-mobile-card-width: clamp(220px, 62vw, 340px);

        display: flex;
        align-items: center;

        width: max-content;
        min-width: 100%;

        gap: 28px;

        padding-left: calc(
            (100vw - var(--ds-mobile-card-width)) / 2
        );

        padding-right: calc(
            (100vw - var(--ds-mobile-card-width)) / 2
        );
    }


    /* INACTIVE SIDE VIDEOS */

    .ds-video-card {
        position: relative;
        z-index: 1;

        flex: 0 0 var(--ds-mobile-card-width);
        width: var(--ds-mobile-card-width);

        opacity: 0.38;
        transform: scale(0.93);

        scroll-snap-align: center;

        transition:
            opacity 0.3s ease,
            transform 0.3s ease;
    }


    /* SELECTED MAIN VIDEO */

    .ds-video-card.is-active {
        z-index: 2;
        opacity: 1;
        transform: scale(1);
    }


    /* MOBILE VIDEO FRAME */

    .ds-video-frame {
        width: 100%;
        aspect-ratio: 9 / 16;

        border: 0;
        border-radius: 20px;

        background: #eee7f3;
        box-shadow: none;
    }

    .ds-auto-video {
        width: 100%;
        height: 100%;

        border: 0;
        border-radius: 20px;

        object-fit: cover;
    }


    /* VIDEO DETAILS */

    .ds-video-info {
        padding: 12px 4px 0;
        text-align: center;
    }

    .ds-video-info h3 {
        font-size: 13px;
    }

    .ds-video-info p {
        font-size: 10px;
    }


    /* MOBILE DOT INDICATORS */

    .ds-video-dots {
        display: flex;
        align-items: center;
        justify-content: center;

        gap: 7px;
        margin-top: 23px;
    }

    .ds-video-dot {
        width: 7px;
        height: 7px;

        flex-shrink: 0;

        margin: 0;
        padding: 0;

        border: 0;
        border-radius: 50%;

        background: #d9c4e9;

        cursor: pointer;

        transition:
            width 0.25s ease,
            background 0.25s ease;
    }

    .ds-video-dot.is-active {
        width: 22px;
        border-radius: 10px;
        background: #9740db;
    }

}


/* =========================================
   SMALL MOBILE
========================================= */

@media screen and (max-width: 380px) {

    .ds-video-title {
        font-size: 27px;
    }

    .ds-video-track {
        --ds-mobile-card-width: 66vw;
        gap: 23px;
    }

}


/* =========================================
   ACCESSIBILITY
========================================= */

.ds-video-arrow:focus-visible,
.ds-video-dot:focus-visible {
    outline: 2px solid #9740db;
    outline-offset: 4px;
}

@media (prefers-reduced-motion: reduce) {

    .ds-video-viewport {
        scroll-behavior: auto;
    }

    .ds-video-card,
    .ds-video-dot {
        transition: none;
    }

}

</style>


<script>
/* =========================================
   DR SAFFRON VIDEO CAROUSEL
========================================= */

(function () {

    function initDsVideoCarousel() {

        const sections = document.querySelectorAll('.ds-video-section');

        sections.forEach(function (section) {

            if (section.dataset.initialized === 'true') {
                return;
            }

            section.dataset.initialized = 'true';

            const viewport = section.querySelector('.ds-video-viewport');
            const track = section.querySelector('.ds-video-track');

            const cards = Array.from(
                section.querySelectorAll('.ds-video-card')
            );

            const videos = cards.map(function (card) {
                return card.querySelector('.ds-auto-video');
            });

            const prev = section.querySelector('.ds-video-prev');
            const next = section.querySelector('.ds-video-next');

            const dots = Array.from(
                section.querySelectorAll('.ds-video-dot')
            );

            if (!viewport || !track || !cards.length) {
                return;
            }


            let activeIndex = 0;
            let scrollTimer = null;
            let programmaticScroll = false;
            let programmaticTimer = null;

            const mobileQuery = window.matchMedia('(max-width: 767px)');


            /* =====================================
               LOAD VIDEO SOURCE
            ====================================== */

            function loadVideo(video) {

                if (!video || video.dataset.loaded === 'true') {
                    return;
                }

                const source = video.querySelector('source[data-src]');

                if (!source) {
                    return;
                }

                source.src = source.dataset.src;

                video.dataset.loaded = 'true';
                video.load();

            }


            /* =====================================
               PLAY VIDEO
            ====================================== */

            function playVideo(video) {

                if (!video) {
                    return;
                }

                loadVideo(video);

                video.muted = true;
                video.defaultMuted = true;
                video.playsInline = true;

                const promise = video.play();

                if (promise !== undefined) {
                    promise.catch(function () {
                        // Browser autoplay restrictions may apply.
                    });
                }

            }


            /* =====================================
               PAUSE VIDEO
            ====================================== */

            function pauseVideo(video) {

                if (video && !video.paused) {
                    video.pause();
                }

            }


            /* =====================================
               UPDATE NAVIGATION
            ====================================== */

            function updateNavigation() {

                if (!prev || !next) {
                    return;
                }

                if (mobileQuery.matches) {

                    prev.disabled = activeIndex === 0;
                    next.disabled = activeIndex === cards.length - 1;

                } else {

                    const maxScroll = Math.max(
                        0,
                        viewport.scrollWidth - viewport.clientWidth
                    );

                    prev.disabled = viewport.scrollLeft <= 2;

                    next.disabled =
                        maxScroll <= 2 ||
                        viewport.scrollLeft >= maxScroll - 2;

                }

            }


            /* =====================================
               UPDATE DOTS
            ====================================== */

            function updateDots(index) {

                dots.forEach(function (dot, i) {

                    dot.classList.toggle('is-active', i === index);

                    if (i === index) {
                        dot.setAttribute('aria-current', 'true');
                    } else {
                        dot.removeAttribute('aria-current');
                    }

                });

            }


            /* =====================================
               ACTIVATE SELECTED VIDEO
            ====================================== */

            function setActiveVideo(index) {

                index = Math.max(
                    0,
                    Math.min(index, cards.length - 1)
                );

                activeIndex = index;

                cards.forEach(function (card, i) {

                    card.classList.toggle('is-active', i === index);

                });

                updateDots(index);
                updateNavigation();


                if (mobileQuery.matches) {

                    // Mobile: only selected video plays.

                    videos.forEach(function (video, i) {

                        if (i === index) {
                            playVideo(video);
                        } else {
                            pauseVideo(video);
                        }

                    });

                    // Preload neighboring videos for preview.
                    if (videos[index - 1]) {
                        loadVideo(videos[index - 1]);
                    }

                    if (videos[index + 1]) {
                        loadVideo(videos[index + 1]);
                    }

                } else {

                    // Desktop: all videos autoplay muted and loop.

                    videos.forEach(function (video) {
                        playVideo(video);
                    });

                }

            }


            /* =====================================
               CENTER A VIDEO ON MOBILE
            ====================================== */

            function centerVideo(index, smooth) {

                index = Math.max(
                    0,
                    Math.min(index, cards.length - 1)
                );

                const card = cards[index];

                if (!card) {
                    return;
                }

                setActiveVideo(index);

                if (mobileQuery.matches) {

                    const targetScroll =
                        card.offsetLeft -
                        (viewport.clientWidth - card.offsetWidth) / 2;

                    clearTimeout(programmaticTimer);

                    programmaticScroll = true;

                    viewport.scrollTo({
                        left: Math.max(0, targetScroll),
                        behavior: smooth ? 'smooth' : 'auto'
                    });

                    programmaticTimer = setTimeout(function () {
                        programmaticScroll = false;
                        updateNavigation();
                    }, smooth ? 650 : 50);

                } else {

                    viewport.scrollTo({
                        left: card.offsetLeft,
                        behavior: smooth ? 'smooth' : 'auto'
                    });

                }

            }


            /* =====================================
               FIND CENTER VIDEO ON MOBILE
            ====================================== */

            function findCenterVideo() {

                const viewportRect = viewport.getBoundingClientRect();

                const center = viewportRect.left + viewportRect.width / 2;

                let nearestIndex = 0;
                let nearestDistance = Infinity;

                cards.forEach(function (card, index) {

                    const rect = card.getBoundingClientRect();

                    const cardCenter = rect.left + rect.width / 2;

                    const distance = Math.abs(center - cardCenter);

                    if (distance < nearestDistance) {

                        nearestDistance = distance;
                        nearestIndex = index;

                    }

                });

                return nearestIndex;

            }


            /* =====================================
               PREVIOUS / NEXT
            ====================================== */

            if (prev) {

                prev.addEventListener('click', function () {

                    if (mobileQuery.matches) {
                        centerVideo(activeIndex - 1, true);
                    } else {
                        const card = cards[activeIndex - 1];

                        if (card) {
                            setActiveVideo(activeIndex - 1);

                            viewport.scrollTo({
                                left: card.offsetLeft,
                                behavior: 'smooth'
                            });
                        }
                    }

                });

            }


            if (next) {

                next.addEventListener('click', function () {

                    if (mobileQuery.matches) {
                        centerVideo(activeIndex + 1, true);
                    } else {
                        const card = cards[activeIndex + 1];

                        if (card) {
                            setActiveVideo(activeIndex + 1);

                            viewport.scrollTo({
                                left: card.offsetLeft,
                                behavior: 'smooth'
                            });
                        }
                    }

                });

            }


            /* =====================================
               DOT NAVIGATION
            ====================================== */

            dots.forEach(function (dot, index) {

                dot.addEventListener('click', function () {

                    centerVideo(index, true);

                });

            });


            /* =====================================
               MOBILE SWIPE DETECTION
            ====================================== */

            viewport.addEventListener('scroll', function () {

                if (!mobileQuery.matches || programmaticScroll) {
                    return;
                }

                clearTimeout(scrollTimer);

                scrollTimer = setTimeout(function () {

                    const nearestIndex = findCenterVideo();

                    if (nearestIndex !== activeIndex) {
                        setActiveVideo(nearestIndex);
                    }

                }, 140);

            }, {
                passive: true
            });


            /* =====================================
               DESKTOP PLAYBACK
            ====================================== */

            function startDesktopVideos() {

                cards.forEach(function (card) {
                    card.classList.add('is-active');
                });

                videos.forEach(function (video) {
                    playVideo(video);
                });

                updateNavigation();

            }


            /* =====================================
               RESPONSIVE LAYOUT CHANGE
            ====================================== */

            function handleLayoutChange() {

                if (mobileQuery.matches) {

                    // Return to first video on mobile layout.
                    centerVideo(0, false);

                } else {

                    startDesktopVideos();

                }

            }

            if (mobileQuery.addEventListener) {
                mobileQuery.addEventListener('change', handleLayoutChange);
            } else {
                mobileQuery.addListener(handleLayoutChange);
            }


            /* =====================================
               PAGE VISIBILITY
            ====================================== */

            document.addEventListener('visibilitychange', function () {

                if (document.hidden) {

                    videos.forEach(pauseVideo);

                } else if (mobileQuery.matches) {

                    centerVideo(activeIndex, false);

                } else {

                    startDesktopVideos();

                }

            });


            /* =====================================
               INITIALIZE
            ====================================== */

            if (mobileQuery.matches) {

                // First video is centered and selected.
                requestAnimationFrame(function () {
                    centerVideo(0, false);
                });

            } else {

                // Desktop: all videos play automatically.
                startDesktopVideos();

            }

        });

    }


    if (document.readyState === 'loading') {

        document.addEventListener('DOMContentLoaded', initDsVideoCarousel);

    } else {

        initDsVideoCarousel();

    }

})();
</script>




<?php
$ds_promo_banner = get_template_directory_uri() . '/assets/images/promo-banner.png';
?>

<!-- =========================================
     DR SAFFRON PROMOTIONAL BANNER
========================================= -->

<section class="ds-promo-banner">

    <img
        src="<?php echo esc_url($ds_promo_banner); ?>"
        alt="Discover Dr. Saffron skincare collection"
        class="ds-promo-banner-image"
        loading="lazy"
        decoding="async"
    >

</section>


<style>

/* =========================================
   PROMOTIONAL BANNER
========================================= */

.ds-promo-banner {
    display: block;
    width: 100%;
    max-width: 100%;
    margin: 0;
    padding: 0;
    overflow: hidden;
    line-height: 0;
    background: #ffffff;
}

.ds-promo-banner-image {
    display: block;
    width: 100% !important;
    max-width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    border: none !important;
    border-radius: 0;
    object-fit: unset;
}


/* MOBILE */

@media screen and (max-width: 767px) {

    .ds-promo-banner,
    .ds-promo-banner-image {
        width: 100%;
        height: auto !important;
    }

}

</style>










<?php
/* =========================================
   DR SAFFRON EDITORIAL PRODUCT SHOWCASE
========================================= */

$ds_edit_products = [];

if (function_exists('wc_get_products')) {

    // Prioritize featured products
    $ds_edit_products = wc_get_products([
        'status'   => 'publish',
        'limit'    => 8,
        'featured' => true,
        'orderby'  => 'menu_order',
        'order'    => 'ASC',
    ]);

    // Fill remaining slots with latest products
    if (count($ds_edit_products) < 4) {

        $ds_edit_latest = wc_get_products([
            'status'  => 'publish',
            'limit'   => 8,
            'orderby' => 'date',
            'order'   => 'DESC',
        ]);

        $ds_edit_existing_ids = array_map(
            function ($product) {
                return $product->get_id();
            },
            $ds_edit_products
        );

        foreach ($ds_edit_latest as $product) {

            if (!in_array($product->get_id(), $ds_edit_existing_ids, true)) {
                $ds_edit_products[] = $product;
                $ds_edit_existing_ids[] = $product->get_id();
            }

            if (count($ds_edit_products) >= 4) {
                break;
            }
        }
    }

    $ds_edit_products = array_slice($ds_edit_products, 0, 4);

    $ds_edit_shop_url = wc_get_page_permalink('shop');

    if (!$ds_edit_shop_url) {
        $ds_edit_shop_url = home_url('/shop/');
    }

    wp_enqueue_script('wc-add-to-cart');
}


/* =========================================
   PRODUCT BUTTON HELPER
========================================= */

$ds_edit_get_button = function ($product) {

    $is_available = $product->is_purchasable() && $product->is_in_stock();

    $url = $is_available
        ? $product->add_to_cart_url()
        : get_permalink($product->get_id());

    $button_text = $is_available
        ? $product->add_to_cart_text()
        : __('View Product', 'woocommerce');

    $classes = [
        'button',
        'ds-edit-cart-button',
        'product_type_' . $product->get_type(),
    ];

    if (
        $is_available &&
        $product->is_type('simple') &&
        $product->supports('ajax_add_to_cart')
    ) {
        $classes[] = 'add_to_cart_button';
        $classes[] = 'ajax_add_to_cart';
    }

    return [
        'url'       => $url,
        'text'      => $button_text,
        'classes'   => implode(' ', $classes),
        'available' => $is_available,
    ];
};

?>

<?php if (!empty($ds_edit_products)) : ?>

<!-- =========================================
     DR SAFFRON EDITORIAL PRODUCT SHOWCASE
========================================= -->

<section class="ds-editorial-section" id="ds-editorial-products">

    <div class="ds-editorial-container">

        <!-- SECTION HEADING -->
        <div class="ds-editorial-header">

            <div>
                <span class="ds-editorial-eyebrow">
                    CURATED FOR YOUR SKIN
                </span>

                <h2>
                    Find Your <span>Skin Essential.</span>
                </h2>

                <p>
                    Thoughtfully selected skincare essentials
                    to elevate your everyday routine.
                </p>
            </div>

            <a
                href="<?php echo esc_url($ds_edit_shop_url); ?>"
                class="ds-editorial-shop-link"
            >
                Explore All Products
                <span aria-hidden="true">↗</span>
            </a>

        </div>


        <!-- PRODUCT SHOWCASE -->
        <div class="ds-editorial-layout">

            <?php
            $ds_edit_featured = $ds_edit_products[0];
            $ds_edit_featured_button = $ds_edit_get_button($ds_edit_featured);

            $ds_edit_featured_description =
                $ds_edit_featured->get_short_description();

            if (empty($ds_edit_featured_description)) {
                $ds_edit_featured_description =
                    $ds_edit_featured->get_description();
            }

            $ds_edit_featured_description = wp_trim_words(
                wp_strip_all_tags($ds_edit_featured_description),
                22,
                '...'
            );

            $ds_edit_featured_rating = (float)
                $ds_edit_featured->get_average_rating();

            $ds_edit_featured_reviews = (int)
                $ds_edit_featured->get_review_count();
            ?>


            <!-- =================================
                 FEATURED PRODUCT
            ================================== -->

            <article class="ds-editorial-featured">

                <!-- FEATURED IMAGE -->
                <a
                    href="<?php echo esc_url(get_permalink($ds_edit_featured->get_id())); ?>"
                    class="ds-editorial-featured-image"
                    aria-label="<?php echo esc_attr($ds_edit_featured->get_name()); ?>"
                >

                    <?php
                    echo $ds_edit_featured->get_image(
                        'woocommerce_single',
                        [
                            'class'    => 'ds-editorial-main-image',
                            'loading'  => 'lazy',
                            'decoding' => 'async',
                        ]
                    );
                    ?>

                    <?php if ($ds_edit_featured->is_on_sale()) : ?>

                        <span class="ds-editorial-sale">
                            SPECIAL PRICE
                        </span>

                    <?php endif; ?>

                </a>


                <!-- FEATURED PRODUCT DETAILS -->
                <div class="ds-editorial-featured-details">

                    <div class="ds-editorial-featured-content">

                        <span class="ds-editorial-product-label">
                            OUR FEATURED FORMULA
                        </span>

                        <h3>
                            <a href="<?php echo esc_url(get_permalink($ds_edit_featured->get_id())); ?>">
                                <?php echo esc_html($ds_edit_featured->get_name()); ?>
                            </a>
                        </h3>

                        <?php if (!empty($ds_edit_featured_description)) : ?>

                            <p class="ds-editorial-description">
                                <?php echo esc_html($ds_edit_featured_description); ?>
                            </p>

                        <?php endif; ?>


                        <!-- FEATURED RATING -->
                        <?php if ($ds_edit_featured_reviews > 0) : ?>

                            <div class="ds-editorial-rating">

                                <span class="ds-editorial-stars">
                                    <?php echo wp_kses_post(
                                        wc_get_rating_html(
                                            $ds_edit_featured_rating,
                                            $ds_edit_featured_reviews
                                        )
                                    ); ?>
                                </span>

                                <span>
                                    <?php echo esc_html(number_format($ds_edit_featured_rating, 1)); ?>
                                    (<?php echo esc_html(number_format_i18n($ds_edit_featured_reviews)); ?>)
                                </span>

                            </div>

                        <?php endif; ?>


                        <div class="ds-editorial-featured-price">
                            <?php echo wp_kses_post($ds_edit_featured->get_price_html()); ?>
                        </div>

                    </div>


                    <!-- FEATURED CTA -->
                    <div class="ds-editorial-featured-action">

                        <a
                            href="<?php echo esc_url($ds_edit_featured_button['url']); ?>"
                            data-quantity="1"
                            data-product_id="<?php echo esc_attr($ds_edit_featured->get_id()); ?>"
                            data-product_sku="<?php echo esc_attr($ds_edit_featured->get_sku()); ?>"
                            class="<?php echo esc_attr($ds_edit_featured_button['classes']); ?>"
                            rel="nofollow"
                        >
                            <?php echo esc_html($ds_edit_featured_button['text']); ?>
                            <span aria-hidden="true">→</span>
                        </a>

                    </div>

                </div>

            </article>



            <!-- =================================
                 SECONDARY PRODUCTS
            ================================== -->

            <div class="ds-editorial-list">

                <?php foreach (array_slice($ds_edit_products, 1) as $ds_edit_index => $ds_edit_product) : ?>

                    <?php

                    $ds_edit_id = $ds_edit_product->get_id();

                    $ds_edit_url = get_permalink($ds_edit_id);

                    $ds_edit_button = $ds_edit_get_button($ds_edit_product);

                    $ds_edit_description = $ds_edit_product->get_short_description();

                    if (empty($ds_edit_description)) {
                        $ds_edit_description = $ds_edit_product->get_description();
                    }

                    $ds_edit_description = wp_trim_words(
                        wp_strip_all_tags($ds_edit_description),
                        13,
                        '...'
                    );

                    $ds_edit_rating = (float) $ds_edit_product->get_average_rating();

                    $ds_edit_reviews = (int) $ds_edit_product->get_review_count();

                    ?>

                    <article class="ds-editorial-item">

                        <!-- PRODUCT IMAGE -->
                        <a
                            href="<?php echo esc_url($ds_edit_url); ?>"
                            class="ds-editorial-item-image"
                            aria-label="<?php echo esc_attr($ds_edit_product->get_name()); ?>"
                        >

                            <?php
                            echo $ds_edit_product->get_image(
                                'woocommerce_thumbnail',
                                [
                                    'class'    => 'ds-editorial-thumbnail',
                                    'loading'  => 'lazy',
                                    'decoding' => 'async',
                                ]
                            );
                            ?>

                            <?php if ($ds_edit_product->is_on_sale()) : ?>

                                <span class="ds-editorial-item-sale">
                                    SALE
                                </span>

                            <?php endif; ?>

                        </a>


                        <!-- PRODUCT CONTENT -->
                        <div class="ds-editorial-item-content">

                            <h3>
                                <a href="<?php echo esc_url($ds_edit_url); ?>">
                                    <?php echo esc_html($ds_edit_product->get_name()); ?>
                                </a>
                            </h3>


                            <?php if (!empty($ds_edit_description)) : ?>

                                <p class="ds-editorial-item-description">
                                    <?php echo esc_html($ds_edit_description); ?>
                                </p>

                            <?php endif; ?>


                            <!-- RATING -->
                            <?php if ($ds_edit_reviews > 0) : ?>

                                <div class="ds-editorial-item-rating">

                                    <span class="ds-editorial-item-stars">
                                        <?php echo wp_kses_post(
                                            wc_get_rating_html(
                                                $ds_edit_rating,
                                                $ds_edit_reviews
                                            )
                                        ); ?>
                                    </span>

                                    <span>
                                        <?php echo esc_html(number_format($ds_edit_rating, 1)); ?>
                                    </span>

                                </div>

                            <?php endif; ?>


                            <div class="ds-editorial-item-bottom">

                                <div class="ds-editorial-item-price">
                                    <?php echo wp_kses_post($ds_edit_product->get_price_html()); ?>
                                </div>

                                <a
                                    href="<?php echo esc_url($ds_edit_button['url']); ?>"
                                    data-quantity="1"
                                    data-product_id="<?php echo esc_attr($ds_edit_id); ?>"
                                    data-product_sku="<?php echo esc_attr($ds_edit_product->get_sku()); ?>"
                                    class="<?php echo esc_attr($ds_edit_button['classes']); ?>"
                                    rel="nofollow"
                                    aria-label="<?php echo esc_attr($ds_edit_button['text'] . ' ' . $ds_edit_product->get_name()); ?>"
                                >
                                    <?php echo esc_html($ds_edit_button['text']); ?>
                                </a>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </div>

</section>

<?php endif; ?>


<style>

/* =========================================
   EDITORIAL SECTION
========================================= */

.ds-editorial-section,
.ds-editorial-section * {
    box-sizing: border-box;
}

.ds-editorial-section {
    width: 100%;
    margin: 0;
    padding: 85px 0;
    background: #ffffff;
    overflow: hidden;
}

.ds-editorial-container {
    width: 100%;
    max-width: 1450px;
    margin: 0 auto;
    padding: 0 35px;
}


/* =========================================
   HEADER
========================================= */

.ds-editorial-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 25px;
    margin-bottom: 38px;
}

.ds-editorial-eyebrow {
    display: block;
    margin-bottom: 12px;
    color: #9740db;
    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
}

.ds-editorial-header h2 {
    margin: 0;
    color: #35005e;
    font-family: 'DM Serif Display', serif;
    font-size: clamp(34px, 4vw, 50px);
    font-weight: 400;
    line-height: 1.2;
}

.ds-editorial-header h2 span {
    color: #9740db;
}

.ds-editorial-header p {
    max-width: 480px;
    margin: 12px 0 0;
    color: #806f82;
    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    line-height: 1.8;
}


/* SHOP ALL LINK */

.ds-editorial-shop-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;

    padding: 11px 0;

    color: #9740db;
    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

.ds-editorial-shop-link span {
    font-size: 20px;
    transition: transform 0.25s ease;
}

.ds-editorial-shop-link:hover span {
    transform: translate(3px, -3px);
}


/* =========================================
   MAIN LAYOUT
========================================= */

.ds-editorial-layout {
    display: grid;
    grid-template-columns: 1.08fr 0.92fr;
    gap: 28px;
    align-items: stretch;
}


/* =========================================
   FEATURED PRODUCT
========================================= */

.ds-editorial-featured {
    display: flex;
    flex-direction: column;
    min-width: 0;
    overflow: hidden;

    border-radius: 20px;
    background: #f8f0fc;
}

.ds-editorial-featured-image {
    position: relative;
    display: block;
    width: 100%;
    height: 420px;
    overflow: hidden;
    background: #f5eafa;
}

.ds-editorial-main-image {
    display: block;
    width: 100% !important;
    height: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    padding: 35px;
    object-fit: contain !important;
    object-position: center;
    transition: transform 0.5s ease;
}

.ds-editorial-featured:hover .ds-editorial-main-image {
    transform: scale(1.035);
}


/* SALE LABEL */

.ds-editorial-sale {
    position: absolute;
    top: 18px;
    left: 18px;

    padding: 7px 13px;
    border-radius: 30px;

    background: #9740db;
    color: #ffffff;

    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
}


/* FEATURE DETAILS */

.ds-editorial-featured-details {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;

    flex: 1;

    padding: 25px 27px 27px;
}

.ds-editorial-featured-content {
    flex: 1;
    min-width: 0;
}

.ds-editorial-product-label {
    display: block;
    margin-bottom: 9px;
    color: #9740db;

    font-family: 'Manrope', sans-serif;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1.7px;
}

.ds-editorial-featured-content h3 {
    margin: 0 0 9px;
    color: #35005e;

    font-family: 'DM Serif Display', serif;
    font-size: 27px;
    font-weight: 400;
    line-height: 1.25;
}

.ds-editorial-featured-content h3 a {
    color: inherit;
    text-decoration: none;
}

.ds-editorial-description {
    margin: 0 0 12px;
    color: #806f82;

    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    line-height: 1.7;
}


/* FEATURE RATING */

.ds-editorial-rating {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
    margin-bottom: 10px;

    color: #73558a;
    font-family: 'Manrope', sans-serif;
    font-size: 11px;
}

.ds-editorial-stars .star-rating {
    float: none;
    margin: 0;
    color: #ed969e;
    font-size: 12px;
}

.ds-editorial-stars .star-rating::before {
    color: #edc6c9;
}

.ds-editorial-stars .star-rating span::before {
    color: #ed969e;
}


/* FEATURE PRICE */

.ds-editorial-featured-price {
    color: #35005e;
    font-family: 'Manrope', sans-serif;
    font-size: 22px;
    font-weight: 800;
}

.ds-editorial-featured-price del {
    color: #a59da7;
    font-size: 13px;
    font-weight: 400;
}

.ds-editorial-featured-price ins {
    color: #9740db;
    text-decoration: none;
}


/* FEATURE CTA */

.ds-editorial-featured-action {
    flex-shrink: 0;
}

.ds-editorial-featured-action .ds-edit-cart-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    min-height: 45px;
    padding: 12px 19px !important;

    border: 1px solid #9740db !important;
    border-radius: 8px !important;

    background: #9740db !important;
    color: #ffffff !important;

    font-family: 'Manrope', sans-serif;
    font-size: 11px !important;
    font-weight: 700 !important;
    text-decoration: none !important;
}

.ds-editorial-featured-action .ds-edit-cart-button:hover {
    background: #8230c3 !important;
    border-color: #8230c3 !important;
    color: #ffffff !important;
}


/* =========================================
   SECONDARY PRODUCT LIST
========================================= */

.ds-editorial-list {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 14px;
    min-width: 0;
}


/* PRODUCT ROW */

.ds-editorial-item {
    display: flex;
    align-items: stretch;
    gap: 18px;

    flex: 1;
    min-height: 0;

    padding: 13px;

    border: 1px solid #eee4f4;
    border-radius: 14px;

    background: #ffffff;

    transition:
        border-color 0.3s ease,
        background 0.3s ease,
        transform 0.3s ease;
}

.ds-editorial-item:hover {
    border-color: #d9b9ef;
    background: #fcf9ff;
    transform: translateX(3px);
}


/* SMALL PRODUCT IMAGE */

.ds-editorial-item-image {
    position: relative;
    display: block;
    flex: 0 0 135px;

    width: 135px;
    min-height: 135px;

    overflow: hidden;
    border-radius: 10px;

    background: #f8f0fc;
}

.ds-editorial-thumbnail {
    display: block;
    width: 100% !important;
    height: 100% !important;
    max-width: 100% !important;

    margin: 0 !important;
    padding: 12px;

    object-fit: contain !important;

    transition: transform 0.4s ease;
}

.ds-editorial-item:hover .ds-editorial-thumbnail {
    transform: scale(1.06);
}


/* SMALL SALE LABEL */

.ds-editorial-item-sale {
    position: absolute;
    top: 8px;
    left: 8px;

    padding: 4px 7px;
    border-radius: 20px;

    background: #9740db;
    color: #ffffff;

    font-family: 'Manrope', sans-serif;
    font-size: 8px;
    font-weight: 700;
}


/* ITEM CONTENT */

.ds-editorial-item-content {
    display: flex;
    flex: 1;
    flex-direction: column;
    justify-content: center;
    min-width: 0;
    padding: 3px 3px 3px 0;
}

.ds-editorial-item-content h3 {
    margin: 0 0 6px;

    color: #35005e;

    font-family: 'Manrope', sans-serif;
    font-size: 14px;
    font-weight: 700;
    line-height: 1.45;
}

.ds-editorial-item-content h3 a {
    color: inherit;
    text-decoration: none;
}

.ds-editorial-item-content h3 a:hover {
    color: #9740db;
}


/* DESCRIPTION */

.ds-editorial-item-description {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;

    overflow: hidden;
    margin: 0 0 7px;

    color: #807582;

    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    line-height: 1.6;
}


/* RATING */

.ds-editorial-item-rating {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 7px;

    color: #73558a;

    font-family: 'Manrope', sans-serif;
    font-size: 10px;
}

.ds-editorial-item-stars .star-rating {
    float: none;
    margin: 0;
    color: #ed969e;
    font-size: 10px;
}

.ds-editorial-item-stars .star-rating::before {
    color: #edc6c9;
}


/* ITEM BOTTOM */

.ds-editorial-item-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: auto;
}

.ds-editorial-item-price {
    color: #35005e;
    font-family: 'Manrope', sans-serif;
    font-size: 15px;
    font-weight: 800;
}

.ds-editorial-item-price del {
    color: #a59da7;
    font-size: 10px;
    font-weight: 400;
}

.ds-editorial-item-price ins {
    color: #9740db;
    text-decoration: none;
}


/* SECONDARY PRODUCT BUTTON */

.ds-editorial-item-bottom .ds-edit-cart-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    min-height: 32px;
    padding: 7px 11px !important;

    border: 1px solid #e1c7f2 !important;
    border-radius: 6px !important;

    background: #ffffff !important;
    color: #8230c3 !important;

    font-family: 'Manrope', sans-serif;
    font-size: 9px !important;
    font-weight: 700 !important;

    text-decoration: none !important;
    white-space: nowrap;
}

.ds-editorial-item-bottom .ds-edit-cart-button:hover {
    background: #9740db !important;
    border-color: #9740db !important;
    color: #ffffff !important;
}


/* =========================================
   TABLET
========================================= */

@media screen and (max-width: 1024px) {

    .ds-editorial-container {
        padding: 0 24px;
    }

    .ds-editorial-layout {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .ds-editorial-featured-image {
        height: 420px;
    }

    .ds-editorial-list {
        gap: 12px;
    }

    .ds-editorial-item {
        min-height: 145px;
    }

}


/* =========================================
   MOBILE
========================================= */

@media screen and (max-width: 767px) {

    .ds-editorial-section {
        padding: 52px 0;
    }

    .ds-editorial-container {
        padding: 0 16px;
    }


    /* HEADER */

    .ds-editorial-header {
        display: block;
        margin-bottom: 25px;
    }

    .ds-editorial-eyebrow {
        font-size: 9px;
    }

    .ds-editorial-header h2 {
        font-size: 34px;
    }

    .ds-editorial-header p {
        font-size: 11px;
    }

    .ds-editorial-shop-link {
        margin-top: 9px;
        font-size: 11px;
    }


    /* LAYOUT */

    .ds-editorial-layout {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }


    /* FEATURED PRODUCT */

    .ds-editorial-featured {
        border-radius: 15px;
    }

    .ds-editorial-featured-image {
        height: auto;
        aspect-ratio: 1 / 1;
    }

    .ds-editorial-main-image {
        padding: 22px;
    }

    .ds-editorial-featured-details {
        display: block;
        padding: 18px 17px 19px;
    }

    .ds-editorial-product-label {
        font-size: 8px;
    }

    .ds-editorial-featured-content h3 {
        font-size: 24px;
    }

    .ds-editorial-description {
        font-size: 11px;
    }

    .ds-editorial-featured-price {
        font-size: 19px;
    }

    .ds-editorial-featured-action {
        margin-top: 15px;
    }

    .ds-editorial-featured-action .ds-edit-cart-button {
        width: 100%;
        min-height: 43px;
    }


    /* SECONDARY PRODUCTS */

    .ds-editorial-list {
        gap: 11px;
    }

    .ds-editorial-item {
        gap: 12px;
        min-height: 125px;
        padding: 10px;
        border-radius: 11px;
    }

    .ds-editorial-item-image {
        flex: 0 0 110px;
        width: 110px;
        min-height: 110px;
        border-radius: 8px;
    }

    .ds-editorial-thumbnail {
        padding: 8px;
    }

    .ds-editorial-item-content h3 {
        font-size: 12px;
    }

    .ds-editorial-item-description {
        font-size: 9px;
        margin-bottom: 5px;
    }

    .ds-editorial-item-rating {
        font-size: 9px;
    }

    .ds-editorial-item-bottom {
        gap: 7px;
    }

    .ds-editorial-item-price {
        font-size: 13px;
    }

    .ds-editorial-item-bottom .ds-edit-cart-button {
        min-height: 29px;
        padding: 6px 8px !important;
        font-size: 8px !important;
    }

}


/* =========================================
   SMALL MOBILE
========================================= */

@media screen and (max-width: 380px) {

    .ds-editorial-container {
        padding: 0 12px;
    }

    .ds-editorial-header h2 {
        font-size: 30px;
    }

    .ds-editorial-item {
        gap: 9px;
        padding: 8px;
    }

    .ds-editorial-item-image {
        flex-basis: 94px;
        width: 94px;
        min-height: 100px;
    }

    .ds-editorial-item-content h3 {
        font-size: 11px;
    }

    .ds-editorial-item-description {
        font-size: 8px;
    }

}


/* =========================================
   ACCESSIBILITY
========================================= */

.ds-editorial-section a:focus-visible {
    outline: 2px solid #9740db;
    outline-offset: 3px;
}

@media (prefers-reduced-motion: reduce) {

    .ds-editorial-section *,
    .ds-editorial-section *::before,
    .ds-editorial-section *::after {
        transition: none !important;
    }

}

</style>





<?php
/* =========================================
   DR SAFFRON CUSTOMER REVIEWS
   Uses actual approved WooCommerce reviews
========================================= */

global $wpdb;

$ds_reviews = [];

$ds_review_stats = $wpdb->get_row(
    $wpdb->prepare(
        "SELECT
            COUNT(DISTINCT c.comment_ID) AS review_count,
            AVG(CAST(cm.meta_value AS DECIMAL(3,2))) AS average_rating
        FROM {$wpdb->comments} c
        INNER JOIN {$wpdb->commentmeta} cm
            ON cm.comment_id = c.comment_ID
            AND cm.meta_key = %s
        INNER JOIN {$wpdb->posts} p
            ON p.ID = c.comment_post_ID
        WHERE
            c.comment_approved = %s
            AND c.comment_type = %s
            AND p.post_type = %s
            AND p.post_status = %s
            AND CAST(cm.meta_value AS UNSIGNED) BETWEEN 1 AND 5",
        'rating',
        '1',
        'review',
        'product',
        'publish'
    )
);

$ds_review_count = (int) ($ds_review_stats->review_count ?? 0);

$ds_average_rating = $ds_review_count > 0
    ? (float) $ds_review_stats->average_rating
    : 0;


/* =========================================
   GET LATEST APPROVED REVIEWS
========================================= */

$ds_reviews = get_comments([
    'status'    => 'approve',
    'type'      => 'review',
    'number'    => 8,
    'orderby'   => 'comment_date_gmt',
    'order'     => 'DESC',
    'post_type' => 'product',
]);

?>

<!-- =========================================
     DR SAFFRON CUSTOMER LOVE SECTION
========================================= -->

<section class="ds-review-section" id="ds-customer-reviews">

    <div class="ds-review-container">

        <!-- =================================
             SECTION HEADER
        ================================== -->

        <div class="ds-review-header">

            <div class="ds-review-heading">

                <span class="ds-review-eyebrow">
                    REAL EXPERIENCES, REAL LOVE
                </span>

                <h2>
                    Loved by You. <span>Trusted by Many.</span>
                </h2>

                <p>
                    Every skincare journey is personal.
                    Here's what our customers have to say about theirs.
                </p>

            </div>


            <!-- OVERALL RATING -->
            <div class="ds-review-summary">

                <?php if ($ds_review_count > 0) : ?>

                    <div class="ds-review-summary-score">
                        <?php echo esc_html(number_format($ds_average_rating, 1)); ?>
                        <span>/ 5</span>
                    </div>

                    <div class="ds-review-summary-stars">

                        <?php
                        echo wp_kses_post(
                            wc_get_rating_html(
                                $ds_average_rating,
                                $ds_review_count
                            )
                        );
                        ?>

                    </div>

                    <p>
                        Based on
                        <strong>
                            <?php echo esc_html(number_format_i18n($ds_review_count)); ?>
                        </strong>
                        customer reviews
                    </p>

                <?php else : ?>

                    <div class="ds-review-summary-empty">
                        Be the first to review
                    </div>

                    <p>
                        Your feedback helps others discover their skincare favourites.
                    </p>

                <?php endif; ?>

            </div>

        </div>


        <!-- =================================
             CUSTOMER REVIEWS CAROUSEL
        ================================== -->

        <?php if (!empty($ds_reviews)) : ?>

            <div class="ds-review-carousel">

                <!-- PREVIOUS -->
                <button
                    type="button"
                    class="ds-review-arrow ds-review-prev"
                    aria-label="Previous reviews"
                    disabled
                >
                    &#8592;
                </button>


                <!-- REVIEW VIEWPORT -->
                <div class="ds-review-viewport">

                    <div class="ds-review-track">

                        <?php foreach ($ds_reviews as $ds_review) : ?>

                            <?php

                            $ds_review_product = wc_get_product(
                                $ds_review->comment_post_ID
                            );

                            if (!$ds_review_product) {
                                continue;
                            }


                            // Customer information
                            $ds_review_author = get_comment_author($ds_review);

                            $ds_review_author = $ds_review_author
                                ? $ds_review_author
                                : 'Customer';

                            $ds_review_initial = function_exists('mb_substr')
                                ? mb_substr($ds_review_author, 0, 1)
                                : substr($ds_review_author, 0, 1);

                            // Review information
                            $ds_review_rating = (int) get_comment_meta(
                                $ds_review->comment_ID,
                                'rating',
                                true
                            );

                            if ($ds_review_rating < 1 || $ds_review_rating > 5) {
                                continue;
                            }

                            $ds_review_content = wp_trim_words(
                                wp_strip_all_tags($ds_review->comment_content),
                                35,
                                '...'
                            );

                            if (empty($ds_review_content)) {
                                continue;
                            }

                            $ds_review_date = get_comment_date(
                                'M j, Y',
                                $ds_review
                            );

                            $ds_review_product_name = $ds_review_product->get_name();

                            $ds_review_product_url = get_permalink(
                                $ds_review_product->get_id()
                            );

                            $ds_review_verified =
                                function_exists('wc_review_is_from_verified_owner')
                                && wc_review_is_from_verified_owner(
                                    $ds_review->comment_ID
                                );

                            ?>

                            <!-- REVIEW CARD -->
                            <article class="ds-review-card">

                                <!-- CARD TOP -->
                                <div class="ds-review-card-top">

                                    <div class="ds-review-quote-icon" aria-hidden="true">
                                        “
                                    </div>

                                    <span class="ds-review-date">
                                        <?php echo esc_html($ds_review_date); ?>
                                    </span>

                                </div>


                                <!-- CUSTOMER RATING -->
                                <div class="ds-review-card-rating">

                                    <?php
                                    echo wp_kses_post(
                                        wc_get_rating_html($ds_review_rating, 1)
                                    );
                                    ?>

                                </div>


                                <!-- REVIEW TEXT -->
                                <p class="ds-review-text">
                                    <?php echo esc_html($ds_review_content); ?>
                                </p>


                                <!-- PRODUCT REFERENCE -->
                                <div class="ds-review-product">

                                    <span class="ds-review-product-label">
                                        REVIEWED PRODUCT
                                    </span>

                                    <a href="<?php echo esc_url($ds_review_product_url); ?>">
                                        <?php echo esc_html($ds_review_product_name); ?>
                                    </a>

                                </div>


                                <!-- CUSTOMER DETAILS -->
                                <div class="ds-review-customer">

                                    <div class="ds-review-avatar">
                                        <?php echo esc_html(strtoupper($ds_review_initial)); ?>
                                    </div>

                                    <div class="ds-review-customer-info">

                                        <strong>
                                            <?php echo esc_html($ds_review_author); ?>
                                        </strong>

                                        <?php if ($ds_review_verified) : ?>

                                            <span class="ds-review-verified">
                                                <span aria-hidden="true">✓</span>
                                                Verified purchase
                                            </span>

                                        <?php else : ?>

                                            <span class="ds-review-customer-label">
                                                Dr. Saffron customer
                                            </span>

                                        <?php endif; ?>

                                    </div>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </div>


                <!-- NEXT -->
                <button
                    type="button"
                    class="ds-review-arrow ds-review-next"
                    aria-label="Next reviews"
                >
                    &#8594;
                </button>

            </div>


            <!-- CAROUSEL INDICATORS -->
            <div class="ds-review-dots" aria-label="Review navigation"></div>


        <?php else : ?>

            <!-- EMPTY REVIEW STATE -->
            <div class="ds-review-empty">

                <div class="ds-review-empty-icon">
                    ♡
                </div>

                <h3>Your experience could be featured here.</h3>

                <p>
                    Explore our skincare collection and share your experience
                    after trying your favourite product.
                </p>

                <a href="<?php echo esc_url(wc_get_page_permalink('shop') ?: home_url('/shop/')); ?>">
                    Explore Our Collection
                    <span aria-hidden="true">→</span>
                </a>

            </div>

        <?php endif; ?>


    </div>

</section>


<style>

/* =========================================
   REVIEW SECTION BASE
========================================= */

.ds-review-section,
.ds-review-section * {
    box-sizing: border-box;
}

.ds-review-section {
    width: 100%;
    padding: 80px 0;
    margin: 0;
    overflow: hidden;
    background: #fbf5ff;
}

.ds-review-container {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 0 35px;
}


/* =========================================
   SECTION HEADER
========================================= */

.ds-review-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 35px;
    margin-bottom: 42px;
}

.ds-review-heading {
    max-width: 690px;
}

.ds-review-eyebrow {
    display: block;
    margin-bottom: 13px;
    color: #9740db;
    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
}

.ds-review-heading h2 {
    margin: 0;
    color: #35005e;
    font-family: 'DM Serif Display', serif;
    font-size: clamp(34px, 4vw, 49px);
    font-weight: 400;
    line-height: 1.2;
}

.ds-review-heading h2 span {
    color: #9740db;
}

.ds-review-heading p {
    max-width: 490px;
    margin: 13px 0 0;
    color: #806f82;
    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    line-height: 1.8;
}


/* =========================================
   OVERALL RATING SUMMARY
========================================= */

.ds-review-summary {
    flex-shrink: 0;
    min-width: 220px;
    padding: 19px 23px;

    border: 1px solid #ead8f7;
    border-radius: 13px;

    background: #ffffff;
    text-align: center;
}

.ds-review-summary-score {
    color: #35005e;
    font-family: 'DM Serif Display', serif;
    font-size: 43px;
    line-height: 1.1;
}

.ds-review-summary-score span {
    color: #806f82;
    font-family: 'Manrope', sans-serif;
    font-size: 14px;
}

.ds-review-summary-stars {
    display: flex;
    justify-content: center;
    margin: 9px 0;
}

.ds-review-summary-stars .star-rating {
    float: none;
    margin: 0;
    color: #e6a34b;
    font-size: 15px;
}

.ds-review-summary-stars .star-rating::before {
    color: #eadfce;
}

.ds-review-summary-stars .star-rating span::before {
    color: #e6a34b;
}

.ds-review-summary p {
    margin: 0;
    color: #806f82;
    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    line-height: 1.6;
}

.ds-review-summary p strong {
    color: #35005e;
    font-weight: 700;
}

.ds-review-summary-empty {
    color: #35005e;
    font-family: 'DM Serif Display', serif;
    font-size: 23px;
}


/* =========================================
   REVIEW CAROUSEL
========================================= */

.ds-review-carousel {
    position: relative;
    width: 100%;
}

.ds-review-viewport {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;

    scroll-behavior: smooth;
    scroll-snap-type: x mandatory;

    scrollbar-width: none;
    -ms-overflow-style: none;
    overscroll-behavior-x: contain;
}

.ds-review-viewport::-webkit-scrollbar {
    display: none;
}


/* =========================================
   REVIEW TRACK
========================================= */

.ds-review-track {
    display: flex;
    align-items: stretch;
    gap: 20px;
    width: 100%;
}


/* =========================================
   REVIEW CARD
========================================= */

.ds-review-card {
    display: flex;
    flex-direction: column;

    flex: 0 0 calc((100% - 40px) / 3);
    min-width: 0;

    min-height: 295px;
    padding: 22px;

    border: 1px solid #eee3f5;
    border-radius: 15px;

    background: #ffffff;

    scroll-snap-align: start;

    transition:
        transform 0.3s ease,
        border-color 0.3s ease,
        box-shadow 0.3s ease;
}

.ds-review-card:hover {
    transform: translateY(-4px);
    border-color: #ddc3ef;
    box-shadow: 0 12px 30px rgba(53, 0, 94, 0.06);
}


/* =========================================
   CARD TOP
========================================= */

.ds-review-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 13px;
}

.ds-review-quote-icon {
    height: 40px;
    color: #cba5f0;
    font-family: 'DM Serif Display', serif;
    font-size: 56px;
    line-height: 1;
}

.ds-review-date {
    color: #a093a8;
    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    white-space: nowrap;
}


/* =========================================
   STARS
========================================= */

.ds-review-card-rating {
    display: flex;
    align-items: center;
    margin-bottom: 14px;
}

.ds-review-card-rating .star-rating {
    float: none;
    margin: 0;
    color: #e6a34b;
    font-size: 14px;
}

.ds-review-card-rating .star-rating::before {
    color: #eadfce;
}

.ds-review-card-rating .star-rating span::before {
    color: #e6a34b;
}


/* =========================================
   REVIEW TEXT
========================================= */

.ds-review-text {
    flex: 1;

    margin: 0 0 20px;
    padding: 0;

    color: #55495b;

    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    font-weight: 400;

    line-height: 1.85;
}


/* =========================================
   REVIEWED PRODUCT
========================================= */

.ds-review-product {
    padding: 13px 0;
    border-top: 1px solid #f0e8f5;
    border-bottom: 1px solid #f0e8f5;
}

.ds-review-product-label {
    display: block;
    margin-bottom: 5px;

    color: #a18eaa;

    font-family: 'Manrope', sans-serif;
    font-size: 8px;
    font-weight: 700;
    letter-spacing: 1.2px;
}

.ds-review-product a {
    color: #9740db;
    font-family: 'Manrope', sans-serif;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.5;
    text-decoration: none;
}

.ds-review-product a:hover {
    color: #35005e;
}


/* =========================================
   CUSTOMER INFORMATION
========================================= */

.ds-review-customer {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-top: 15px;
}

.ds-review-avatar {
    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    width: 39px;
    height: 39px;

    border-radius: 50%;

    background: #f1e3fb;
    color: #8230c3;

    font-family: 'Manrope', sans-serif;
    font-size: 14px;
    font-weight: 800;
}

.ds-review-customer-info {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}

.ds-review-customer-info strong {
    overflow: hidden;

    color: #35005e;

    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    font-weight: 700;

    text-overflow: ellipsis;
    white-space: nowrap;
}

.ds-review-verified,
.ds-review-customer-label {
    color: #8b7b91;
    font-family: 'Manrope', sans-serif;
    font-size: 9px;
    line-height: 1.4;
}

.ds-review-verified span {
    color: #39976a;
    font-weight: 800;
}


/* =========================================
   CAROUSEL ARROWS
========================================= */

.ds-review-arrow {
    position: absolute;
    top: 50%;
    z-index: 5;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 42px;
    height: 42px;

    margin: 0;
    padding: 0;

    border: 1px solid #ead8f7;
    border-radius: 50%;

    background: #ffffff;
    color: #9740db;

    font-size: 21px;
    cursor: pointer;

    transform: translateY(-50%);

    transition: all 0.25s ease;
}

.ds-review-prev {
    left: -17px;
}

.ds-review-next {
    right: -17px;
}

.ds-review-arrow:hover:not(:disabled) {
    background: #9740db;
    border-color: #9740db;
    color: #ffffff;
}

.ds-review-arrow:disabled {
    opacity: 0.3;
    cursor: default;
}


/* =========================================
   DOTS
========================================= */

.ds-review-dots {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    margin-top: 23px;
}

.ds-review-dot {
    width: 7px;
    height: 7px;
    padding: 0;
    border: none;
    border-radius: 20px;
    background: #d9c4e9;
    cursor: pointer;
    transition: all 0.25s ease;
}

.ds-review-dot.is-active {
    width: 22px;
    background: #9740db;
}


/* =========================================
   EMPTY REVIEW STATE
========================================= */

.ds-review-empty {
    padding: 48px 25px;
    border: 1px solid #ead8f7;
    border-radius: 15px;
    background: #ffffff;
    text-align: center;
}

.ds-review-empty-icon {
    margin-bottom: 12px;
    color: #9740db;
    font-size: 42px;
}

.ds-review-empty h3 {
    margin: 0 0 9px;
    color: #35005e;
    font-family: 'DM Serif Display', serif;
    font-size: 26px;
    font-weight: 400;
}

.ds-review-empty p {
    max-width: 470px;
    margin: 0 auto 18px;
    color: #806f82;
    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    line-height: 1.8;
}

.ds-review-empty a {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #9740db;
    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}


/* =========================================
   TABLET
========================================= */

@media screen and (max-width: 1024px) {

    .ds-review-container {
        padding: 0 25px;
    }

    .ds-review-card {
        flex-basis: calc((100% - 20px) / 2);
    }

    .ds-review-track {
        gap: 20px;
    }

}


/* =========================================
   MOBILE
========================================= */

@media screen and (max-width: 767px) {

    .ds-review-section {
        padding: 52px 0 58px;
    }

    .ds-review-container {
        padding: 0 17px;
    }

    .ds-review-header {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 22px;
        margin-bottom: 28px;
    }

    .ds-review-heading {
        max-width: 100%;
    }

    .ds-review-eyebrow {
        font-size: 9px;
        letter-spacing: 1.6px;
    }

    .ds-review-heading h2 {
        font-size: 34px;
        line-height: 1.18;
    }

    .ds-review-heading p {
        margin-top: 9px;
        font-size: 11px;
    }


    /* RATING SUMMARY */

    .ds-review-summary {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        flex-wrap: wrap;
        gap: 9px 14px;

        min-width: 0;
        padding: 13px 15px;

        text-align: left;
    }

    .ds-review-summary-score {
        font-size: 32px;
    }

    .ds-review-summary-stars {
        margin: 0;
    }

    .ds-review-summary p {
        flex-basis: 100%;
        font-size: 10px;
    }


    /* MOBILE CAROUSEL */

    .ds-review-viewport {
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-padding: 0;
        -webkit-overflow-scrolling: touch;
    }

    .ds-review-track {
        gap: 13px;
        width: max-content;
    }

    .ds-review-card {
        flex: 0 0 85vw;
        width: 85vw;
        max-width: 350px;

        min-height: 275px;
        padding: 19px;

        border-radius: 13px;

        scroll-snap-align: center;
    }

    .ds-review-text {
        font-size: 12px;
        line-height: 1.8;
    }

    .ds-review-arrow {
        width: 34px;
        height: 34px;
        font-size: 17px;
    }

    .ds-review-prev {
        left: -8px;
    }

    .ds-review-next {
        right: -8px;
    }

    .ds-review-empty {
        padding: 35px 18px;
    }

    .ds-review-empty h3 {
        font-size: 23px;
    }

}


/* =========================================
   ACCESSIBILITY
========================================= */

.ds-review-arrow:focus-visible,
.ds-review-dot:focus-visible,
.ds-review-product a:focus-visible,
.ds-review-empty a:focus-visible {
    outline: 2px solid #9740db;
    outline-offset: 4px;
}

@media (prefers-reduced-motion: reduce) {

    .ds-review-viewport {
        scroll-behavior: auto;
    }

    .ds-review-card,
    .ds-review-dot,
    .ds-review-arrow {
        transition: none;
    }

}

</style>


<script>
/* =========================================
   DR SAFFRON REVIEW CAROUSEL
========================================= */

(function () {

    function initDsReviews() {

        document.querySelectorAll('.ds-review-section').forEach(function (section) {

            if (section.dataset.initialized === 'true') {
                return;
            }

            section.dataset.initialized = 'true';

            const viewport = section.querySelector('.ds-review-viewport');
            const track = section.querySelector('.ds-review-track');

            const prev = section.querySelector('.ds-review-prev');
            const next = section.querySelector('.ds-review-next');

            const dotsContainer = section.querySelector('.ds-review-dots');

            if (!viewport || !track || !prev || !next) {
                return;
            }

            const cards = Array.from(
                track.querySelectorAll('.ds-review-card')
            );

            if (!cards.length) {
                return;
            }


            // Scroll distance
            function getScrollAmount() {

                const card = cards[0];

                const gap = parseFloat(
                    window.getComputedStyle(track).gap
                ) || 0;

                return card.getBoundingClientRect().width + gap;

            }


            // Navigation state
            function updateNavigation() {

                const maxScroll = Math.max(
                    0,
                    viewport.scrollWidth - viewport.clientWidth
                );

                prev.disabled = viewport.scrollLeft <= 2;

                next.disabled =
                    maxScroll <= 2 ||
                    viewport.scrollLeft >= maxScroll - 2;

            }


            // Current visible review
            function getActiveIndex() {

                const left = viewport.scrollLeft;

                const distance = getScrollAmount();

                if (distance <= 0) {
                    return 0;
                }

                return Math.max(
                    0,
                    Math.min(
                        cards.length - 1,
                        Math.round(left / distance)
                    )
                );

            }


            // Create mobile-friendly dots
            function buildDots() {

                if (!dotsContainer) {
                    return;
                }

                dotsContainer.innerHTML = '';

                const maxDots = Math.min(cards.length, 8);

                for (let i = 0; i < maxDots; i++) {

                    const dot = document.createElement('button');

                    dot.type = 'button';
                    dot.className = 'ds-review-dot';

                    dot.setAttribute(
                        'aria-label',
                        'Show review ' + (i + 1)
                    );

                    dot.addEventListener('click', function () {

                        viewport.scrollTo({
                            left: i * getScrollAmount(),
                            behavior: 'smooth'
                        });

                    });

                    dotsContainer.appendChild(dot);

                }

            }


            // Update active dot
            function updateDots() {

                if (!dotsContainer) {
                    return;
                }

                const dots = Array.from(
                    dotsContainer.querySelectorAll('.ds-review-dot')
                );

                const activeIndex = Math.min(
                    getActiveIndex(),
                    dots.length - 1
                );

                dots.forEach(function (dot, index) {

                    dot.classList.toggle(
                        'is-active',
                        index === activeIndex
                    );

                });

            }


            // Previous review
            prev.addEventListener('click', function () {

                viewport.scrollBy({
                    left: -getScrollAmount(),
                    behavior: 'smooth'
                });

            });


            // Next review
            next.addEventListener('click', function () {

                viewport.scrollBy({
                    left: getScrollAmount(),
                    behavior: 'smooth'
                });

            });


            // Scroll events
            viewport.addEventListener('scroll', function () {

                updateNavigation();
                updateDots();

            }, {
                passive: true
            });


            // Window resize
            window.addEventListener('resize', function () {

                updateNavigation();
                updateDots();

            });


            // Initialize
            buildDots();

            requestAnimationFrame(function () {
                updateNavigation();
                updateDots();
            });

        });

    }


    if (document.readyState === 'loading') {

        document.addEventListener('DOMContentLoaded', initDsReviews);

    } else {

        initDsReviews();

    }

})();
</script>



<?php
/* =========================================
   DR SAFFRON FINAL SHOPPING CTA
========================================= */

$ds_final_shop_url = function_exists('wc_get_page_permalink')
    ? wc_get_page_permalink('shop')
    : home_url('/shop/');

if (empty($ds_final_shop_url)) {
    $ds_final_shop_url = home_url('/shop/');
}


/* =========================================
   GET FEATURED PRODUCT IMAGE
========================================= */

$ds_final_product = null;

if (function_exists('wc_get_products')) {

    // First preference: featured product
    $ds_final_products = wc_get_products([
        'status'   => 'publish',
        'limit'    => 1,
        'featured' => true,
        'orderby'  => 'menu_order',
        'order'    => 'ASC',
    ]);

    // Fallback: latest product
    if (empty($ds_final_products)) {

        $ds_final_products = wc_get_products([
            'status'  => 'publish',
            'limit'   => 1,
            'orderby' => 'date',
            'order'   => 'DESC',
        ]);
    }

    if (!empty($ds_final_products)) {
        $ds_final_product = $ds_final_products[0];
    }
}

?>

<!-- =========================================
     DR SAFFRON FINAL SHOPPING CTA
========================================= -->

<section class="ds-final-cta-section">

    <div class="ds-final-cta-container">

        <div class="ds-final-cta-content">

            <!-- EYEBROW -->
            <span class="ds-final-cta-eyebrow">
                YOUR SKIN. YOUR RITUAL. YOUR GLOW.
            </span>


            <!-- MAIN HEADING -->
            <h2 class="ds-final-cta-title">
                Your Daily Skincare
                <span>Ritual Starts Here.</span>
            </h2>


            <!-- DESCRIPTION -->
            <p class="ds-final-cta-description">
                Give your skin the attention it deserves.
                Discover thoughtfully crafted skincare essentials
                and find the formulas that feel right for you.
            </p>


            <!-- SHOP BUTTON -->
            <div class="ds-final-cta-actions">

                <a
                    href="<?php echo esc_url($ds_final_shop_url); ?>"
                    class="ds-final-cta-button"
                >

                    <span>Explore All Products</span>

                    <span class="ds-final-cta-arrow" aria-hidden="true">
                        →
                    </span>

                </a>

            </div>


            <!-- SUPPORTING TEXT -->
            <span class="ds-final-cta-note">
                A little self-care goes a long way.
            </span>

        </div>


        <!-- =================================
             PRODUCT VISUAL
        ================================== -->


    </div>

</section>


<style>

/* =========================================
   DR SAFFRON FINAL CTA
========================================= */

.ds-final-cta-section,
.ds-final-cta-section * {
    box-sizing: border-box;
}

.ds-final-cta-section {
    position: relative;
    width: 100%;
    margin: 0;
    padding: 75px 25px;
    overflow: hidden;

    background:
        radial-gradient(
            circle at 82% 45%,
            rgba(151, 64, 219, 0.42),
            transparent 36%
        ),
        linear-gradient(
            115deg,
            #280044 0%,
            #35005e 55%,
            #4c1675 100%
        );
}


/* =========================================
   MAIN CONTAINER
========================================= */

.ds-final-cta-container {
    position: relative;
    z-index: 2;

    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    align-items: center;
    gap: 55px;

    width: 100%;
    max-width: 1250px;
    margin: 0 auto;
}


/* =========================================
   CONTENT
========================================= */

.ds-final-cta-content {
    width: 100%;
    max-width: 640px;
}


/* EYEBROW */

.ds-final-cta-eyebrow {
    display: inline-block;
    margin-bottom: 19px;

    color: #e0befa;

    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2.5px;
    text-transform: uppercase;
}


/* HEADING */

.ds-final-cta-title {
    margin: 0;
    padding: 0;

    color: #ffffff;

    font-family: 'DM Serif Display', serif;
    font-size: clamp(42px, 5vw, 64px);
    font-weight: 400;
    line-height: 1.12;
    letter-spacing: -0.5px;
}

.ds-final-cta-title span {
    display: block;
    color: #d9b2fa;
}


/* DESCRIPTION */

.ds-final-cta-description {
    max-width: 500px;
    margin: 22px 0 0;

    color: #e1d0ed;

    font-family: 'Manrope', sans-serif;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.9;
}


/* =========================================
   BUTTON
========================================= */

.ds-final-cta-actions {
    display: flex;
    align-items: center;
    margin-top: 30px;
}

.ds-final-cta-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 25px;

    min-height: 53px;
    padding: 13px 23px;

    border: 1px solid #ffffff;
    border-radius: 7px;

    background: #ffffff;
    color: #35005e;

    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    font-weight: 800;

    text-decoration: none !important;

    transition:
        background 0.3s ease,
        color 0.3s ease,
        transform 0.3s ease,
        border-color 0.3s ease;
}

.ds-final-cta-button:hover {
    background: #9740db;
    border-color: #9740db;
    color: #ffffff;
    transform: translateY(-3px);
}

.ds-final-cta-arrow {
    font-size: 21px;
    line-height: 1;
    transition: transform 0.3s ease;
}

.ds-final-cta-button:hover .ds-final-cta-arrow {
    transform: translateX(5px);
}


/* SUPPORTING TEXT */

.ds-final-cta-note {
    display: block;
    margin-top: 22px;

    color: #cba5f0;

    font-family: 'Manrope', sans-serif;
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.3px;
}


/* =========================================
   PRODUCT IMAGE VISUAL
========================================= */

.ds-final-cta-visual {
    position: relative;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 100%;
    min-height: 440px;
}


/* SOFT BACKGROUND GLOW */

.ds-final-cta-glow {
    position: absolute;

    width: 340px;
    height: 340px;

    border-radius: 50%;

    background: radial-gradient(
        circle,
        rgba(203, 165, 240, 0.36),
        rgba(151, 64, 219, 0.08) 60%,
        transparent 75%
    );

    filter: blur(8px);
}


/* PRODUCT IMAGE AREA */

.ds-final-cta-product {
    position: relative;
    z-index: 2;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 100%;
    max-width: 420px;
    height: 420px;

    transition: transform 0.5s ease;
}

.ds-final-cta-product:hover {
    transform: translateY(-7px);
}

.ds-final-cta-product a {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 100%;
    height: 100%;
}

.ds-final-cta-image {
    display: block;

    width: 100% !important;
    height: 100% !important;

    max-width: 100% !important;
    max-height: 100% !important;

    margin: 0 !important;
    padding: 20px;

    border: none !important;

    object-fit: contain !important;
    object-position: center;

    filter: drop-shadow(
        0 22px 28px rgba(0, 0, 0, 0.23)
    );
}


/* =========================================
   DECORATIVE ELEMENTS
========================================= */

.ds-final-cta-decoration {
    position: absolute;
    z-index: 1;

    border-radius: 50%;

    border: 1px solid rgba(224, 190, 250, 0.20);

    pointer-events: none;
}

.ds-final-cta-decoration-one {
    width: 410px;
    height: 410px;
}

.ds-final-cta-decoration-two {
    width: 475px;
    height: 475px;

    border-color: rgba(224, 190, 250, 0.10);
}


/* =========================================
   TABLET
========================================= */

@media screen and (max-width: 1024px) {

    .ds-final-cta-section {
        padding: 65px 24px;
    }

    .ds-final-cta-container {
        gap: 25px;
    }

    .ds-final-cta-title {
        font-size: 46px;
    }

    .ds-final-cta-visual {
        min-height: 350px;
    }

    .ds-final-cta-product {
        height: 350px;
    }

    .ds-final-cta-glow {
        width: 280px;
        height: 280px;
    }

    .ds-final-cta-decoration-one {
        width: 330px;
        height: 330px;
    }

    .ds-final-cta-decoration-two {
        width: 380px;
        height: 380px;
    }

}


/* =========================================
   MOBILE
========================================= */

@media screen and (max-width: 767px) {

    .ds-final-cta-section {
        padding: 55px 20px 45px;

        background:
            radial-gradient(
                circle at 50% 75%,
                rgba(151, 64, 219, 0.32),
                transparent 45%
            ),
            linear-gradient(
                145deg,
                #280044,
                #35005e 65%,
                #4c1675
            );
    }

    .ds-final-cta-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 22px;

        text-align: center;
    }


    /* CONTENT */

    .ds-final-cta-content {
        max-width: 450px;
    }

    .ds-final-cta-eyebrow {
        margin-bottom: 13px;
        font-size: 9px;
        letter-spacing: 1.7px;
    }

    .ds-final-cta-title {
        font-size: clamp(36px, 9vw, 47px);
        line-height: 1.13;
    }

    .ds-final-cta-description {
        max-width: 340px;
        margin: 14px auto 0;

        font-size: 12px;
        line-height: 1.8;
    }


    /* BUTTON */

    .ds-final-cta-actions {
        justify-content: center;
        margin-top: 22px;
    }

    .ds-final-cta-button {
        min-height: 47px;
        padding: 11px 19px;
        gap: 17px;
        font-size: 11px;
    }

    .ds-final-cta-note {
        margin-top: 15px;
        font-size: 10px;
    }


    /* PRODUCT IMAGE */

    .ds-final-cta-visual {
        width: 100%;
        min-height: 270px;
        margin-top: 3px;
    }

    .ds-final-cta-product {
        width: 100%;
        max-width: 300px;
        height: 290px;
    }

    .ds-final-cta-image {
        padding: 12px;
    }

    .ds-final-cta-glow {
        width: 230px;
        height: 230px;
    }

    .ds-final-cta-decoration-one {
        width: 270px;
        height: 270px;
    }

    .ds-final-cta-decoration-two {
        width: 320px;
        height: 320px;
    }

}


/* =========================================
   SMALL MOBILE
========================================= */

@media screen and (max-width: 380px) {

    .ds-final-cta-section {
        padding: 47px 17px 38px;
    }

    .ds-final-cta-title {
        font-size: 34px;
    }

    .ds-final-cta-description {
        font-size: 11px;
    }

    .ds-final-cta-visual {
        min-height: 245px;
    }

    .ds-final-cta-product {
        height: 255px;
    }

}


/* =========================================
   ACCESSIBILITY
========================================= */

@media (prefers-reduced-motion: reduce) {

    .ds-final-cta-product,
    .ds-final-cta-button,
    .ds-final-cta-arrow {
        transition: none;
    }

}

</style>


<?php get_footer(); ?>