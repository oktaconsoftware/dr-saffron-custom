
<?php
if (!defined('ABSPATH')) {
    exit;
}

$hero_desktop = get_template_directory_uri() . '/assets/images/hero-desktop.png';
$hero_mobile  = get_template_directory_uri() . '/assets/images/hero-mobile.png';
$hero_product_url = 'https://drsaffron.in/shop/bestseller/dr-saffrons-bodywash/';
?>

<!-- DR SAFFRON HERO -->
<section class="w-full max-w-full overflow-hidden bg-white">

    <!-- HERO BANNER -->
    <div class="relative w-full overflow-hidden leading-none">

        <a
            href="<?php echo esc_url($hero_product_url); ?>"
            aria-label="Explore Dr. Saffron skincare products"
            class="block w-full"
        >
            <picture class="block w-full">

                <!-- MOBILE IMAGE -->
                <source
                    media="(max-width: 767px)"
                    srcset="<?php echo esc_url($hero_mobile); ?>"
                >

                <!-- DESKTOP IMAGE -->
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
    <div class="relative w-full overflow-hidden bg-[#A336E1] py-[10px] text-yellow-50 sm:py-3.5">

        <div class="flex w-max animate-[ds-ticker-scroll_32s_linear_infinite] items-center motion-reduce:animate-none hover:[animation-play-state:paused] sm:[animation-duration:28s]">

            <?php for ($i = 0; $i < 2; $i++) : ?>

                <div
                    class="flex shrink-0 items-center gap-4 pr-4 sm:gap-8 sm:pr-8 md:gap-12 md:pr-12"
                    <?php echo $i === 1 ? 'aria-hidden="true"' : ''; ?>
                >

                    <span class="inline-flex shrink-0 items-center gap-2 whitespace-nowrap text-[9px] font-semibold uppercase tracking-[0.8px] sm:text-xs sm:tracking-[1.2px] md:text-[13px] md:tracking-[1.6px]">
                        <span class="text-fuchsia-200">✦</span>
                        Premium Skincare For Your Skin
                    </span>

                    <span class="shrink-0 text-fuchsia-200">✧</span>

                    <span class="shrink-0 whitespace-nowrap text-[9px] font-semibold uppercase tracking-[0.8px] sm:text-xs sm:tracking-[1.2px] md:text-[13px] md:tracking-[1.6px]">
                        Your Skin Deserves Daily Sunscreen
                    </span>

                    <span class="shrink-0 text-fuchsia-200">✧</span>

                    <span class="shrink-0 whitespace-nowrap text-[9px] font-semibold uppercase tracking-[0.8px] sm:text-xs sm:tracking-[1.2px] md:text-[13px] md:tracking-[1.6px]">
                        Discover Your Daily Skincare Essentials
                    </span>

                    <span class="shrink-0 text-fuchsia-200">✧</span>

                    <span class="inline-flex shrink-0 items-center gap-2 whitespace-nowrap text-[9px] font-semibold uppercase tracking-[0.8px] sm:text-xs sm:tracking-[1.2px] md:text-[13px] md:tracking-[1.6px]">
                        <span class="text-fuchsia-200">✦</span>
                        Premium Skincare For Your Skin
                    </span>

                    <span class="shrink-0 text-fuchsia-200">✧</span>

                </div>

            <?php endfor; ?>

        </div>

    </div>

</section>
