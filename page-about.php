<?php
/**
 * Dr. Saffron — About page template.
 * Automatically used for the WordPress page with the slug "about".
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

$about_css_path = get_theme_file_path( '/assets/css/about.css' );
$about_css_uri  = get_theme_file_uri( '/assets/css/about.css' );
$about_css_ver  = file_exists( $about_css_path ) ? (string) filemtime( $about_css_path ) : (string) wp_get_theme()->get( 'Version' );

wp_enqueue_style( 'dr-saffron-about', $about_css_uri, array(), $about_css_ver );

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$home_url = home_url( '/' );

// Find the store's real category URLs without assuming category slugs.
$category_links = array(
    'Body Wash' => $shop_url,
    'Face Wash' => $shop_url,
    'Sunscreen' => $shop_url,
);

if ( taxonomy_exists( 'product_cat' ) ) {
    $product_categories = get_terms(
        array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
        )
    );

    if ( ! is_wp_error( $product_categories ) ) {
        foreach ( $product_categories as $product_category ) {
            foreach ( array_keys( $category_links ) as $category_label ) {
                if ( 0 === strcasecmp( trim( $product_category->name ), $category_label ) ) {
                    $term_link = get_term_link( $product_category );
                    if ( ! is_wp_error( $term_link ) ) {
                        $category_links[ $category_label ] = $term_link;
                    }
                }
            }
        }
    }
}

get_header();
?>

<main id="ds-about-page" class="ds-about-page">
    <nav class="ds-about-breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url( $home_url ); ?>">Home</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">About Us</span>
    </nav>

    <section class="ds-about-hero" aria-labelledby="ds-about-title">
        <div class="ds-about-hero-copy">
            <span class="ds-about-eyebrow">THE WORLD OF DR. SAFFRON</span>
            <h1 id="ds-about-title">Discover the World of <em>Dr. Saffron</em></h1>
            <p class="ds-about-hero-lead">Luxury skincare inspired by the timeless elegance of saffron.</p>
            <p class="ds-about-hero-text">A considered approach to everyday skincare, where nature-inspired thinking meets a refined daily ritual.</p>
            <a class="ds-about-button" href="<?php echo esc_url( $shop_url ); ?>">Explore the Collection <span aria-hidden="true">→</span></a>
        </div>
        <div class="ds-about-hero-art" aria-label="Abstract saffron-inspired brand artwork" role="img">
            <div class="ds-about-art-orbit ds-about-art-orbit-one"></div>
            <div class="ds-about-art-orbit ds-about-art-orbit-two"></div>
            <div class="ds-about-art-saffron">
                <span></span><span></span><span></span><span></span><span></span>
            </div>
            <div class="ds-about-art-caption">A RITUAL OF RADIANCE</div>
            <div class="ds-about-art-mark">S</div>
        </div>
    </section>

    <section class="ds-about-story" aria-labelledby="ds-about-story-title">
        <div class="ds-about-section-label">OUR STORY</div>
        <div class="ds-about-story-grid">
            <h2 id="ds-about-story-title">Skincare, with a sense of <em>purpose.</em></h2>
            <div class="ds-about-story-copy">
                <p>Dr. Saffron is a luxury skincare brand devoted to the timeless elegance of nature's most precious ingredient: saffron. Rooted in purity and elevated by intention, we create refined skincare that nourishes the skin with grace, radiance and care.</p>
                <p>At the heart of every formula is our belief that beauty should feel indulgent, yet remain clean and conscious. We craft our products with carefully selected natural ingredients, designed to complement your everyday skincare ritual.</p>
                <p>Dr. Saffron is more than skincare. It is a ritual of self-care shaped by nature, guided by sophistication and created for those who seek purity without compromise.</p>
            </div>
        </div>
    </section>

    <section class="ds-about-philosophy" aria-labelledby="ds-about-philosophy-title">
        <div class="ds-about-philosophy-heading">
            <span class="ds-about-eyebrow">THE DR. SAFFRON APPROACH</span>
            <h2 id="ds-about-philosophy-title">Thoughtful skincare.<br><em>Timeless elegance.</em></h2>
            <p>Our philosophy is grounded in a few simple ideas that shape the way we think about skincare.</p>
        </div>
        <div class="ds-about-values">
            <article class="ds-about-value">
                <span class="ds-about-value-number">01</span>
                <h3>Nature Inspired</h3>
                <p>Inspired by the beauty of nature and the enduring story of saffron.</p>
            </article>
            <article class="ds-about-value">
                <span class="ds-about-value-number">02</span>
                <h3>Thoughtful Formulation</h3>
                <p>Carefully considered skincare formulations, created with intention.</p>
            </article>
            <article class="ds-about-value">
                <span class="ds-about-value-number">03</span>
                <h3>Everyday Care</h3>
                <p>Essentials designed to complement the rhythm of your daily routine.</p>
            </article>
            <article class="ds-about-value">
                <span class="ds-about-value-number">04</span>
                <h3>Premium Experience</h3>
                <p>A refined experience, from discovering a product to making it part of your ritual.</p>
            </article>
        </div>
    </section>

    <section class="ds-about-saffron" aria-labelledby="ds-about-saffron-title">
        <div class="ds-about-saffron-art" aria-hidden="true">
            <div class="ds-about-saffron-disc"></div>
            <div class="ds-about-saffron-stem stem-one"></div>
            <div class="ds-about-saffron-stem stem-two"></div>
            <div class="ds-about-saffron-stem stem-three"></div>
        </div>
        <div class="ds-about-saffron-copy">
            <span class="ds-about-eyebrow">THE GOLDEN INSPIRATION</span>
            <h2 id="ds-about-saffron-title">The timeless story of <em>saffron.</em></h2>
            <p>Saffron has long been treasured across cultures for its distinctive colour, rarity and place in cherished traditions. At Dr. Saffron, it is the inspiration behind our brand story and our appreciation for the beauty of thoughtful self-care.</p>
            <p>We celebrate this golden botanical as a symbol of warmth, care and a more considered approach to everyday beauty.</p>
        </div>
    </section>

    <section class="ds-about-rituals" aria-labelledby="ds-about-rituals-title">
        <div class="ds-about-rituals-heading">
            <span class="ds-about-eyebrow">FIND YOUR DAILY RITUAL</span>
            <h2 id="ds-about-rituals-title">Everyday essentials, <em>thoughtfully chosen.</em></h2>
            <p>Explore the skincare categories at the heart of the Dr. Saffron collection.</p>
        </div>
        <div class="ds-about-category-links">
            <?php foreach ( $category_links as $category_label => $category_url ) : ?>
                <a href="<?php echo esc_url( $category_url ); ?>" class="ds-about-category-link">
                    <span><?php echo esc_html( $category_label ); ?></span>
                    <span class="ds-about-category-arrow" aria-hidden="true">↗</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="ds-about-cta" aria-labelledby="ds-about-cta-title">
        <span class="ds-about-eyebrow">MAKE SPACE FOR YOURSELF</span>
        <h2 id="ds-about-cta-title">Make every day a ritual of <em>radiance.</em></h2>
        <p>Discover the Dr. Saffron approach to everyday skincare.</p>
        <a class="ds-about-button ds-about-button-light" href="<?php echo esc_url( $shop_url ); ?>">Shop Dr. Saffron <span aria-hidden="true">→</span></a>
    </section>
</main>
<style>
    /* Dr. Saffron About page â€” premium editorial layout */
.ds-about-page {
    --ds-about-violet: #6D28D9;
    --ds-about-violet-hover: #5B21B6;
    --ds-about-plum: #2E1065;
    --ds-about-orchid: #E9D5FF;
    --ds-about-lavender: #C084FC;
    --ds-about-bg: #FAF7FF;
    --ds-about-text: #342344;
    --ds-about-muted: #78658C;
    --ds-about-border: #E9DDF5;
    color: var(--ds-about-text);
    background: #fff;
    font-family: Manrope, Arial, sans-serif;
    overflow: hidden;
}
.ds-about-page * { box-sizing: border-box; }
.ds-about-page a { text-decoration: none; }
.ds-about-breadcrumb { max-width: 1320px; margin: 0 auto; padding: 18px 28px 0; display: flex; gap: 10px; align-items: center; color: var(--ds-about-muted); font-size: 12px; }
.ds-about-breadcrumb a { color: var(--ds-about-muted); }
.ds-about-breadcrumb a:hover { color: var(--ds-about-violet); }
.ds-about-hero { max-width: 1320px; min-height: 570px; margin: 0 auto; padding: 76px 28px 84px; display: grid; grid-template-columns: 1.05fr .95fr; align-items: center; gap: 70px; }
.ds-about-hero-copy { max-width: 620px; }
.ds-about-eyebrow, .ds-about-section-label { display: block; margin: 0 0 20px; color: var(--ds-about-violet); font-size: 11px; font-weight: 800; letter-spacing: 2.1px; line-height: 1.5; text-transform: uppercase; }
.ds-about-hero h1, .ds-about-story h2, .ds-about-philosophy h2, .ds-about-saffron h2, .ds-about-rituals h2, .ds-about-cta h2 { margin: 0; color: var(--ds-about-plum); font-family: "DM Serif Display", Georgia, serif; font-weight: 400; letter-spacing: -.8px; }
.ds-about-hero h1 { max-width: 650px; font-size: clamp(44px, 5.2vw, 72px); line-height: 1.05; }
.ds-about-hero h1 em, .ds-about-story h2 em, .ds-about-philosophy h2 em, .ds-about-saffron h2 em, .ds-about-rituals h2 em, .ds-about-cta h2 em { color: var(--ds-about-violet); font-weight: 400; }
.ds-about-hero-lead { margin: 25px 0 9px; color: var(--ds-about-text); font-size: 18px; font-weight: 600; line-height: 1.65; }
.ds-about-hero-text { max-width: 520px; margin: 0 0 30px; color: var(--ds-about-muted); font-size: 15px; line-height: 1.9; }
.ds-about-button { display: inline-flex; align-items: center; justify-content: center; gap: 22px; min-height: 50px; padding: 0 23px; border: 1px solid var(--ds-about-violet); border-radius: 7px; background: var(--ds-about-violet); color: #fff !important; font-size: 13px; font-weight: 800; transition: background .2s ease, border-color .2s ease, transform .2s ease; }
.ds-about-button:hover { transform: translateY(-2px); border-color: var(--ds-about-violet-hover); background: var(--ds-about-violet-hover); }
.ds-about-button span { font-size: 18px; line-height: 1; }
.ds-about-hero-art { position: relative; display: flex; min-height: 420px; align-items: center; justify-content: center; overflow: hidden; border-radius: 48% 48% 8px 8px; background: radial-gradient(circle at 50% 42%, #fff 0 18%, #F0E1FF 19% 42%, #E4C9FA 43% 65%, #DAB6F2 66% 100%); }
.ds-about-art-orbit { position: absolute; width: 72%; aspect-ratio: 1; border: 1px solid rgba(109,40,217,.25); border-radius: 50%; }
.ds-about-art-orbit-one { transform: rotate(28deg) scaleX(.72); }
.ds-about-art-orbit-two { transform: rotate(-28deg) scaleX(.72); }
.ds-about-art-saffron { position: relative; z-index: 2; display: flex; align-items: flex-end; gap: 9px; height: 210px; transform: rotate(-9deg); }
.ds-about-art-saffron span { display: block; width: 13px; border-radius: 100% 0 100% 0; background: linear-gradient(160deg, #F4B845, #D97706 75%); box-shadow: 0 8px 18px rgba(112,55,12,.12); transform-origin: bottom center; }
.ds-about-art-saffron span:nth-child(1) { height: 105px; transform: rotate(-34deg); }
.ds-about-art-saffron span:nth-child(2) { height: 160px; transform: rotate(-17deg); }
.ds-about-art-saffron span:nth-child(3) { height: 205px; transform: rotate(2deg); }
.ds-about-art-saffron span:nth-child(4) { height: 150px; transform: rotate(18deg); }
.ds-about-art-saffron span:nth-child(5) { height: 95px; transform: rotate(35deg); }
.ds-about-art-caption { position: absolute; right: 28px; bottom: 26px; color: var(--ds-about-plum); font-size: 9px; font-weight: 800; letter-spacing: 2px; }
.ds-about-art-mark { position: absolute; top: 14px; left: 22px; color: rgba(46,16,101,.09); font-family: "DM Serif Display", Georgia, serif; font-size: 170px; line-height: 1; }
.ds-about-story { padding: 100px 28px; background: var(--ds-about-bg); }
.ds-about-story-grid { max-width: 1180px; margin: 0 auto; display: grid; grid-template-columns: .9fr 1.1fr; gap: 100px; align-items: start; }
.ds-about-story .ds-about-section-label { max-width: 1180px; margin: 0 auto 24px; }
.ds-about-story h2, .ds-about-philosophy h2, .ds-about-saffron h2, .ds-about-rituals h2 { font-size: clamp(36px, 4vw, 52px); line-height: 1.12; }
.ds-about-story-copy p, .ds-about-saffron-copy p { margin: 0 0 18px; color: var(--ds-about-muted); font-size: 15px; line-height: 1.95; }
.ds-about-philosophy { max-width: 1320px; margin: 0 auto; padding: 105px 28px; display: grid; grid-template-columns: .8fr 1.2fr; gap: 90px; }
.ds-about-philosophy-heading p, .ds-about-rituals-heading p { max-width: 420px; margin: 20px 0 0; color: var(--ds-about-muted); font-size: 14px; line-height: 1.85; }
.ds-about-values { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 0 35px; }
.ds-about-value { min-height: 175px; padding: 8px 0 28px; border-bottom: 1px solid var(--ds-about-border); }
.ds-about-value:nth-last-child(-n+2) { border-bottom: 0; padding-top: 28px; }
.ds-about-value-number { color: var(--ds-about-lavender); font-size: 11px; font-weight: 800; letter-spacing: 1.5px; }
.ds-about-value h3 { margin: 16px 0 9px; color: var(--ds-about-plum); font-size: 17px; font-weight: 800; }
.ds-about-value p { max-width: 310px; margin: 0; color: var(--ds-about-muted); font-size: 13px; line-height: 1.8; }
.ds-about-saffron { display: grid; grid-template-columns: 1fr 1fr; min-height: 490px; background: var(--ds-about-bg); }
.ds-about-saffron-art { position: relative; display: flex; min-height: 490px; align-items: center; justify-content: center; overflow: hidden; background: radial-gradient(circle at 50% 50%, #fff 0 12%, #F1E2FF 13% 45%, #E4CBF7 46% 100%); }
.ds-about-saffron-disc { width: min(55%, 300px); aspect-ratio: 1; border: 1px solid rgba(109,40,217,.25); border-radius: 50%; box-shadow: 0 0 0 28px rgba(255,255,255,.22), 0 0 0 58px rgba(255,255,255,.15); }
.ds-about-saffron-stem { position: absolute; width: 10px; height: 180px; border-radius: 100% 0 100% 0; background: linear-gradient(#F6C65B, #C87516); transform-origin: bottom center; }
.ds-about-saffron-stem.stem-one { transform: translate(-35px, -10px) rotate(-27deg); }
.ds-about-saffron-stem.stem-two { height: 220px; transform: translate(0, -20px) rotate(0); }
.ds-about-saffron-stem.stem-three { transform: translate(35px, -10px) rotate(27deg); }
.ds-about-saffron-copy { max-width: 620px; align-self: center; padding: 75px clamp(35px, 7vw, 110px); }
.ds-about-saffron-copy .ds-about-eyebrow { margin-bottom: 18px; }
.ds-about-saffron-copy h2 { margin-bottom: 24px; }
.ds-about-rituals { max-width: 1320px; margin: 0 auto; padding: 105px 28px; }
.ds-about-rituals-heading { max-width: 680px; margin-bottom: 38px; }
.ds-about-category-links { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); border-top: 1px solid var(--ds-about-border); }
.ds-about-category-link { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 25px 20px 25px 0; border-bottom: 1px solid var(--ds-about-border); color: var(--ds-about-plum); font-family: "DM Serif Display", Georgia, serif; font-size: 25px; }
.ds-about-category-link + .ds-about-category-link { padding-left: 25px; border-left: 1px solid var(--ds-about-border); }
.ds-about-category-arrow { color: var(--ds-about-violet); font-family: Manrope, Arial, sans-serif; font-size: 20px; transition: transform .2s ease; }
.ds-about-category-link:hover .ds-about-category-arrow { transform: translate(3px,-3px); }
.ds-about-cta { margin: 0; padding: 88px 28px 96px; background: var(--ds-about-plum); text-align: center; }
.ds-about-cta .ds-about-eyebrow { color: var(--ds-about-lavender); }
.ds-about-cta h2 { max-width: 760px; margin: 0 auto; color: #fff; font-size: clamp(38px, 4.5vw, 58px); line-height: 1.12; }
.ds-about-cta h2 em { color: #D8B7FF; }
.ds-about-cta p { margin: 19px 0 27px; color: rgba(255,255,255,.75); font-size: 14px; }
.ds-about-button-light { border-color: #fff; background: #fff; color: var(--ds-about-plum) !important; }
.ds-about-button-light:hover { border-color: var(--ds-about-orchid); background: var(--ds-about-orchid); color: var(--ds-about-plum) !important; }
@media (max-width: 900px) {
    .ds-about-hero { min-height: 0; grid-template-columns: 1fr 1fr; gap: 35px; padding-top: 60px; padding-bottom: 65px; }
    .ds-about-hero-art { min-height: 350px; }
    .ds-about-story-grid { gap: 45px; }
    .ds-about-philosophy { gap: 45px; }
    .ds-about-saffron-copy { padding: 55px 40px; }
}
@media (max-width: 640px) {
    .ds-about-breadcrumb { padding: 14px 17px 0; }
    .ds-about-hero { display: flex; flex-direction: column; align-items: stretch; gap: 38px; padding: 48px 20px 58px; }
    .ds-about-hero h1 { font-size: clamp(42px, 11vw, 58px); }
    .ds-about-hero-lead { font-size: 16px; }
    .ds-about-hero-text { font-size: 14px; }
    .ds-about-hero-art { min-height: 310px; border-radius: 46% 46% 8px 8px; }
    .ds-about-art-saffron { transform: scale(.82) rotate(-9deg); }
    .ds-about-art-mark { font-size: 125px; }
    .ds-about-story { padding: 68px 20px; }
    .ds-about-story-grid { grid-template-columns: 1fr; gap: 24px; }
    .ds-about-story h2, .ds-about-philosophy h2, .ds-about-saffron h2, .ds-about-rituals h2 { font-size: 39px; }
    .ds-about-story-copy p, .ds-about-saffron-copy p { font-size: 14px; }
    .ds-about-philosophy { padding: 70px 20px; grid-template-columns: 1fr; gap: 38px; }
    .ds-about-values { gap: 0 18px; }
    .ds-about-value { min-height: 170px; padding-bottom: 20px; }
    .ds-about-value:nth-last-child(-n+2) { padding-top: 22px; }
    .ds-about-value h3 { font-size: 14px; }
    .ds-about-value p { font-size: 12px; }
    .ds-about-saffron { grid-template-columns: 1fr; }
    .ds-about-saffron-art { min-height: 300px; }
    .ds-about-saffron-copy { padding: 55px 20px 65px; }
    .ds-about-rituals { padding: 70px 20px; }
    .ds-about-category-links { grid-template-columns: 1fr; }
    .ds-about-category-link { padding: 20px 0; font-size: 23px; }
    .ds-about-category-link + .ds-about-category-link { padding-left: 0; border-left: 0; }
    .ds-about-cta { padding: 68px 20px 75px; }
}
@media (prefers-reduced-motion: reduce) {
    .ds-about-page *, .ds-about-page *::before, .ds-about-page *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; }
}
</style>

<?php get_footer(); ?>
