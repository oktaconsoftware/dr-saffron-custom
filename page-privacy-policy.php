<?php
/**
 * Template Name: Dr. Saffron — Privacy Policy
 * Template Post Type: page
 *
 * Branded privacy policy page. Policy text remains managed in the WordPress
 * page editor so this template does not replace or invent legal wording.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

get_header();

$ds_privacy_phone = '+919325855012';
$ds_privacy_email = 'info@drsaffron.in';
?>

<main id="ds-privacy-policy" class="w-full overflow-hidden bg-[#F7F5FC] text-[#342344]">

    <!-- PAGE HERO -->
    <section class="relative isolate overflow-hidden bg-[#EDECFA]">
        <div aria-hidden="true" class="pointer-events-none absolute -right-28 -top-44 -z-10 size-[420px] rounded-full border border-[#5B40A1]/10 sm:size-[520px]"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -right-8 -top-28 -z-10 size-[300px] rounded-full border border-[#5B40A1]/10 sm:size-[390px]"></div>
        <div class="mx-auto w-full max-w-[1480px] px-5 py-14 sm:px-8 sm:py-16 lg:px-12 lg:py-20">
            <div class="max-w-[820px]">
                <p class="mb-4 inline-flex items-center gap-2.5 text-[9px] font-semibold uppercase tracking-[.2em] text-[#5B40A1] sm:text-[10px]">
                    <span aria-hidden="true" class="size-1.5 rounded-full bg-[#D4A43A]"></span>
                    Dr. Saffron · Privacy &amp; data
                </p>

                <h1 class="m-0 font-serif text-[clamp(42px,7vw,76px)] font-normal leading-[1.04] tracking-[-.045em] text-[#342344]">
                    Privacy <em class="font-normal not-italic text-[#5B40A1]">Policy.</em>
                </h1>

                <p class="mt-5 max-w-[650px] text-[12px] leading-7 text-[#78658C] sm:text-[14px] sm:leading-8">
                    Learn how information connected with your website visits, enquiries and orders is addressed in the Dr. Saffron privacy policy. The policy details below are maintained in our page content.
                </p>

                <nav class="mt-7 flex flex-wrap items-center gap-2 text-[10px] font-medium tracking-wide text-[#78658C] sm:text-[11px]" aria-label="Breadcrumb">
                    <a class="text-[#5B40A1] no-underline transition-colors hover:text-[#49327F]" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                    <span aria-hidden="true" class="text-[#B7A9CC]">/</span>
                    <span aria-current="page" class="text-[#342344]">Privacy Policy</span>
                </nav>
            </div>
        </div>
        <div aria-hidden="true" class="h-[2px] w-full bg-gradient-to-r from-transparent via-[#D4A43A]/80 to-transparent"></div>
    </section>

    <!-- POLICY CONTENT -->
    <section class="py-12 sm:py-16 lg:py-20">
        <div class="mx-auto grid w-full max-w-[1480px] grid-cols-1 gap-7 px-5 sm:px-8 lg:grid-cols-[minmax(220px,0.34fr)_minmax(0,1fr)] lg:gap-12 lg:px-12 xl:gap-16">

            <!-- SUPPORTING SIDEBAR -->
            <aside class="h-fit rounded-2xl border border-[#DDD6ED] bg-[#EEE6FB] p-6 sm:p-7 lg:sticky lg:top-28">
                <span class="mb-3 block text-[9px] font-semibold uppercase tracking-[.19em] text-[#5B40A1]">Your privacy</span>
                <h2 class="m-0 font-serif text-[27px] font-normal leading-tight tracking-[-.025em] text-[#342344] sm:text-[31px]">
                    Your information matters.
                </h2>
                <p class="mt-3 text-[11px] leading-7 text-[#78658C] sm:text-[12px]">
                    Read the policy to understand the information and privacy practices described by Dr. Saffron. Contact our team if you have a privacy-related question.
                </p>
                <div class="mt-5 h-px w-full bg-[#D4A43A]/50"></div>
                <p class="mt-4 text-[10px] font-semibold uppercase tracking-[.14em] text-[#5B40A1]">Privacy support</p>
                <a class="mt-2 block w-fit text-[12px] font-medium text-[#342344] underline decoration-[#BDA7E7] underline-offset-4 transition-colors hover:text-[#5B40A1]" href="mailto:<?php echo esc_attr( $ds_privacy_email ); ?>">
                    <?php echo esc_html( $ds_privacy_email ); ?>
                </a>
            </aside>

            <!-- WORDPRESS-EDITABLE POLICY -->
            <article class="min-w-0 rounded-2xl border border-[#E5E0EF] bg-white p-5 shadow-[0_8px_30px_rgba(52,35,68,0.035)] sm:p-8 lg:p-10 xl:p-12" aria-label="Privacy policy details">
                <div class="mb-7 flex flex-wrap items-center justify-between gap-3 border-b border-[#E9E4F1] pb-5">
                    <div>
                        <p class="m-0 text-[9px] font-semibold uppercase tracking-[.18em] text-[#5B40A1]">Dr. Saffron</p>
                        <h2 class="mt-1 font-serif text-[23px] font-normal tracking-[-.02em] text-[#342344] sm:text-[27px]">Privacy information</h2>
                    </div>
                    <span class="inline-flex items-center rounded-full border border-[#DCD5F0] bg-[#F7F5FC] px-3 py-1.5 text-[9px] font-semibold uppercase tracking-[.1em] text-[#5B40A1]">Policy</span>
                </div>

                <div class="text-[12px] leading-[1.9] text-[#78658C] [overflow-wrap:anywhere] sm:text-[13px] sm:leading-[2] [&>:first-child]:!mt-0 [&>:last-child]:!mb-0 [&_a]:font-medium [&_a]:text-[#5B40A1] [&_a]:underline [&_a]:decoration-[#BDA7E7] [&_a]:underline-offset-4 [&_b]:font-semibold [&_b]:text-[#342344] [&_blockquote]:my-6 [&_blockquote]:border-l-2 [&_blockquote]:border-[#D4A43A] [&_blockquote]:bg-[#F7F5FC] [&_blockquote]:px-5 [&_blockquote]:py-4 [&_blockquote]:font-serif [&_blockquote]:text-[16px] [&_blockquote]:leading-7 [&_h2]:mt-10 [&_h2]:border-t [&_h2]:border-[#E5E0EF] [&_h2]:pt-7 [&_h2]:font-serif [&_h2]:text-[24px] [&_h2]:font-normal [&_h2]:leading-tight [&_h2]:tracking-[-.025em] [&_h2]:text-[#342344] [&_h3]:mt-7 [&_h3]:font-serif [&_h3]:text-[19px] [&_h3]:font-normal [&_h3]:leading-snug [&_h3]:text-[#49327F] [&_h4]:mt-6 [&_h4]:text-[13px] [&_h4]:font-semibold [&_h4]:text-[#342344] [&_hr]:my-7 [&_hr]:border-0 [&_hr]:border-t [&_hr]:border-[#E5E0EF] [&_li]:mb-2 [&_li]:pl-1 [&_ol]:my-4 [&_ol]:list-decimal [&_ol]:space-y-1 [&_ol]:pl-6 [&_p]:mb-4 [&_strong]:font-semibold [&_strong]:text-[#342344] [&_table]:my-6 [&_table]:block [&_table]:w-full [&_table]:overflow-x-auto [&_table]:border-collapse [&_td]:min-w-[110px] [&_td]:border [&_td]:border-[#E5E0EF] [&_td]:px-3 [&_td]:py-2.5 [&_th]:min-w-[110px] [&_th]:border [&_th]:border-[#E5E0EF] [&_th]:bg-[#F7F5FC] [&_th]:px-3 [&_th]:py-2.5 [&_th]:text-left [&_th]:font-semibold [&_th]:text-[#342344] [&_ul]:my-4 [&_ul]:list-disc [&_ul]:space-y-1 [&_ul]:pl-6">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php
                        $ds_privacy_content = get_the_content();
                        if ( '' !== trim( wp_strip_all_tags( $ds_privacy_content ) ) ) {
                            the_content();
                        } elseif ( current_user_can( 'edit_pages' ) ) {
                            echo '<div class="rounded-xl border border-[#DCD5F0] border-l-2 border-l-[#D4A43A] bg-[#F7F5FC] p-5 text-[12px] leading-7 text-[#78658C]">Add your approved privacy policy text in the WordPress page editor. This template will automatically display and style that content here.</div>';
                        } else {
                            echo '<p>Our privacy policy information is currently being updated. Please contact our team with any privacy-related questions.</p>';
                        }
                        ?>
                    <?php endwhile; ?>
                </div>
            </article>
        </div>
    </section>

    <!-- PRIVACY CONTACT CTA -->
    <section class="pb-12 sm:pb-16 lg:pb-20" aria-label="Privacy support">
        <div class="mx-auto w-full max-w-[1480px] px-5 sm:px-8 lg:px-12">
            <div class="relative isolate flex flex-col gap-6 overflow-hidden rounded-2xl bg-[#49327F] px-6 py-8 text-white sm:px-9 sm:py-10 lg:flex-row lg:items-center lg:justify-between lg:gap-8 lg:px-12">
                <div aria-hidden="true" class="pointer-events-none absolute -right-16 -top-32 -z-10 size-72 rounded-full border border-white/10"></div>
                <div class="max-w-[650px]">
                    <p class="mb-2 text-[9px] font-semibold uppercase tracking-[.19em] text-[#E7DDF9]">Need more information?</p>
                    <h2 class="m-0 font-serif text-[27px] font-normal leading-tight tracking-[-.025em] text-white sm:text-[34px]">Questions about your privacy?</h2>
                    <p class="mt-3 text-[11px] leading-7 text-white/75 sm:text-[12px]">
                        Contact the Dr. Saffron team if you have a question about the privacy policy or information associated with your account or enquiry.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a class="inline-flex min-h-11 items-center justify-center rounded-full border border-white/70 px-5 text-[10px] font-semibold text-white no-underline transition-colors hover:bg-white hover:text-[#49327F]" href="tel:<?php echo esc_attr( $ds_privacy_phone ); ?>">Call +91 93258 55012</a>
                    <a class="inline-flex min-h-11 items-center justify-center rounded-full bg-white px-5 text-[10px] font-semibold text-[#49327F] no-underline transition-colors hover:bg-[#EDECFA]" href="mailto:<?php echo esc_attr( $ds_privacy_email ); ?>">Email us</a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
