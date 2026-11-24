<?php
if (!defined('ABSPATH')) {
    exit;
}

$hero_desktop = get_template_directory_uri() . '/assets/images/hero-desktop.png';
$hero_mobile  = get_template_directory_uri() . '/assets/images/hero-mobile.png';
$hero_product_url = 'https://drsaffron.in/shop/bestseller/dr-saffrons-bodywash/';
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
