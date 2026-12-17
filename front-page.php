<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

/**
 * Dr. Saffron homepage component loader.
 * Edit each section in template-parts/home/ without changing this file.
 */

get_template_part('template-parts/home/hero-marquee');
get_template_part('template-parts/home/product-carousel');
get_template_part('template-parts/home/video-showcase');
get_template_part('template-parts/home/promo-banner');
get_template_part('template-parts/home/editorial-products');
// get_template_part('template-parts/home/customer-reviews');
get_template_part('template-parts/home/final-cta');

get_footer();
