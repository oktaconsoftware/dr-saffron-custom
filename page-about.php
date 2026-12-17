<?php
/**
 * Template Name: Dr. Saffron — About Us
 * Template Post Type: page
 *
 * Add this file to the active theme root and assign the "Dr. Saffron — About Us"
 * template to your About page. The page content is managed in this template.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

$ds_about_shop_url = function_exists( 'wc_get_page_permalink' )
    ? wc_get_page_permalink( 'shop' )
    : home_url( '/shop/' );

$ds_about_collection_items = array(
    array(
        'title' => 'Facewash',
        'description' => 'Explore everyday cleansing essentials.',
        'url' => home_url( '/shop/dr-saffrons-facewash/' ),
    ),
    array(
        'title' => 'Sunscreen',
        'description' => 'Discover daily sun-care essentials.',
        'url' => home_url( '/shop/dr-saffrons-sunscreen/' ),
    ),
    array(
        'title' => 'Bodywash',
        'description' => 'Make body care part of your routine.',
        'url' => home_url( '/shop/dr-saffrons-bodywash/' ),
    ),
    array(
        'title' => 'Soap',
        'description' => 'Find simple essentials for everyday care.',
        'url' => home_url( '/shop/dr-saffrons-soap/' ),
    ),
);

get_header();
?>

<main id="ds-about-page">
    <style id="ds-about-page-css">
        #ds-about-page {
            --ds-about-purple: #5B40A1;
            --ds-about-purple-dark: #49327F;
            --ds-about-lavender: #EDECFA;
            --ds-about-lavender-soft: #F7F5FC;
            --ds-about-ink: #342344;
            --ds-about-muted: #78658C;
            --ds-about-gold: #D4A43A;
            --ds-about-line: #DCD5EC;
            width: 100%;
            overflow: hidden;
            background: #fff;
            color: var(--ds-about-ink);
            font-family: "Avenir Next", Avenir, sans-serif;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }
        #ds-about-page *,
        #ds-about-page *::before,
        #ds-about-page *::after { box-sizing: border-box; }
        #ds-about-page a { color: inherit; }
        #ds-about-page .ds-about-shell {
            width: min(1240px, calc(100% - 64px));
            margin-inline: auto;
        }
        #ds-about-page .ds-about-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--ds-about-purple);
            font-size: 9px;
            font-weight: 500;
            letter-spacing: .2em;
            line-height: 1.5;
            text-transform: uppercase;
        }
        #ds-about-page .ds-about-eyebrow::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--ds-about-gold);
            content: "";
        }
        #ds-about-page .ds-about-display {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-weight: 400;
            letter-spacing: -.045em;
        }
        #ds-about-page .ds-about-button {
            display: inline-flex;
            min-height: 48px;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 0 22px;
            border: 1px solid var(--ds-about-purple);
            border-radius: 999px;
            background: var(--ds-about-purple);
            color: #fff !important;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: .04em;
            text-decoration: none;
            transition: background .2s ease, border-color .2s ease, transform .2s ease;
        }
        #ds-about-page .ds-about-button:hover {
            transform: translateY(-2px);
            border-color: var(--ds-about-purple-dark);
            background: var(--ds-about-purple-dark);
        }
        #ds-about-page .ds-about-button--light {
            border-color: rgba(255,255,255,.72);
            background: #fff;
            color: var(--ds-about-purple-dark) !important;
        }
        #ds-about-page .ds-about-button--light:hover {
            border-color: #fff;
            background: var(--ds-about-lavender);
        }

        /* Hero */
        #ds-about-page .ds-about-hero {
            position: relative;
            padding: clamp(58px, 8vw, 112px) 0 clamp(62px, 8vw, 104px);
            background: var(--ds-about-lavender);
        }
        #ds-about-page .ds-about-hero::after {
            position: absolute;
            right: -130px;
            bottom: -190px;
            width: 430px;
            height: 430px;
            border: 1px solid rgba(91,64,161,.13);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }
        #ds-about-page .ds-about-hero-grid {
            position: relative;
            z-index: 1;
            display: block;
        }
        #ds-about-page .ds-about-hero-copy { max-width: 850px; }
        #ds-about-page .ds-about-hero-title {
            margin: 21px 0 20px;
            font-size: clamp(43px, 6.2vw, 78px);
            line-height: .99;
            color: var(--ds-about-ink);
        }
        #ds-about-page .ds-about-hero-title em {
            color: var(--ds-about-purple);
            font-weight: 400;
        }
        #ds-about-page .ds-about-lead {
            max-width: 520px;
            margin: 0;
            color: var(--ds-about-muted);
            font-size: 14px;
            font-weight: 400;
            line-height: 1.95;
        }
        #ds-about-page .ds-about-hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 18px;
            margin-top: 30px;
        }
        #ds-about-page .ds-about-text-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--ds-about-purple);
            font-size: 11px;
            font-weight: 500;
            text-decoration: none;
        }
        #ds-about-page .ds-about-text-link span { transition: transform .2s ease; }
        #ds-about-page .ds-about-text-link:hover span { transform: translateX(4px); }

        /* Brand story */
        #ds-about-page .ds-about-story { padding: clamp(70px, 9vw, 120px) 0; }
        #ds-about-page .ds-about-story-grid {
            display: grid;
            grid-template-columns: .8fr 1.2fr;
            gap: clamp(34px, 8vw, 120px);
            align-items: start;
        }
        #ds-about-page .ds-about-section-title {
            margin: 15px 0 0;
            font-size: clamp(34px, 4.2vw, 54px);
            line-height: 1.08;
        }
        #ds-about-page .ds-about-story-copy p {
            margin: 0 0 18px;
            color: var(--ds-about-muted);
            font-size: 13px;
            line-height: 2;
        }
        #ds-about-page .ds-about-story-copy p:last-child { margin-bottom: 0; }
        #ds-about-page .ds-about-quote {
            margin-top: 26px;
            padding: 19px 0 19px 22px;
            border-left: 2px solid var(--ds-about-gold);
            color: var(--ds-about-purple-dark);
            font-family: Georgia, serif;
            font-size: clamp(19px, 2.2vw, 25px);
            line-height: 1.5;
        }

        /* Values */
        #ds-about-page .ds-about-values {
            padding: clamp(65px, 8vw, 100px) 0;
            background: var(--ds-about-lavender-soft);
        }
        #ds-about-page .ds-about-centered-heading { max-width: 660px; margin: 0 auto 42px; text-align: center; }
        #ds-about-page .ds-about-centered-heading .ds-about-section-title { margin-top: 14px; }
        #ds-about-page .ds-about-centered-heading p {
            margin: 14px 0 0;
            color: var(--ds-about-muted);
            font-size: 13px;
            line-height: 1.9;
        }
        #ds-about-page .ds-about-value-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1px;
            background: var(--ds-about-line);
            border: 1px solid var(--ds-about-line);
        }
        #ds-about-page .ds-about-value {
            min-height: 220px;
            padding: clamp(24px, 3vw, 38px);
            background: var(--ds-about-lavender-soft);
        }
        #ds-about-page .ds-about-value-number {
            display: block;
            margin-bottom: 28px;
            color: var(--ds-about-gold);
            font-family: Georgia, serif;
            font-size: 22px;
        }
        #ds-about-page .ds-about-value h3 {
            margin: 0 0 11px;
            color: var(--ds-about-ink);
            font-family: Georgia, serif;
            font-size: 22px;
            font-weight: 400;
            line-height: 1.25;
        }
        #ds-about-page .ds-about-value p {
            max-width: 300px;
            margin: 0;
            color: var(--ds-about-muted);
            font-size: 12px;
            line-height: 1.85;
        }

        /* Product categories */
        #ds-about-page .ds-about-discover { padding: clamp(70px, 9vw, 112px) 0; }
        #ds-about-page .ds-about-discover-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 32px;
        }
        #ds-about-page .ds-about-category-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        #ds-about-page .ds-about-category {
            position: relative;
            display: flex;
            min-height: 175px;
            align-items: end;
            overflow: hidden;
            padding: 22px;
            border-bottom: 1px solid var(--ds-about-line);
            background: var(--ds-about-lavender);
            color: var(--ds-about-ink);
            text-decoration: none;
            transition: background .25s ease, transform .25s ease;
        }
        #ds-about-page .ds-about-category:hover {
            background: #E5E0F5;
            transform: translateY(-3px);
        }
        #ds-about-page .ds-about-category-name {
            position: relative;
            z-index: 1;
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--ds-about-ink);
            font-family: Georgia, serif;
            font-size: 21px;
            font-weight: 400;
        }
        #ds-about-page .ds-about-category-kicker {
            display: block;
            margin-bottom: 10px;
            color: var(--ds-about-purple);
            font-family: "Avenir Next", Avenir, sans-serif;
            font-size: 9px;
            font-weight: 400;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        #ds-about-page .ds-about-category-title {
            display: block;
            color: var(--ds-about-ink);
            font-family: Georgia, serif;
            font-size: 23px;
            font-weight: 400;
            line-height: 1.15;
        }
        #ds-about-page .ds-about-category-description {
            display: block;
            margin-top: 9px;
            color: var(--ds-about-muted);
            font-family: "Avenir Next", Avenir, sans-serif;
            font-size: 10px;
            font-weight: 400;
            line-height: 1.6;
        }
        #ds-about-page .ds-about-category-arrow { font-family: sans-serif; font-size: 15px; }

        /* Closing CTA */
        #ds-about-page .ds-about-cta-wrap { padding: 0 0 clamp(60px, 8vw, 96px); }
        #ds-about-page .ds-about-cta {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            overflow: hidden;
            padding: clamp(32px, 5vw, 60px);
            background: var(--ds-about-purple-dark);
            color: #fff;
        }
        #ds-about-page .ds-about-cta::after {
            position: absolute;
            top: -160px;
            right: 12%;
            width: 360px;
            height: 360px;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }
        #ds-about-page .ds-about-cta-copy { position: relative; z-index: 1; max-width: 650px; }
        #ds-about-page .ds-about-cta .ds-about-eyebrow { color: #E7DDF9; }
        #ds-about-page .ds-about-cta-title {
            margin: 14px 0 10px;
            color: #fff;
            font-size: clamp(30px, 4vw, 48px);
            line-height: 1.08;
        }
        #ds-about-page .ds-about-cta-copy p {
            margin: 0;
            color: rgba(255,255,255,.74);
            font-size: 12px;
            line-height: 1.8;
        }
        #ds-about-page .ds-about-cta .ds-about-button { position: relative; z-index: 1; flex-shrink: 0; }

        @media (max-width: 900px) {
            #ds-about-page .ds-about-shell { width: min(760px, calc(100% - 40px)); }
            #ds-about-page .ds-about-story-grid { gap: 38px; }
            #ds-about-page .ds-about-category-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 600px) {
            #ds-about-page .ds-about-shell { width: calc(100% - 32px); }
            #ds-about-page .ds-about-hero { padding: 52px 0 45px; }
            #ds-about-page .ds-about-hero-title { margin: 17px 0 14px; font-size: clamp(42px, 12vw, 58px); }
            #ds-about-page .ds-about-lead { font-size: 12px; line-height: 1.85; }
            #ds-about-page .ds-about-hero-actions { margin-top: 22px; gap: 15px; }
            #ds-about-page .ds-about-button { min-height: 44px; padding-inline: 18px; font-size: 10px; }
            #ds-about-page .ds-about-story { padding: 62px 0; }
            #ds-about-page .ds-about-story-grid { grid-template-columns: 1fr; gap: 23px; }
            #ds-about-page .ds-about-section-title { font-size: 39px; }
            #ds-about-page .ds-about-story-copy p { font-size: 12px; line-height: 1.9; }
            #ds-about-page .ds-about-values { padding: 60px 0; }
            #ds-about-page .ds-about-centered-heading { margin-bottom: 28px; text-align: left; }
            #ds-about-page .ds-about-centered-heading p { font-size: 12px; }
            #ds-about-page .ds-about-value-grid { grid-template-columns: 1fr; }
            #ds-about-page .ds-about-value { min-height: 0; padding: 23px; }
            #ds-about-page .ds-about-value-number { margin-bottom: 16px; }
            #ds-about-page .ds-about-value h3 { font-size: 21px; }
            #ds-about-page .ds-about-discover { padding: 62px 0; }
            #ds-about-page .ds-about-discover-head { align-items: start; flex-direction: column; margin-bottom: 22px; }
            #ds-about-page .ds-about-category-grid { gap: 9px; }
            #ds-about-page .ds-about-category { min-height: 142px; padding: 15px; }
            #ds-about-page .ds-about-category-title { font-size: 19px; }
            #ds-about-page .ds-about-category-description { font-size: 9px; }
            #ds-about-page .ds-about-cta-wrap { padding-bottom: 55px; }
            #ds-about-page .ds-about-cta { align-items: start; flex-direction: column; padding: 29px 23px; }
            #ds-about-page .ds-about-cta-title { font-size: 34px; }
        }
        @media (prefers-reduced-motion: reduce) {
            #ds-about-page *,
            #ds-about-page *::before,
            #ds-about-page *::after { transition-duration: .01ms !important; }
        }
    </style>

    <section class="ds-about-hero">
        <div class="ds-about-shell ds-about-hero-grid">
            <div class="ds-about-hero-copy">
                <span class="ds-about-eyebrow"><?php esc_html_e( 'The story of Dr. Saffron', 'drsaffron-custom' ); ?></span>
                <h1 class="ds-about-display ds-about-hero-title">
                    Skincare that feels like <em>you.</em>
                </h1>
                <p class="ds-about-lead">
                    Everyday skincare is more than a routine. It is a small moment to pause, care for yourself and feel comfortable in your own skin. Dr. Saffron brings together skincare essentials designed to make those everyday moments feel considered and simple.
                </p>
                <div class="ds-about-hero-actions">
                    <a class="ds-about-button" href="<?php echo esc_url( $ds_about_shop_url ); ?>">
                        Explore the collection <span aria-hidden="true">→</span>
                    </a>
                    <a class="ds-about-text-link" href="#ds-about-story">
                        Get to know us <span aria-hidden="true">↓</span>
                    </a>
                </div>
            </div>

        </div>
    </section>

    <section id="ds-about-story" class="ds-about-story">
        <div class="ds-about-shell ds-about-story-grid">
            <div>
                <span class="ds-about-eyebrow">A thoughtful approach</span>
                <h2 class="ds-about-display ds-about-section-title">The little things make a ritual.</h2>
            </div>
            <div class="ds-about-story-copy">
                <p>
                    At Dr. Saffron, we believe a skincare routine should fit into real life. It should feel approachable, easy to return to and personal to the person using it.
                </p>
                <p>
                    That is why our collection brings everyday essentials together in one place, from cleansing to body care and sun care. Whether you are keeping your routine simple or exploring something new, the aim is to help you find products that feel right for your day.
                </p>
                <p>
                    We see skincare as a practice of consistency rather than complication: understand what your routine needs, choose with care and make time for yourself along the way.
                </p>
                <div class="ds-about-quote">“Make space for the everyday moments that help you feel cared for.”</div>
            </div>
        </div>
    </section>

    <section class="ds-about-values">
        <div class="ds-about-shell">
            <div class="ds-about-centered-heading">
                <span class="ds-about-eyebrow">What matters to us</span>
                <h2 class="ds-about-display ds-about-section-title">Our approach to everyday care.</h2>
                <p>Simple principles to help make choosing and enjoying your skincare feel more considered.</p>
            </div>

            <div class="ds-about-value-grid">
                <article class="ds-about-value">
                    <span class="ds-about-value-number">01</span>
                    <h3>Everyday simplicity</h3>
                    <p>Skincare should feel easy to understand and easy to make part of your day.</p>
                </article>
                <article class="ds-about-value">
                    <span class="ds-about-value-number">02</span>
                    <h3>Thoughtful choices</h3>
                    <p>Explore essentials by need and build a routine that suits your own preferences.</p>
                </article>
                <article class="ds-about-value">
                    <span class="ds-about-value-number">03</span>
                    <h3>Consistency over complexity</h3>
                    <p>Small, regular moments of care can make your routine feel more meaningful.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="ds-about-discover">
        <div class="ds-about-shell">
            <div class="ds-about-discover-head">
                <div>
                    <span class="ds-about-eyebrow">Find your everyday essentials</span>
                    <h2 class="ds-about-display ds-about-section-title">Explore the collection.</h2>
                </div>
                <a class="ds-about-text-link" href="<?php echo esc_url( $ds_about_shop_url ); ?>">
                    View all products <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="ds-about-category-grid">
                <?php foreach ( $ds_about_collection_items as $ds_about_item ) : ?>
                    <a class="ds-about-category" href="<?php echo esc_url( $ds_about_item['url'] ); ?>">
                        <span class="ds-about-category-name">
                            <span>
                                <span class="ds-about-category-kicker">Discover</span>
                                <span class="ds-about-category-title"><?php echo esc_html( $ds_about_item['title'] ); ?></span>
                                <span class="ds-about-category-description"><?php echo esc_html( $ds_about_item['description'] ); ?></span>
                            </span>
                            <span class="ds-about-category-arrow" aria-hidden="true">↗</span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="ds-about-cta-wrap">
        <div class="ds-about-shell">
            <div class="ds-about-cta">
                <div class="ds-about-cta-copy">
                    <span class="ds-about-eyebrow">Your routine, your way</span>
                    <h2 class="ds-about-display ds-about-cta-title">Make everyday care your own.</h2>
                    <p>Discover the Dr. Saffron collection and find the essentials for your routine.</p>
                </div>
                <a class="ds-about-button ds-about-button--light" href="<?php echo esc_url( $ds_about_shop_url ); ?>">
                    Shop Dr. Saffron <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
