<?php
/**
 * Template Name: Dr. Saffron — Privacy Policy
 * Template Post Type: page
 *
 * Branded Privacy Policy page. The policy text is pulled from the WordPress
 * page editor so the existing privacy policy remains the source of truth.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="ds-privacy-policy" class="ds-privacy-policy">
    <style id="ds-privacy-policy-css">
        #ds-privacy-policy {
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
        #ds-privacy-policy,
        #ds-privacy-policy *,
        #ds-privacy-policy *::before,
        #ds-privacy-policy *::after { box-sizing: border-box; }
        #ds-privacy-policy a { color: var(--ds-purple); text-underline-offset: 3px; }
        #ds-privacy-policy .ds-pp-shell {
            width: min(1120px, calc(100% - 64px));
            margin-inline: auto;
        }
        #ds-privacy-policy .ds-pp-hero {
            position: relative;
            overflow: hidden;
            padding: clamp(58px, 8vw, 104px) 0 clamp(54px, 7vw, 88px);
            background: var(--ds-lavender);
        }
        #ds-privacy-policy .ds-pp-hero::before,
        #ds-privacy-policy .ds-pp-hero::after {
            position: absolute;
            border: 1px solid rgba(91,64,161,.13);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }
        #ds-privacy-policy .ds-pp-hero::before {
            top: -230px;
            right: -100px;
            width: 470px;
            height: 470px;
        }
        #ds-privacy-policy .ds-pp-hero::after {
            top: -165px;
            right: -35px;
            width: 340px;
            height: 340px;
        }
        #ds-privacy-policy .ds-pp-hero-content { position: relative; z-index: 1; max-width: 780px; }
        #ds-privacy-policy .ds-pp-eyebrow {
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
        #ds-privacy-policy .ds-pp-eyebrow::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--ds-gold);
            content: "";
        }
        #ds-privacy-policy .ds-pp-title {
            margin: 0;
            color: var(--ds-ink);
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(42px, 6.3vw, 76px);
            font-weight: 400;
            letter-spacing: -.045em;
            line-height: 1.04;
        }
        #ds-privacy-policy .ds-pp-title em { color: var(--ds-purple); font-weight: 400; }
        #ds-privacy-policy .ds-pp-intro {
            max-width: 620px;
            margin: 20px 0 0;
            color: var(--ds-muted);
            font-size: 13px;
            font-weight: 400;
            line-height: 1.9;
        }
        #ds-privacy-policy .ds-pp-breadcrumbs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 9px;
            margin-top: 29px;
            color: var(--ds-muted);
            font-size: 10px;
            letter-spacing: .03em;
        }
        #ds-privacy-policy .ds-pp-breadcrumbs a { color: var(--ds-purple); text-decoration: none; }
        #ds-privacy-policy .ds-pp-breadcrumbs span[aria-hidden="true"] { color: #AA9ABD; }
        #ds-privacy-policy .ds-pp-body-section { padding: clamp(48px, 7vw, 82px) 0 clamp(64px, 8vw, 100px); }
        #ds-privacy-policy .ds-pp-layout {
            display: grid;
            grid-template-columns: minmax(190px, .36fr) minmax(0, 1fr);
            gap: clamp(35px, 7vw, 100px);
            align-items: start;
        }
        #ds-privacy-policy .ds-pp-aside {
            position: sticky;
            top: 28px;
            padding-top: 7px;
        }
        #ds-privacy-policy .ds-pp-aside-label {
            display: block;
            margin-bottom: 12px;
            color: var(--ds-purple);
            font-size: 9px;
            font-weight: 500;
            letter-spacing: .18em;
            text-transform: uppercase;
        }
        #ds-privacy-policy .ds-pp-aside-title {
            margin: 0;
            color: var(--ds-ink);
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(25px, 2.8vw, 34px);
            font-weight: 400;
            letter-spacing: -.025em;
            line-height: 1.2;
        }
        #ds-privacy-policy .ds-pp-aside-note {
            margin: 14px 0 0;
            color: var(--ds-muted);
            font-size: 11px;
            line-height: 1.85;
        }
        #ds-privacy-policy .ds-pp-content {
            min-width: 0;
            color: var(--ds-ink);
            font-size: 13px;
            font-weight: 400;
            line-height: 1.95;
            overflow-wrap: anywhere;
        }
        #ds-privacy-policy .ds-pp-content > :first-child { margin-top: 0 !important; }
        #ds-privacy-policy .ds-pp-content > :last-child { margin-bottom: 0 !important; }
        #ds-privacy-policy .ds-pp-content h2 {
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
        #ds-privacy-policy .ds-pp-content h3 {
            margin: 26px 0 9px;
            color: var(--ds-purple-dark);
            font-family: Georgia, "Times New Roman", serif;
            font-size: 19px;
            font-weight: 400;
            line-height: 1.35;
        }
        #ds-privacy-policy .ds-pp-content h4 {
            margin: 22px 0 8px;
            color: var(--ds-ink);
            font-size: 13px;
            font-weight: 500;
            line-height: 1.5;
        }
        #ds-privacy-policy .ds-pp-content p { margin: 0 0 17px; color: var(--ds-muted); }
        #ds-privacy-policy .ds-pp-content strong,
        #ds-privacy-policy .ds-pp-content b { color: var(--ds-ink); font-weight: 500; }
        #ds-privacy-policy .ds-pp-content ul,
        #ds-privacy-policy .ds-pp-content ol {
            margin: 12px 0 22px;
            padding-left: 23px;
            color: var(--ds-muted);
        }
        #ds-privacy-policy .ds-pp-content li { margin: 0 0 8px; padding-left: 4px; }
        #ds-privacy-policy .ds-pp-content li::marker { color: var(--ds-purple); }
        #ds-privacy-policy .ds-pp-content blockquote {
            margin: 25px 0;
            padding: 17px 22px;
            border-left: 2px solid var(--ds-gold);
            background: var(--ds-lavender-soft);
            color: var(--ds-purple-dark);
            font-family: Georgia, "Times New Roman", serif;
            font-size: 17px;
            line-height: 1.65;
        }
        #ds-privacy-policy .ds-pp-content hr { margin: 30px 0; border: 0; border-top: 1px solid var(--ds-line); }
        #ds-privacy-policy .ds-pp-content table {
            display: block;
            width: 100%;
            margin: 22px 0;
            overflow-x: auto;
            border-collapse: collapse;
            color: var(--ds-muted);
            font-size: 12px;
        }
        #ds-privacy-policy .ds-pp-content th,
        #ds-privacy-policy .ds-pp-content td {
            min-width: 110px;
            padding: 12px 14px;
            border: 1px solid var(--ds-line);
            text-align: left;
            vertical-align: top;
        }
        #ds-privacy-policy .ds-pp-content th { background: var(--ds-lavender-soft); color: var(--ds-ink); font-weight: 500; }
        #ds-privacy-policy .ds-pp-content img { max-width: 100%; height: auto; }
        #ds-privacy-policy .ds-pp-content .wp-block-button__link {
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
        #ds-privacy-policy .ds-pp-contact {
            padding: 0 0 clamp(55px, 7vw, 84px);
        }
        #ds-privacy-policy .ds-pp-contact-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 26px;
            padding: clamp(26px, 4vw, 42px) clamp(25px, 4.5vw, 52px);
            background: var(--ds-purple-dark);
            color: #fff;
        }
        #ds-privacy-policy .ds-pp-contact-copy { max-width: 620px; }
        #ds-privacy-policy .ds-pp-contact-kicker {
            margin: 0 0 9px;
            color: #E7DDF9;
            font-size: 9px;
            letter-spacing: .18em;
            text-transform: uppercase;
        }
        #ds-privacy-policy .ds-pp-contact-title {
            margin: 0;
            color: #fff;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(25px, 3.3vw, 38px);
            font-weight: 400;
            line-height: 1.2;
        }
        #ds-privacy-policy .ds-pp-contact-copy p {
            margin: 10px 0 0;
            color: rgba(255,255,255,.76);
            font-size: 11px;
            line-height: 1.8;
        }
        #ds-privacy-policy .ds-pp-contact-actions { display: flex; flex-wrap: wrap; gap: 10px; flex: 0 0 auto; }
        #ds-privacy-policy .ds-pp-contact-link {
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
        #ds-privacy-policy .ds-pp-contact-link:hover { background: #fff; color: var(--ds-purple-dark) !important; }
        #ds-privacy-policy .ds-pp-empty {
            padding: 26px;
            border-left: 2px solid var(--ds-gold);
            background: var(--ds-lavender-soft);
            color: var(--ds-muted);
            font-size: 12px;
            line-height: 1.8;
        }
        @media (max-width: 760px) {
            #ds-privacy-policy .ds-pp-shell { width: calc(100% - 36px); }
            #ds-privacy-policy .ds-pp-hero { padding: 49px 0 44px; }
            #ds-privacy-policy .ds-pp-title { font-size: clamp(40px, 11vw, 57px); }
            #ds-privacy-policy .ds-pp-intro { margin-top: 15px; font-size: 12px; }
            #ds-privacy-policy .ds-pp-breadcrumbs { margin-top: 22px; }
            #ds-privacy-policy .ds-pp-body-section { padding: 43px 0 58px; }
            #ds-privacy-policy .ds-pp-layout { grid-template-columns: 1fr; gap: 22px; }
            #ds-privacy-policy .ds-pp-aside { position: static; padding: 0 0 17px; border-bottom: 1px solid var(--ds-line); }
            #ds-privacy-policy .ds-pp-aside-title { font-size: 27px; }
            #ds-privacy-policy .ds-pp-aside-note { max-width: 480px; margin-top: 8px; }
            #ds-privacy-policy .ds-pp-content { font-size: 12px; line-height: 1.85; }
            #ds-privacy-policy .ds-pp-content h2 { margin-top: 29px; padding-top: 20px; font-size: 24px; }
            #ds-privacy-policy .ds-pp-content h3 { font-size: 18px; }
            #ds-privacy-policy .ds-pp-contact { padding-bottom: 55px; }
            #ds-privacy-policy .ds-pp-contact-inner { align-items: flex-start; flex-direction: column; gap: 20px; }
        }
        @media (max-width: 380px) {
            #ds-privacy-policy .ds-pp-shell { width: calc(100% - 28px); }
            #ds-privacy-policy .ds-pp-contact-actions { width: 100%; }
            #ds-privacy-policy .ds-pp-contact-link { flex: 1 1 auto; }
        }
        @media (prefers-reduced-motion: reduce) {
            #ds-privacy-policy *,
            #ds-privacy-policy *::before,
            #ds-privacy-policy *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>

    <?php while ( have_posts() ) : the_post(); ?>
        <section class="ds-pp-hero">
            <div class="ds-pp-shell">
                <div class="ds-pp-hero-content">
                    <p class="ds-pp-eyebrow">Dr. Saffron · Privacy & data</p>
                    <h1 class="ds-pp-title">Privacy <em>Policy.</em></h1>
                    <p class="ds-pp-intro">Learn how information connected with your website visits, enquiries and orders is addressed in the Dr. Saffron privacy policy. The policy details below are maintained in our page content.</p>
                    <nav class="ds-pp-breadcrumbs" aria-label="Breadcrumb">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                        <span aria-hidden="true">/</span>
                        <span aria-current="page">Privacy Policy</span>
                    </nav>
                </div>
            </div>
        </section>

        <section class="ds-pp-body-section">
            <div class="ds-pp-shell ds-pp-layout">
                <aside class="ds-pp-aside">
                    <span class="ds-pp-aside-label">Your privacy</span>
                    <h2 class="ds-pp-aside-title">Your information matters.</h2>
                    <p class="ds-pp-aside-note">Read the policy below to understand the information and privacy practices described by Dr. Saffron. Contact our team if you have a privacy-related question.</p>
                </aside>

                <article class="ds-pp-content" aria-label="Privacy policy details">
                    <?php
                    $ds_privacy_content = get_the_content();
                    if ( '' !== trim( wp_strip_all_tags( $ds_privacy_content ) ) ) {
                        the_content();
                    } elseif ( current_user_can( 'edit_pages' ) ) {
                        echo '<div class="ds-pp-empty">Add your approved privacy policy text in the WordPress page editor. This template will automatically display and style that content here.</div>';
                    } else {
                        echo '<p>Our privacy policy information is currently being updated. Please contact our team with any privacy-related questions.</p>';
                    }
                    ?>
                </article>
            </div>
        </section>
    <?php endwhile; ?>

    <section class="ds-pp-contact" aria-label="Privacy support">
        <div class="ds-pp-shell">
            <div class="ds-pp-contact-inner">
                <div class="ds-pp-contact-copy">
                    <p class="ds-pp-contact-kicker">Need more information?</p>
                    <h2 class="ds-pp-contact-title">Questions about your privacy?</h2>
                    <p>Contact the Dr. Saffron team if you have a question about the privacy policy or information associated with your account or enquiry.</p>
                </div>
                <div class="ds-pp-contact-actions">
                    <a class="ds-pp-contact-link" href="tel:+919325855012">Call +91 93258 55012</a>
                    <a class="ds-pp-contact-link" href="mailto:info@drsaffron.in">Email us</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
