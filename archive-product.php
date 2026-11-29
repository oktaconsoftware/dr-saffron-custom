<?php
/**
 * Dr. Saffron — modern responsive WooCommerce Shop archive.
 *
 * Standalone template: Tailwind utilities and all Shop-specific presentation
 * are contained here. No src/input.css or additional Shop stylesheet required.
 * WooCommerce continues to manage products, sorting, pagination and cart actions.
 *
 * @package DrSaffron
 */

defined( 'ABSPATH' ) || exit;

/*
 * Browser Tailwind is used to keep this template self-contained.
 * Preflight is disabled so it does not reset the active theme's header/footer.
 * For production, use a compiled Tailwind stylesheet instead of the CDN.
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
$ds_shop_url        = wc_get_page_permalink( 'shop' );

if ( is_product_category() ) {
	$ds_queried_term = get_queried_object();

	if ( $ds_queried_term instanceof WP_Term ) {
		$ds_current_term = $ds_queried_term;
	}
}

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
	/* The Tailwind CDN styles the authored layout. These scoped rules style
	   WooCommerce's native product-loop markup and keep theme CSS isolated. */
	#ds-shop-archive {
		--ds-purple: #6D28D9;
		--ds-purple-hover: #5B21B6;
		--ds-plum: #2E1065;
		--ds-orchid: #E9D5FF;
		--ds-page: #FAF7FF;
		--ds-text: #342344;
		--ds-muted: #78658C;
		--ds-line: #EDE5F4;
		color: var(--ds-text);
		font-family: Manrope, "Avenir Next", Avenir, sans-serif;
		-webkit-font-smoothing: antialiased;
		text-rendering: optimizeLegibility;
	}
	#ds-shop-archive,
	#ds-shop-archive *,
	#ds-shop-archive *::before,
	#ds-shop-archive *::after { box-sizing: border-box; }

	#ds-shop-archive .ds-shop-banner {
		position: relative;
		left: 50%;
		display: block;
		width: 100vw;
		max-width: none;
		height: auto;
		margin: 0 0 clamp(28px, 4vw, 52px);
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

	#ds-shop-archive .woocommerce,
	#ds-shop-archive .ds-shop-products { width: 100%; max-width: none; margin: 0; padding: 0; }

	/* Category links */
	#ds-shop-archive .ds-category-link {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		min-height: 38px;
		padding: 0 16px;
		border: 1px solid var(--ds-line);
		border-radius: 999px;
		background: #fff;
		color: var(--ds-muted);
		font-size: 10px;
		font-weight: 800;
		letter-spacing: .08em;
		text-decoration: none;
		text-transform: uppercase;
		white-space: nowrap;
		transition: color .2s ease, border-color .2s ease, background .2s ease, transform .2s ease;
	}
	#ds-shop-archive .ds-category-link:hover,
	#ds-shop-archive .ds-category-link.is-active {
		border-color: var(--ds-purple);
		background: #F7F0FF;
		color: var(--ds-purple);
	}
	#ds-shop-archive .ds-category-link:hover { transform: translateY(-1px); }

	/* Sort controls */
	#ds-shop-archive .woocommerce-result-count {
		margin: 0;
		color: var(--ds-muted);
		font-size: 11px;
		line-height: 1.5;
	}
	#ds-shop-archive .woocommerce-ordering { float: none; margin: 0; }
	#ds-shop-archive .woocommerce-ordering select {
		min-width: 190px;
		max-width: 230px;
		min-height: 43px;
		padding: 0 38px 0 15px;
		border: 1px solid #E5D9F0;
		border-radius: 999px;
		background-color: #fff;
		color: var(--ds-text);
		font: 700 11px Manrope, "Avenir Next", sans-serif;
		cursor: pointer;
		transition: border-color .2s ease, box-shadow .2s ease;
	}
	#ds-shop-archive .woocommerce-ordering select:hover,
	#ds-shop-archive .woocommerce-ordering select:focus {
		border-color: var(--ds-purple);
		box-shadow: 0 0 0 3px rgba(109, 40, 217, .08);
		outline: none;
	}

	/* WooCommerce product grid */
	#ds-shop-archive ul.products {
		display: grid !important;
		grid-template-columns: repeat(4, minmax(0, 1fr));
		align-items: stretch;
		gap: clamp(18px, 2vw, 28px);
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
		padding: 12px 12px 14px !important;
		overflow: hidden;
		border: 1px solid #F0EAF5 !important;
		border-radius: 21px !important;
		background: #fff !important;
		box-shadow: 0 4px 18px rgba(46, 16, 101, .035) !important;
		text-align: left;
		transition: border-color .25s ease, box-shadow .25s ease, transform .25s ease;
	}
	#ds-shop-archive ul.products li.product:hover {
		border-color: #E1D1F2 !important;
		box-shadow: 0 16px 34px rgba(46, 16, 101, .09) !important;
		transform: translateY(-3px) !important;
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
		height: auto !important;
		aspect-ratio: 1 / 1;
		object-fit: contain !important;
		object-position: center;
		margin: 0 0 15px !important;
		padding: 12px !important;
		border: 0 !important;
		border-radius: 15px !important;
		background: linear-gradient(145deg, #FBF8FE 0%, #F5EDFB 100%) !important;
		box-shadow: none !important;
		transition: transform .35s cubic-bezier(.2,.65,.3,1);
	}
	#ds-shop-archive ul.products li.product:hover a img { transform: scale(1.025); }
	#ds-shop-archive ul.products li.product .woocommerce-loop-product__title {
		display: -webkit-box;
		overflow: hidden;
		min-height: 2.9em;
		margin: 0 0 7px !important;
		padding: 0 !important;
		color: var(--ds-text);
		font: 750 clamp(12px, .95vw, 14px)/1.45 Manrope, "Avenir Next", sans-serif;
		letter-spacing: -.02em;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2;
		transition: color .2s ease;
	}
	#ds-shop-archive ul.products li.product:hover .woocommerce-loop-product__title { color: var(--ds-purple); }
	#ds-shop-archive ul.products li.product .price {
		display: block;
		margin: 0 0 5px !important;
		color: var(--ds-plum);
		font: 800 clamp(13px, 1vw, 16px)/1.4 Manrope, "Avenir Next", sans-serif;
	}
	#ds-shop-archive ul.products li.product .price del {
		margin-right: 6px;
		color: #A99CB5;
		font-size: .8em;
		font-weight: 500;
		opacity: .9;
	}
	#ds-shop-archive ul.products li.product .price ins { color: var(--ds-purple); text-decoration: none; }
	#ds-shop-archive ul.products li.product .star-rating { margin: 0 0 8px !important; font-size: 10px; }
	#ds-shop-archive ul.products li.product .onsale {
		position: absolute;
		top: 23px;
		left: 23px;
		z-index: 2;
		min-width: 0;
		min-height: 0;
		margin: 0;
		padding: 7px 10px;
		border: 0;
		border-radius: 999px;
		background: var(--ds-plum);
		color: #fff;
		font: 800 8px/1.1 Manrope, "Avenir Next", sans-serif;
		letter-spacing: .08em;
		text-transform: uppercase;
	}
	#ds-shop-archive ul.products li.product .button {
		position: relative;
		display: flex !important;
		align-items: center;
		justify-content: center;
		width: 100% !important;
		min-height: 41px;
		margin: auto 0 0 !important;
		padding: 0 10px !important;
		border: 1px solid var(--ds-purple) !important;
		border-radius: 999px !important;
		background: var(--ds-purple) !important;
		color: #fff !important;
		box-shadow: none !important;
		font: 800 9px/1 Manrope, "Avenir Next", sans-serif;
		letter-spacing: .09em;
		text-align: center;
		text-transform: uppercase;
		text-decoration: none;
		transition: background .2s ease, border-color .2s ease, opacity .2s ease, transform .2s ease, visibility .2s ease;
	}
	#ds-shop-archive ul.products li.product .button::before {
		content: "+";
		display: inline-flex;
		align-items: center;
		justify-content: center;
		width: 17px;
		height: 17px;
		margin-right: 8px;
		border: 1px solid rgba(255,255,255,.6);
		border-radius: 50%;
		font-size: 13px;
		font-weight: 500;
		line-height: 1;
	}
	#ds-shop-archive ul.products li.product .button:hover {
		border-color: var(--ds-plum) !important;
		background: var(--ds-plum) !important;
		color: #fff !important;
		transform: translateY(-1px);
	}
	#ds-shop-archive ul.products li.product .button.loading { opacity: .65; cursor: wait; }
	#ds-shop-archive ul.products li.product .added_to_cart {
		display: block;
		width: fit-content;
		margin: 8px 0 0;
		color: var(--ds-purple);
		font-size: 10px;
		font-weight: 800;
		text-decoration: underline;
		text-underline-offset: 3px;
	}

	/* Reveal the button on desktop hover/focus; show it by default on touch. */
	@media (hover: hover) and (pointer: fine) and (min-width: 901px) {
		#ds-shop-archive ul.products li.product .button {
			opacity: 0;
			visibility: hidden;
			pointer-events: none;
			transform: translateY(7px);
		}
		#ds-shop-archive ul.products li.product:hover .button,
		#ds-shop-archive ul.products li.product:focus-within .button {
			opacity: 1;
			visibility: visible;
			pointer-events: auto;
			transform: translateY(0);
		}
	}
	#ds-shop-archive .woocommerce-info,
	#ds-shop-archive .woocommerce-noreviews {
		border-top-color: var(--ds-purple);
		border-radius: 12px;
		background: var(--ds-page);
		color: var(--ds-text);
	}
	#ds-shop-archive .woocommerce-pagination { margin: clamp(38px, 5vw, 64px) 0 0; }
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
		min-width: 40px;
		min-height: 40px;
		padding: 0 12px;
		border: 1px solid #E9DDF5;
		border-radius: 999px;
		background: #fff;
		color: var(--ds-purple);
		font: 700 11px Manrope, "Avenir Next", sans-serif;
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
		outline: 3px solid rgba(109,40,217,.25);
		outline-offset: 3px;
	}

	@media (min-width: 901px) and (max-width: 1199px) {
		#ds-shop-archive ul.products { grid-template-columns: repeat(3, minmax(0, 1fr)); }
	}
	@media (max-width: 900px) {
		#ds-shop-archive ul.products { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
		#ds-shop-archive ul.products li.product .button {
			opacity: 1;
			visibility: visible;
			pointer-events: auto;
			transform: none;
		}
	}
	@media (max-width: 600px) {
		#ds-shop-archive .ds-shop-banner { margin-bottom: 25px; }
		#ds-shop-archive ul.products { gap: 13px; }
		#ds-shop-archive ul.products li.product { padding: 8px 8px 10px !important; border-radius: 16px !important; }
		#ds-shop-archive ul.products li.product a img { margin-bottom: 10px !important; padding: 8px !important; border-radius: 11px !important; }
		#ds-shop-archive ul.products li.product .woocommerce-loop-product__title {
			min-height: 2.8em;
			margin-bottom: 5px !important;
			font-size: 11px;
			line-height: 1.4;
		}
		#ds-shop-archive ul.products li.product .price { margin-bottom: 7px !important; font-size: 12px; }
		#ds-shop-archive ul.products li.product .price del { font-size: 9px; }
		#ds-shop-archive ul.products li.product .onsale { top: 15px; left: 15px; padding: 5px 7px; font-size: 7px; }
		#ds-shop-archive ul.products li.product .button { min-height: 37px; padding: 0 6px !important; font-size: 8px; letter-spacing: .04em; }
		#ds-shop-archive ul.products li.product .button::before { width: 14px; height: 14px; margin-right: 5px; font-size: 11px; }
		#ds-shop-archive .woocommerce-ordering { width: 100%; }
		#ds-shop-archive .woocommerce-ordering select { width: 100%; min-width: 0; max-width: none; min-height: 41px; }
	}
	@media (max-width: 359px) {
		#ds-shop-archive ul.products { grid-template-columns: 1fr; gap: 16px; }
		#ds-shop-archive ul.products li.product { padding: 10px !important; }
		#ds-shop-archive ul.products li.product a img { aspect-ratio: 1.15 / 1; }
		#ds-shop-archive ul.products li.product .woocommerce-loop-product__title { min-height: 0; font-size: 13px; }
		#ds-shop-archive ul.products li.product .price { font-size: 14px; }
	}
	@media (prefers-reduced-motion: reduce) {
		#ds-shop-archive *,
		#ds-shop-archive *::before,
		#ds-shop-archive *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; }
	}

	/* Branded page loader: visible only while the Shop document is loading. */
	#ds-shop-page-loader {
		position: fixed;
		inset: 0;
		z-index: 999999;
		display: grid;
		place-items: center;
		padding: 24px;
		background: #FAF7FF;
		opacity: 0;
		visibility: hidden;
		pointer-events: none;
		transition: opacity .28s ease, visibility .28s ease;
	}
	html.ds-shop-loading #ds-shop-page-loader {
		opacity: 1;
		visibility: visible;
		pointer-events: auto;
	}
	html.ds-shop-loaded #ds-shop-page-loader {
		opacity: 0;
		visibility: hidden;
		pointer-events: none;
	}
	#ds-shop-page-loader .ds-loader-brand {
		color: #2E1065;
		font: 400 27px/1.1 Georgia, serif;
		letter-spacing: -.025em;
	}
	#ds-shop-page-loader .ds-loader-subtitle {
		margin-top: 9px;
		color: #78658C;
		font: 700 9px/1.4 Manrope, sans-serif;
		letter-spacing: .2em;
		text-transform: uppercase;
	}
	#ds-shop-page-loader .ds-loader-spinner {
		width: 34px;
		height: 34px;
		margin: 0 auto 19px;
		border: 2px solid #E9DDF5;
		border-top-color: #6D28D9;
		border-right-color: #6D28D9;
		border-radius: 50%;
		animation: ds-shop-spin .8s linear infinite;
	}
	@keyframes ds-shop-spin { to { transform: rotate(360deg); } }
	@media (prefers-reduced-motion: reduce) {
		#ds-shop-page-loader { transition: none; }
		#ds-shop-page-loader .ds-loader-spinner { animation-duration: 1.8s; }
	}

</style>

<script>
	/* Set this before the page content is painted to avoid a loader flash. */
	document.documentElement.classList.add("ds-shop-loading");
</script>

<div id="ds-shop-page-loader" role="status" aria-live="polite" aria-label="Loading the Dr. Saffron shop">
	<div class="text-center">
		<div class="ds-loader-spinner" aria-hidden="true"></div>
		<div class="ds-loader-brand">Dr. Saffron</div>
		<div class="ds-loader-subtitle">Preparing your skincare ritual</div>
	</div>
</div>

<main id="ds-shop-archive" class="w-full overflow-x-clip bg-white font-sans text-[15px] leading-relaxed text-saffron-text antialiased">
	<?php if ( file_exists( $ds_banner_path ) ) : ?>
		<section class="ds-shop-banner" aria-label="<?php esc_attr_e( 'Dr. Saffron skincare collection', 'drsaffron' ); ?>">
			<img
				src="<?php echo esc_url( $ds_banner_uri ); ?>"
				alt="<?php esc_attr_e( 'Explore the Dr. Saffron skincare collection', 'drsaffron' ); ?>"
				width="900"
				height="345"
				fetchpriority="high"
				decoding="async"
			>
		</section>
	<?php endif; ?>

	<div class="mx-auto w-[min(1240px,calc(100%-64px))] pb-20 max-[900px]:w-[min(760px,calc(100%-40px))] max-[600px]:w-[calc(100%-28px)] max-[600px]:pb-14">
		<header class="mb-8 flex items-end justify-between gap-8 max-[600px]:mb-6 max-[600px]:block">
			<div class="max-w-[720px]">
				<div class="mb-3 inline-flex items-center gap-2 rounded-full border border-[#E9DDF5] bg-[#FBF8FE] px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-[.19em] text-saffron-purple">
					<span class="h-1.5 w-1.5 rounded-full bg-saffron-purple"></span>
					<?php esc_html_e( 'The Dr. Saffron edit', 'drsaffron' ); ?>
				</div>
				<h1 class="m-0 font-display text-[clamp(36px,5vw,62px)] font-normal leading-[1.04] tracking-[-.035em] text-saffron-dark max-[600px]:text-[39px]">
					<?php echo is_shop() ? esc_html__( 'A ritual, refined.', 'drsaffron' ) : esc_html( woocommerce_page_title( false ) ); ?>
				</h1>
				<p class="mt-3 max-w-[570px] text-[13px] leading-[1.8] text-saffron-muted max-[600px]:mt-2 max-[600px]:text-[12px]">
					<?php
					if ( is_product_category() && $ds_current_term instanceof WP_Term && ! empty( $ds_current_term->description ) ) {
						echo esc_html( wp_strip_all_tags( $ds_current_term->description ) );
					} else {
						esc_html_e( 'Thoughtfully chosen skincare essentials for the moments that make your everyday ritual.', 'drsaffron' );
					}
					?>
				</p>
			</div>
			<div class="pb-1 text-right max-[600px]:mt-4 max-[600px]:text-left">
				<span class="block text-[10px] font-extrabold uppercase tracking-[.16em] text-saffron-muted"><?php esc_html_e( 'Discover', 'drsaffron' ); ?></span>
				<span class="mt-1 block font-display text-[23px] leading-none text-saffron-dark"><?php esc_html_e( 'Your daily essentials', 'drsaffron' ); ?></span>
			</div>
		</header>

		<?php if ( ! empty( $ds_categories ) ) : ?>
			<nav class="mb-7 flex items-center gap-2 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" aria-label="<?php esc_attr_e( 'Shop product categories', 'drsaffron' ); ?>">
				<a
					class="ds-category-link <?php echo is_shop() ? 'is-active' : ''; ?>"
					href="<?php echo esc_url( $ds_shop_url ); ?>"
					<?php echo is_shop() ? 'aria-current="page"' : ''; ?>
				><?php esc_html_e( 'All products', 'drsaffron' ); ?></a>
				<?php foreach ( $ds_categories as $ds_category ) : ?>
					<?php
					$ds_category_link = get_term_link( $ds_category );
					if ( is_wp_error( $ds_category_link ) ) {
						continue;
					}
					$ds_category_active = $ds_current_term instanceof WP_Term && ( (int) $ds_current_term->term_id === (int) $ds_category->term_id || term_is_ancestor_of( $ds_category->term_id, $ds_current_term->term_id, 'product_cat' ) );
					?>
					<a
						class="ds-category-link <?php echo $ds_category_active ? 'is-active' : ''; ?>"
						href="<?php echo esc_url( $ds_category_link ); ?>"
						<?php echo $ds_category_active ? 'aria-current="page"' : ''; ?>
					><?php echo esc_html( $ds_category->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<div class="mb-7 flex min-h-[62px] items-center justify-between gap-5 rounded-2xl border border-[#EEE7F4] bg-[#FCFAFE] px-5 py-3 max-[600px]:mb-5 max-[600px]:min-h-0 max-[600px]:flex-col max-[600px]:items-stretch max-[600px]:gap-3 max-[600px]:px-3">
			<div class="flex items-center gap-3 max-[600px]:justify-between">
				<span class="text-[10px] font-extrabold uppercase tracking-[.14em] text-saffron-dark"><?php esc_html_e( 'The collection', 'drsaffron' ); ?></span>
				<span class="h-1 w-1 rounded-full bg-[#C9B4DC]"></span>
				<span class="text-xs text-saffron-muted"><?php woocommerce_result_count(); ?></span>
			</div>
			<div class="flex items-center gap-3 max-[600px]:w-full max-[600px]:justify-between">
				<label class="whitespace-nowrap text-[9px] font-extrabold uppercase tracking-[.15em] text-saffron-muted" for="orderby"><?php esc_html_e( 'Sort by', 'drsaffron' ); ?></label>
				<div class="max-[600px]:flex-1">
					<?php woocommerce_catalog_ordering(); ?>
				</div>
			</div>
		</div>

		<section class="ds-shop-products w-full" aria-label="<?php esc_attr_e( 'Dr. Saffron products', 'drsaffron' ); ?>">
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

<script id="dr-saffron-shop-loader-script">
(function () {
	"use strict";
	var html = document.documentElement;
	var loader = document.getElementById("ds-shop-page-loader");
	var finished = false;
	function finishLoading() {
		if (finished) return;
		finished = true;
		html.classList.remove("ds-shop-loading");
		html.classList.add("ds-shop-loaded");
		if (loader) loader.setAttribute("aria-hidden", "true");
		window.setTimeout(function () {
			if (loader && loader.parentNode) loader.parentNode.removeChild(loader);
			html.classList.remove("ds-shop-loaded");
		}, 350);
	}
	if (document.readyState === "complete") {
		window.setTimeout(finishLoading, 180);
	} else {
		window.addEventListener("load", function () {
			window.setTimeout(finishLoading, 180);
		}, { once: true });
	}
	window.addEventListener("pageshow", function (event) {
		if (event.persisted) finishLoading();
	});
	/* A failed third-party asset must never leave the page covered forever. */
	window.setTimeout(finishLoading, 10000);
})();
</script>

<?php
do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
