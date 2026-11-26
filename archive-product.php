<?php
/**
 * Dr. Saffron - Full-width shop archive.
 * Place this file in the active theme root.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

// Enqueue the shop stylesheet before the theme prints wp_head().
$ds_shop_css_relative = 'assets/css/shop.css';
$ds_shop_css_path     = get_theme_file_path( $ds_shop_css_relative );
$ds_shop_css_uri      = get_theme_file_uri( $ds_shop_css_relative );

if ( file_exists( $ds_shop_css_path ) ) {
    wp_enqueue_style(
        'dr-saffron-shop-archive',
        $ds_shop_css_uri,
        array(),
        (string) filemtime( $ds_shop_css_path )
    );
}

$ds_banner_relative = 'assets/images/promo-banner.png';
$ds_banner_path     = get_theme_file_path( $ds_banner_relative );
$ds_banner_uri      = get_theme_file_uri( $ds_banner_relative );

// Use the queried category URL for filters on category archives, otherwise Shop URL.
$ds_filter_action = wc_get_page_permalink( 'shop' );
if ( is_product_category() ) {
    $ds_current_term = get_queried_object();
    if ( $ds_current_term instanceof WP_Term ) {
        $ds_term_link = get_term_link( $ds_current_term );
        if ( ! is_wp_error( $ds_term_link ) ) {
            $ds_filter_action = $ds_term_link;
        }
    }
}

$ds_min_price = isset( $_GET['min_price'] ) ? wc_clean( wp_unslash( $_GET['min_price'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$ds_max_price = isset( $_GET['max_price'] ) ? wc_clean( wp_unslash( $_GET['max_price'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$ds_orderby   = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$ds_categories = get_terms(
    array(
        'taxonomy'   => 'product_cat',
        'parent'     => 0,
        'hide_empty' => true,
        'orderby'    => 'menu_order',
        'order'      => 'ASC',
    )
);

if ( is_wp_error( $ds_categories ) ) {
    $ds_categories = array();
}

get_header( 'shop' );

do_action( 'woocommerce_before_main_content' );
?>

<main class="ds-shop-archive">

    <?php if ( file_exists( $ds_banner_path ) ) : ?>
        <section class="ds-shop-hero" aria-label="Dr. Saffron skincare collection">
            <img
                class="ds-shop-hero__image"
                src="<?php echo esc_url( $ds_banner_uri ); ?>"
                alt="Dr. Saffron skincare collection"
                width="1920"
                height="1080"
                fetchpriority="high"
                decoding="async"
            >
        </section>
    <?php else : ?>
        <!-- Add promo-banner.png to assets/images/ in the active theme. -->
        <div class="ds-shop-banner-missing" role="status">
            Add <code>assets/images/promo-banner.png</code> to your active theme to display the Shop banner.
        </div>
    <?php endif; ?>

    <div class="ds-shop-content">

        <div class="ds-shop-toolbar">
            <details class="ds-shop-filter">
                <summary>
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M4 6h16M7 12h10m-7 6h4" />
                    </svg>
                    <span>Filter</span>
                </summary>

                <div class="ds-shop-filter__panel">
                    <div class="ds-shop-filter__heading">Filter products</div>

                    <?php if ( ! empty( $ds_categories ) ) : ?>
                        <div class="ds-shop-filter__group">
                            <span class="ds-shop-filter__label">Categories</span>
                            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">All products</a>
                            <?php foreach ( $ds_categories as $ds_category ) : ?>
                                <a href="<?php echo esc_url( get_term_link( $ds_category ) ); ?>">
                                    <?php echo esc_html( $ds_category->name ); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form class="ds-shop-price-filter" method="get" action="<?php echo esc_url( $ds_filter_action ); ?>">
                        <span class="ds-shop-filter__label">Price range (₹)</span>
                        <div class="ds-shop-price-filter__fields">
                            <label>
                                <span class="screen-reader-text">Minimum price</span>
                                <input type="number" min="0" step="1" name="min_price" placeholder="Min" value="<?php echo esc_attr( $ds_min_price ); ?>">
                            </label>
                            <span aria-hidden="true">–</span>
                            <label>
                                <span class="screen-reader-text">Maximum price</span>
                                <input type="number" min="0" step="1" name="max_price" placeholder="Max" value="<?php echo esc_attr( $ds_max_price ); ?>">
                            </label>
                        </div>
                        <?php if ( $ds_orderby ) : ?>
                            <input type="hidden" name="orderby" value="<?php echo esc_attr( $ds_orderby ); ?>">
                        <?php endif; ?>
                        <button type="submit">Apply filters</button>
                        <a class="ds-shop-filter__clear" href="<?php echo esc_url( $ds_filter_action ); ?>">Clear filters</a>
                    </form>
                </div>
            </details>

            <div class="ds-shop-toolbar__right">
                <div class="ds-shop-count">
                    <?php woocommerce_result_count(); ?>
                </div>
                <div class="ds-shop-sort">
                    <span class="ds-shop-sort__label">Sort by</span>
                    <?php woocommerce_catalog_ordering(); ?>
                </div>
            </div>
        </div>

        <section class="ds-shop-products" aria-label="Products">
            <?php if ( woocommerce_product_loop() ) : ?>

                <?php
                wc_set_loop_prop( 'columns', 4 );
                woocommerce_product_loop_start();
                ?>

                <?php if ( wc_get_loop_prop( 'total' ) ) : ?>
                    <?php while ( have_posts() ) : ?>
                        <?php
                        the_post();
                        do_action( 'woocommerce_shop_loop' );
                        wc_get_template_part( 'content', 'product' );
                        ?>
                    <?php endwhile; ?>
                <?php endif; ?>

                <?php woocommerce_product_loop_end(); ?>
                <?php do_action( 'woocommerce_after_shop_loop' ); ?>

            <?php else : ?>
                <?php do_action( 'woocommerce_no_products_found' ); ?>
            <?php endif; ?>
        </section>

    </div>
</main>

<style>
    /* ==========================================================
   DR. SAFFRON SHOP ARCHIVE
   Full-width campaign banner + minimal, image-first product grid
========================================================== */

.ds-shop-archive {
    --ds-violet: #6D28D9;
    --ds-violet-hover: #5B21B6;
    --ds-plum: #2E1065;
    --ds-orchid: #E9D5FF;
    --ds-text: #342344;
    --ds-muted: #78658C;
    --ds-line: #E9DDF5;
    width: 100%;
    max-width: none;
    margin: 0;
    padding: 0;
    background: #fff;
    color: var(--ds-text);
    font-family: Manrope, sans-serif;
}

/* Full-bleed campaign artwork. The source image is not cropped. */
.ds-shop-hero {
    display: block;
    width: 100vw;
    max-width: none;
    margin: 0 0 0 calc(50% - 50vw);
    padding: 0;
    overflow: hidden;
    line-height: 0;
    background: #FAF7FF;
}

.ds-shop-hero__image {
    display: block !important;
    width: 100% !important;
    max-width: none !important;
    height: auto !important;
    aspect-ratio: auto;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    object-fit: contain;
    box-shadow: none !important;
}

.ds-shop-banner-missing {
    max-width: 1320px;
    margin: 20px auto;
    padding: 12px 20px;
    color: #78658C;
    background: #FAF7FF;
    font-size: 13px;
}

/* Toolbar aligns exactly with product grid, not with the full-width hero. */
.ds-shop-content {
    width: min(100% - 48px, 1320px);
    max-width: 1320px;
    margin: 0 auto;
    padding: 18px 0 72px;
}

.ds-shop-toolbar {
    position: relative;
    z-index: 5;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    min-height: 54px;
    margin: 0 0 26px;
    padding: 0 0 14px;
    border-bottom: 1px solid #E7E2EA;
}

.ds-shop-toolbar__right {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 24px;
    min-width: 0;
}

.ds-shop-count,
.ds-shop-count .woocommerce-result-count {
    margin: 0;
    color: var(--ds-muted, #78658C);
    font-size: 12px;
    line-height: 1.4;
}

/* Filter control */
.ds-shop-filter {
    position: relative;
    flex: 0 0 auto;
}

.ds-shop-filter > summary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 38px;
    padding: 0 13px;
    border: 1px solid #D8D1DD;
    border-radius: 0;
    background: #fff;
    color: #342344;
    cursor: pointer;
    list-style: none;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}

.ds-shop-filter > summary::-webkit-details-marker { display: none; }
.ds-shop-filter > summary::marker { content: ""; }
.ds-shop-filter > summary:hover,
.ds-shop-filter[open] > summary {
    border-color: var(--ds-violet, #6D28D9);
    color: var(--ds-violet, #6D28D9);
}

.ds-shop-filter > summary svg {
    width: 15px;
    height: 15px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
    stroke-linecap: round;
}

.ds-shop-filter__panel {
    position: absolute;
    top: calc(100% + 10px);
    left: 0;
    z-index: 30;
    width: min(330px, calc(100vw - 36px));
    max-height: min(70vh, 540px);
    overflow: auto;
    padding: 22px;
    border: 1px solid var(--ds-line, #E9DDF5);
    background: #fff;
    box-shadow: 0 16px 45px rgba(46, 16, 101, .12);
}

.ds-shop-filter__heading {
    margin: 0 0 18px;
    color: #2E1065;
    font-family: "DM Serif Display", Georgia, serif;
    font-size: 23px;
}

.ds-shop-filter__group,
.ds-shop-price-filter {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 10px;
}

.ds-shop-filter__group { margin-bottom: 22px; }

.ds-shop-filter__label {
    display: block;
    margin-bottom: 2px;
    color: #342344;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .07em;
    text-transform: uppercase;
}

.ds-shop-filter__group a,
.ds-shop-filter__clear {
    color: #78658C;
    font-size: 13px;
    text-decoration: none;
}

.ds-shop-filter__group a:hover,
.ds-shop-filter__clear:hover {
    color: #6D28D9;
}

.ds-shop-price-filter {
    padding-top: 18px;
    border-top: 1px solid #EEE8F3;
}

.ds-shop-price-filter__fields {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    align-items: center;
    gap: 8px;
}

.ds-shop-price-filter__fields input {
    width: 100%;
    min-height: 40px;
    padding: 8px 10px;
    border: 1px solid #E9DDF5;
    border-radius: 0;
    background: #fff;
    color: #342344;
    font: inherit;
    font-size: 13px;
}

.ds-shop-price-filter button {
    min-height: 41px;
    padding: 0 16px;
    border: 0;
    border-radius: 0;
    background: #6D28D9;
    color: #fff;
    cursor: pointer;
    font: inherit;
    font-size: 12px;
    font-weight: 700;
}

.ds-shop-price-filter button:hover { background: #5B21B6; }

/* Sort control uses WooCommerce's native ordering form. */
.ds-shop-sort {
    display: flex;
    align-items: center;
    gap: 9px;
}

.ds-shop-sort__label {
    color: #78658C;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}

.ds-shop-sort .woocommerce-ordering { float: none; margin: 0; }
.ds-shop-sort .woocommerce-ordering select {
    min-height: 38px;
    max-width: 210px;
    padding: 0 30px 0 10px;
    border: 1px solid #D8D1DD;
    border-radius: 0;
    background: #fff;
    color: #342344;
    font-family: inherit;
    font-size: 11px;
}

/* Product grid: no card padding, borders, radius or shadows. */
.ds-shop-products,
.ds-shop-products .woocommerce {
    width: 100%;
    max-width: none;
    margin: 0;
    padding: 0;
}

.ds-shop-products ul.products {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    align-items: start;
    gap: 34px 24px;
    width: 100%;
    margin: 0 !important;
    padding: 0 !important;
    list-style: none;
}

.ds-shop-products ul.products::before,
.ds-shop-products ul.products::after {
    display: none !important;
    content: none !important;
}

.ds-shop-products ul.products li.product {
    position: relative;
    float: none !important;
    clear: none !important;
    width: auto !important;
    min-width: 0;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    outline: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
    text-align: left;
}

.ds-shop-products ul.products li.product:hover {
    transform: none !important;
    box-shadow: none !important;
}

.ds-shop-products ul.products li.product a.woocommerce-LoopProduct-link {
    display: block;
    margin: 0;
    padding: 0;
    color: inherit;
    text-decoration: none;
}

.ds-shop-products ul.products li.product a img {
    display: block !important;
    width: 100% !important;
    height: auto !important;
    aspect-ratio: 1 / 1;
    object-fit: contain !important;
    object-position: center;
    margin: 0 0 13px !important;
    padding: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
    transition: opacity .2s ease;
}

.ds-shop-products ul.products li.product:hover a img { opacity: .96; }

.ds-shop-products ul.products li.product .woocommerce-loop-product__title {
    margin: 0 0 7px !important;
    padding: 0 !important;
    color: #342344;
    font-family: Manrope, sans-serif;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.5;
}

.ds-shop-products ul.products li.product .price {
    display: block;
    margin: 0 0 9px !important;
    color: #2E1065;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.4;
}

.ds-shop-products ul.products li.product .price del {
    margin-right: 5px;
    color: #A99CB5;
    font-size: 12px;
    font-weight: 400;
}

.ds-shop-products ul.products li.product .price ins {
    color: #6D28D9;
    text-decoration: none;
}

.ds-shop-products ul.products li.product .star-rating {
    margin: 0 0 7px !important;
    font-size: 10px;
}

.ds-shop-products ul.products li.product .onsale {
    position: absolute;
    top: 9px;
    left: 9px;
    z-index: 2;
    min-width: 0;
    min-height: 0;
    margin: 0;
    padding: 5px 8px;
    border: 0;
    border-radius: 0;
    background: #6D28D9;
    color: #fff;
    font-size: 9px;
    font-weight: 800;
    line-height: 1.2;
}

/* Native WooCommerce add-to-cart links remain functional for Smart Cart. */
.ds-shop-products ul.products li.product .button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 34px;
    margin: 5px 0 0 !important;
    padding: 0 2px !important;
    border: 0 !important;
    border-bottom: 1px solid #6D28D9 !important;
    border-radius: 0 !important;
    background: transparent !important;
    color: #6D28D9 !important;
    box-shadow: none !important;
    font-family: Manrope, sans-serif;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
}

.ds-shop-products ul.products li.product .button:hover {
    background: transparent !important;
    color: #5B21B6 !important;
    border-color: #5B21B6 !important;
}

.ds-shop-products .woocommerce-pagination { margin: 48px 0 0; }
.ds-shop-products .woocommerce-pagination ul {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin: 0;
    padding: 0;
    border: 0;
}
.ds-shop-products .woocommerce-pagination ul li { border: 0; }
.ds-shop-products .woocommerce-pagination ul li a,
.ds-shop-products .woocommerce-pagination ul li span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 38px;
    min-height: 38px;
    padding: 0 10px;
    border: 1px solid #E9DDF5;
    border-radius: 0;
    background: #fff;
    color: #6D28D9;
}
.ds-shop-products .woocommerce-pagination ul li span.current,
.ds-shop-products .woocommerce-pagination ul li a:hover {
    border-color: #6D28D9;
    background: #6D28D9;
    color: #fff;
}

/* Tablet */
@media (max-width: 1024px) {
    .ds-shop-products ul.products { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 28px 18px; }
}

/* Mobile */
@media (max-width: 640px) {
    .ds-shop-content { width: calc(100% - 28px); padding: 13px 0 48px; }
    .ds-shop-toolbar { align-items: center; margin-bottom: 18px; padding-bottom: 12px; }
    .ds-shop-toolbar__right { gap: 10px; }
    .ds-shop-count { display: none; }
    .ds-shop-filter > summary { min-height: 35px; padding: 0 10px; }
    .ds-shop-sort { gap: 5px; }
    .ds-shop-sort__label { display: none; }
    .ds-shop-sort .woocommerce-ordering select { max-width: 165px; min-height: 35px; font-size: 10px; }
    .ds-shop-products ul.products { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px 12px; }
    .ds-shop-products ul.products li.product a img { margin-bottom: 9px !important; }
    .ds-shop-products ul.products li.product .woocommerce-loop-product__title { font-size: 12px; line-height: 1.45; }
    .ds-shop-products ul.products li.product .price { font-size: 12px; }
    .ds-shop-products ul.products li.product .price del { font-size: 10px; }
    .ds-shop-products ul.products li.product .onsale { top: 5px; left: 5px; padding: 4px 6px; font-size: 8px; }
    .ds-shop-products ul.products li.product .button { font-size: 10px; min-height: 30px; }
}

@media (prefers-reduced-motion: reduce) {
    .ds-shop-archive *,
    .ds-shop-archive *::before,
    .ds-shop-archive *::after { transition-duration: .01ms !important; animation-duration: .01ms !important; }
}
</style>

<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
