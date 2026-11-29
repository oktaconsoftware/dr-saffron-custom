<?php
/**
 * Dr. Saffron — standalone Tailwind CSS WooCommerce shop archive.
 * All Shop-page markup, Tailwind configuration and page-specific styling
 * live in this file. No src/input.css or extra Shop stylesheet is required.
 * WooCommerce still owns product data, sorting, pagination and Add to Cart.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

/* Load Tailwind only on this archive template. Preflight is disabled so the
 * CDN utility layer does not reset the site's header, footer or other pages.
 * Note: the browser CDN is intended for development/staging, not production.
 */
wp_enqueue_script(
    'dr-saffron-tailwind-browser',
    'https://cdn.tailwindcss.com',
    array(),
    null,
    true
);
wp_add_inline_script(
    'dr-saffron-tailwind-browser',
    'window.tailwind = window.tailwind || {}; window.tailwind.config = {
        corePlugins: { preflight: false },
        theme: { extend: {
            colors: {
                saffron: {
                    purple: "#6D28D9",
                    hover: "#5B21B6",
                    dark: "#2E1065",
                    orchid: "#E9D5FF",
                    cream: "#FAF7FF",
                    text: "#342344",
                    muted: "#78658C"
                }
            },
            fontFamily: {
                sans: ["Manrope", "Avenir Next", "Avenir", "sans-serif"],
                display: ["DM Serif Display", "Georgia", "serif"]
            }
        }}
    };',
    'before'
);

$ds_banner_relative = 'assets/images/shop-banner.png';
$ds_banner_path     = get_theme_file_path( $ds_banner_relative );
$ds_banner_uri      = get_theme_file_uri( $ds_banner_relative );
$ds_current_term    = null;

if ( is_product_category() ) {
    $ds_queried_term = get_queried_object();
    if ( $ds_queried_term instanceof WP_Term ) {
        $ds_current_term = $ds_queried_term;
    }
}

get_header( 'shop' );
do_action( 'woocommerce_before_main_content' );
?>

<style id="dr-saffron-shop-inline-css">
/* WooCommerce creates the product-card HTML. These scoped rules style that
   generated markup; the page layout and static elements use Tailwind utilities. */
#ds-shop-archive { color:#342344; font-family:Manrope,"Avenir Next",Avenir,sans-serif; }
#ds-shop-archive *, #ds-shop-archive *::before, #ds-shop-archive *::after { box-sizing:border-box; }
#ds-shop-archive .ds-shop-banner { display:block; width:100vw; max-width:none; height:auto; margin:0 0 clamp(22px,3vw,38px); position:relative; left:50%; transform:translateX(-50%); line-height:0; }
#ds-shop-archive .ds-shop-banner img { display:block!important; width:100%!important; max-width:none!important; height:auto!important; max-height:none!important; margin:0!important; padding:0!important; border:0!important; border-radius:0!important; object-fit:unset!important; box-shadow:none!important; }
#ds-shop-archive .woocommerce, #ds-shop-archive .ds-shop-products { width:100%; max-width:none; margin:0; padding:0; }
#ds-shop-archive .woocommerce-result-count { margin:0; color:#78658C; font-size:12px; line-height:1.4; }
#ds-shop-archive .woocommerce-ordering { float:none; margin:0; }
#ds-shop-archive .woocommerce-ordering select { min-width:190px; max-width:230px; min-height:44px; padding:0 35px 0 15px; border:1px solid #E9DDF5; border-radius:999px; background:#fff; color:#342344; font:700 12px Manrope,"Avenir Next",sans-serif; cursor:pointer; }
#ds-shop-archive .woocommerce-ordering select:hover,
#ds-shop-archive .woocommerce-ordering select:focus { border-color:#6D28D9; }
#ds-shop-archive ul.products { display:grid!important; grid-template-columns:repeat(4,minmax(0,1fr)); align-items:start; gap:clamp(22px,2.4vw,34px) clamp(16px,1.8vw,24px); width:100%; margin:0!important; padding:0!important; list-style:none; }
#ds-shop-archive ul.products::before, #ds-shop-archive ul.products::after { display:none!important; content:none!important; }
#ds-shop-archive ul.products li.product { position:relative; float:none!important; clear:none!important; width:auto!important; min-width:0; margin:0!important; padding:0!important; border:0!important; border-radius:0!important; outline:0!important; background:transparent!important; box-shadow:none!important; text-align:left; }
#ds-shop-archive ul.products li.product:hover { transform:none!important; box-shadow:none!important; }
#ds-shop-archive ul.products li.product a.woocommerce-LoopProduct-link { display:block; margin:0; padding:0; color:inherit; text-decoration:none; }
#ds-shop-archive ul.products li.product a img { display:block!important; width:100%!important; height:auto!important; aspect-ratio:1/1; object-fit:contain!important; object-position:center; margin:0 0 16px!important; padding:0!important; border:0!important; border-radius:0!important; background:transparent!important; box-shadow:none!important; transition:transform .35s cubic-bezier(.2,.65,.3,1),opacity .25s ease; }
#ds-shop-archive ul.products li.product:hover a img { transform:translateY(-4px); opacity:.97; }
#ds-shop-archive ul.products li.product .woocommerce-loop-product__title { display:-webkit-box; overflow:hidden; -webkit-box-orient:vertical; -webkit-line-clamp:2; min-height:calc(1.5em*2); margin:0 0 7px!important; padding:0!important; color:#342344; font:700 clamp(12px,.95vw,15px)/1.45 Manrope,"Avenir Next",sans-serif; letter-spacing:-.02em; }
#ds-shop-archive ul.products li.product .price { display:block; margin:0 0 10px!important; color:#2E1065; font:800 clamp(13px,1vw,16px)/1.4 Manrope,"Avenir Next",sans-serif; }
#ds-shop-archive ul.products li.product .price del { margin-right:6px; color:#A99CB5; font-size:.82em; font-weight:500; opacity:.9; }
#ds-shop-archive ul.products li.product .price ins { color:#6D28D9; text-decoration:none; }
#ds-shop-archive ul.products li.product .star-rating { margin:0 0 8px!important; font-size:10px; }
#ds-shop-archive ul.products li.product .onsale { position:absolute; top:14px; left:14px; z-index:2; min-width:0; min-height:0; margin:0; padding:7px 11px; border:0; border-radius:999px; background:#2E1065; color:#fff; font:800 9px/1.1 Manrope,"Avenir Next",sans-serif; letter-spacing:.08em; text-transform:uppercase; }
#ds-shop-archive ul.products li.product .button { position:relative; display:flex!important; align-items:center; justify-content:center; width:100%!important; min-height:42px; margin:10px 0 0!important; padding:0 12px!important; border:1px solid #6D28D9!important; border-radius:8px!important; background:#6D28D9!important; color:#fff!important; box-shadow:none!important; font:800 9px/1 Manrope,"Avenir Next",sans-serif; letter-spacing:.1em; text-align:center; text-transform:uppercase; text-decoration:none; transition:opacity .2s ease,visibility .2s ease,transform .2s ease,background .2s ease,border-color .2s ease; }
#ds-shop-archive ul.products li.product .button::before { content:"+"; display:inline-flex; align-items:center; justify-content:center; width:17px; height:17px; margin-right:9px; border:1px solid rgba(255,255,255,.58); border-radius:50%; font-size:13px; font-weight:500; line-height:1; }
#ds-shop-archive ul.products li.product .button:hover { border-color:#2E1065!important; background:#2E1065!important; color:#fff!important; transform:translateY(-1px); }
#ds-shop-archive ul.products li.product .button.loading { opacity:.65; cursor:wait; }
#ds-shop-archive ul.products li.product .added_to_cart { display:block; width:fit-content; margin:8px 0 0; color:#6D28D9; font-size:10px; font-weight:800; text-decoration:underline; text-underline-offset:3px; }
#ds-shop-archive .woocommerce-info, #ds-shop-archive .woocommerce-noreviews { border-top-color:#6D28D9; background:#FAF7FF; color:#342344; }
#ds-shop-archive .woocommerce-pagination { margin:clamp(44px,6vw,76px) 0 0; }
#ds-shop-archive .woocommerce-pagination ul { display:flex; justify-content:center; flex-wrap:wrap; gap:9px; margin:0; padding:0; border:0; }
#ds-shop-archive .woocommerce-pagination ul li { border:0; }
#ds-shop-archive .woocommerce-pagination ul li a,
#ds-shop-archive .woocommerce-pagination ul li span { display:inline-flex; align-items:center; justify-content:center; min-width:40px; min-height:40px; padding:0 12px; border:1px solid #E9DDF5; border-radius:50%; background:#fff; color:#6D28D9; font:700 11px Manrope,"Avenir Next",sans-serif; }
#ds-shop-archive .woocommerce-pagination ul li span.current,
#ds-shop-archive .woocommerce-pagination ul li a:hover { border-color:#6D28D9; background:#6D28D9; color:#fff; }
#ds-shop-archive a:focus-visible, #ds-shop-archive button:focus-visible, #ds-shop-archive select:focus-visible { outline:3px solid rgba(109,40,217,.24); outline-offset:3px; }
@media (hover:hover) and (pointer:fine) and (min-width:901px) {
  #ds-shop-archive ul.products li.product .button { opacity:0; visibility:hidden; pointer-events:none; transform:translateY(7px); }
  #ds-shop-archive ul.products li.product:hover .button,
  #ds-shop-archive ul.products li.product:focus-within .button { opacity:1; visibility:visible; pointer-events:auto; transform:translateY(0); }
  #ds-shop-archive ul.products li.product:hover .woocommerce-loop-product__title { color:#6D28D9; }
}
@media (min-width:901px) and (max-width:1199px) { #ds-shop-archive ul.products { grid-template-columns:repeat(3,minmax(0,1fr)); gap:30px 22px; } }
@media (max-width:900px) {
  #ds-shop-archive ul.products { grid-template-columns:repeat(2,minmax(0,1fr)); gap:30px 20px; }
  #ds-shop-archive ul.products li.product .button { opacity:1; visibility:visible; pointer-events:auto; transform:none; }
  #ds-shop-archive .woocommerce-ordering select { min-height:40px; min-width:165px; }
}
@media (max-width:600px) {
  #ds-shop-archive .ds-shop-banner { margin-bottom:20px; }
  #ds-shop-archive ul.products { gap:28px 13px; }
  #ds-shop-archive ul.products li.product a img { margin-bottom:10px!important; }
  #ds-shop-archive ul.products li.product .woocommerce-loop-product__title { min-height:calc(1.42em*2); margin-bottom:5px!important; font-size:clamp(11px,3.35vw,13px); line-height:1.42; }
  #ds-shop-archive ul.products li.product .price { margin-bottom:7px!important; font-size:clamp(12px,3.5vw,14px); }
  #ds-shop-archive ul.products li.product .price del { font-size:10px; }
  #ds-shop-archive ul.products li.product .onsale { top:7px; left:7px; padding:5px 7px; font-size:7px; }
  #ds-shop-archive ul.products li.product .button { min-height:40px; margin-top:10px!important; padding:0 8px!important; border-radius:8px!important; font-size:8px; letter-spacing:.06em; }
  #ds-shop-archive ul.products li.product .button::before { width:14px; height:14px; margin-right:6px; font-size:11px; }
}
@media (max-width:360px) {
  #ds-shop-archive ul.products { grid-template-columns:1fr; gap:27px; }
  #ds-shop-archive ul.products li.product a img { aspect-ratio:1.15/1; }
  #ds-shop-archive ul.products li.product .woocommerce-loop-product__title { min-height:0; font-size:14px; }
  #ds-shop-archive ul.products li.product .price { font-size:15px; }
}
@media (prefers-reduced-motion:reduce) { #ds-shop-archive *,#ds-shop-archive *::before,#ds-shop-archive *::after { scroll-behavior:auto!important; animation-duration:.01ms!important; transition-duration:.01ms!important; } }
</style>

<main id="ds-shop-archive" class="w-full overflow-x-clip bg-white text-[15px] leading-[1.55] text-saffron-text antialiased">
    <?php if ( file_exists( $ds_banner_path ) ) : ?>
        <section class="ds-shop-banner" aria-label="Dr. Saffron skincare collection">
            <img
                src="<?php echo esc_url( $ds_banner_uri ); ?>"
                alt="Dr. Saffron skincare collection"
                width="900"
                height="345"
                fetchpriority="high"
                decoding="async"
            >
        </section>
    <?php else : ?>
        <div class="mx-auto my-5 w-[min(calc(100%-36px),1360px)] rounded-lg bg-saffron-cream px-4 py-3 text-xs text-saffron-muted" role="status">
            Add <code>assets/images/shop-banner.png</code> to your active theme to display the Shop banner.
        </div>
    <?php endif; ?>

    <div class="mx-auto w-[calc(100%-clamp(32px,7vw,112px))] max-w-[1240px] pb-[clamp(64px,8vw,112px)] max-[900px]:w-[min(calc(100%-48px),760px)] max-[600px]:w-[calc(100%-30px)] max-[600px]:pb-[58px] max-[360px]:w-[calc(100%-24px)]">
        <header class="mb-[22px] flex items-end justify-between gap-6 max-[900px]:gap-4 max-[600px]:mb-[17px] max-[600px]:items-start max-[360px]:flex-col max-[360px]:gap-[5px]">
            <div class="min-w-0">
                <span class="mb-[7px] block text-[9px] font-extrabold uppercase leading-[1.4] tracking-[.2em] text-saffron-purple">THE DR. SAFFRON EDIT</span>
                <h1 class="m-0 font-display text-[clamp(32px,4.2vw,54px)] font-normal leading-[1.05] tracking-[-.025em] text-saffron-dark max-[600px]:text-[clamp(29px,8vw,38px)]">
                    <?php echo is_shop() ? esc_html__( 'A ritual, refined.', 'drsaffron' ) : esc_html( woocommerce_page_title( false ) ); ?>
                </h1>
                <p class="mt-[11px] max-w-[520px] text-[clamp(12px,1vw,14px)] leading-[1.75] text-saffron-muted max-[600px]:mt-[7px] max-[600px]:max-w-full max-[600px]:text-[11px]">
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

        <div class="mb-[25px] flex w-full items-center justify-end border-b border-[#E9DDF5] py-[18px] max-[600px]:mb-[18px] max-[600px]:py-[13px]">
            <div class="ml-auto flex items-center justify-end gap-[22px] max-[600px]:w-full max-[600px]:gap-3">
                <div class="text-xs text-saffron-muted max-[600px]:hidden">
                    <?php woocommerce_result_count(); ?>
                </div>
                <div class="flex items-center gap-3 max-[600px]:w-full max-[600px]:justify-end">
                    <label class="whitespace-nowrap text-xs font-bold uppercase tracking-[1px] text-saffron-text" for="orderby">Sort by</label>
                    <?php woocommerce_catalog_ordering(); ?>
                </div>
            </div>
        </div>

        <section class="ds-shop-products w-full" aria-label="Dr. Saffron products">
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

<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
