
<?php
if (!defined('ABSPATH')) {
    exit;
}


$theme_uri = get_template_directory_uri();
$theme_dir = get_template_directory();

$hero_desktop_avif_path = $theme_dir . '/assets/images/hero-desktop.avif';
$hero_mobile_avif_path  = $theme_dir . '/assets/images/hero-mobile.avif';

$hero_desktop_avif = $theme_uri . '/assets/images/hero-desktop.avif';
$hero_mobile_avif  = $theme_uri . '/assets/images/hero-mobile.avif';

$hero_desktop_png = $theme_uri . '/assets/images/hero-desktop.png';
$hero_mobile_png  = $theme_uri . '/assets/images/hero-mobile.png';

$shop_url = home_url('/shop/');
?>

<!-- DR SAFFRON MODERN HERO -->
<section class="relative isolate w-full overflow-hidden bg-[#EDECFA]">

    <!-- RESPONSIVE CLICKABLE HERO IMAGE -->
    <a
        href="<?php echo esc_url($shop_url); ?>"
        aria-label="Explore Dr. Saffron products"
        class="group relative block w-full overflow-hidden focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-4px] focus-visible:outline-[#5B40A1]"
    >

  <picture class="block w-full">

    <!-- MOBILE AVIF -->
    <?php if (file_exists($hero_mobile_avif_path)) : ?>
        <source
            media="(max-width: 767px)"
            type="image/avif"
            srcset="<?php echo esc_url($hero_mobile_avif . '?ver=' . filemtime($hero_mobile_avif_path)); ?>"
        >
    <?php endif; ?>

    <!-- MOBILE PNG FALLBACK -->
    <source
        media="(max-width: 767px)"
        srcset="<?php echo esc_url($hero_mobile_png); ?>"
    >

    <!-- DESKTOP AVIF -->
    <?php if (file_exists($hero_desktop_avif_path)) : ?>
        <source
            media="(min-width: 768px)"
            type="image/avif"
            srcset="<?php echo esc_url($hero_desktop_avif . '?ver=' . filemtime($hero_desktop_avif_path)); ?>"
        >
    <?php endif; ?>

    <!-- DESKTOP PNG FALLBACK -->
    <img
        src="<?php echo esc_url($hero_desktop_png); ?>"
        alt="Dr. Saffron skincare collection"
        fetchpriority="high"
        loading="eager"
        decoding="async"
        class="block h-auto w-full max-w-full object-contain"
    >

</picture>

        <!-- VERY SUBTLE HOVER FEEDBACK -->
        <span
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 bg-[#5B40A1] opacity-0 transition-opacity duration-300 group-hover:opacity-[0.025]"
        ></span>

    </a>


    <!-- MODERN MARQUEE -->
    <div class="relative w-full overflow-hidden border-y border-[#D4A43A]/35 bg-[#5B40A1] text-white">

        <!-- GOLD TOP ACCENT -->
        <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-[#D4A43A] to-transparent"></div>

        <!-- MARQUEE TRACK -->
        <div class="flex w-max animate-[ds-ticker-scroll_32s_linear_infinite] items-center motion-reduce:animate-none hover:[animation-play-state:paused]">

            <?php for ($i = 0; $i < 2; $i++) : ?>

                <div
                    class="flex shrink-0 items-center gap-5 px-4 py-3 sm:gap-9 sm:px-7 sm:py-3.5 lg:gap-12 lg:px-10"
                    <?php echo $i === 1 ? 'aria-hidden="true"' : ''; ?>
                >

                    <!-- ITEM 1 -->
                    <span class="inline-flex shrink-0 items-center gap-2 whitespace-nowrap text-[9px] font-bold uppercase tracking-[1.3px] sm:text-[11px] sm:tracking-[1.8px]">

                        <span class="text-[#EDECFA]">✦</span>

                        Saffron Inspired Skincare

                    </span>


                    <!-- SEPARATOR -->
                    <span class="shrink-0 text-sm text-[#D4A43A]">✧</span>


                    <!-- ITEM 2 -->
                    <span class="shrink-0 whitespace-nowrap text-[9px] font-semibold uppercase tracking-[1.3px] sm:text-[11px] sm:tracking-[1.8px]">

                        Your Skin Deserves Daily Care

                    </span>


                    <!-- SEPARATOR -->
                    <span class="shrink-0 text-sm text-[#D4A43A]">✧</span>


                    <!-- ITEM 3 -->
                    <span class="shrink-0 whitespace-nowrap text-[9px] font-semibold uppercase tracking-[1.3px] sm:text-[11px] sm:tracking-[1.8px]">

                        Discover Your Skincare Essentials

                    </span>


                    <!-- SEPARATOR -->
                    <span class="shrink-0 text-sm text-[#D4A43A]">✧</span>


                    <!-- ITEM 4 -->
                    <span class="inline-flex shrink-0 items-center gap-2 whitespace-nowrap text-[9px] font-semibold uppercase tracking-[1.3px] sm:text-[11px] sm:tracking-[1.8px]">

                        Premium Skincare For Your Skin

                        <span class="text-[#EDECFA]">✦</span>

                    </span>


                    <!-- LIMITED OFFER -->
                    <span class="shrink-0 text-sm text-[#D4A43A]">✧</span>

                    <span class="shrink-0 whitespace-nowrap text-[9px] font-bold uppercase tracking-[1.3px] sm:text-[11px] sm:tracking-[1.8px]">

                        5% OFF — Limited Offer

                    </span>

                    <span class="shrink-0 text-sm text-[#D4A43A]">✧</span>

                </div>

            <?php endfor; ?>

        </div>

        <!-- GOLD BOTTOM ACCENT -->
        <div class="h-[1px] w-full bg-gradient-to-r from-transparent via-[#D4A43A]/70 to-transparent"></div>

    </div>

</section>
