<?php
if (!defined('ABSPATH')) {
    exit;
}

$ds_final_shop_url = function_exists('wc_get_page_permalink')
    ? wc_get_page_permalink('shop')
    : home_url('/shop/');

if (empty($ds_final_shop_url)) {
    $ds_final_shop_url = home_url('/shop/');
}
?>

<!-- DR SAFFRON MODERN FINAL CTA -->

<section class="w-full bg-[#EDECFA] px-4 py-10 sm:px-6 lg:px-8">

    <div class="relative mx-auto max-w-[1250px] overflow-hidden rounded-2xl bg-[#49327F] px-6 py-9 sm:px-10 sm:py-11 lg:px-14">

        <!-- BACKGROUND DECORATION -->

        <div class="pointer-events-none absolute -right-20 -top-32 size-[330px] rounded-full border border-white/[0.10]"></div>
        <div class="pointer-events-none absolute -right-5 -top-16 size-[230px] rounded-full border border-white/[0.10]"></div>
        <div class="pointer-events-none absolute -bottom-28 right-[20%] size-[240px] rounded-full bg-[#D4A43A]/10 blur-3xl"></div>

        <div class="relative z-10 grid grid-cols-1 items-center gap-8 md:grid-cols-[1fr_auto] md:gap-10">

            <!-- LEFT CONTENT -->

            <div class="max-w-[690px] text-center md:text-left">

                <!-- EYEBROW -->

                <div class="mb-4 inline-flex items-center gap-2.5 rounded-full border border-white/20 bg-white/[0.08] px-3.5 py-2">

                    <span class="size-1.5 rounded-full bg-[#D4A43A]"></span>

                    <span class="text-[9px] font-bold uppercase tracking-[2px] text-[#E9DDFB]">
                        YOUR SKINCARE JOURNEY STARTS HERE
                    </span>

                </div>

                <!-- HEADING -->

                <h2 class="m-0 font-serif text-[36px] font-medium leading-[1.12] tracking-tight text-white sm:text-5xl lg:text-[58px]">
                    Your Daily Skincare
                    <span class="block text-[#DCC9FF]">Ritual Starts Here.</span>
                </h2>

                <!-- DESCRIPTION -->

                <p class="mx-auto mt-4 max-w-[540px] text-[12px] leading-[1.8] text-white/75 sm:text-sm md:mx-0">
                    Give your skin the attention it deserves. Discover thoughtfully crafted skincare essentials and find the formulas that feel right for you.
                </p>

            </div>

            <!-- RIGHT CTA -->

            <div class="flex flex-col items-center justify-center md:items-end">

                <a
                    href="<?php echo esc_url($ds_final_shop_url); ?>"
                    class="group inline-flex min-h-[46px] items-center justify-center gap-5 rounded-lg bg-white px-6 py-2.5 text-[11px] font-extrabold tracking-wide text-[#49327F] no-underline shadow-sm transition-all duration-300 hover:-translate-y-1 hover:bg-[#EDECFA] hover:shadow-xl sm:min-h-[50px] sm:px-7 sm:text-xs"
                >

                    <span>Explore All Products</span>

                    <span class="flex size-6 items-center justify-center rounded-full bg-[#EDECFA] transition-all duration-300 group-hover:translate-x-1 group-hover:bg-[#5B40A1] group-hover:text-white">

                        <svg
                            class="size-3.5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >
                            <path d="M5 12h14M13 5l7 7-7 7"/>
                        </svg>

                    </span>

                </a>

                <span class="mt-3 text-[10px] font-medium tracking-wide text-white/60">
                    A little self-care goes a long way.
                </span>

            </div>

        </div>

        <!-- BOTTOM ACCENT -->

        <div class="relative z-10 mt-8 flex items-center gap-2">

            <span class="h-[2px] w-9 rounded-full bg-[#D4A43A]"></span>
            <span class="h-px w-16 bg-white/20"></span>

        </div>

    </div>

</section>