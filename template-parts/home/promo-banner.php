<?php
$ds_promo_desktop = get_template_directory_uri() . '/assets/images/promo-banner.png';
$ds_promo_mobile  = get_template_directory_uri() . '/assets/images/promo-banner-mobile.png';
?>

<!-- DR SAFFRON FULL WIDTH PROMOTIONAL BANNER -->

<section class="m-0 w-full overflow-hidden bg-white p-0 leading-[0]">

    <picture class="m-0 block w-full p-0">

        <!-- MOBILE IMAGE -->
        <source
            media="(max-width: 767px)"
            srcset="<?php echo esc_url($ds_promo_mobile); ?>"
        >

        <!-- DESKTOP IMAGE -->
        <img
            src="<?php echo esc_url($ds_promo_desktop); ?>"
            alt="Discover Dr. Saffron skincare collection"
            class="m-0 block h-auto w-full max-w-none rounded-none border-0 p-0"
            loading="lazy"
            decoding="async"
        >

    </picture>

</section>