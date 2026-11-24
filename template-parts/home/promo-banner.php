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

