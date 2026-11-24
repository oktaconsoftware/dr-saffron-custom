<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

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
