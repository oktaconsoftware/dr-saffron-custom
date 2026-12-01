<?php
if (!defined('ABSPATH')) {
    exit;
}

$hero_desktop = get_template_directory_uri() . '/assets/images/hero-desktop.png';
$hero_mobile  = get_template_directory_uri() . '/assets/images/hero-mobile.png';
$hero_product_url = 'https://drsaffron.in/shop/bestseller/dr-saffrons-bodywash/';
?>

<!-- DR SAFFRON HERO -->
<section class="w-full overflow-hidden bg-white">

    <!-- HERO BANNER -->
    <div class="relative w-full overflow-hidden leading-none">

        <a
            href="<?php echo esc_url($hero_product_url); ?>"
            aria-label="Explore Dr. Saffron skincare products"
            class="block w-full"
        >

            <picture class="block w-full">

                <!-- MOBILE -->
                <source
                    media="(max-width: 767px)"
                    srcset="<?php echo esc_url($hero_mobile); ?>"
                >

                <!-- DESKTOP -->
                <img
                    src="<?php echo esc_url($hero_desktop); ?>"
                    alt="Dr. Saffron skincare collection"
                    fetchpriority="high"
                    decoding="async"
                    class="block h-auto w-full max-w-full object-contain"
                >

            </picture>

        </a>

    </div>


    <!-- ANNOUNCEMENT TICKER -->
    <div class="relative overflow-hidden bg-[#9740db] py-3.5 text-white">

        <div class="ds-ticker-track flex w-max items-center">

            <?php for ($i = 0; $i < 2; $i++) : ?>

                <div
                    class="ds-ticker-content flex shrink-0 items-center gap-8 md:gap-12 pr-8 md:pr-12"
                    <?php echo $i === 1 ? 'aria-hidden="true"' : ''; ?>
                >

                    <span class="flex items-center gap-2 whitespace-nowrap text-[11px] font-semibold uppercase tracking-[1.2px] md:text-[13px] md:tracking-[1.6px]">
                        <span class="text-[#f5d0fe]">✦</span>
                        Premium Skincare For Your Skin
                    </span>

                    <span class="text-[#e8c9ff]">✧</span>

                    <span class="whitespace-nowrap text-[11px] font-semibold uppercase tracking-[1.2px] md:text-[13px] md:tracking-[1.6px]">
                        Your Skin Deserves Daily Sunscreen
                    </span>

                    <span class="text-[#e8c9ff]">✧</span>

                    <span class="whitespace-nowrap text-[11px] font-semibold uppercase tracking-[1.2px] md:text-[13px] md:tracking-[1.6px]">
                        Discover Your Daily Skincare Essentials
                    </span>

                    <span class="text-[#e8c9ff]">✧</span>

                    <span class="flex items-center gap-2 whitespace-nowrap text-[11px] font-semibold uppercase tracking-[1.2px] md:text-[13px] md:tracking-[1.6px]">
                        <span class="text-[#f5d0fe]">✦</span>
                        Premium Skincare For Your Skin
                    </span>

                    <span class="text-[#e8c9ff]">✧</span>

                </div>

            <?php endfor; ?>

        </div>

    </div>

</section>


<style>

/* =========================================
   DR SAFFRON TICKER
========================================= */

.ds-ticker-track {
    animation: ds-ticker-scroll 30s linear infinite;
    will-change: transform;
}

.ds-ticker-content {
    display: flex;
    align-items: center;
}

.ds-ticker-track:hover {
    animation-play-state: paused;
}


/* Seamless scrolling */

@keyframes ds-ticker-scroll {
    from {
        transform: translateX(0);
    }

    to {
        transform: translateX(-50%);
    }
}


/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 767px) {

    .ds-ticker-track {
        animation-duration: 24s;
    }

}


/* =========================================
   ACCESSIBILITY
========================================= */

@media (prefers-reduced-motion: reduce) {

    .ds-ticker-track {
        animation: none !important;
        transform: none !important;
    }

}

</style>