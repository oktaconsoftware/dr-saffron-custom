<?php
/**
 * Template Name: Dr. Saffron — Terms & Conditions
 * Template Post Type: page
 *
 * Assign this template to the existing Terms & Conditions page.
 * The actual terms are read from the WordPress page editor; this template
 * controls presentation only and does not invent or replace legal terms.
 * Pure Tailwind CSS using the theme's compiled assets/css/tailwind.css.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="ds-terms-page" class="w-full overflow-x-clip bg-[#EDECFA] text-[#342344] antialiased">
    <!-- Editorial hero -->
    <section class="relative isolate overflow-hidden bg-[#EDECFA]">
        <div aria-hidden="true" class="pointer-events-none absolute -right-28 -top-36 -z-10 size-[26rem] rounded-full border border-[#5B41A1]/10"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-52 left-[8%] -z-10 size-[25rem] rounded-full border border-[#5B41A1]/10"></div>

        <div class="mx-auto w-[calc(100%-32px)] max-w-[1240px] py-10 sm:w-[calc(100%-48px)] ">
            <div class="max-w-[800px]">
                <p class="mb-4 inline-flex items-center gap-2 text-[9px] font-normal uppercase tracking-[.2em] text-[#5B41A1] sm:text-[10px]">
                    <span class="size-1.5 rounded-full bg-[#D4A43A]"></span>
                    Dr. Saffron · Website information
                </p>
                <h1 class="m-0 font-serif text-[clamp(38px,6vw,68px)] font-normal leading-[1.04] tracking-[-.04em] text-[#342344]">
                    Terms &amp; <span class="italic text-[#5B41A1]">Conditions.</span>
                </h1>
                <p class="mb-0 mt-5 max-w-[650px] text-[12px] font-normal leading-7 text-[#78658C] sm:mt-6 sm:text-[14px] sm:leading-8">
                    Please read the terms that apply when you browse or use the Dr. Saffron website. The full terms below are provided by the website administrator.
                </p>
                <div class="mt-7 flex flex-wrap items-center gap-3 sm:mt-8">
                    <a href="#ds-terms-content" class="inline-flex min-h-11 items-center justify-center rounded-full bg-[#c8a7fd] px-5 text-[10px] font-normal tracking-wide text-white no-underline transition-colors hover:bg-[#49327F] sm:text-[11px]">
                        Read the terms <span class="ml-2" aria-hidden="true">↓</span>
                    </a>
                    <a href="mailto:info@drsaffron.in" class="inline-flex min-h-11 items-center justify-center rounded-full border border-[#5B41A1]/25 bg-white/60 px-5 text-[10px] font-normal tracking-wide text-[#5B41A1] no-underline transition-colors hover:bg-white sm:text-[11px]">
                        Contact us <span class="ml-2" aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Terms content from the WordPress editor -->
    <section id="ds-terms-content" class="scroll-mt-8 bg-white py-12 sm:py-16 lg:py-20">
        <div class="mx-auto w-[calc(100%-32px)] max-w-[1000px] sm:w-[calc(100%-48px)]">
            <div class="mb-8 flex flex-col gap-3 sm:mb-10 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-2 text-[9px] font-normal uppercase tracking-[.2em] text-[#b8a1f7] sm:text-[10px]">Please review carefully</p>
                    <h2 class="m-0 font-serif text-[30px] font-normal leading-tight tracking-[-.025em] text-[#342344] sm:text-[38px]">Website terms.</h2>
                </div>
                <p class="m-0 max-w-[360px] text-[11px] leading-6 text-[#78658C] sm:text-right sm:text-[12px]">
                    This page displays the terms saved in your WordPress page editor. Please contact us if you need help understanding any section.
                </p>
            </div>

            <article class="ds-terms-content min-w-0 text-[12px] font-normal leading-7 text-[#78658C] sm:text-[13px] sm:leading-8
                [&_h2]:mb-3 [&_h2]:mt-10 [&_h2]:font-serif [&_h2]:text-[22px] [&_h2]:font-normal [&_h2]:leading-tight [&_h2]:text-[#342344] [&_h2:first-child]:mt-0
                [&_h3]:mb-2 [&_h3]:mt-7 [&_h3]:font-serif [&_h3]:text-[17px] [&_h3]:font-normal [&_h3]:leading-snug [&_h3]:text-[#5B41A1]
                [&_h4]:mb-2 [&_h4]:mt-6 [&_h4]:text-[12px] [&_h4]:font-medium [&_h4]:text-[#342344]
                [&_p]:mb-4 [&_p:last-child]:mb-0
                [&_a]:text-[#5B41A1] [&_a]:underline [&_a]:decoration-[#5B41A1]/30 [&_a]:underline-offset-4 [&_a:hover]:text-[#49327F]
                [&_ul]:mb-5 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-5 [&_ol]:mb-5 [&_ol]:list-decimal [&_ol]:space-y-2 [&_ol]:pl-5
                [&_li]:pl-1 [&_strong]:font-medium [&_strong]:text-[#342344]
                [&_table]:my-6 [&_table]:w-full [&_table]:border-collapse [&_table]:text-left [&_th]:border-b [&_th]:border-[#DCD5EC] [&_th]:bg-[#F7F5FC] [&_th]:p-3 [&_th]:font-medium [&_th]:text-[#342344] [&_td]:border-b [&_td]:border-[#EAE6F3] [&_td]:p-3
                [&_details]:my-3 [&_details]:overflow-hidden [&_details]:rounded-xl [&_details]:border [&_details]:border-[#E5DFF0] [&_details]:bg-[#FCFBFE]
                [&_details>summary]:flex [&_details>summary]:min-h-14 [&_details>summary]:cursor-pointer [&_details>summary]:list-none [&_details>summary]:items-center [&_details>summary]:justify-between [&_details>summary]:gap-4 [&_details>summary]:px-4 [&_details>summary]:py-3 [&_details>summary]:font-medium [&_details>summary]:text-[#342344] [&_details>summary]:marker:content-none [&_details>summary::-webkit-details-marker]:hidden
                [&_details>summary::after]:text-xl [&_details>summary::after]:font-normal [&_details>summary::after]:text-[#5B41A1] [&_details>summary::after]:content-['+'] [&_details[open]>summary::after]:content-['−']
                [&_details>p]:px-4 [&_details>p]:pb-4 [&_details>p]:pt-0 [&_details>ul]:px-9 [&_details>ul]:pb-4 [&_details>ol]:px-9 [&_details>ol]:pb-4
                [&_img]:h-auto [&_img]:max-w-full [&_img]:rounded-xl">
                <?php
                while ( have_posts() ) :
                    the_post();
                    the_content();
                endwhile;
                ?>
            </article>
        </div>
    </section>

    <!-- Support close -->
    <section class="bg-[#F7F5FC] py-12 sm:py-16">
        <div class="mx-auto flex w-[calc(100%-32px)] max-w-[1240px] flex-col items-start justify-between gap-6 sm:w-[calc(100%-48px)] md:flex-row md:items-center">
            <div class="max-w-[650px]">
                <p class="mb-2 text-[9px] font-normal uppercase tracking-[.2em] text-[#5B41A1]">Questions about these terms?</p>
                <h2 class="m-0 font-serif text-[28px] font-normal leading-tight text-[#342344] sm:text-[36px]">We’re here to help.</h2>
                <p class="mb-0 mt-3 text-[11px] leading-6 text-[#78658C] sm:text-[12px]">Contact the Dr. Saffron team if you need clarification or assistance.</p>
            </div>
            <div class="flex w-full flex-wrap gap-3 md:w-auto">
                <a href="tel:+919325855012" class="inline-flex min-h-11 flex-1 items-center justify-center rounded-full bg-[#5B41A1] px-5 text-[10px] text-white no-underline transition-colors hover:bg-[#49327F] sm:flex-none sm:text-[11px]">Call +91 93258 55012</a>
                <a href="mailto:info@drsaffron.in" class="inline-flex min-h-11 flex-1 items-center justify-center rounded-full border border-[#5B41A1]/25 bg-white px-5 text-[10px] text-[#5B41A1] no-underline transition-colors hover:bg-[#EDECFA] sm:flex-none sm:text-[11px]">Email us</a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
