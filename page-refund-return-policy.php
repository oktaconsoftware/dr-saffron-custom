<?php
/**
 * Template Name: Dr. Saffron — Refund & Return Policy
 * Template Post Type: page
 *
 * Branded Refund & Return Policy page. The policy text is pulled from the WordPress
 * page editor so the existing refund and return policy remains the source of truth.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="ds-refund-policy" class="ds-refund-policy">
    <style id="ds-refund-policy-css">
        #ds-refund-policy {
            --ds-purple: #5B40A1;
            --ds-purple-dark: #49327F;
            --ds-lavender: #EDECFA;
            --ds-lavender-soft: #F7F5FC;
            --ds-ink: #342344;
            --ds-muted: #78658C;
            --ds-gold: #D4A43A;
            --ds-line: #DDD6ED;
            width: 100%;
            overflow: hidden;
            background: #fff;
            color: var(--ds-ink);
            font-family: "Avenir Next", Avenir, Manrope, sans-serif;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }
        #ds-refund-policy,
        #ds-refund-policy *,
        #ds-refund-policy *::before,
        #ds-refund-policy *::after { box-sizing: border-box; }
        #ds-refund-policy a { color: var(--ds-purple); text-underline-offset: 3px; }
        #ds-refund-policy .ds-rr-shell {
            width: min(1120px, calc(100% - 64px));
            margin-inline: auto;
        }
        #ds-refund-policy .ds-rr-hero {
            position: relative;
            overflow: hidden;
            padding: clamp(58px, 8vw, 104px) 0 clamp(54px, 7vw, 88px);
            background: var(--ds-lavender);
        }
        #ds-refund-policy .ds-rr-hero::before,
        #ds-refund-policy .ds-rr-hero::after {
            position: absolute;
            border: 1px solid rgba(91,64,161,.13);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }
        #ds-refund-policy .ds-rr-hero::before {
            top: -230px;
            right: -100px;
            width: 470px;
            height: 470px;
        }
        #ds-refund-policy .ds-rr-hero::after {
            top: -165px;
            right: -35px;
            width: 340px;
            height: 340px;
        }
        #ds-refund-policy .ds-rr-hero-content { position: relative; z-index: 1; max-width: 780px; }
        #ds-refund-policy .ds-rr-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin: 0 0 17px;
            color: var(--ds-purple);
            font-size: 9px;
            font-weight: 500;
            letter-spacing: .2em;
            line-height: 1.5;
            text-transform: uppercase;
        }
        #ds-refund-policy .ds-rr-eyebrow::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--ds-gold);
            content: "";
        }
        #ds-refund-policy .ds-rr-title {
            margin: 0;
            color: var(--ds-ink);
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(42px, 6.3vw, 76px);
            font-weight: 400;
            letter-spacing: -.045em;
            line-height: 1.04;
        }
        #ds-refund-policy .ds-rr-title em { color: var(--ds-purple); font-weight: 400; }
        #ds-refund-policy .ds-rr-intro {
            max-width: 620px;
            margin: 20px 0 0;
            color: var(--ds-muted);
            font-size: 13px;
            font-weight: 400;
            line-height: 1.9;
        }
        #ds-refund-policy .ds-rr-breadcrumbs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
            margin-top: 29px;
            color: var(--ds-muted);
            font-size: 10px;
            letter-spacing: .03em;
        }
        #ds-refund-policy .ds-rr-breadcrumbs a { color: var(--ds-purple); text-decoration: none; }
        #ds-refund-policy .ds-rr-breadcrumbs span[aria-hidden="true"] { color: #AA9ABD; }
        #ds-refund-policy .ds-rr-body-section { padding: clamp(48px, 7vw, 82px) 0 clamp(64px, 8vw, 100px); }
        #ds-refund-policy .ds-rr-layout {
            display: grid;
            grid-template-columns: minmax(190px, .36fr) minmax(0, 1fr);
            gap: clamp(35px, 7vw, 100px);
            align-items: start;
        }
        #ds-refund-policy .ds-rr-aside {
            position: sticky;
            top: 28px;
            padding-top: 7px;
        }
        #ds-refund-policy .ds-rr-aside-label {
            display: block;
            margin-bottom: 12px;
            color: var(--ds-purple);
            font-size: 9px;
            font-weight: 500;
            letter-spacing: .18em;
            text-transform: uppercase;
        }
        #ds-refund-policy .ds-rr-aside-title {
            margin: 0;
            color: var(--ds-ink);
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(25px, 2.8vw, 34px);
            font-weight: 400;
            letter-spacing: -.025em;
            line-height: 1.2;
        }
        #ds-refund-policy .ds-rr-aside-note {
            margin: 14px 0 0;
            color: var(--ds-muted);
            font-size: 11px;
            line-height: 1.85;
        }
        #ds-refund-policy .ds-rr-content {
            min-width: 0;
            color: var(--ds-ink);
            font-size: 13px;
            font-weight: 400;
            line-height: 1.95;
            overflow-wrap: anywhere;
        }
        #ds-refund-policy .ds-rr-content > :first-child { margin-top: 0 !important; }
        #ds-refund-policy .ds-rr-content > :last-child { margin-bottom: 0 !important; }
        #ds-refund-policy .ds-rr-content h2 {
            margin: 38px 0 13px;
            padding-top: 25px;
            border-top: 1px solid var(--ds-line);
            color: var(--ds-ink);
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(23px, 2.5vw, 30px);
            font-weight: 400;
            letter-spacing: -.025em;
            line-height: 1.25;
        }
        #ds-refund-policy .ds-rr-content h3 {
            margin: 26px 0 9px;
            color: var(--ds-purple-dark);
            font-family: Georgia, "Times New Roman", serif;
            font-size: 19px;
            font-weight: 400;
            line-height: 1.35;
        }
        #ds-refund-policy .ds-rr-content h4 {
            margin: 22px 0 8px;
            color: var(--ds-ink);
            font-size: 13px;
            font-weight: 500;
            line-height: 1.5;
        }
        #ds-refund-policy .ds-rr-content p { margin: 0 0 17px; color: var(--ds-muted); }
        #ds-refund-policy .ds-rr-content strong,
        #ds-refund-policy .ds-rr-content b { color: var(--ds-ink); font-weight: 500; }
        #ds-refund-policy .ds-rr-content ul,
        #ds-refund-policy .ds-rr-content ol {
            margin: 12px 0 22px;
            padding-left: 23px;
            color: var(--ds-muted);
        }
        #ds-refund-policy .ds-rr-content li { margin: 0 0 8px; padding-left: 4px; }
        #ds-refund-policy .ds-rr-content li::marker { color: var(--ds-purple); }
        #ds-refund-policy .ds-rr-content blockquote {
            margin: 25px 0;
            padding: 17px 22px;
            border-left: 2px solid var(--ds-gold);
            background: var(--ds-lavender-soft);
            color: var(--ds-purple-dark);
            font-family: Georgia, "Times New Roman", serif;
            font-size: 17px;
            line-height: 1.65;
        }
        #ds-refund-policy .ds-rr-content hr { margin: 30px 0; border: 0; border-top: 1px solid var(--ds-line); }
        #ds-refund-policy .ds-rr-content table {
            display: block;
            width: 100%;
            margin: 22px 0;
            overflow-x: auto;
            border-collapse: collapse;
            color: var(--ds-muted);
            font-size: 12px;
        }
        #ds-refund-policy .ds-rr-content th,
        #ds-refund-policy .ds-rr-content td {
            min-width: 110px;
            padding: 12px 14px;
            border: 1px solid var(--ds-line);
            text-align: left;
            vertical-align: top;
        }
        #ds-refund-policy .ds-rr-content th { background: var(--ds-lavender-soft); color: var(--ds-ink); font-weight: 500; }
        #ds-refund-policy .ds-rr-content img { max-width: 100%; height: auto; }
        #ds-refund-policy .ds-rr-content .wp-block-button__link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 20px;
            border-radius: 999px;
            background: var(--ds-purple);
            color: #fff;
            text-decoration: none;
        }
        #ds-refund-policy .ds-rr-contact {
            padding: 0 0 clamp(55px, 7vw, 84px);
        }
        #ds-refund-policy .ds-rr-contact-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 26px;
            padding: clamp(26px, 4vw, 42px) clamp(25px, 4.5vw, 52px);
            background: var(--ds-purple-dark);
            color: #fff;
        }
        #ds-refund-policy .ds-rr-contact-copy { max-width: 620px; }
        #ds-refund-policy .ds-rr-contact-kicker {
            margin: 0 0 9px;
            color: #E7DDF9;
            font-size: 9px;
            letter-spacing: .18em;
            text-transform: uppercase;
        }
        #ds-refund-policy .ds-rr-contact-title {
            margin: 0;
            color: #fff;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(25px, 3.3vw, 38px);
            font-weight: 400;
            line-height: 1.2;
        }
        #ds-refund-policy .ds-rr-contact-copy p {
            margin: 10px 0 0;
            color: rgba(255,255,255,.76);
            font-size: 11px;
            line-height: 1.8;
        }
        #ds-refund-policy .ds-rr-contact-actions { display: flex; flex-wrap: wrap; gap: 10px; flex: 0 0 auto; }
        #ds-refund-policy .ds-rr-contact-link {
            display: inline-flex;
            min-height: 43px;
            align-items: center;
            justify-content: center;
            padding: 0 17px;
            border: 1px solid rgba(255,255,255,.7);
            border-radius: 999px;
            color: #fff !important;
            font-size: 10px;
            text-decoration: none;
            transition: background .2s ease, color .2s ease;
        }
        #ds-refund-policy .ds-rr-contact-link:hover { background: #fff; color: var(--ds-purple-dark) !important; }
        #ds-refund-policy .ds-rr-empty {
            padding: 26px;
            border-left: 2px solid var(--ds-gold);
            background: var(--ds-lavender-soft);
            color: var(--ds-muted);
            font-size: 12px;
            line-height: 1.8;
        }
        @media (max-width: 760px) {
            #ds-refund-policy .ds-rr-shell { width: calc(100% - 36px); }
            #ds-refund-policy .ds-rr-hero { padding: 49px 0 44px; }
            #ds-refund-policy .ds-rr-title { font-size: clamp(40px, 11vw, 57px); }
            #ds-refund-policy .ds-rr-intro { margin-top: 15px; font-size: 12px; }
            #ds-refund-policy .ds-rr-breadcrumbs { margin-top: 22px; }
            #ds-refund-policy .ds-rr-body-section { padding: 43px 0 58px; }
            #ds-refund-policy .ds-rr-layout { grid-template-columns: 1fr; gap: 22px; }
            #ds-refund-policy .ds-rr-aside { position: static; padding: 0 0 17px; border-bottom: 1px solid var(--ds-line); }
            #ds-refund-policy .ds-rr-aside-title { font-size: 27px; }
            #ds-refund-policy .ds-rr-aside-note { max-width: 480px; margin-top: 8px; }
            #ds-refund-policy .ds-rr-content { font-size: 12px; line-height: 1.85; }
            #ds-refund-policy .ds-rr-content h2 { margin-top: 29px; padding-top: 20px; font-size: 24px; }
            #ds-refund-policy .ds-rr-content h3 { font-size: 18px; }
            #ds-refund-policy .ds-rr-contact { padding-bottom: 55px; }
            #ds-refund-policy .ds-rr-contact-inner { align-items: flex-start; flex-direction: column; gap: 20px; }
        }
        @media (max-width: 380px) {
            #ds-refund-policy .ds-rr-shell { width: calc(100% - 28px); }
            #ds-refund-policy .ds-rr-contact-actions { width: 100%; }
            #ds-refund-policy .ds-rr-contact-link { flex: 1 1 auto; }
        }
        @media (prefers-reduced-motion: reduce) {
            #ds-refund-policy *,
            #ds-refund-policy *::before,
            #ds-refund-policy *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>

    <?php while ( have_posts() ) : the_post(); ?>
        <section class="ds-rr-hero">
            <div class="ds-rr-shell">
                <div class="ds-rr-hero-content">
                    <p class="ds-rr-eyebrow">Dr. Saffron · Orders & after-sales</p>
                    <h1 class="ds-rr-title">Refund &amp; Return <em>Policy.</em></h1>
                    <p class="ds-rr-intro">Review the refund and return information published by Dr. Saffron. The detailed terms below are maintained in this page content.</p>
                    <nav class="ds-rr-breadcrumbs" aria-label="Breadcrumb">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                        <span aria-hidden="true">/</span>
                        <span aria-current="page">Refund &amp; Return Policy</span>
                    </nav>
                </div>
            </div>
        </section>

        <section class="ds-rr-body-section">
            <div class="ds-rr-shell ds-rr-layout">
                <aside class="ds-rr-aside">
                    <span class="ds-rr-aside-label">Refunds & returns</span>
                    <h2 class="ds-rr-aside-title">Clear information for your orders.</h2>
                    <p class="ds-rr-aside-note">Review the approved refund and return terms below. Contact our team if you need clarification about an order.</p>
                </aside>

                <article class="ds-rr-content" aria-label="Refund and return policy details">
                    <?php
                    $ds_refund_content = get_the_content();
                    if ( '' !== trim( wp_strip_all_tags( $ds_refund_content ) ) ) {
                        the_content();
                    } elseif ( current_user_can( 'edit_pages' ) ) {
                        echo '<div class="ds-rr-empty">Add your approved refund and return policy text in the WordPress page editor. This template will automatically display and style that content here.</div>';
                    } else {
                        echo '<p>Our refund and return policy information is currently being updated. Please contact our team with any order-related questions.</p>';
                    }
                    ?>
                </article>
            </div>
        </section>
    <?php endwhile; ?>

    <section class="ds-rr-contact" aria-label="Refund and return support">
        <div class="ds-rr-shell">
            <div class="ds-rr-contact-inner">
                <div class="ds-rr-contact-copy">
                    <p class="ds-rr-contact-kicker">Need help with an order?</p>
                    <h2 class="ds-rr-contact-title">Questions about refunds or returns?</h2>
                    <p>Contact the Dr. Saffron team if you need help understanding the refund and return policy for an order.</p>
                </div>
                <div class="ds-rr-contact-actions">
                    <a class="ds-rr-contact-link" href="tel:+919325855012">Call +91 93258 55012</a>
                    <a class="ds-rr-contact-link" href="mailto:info@drsaffron.in">Email us</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
