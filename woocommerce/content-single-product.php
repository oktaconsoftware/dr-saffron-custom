<?php
/**
 * Dr. Saffron — premium WooCommerce single-product layout.
 *
 * Install at: wp-content/themes/drsaffron-custom/woocommerce/content-single-product.php
 * Uses WooCommerce native hooks for the gallery, title, rating, price,
 * variations, quantity, Add to Cart, product tabs, upsells and related products.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product instanceof WC_Product ) {
    $product = wc_get_product( get_the_ID() );
}

if ( ! $product ) {
    return;
}

/**
 * Hook: woocommerce_before_single_product.
 * @hooked wc_print_notices - 10
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
    echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    return;
}

$product_id = $product->get_id();
$terms      = get_the_terms( $product_id, 'product_cat' );
$category   = '';

if ( $terms && ! is_wp_error( $terms ) ) {
    // Prefer the first non-default category label for the small product eyebrow.
    foreach ( $terms as $term ) {
        if ( 'uncategorized' !== strtolower( $term->slug ) ) {
            $category = $term->name;
            break;
        }
    }
}
?>

<style id="dr-saffron-single-product-styles">
    .ds-single-product {
        --ds-sp-purple: #6D28D9;
        --ds-sp-purple-dark: #5B21B6;
        --ds-sp-plum: #2E1065;
        --ds-sp-lavender: #F7F1FD;
        --ds-sp-line: #E9DDF5;
        --ds-sp-text: #342344;
        --ds-sp-muted: #78658C;
        color: var(--ds-sp-text);
        font-family: Manrope, "Avenir Next", Avenir, sans-serif;
        -webkit-font-smoothing: antialiased;
    }

    .ds-single-product *,
    .ds-single-product *::before,
    .ds-single-product *::after { box-sizing: border-box; }

    .ds-sp-main {
        display: grid;
        grid-template-columns: minmax(0, 1.04fr) minmax(360px, .96fr);
        align-items: start;
        gap: clamp(34px, 5vw, 76px);
        width: min(100% - 64px, 1280px);
        margin: 0 auto;
        padding: clamp(28px, 4vw, 54px) 0 clamp(58px, 7vw, 92px);
    }

    .ds-sp-gallery {
        position: relative;
        min-width: 0;
        padding: clamp(12px, 2vw, 24px);
        border: 1px solid rgba(233, 221, 245, .8);
        border-radius: 26px;
        background: linear-gradient(145deg, #FBF8FF 0%, #F4EBFC 100%);
    }

    .ds-sp-gallery .woocommerce-product-gallery {
        float: none !important;
        width: 100% !important;
        max-width: 100%;
        margin: 0 !important;
    }

    .ds-sp-gallery .woocommerce-product-gallery__wrapper { margin: 0; }
    .ds-sp-gallery .woocommerce-product-gallery__image { overflow: hidden; border-radius: 18px; }
    .ds-sp-gallery .woocommerce-product-gallery__image a,
    .ds-sp-gallery .woocommerce-product-gallery__image img {
        display: block;
        width: 100%;
    }
    .ds-sp-gallery .woocommerce-product-gallery__image img {
        height: auto;
        max-height: 760px;
        margin: 0;
        object-fit: contain;
        mix-blend-mode: multiply;
    }
    .ds-sp-gallery .flex-control-thumbs {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 10px;
        margin: 14px 0 0 !important;
        padding: 0 !important;
    }
    .ds-sp-gallery .flex-control-thumbs li {
        float: none !important;
        width: auto !important;
        margin: 0 !important;
        padding: 5px;
        overflow: hidden;
        border: 1px solid var(--ds-sp-line);
        border-radius: 12px;
        background: #fff;
        cursor: pointer;
        transition: border-color .2s ease, transform .2s ease;
    }
    .ds-sp-gallery .flex-control-thumbs li:hover { transform: translateY(-2px); border-color: var(--ds-sp-purple); }
    .ds-sp-gallery .flex-control-thumbs img { width: 100%; height: auto; border-radius: 7px; opacity: .72; }
    .ds-sp-gallery .flex-control-thumbs img.flex-active { opacity: 1; }
    .ds-sp-gallery .onsale {
        top: 20px !important;
        left: 20px !important;
        min-width: auto !important;
        min-height: auto !important;
        margin: 0 !important;
        padding: 9px 14px !important;
        border: 0 !important;
        border-radius: 999px !important;
        background: var(--ds-sp-plum) !important;
        color: #fff !important;
        font: 800 10px/1 Manrope, sans-serif !important;
        letter-spacing: .1em;
        text-transform: uppercase;
    }

    .ds-sp-summary {
        position: sticky;
        top: 112px;
        min-width: 0;
        padding: 5px 0 0;
    }
    .ds-sp-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 13px;
        color: var(--ds-sp-purple);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .18em;
        line-height: 1.4;
        text-transform: uppercase;
    }
    .ds-sp-eyebrow::before { width: 22px; height: 1px; background: currentColor; content: ""; }

    .ds-sp-summary .product_title {
        margin: 0 0 13px !important;
        color: var(--ds-sp-plum) !important;
        font-family: "DM Serif Display", Georgia, serif !important;
        font-size: clamp(34px, 3.4vw, 49px) !important;
        font-weight: 400 !important;
        letter-spacing: -.035em !important;
        line-height: 1.08 !important;
    }
    .ds-sp-summary .woocommerce-product-rating {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 17px !important;
    }
    .ds-sp-summary .star-rating { float: none !important; margin: 0 !important; color: #9B62D0; font-size: 12px; }
    .ds-sp-summary .woocommerce-review-link { color: var(--ds-sp-muted); font-size: 11px; text-decoration: none; }
    .ds-sp-summary .woocommerce-review-link:hover { color: var(--ds-sp-purple); }

    .ds-sp-summary p.price,
    .ds-sp-summary span.price {
        display: flex;
        align-items: baseline;
        flex-wrap: wrap;
        gap: 8px;
        margin: 0 0 17px !important;
        color: var(--ds-sp-plum) !important;
        font-size: 25px !important;
        font-weight: 800 !important;
        line-height: 1.25;
    }
    .ds-sp-summary .price del { color: #A99CB5 !important; font-size: 16px; font-weight: 500; opacity: .85; }
    .ds-sp-summary .price ins { color: var(--ds-sp-purple) !important; text-decoration: none; }
    .ds-sp-summary .woocommerce-Price-currencySymbol { font-size: .82em; }

    .ds-sp-summary .woocommerce-product-details__short-description {
        margin: 0 0 23px;
        padding: 18px 0 20px;
        border-top: 1px solid var(--ds-sp-line);
        border-bottom: 1px solid var(--ds-sp-line);
        color: var(--ds-sp-muted);
        font-size: 13px;
        line-height: 1.85;
    }
    .ds-sp-summary .woocommerce-product-details__short-description p { margin: 0 0 9px; }
    .ds-sp-summary .woocommerce-product-details__short-description p:last-child { margin-bottom: 0; }

    .ds-sp-summary .cart { margin: 22px 0 17px !important; }
    .ds-sp-summary .cart .quantity { margin: 0 11px 10px 0 !important; }
    .ds-sp-summary .quantity .qty {
        width: 76px !important;
        min-height: 52px;
        padding: 0 10px;
        border: 1px solid var(--ds-sp-line) !important;
        border-radius: 12px !important;
        background: #fff !important;
        color: var(--ds-sp-text) !important;
        font: 700 14px Manrope, sans-serif !important;
    }
    .ds-sp-summary .single_add_to_cart_button,
    .ds-sp-summary .cart .button {
        min-height: 54px !important;
        padding: 0 28px !important;
        border: 1px solid var(--ds-sp-purple) !important;
        border-radius: 999px !important;
        background: var(--ds-sp-purple) !important;
        color: #fff !important;
        box-shadow: 0 9px 24px rgba(109, 40, 217, .16) !important;
        font: 800 11px/1 Manrope, sans-serif !important;
        letter-spacing: .12em;
        text-transform: uppercase;
        transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
    }
    .ds-sp-summary .single_add_to_cart_button:hover,
    .ds-sp-summary .cart .button:hover {
        transform: translateY(-2px);
        border-color: var(--ds-sp-purple-dark) !important;
        background: var(--ds-sp-purple-dark) !important;
        box-shadow: 0 13px 28px rgba(109, 40, 217, .22) !important;
    }
    .ds-sp-summary .single_add_to_cart_button.disabled,
    .ds-sp-summary .single_add_to_cart_button:disabled { opacity: .55 !important; cursor: not-allowed; }
    .ds-sp-summary form.variations_form { margin-top: 20px; }
    .ds-sp-summary table.variations { margin: 0 0 14px !important; border: 0 !important; }
    .ds-sp-summary table.variations th,
    .ds-sp-summary table.variations td { display: block; padding: 5px 0 !important; border: 0 !important; text-align: left; }
    .ds-sp-summary table.variations label { color: var(--ds-sp-text); font-size: 11px; font-weight: 800; }
    .ds-sp-summary table.variations select {
        width: 100%;
        min-height: 46px;
        padding: 0 14px;
        border: 1px solid var(--ds-sp-line);
        border-radius: 10px;
        background: #fff;
        color: var(--ds-sp-text);
        font: 600 12px Manrope, sans-serif;
    }
    .ds-sp-summary .reset_variations { margin-left: 10px; color: var(--ds-sp-purple); font-size: 11px; }
    .ds-sp-summary .woocommerce-variation-price { margin: 10px 0; }
    .ds-sp-summary .woocommerce-variation-add-to-cart { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
    .ds-sp-summary .woocommerce-variation-add-to-cart .quantity { margin: 0 !important; }
    .ds-sp-summary .woocommerce-variation-add-to-cart .single_add_to_cart_button { flex: 1 1 220px; }

    .ds-sp-assurance {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin: 22px 0 20px;
        padding: 16px 0;
        border-top: 1px solid var(--ds-sp-line);
        border-bottom: 1px solid var(--ds-sp-line);
    }
    .ds-sp-assurance-item { display: flex; align-items: center; gap: 8px; min-width: 0; color: var(--ds-sp-muted); font-size: 10px; font-weight: 700; line-height: 1.45; }
    .ds-sp-assurance-item svg { flex: 0 0 18px; width: 18px; height: 18px; color: var(--ds-sp-purple); }
    .ds-sp-summary .product_meta {
        display: grid;
        gap: 7px;
        margin-top: 16px;
        color: var(--ds-sp-muted);
        font-size: 11px;
    }
    .ds-sp-summary .product_meta a { color: var(--ds-sp-purple); text-decoration: none; }

    .ds-sp-after {
        width: min(100% - 64px, 1280px);
        margin: 0 auto;
        padding: 0 0 clamp(60px, 7vw, 94px);
    }
    .ds-sp-after .woocommerce-tabs { margin: 0 0 60px !important; padding: 30px 0 0; border-top: 1px solid var(--ds-sp-line); }
    .ds-sp-after .woocommerce-tabs ul.tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 0 0 28px !important;
        padding: 0 !important;
        border: 0 !important;
        background: transparent !important;
    }
    .ds-sp-after .woocommerce-tabs ul.tabs::before,
    .ds-sp-after .woocommerce-tabs ul.tabs li::before,
    .ds-sp-after .woocommerce-tabs ul.tabs li::after { display: none !important; content: none !important; }
    .ds-sp-after .woocommerce-tabs ul.tabs li {
        margin: 0 !important;
        padding: 0 !important;
        border: 1px solid var(--ds-sp-line) !important;
        border-radius: 999px !important;
        background: #fff !important;
    }
    .ds-sp-after .woocommerce-tabs ul.tabs li a {
        display: block;
        padding: 12px 18px !important;
        color: var(--ds-sp-muted) !important;
        font: 800 10px Manrope, sans-serif !important;
        letter-spacing: .08em;
        text-transform: uppercase;
    }
    .ds-sp-after .woocommerce-tabs ul.tabs li.active { border-color: var(--ds-sp-purple) !important; background: var(--ds-sp-lavender) !important; }
    .ds-sp-after .woocommerce-tabs ul.tabs li.active a { color: var(--ds-sp-purple) !important; }
    .ds-sp-after .woocommerce-Tabs-panel { color: var(--ds-sp-muted); font-size: 13px; line-height: 1.9; }
    .ds-sp-after .woocommerce-Tabs-panel h2 { margin: 0 0 14px; color: var(--ds-sp-plum); font: 400 27px/1.2 "DM Serif Display", Georgia, serif; }
    .ds-sp-after .related > h2,
    .ds-sp-after .up-sells > h2 { margin: 0 0 25px; color: var(--ds-sp-plum); font: 400 clamp(28px, 3vw, 38px)/1.15 "DM Serif Display", Georgia, serif; }
    .ds-sp-after ul.products { display: grid !important; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 25px; margin: 0 !important; padding: 0 !important; }
    .ds-sp-after ul.products::before,
    .ds-sp-after ul.products::after { display: none !important; content: none !important; }
    .ds-sp-after ul.products li.product { float: none !important; width: auto !important; margin: 0 !important; }

    .ds-single-product a:focus-visible,
    .ds-single-product button:focus-visible,
    .ds-single-product input:focus-visible,
    .ds-single-product select:focus-visible { outline: 3px solid rgba(109, 40, 217, .25); outline-offset: 3px; }

    @media (max-width: 900px) {
        .ds-sp-main { grid-template-columns: minmax(0, 1fr) minmax(0, .95fr); gap: 26px; width: min(100% - 40px, 760px); }
        .ds-sp-summary { top: 95px; }
        .ds-sp-summary .product_title { font-size: clamp(30px, 4vw, 39px) !important; }
        .ds-sp-gallery { padding: 12px; border-radius: 20px; }
        .ds-sp-assurance { grid-template-columns: 1fr; gap: 9px; }
        .ds-sp-after { width: min(100% - 40px, 760px); }
        .ds-sp-after ul.products { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .ds-sp-main { display: flex; flex-direction: column; gap: 26px; width: calc(100% - 30px); padding: 22px 0 54px; }
        .ds-sp-gallery { width: 100%; padding: 10px; border-radius: 17px; }
        .ds-sp-gallery .woocommerce-product-gallery__image { border-radius: 12px; }
        .ds-sp-gallery .flex-control-thumbs { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 7px; margin-top: 9px !important; }
        .ds-sp-gallery .onsale { top: 15px !important; left: 15px !important; padding: 7px 10px !important; font-size: 8px !important; }
        .ds-sp-summary { position: static; width: 100%; padding: 0 2px; }
        .ds-sp-summary .product_title { margin-bottom: 9px !important; font-size: clamp(32px, 9vw, 42px) !important; }
        .ds-sp-summary .woocommerce-product-rating { margin-bottom: 12px !important; }
        .ds-sp-summary p.price,
        .ds-sp-summary span.price { font-size: 23px !important; }
        .ds-sp-summary .woocommerce-product-details__short-description { padding: 15px 0; font-size: 12px; }
        .ds-sp-summary .cart { display: flex; flex-wrap: wrap; gap: 9px; }
        .ds-sp-summary .cart .quantity { margin: 0 !important; }
        .ds-sp-summary .single_add_to_cart_button,
        .ds-sp-summary .cart .button { flex: 1 1 190px; min-height: 52px !important; padding: 0 17px !important; }
        .ds-sp-assurance { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 7px; margin: 18px 0; padding: 13px 0; }
        .ds-sp-assurance-item { flex-direction: column; align-items: flex-start; gap: 5px; font-size: 9px; }
        .ds-sp-after { width: calc(100% - 30px); padding-bottom: 58px; }
        .ds-sp-after .woocommerce-tabs { padding-top: 22px; margin-bottom: 42px !important; }
        .ds-sp-after .woocommerce-tabs ul.tabs { gap: 6px; }
        .ds-sp-after .woocommerce-tabs ul.tabs li a { padding: 10px 12px !important; font-size: 9px !important; }
        .ds-sp-after ul.products { gap: 16px 12px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .ds-single-product *, .ds-single-product *::before, .ds-single-product *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
</style>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'ds-single-product', $product ); ?>>
    <div class="ds-sp-main">
        <section class="ds-sp-gallery" aria-label="Product images">
            <?php
            /** Hook: woocommerce_before_single_product_summary.
             * @hooked woocommerce_show_product_sale_flash - 10
             * @hooked woocommerce_show_product_images - 20
             */
            do_action( 'woocommerce_before_single_product_summary' );
            ?>
        </section>

        <section class="ds-sp-summary summary entry-summary" aria-label="Product details">
            <p class="ds-sp-eyebrow">
                <?php echo esc_html( $category ? $category : __( 'Dr. Saffron Skincare', 'drsaffron-custom' ) ); ?>
            </p>
            <?php
            /** Hook: woocommerce_single_product_summary.
             * Keep native WooCommerce callbacks so variable products, stock,
             * GoKwik/checkout integrations and Add to Cart behavior continue working.
             */
            do_action( 'woocommerce_single_product_summary' );
            ?>

            <div class="ds-sp-assurance" aria-label="Shopping information">
                <div class="ds-sp-assurance-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 19 6v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                    <span><?php esc_html_e( 'Secure checkout', 'drsaffron-custom' ); ?></span>
                </div>
                <div class="ds-sp-assurance-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h11v11H3zM14 10h4l3 3v5h-7z"/><circle cx="7.5" cy="18" r="1.8"/><circle cx="17.5" cy="18" r="1.8"/></svg>
                    <span><?php esc_html_e( 'Delivery details at checkout', 'drsaffron-custom' ); ?></span>
                </div>
                <div class="ds-sp-assurance-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 7v5h-5"/><path d="M4 17v-5h5"/><path d="M5.6 9A7 7 0 0 1 18 6l2 6M4 12l2 6a7 7 0 0 0 12.4-3"/></svg>
                    <span><?php esc_html_e( 'Product support', 'drsaffron-custom' ); ?></span>
                </div>
            </div>
        </section>
    </div>

    <div class="ds-sp-after">
        <?php
        /** Hook: woocommerce_after_single_product_summary.
         * @hooked woocommerce_output_product_data_tabs - 10
         * @hooked woocommerce_upsell_display - 15
         * @hooked woocommerce_output_related_products - 20
         */
        do_action( 'woocommerce_after_single_product_summary' );
        ?>
    </div>
</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
