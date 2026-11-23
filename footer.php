
<?php
/**
 * Dr. Saffron - Custom Theme Footer
 */

$ds_footer_shop = function_exists('wc_get_page_permalink')
    ? wc_get_page_permalink('shop')
    : home_url('/shop/');

if (!$ds_footer_shop) {
    $ds_footer_shop = home_url('/shop/');
}


/* WooCommerce pages */

$ds_footer_account_id = function_exists('wc_get_page_id')
    ? wc_get_page_id('myaccount')
    : 0;

$ds_footer_cart_id = function_exists('wc_get_page_id')
    ? wc_get_page_id('cart')
    : 0;

$ds_footer_terms_id = function_exists('wc_get_page_id')
    ? wc_get_page_id('terms')
    : 0;

$ds_footer_account = $ds_footer_account_id > 0
    ? get_permalink($ds_footer_account_id)
    : home_url('/my-account/');

$ds_footer_cart = $ds_footer_cart_id > 0
    ? get_permalink($ds_footer_cart_id)
    : home_url('/cart/');

$ds_footer_terms = $ds_footer_terms_id > 0
    ? get_permalink($ds_footer_terms_id)
    : '';


/* WordPress policy page */

$ds_footer_privacy = get_privacy_policy_url();


/* Optional website pages */

$ds_footer_about_page = get_page_by_path('about-us');
$ds_footer_contact_page = get_page_by_path('contact');
$ds_footer_faq_page = get_page_by_path('faq');
$ds_footer_shipping_page = get_page_by_path('shipping-policy');
$ds_footer_returns_page = get_page_by_path('refund-return-policy');


/* Product categories */

$ds_footer_categories = [];

if (taxonomy_exists('product_cat')) {

    $ds_footer_categories = get_terms([
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'number'     => 5,
        'orderby'    => 'count',
        'order'      => 'DESC',
        'exclude'    => [
            (int) get_option('default_product_cat', 0)
        ],
    ]);

    if (is_wp_error($ds_footer_categories)) {
        $ds_footer_categories = [];
    }
}


/* Site branding */

$ds_footer_site_name = get_bloginfo('name');

if (!$ds_footer_site_name) {
    $ds_footer_site_name = 'Dr. Saffron';
}

?>

<!-- =========================================
     DR SAFFRON FOOTER
========================================= -->

<footer class="ds-site-footer" role="contentinfo">

    <div class="ds-footer-container">

        <!-- =====================================
             MAIN FOOTER CONTENT
        ====================================== -->

        <div class="ds-footer-main">


            <!-- BRAND COLUMN -->
            <div class="ds-footer-brand-column">

                <!-- LOGO -->
                <div class="ds-footer-logo">

                    <?php if (has_custom_logo()) : ?>

                        <?php the_custom_logo(); ?>

                    <?php else : ?>

                        <a
                            href="<?php echo esc_url(home_url('/')); ?>"
                            class="ds-footer-brand-name"
                        >
                            <?php echo esc_html($ds_footer_site_name); ?>
                        </a>

                    <?php endif; ?>

                </div>


                <!-- BRAND DESCRIPTION -->
                <p class="ds-footer-brand-description">
                    A thoughtful approach to everyday skincare.
                    Discover skincare essentials designed to make
                    your daily beauty ritual feel special.
                </p>


                <!-- BRAND MESSAGE -->
                <div class="ds-footer-brand-note">

                    <span class="ds-footer-heart">♡</span>

                    <span>
                        Made for your everyday self-care.
                    </span>

                </div>

            </div>


            <!-- =================================
                 SHOP COLUMN
            ================================== -->

            <div class="ds-footer-column">

                <h3 class="ds-footer-heading">
                    EXPLORE
                </h3>

                <ul class="ds-footer-links">

                    <li>
                        <a href="<?php echo esc_url($ds_footer_shop); ?>">
                            Shop All
                        </a>
                    </li>

                    <?php if (!empty($ds_footer_categories)) : ?>

                        <?php foreach ($ds_footer_categories as $ds_footer_category) : ?>

                            <li>

                                <a href="<?php echo esc_url(get_term_link($ds_footer_category)); ?>">
                                    <?php echo esc_html($ds_footer_category->name); ?>
                                </a>

                            </li>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </ul>

            </div>


            <!-- =================================
                 CUSTOMER CARE COLUMN
            ================================== -->

            <div class="ds-footer-column">

                <h3 class="ds-footer-heading">
                    CUSTOMER CARE
                </h3>

                <ul class="ds-footer-links">

                    <li>
                        <a href="<?php echo esc_url($ds_footer_account); ?>">
                            My Account
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo esc_url($ds_footer_cart); ?>">
                            Shopping Cart
                        </a>
                    </li>

                    <?php if ($ds_footer_contact_page) : ?>

                        <li>
                            <a href="<?php echo esc_url(get_permalink($ds_footer_contact_page)); ?>">
                                Contact Us
                            </a>
                        </li>

                    <?php endif; ?>


                    <?php if ($ds_footer_faq_page) : ?>

                        <li>
                            <a href="<?php echo esc_url(get_permalink($ds_footer_faq_page)); ?>">
                                Frequently Asked Questions
                            </a>
                        </li>

                    <?php endif; ?>


                    <?php if ($ds_footer_shipping_page) : ?>

                        <li>
                            <a href="<?php echo esc_url(get_permalink($ds_footer_shipping_page)); ?>">
                                Shipping Information
                            </a>
                        </li>

                    <?php endif; ?>


                    <?php if ($ds_footer_returns_page) : ?>

                        <li>
                            <a href="<?php echo esc_url(get_permalink($ds_footer_returns_page)); ?>">
                                Returns & Refunds
                            </a>
                        </li>

                    <?php endif; ?>

                </ul>

            </div>


            <!-- =================================
                 ABOUT COLUMN
            ================================== -->

            <div class="ds-footer-column">

                <h3 class="ds-footer-heading">
                    ABOUT US
                </h3>

                <ul class="ds-footer-links">

                    <?php if ($ds_footer_about_page) : ?>

                        <li>
                            <a href="<?php echo esc_url(get_permalink($ds_footer_about_page)); ?>">
                                Our Story
                            </a>
                        </li>

                    <?php endif; ?>


                    <?php if ($ds_footer_privacy) : ?>

                        <li>
                            <a href="<?php echo esc_url($ds_footer_privacy); ?>">
                                Privacy Policy
                            </a>
                        </li>

                    <?php endif; ?>


                    <?php if ($ds_footer_terms) : ?>

                        <li>
                            <a href="<?php echo esc_url($ds_footer_terms); ?>">
                                Terms & Conditions
                            </a>
                        </li>

                    <?php endif; ?>

                </ul>

            </div>

        </div>


        <!-- =====================================
             FOOTER DIVIDER
        ====================================== -->

        <div class="ds-footer-divider"></div>


        <!-- =====================================
             FOOTER BOTTOM
        ====================================== -->

        <div class="ds-footer-bottom">

            <!-- COPYRIGHT -->
            <div class="ds-footer-copyright">

                <span>
                    © <?php echo esc_html(wp_date('Y')); ?>
                    <?php echo esc_html($ds_footer_site_name); ?>.
                </span>

                <span>
                    All rights reserved.
                </span>

            </div>


            <!-- BOTTOM LINKS -->
            <div class="ds-footer-bottom-links">

          


                <?php if ($ds_footer_terms) : ?>

                    <a href="<?php echo esc_url($ds_footer_terms); ?>">
                        Terms
                    </a>

                <?php endif; ?>

            </div>


            <!-- BRAND SIGNATURE -->
            <div class="ds-footer-signature">

                Crafted with
                <span aria-label="love">♥</span>
                for your skin.     

            </div>
             <div class="ds-footer-signature">

                Website designed & developed by
                
                <a href="https://oktacon.com" target="_blank" style="color: #3182ce;">Oktacon Softwares</a>
            </div>

        </div>

    </div>

</footer>


<style>

/* =========================================
   DR SAFFRON FOOTER BASE
========================================= */

.ds-site-footer,
.ds-site-footer * {
    box-sizing: border-box;
}

.ds-site-footer {
    position: relative;
    width: 100%;
    margin: 0;
    padding: 0;
    overflow: hidden;

    background: #280044;
    color: #ffffff;

    font-family: 'Manrope', sans-serif;
}

.ds-footer-container {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 0 35px;
}


/* =========================================
   MAIN FOOTER GRID
========================================= */

.ds-footer-main {
    display: grid;
    grid-template-columns: 1.6fr 1fr 1.2fr 1fr;
    gap: 45px;

    padding: 65px 0 55px;
}


/* =========================================
   BRAND COLUMN
========================================= */

.ds-footer-brand-column {
    max-width: 340px;
}

.ds-footer-logo {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}

.ds-footer-logo .custom-logo-link {
    display: inline-flex;
    align-items: center;
}

.ds-footer-logo .custom-logo {
    display: block;
    width: auto;
    max-width: 190px;
    max-height: 65px;
    object-fit: contain;

    filter: brightness(0) invert(1);
}

.ds-footer-brand-name {
    color: #ffffff;
    font-family: 'DM Serif Display', serif;
    font-size: 34px;
    font-weight: 400;
    text-decoration: none;
}

.ds-footer-brand-description {
    max-width: 310px;
    margin: 0;

    color: #cbb8d8;

    font-size: 12px;
    line-height: 1.9;
    font-weight: 400;
}


/* BRAND NOTE */

.ds-footer-brand-note {
    display: flex;
    align-items: center;
    gap: 9px;

    margin-top: 22px;

    color: #d9b2fa;

    font-size: 11px;
    font-weight: 500;
}

.ds-footer-heart {
    color: #e6a1bc;
    font-size: 21px;
    line-height: 1;
}


/* =========================================
   FOOTER COLUMNS
========================================= */

.ds-footer-column {
    min-width: 0;
}

.ds-footer-heading {
    margin: 4px 0 22px;

    color: #e0befa;

    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.8px;
    line-height: 1.4;
}


/* =========================================
   FOOTER LINKS
========================================= */

.ds-footer-links {
    display: flex;
    flex-direction: column;
    gap: 14px;

    margin: 0;
    padding: 0;

    list-style: none;
}

.ds-footer-links li {
    margin: 0;
    padding: 0;
}

.ds-footer-links a {
    display: inline-block;

    color: #c9b7d5;

    font-family: 'Manrope', sans-serif;
    font-size: 12px;
    font-weight: 400;

    line-height: 1.6;
    text-decoration: none;

    transition:
        color 0.25s ease,
        transform 0.25s ease;
}

.ds-footer-links a:hover {
    color: #ffffff;
    transform: translateX(4px);
}


/* =========================================
   FOOTER DIVIDER
========================================= */

.ds-footer-divider {
    width: 100%;
    height: 1px;

    background: rgba(224, 190, 250, 0.17);
}


/* =========================================
   FOOTER BOTTOM
========================================= */

.ds-footer-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;

    gap: 18px;

    padding: 23px 0 25px;
}


/* COPYRIGHT */

.ds-footer-copyright {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;

    color: #aa96b8;

    font-family: 'Manrope', sans-serif;
    font-size: 10px;
    line-height: 1.7;
}


/* BOTTOM LINKS */

.ds-footer-bottom-links {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 19px;
}

.ds-footer-bottom-links a {
    color: #aa96b8;

    font-family: 'Manrope', sans-serif;
    font-size: 10px;

    text-decoration: none;

    transition: color 0.25s ease;
}

.ds-footer-bottom-links a:hover {
    color: #ffffff;
}


/* BRAND SIGNATURE */

.ds-footer-signature {
    color: #cbb8d8;

    font-family: 'Manrope', sans-serif;
    font-size: 10px;
}

.ds-footer-signature span {
    color: #e6a1bc;
}


/* =========================================
   TABLET RESPONSIVE
========================================= */

@media screen and (max-width: 1024px) {

    .ds-footer-container {
        padding: 0 25px;
    }

    .ds-footer-main {
        grid-template-columns: 1.4fr 1fr 1fr;
        gap: 35px;
    }

    .ds-footer-brand-column {
        grid-column: 1 / -1;
        max-width: 450px;
    }

}


/* =========================================
   MOBILE RESPONSIVE
========================================= */

@media screen and (max-width: 767px) {

    .ds-footer-container {
        padding: 0 20px;
    }

    .ds-footer-main {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 36px 23px;

        padding: 45px 0 35px;
    }


    /* BRAND FULL WIDTH */

    .ds-footer-brand-column {
        grid-column: 1 / -1;
        max-width: 100%;
    }

    .ds-footer-logo {
        margin-bottom: 14px;
    }

    .ds-footer-logo .custom-logo {
        max-width: 165px;
        max-height: 55px;
    }

    .ds-footer-brand-name {
        font-size: 30px;
    }

    .ds-footer-brand-description {
        max-width: 350px;
        font-size: 11px;
        line-height: 1.8;
    }

    .ds-footer-brand-note {
        margin-top: 16px;
        font-size: 10px;
    }


    /* FOOTER COLUMNS */

    .ds-footer-heading {
        margin-bottom: 17px;
        font-size: 9px;
        letter-spacing: 1.3px;
    }

    .ds-footer-links {
        gap: 12px;
    }

    .ds-footer-links a {
        font-size: 11px;
    }


    /* FOOTER BOTTOM */

    .ds-footer-bottom {
        flex-direction: column;
        align-items: flex-start;
        gap: 13px;

        padding: 20px 0 23px;
    }

    .ds-footer-copyright {
        font-size: 9px;
    }

    .ds-footer-bottom-links {
        justify-content: flex-start;
        gap: 16px;
    }

    .ds-footer-bottom-links a {
        font-size: 9px;
    }

    .ds-footer-signature {
        font-size: 9px;
    }

}


/* =========================================
   SMALL MOBILE
========================================= */

@media screen and (max-width: 380px) {

    .ds-footer-container {
        padding: 0 15px;
    }

    .ds-footer-main {
        gap: 30px 16px;
    }

    .ds-footer-heading {
        font-size: 8px;
    }

    .ds-footer-links a {
        font-size: 10px;
    }

}


/* =========================================
   ACCESSIBILITY
========================================= */

.ds-site-footer a:focus-visible {
    outline: 2px solid #e0befa;
    outline-offset: 4px;
}

@media (prefers-reduced-motion: reduce) {

    .ds-site-footer a {
        transition: none;
    }

}

</style>


<?php wp_footer(); ?>

</body>
</html>
