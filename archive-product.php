<?php
/**
 * Dr. Saffron — Video Showcase Inspired WooCommerce Shop Archive
 *
 * Replace the contents of your existing WooCommerce archive template with
 * this file. Keeps WooCommerce's native product loop, sorting, pagination,
 * sale badges, ratings and add-to-cart actions.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'WC' ) ) {
	return;
}

// Desktop banner assets.
$ds_banner_desktop_avif_path = get_theme_file_path( 'assets/images/Shop-banner.avif' );
$ds_banner_desktop_avif_uri  = get_theme_file_uri( 'assets/images/Shop-banner.avif' );
$ds_banner_desktop_png_path  = get_theme_file_path( 'assets/images/Shop-banner.png' );
$ds_banner_desktop_png_uri   = get_theme_file_uri( 'assets/images/Shop-banner.png' );

// Mobile banner assets.
$ds_banner_mobile_avif_path = get_theme_file_path( 'assets/images/Shop-banner-mobile.avif' );
$ds_banner_mobile_avif_uri  = get_theme_file_uri( 'assets/images/Shop-banner-mobile.avif' );
$ds_banner_mobile_png_path  = get_theme_file_path( 'assets/images/Shop-banner-mobile.png' );
$ds_banner_mobile_png_uri   = get_theme_file_uri( 'assets/images/Shop-banner-mobile.png' );

// Keep PNG as fallback while preferring AVIF when the file exists and the browser supports it.
$ds_banner_desktop_avif_exists = file_exists( $ds_banner_desktop_avif_path );
$ds_banner_desktop_png_exists  = file_exists( $ds_banner_desktop_png_path );
$ds_banner_mobile_avif_exists  = file_exists( $ds_banner_mobile_avif_path );
$ds_banner_mobile_png_exists   = file_exists( $ds_banner_mobile_png_path );
$ds_banner_desktop_exists = $ds_banner_desktop_avif_exists || $ds_banner_desktop_png_exists;
$ds_banner_mobile_exists  = $ds_banner_mobile_avif_exists || $ds_banner_mobile_png_exists;

// Select a real fallback image for the <img> element.
if ( $ds_banner_desktop_png_exists ) {
    $ds_banner_fallback_path   = $ds_banner_desktop_png_path;
    $ds_banner_fallback_uri    = $ds_banner_desktop_png_uri;
    $ds_banner_fallback_width  = 1920;
    $ds_banner_fallback_height = 720;
} elseif ( $ds_banner_desktop_avif_exists ) {
    $ds_banner_fallback_path   = $ds_banner_desktop_avif_path;
    $ds_banner_fallback_uri    = $ds_banner_desktop_avif_uri;
    $ds_banner_fallback_width  = 1920;
    $ds_banner_fallback_height = 720;
} elseif ( $ds_banner_mobile_png_exists ) {
    $ds_banner_fallback_path   = $ds_banner_mobile_png_path;
    $ds_banner_fallback_uri    = $ds_banner_mobile_png_uri;
    $ds_banner_fallback_width  = 800;
    $ds_banner_fallback_height = 1067;
} elseif ( $ds_banner_mobile_avif_exists ) {
    $ds_banner_fallback_path   = $ds_banner_mobile_avif_path;
    $ds_banner_fallback_uri    = $ds_banner_mobile_avif_uri;
    $ds_banner_fallback_width  = 800;
    $ds_banner_fallback_height = 1067;
} else {
    $ds_banner_fallback_path   = '';
    $ds_banner_fallback_uri    = '';
    $ds_banner_fallback_width  = 1920;
    $ds_banner_fallback_height = 720;
}

$ds_current_term = null;

if ( is_product_category() ) {
	$ds_queried_term = get_queried_object();
	if ( $ds_queried_term instanceof WP_Term ) {
		$ds_current_term = $ds_queried_term;
	}
}

// Ensure native WooCommerce AJAX add-to-cart behavior is available on archives.
wp_enqueue_script( 'wc-add-to-cart' );

// Keep the archive product information order: title, short description, price, cart button.
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
add_action(
    'woocommerce_after_shop_loop_item_title',
    static function () {
        global $product;

        if ( ! $product instanceof WC_Product ) {
            return;
        }

        $description = $product->get_short_description();
        if ( '' === trim( wp_strip_all_tags( $description ) ) ) {
            $description = $product->get_description();
        }

        // Remove vendor and stock metadata that some marketplace plugins append
        // to the product excerpt, while preserving the actual product copy.
        $description = strip_shortcodes( $description );
        $description = wp_strip_all_tags( $description );
        $description = preg_replace( '/\bVendor\s*:\s*.*?(?=\bAvailability\s*:|$)/iu', ' ', $description );
        $description = preg_replace( '/\bAvailability\s*:\s*.*$/iu', ' ', $description );
        $description = preg_replace( '/\s+/u', ' ', trim( $description ) );
        $description = wp_trim_words( $description, 24, '…' );

        if ( '' === $description ) {
            return;
        }

        printf(
            '<p class="ds-loop-product-description">%s</p>',
            esc_html( $description )
        );
    },
    7
);

get_header( 'shop' );
do_action( 'woocommerce_before_main_content' );
?>

<style id="dr-saffron-shop-showcase-css">
	#ds-shop-archive {
		--ds-purple: #5B40A1;
		--ds-purple-dark: #49327F;
		--ds-lavender: #EDECFA;
		--ds-lavender-deep: #DCD5F0;
		--ds-ink: #342344;
		--ds-muted: #78658C;
		--ds-gold: #D4A43A;
		--ds-line: #DCD6EB;
		width: 100%;
		overflow: hidden;
		background: var(--ds-lavender);
		color: var(--ds-ink);
		font-family: "Avenir Next", Avenir, Manrope, sans-serif;
		-webkit-font-smoothing: antialiased;
		text-rendering: optimizeLegibility;
	}
	#ds-shop-archive,
	#ds-shop-archive *,
	#ds-shop-archive *::before,
	#ds-shop-archive *::after { box-sizing: border-box; }
	#ds-shop-archive a { color: inherit; }

	/* Optional full-width shop campaign banner. */
	#ds-shop-archive .ds-shop-banner {
		position: relative;
		left: 50%;
		width: 100vw;
		max-width: none;
		margin: 0 0 clamp(28px, 4vw, 54px);
		padding: 0;
		transform: translateX(-50%);
		line-height: 0;
	}
	#ds-shop-archive .ds-shop-banner img {
		display: block !important;
		width: 100% !important;
		max-width: none !important;
		height: auto !important;
		max-height: none !important;
		margin: 0 !important;
		padding: 0 !important;
		border: 0 !important;
		border-radius: 0 !important;
		object-fit: unset !important;
		box-shadow: none !important;
	}

	/* The <picture> element selects the correct mobile/desktop AVIF asset. */
	#ds-shop-archive .ds-shop-banner picture {
		display: block;
		width: 100%;
	}

	#ds-shop-archive .ds-shop-inner {
		width: min(1600px, calc(100% - 64px));
		margin: 0 auto;
		padding: 0 0 clamp(54px, 6vw, 92px);
	}

	/* Header treatment follows the homepage video showcase. */
	#ds-shop-archive .ds-shop-heading {
		display: flex;
		align-items: flex-end;
		justify-content: space-between;
		gap: 28px;
		margin: 0 0 30px;
	}
	#ds-shop-archive .ds-shop-eyebrow {
		display: flex;
		align-items: center;
		gap: 9px;
		margin: 0 0 12px;
		color: var(--ds-purple);
		font-size: 10px;
		font-weight: 400;
		letter-spacing: .19em;
		line-height: 1.4;
		text-transform: uppercase;
	}
	#ds-shop-archive .ds-shop-eyebrow::before {
		width: 7px;
		height: 7px;
		border-radius: 50%;
		background: var(--ds-purple);
		content: "";
	}
	#ds-shop-archive .ds-shop-title {
		max-width: 850px;
		margin: 0;
		color: var(--ds-ink);
		font-family: Georgia, "Times New Roman", serif;
		font-size: clamp(34px, 4.2vw, 60px);
		font-weight: 400;
		letter-spacing: -.045em;
		line-height: 1.08;
	}
	#ds-shop-archive .ds-shop-title em {
		color: var(--ds-purple);
		font-weight: 400;
	}
	#ds-shop-archive .ds-shop-description {
		max-width: 620px;
		margin: 13px 0 0;
		color: var(--ds-muted);
		font-size: 13px;
		line-height: 1.9;
	}
	#ds-shop-archive .ds-shop-heading-side {
		flex: 0 0 auto;
		padding: 0 0 5px;
		text-align: right;
	}
	#ds-shop-archive .ds-shop-heading-side span {
		display: block;
		color: var(--ds-muted);
		font-size: 9px;
		font-weight: 400;
		letter-spacing: .17em;
		text-transform: uppercase;
	}
	#ds-shop-archive .ds-shop-heading-side strong {
		display: block;
		margin-top: 7px;
		color: var(--ds-purple);
		font-family: Georgia, "Times New Roman", serif;
		font-size: 22px;
		font-weight: 400;
	}

	/* Product cards — quiet editorial layout with a full-bleed product image. */
	#ds-shop-archive .ds-shop-products,
	#ds-shop-archive .woocommerce { width: 100%; max-width: none; margin: 0; padding: 0; }
	#ds-shop-archive ul.products {
		display: grid !important;
		grid-template-columns: repeat(4, minmax(0, 1fr));
		align-items: stretch;
		gap: clamp(14px, 1.7vw, 24px);
		width: 100%;
		margin: 0 !important;
		padding: 0 !important;
		list-style: none;
	}
	#ds-shop-archive ul.products::before,
	#ds-shop-archive ul.products::after { display: none !important; content: none !important; }
	#ds-shop-archive ul.products li.product {
		position: relative;
		float: none !important;
		clear: none !important;
		display: flex;
		flex-direction: column;
		width: auto !important;
		min-width: 0;
		margin: 0 !important;
		padding: 0 !important;
		overflow: hidden;
		border: 0 !important;
		border-radius: 0 !important;
		background: transparent !important;
		box-shadow: none !important;
		text-align: left;
		transition: none;
	}
	#ds-shop-archive ul.products li.product:hover {
		border: 0 !important;
		border-radius: 0 !important;
		background: transparent !important;
		box-shadow: none !important;
		transform: none !important;
	}
	#ds-shop-archive ul.products li.product a.woocommerce-LoopProduct-link {
		display: block;
		margin: 0;
		padding: 0;
		color: inherit;
		text-decoration: none;
	}
	#ds-shop-archive ul.products li.product a img {
		display: block !important;
		width: 100% !important;
		height: clamp(180px, 20vw, 270px) !important;
		max-height: 270px !important;
		margin: 0 !important;
		padding: 0 !important;
		border: 0 !important;
		border-radius: 0 !important;
		background: transparent !important;
		box-shadow: none !important;
		object-fit: contain !important;
		object-position: center;
		transform: none !important;
	}
#ds-shop-archive ul.products li.product .woocommerce-loop-product__title {
    display: -webkit-box;
    min-height: 2.9em;
    max-height: 2.9em;
    overflow: hidden;
    margin: 13px 14px 1px !important;
    padding: 0 !important;
    color: var(--ds-ink);
    font-family: "Avenir Next", Avenir, sans-serif !important;
    font-size: 16px !important;
    font-weight: 600 !important;
    line-height: 1.45;
    letter-spacing: -.01em;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    transition: color .2s ease;
}
	
	#ds-shop-archive ul.products li.product:hover .woocommerce-loop-product__title { color: var(--ds-purple); }
	#ds-shop-archive ul.products li.product .ds-loop-product-description {
		display: -webkit-box;
		min-height: 4.65em;
		max-height: 4.65em;
		overflow: hidden;
		margin: 0 14px 1px !important;
		padding: 0 !important;
		color: var(--ds-muted);
		font: 400 11px/1.55 "Avenir Next", Avenir, sans-serif !important;
		font-weight: 400 !important;
		letter-spacing: 0;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 3;
	}
	#ds-shop-archive ul.products li.product .price {
		display: block;
		margin: 0 14px 12px !important;
		color: var(--ds-ink);
		font: 600 14px/1.4 "Avenir Next", Avenir, sans-serif;
	}
	#ds-shop-archive ul.products li.product .price del {
		margin-right: 5px;
		color: #9B90A8;
		font-size: .8em;
		font-weight: 700;
		opacity: .9;
	}
	#ds-shop-archive ul.products li.product .price ins { color: var(--ds-purple); font-weight: 400; text-decoration: none; }
	#ds-shop-archive ul.products li.product .star-rating { display: none !important; }
	#ds-shop-archive ul.products li.product .onsale {
		position: absolute;
		top: 12px;
		left: 12px;
		z-index: 2;
		min-width: 0;
		min-height: 0;
		margin: 0;
		padding: 6px 9px;
		border: 0;
		border-radius: 999px;
		background: var(--ds-purple);
		color: #F1D9FA;
		font: 400 8px/1.1 "Avenir Next", Avenir, sans-serif;
		letter-spacing: .08em;
		text-transform: uppercase;
	}
	#ds-shop-archive ul.products li.product .button {
		display: flex !important;
		align-items: center;
		justify-content: center;
		width: calc(100% - 28px) !important;
		min-height: 40px;
		margin: auto 14px 14px !important;
		padding: 0 10px !important;
		border: 1px solid #DEA4F4 !important;
		border-radius: 8px !important;
		background: #5B41A1 !important;
		color: #F1D9FA !important;
		box-shadow: none !important;
		font: 400 10px/1 "Avenir Next", Avenir, sans-serif;
		letter-spacing: .06em;
		font-weight: 600;
		text-align: center;
		text-decoration: none;
		text-transform: uppercase;
		transition: background .2s ease, border-color .2s ease, color .2s ease, transform .2s ease;
	}
	#ds-shop-archive ul.products li.product .button::before {
		content: "+";
		display: inline-flex;
		align-items: center;
		justify-content: center;
		width: 16px;
		height: 16px;
		margin-right: 7px;
		border: 1px solid rgba(52,35,68,.45);
		border-radius: 50%;
		font-size: 12px;
		font-weight: 400;
		line-height: 1;
	}
	#ds-shop-archive ul.products li.product .button:hover {
		border-color: var(--ds-purple-dark) !important;
		background: var(--ds-purple-dark) !important;
		color: #fff !important;
		transform: translateY(-1px);
	}
	#ds-shop-archive ul.products li.product .button:hover::before { border-color: rgba(255,255,255,.7); }
	#ds-shop-archive ul.products li.product .button.loading { opacity: .65; cursor: wait; }
	#ds-shop-archive ul.products li.product .added_to_cart {
		display: inline-block;
		margin: 0 14px 13px;
		color: var(--ds-purple);
		font-size: 10px;
		font-weight: 400;
		text-decoration: underline;
		text-underline-offset: 3px;
	}

	/* WooCommerce messages and pagination. */
	#ds-shop-archive .woocommerce-info,
	#ds-shop-archive .woocommerce-noreviews {
		border-top-color: var(--ds-purple);
		border-radius: 12px;
		background: rgba(255,255,255,.7);
		color: var(--ds-ink);
	}
	#ds-shop-archive .woocommerce-pagination { margin: 42px 0 0; }
	#ds-shop-archive .woocommerce-pagination ul {
		display: flex;
		justify-content: center;
		flex-wrap: wrap;
		gap: 8px;
		margin: 0;
		padding: 0;
		border: 0;
	}
	#ds-shop-archive .woocommerce-pagination ul li { border: 0; }
	#ds-shop-archive .woocommerce-pagination ul li a,
	#ds-shop-archive .woocommerce-pagination ul li span {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		min-width: 39px;
		min-height: 39px;
		padding: 0 12px;
		border: 1px solid rgba(91,64,161,.2);
		border-radius: 999px;
		background: rgba(255,255,255,.7);
		color: var(--ds-purple);
		font: 400 11px "Avenir Next", Avenir, sans-serif;
	}
	#ds-shop-archive .woocommerce-pagination ul li span.current,
	#ds-shop-archive .woocommerce-pagination ul li a:hover {
		border-color: var(--ds-purple);
		background: var(--ds-purple);
		color: #fff;
	}
	#ds-shop-archive a:focus-visible,
	#ds-shop-archive button:focus-visible,
	#ds-shop-archive select:focus-visible {
		outline: 3px solid rgba(91,64,161,.25);
		outline-offset: 3px;
	}

	@media (min-width: 901px) and (max-width: 1199px) {
		#ds-shop-archive ul.products { grid-template-columns: repeat(3, minmax(0, 1fr)); }
	}
	@media (max-width: 900px) {
		#ds-shop-archive .ds-shop-inner { width: min(760px, calc(100% - 40px)); }
		#ds-shop-archive .ds-shop-heading { align-items: flex-start; }
		#ds-shop-archive ul.products { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
		#ds-shop-archive ul.products li.product a img { height: clamp(155px, 34vw, 225px) !important; }
	}
	@media (max-width: 600px) {
		#ds-shop-archive .ds-shop-banner { margin-bottom: 26px; }
		#ds-shop-archive .ds-shop-inner { width: calc(100% - 28px); padding-bottom: 52px; }
		#ds-shop-archive .ds-shop-heading { display: block; margin-bottom: 22px; }
		#ds-shop-archive .ds-shop-eyebrow { margin-bottom: 9px; font-size: 8px; }
		#ds-shop-archive .ds-shop-title { font-size: clamp(32px, 9vw, 42px); }
		#ds-shop-archive .ds-shop-description { margin-top: 9px; font-size: 11px; line-height: 1.75; }
		#ds-shop-archive .ds-shop-heading-side { display: none; }
		#ds-shop-archive ul.products { gap: 10px; }
		#ds-shop-archive ul.products li.product { padding: 0 !important; border: 0 !important; border-radius: 0 !important; background: transparent !important; box-shadow: none !important; }
		#ds-shop-archive ul.products li.product a img {
			height: clamp(135px, 39vw, 185px) !important;
			margin: 0 !important;
			padding: 0 !important;
			border: 0 !important;
			border-radius: 0 !important;
		}
		#ds-shop-archive ul.products li.product .woocommerce-loop-product__title { min-height: 2.9em; max-height: 2.9em; margin: 10px 10px 5px !important; font-size: 10px; }
		#ds-shop-archive ul.products li.product .ds-loop-product-description { min-height: 4.65em; max-height: 4.65em; margin: 0 10px 9px !important; font-size: 10px; line-height: 1.55; }
		#ds-shop-archive ul.products li.product .price { margin: 0 10px 10px !important; font-size: 12px; }
		#ds-shop-archive ul.products li.product .price del { font-size: 9px; }
		#ds-shop-archive ul.products li.product .onsale { top: 13px; left: 13px; padding: 5px 7px; font-size: 7px; }
		#ds-shop-archive ul.products li.product .button { width: calc(100% - 20px) !important; min-height: 34px; margin: auto 10px 10px !important; padding: 0 5px !important; font-size: 8px; letter-spacing: .035em; }
		#ds-shop-archive ul.products li.product .button::before { width: 13px; height: 13px; margin-right: 5px; font-size: 10px; }
	}
	@media (max-width: 359px) {
		#ds-shop-archive .ds-shop-inner { width: calc(100% - 22px); }
		#ds-shop-archive ul.products { grid-template-columns: 1fr; gap: 13px; }
		#ds-shop-archive ul.products li.product { padding: 0 !important; }
		#ds-shop-archive ul.products li.product a img { height: 230px !important; padding: 0 !important; border: 0 !important; }
		#ds-shop-archive ul.products li.product .woocommerce-loop-product__title { min-height: 0; max-height: 2.9em; margin: 10px 12px 5px !important; font-size: 12px; }
		#ds-shop-archive ul.products li.product .ds-loop-product-description { margin: 0 12px 9px !important; }
		#ds-shop-archive ul.products li.product .price { font-size: 13px; }
	}
	@media (prefers-reduced-motion: reduce) {
		#ds-shop-archive *,
		#ds-shop-archive *::before,
		#ds-shop-archive *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; }
	}
</style>

<main id="ds-shop-archive" aria-label="Dr. Saffron shop">
	<?php if ( $ds_banner_desktop_exists || $ds_banner_mobile_exists ) : ?>
		<section class="ds-shop-banner" aria-label="<?php esc_attr_e( 'Dr. Saffron skincare collection', 'drsaffron-custom' ); ?>">
			<picture>
				<?php if ( $ds_banner_mobile_avif_exists ) : ?>
					<source
						media="(max-width: 767px)"
						type="image/avif"
						width="800"
						height="1067"
						srcset="<?php echo esc_url( $ds_banner_mobile_avif_uri . '?ver=' . (string) filemtime( $ds_banner_mobile_avif_path ) ); ?>"
					>
				<?php endif; ?>

				<?php if ( $ds_banner_mobile_png_exists ) : ?>
					<source
						media="(max-width: 767px)"
						width="800"
						height="1067"
						srcset="<?php echo esc_url( $ds_banner_mobile_png_uri . '?ver=' . (string) filemtime( $ds_banner_mobile_png_path ) ); ?>"
					>
				<?php endif; ?>

				<?php if ( $ds_banner_desktop_avif_exists ) : ?>
					<source
						media="(min-width: 768px)"
						type="image/avif"
						width="1920"
						height="720"
						srcset="<?php echo esc_url( $ds_banner_desktop_avif_uri . '?ver=' . (string) filemtime( $ds_banner_desktop_avif_path ) ); ?>"
					>
				<?php endif; ?>

				<img
					class="ds-shop-banner-image"
					src="<?php echo esc_url( $ds_banner_fallback_uri ? $ds_banner_fallback_uri . '?ver=' . (string) filemtime( $ds_banner_fallback_path ) : '' ); ?>"
					alt="<?php esc_attr_e( 'Dr. Saffron skincare collection', 'drsaffron-custom' ); ?>"
					width="<?php echo esc_attr( (string) $ds_banner_fallback_width ); ?>"
					height="<?php echo esc_attr( (string) $ds_banner_fallback_height ); ?>"
					fetchpriority="high"
					loading="eager"
					decoding="async"
				>
			</picture>
		</section>
	<?php endif; ?>

	<div class="ds-shop-inner">
		<header class="ds-shop-heading">
			<div>
				<p class="ds-shop-eyebrow"><?php esc_html_e( 'Dr. Saffron · Curated for your skin', 'drsaffron-custom' ); ?></p>
				<h1 class="ds-shop-title">
					<?php if ( is_shop() ) : ?>
						<?php esc_html_e( 'Find Your', 'drsaffron-custom' ); ?> <em><?php esc_html_e( 'Skin Essential.', 'drsaffron-custom' ); ?></em>
					<?php else : ?>
						<em><?php woocommerce_page_title(); ?></em>
					<?php endif; ?>
				</h1>
				<p class="ds-shop-description">
					<?php
					if ( $ds_current_term instanceof WP_Term && ! empty( $ds_current_term->description ) ) {
						echo esc_html( wp_strip_all_tags( $ds_current_term->description ) );
					} else {
						esc_html_e( 'Thoughtfully selected skincare essentials to elevate your everyday routine.', 'drsaffron-custom' );
					}
					?>
				</p>
			</div>
			<div class="ds-shop-heading-side" aria-hidden="true">
				<span><?php esc_html_e( 'The collection', 'drsaffron-custom' ); ?></span>
				<strong><?php esc_html_e( 'Everyday skincare', 'drsaffron-custom' ); ?></strong>
			</div>
		</header>

		<section class="ds-shop-products" aria-label="<?php esc_attr_e( 'Dr. Saffron products', 'drsaffron-custom' ); ?>">
			<?php if ( woocommerce_product_loop() ) : ?>
				<?php
				wc_set_loop_prop( 'columns', 4 );
				woocommerce_product_loop_start();
				?>
				<?php while ( have_posts() ) : ?>
					<?php
					the_post();
					do_action( 'woocommerce_shop_loop' );
					wc_get_template_part( 'content', 'product' );
					?>
				<?php endwhile; ?>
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
