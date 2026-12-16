
<?php
if (!defined('ABSPATH')) {
    exit;
}

$theme_uri = get_template_directory_uri();

$hero_desktop = $theme_uri . '/assets/images/hero-desktop.png';
$hero_mobile  = $theme_uri . '/assets/images/hero-mobile1.png';

$shop_url = home_url('/shop/');
?>

<!-- DR SAFFRON HERO -->
<section class="w-full overflow-hidden bg-[#FAF7FF]">

    <!-- RESPONSIVE CLICKABLE HERO IMAGE -->
    <a
        href="<?php echo esc_url($shop_url); ?>"
        aria-label="Explore Dr. Saffron shop"
        class="group relative block w-full cursor-pointer overflow-hidden"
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
                class="block h-auto w-full max-w-full object-contain transition duration-500 ease-out motion-reduce:transition-none md:group-hover:brightness-[0.98]"
            >

        </picture>

    </a>


    <!-- PREMIUM MARQUEE STRIP -->
    <div class="relative w-full overflow-hidden border-y border-[#D4A43A]/40 bg-[#2E1065] text-white">

        <!-- GOLD ACCENT -->
        <div class="h-[2px] w-full bg-gradient-to-r from-[#2E1065] via-[#D4A43A] to-[#2E1065]"></div>

        <div class="flex w-max animate-[ds-ticker-scroll_30s_linear_infinite] items-center motion-reduce:animate-none hover:[animation-play-state:paused]">

            <?php for ($i = 0; $i < 2; $i++) : ?>

                <div
                    class="flex shrink-0 items-center gap-6 px-4 py-3.5 sm:gap-10 sm:px-7 sm:py-4"
                    <?php echo $i === 1 ? 'aria-hidden="true"' : ''; ?>
                >

                    <span class="whitespace-nowrap text-[9px] font-semibold uppercase tracking-[1.5px] sm:text-xs sm:tracking-[2px]">
                        <span class="mr-2 text-[#D4A43A]">✦</span>
                        Saffron Inspired Skincare
                    </span>

                    <span class="text-sm text-[#D4A43A]">✧</span>

                    <span class="whitespace-nowrap text-[9px] font-semibold uppercase tracking-[1.5px] sm:text-xs sm:tracking-[2px]">
                        Your Skin Deserves Daily Care
                    </span>

                    <span class="text-sm text-[#D4A43A]">✧</span>

                    <span class="whitespace-nowrap text-[9px] font-semibold uppercase tracking-[1.5px] sm:text-xs sm:tracking-[2px]">
                        Discover Your Skincare Essentials
                    </span>

                    <span class="text-sm text-[#D4A43A]">✧</span>

                    <span class="whitespace-nowrap text-[9px] font-semibold uppercase tracking-[1.5px] sm:text-xs sm:tracking-[2px]">
                        Premium Skincare For Your Skin
                    </span>

                    <span class="text-sm text-[#D4A43A]">✧</span>

                </div>

            <?php endfor; ?>

        </div>

    </div>

</section>
