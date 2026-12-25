<?php
$theme_uri = get_template_directory_uri();
$theme_dir = get_template_directory();

// AVIF file paths
$ds_promo_desktop_avif_path = $theme_dir . '/assets/images/promo-banner.avif';
$ds_promo_mobile_avif_path  = $theme_dir . '/assets/images/promo-banner-mobile.avif';

// AVIF URLs
$ds_promo_desktop_avif = $theme_uri . '/assets/images/promo-banner.avif';
$ds_promo_mobile_avif  = $theme_uri . '/assets/images/promo-banner-mobile.avif';

// Original PNG fallbacks
$ds_promo_desktop_png = $theme_uri . '/assets/images/promo-banner.png';
$ds_promo_mobile_png  = $theme_uri . '/assets/images/promo-banner-mobile.png';
?>

<!-- DR SAFFRON FULL WIDTH PROMOTIONAL BANNER -->

<section class="m-0 w-full overflow-hidden bg-white p-0 leading-[0]">

    <picture class="m-0 block w-full p-0">

        <!-- MOBILE AVIF -->
        <?php if (file_exists($ds_promo_mobile_avif_path)) : ?>
            <source
                media="(max-width: 767px)"
                type="image/avif"
                srcset="<?php echo esc_url($ds_promo_mobile_avif . '?ver=' . filemtime($ds_promo_mobile_avif_path)); ?>"
            >
        <?php endif; ?>

        <!-- MOBILE PNG FALLBACK -->
        <source
            media="(max-width: 767px)"
            srcset="<?php echo esc_url($ds_promo_mobile_png); ?>"
        >

        <!-- DESKTOP AVIF -->
        <?php if (file_exists($ds_promo_desktop_avif_path)) : ?>
            <source
                media="(min-width: 768px)"
                type="image/avif"
                srcset="<?php echo esc_url($ds_promo_desktop_avif . '?ver=' . filemtime($ds_promo_desktop_avif_path)); ?>"
            >
        <?php endif; ?>

        <!-- DESKTOP PNG FALLBACK -->
        <img
            src="<?php echo esc_url($ds_promo_desktop_png); ?>"
            alt="Discover Dr. Saffron skincare collection"
            class="m-0 block h-auto w-full max-w-none rounded-none border-0 p-0"
            loading="lazy"
            decoding="async"
        >

    </picture>

</section>