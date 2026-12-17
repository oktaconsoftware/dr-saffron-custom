<?php
$ds_promo_banner = get_template_directory_uri() . '/assets/images/promo-banner.png';
?>

<!-- DR SAFFRON PROMOTIONAL BANNER -->

<section class="w-full bg-[#EDECFA] px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

    <div class="mx-auto w-full max-w-[1440px] overflow-hidden rounded-xl">

        <img
            src="<?php echo esc_url($ds_promo_banner); ?>"
            alt="Discover Dr. Saffron skincare collection"
            class="block h-[160px] w-full object-cover object-center sm:h-[220px] lg:h-[280px] xl:h-[320px]"
            loading="lazy"
            decoding="async"
        >

    </div>

</section>