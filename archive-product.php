<?php
/**
 * Dr. Saffron — curated, responsive WooCommerce shop archive.
 * Place in the active theme root as archive-product.php.
 * Product data, sorting, pagination and Add to Cart remain WooCommerce-native.
 * All page CSS and JavaScript are inline by request.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

$ds_banner_relative = 'assets/images/shop-banner.png';
$ds_banner_path     = get_theme_file_path( $ds_banner_relative );
$ds_banner_uri      = get_theme_file_uri( $ds_banner_relative );

$ds_filter_action = wc_get_page_permalink( 'shop' );
$ds_current_term  = null;

if ( is_product_category() ) {
    $ds_queried_term = get_queried_object();
    if ( $ds_queried_term instanceof WP_Term ) {
        $ds_current_term = $ds_queried_term;
        $ds_term_link    = get_term_link( $ds_current_term );
        if ( ! is_wp_error( $ds_term_link ) ) {
            $ds_filter_action = $ds_term_link;
        }
    }
}

// WooCommerce natively applies these public query parameters to the main product query.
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
        'exclude'    => array( (int) get_option( 'default_product_cat', 0 ) ),
    )
);
if ( is_wp_error( $ds_categories ) ) {
    $ds_categories = array();
}

get_header( 'shop' );
do_action( 'woocommerce_before_main_content' );
?>

<style id="dr-saffron-shop-inline-css">
/* ================================================================
   DR. SAFFRON — THE FOUR-PIECE SKINCARE EDIT
   Premium editorial layout, built for a small curated catalogue.
   ================================================================ */
.ds-shop-archive {
    --ds-violet: #6D28D9;
    --ds-violet-hover: #5B21B6;
    --ds-plum: #2E1065;
    --ds-orchid: #E9D5FF;
    --ds-page: #FAF7FF;
    --ds-text: #342344;
    --ds-muted: #78658C;
    --ds-line: #E9DDF5;
    --ds-font-body: "Manrope", "Avenir Next", Avenir, sans-serif;
    --ds-font-display: "DM Serif Display", Georgia, serif;
    width: 100%;
    max-width: none;
    margin: 0;
    padding: 0;
    overflow-x: clip;
    background: #fff;
    color: var(--ds-text);
    font-family: var(--ds-font-body);
    font-size: 15px;
    line-height: 1.55;
    -webkit-font-smoothing: antialiased;
    text-rendering: optimizeLegibility;
}
.ds-shop-archive *,
.ds-shop-archive *::before,
.ds-shop-archive *::after { box-sizing: border-box; }

/*
 * Full-bleed campaign banner.
 * Render the supplied 900x345 shop-banner.png edge-to-edge at its native ratio.
 * No max-width, blurred side-fill, fixed height or object-fit crop is applied.
 */
.ds-shop-hero {
    position: relative;
    display: block;
    left: 50%;
    width: 100vw;
    max-width: none;
    height: auto;
    min-height: 0;
    margin: 0 0 clamp(22px, 3vw, 38px) -50vw;
    padding: 0;
    overflow: visible;
    background: transparent;
    line-height: 0;
}
.ds-shop-hero__image {
    position: relative;
    display: block !important;
    width: 100% !important;
    max-width: none !important;
    height: auto !important;
    max-height: none !important;
    aspect-ratio: auto !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    object-fit: unset !important;
    object-position: center;
    box-shadow: none !important;
}
.ds-shop-banner-missing {
    width: min(100% - 36px, 1360px);
    margin: 18px auto 28px;
    padding: 13px 16px;
    background: var(--ds-page);
    color: var(--ds-muted);
    font-size: 12px;
}

/* Content width stays generous without making the four products feel crowded. */
.ds-shop-content {
    width: min(100% - clamp(32px, 7vw, 112px), 1240px);
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 0 clamp(64px, 8vw, 112px);
}
.ds-shop-heading-row {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 24px;
    margin: 0 0 22px;
}
.ds-shop-heading-copy { min-width: 0; }
.ds-shop-eyebrow {
    display: block;
    margin: 0 0 7px;
    color: var(--ds-violet);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .2em;
    line-height: 1.4;
    text-transform: uppercase;
}
.ds-shop-title {
    margin: 0;
    color: var(--ds-plum);
    font-family: var(--ds-font-display);
    font-size: clamp(32px, 4.2vw, 54px);
    font-weight: 400;
    letter-spacing: -.025em;
    line-height: 1.05;
}
.ds-shop-subtitle {
    max-width: 520px;
    margin: 11px 0 0;
    color: var(--ds-muted);
    font-size: clamp(12px, 1vw, 14px);
    line-height: 1.75;
}
.ds-shop-collection-count {
    flex: 0 0 auto;
    padding-bottom: 4px;
    color: var(--ds-muted);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    white-space: nowrap;
}

/* Category navigation: simple editorial links, not heavy pills. */
.ds-shop-category-nav {
    display: flex;
    align-items: center;
    gap: clamp(18px, 2.5vw, 34px);
    width: 100%;
    margin: 0 0 24px;
    padding: 0 0 17px;
    overflow-x: auto;
    border-bottom: 1px solid #EEE8F3;
    scrollbar-width: none;
}
.ds-shop-category-nav::-webkit-scrollbar { display: none; }
.ds-shop-category-nav a {
    position: relative;
    flex: 0 0 auto;
    padding: 0 0 3px;
    color: var(--ds-muted);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .07em;
    text-decoration: none;
    text-transform: uppercase;
    transition: color .2s ease;
}
.ds-shop-category-nav a::after {
    position: absolute;
    right: 0;
    bottom: -18px;
    left: 0;
    height: 2px;
    background: var(--ds-violet);
    content: "";
    transform: scaleX(0);
    transform-origin: left;
    transition: transform .2s ease;
}
.ds-shop-category-nav a:hover,
.ds-shop-category-nav a.is-active { color: var(--ds-plum); }
.ds-shop-category-nav a.is-active::after,
.ds-shop-category-nav a:hover::after { transform: scaleX(1); }

/* Filter and sort controls. */
.ds-shop-toolbar {
    position: relative;
    z-index: 15;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    min-height: 50px;
    margin: 0 0 clamp(22px, 3vw, 38px);
    padding: 0 0 13px;
    border-bottom: 1px solid #EEE8F3;
}
.ds-shop-toolbar__left,
.ds-shop-toolbar__right,
.ds-shop-sort,
.ds-shop-filter > summary { display: flex; align-items: center; }
.ds-shop-toolbar__left { gap: 12px; min-width: 0; }
.ds-shop-toolbar__right { justify-content: flex-end; gap: clamp(12px, 2vw, 25px); min-width: 0; }
.ds-shop-count,
.ds-shop-count .woocommerce-result-count {
    margin: 0;
    color: var(--ds-muted);
    font-size: 11px;
    font-weight: 600;
    line-height: 1.4;
}
.ds-shop-filter { position: relative; flex: 0 0 auto; }
.ds-shop-filter > summary {
    justify-content: center;
    gap: 8px;
    min-height: 39px;
    padding: 0 15px;
    border: 1px solid #DED3E8;
    border-radius: 999px;
    background: #fff;
    color: var(--ds-text);
    cursor: pointer;
    list-style: none;
    font: 800 9px/1 var(--ds-font-body);
    letter-spacing: .13em;
    text-transform: uppercase;
    transition: border-color .2s ease, color .2s ease, background .2s ease;
}
.ds-shop-filter > summary::-webkit-details-marker { display: none; }
.ds-shop-filter > summary::marker { content: ""; }
.ds-shop-filter > summary:hover,
.ds-shop-filter[open] > summary { border-color: var(--ds-violet); color: var(--ds-violet); background: var(--ds-page); }
.ds-shop-filter > summary svg { width: 15px; height: 15px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
.ds-shop-filter > summary .ds-shop-chevron { width: 11px; height: 11px; transition: transform .2s ease; }
.ds-shop-filter[open] > summary .ds-shop-chevron { transform: rotate(180deg); }
.ds-shop-filter__panel {
    position: absolute;
    top: calc(100% + 12px);
    left: 0;
    z-index: 90;
    width: min(360px, calc(100vw - 30px));
    max-height: min(72vh, 580px);
    overflow: auto;
    padding: 23px;
    border: 1px solid var(--ds-line);
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 22px 60px rgba(46, 16, 101, .14);
    animation: ds-shop-panel-in .18s ease-out;
}
@keyframes ds-shop-panel-in { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: translateY(0); } }
.ds-shop-filter__top { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; margin-bottom: 21px; }
.ds-shop-filter__eyebrow { color: var(--ds-violet); font-size: 9px; font-weight: 800; letter-spacing: .16em; }
.ds-shop-filter__heading { margin: 5px 0 0; color: var(--ds-plum); font: 400 25px/1.15 var(--ds-font-display); }
.ds-shop-filter__close { display: none; width: 35px; height: 35px; align-items: center; justify-content: center; border: 0; border-radius: 50%; background: var(--ds-page); color: var(--ds-muted); font-size: 23px; line-height: 1; cursor: pointer; }
.ds-shop-filter__group,
.ds-shop-price-filter { display: flex; flex-direction: column; align-items: stretch; gap: 10px; }
.ds-shop-filter__group { margin-bottom: 21px; }
.ds-shop-filter__label { display: block; margin-bottom: 3px; color: var(--ds-text); font-size: 9px; font-weight: 800; letter-spacing: .13em; text-transform: uppercase; }
.ds-shop-filter__group a,
.ds-shop-filter__clear { display: flex; justify-content: space-between; gap: 10px; color: var(--ds-muted); font-size: 12px; font-weight: 600; text-decoration: none; }
.ds-shop-filter__group a:hover,
.ds-shop-filter__group a.is-active,
.ds-shop-filter__clear:hover { color: var(--ds-violet); }
.ds-shop-filter__group a.is-active::after { content: "✓"; font-weight: 900; }
.ds-shop-price-filter { padding-top: 18px; border-top: 1px solid #F0EAF5; }
.ds-shop-price-fields { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 8px; }
.ds-shop-price-fields label { position: relative; display: block; min-width: 0; }
.ds-shop-currency { position: absolute; top: 50%; left: 12px; color: var(--ds-muted); font-size: 12px; transform: translateY(-50%); }
.ds-shop-price-fields input { width: 100%; min-height: 42px; padding: 7px 9px 7px 25px; border: 1px solid var(--ds-line); border-radius: 9px; background: #fff; color: var(--ds-text); font: 600 12px var(--ds-font-body); }
.ds-shop-price-fields input:focus { outline: 2px solid rgba(109, 40, 217, .16); border-color: var(--ds-violet); }
.ds-shop-price-dash { color: var(--ds-muted); font-size: 11px; }
.ds-shop-price-filter button { min-height: 42px; padding: 0 18px; border: 0; border-radius: 999px; background: var(--ds-violet); color: #fff; cursor: pointer; font: 800 10px var(--ds-font-body); letter-spacing: .05em; transition: background .2s ease; }
.ds-shop-price-filter button:hover { background: var(--ds-violet-hover); }
.ds-shop-filter__clear { align-self: flex-start; font-size: 11px; }
.ds-shop-sort { gap: 9px; }
.ds-shop-sort__label { color: var(--ds-muted); font-size: 9px; font-weight: 800; letter-spacing: .13em; text-transform: uppercase; white-space: nowrap; }
.ds-shop-sort .woocommerce-ordering { float: none; margin: 0; }
.ds-shop-sort .woocommerce-ordering select {
    min-height: 39px;
    max-width: 230px;
    padding: 0 34px 0 14px;
    border: 1px solid #DED3E8;
    border-radius: 999px;
    background: #fff;
    color: var(--ds-text);
    font: 700 10px var(--ds-font-body);
    cursor: pointer;
}
.ds-shop-sort .woocommerce-ordering select:hover,
.ds-shop-sort .woocommerce-ordering select:focus { border-color: var(--ds-violet); }

/* Curated product grid: four compact desktop columns for a four-product catalogue. */
.ds-shop-products,
.ds-shop-products .woocommerce { width: 100%; max-width: none; margin: 0; padding: 0; }
.ds-shop-products ul.products {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    align-items: start;
    gap: clamp(22px, 2.4vw, 34px) clamp(16px, 1.8vw, 24px);
    width: 100%;
    margin: 0 !important;
    padding: 0 !important;
    list-style: none;
}
.ds-shop-products ul.products::before,
.ds-shop-products ul.products::after { display: none !important; content: none !important; }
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
.ds-shop-products ul.products li.product:hover { transform: none !important; box-shadow: none !important; }
.ds-shop-products ul.products li.product a.woocommerce-LoopProduct-link { display: block; margin: 0; padding: 0; color: inherit; text-decoration: none; }
.ds-shop-products ul.products li.product a img {
    display: block !important;
    width: 100% !important;
    height: auto !important;
    aspect-ratio: 1 / 1;
    object-fit: contain !important;
    object-position: center;
    margin: 0 0 16px !important;
    padding: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
    transition: transform .35s cubic-bezier(.2, .65, .3, 1), opacity .25s ease;
}
.ds-shop-products ul.products li.product:hover a img { transform: translateY(-4px); opacity: .97; }
.ds-shop-products ul.products li.product .woocommerce-loop-product__title {
    display: -webkit-box;
    overflow: hidden;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    min-height: calc(1.5em * 2);
    margin: 0 0 7px !important;
    padding: 0 !important;
    color: var(--ds-text);
    font: 700 clamp(12px, .95vw, 15px)/1.45 var(--ds-font-body);
    letter-spacing: -.02em;
}
.ds-shop-products ul.products li.product .price { display: block; margin: 0 0 10px !important; color: var(--ds-plum); font: 800 clamp(13px, 1vw, 16px)/1.4 var(--ds-font-body); }
.ds-shop-products ul.products li.product .price del { margin-right: 6px; color: #A99CB5; font-size: .82em; font-weight: 500; opacity: .9; }
.ds-shop-products ul.products li.product .price ins { color: var(--ds-violet); text-decoration: none; }
.ds-shop-products ul.products li.product .star-rating { margin: 0 0 8px !important; font-size: 10px; }
.ds-shop-products ul.products li.product .onsale {
    position: absolute;
    top: 14px;
    left: 14px;
    z-index: 2;
    min-width: 0;
    min-height: 0;
    margin: 0;
    padding: 7px 11px;
    border: 0;
    border-radius: 999px;
    background: var(--ds-plum);
    color: #fff;
    font: 800 9px/1.1 var(--ds-font-body);
    letter-spacing: .08em;
    text-transform: uppercase;
}
.ds-shop-products ul.products li.product .button {
    position: relative;
    display: flex !important;
    align-items: center;
    justify-content: center;
    width: 100% !important;
    min-height: 42px;
    margin: 10px 0 0 !important;
    padding: 0 12px !important;
    border: 1px solid var(--ds-violet) !important;
    border-radius: 8px !important;
    background: var(--ds-violet) !important;
    color: #fff !important;
    box-shadow: none !important;
    font: 800 9px/1 var(--ds-font-body);
    letter-spacing: .1em;
    text-align: center;
    text-transform: uppercase;
    text-decoration: none;
    transition: opacity .2s ease, visibility .2s ease, transform .2s ease, background .2s ease, border-color .2s ease;
}
.ds-shop-products ul.products li.product .button::before {
    content: "+";
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 17px;
    height: 17px;
    margin-right: 9px;
    border: 1px solid rgba(255,255,255,.58);
    border-radius: 50%;
    font-size: 13px;
    font-weight: 500;
    line-height: 1;
}
.ds-shop-products ul.products li.product .button:hover {
    border-color: var(--ds-plum) !important;
    background: var(--ds-plum) !important;
    color: #fff !important;
    transform: translateY(-1px);
}
.ds-shop-products ul.products li.product .button.loading { opacity: .65; cursor: wait; }
.ds-shop-products ul.products li.product .added_to_cart {
    display: block;
    width: fit-content;
    margin: 8px 0 0;
    color: var(--ds-violet);
    font-size: 10px;
    font-weight: 800;
    text-decoration: underline;
    text-underline-offset: 3px;
}

/* Desktop: keep the product card clean; reveal Add to Cart on hover/focus. */
@media (hover: hover) and (pointer: fine) and (min-width: 901px) {
    .ds-shop-products ul.products li.product .button {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(7px);
    }
    .ds-shop-products ul.products li.product:hover .button,
    .ds-shop-products ul.products li.product:focus-within .button {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0);
    }
    .ds-shop-products ul.products li.product:hover .woocommerce-loop-product__title {
        color: var(--ds-violet);
    }
}

/* Touch devices and tablets: no hover is required to reach Add to Cart. */
@media (hover: none), (pointer: coarse), (max-width: 900px) {
    .ds-shop-products ul.products li.product .button {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: none;
    }
}

/* SORT ONLY TOOLBAR */

.ds-shop-toolbar--sort-only {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    width: 100%;
    padding: 18px 0;
    margin-bottom: 25px;
    border-bottom: 1px solid #E9DDF5;
}

.ds-shop-toolbar--sort-only .ds-shop-toolbar__right {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 22px;
    margin-left: auto;
}

.ds-shop-toolbar--sort-only .ds-shop-count,
.ds-shop-toolbar--sort-only .woocommerce-result-count {
    margin: 0;
    color: #78658C;
    font-size: 12px;
}

.ds-shop-toolbar--sort-only .ds-shop-sort {
    display: flex;
    align-items: center;
    gap: 12px;
}

.ds-shop-toolbar--sort-only .ds-shop-sort__label {
    color: #342344;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.ds-shop-toolbar--sort-only .woocommerce-ordering {
    float: none;
    margin: 0;
}

.ds-shop-toolbar--sort-only .woocommerce-ordering select {
    min-width: 190px;
    min-height: 44px;
    padding: 0 35px 0 15px;
    border: 1px solid #E9DDF5;
    border-radius: 30px;
    background: #FFFFFF;
    color: #342344;
    font-family: Manrope, sans-serif;
    font-size: 12px;
    cursor: pointer;
}

@media (max-width: 600px) {
    .ds-shop-toolbar--sort-only {
        padding: 13px 0;
        margin-bottom: 18px;
    }

    .ds-shop-toolbar--sort-only .ds-shop-count {
        display: none;
    }

    .ds-shop-toolbar--sort-only .ds-shop-sort {
        width: 100%;
        justify-content: flex-end;
    }

    .ds-shop-toolbar--sort-only .woocommerce-ordering select {
        min-width: 165px;
        min-height: 40px;
    }
}

/* Empty-state and pagination. */
.ds-shop-products .woocommerce-info,
.ds-shop-products .woocommerce-noreviews { border-top-color: var(--ds-violet); background: var(--ds-page); color: var(--ds-text); }
.ds-shop-products .woocommerce-pagination { margin: clamp(44px, 6vw, 76px) 0 0; }
.ds-shop-products .woocommerce-pagination ul { display: flex; justify-content: center; flex-wrap: wrap; gap: 9px; margin: 0; padding: 0; border: 0; }
.ds-shop-products .woocommerce-pagination ul li { border: 0; }
.ds-shop-products .woocommerce-pagination ul li a,
.ds-shop-products .woocommerce-pagination ul li span { display: inline-flex; align-items: center; justify-content: center; min-width: 40px; min-height: 40px; padding: 0 12px; border: 1px solid var(--ds-line); border-radius: 50%; background: #fff; color: var(--ds-violet); font: 700 11px var(--ds-font-body); }
.ds-shop-products .woocommerce-pagination ul li span.current,
.ds-shop-products .woocommerce-pagination ul li a:hover { border-color: var(--ds-violet); background: var(--ds-violet); color: #fff; }

/* Accessible focus states. */
.ds-shop-archive a:focus-visible,
.ds-shop-archive button:focus-visible,
.ds-shop-archive summary:focus-visible,
.ds-shop-archive select:focus-visible,
.ds-shop-archive input:focus-visible { outline: 3px solid rgba(109, 40, 217, .24); outline-offset: 3px; }

/* Medium desktop: three cards, with more room for titles and product art. */
@media (min-width: 901px) and (max-width: 1199px) {
    .ds-shop-content { width: calc(100% - 64px); max-width: 1080px; }
    .ds-shop-products ul.products { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 30px 22px; }
}

/* Tablet and compact layouts. */
@media (max-width: 900px) {
    .ds-shop-hero { margin-bottom: 24px; }
    .ds-shop-content { width: min(100% - 48px, 760px); }
    .ds-shop-heading-row { gap: 16px; }
    .ds-shop-products ul.products { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 30px 20px; }
}

/* Mobile: keep a two-column catalogue for quick product comparison. */
@media (max-width: 600px) {
    .ds-shop-hero { margin-bottom: 20px; }
    .ds-shop-content { width: calc(100% - 30px); padding-bottom: 58px; }
    .ds-shop-heading-row { align-items: flex-start; margin-bottom: 17px; }
    .ds-shop-title { font-size: clamp(29px, 8vw, 38px); }
    .ds-shop-subtitle { max-width: 100%; margin-top: 7px; font-size: 11px; }
    .ds-shop-collection-count { padding-top: 5px; font-size: 9px; }
    .ds-shop-category-nav { gap: 20px; margin-bottom: 17px; padding-bottom: 13px; }
    .ds-shop-category-nav a { font-size: 9px; }
    .ds-shop-category-nav a::after { bottom: -14px; }
    .ds-shop-toolbar { gap: 8px; min-height: 43px; margin-bottom: 23px; padding-bottom: 10px; }
    .ds-shop-toolbar__right { gap: 0; }
    .ds-shop-count { display: none; }
    .ds-shop-filter > summary { min-height: 36px; gap: 6px; padding: 0 11px; font-size: 8px; }
    .ds-shop-filter > summary svg { width: 13px; height: 13px; }
    .ds-shop-sort { gap: 0; }
    .ds-shop-sort__label { display: none; }
    .ds-shop-sort .woocommerce-ordering select { max-width: 160px; min-height: 36px; padding: 0 27px 0 10px; font-size: 9px; }
    .ds-shop-filter__panel { position: fixed; top: auto; right: 10px; bottom: 10px; left: 10px; z-index: 999999; width: auto; max-height: min(78dvh, 620px); padding: 21px; border-radius: 20px; box-shadow: 0 25px 80px rgba(28, 10, 54, .24); }
    .ds-shop-filter__close { display: inline-flex; }
    .ds-shop-products ul.products { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px 13px; }
    .ds-shop-products ul.products li.product a img { aspect-ratio: 1 / 1; margin-bottom: 10px !important; padding: 0 !important; border-radius: 0 !important; }
    .ds-shop-products ul.products li.product .woocommerce-loop-product__title { min-height: calc(1.42em * 2); margin-bottom: 5px !important; font-size: clamp(11px, 3.35vw, 13px); line-height: 1.42; }
    .ds-shop-products ul.products li.product .price { margin-bottom: 7px !important; font-size: clamp(12px, 3.5vw, 14px); }
    .ds-shop-products ul.products li.product .price del { font-size: 10px; }
    .ds-shop-products ul.products li.product .onsale { top: 7px; left: 7px; padding: 5px 7px; font-size: 7px; }
    .ds-shop-products ul.products li.product .button { min-height: 40px; margin-top: 10px !important; padding: 0 8px !important; border-radius: 8px !important; font-size: 8px; letter-spacing: .06em; }
    .ds-shop-products ul.products li.product .button::before { width: 14px; height: 14px; margin-right: 6px; font-size: 11px; }
}

/* Very small phones: one product per row so packaging and text remain readable. */
@media (max-width: 360px) {
    .ds-shop-content { width: calc(100% - 24px); }
    .ds-shop-heading-row { flex-direction: column; gap: 5px; }
    .ds-shop-collection-count { padding: 0; }
    .ds-shop-products ul.products { grid-template-columns: 1fr; gap: 27px; }
    .ds-shop-products ul.products li.product a img { aspect-ratio: 1.15 / 1; }
    .ds-shop-products ul.products li.product .woocommerce-loop-product__title { min-height: 0; font-size: 14px; }
    .ds-shop-products ul.products li.product .price { font-size: 15px; }
}

@media (prefers-reduced-motion: reduce) {
    .ds-shop-archive *, .ds-shop-archive *::before, .ds-shop-archive *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; }
}
</style>

<main class="ds-shop-archive" id="ds-shop-archive">
    <?php if ( file_exists( $ds_banner_path ) ) : ?>
        <section class="ds-shop-hero" aria-label="Dr. Saffron skincare collection">
            <img
                class="ds-shop-hero__image"
                src="<?php echo esc_url( $ds_banner_uri ); ?>"
                alt="Dr. Saffron skincare collection"
                width="900"
                height="345"
                fetchpriority="high"
                decoding="async"
            >
        </section>
    <?php else : ?>
        <div class="ds-shop-banner-missing" role="status">
            Add <code>assets/images/shop-banner.png</code> to your active theme to display the Shop banner.
        </div>
    <?php endif; ?>

    <div class="ds-shop-content">
        <header class="ds-shop-heading-row">
            <div class="ds-shop-heading-copy">
                <span class="ds-shop-eyebrow">THE DR. SAFFRON EDIT</span>
                <h1 class="ds-shop-title">
                    <?php echo is_shop() ? esc_html__( 'A ritual, refined.', 'drsaffron' ) : esc_html( woocommerce_page_title( false ) ); ?>
                </h1>
                <p class="ds-shop-subtitle">
                    <?php
                    if ( is_product_category() && $ds_current_term instanceof WP_Term && ! empty( $ds_current_term->description ) ) {
                        echo wp_kses_post( wp_strip_all_tags( $ds_current_term->description ) );
                    } else {
                        esc_html_e( 'Thoughtfully chosen skincare essentials for your everyday ritual.', 'drsaffron' );
                    }
                    ?>
                </p>
            </div>
        </header>

      
     <!-- SHOP SORT TOOLBAR -->
<div class="ds-shop-toolbar ds-shop-toolbar--sort-only">

    <div class="ds-shop-toolbar__right">

        <div class="ds-shop-count">
            <?php woocommerce_result_count(); ?>
        </div>

        <div class="ds-shop-sort">
            <label class="ds-shop-sort__label" for="orderby">
                Sort by
            </label>

            <?php woocommerce_catalog_ordering(); ?>
        </div>

    </div>

</div>

        <section class="ds-shop-products" aria-label="Dr. Saffron products">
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

<script>
(function () {
    'use strict';

    function initDrSaffronShop() {
        var root = document.getElementById('ds-shop-archive');
        if (!root) return;

        var filter = root.querySelector('.ds-shop-filter');
        if (!filter || filter.dataset.dsReady === '1') return;
        filter.dataset.dsReady = '1';

        var closeButton = filter.querySelector('.ds-shop-filter__close');
        var summary = filter.querySelector('summary');

        if (closeButton) {
            closeButton.addEventListener('click', function () {
                filter.open = false;
                if (summary) summary.focus();
            });
        }

        document.addEventListener('click', function (event) {
            if (filter.open && !filter.contains(event.target)) filter.open = false;
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && filter.open) {
                filter.open = false;
                if (summary) summary.focus();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDrSaffronShop);
    } else {
        initDrSaffronShop();
    }
})();
</script>

<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
