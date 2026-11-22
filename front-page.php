<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<!-- HERO SECTION -->
<section class="relative overflow-hidden bg-[#FAF7F2]">

    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-16 md:grid-cols-2 md:py-24">

        <div class="space-y-6">

            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-[#6B3FA0]">
                The Golden Touch
            </p>

            <h1 class="text-4xl font-semibold leading-tight text-[#351B50] md:text-6xl">
                Nature's Finest.
                <span class="text-[#D4A43A]">Purely Yours.</span>
            </h1>

            <p class="max-w-lg text-lg leading-8 text-[#5E5566]">
                Experience the richness, aroma and authentic taste
                of carefully sourced premium saffron.
            </p>

            <div class="flex flex-wrap gap-4 pt-4">

                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"
                   class="inline-block rounded-full bg-[#351B50] px-8 py-4 text-white transition hover:bg-[#6B3FA0]">

                    Shop Now

                </a>

                <a href="#our-story"
                   class="inline-block rounded-full border border-[#351B50] px-8 py-4 text-[#351B50]">

                    Discover Our Story

                </a>

            </div>

        </div>

        <div class="relative">

            <div class="overflow-hidden rounded-3xl">

                <img
                    src="https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=1200&q=85"
                    alt="Premium natural spices"
                    class="h-[400px] w-full object-cover md:h-[550px]"
                >

            </div>

        </div>

    </div>

</section>


<!-- TRUST SECTION -->
<section class="border-y border-gray-100 bg-white">

    <div class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-6 py-10 md:grid-cols-4">

        <div class="text-center">
            <h3 class="font-semibold text-[#351B50]">Premium Quality</h3>
            <p class="mt-2 text-sm text-gray-500">Carefully selected</p>
        </div>

        <div class="text-center">
            <h3 class="font-semibold text-[#351B50]">Rich Aroma</h3>
            <p class="mt-2 text-sm text-gray-500">Authentic saffron</p>
        </div>

        <div class="text-center">
            <h3 class="font-semibold text-[#351B50]">Secure Shopping</h3>
            <p class="mt-2 text-sm text-gray-500">Safe checkout</p>
        </div>

        <div class="text-center">
            <h3 class="font-semibold text-[#351B50]">Customer Care</h3>
            <p class="mt-2 text-sm text-gray-500">Dedicated support</p>
        </div>

    </div>

</section>


<!-- BEST SELLERS -->
<section class="bg-white px-6 py-20">

    <div class="mx-auto max-w-7xl">

        <div class="mb-12 text-center">

            <p class="mb-3 text-sm uppercase tracking-[0.25em] text-[#6B3FA0]">
                Our Collection
            </p>

            <h2 class="text-3xl font-semibold text-[#351B50] md:text-5xl">
                Explore Our Finest
            </h2>

            <p class="mx-auto mt-4 max-w-xl text-gray-500">
                Discover products crafted to bring quality,
                richness and authentic flavour to every moment.
            </p>

        </div>

        <?php if (class_exists('WooCommerce')) : ?>

            <?php
            echo do_shortcode(
                '[products limit="4" columns="4" orderby="popularity"]'
            );
            ?>

        <?php endif; ?>

        <div class="mt-12 text-center">

            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"
               class="inline-block rounded-full border border-[#351B50] px-8 py-3 text-[#351B50] transition hover:bg-[#351B50] hover:text-white">

                View All Products

            </a>

        </div>

    </div>

</section>


<!-- OUR STORY -->
<section id="our-story" class="bg-[#FAF7F2] px-6 py-20">

    <div class="mx-auto grid max-w-7xl items-center gap-12 md:grid-cols-2">

        <div class="overflow-hidden rounded-3xl">

            <img
                src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=1200&q=85"
                alt="Natural spices and ingredients"
                class="h-[400px] w-full object-cover"
            >

        </div>

        <div>

            <p class="mb-4 text-sm uppercase tracking-[0.25em] text-[#6B3FA0]">
                Our Story
            </p>

            <h2 class="mb-6 text-3xl font-semibold leading-tight text-[#351B50] md:text-5xl">
                The Golden Touch of Saffron
            </h2>

            <p class="mb-6 leading-8 text-gray-600">
                At Dr. Saffron, we believe that exceptional quality
                begins with nature. Our passion is bringing the richness
                of authentic saffron and carefully selected products
                to your everyday life.
            </p>

            <a href="<?php echo esc_url(home_url('/about-us/')); ?>"
               class="inline-block rounded-full bg-[#351B50] px-8 py-4 text-white">

                Know More About Us

            </a>

        </div>

    </div>

</section>


<!-- CTA -->
<section class="bg-[#351B50] px-6 py-20 text-center text-white">

    <div class="mx-auto max-w-3xl">

        <h2 class="text-3xl font-semibold md:text-5xl">
            Bring Nature's Richness Home
        </h2>

        <p class="mt-6 leading-8 text-white/75">
            Explore our collection and experience the golden touch
            of premium quality.
        </p>

        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"
           class="mt-8 inline-block rounded-full bg-[#D4A43A] px-8 py-4 font-semibold text-[#351B50]">

            Shop the Collection

        </a>

    </div>

</section>

<?php get_footer(); ?>