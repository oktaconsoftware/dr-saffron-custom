<?php
/**
 * Template Name: Dr. Saffron — Shipping Policy
 * Template Post Type: page
 *
 * Branded Shipping Policy page. The policy text is pulled from the WordPress
 * page editor so existing shipping terms remain the source of truth.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="ds-shipping-policy" class="ds-shipping-policy">
    <style id="ds-shipping-policy-css">
        #ds-shipping-policy {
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
        #ds-shipping-policy,
        #ds-shipping-policy *,
        #ds-shipping-policy *::before,
        #ds-shipping-policy *::after { box-sizing: border-box; }
        #ds-shipping-policy a { color: var(--ds-purple); text-underline-offset: 3px; }
        #ds-shipping-policy .ds-sp-shell {
            width: min(1120px, calc(100% - 64px));
            margin-inline: auto;
        }
        #ds-shipping-policy .ds-sp-hero {
            position: relative;
            overflow: hidden;
            padding: clamp(58px, 8vw, 104px) 0 clamp(54px, 7vw, 88px);
            background: var(--ds-lavender);
        }
        #ds-shipping-policy .ds-sp-hero::before,
        #ds-shipping-policy .ds-sp-hero::after {
            position: absolute;
            border: 1px solid rgba(91,64,161,.13);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }
        #ds-shipping-policy .ds-sp-hero::before {
            top: -230px;
            right: -100px;
            width: 470px;
            height: 470px;
        }
        #ds-shipping-policy .ds-sp-hero::after {
            top: -165px;
            right: -35px;
            width: 340px;
            height: 340px;
        }
        #ds-shipping-policy .ds-sp-hero-content { position: relative; z-index: 1; max-width: 780px; }
        #ds-shipping-policy .ds-sp-eyebrow {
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
        #ds-shipping-policy .ds-sp-eyebrow::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--ds-gold);
            content: "";
        }
        #ds-shipping-policy .ds-sp-title {
            margin: 0;
            color: var(--ds-ink);
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(42px, 6.3vw, 76px);
            font-weight: 400;
            letter-spacing: -.045em;
            line-height: 1.04;
        }
        #ds-shipping-policy .ds-sp-title em { color: var(--ds-purple); font-weight: 400; }
        #ds-shipping-policy .ds-sp-intro {
            max-width: 620px;
            margin: 20px 0 0;
            color: var(--ds-muted);
            font-size: 13px;
            font-weight: 400;
            line-height: 1.9;
        }
        #ds-shipping-policy .ds-sp-breadcrumbs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
            margin-top: 29px;
            color: var(--ds-muted);
            font-size: 10px;
            letter-spacing: .03em;
        }
        #ds-shipping-policy .ds-sp-breadcrumbs a { color: var(--ds-purple); text-decoration: none; }
        #ds-shipping-policy .ds-sp-breadcrumbs span[aria-hidden="true"] { color: #AA9ABD; }
        #ds-shipping-policy .ds-sp-body-section { padding: clamp(48px, 7vw, 82px) 0 clamp(64px, 8vw, 100px); }
        #ds-shipping-policy .ds-sp-layout {
            display: grid;
            grid-template-columns: minmax(190px, .36fr) minmax(0, 1fr);
            gap: clamp(35px, 7vw, 100px);
            align-items: start;
        }
        #ds-shipping-policy .ds-sp-aside {
            position: sticky;
            top: 28px;
            padding-top: 7px;
        }
        #ds-shipping-policy .ds-sp-aside-label {
            display: block;
            margin-bottom: 12px;
            color: var(--ds-purple);
            font-size: 9px;
            font-weight: 500;
            letter-spacing: .18em;
            text-transform: uppercase;
        }
        #ds-shipping-policy .ds-sp-aside-title {
            margin: 0;
            color: var(--ds-ink);
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(25px, 2.8vw, 34px);
            font-weight: 400;
            letter-spacing: -.025em;
            line-height: 1.2;
        }
        #ds-shipping-policy .ds-sp-aside-note {
            margin: 14px 0 0;
            color: var(--ds-muted);
            font-size: 11px;
            line-height: 1.85;
        }
        #ds-shipping-policy .ds-sp-content {
            min-width: 0;
            color: var(--ds-ink);
            font-size: 13px;
            font-weight: 400;
            line-height: 1.95;
            overflow-wrap: anywhere;
        }
        #ds-shipping-policy .ds-sp-content > :first-child { margin-top: 0 !important; }
        #ds-shipping-policy .ds-sp-content > :last-child { margin-bottom: 0 !important; }
        #ds-shipping-policy .ds-sp-content h2 {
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
        #ds-shipping-policy .ds-sp-content h3 {
            margin: 26px 0 9px;
            color: var(--ds-purple-dark);
            font-family: Georgia, "Times New Roman", serif;
            font-size: 19px;
            font-weight: 400;
            line-height: 1.35;
        }
        #ds-shipping-policy .ds-sp-content h4 {
            margin: 22px 0 8px;
            color: var(--ds-ink);
            font-size: 13px;
            font-weight: 500;
            line-height: 1.5;
        }
        #ds-shipping-policy .ds-sp-content p { margin: 0 0 17px; color: var(--ds-muted); }
        #ds-shipping-policy .ds-sp-content strong,
        #ds-shipping-policy .ds-sp-content b { color: var(--ds-ink); font-weight: 500; }
        #ds-shipping-policy .ds-sp-content ul,
        #ds-shipping-policy .ds-sp-content ol {
            margin: 12px 0 22px;
            padding-left: 23px;
            color: var(--ds-muted);
        }
        #ds-shipping-policy .ds-sp-content li { margin: 0 0 8px; padding-left: 4px; }
        #ds-shipping-policy .ds-sp-content li::marker { color: var(--ds-purple); }
        #ds-shipping-policy .ds-sp-content blockquote {
            margin: 25px 0;
            padding: 17px 22px;
            border-left: 2px solid var(--ds-gold);
            background: var(--ds-lavender-soft);
            color: var(--ds-purple-dark);
            font-family: Georgia, "Times New Roman", serif;
            font-size: 17px;
            line-height: 1.65;
        }
        #ds-shipping-policy .ds-sp-content hr { margin: 30px 0; border: 0; border-top: 1px solid var(--ds-line); }
        #ds-shipping-policy .ds-sp-content table {
            display: block;
            width: 100%;
            margin: 22px 0;
            overflow-x: auto;
            border-collapse: collapse;
            color: var(--ds-muted);
            font-size: 12px;
        }
        #ds-shipping-policy .ds-sp-content th,
        #ds-shipping-policy .ds-sp-content td {
            min-width: 110px;
            padding: 12px 14px;
            border: 1px solid var(--ds-line);
            text-align: left;
            vertical-align: top;
        }
        #ds-shipping-policy .ds-sp-content th { background: var(--ds-lavender-soft); color: var(--ds-ink); font-weight: 500; }
        #ds-shipping-policy .ds-sp-content img { max-width: 100%; height: auto; }
        #ds-shipping-policy .ds-sp-content .wp-block-button__link {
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
        #ds-shipping-policy .ds-sp-contact {
            padding: 0 0 clamp(55px, 7vw, 84px);
        }
        #ds-shipping-policy .ds-sp-contact-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 26px;
            padding: clamp(26px, 4vw, 42px) clamp(25px, 4.5vw, 52px);
            background: var(--ds-purple-dark);
            color: #fff;
        }
        #ds-shipping-policy .ds-sp-contact-copy { max-width: 620px; }
        #ds-shipping-policy .ds-sp-contact-kicker {
            margin: 0 0 9px;
            color: #E7DDF9;
            font-size: 9px;
            letter-spacing: .18em;
            text-transform: uppercase;
        }
        #ds-shipping-policy .ds-sp-contact-title {
            margin: 0;
            color: #fff;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(25px, 3.3vw, 38px);
            font-weight: 400;
            line-height: 1.2;
        }
        #ds-shipping-policy .ds-sp-contact-copy p {
            margin: 10px 0 0;
            color: rgba(255,255,255,.76);
            font-size: 11px;
            line-height: 1.8;
        }
        #ds-shipping-policy .ds-sp-contact-actions { display: flex; flex-wrap: wrap; gap: 10px; flex: 0 0 auto; }
        #ds-shipping-policy .ds-sp-contact-link {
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
        #ds-shipping-policy .ds-sp-contact-link:hover { background: #fff; color: var(--ds-purple-dark) !important; }
        #ds-shipping-policy .ds-sp-empty {
            padding: 26px;
            border-left: 2px solid var(--ds-gold);
            background: var(--ds-lavender-soft);
            color: var(--ds-muted);
            font-size: 12px;
            line-height: 1.8;
        }
        @media (max-width: 760px) {
            #ds-shipping-policy .ds-sp-shell { width: calc(100% - 36px); }
            #ds-shipping-policy .ds-sp-hero { padding: 49px 0 44px; }
            #ds-shipping-policy .ds-sp-title { font-size: clamp(40px, 11vw, 57px); }
            #ds-shipping-policy .ds-sp-intro { margin-top: 15px; font-size: 12px; }
            #ds-shipping-policy .ds-sp-breadcrumbs { margin-top: 22px; }
            #ds-shipping-policy .ds-sp-body-section { padding: 43px 0 58px; }
            #ds-shipping-policy .ds-sp-layout { grid-template-columns: 1fr; gap: 22px; }
            #ds-shipping-policy .ds-sp-aside { position: static; padding: 0 0 17px; border-bottom: 1px solid var(--ds-line); }
            #ds-shipping-policy .ds-sp-aside-title { font-size: 27px; }
            #ds-shipping-policy .ds-sp-aside-note { max-width: 480px; margin-top: 8px; }
            #ds-shipping-policy .ds-sp-content { font-size: 12px; line-height: 1.85; }
            #ds-shipping-policy .ds-sp-content h2 { margin-top: 29px; padding-top: 20px; font-size: 24px; }
            #ds-shipping-policy .ds-sp-content h3 { font-size: 18px; }
            #ds-shipping-policy .ds-sp-contact { padding-bottom: 55px; }
            #ds-shipping-policy .ds-sp-contact-inner { align-items: flex-start; flex-direction: column; gap: 20px; }
        }
        @media (max-width: 380px) {
            #ds-shipping-policy .ds-sp-shell { width: calc(100% - 28px); }
            #ds-shipping-policy .ds-sp-contact-actions { width: 100%; }
            #ds-shipping-policy .ds-sp-contact-link { flex: 1 1 auto; }
        }
        @media (prefers-reduced-motion: reduce) {
            #ds-shipping-policy *,
            #ds-shipping-policy *::before,
            #ds-shipping-policy *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>

    <?php while ( have_posts() ) : the_post(); ?>
        <section class="ds-sp-hero">
            <div class="ds-sp-shell">
                <div class="ds-sp-hero-content">
                    <p class="ds-sp-eyebrow">Dr. Saffron · Delivery information</p>
                    <h1 class="ds-sp-title">Shipping <em>Policy.</em></h1>
                    <p class="ds-sp-intro">Find the shipping and delivery information for your Dr. Saffron order. The details below are maintained in our policy content.</p>
                    <nav class="ds-sp-breadcrumbs" aria-label="Breadcrumb">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                        <span aria-hidden="true">/</span>
                        <span aria-current="page">Shipping Policy</span>
                    </nav>
                </div>
            </div>
        </section>

        <section class="ds-sp-body-section">
            <div class="ds-sp-shell ds-sp-layout">
                <aside class="ds-sp-aside">
                    <span class="ds-sp-aside-label">Good to know</span>
                    <h2 class="ds-sp-aside-title">Your order, with care.</h2>
                    <p class="ds-sp-aside-note">Review the shipping details below before placing your order. For order-specific questions, contact our team.</p>
                </aside>

                <article class="ds-sp-content" aria-label="Shipping policy details">
                    <?php
                    $ds_shipping_content = get_the_content();
                    if ( '' !== trim( wp_strip_all_tags( $ds_shipping_content ) ) ) {
                        the_content();
                    } elseif ( current_user_can( 'edit_pages' ) ) {
                        echo '<div class="ds-sp-empty">Add your approved shipping policy text in the WordPress page editor. This template will automatically display and style that content here.</div>';
                    } else {
                        echo '<p>Shipping policy information is currently being updated. Please contact our team for assistance with your order.</p>';
                    }
                    ?>
                </article>
            </div>
        </section>
    <?php endwhile; ?>

    <section class="ds-sp-contact" aria-label="Shipping support">
        <div class="ds-sp-shell">
            <div class="ds-sp-contact-inner">
                <div class="ds-sp-contact-copy">
                    <p class="ds-sp-contact-kicker">Need a hand?</p>
                    <h2 class="ds-sp-contact-title">Questions about your delivery?</h2>
                    <p>Contact the Dr. Saffron team and include your order details so we can help.</p>
                </div>
                <div class="ds-sp-contact-actions">
                    <a class="ds-sp-contact-link" href="tel:+919325855012">Call +91 93258 55012</a>
                    <a class="ds-sp-contact-link" href="mailto:info@drsaffron.in">Email us</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
