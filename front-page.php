<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();


$hero_desktop = get_template_directory_uri() . '/assets/images/hero-desktop.png';
$hero_mobile  = get_template_directory_uri() . '/assets/images/hero-mobile.png';

// Change this to your product URL
$hero_product_url = home_url('https://drsaffron.in/shop/bestseller/dr-saffrons-bodywash/');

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
}


/* =========================================
   DESKTOP HERO BANNER
========================================= */

.ds-fullscreen-hero {
    position: relative;
    display: block;
    width: 100%;
    height: 50vh;
    min-height: 600px;
    margin: 0;
    padding: 0;
    overflow: hidden;
    line-height: 0;
}

.ds-fullscreen-hero-link {
    display: block;
    width: 100%;
    height: 100%;
    margin: 0;
    padding: 0;
    line-height: 0;
}

.ds-fullscreen-hero-picture {
    display: block;
    width: 100%;
    height: 100%;
    margin: 0;
    padding: 0;
}

.ds-fullscreen-hero-image {
    display: block;
    width: 100% !important;
    max-width: none !important;
    height: 100% !important;
    margin: 0;
    padding: 0;
    border: 0;
    object-fit: cover;
    object-position: center center;
}


/* =========================================
   RUNNING ANNOUNCEMENT STRIP
========================================= */

.ds-running-strip {
    display: block;
    position: relative;
    width: 100%;
    max-width: 100%;
    overflow: hidden;
    margin: 0;
    padding: 14px 0;
    background: #9740db;
    color: #ffffff;
    white-space: nowrap;
    line-height: normal;
}

.ds-running-track {
    display: flex;
    align-items: center;
    width: max-content;
    animation: ds-running-animation 28s linear infinite;
    will-change: transform;
}

.ds-running-content {
    display: flex;
    align-items: center;
    flex-shrink: 0;
    gap: 45px;
    padding-right: 45px;
}

.ds-running-content span {
    display: inline-block;
    flex-shrink: 0;
    color: #ffffff;
    font-family: 'Manrope', sans-serif;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.ds-running-content .ds-running-separator {
    font-size: 15px;
    color: #e8c9ff;
}


/* =========================================
   INFINITE RUNNING ANIMATION
========================================= */

@keyframes ds-running-animation {

    from {
        transform: translateX(0);
    }

    to {
        transform: translateX(-50%);
    }

}


/* =========================================
   MOBILE HERO BANNER
========================================= */

@media screen and (max-width: 767px) {

    .ds-fullscreen-hero {
        display: block;
        width: 100%;
        height: auto !important;
        min-height: 0 !important;
        max-height: none;
        overflow: hidden;
        aspect-ratio: auto;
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
        object-fit: unset;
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
    }

}

</style>


<!-- TRUST SECTION -->
<section class="border-y border-gray-100 bg-white">

    <div class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-6 py-10 md:grid-cols-4">

        <div class="text-center">
            <h3 class="font-semibold text-[#351B50]">Premium Quality</h3>
            <p class="mt-2 text-sm text-gray-500">Carefully selected</p>
        </div>

        <div class="text-center">
            <h3 class="font-semibold text-[#351B50]">Rich Aroma</h3>
            <p class="mt-2 text-sm text-gray-500">Authentic saffron</p>
        </div>

        <div class="text-center">
            <h3 class="font-semibold text-[#351B50]">Secure Shopping</h3>
            <p class="mt-2 text-sm text-gray-500">Safe checkout</p>
        </div>

        <div class="text-center">
            <h3 class="font-semibold text-[#351B50]">Customer Care</h3>
            <p class="mt-2 text-sm text-gray-500">Dedicated support</p>
        </div>

    </div>

</section>


<!-- BEST SELLERS -->
<section class="bg-white px-6 py-20">

    <div class="mx-auto max-w-7xl">

        <div class="mb-12 text-center">

            <p class="mb-3 text-sm uppercase tracking-[0.25em] text-[#6B3FA0]">
                Our Collection
            </p>

            <h2 class="text-3xl font-semibold text-[#351B50] md:text-5xl">
                Explore Our Finest
            </h2>

            <p class="mx-auto mt-4 max-w-xl text-gray-500">
                Discover products crafted to bring quality,
                richness and authentic flavour to every moment.
            </p>

        </div>

        <?php if (class_exists('WooCommerce')) : ?>

            <?php
            echo do_shortcode(
                '[products limit="4" columns="4" orderby="popularity"]'
            );
            ?>

        <?php endif; ?>

        <div class="mt-12 text-center">

            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"
               class="inline-block rounded-full border border-[#351B50] px-8 py-3 text-[#351B50] transition hover:bg-[#351B50] hover:text-white">

                View All Products

            </a>

        </div>

    </div>

</section>


<!-- OUR STORY -->
<section id="our-story" class="bg-[#FAF7F2] px-6 py-20">

    <div class="mx-auto grid max-w-7xl items-center gap-12 md:grid-cols-2">

        <div class="overflow-hidden rounded-3xl">

            <img
                src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=1200&q=85"
                alt="Natural spices and ingredients"
                class="h-[400px] w-full object-cover"
            >

        </div>

        <div>

            <p class="mb-4 text-sm uppercase tracking-[0.25em] text-[#6B3FA0]">
                Our Story
            </p>

            <h2 class="mb-6 text-3xl font-semibold leading-tight text-[#351B50] md:text-5xl">
                The Golden Touch of Saffron
            </h2>

            <p class="mb-6 leading-8 text-gray-600">
                At Dr. Saffron, we believe that exceptional quality
                begins with nature. Our passion is bringing the richness
                of authentic saffron and carefully selected products
                to your everyday life.
            </p>

            <a href="<?php echo esc_url(home_url('/about-us/')); ?>"
               class="inline-block rounded-full bg-[#351B50] px-8 py-4 text-white">

                Know More About Us

            </a>

        </div>

    </div>

</section>


<!-- CTA -->
<section class="bg-[#351B50] px-6 py-20 text-center text-white">

    <div class="mx-auto max-w-3xl">

        <h2 class="text-3xl font-semibold md:text-5xl">
            Bring Nature's Richness Home
        </h2>

        <p class="mt-6 leading-8 text-white/75">
            Explore our collection and experience the golden touch
            of premium quality.
        </p>

        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"
           class="mt-8 inline-block rounded-full bg-[#D4A43A] px-8 py-4 font-semibold text-[#351B50]">

            Shop the Collection

        </a>

    </div>

</section>

<?php get_footer(); ?>