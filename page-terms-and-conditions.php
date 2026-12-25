<?php
/**
 * Template Name: Dr. Saffron — Terms & Conditions
 * Template Post Type: page
 *
 * Assign this template to the existing Terms & Conditions page.
 * Legal content remains managed in the WordPress page editor.
 * Uses the theme's compiled Tailwind stylesheet.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

$ds_terms_shop_url = function_exists( 'wc_get_page_permalink' )
    ? wc_get_page_permalink( 'shop' )
    : home_url( '/shop/' );

if ( ! $ds_terms_shop_url ) {
    $ds_terms_shop_url = home_url( '/shop/' );
}

get_header();
?>

<main id="ds-terms-page" class="w-full overflow-x-clip bg-[#FAF7FF] text-[#342344]">

    <!-- HERO -->
    <section class="relative isolate overflow-hidden bg-[#EDECFA]">
        <div aria-hidden="true" class="pointer-events-none absolute -right-32 -top-40 -z-10 size-[27rem] rounded-full border border-[#5B41A1]/10"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -right-12 -top-20 -z-10 size-[19rem] rounded-full border border-[#D4A43A]/15"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-48 left-[7%] -z-10 size-[22rem] rounded-full border border-[#5B41A1]/10"></div>

        <div class="mx-auto w-[calc(100%-36px)] max-w-[1240px] py-12 sm:w-[calc(100%-56px)] sm:py-16 lg:py-[86px]">
            <div class="relative z-10 max-w-[820px]">
                <p class="mb-4 inline-flex items-center gap-2 text-[9px] font-semibold uppercase tracking-[.2em] text-[#5B41A1] sm:text-[10px]">
                    <span aria-hidden="true" class="size-1.5 rounded-full bg-[#D4A43A]"></span>
                    Dr. Saffron · Website information
                </p>

                <h1 class="m-0 font-serif text-[clamp(40px,6.2vw,76px)] font-normal leading-[1.04] tracking-[-.045em] text-[#342344]">
                    Terms &amp; <span class="italic text-[#5B41A1]">Conditions.</span>
                </h1>

                <p class="mb-0 mt-5 max-w-[650px] text-[13px] font-normal leading-7 text-[#62536F] sm:mt-6 sm:text-[14px] sm:leading-8">
                    Please read the terms that apply when you browse or use the Dr. Saffron website. The complete terms below are maintained by the website administrator.
                </p>

                <nav class="mt-7 flex flex-wrap items-center gap-2 text-[10px] font-medium text-[#78658C] sm:mt-8 sm:text-[11px]" aria-label="Breadcrumb">
                    <a class="text-[#5B41A1] no-underline transition-colors hover:text-[#49327F]" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                    <span aria-hidden="true" class="text-[#B6A9C8]">/</span>
                    <span aria-current="page" class="text-[#62536F]">Terms &amp; Conditions</span>
                </nav>

                <div class="mt-7 flex flex-wrap items-center gap-3 sm:mt-8">
                    <a href="#ds-terms-content" class="inline-flex  min-h-11 items-center justify-center gap-2 rounded-full bg-[#5B41A1] px-5 text-[10px] font-semibold  transition-colors hover:bg-[#49327F]  focus-visible:outline-offset-2 focus-visible:outline-[#5B41A1] sm:text-[11px]">
                        Read the terms <span aria-hidden="true">↓</span>
                    </a>
                    <a href="mailto:info@drsaffron.in" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-[#5B41A1]/25 bg-white/70 px-5 text-[10px] font-semibold tracking-wide text-[#5B41A1] no-underline transition-colors hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5B41A1] sm:text-[11px]">
                        Contact us <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- TERMS CONTENT -->
    <section id="ds-terms-content" class="scroll-mt-8 bg-white py-12 sm:py-16 lg:py-20">
        <div class="mx-auto w-[calc(100%-36px)] max-w-[1120px] sm:w-[calc(100%-56px)]">
            <div class="mb-8 flex flex-col gap-4 border-b border-[#E7E1F0] pb-7 sm:mb-10 sm:pb-8 md:flex-row md:items-end md:justify-between">
                <div class="max-w-[620px]">
                    <p class="mb-2 text-[9px] font-semibold uppercase tracking-[.2em] text-[#5B41A1] sm:text-[10px]">Please review carefully</p>
                    <h2 class="m-0 font-serif text-[30px] font-normal leading-tight tracking-[-.03em] text-[#342344] sm:text-[38px]">Website terms.</h2>
                </div>
                <p class="m-0 max-w-[390px] text-[12px] leading-6 text-[#62536F] md:text-right sm:text-[13px]">
                    The information in this section is taken directly from the Terms &amp; Conditions page editor. Contact our team if you need help with any section.
                </p>
            </div>

            <article class="ds-terms-content mx-auto min-w-0 max-w-[940px] break-words text-[13px] font-normal leading-[1.9] text-[#62536F] sm:text-[14px] sm:leading-[2]">
                <?php
                while ( have_posts() ) :
                    the_post();
                    if ( '' !== trim( (string) get_the_content() ) ) {
                        the_content();
                    } elseif ( current_user_can( 'edit_pages' ) ) {
                        echo '<p class="rounded-lg border border-[#E7E1F0] bg-[#F7F5FC] p-5 text-[#62536F]">Add your approved Terms &amp; Conditions in the WordPress page editor. This template will display that content here.</p>';
                    } else {
                        echo '<p>Our Terms &amp; Conditions are currently being updated. Please contact our team if you have a question.</p>';
                    }
                endwhile;
                ?>
            </article>
        </div>
    </section>

    <!-- CONTACT CTA -->
    <section class="bg-[#F7F5FC] py-12 sm:py-16">
        <div class="mx-auto w-[calc(100%-36px)] max-w-[1240px] sm:w-[calc(100%-56px)]">
            <div class="relative isolate flex flex-col items-start justify-between gap-6 overflow-hidden bg-[#49327F] px-6 py-8 text-white sm:px-9 sm:py-10 md:flex-row md:items-center lg:px-12 lg:py-12">
                <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-36 -z-10 size-[22rem] rounded-full border border-white/10"></div>
                <div class="relative z-10 max-w-[650px]">
                    <p class="mb-2 text-[9px] font-semibold uppercase tracking-[.2em] text-[#E7DDF9]">Questions about these terms?</p>
                    <h2 class="m-0 font-serif text-[29px] font-normal leading-tight text-white sm:text-[36px]">We’re here to help.</h2>
                    <p class="mb-0 mt-3 text-[12px] leading-6 text-white/85 sm:text-[13px]">Contact the Dr. Saffron team if you need clarification or assistance.</p>
                </div>
                <div class="relative z-10 flex w-full flex-wrap gap-3 md:w-auto md:shrink-0">
                    <a href="tel:+919325855012" class="inline-flex min-h-11 flex-1 items-center justify-center rounded-full border border-white/70 px-5 text-[10px] font-semibold text-white no-underline transition-colors hover:bg-white hover:text-[#49327F] sm:flex-none sm:text-[11px]">Call +91 93258 55012</a>
                    <a href="mailto:info@drsaffron.in" class="inline-flex min-h-11 flex-1 items-center justify-center rounded-full bg-white px-5 text-[10px] font-semibold text-[#49327F] no-underline transition-colors hover:bg-[#EDECFA] sm:flex-none sm:text-[11px]">Email us</a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
