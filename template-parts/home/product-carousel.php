<?php
/**
 * Dr. Saffron — Premium product showcase (WooCommerce)
 * Place in: template-parts/home/product-carousel.php
 */

if (!defined('ABSPATH')) {
    exit;
}

$ds_loved_products = [];
$ds_loved_shop_url = function_exists('wc_get_page_permalink')
    ? wc_get_page_permalink('shop')
    : home_url('/shop/');

if (function_exists('wc_get_products')) {
    $ds_loved_featured = wc_get_products([
        'status'   => 'publish',
        'limit'    => 12,
        'featured' => true,
        'orderby'  => 'menu_order',
        'order'    => 'ASC',
    ]);

    $ds_loved_latest = wc_get_products([
        'status'  => 'publish',
        'limit'   => 12,
        'orderby' => 'date',
        'order'   => 'DESC',
    ]);

    // Feature featured products first, then fill the carousel with recent products.
    $ds_loved_seen_ids = [];

    foreach (array_merge($ds_loved_featured, $ds_loved_latest) as $ds_loved_product) {
        if (!$ds_loved_product instanceof WC_Product || !$ds_loved_product->is_visible()) {
            continue;
        }

        $ds_loved_id = $ds_loved_product->get_id();

        if (isset($ds_loved_seen_ids[$ds_loved_id])) {
            continue;
        }

        $ds_loved_products[] = $ds_loved_product;
        $ds_loved_seen_ids[$ds_loved_id] = true;

        if (count($ds_loved_products) >= 12) {
            break;
        }
    }

    if (!$ds_loved_shop_url) {
        $ds_loved_shop_url = home_url('/shop/');
    }

    if (!empty($ds_loved_products)) {
        wp_enqueue_script('wc-add-to-cart');
    }
}
?>

<?php if (!empty($ds_loved_products)) : ?>
<section class="ds-loved-section" id="ds-most-loved" aria-labelledby="ds-loved-title">
    <div class="ds-loved-container">
        <header class="ds-loved-header">
            <div class="ds-loved-heading-copy">
                <span class="ds-loved-eyebrow">THE DR. SAFFRON EDIT</span>
                <h2 id="ds-loved-title">Discover Your <span>Skincare Ritual.</span></h2>
                <p>Thoughtfully crafted essentials for your everyday skincare routine.</p>
            </div>

            <div class="ds-loved-header-actions">
                <a class="ds-loved-shop-link" href="<?php echo esc_url($ds_loved_shop_url); ?>">
                    Explore all products <span aria-hidden="true">↗</span>
                </a>
                <div class="ds-loved-controls" aria-label="Product carousel controls">
                    <button type="button" class="ds-loved-arrow ds-loved-prev" aria-label="Scroll to previous products" disabled>
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 12H5M12 19l-7-7 7-7" /></svg>
                    </button>
                    <button type="button" class="ds-loved-arrow ds-loved-next" aria-label="Scroll to next products">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14m-7-7 7 7-7 7" /></svg>
                    </button>
                </div>
            </div>
        </header>

        <div class="ds-loved-carousel">
            <div class="ds-loved-viewport" tabindex="0" role="region" aria-label="Dr. Saffron products. Swipe or use the arrow buttons to browse.">
                <div class="ds-loved-track">
                    <?php foreach ($ds_loved_products as $ds_loved_index => $ds_loved_product) : ?>
                        <?php
                        $ds_loved_id          = $ds_loved_product->get_id();
                        $ds_loved_name        = $ds_loved_product->get_name();
                        $ds_loved_url         = get_permalink($ds_loved_id);
                        $ds_loved_description = $ds_loved_product->get_short_description();

                        if (empty($ds_loved_description)) {
                            $ds_loved_description = $ds_loved_product->get_description();
                        }

                        $ds_loved_description = wp_trim_words(
                            wp_strip_all_tags($ds_loved_description),
                            14,
                            '…'
                        );

                        $ds_loved_image = $ds_loved_product->get_image(
                            'full',
                            [
                                'class'    => 'ds-loved-image',
                                'alt'      => $ds_loved_name,
                                'loading'  => $ds_loved_index === 0 ? 'eager' : 'lazy',
                                'decoding' => 'async',
                            ]
                        );

                        $ds_loved_rating       = (float) $ds_loved_product->get_average_rating();
                        $ds_loved_review_count = (int) $ds_loved_product->get_review_count();
                        $ds_loved_rating_html  = $ds_loved_review_count > 0
                            ? wc_get_rating_html($ds_loved_rating, $ds_loved_review_count)
                            : '';

                        $ds_loved_can_add = $ds_loved_product->is_purchasable()
                            && $ds_loved_product->is_in_stock();
                        $ds_loved_is_simple_ajax = $ds_loved_can_add
                            && $ds_loved_product->is_type('simple')
                            && $ds_loved_product->supports('ajax_add_to_cart');

                        if ($ds_loved_is_simple_ajax) {
                            $ds_loved_button_url  = $ds_loved_product->add_to_cart_url();
                            $ds_loved_button_text = __('Add to bag', 'drsaffron-custom');
                        } elseif ($ds_loved_can_add && $ds_loved_product->is_type('variable')) {
                            $ds_loved_button_url  = $ds_loved_url;
                            $ds_loved_button_text = __('Choose options', 'drsaffron-custom');
                        } else {
                            $ds_loved_button_url  = $ds_loved_url;
                            $ds_loved_button_text = __('View product', 'drsaffron-custom');
                        }

                        $ds_loved_button_classes = [
                            'button',
                            'ds-loved-cart-button',
                            'product_type_' . $ds_loved_product->get_type(),
                        ];

                        if ($ds_loved_is_simple_ajax) {
                            $ds_loved_button_classes[] = 'add_to_cart_button';
                            $ds_loved_button_classes[] = 'ajax_add_to_cart';
                        }

                        $ds_loved_badge = $ds_loved_product->is_on_sale()
                            ? __('On sale', 'drsaffron-custom')
                            : ($ds_loved_product->is_featured() ? __('Featured', 'drsaffron-custom') : '');
                        ?>

                        <article class="ds-loved-card">
                            <div class="ds-loved-media">
                                <a
                                    class="ds-loved-image-link"
                                    href="<?php echo esc_url($ds_loved_url); ?>"
                                    aria-label="<?php echo esc_attr(sprintf(__('View %s', 'drsaffron-custom'), $ds_loved_name)); ?>"
                                >
                                    <?php echo $ds_loved_image; // WooCommerce generates the product image markup. ?>
                                </a>

                                <?php if ($ds_loved_badge) : ?>
                                    <span class="ds-loved-badge<?php echo $ds_loved_product->is_on_sale() ? ' is-sale' : ''; ?>">
                                        <?php echo esc_html($ds_loved_badge); ?>
                                    </span>
                                <?php endif; ?>

                                <div class="ds-loved-cart-overlay">
                                    <a
                                        href="<?php echo esc_url($ds_loved_button_url); ?>"
                                        data-quantity="1"
                                        data-product_id="<?php echo esc_attr($ds_loved_id); ?>"
                                        data-product_sku="<?php echo esc_attr($ds_loved_product->get_sku()); ?>"
                                        class="<?php echo esc_attr(implode(' ', $ds_loved_button_classes)); ?>"
                                        rel="nofollow"
                                        aria-label="<?php echo esc_attr($ds_loved_button_text . ' — ' . $ds_loved_name); ?>"
                                    >
                                        <span><?php echo esc_html($ds_loved_button_text); ?></span>
                                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14m-7-7 7 7-7 7" /></svg>
                                    </a>
                                </div>
                            </div>

                            <div class="ds-loved-details">
                                <h3 class="ds-loved-name">
                                    <a href="<?php echo esc_url($ds_loved_url); ?>"><?php echo esc_html($ds_loved_name); ?></a>
                                </h3>

                                <?php if (!empty($ds_loved_description)) : ?>
                                    <p class="ds-loved-description"><?php echo esc_html($ds_loved_description); ?></p>
                                <?php endif; ?>

                                <div class="ds-loved-meta">
                                    <?php if ($ds_loved_review_count > 0 && $ds_loved_rating_html) : ?>
                                        <div class="ds-loved-rating" aria-label="<?php echo esc_attr(sprintf(__('%1$s out of 5 from %2$s reviews', 'drsaffron-custom'), number_format_i18n($ds_loved_rating, 1), number_format_i18n($ds_loved_review_count))); ?>">
                                            <span class="ds-loved-stars"><?php echo wp_kses_post($ds_loved_rating_html); ?></span>
                                            <span class="ds-loved-rating-number"><?php echo esc_html(number_format_i18n($ds_loved_rating, 1)); ?></span>
                                            <span class="ds-loved-review-count">(<?php echo esc_html(number_format_i18n($ds_loved_review_count)); ?>)</span>
                                        </div>
                                    <?php else : ?>
                                        <span class="ds-loved-no-rating">Discover the collection</span>
                                    <?php endif; ?>

                                    <div class="ds-loved-price"><?php echo wp_kses_post($ds_loved_product->get_price_html()); ?></div>
                                </div>

                                <!-- Mobile card action: visible without hover on touch devices. -->
                                <div class="ds-loved-mobile-cart">
                                    <a
                                        href="<?php echo esc_url($ds_loved_button_url); ?>"
                                        data-quantity="1"
                                        data-product_id="<?php echo esc_attr($ds_loved_id); ?>"
                                        data-product_sku="<?php echo esc_attr($ds_loved_product->get_sku()); ?>"
                                        class="button ds-loved-cart-button ds-loved-mobile-cart-button <?php echo esc_attr(implode(' ', array_diff($ds_loved_button_classes, ['button', 'ds-loved-cart-button']))); ?>"
                                        rel="nofollow"
                                        aria-label="<?php echo esc_attr($ds_loved_button_text . ' — ' . $ds_loved_name); ?>"
                                    >
                                        <span><?php echo esc_html($ds_loved_button_text); ?></span>
                                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14m-7-7 7 7-7 7" /></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="ds-loved-progress" aria-hidden="true"><span class="ds-loved-progress-bar"></span></div>
        </div>
    </div>
</section>

<div class="ds-loved-mobile-sticky" aria-label="Quick add to cart" aria-hidden="true">
    <div class="ds-loved-mobile-sticky-inner">
        <img class="ds-loved-sticky-image" src="" alt="" />
        <div class="ds-loved-sticky-info">
            <span class="ds-loved-sticky-name"></span>
            <span class="ds-loved-sticky-price"></span>
        </div>
        <a class="button ds-loved-cart-button ds-loved-sticky-button" href="#" rel="nofollow">
            <span><?php esc_html_e('Add to bag', 'drsaffron-custom'); ?></span>
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14m-7-7 7 7-7 7" /></svg>
        </a>
    </div>
</div>
<?php endif; ?>

<style>
/* DR. SAFFRON — PREMIUM PRODUCT SHOWCASE */
.ds-loved-section,
.ds-loved-section * { box-sizing: border-box; }

.ds-loved-section {
    --ds-violet: #6D28D9;
    --ds-violet-hover: #5B21B6;
    --ds-plum: #2E1065;
    --ds-text: #342344;
    --ds-muted: #78658C;
    --ds-border: #E9DDF5;
    --ds-soft: #FAF7FF;
    width: 100%;
    padding: clamp(58px, 7vw, 96px) 0;
    overflow: hidden;
    background: #fff;
}

.ds-loved-container { width: min(100% - 64px, 1380px); margin: 0 auto; }
.ds-loved-header { display: flex; align-items: flex-end; justify-content: space-between; gap: 28px; margin-bottom: 34px; }
.ds-loved-heading-copy { max-width: 690px; }
.ds-loved-eyebrow { display: inline-block; margin-bottom: 13px; color: var(--ds-violet); font: 700 10px/1.4 'Manrope', sans-serif; letter-spacing: 2.2px; text-transform: uppercase; }
.ds-loved-heading-copy h2 { margin: 0; color: var(--ds-plum); font: 400 clamp(34px, 4.2vw, 52px)/1.12 'DM Serif Display', Georgia, serif; letter-spacing: -.7px; }
.ds-loved-heading-copy h2 span { color: var(--ds-violet); }
.ds-loved-heading-copy p { max-width: 510px; margin: 14px 0 0; color: var(--ds-muted); font: 400 14px/1.8 'Manrope', sans-serif; }
.ds-loved-header-actions { display: flex; align-items: center; gap: 22px; flex: 0 0 auto; }
.ds-loved-shop-link { display: inline-flex; align-items: center; gap: 8px; color: var(--ds-violet); font: 700 12px/1.4 'Manrope', sans-serif; text-decoration: none; white-space: nowrap; transition: color .2s ease; }
.ds-loved-shop-link:hover { color: var(--ds-violet-hover); }
.ds-loved-shop-link span { font-size: 17px; transition: transform .2s ease; }
.ds-loved-shop-link:hover span { transform: translate(2px, -2px); }
.ds-loved-controls { display: flex; align-items: center; gap: 8px; }
.ds-loved-arrow { display: inline-flex; align-items: center; justify-content: center; width: 42px; height: 42px; padding: 0; border: 1px solid var(--ds-border); border-radius: 50%; background: #fff; color: var(--ds-plum); cursor: pointer; transition: background .2s ease, border-color .2s ease, color .2s ease, opacity .2s ease; }
.ds-loved-arrow svg, .ds-loved-cart-button svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
.ds-loved-arrow:hover:not(:disabled) { border-color: var(--ds-violet); background: var(--ds-violet); color: #fff; }
.ds-loved-arrow:disabled { opacity: .35; cursor: default; }

.ds-loved-viewport { width: 100%; overflow-x: auto; overflow-y: hidden; scrollbar-width: none; -ms-overflow-style: none; scroll-snap-type: x mandatory; scroll-behavior: smooth; overscroll-behavior-x: contain; -webkit-overflow-scrolling: touch; }
.ds-loved-viewport::-webkit-scrollbar { display: none; }
.ds-loved-viewport:focus-visible { outline: 2px solid var(--ds-violet); outline-offset: 5px; border-radius: 10px; }
.ds-loved-track { display: flex; align-items: stretch; gap: 24px; width: 100%; padding: 2px 0 8px; }
.ds-loved-card { display: flex; flex: 0 0 calc((100% - 72px) / 4); flex-direction: column; min-width: 0; overflow: visible; border: 0; border-radius: 0; background: transparent; scroll-snap-align: start; }
.ds-loved-card:hover { transform: none; box-shadow: none; }

.ds-loved-media { position: relative; isolation: isolate; display: flex; align-items: center; justify-content: center; overflow: hidden; aspect-ratio: 1 / 1; border-radius: 16px; background: var(--ds-soft); }
.ds-loved-image-link { display: flex; width: 100%; height: 100%; align-items: center; justify-content: center; padding: 0; text-decoration: none; }
/* Use the original image and contain it: never crop product packaging. */
.ds-loved-image { display: block; width: auto !important; height: auto !important; max-width: 100% !important; max-height: 100% !important; margin: 0 !important; object-fit: contain !important; object-position: center; transition: transform .45s cubic-bezier(.2,.7,.2,1); }
.ds-loved-card:hover .ds-loved-image { transform: scale(1.045); }
.ds-loved-badge { position: absolute; top: 13px; left: 13px; z-index: 2; display: inline-flex; align-items: center; min-height: 25px; padding: 5px 10px; border: 1px solid rgba(109, 40, 217, .12); border-radius: 30px; background: rgba(255, 255, 255, .92); color: var(--ds-plum); font: 700 9px/1 'Manrope', sans-serif; letter-spacing: .35px; }
.ds-loved-badge.is-sale { border-color: transparent; background: var(--ds-violet); color: #fff; }
.ds-loved-cart-overlay { position: absolute; right: 12px; bottom: 12px; left: 12px; z-index: 3; opacity: 0; visibility: hidden; pointer-events: none; transform: translateY(10px); transition: opacity .24s ease, visibility .24s ease, transform .24s ease; }
.ds-loved-cart-overlay .ds-loved-cart-button { margin: 0 !important; min-height: 46px; border-radius: 8px !important; box-shadow: 0 8px 24px rgba(46, 16, 101, .18); }
@media (hover: hover) and (pointer: fine) {
    .ds-loved-card:hover .ds-loved-cart-overlay,
    .ds-loved-card:focus-within .ds-loved-cart-overlay { opacity: 1; visibility: visible; pointer-events: auto; transform: translateY(0); }
}
.ds-loved-mobile-cart { display: none; }
@media (hover: none) and (min-width: 601px) {
    .ds-loved-cart-overlay { opacity: 1; visibility: visible; pointer-events: auto; transform: none; }
}

/* Product information sits directly below the image with no inset card padding. */
.ds-loved-details { display: flex; flex: 1; margin: 8px; flex-direction: column; align-items: stretch; padding: 0; margin-top: 15px; }
.ds-loved-name { margin: 0; color: var(--ds-text); font: 700 14px/1.45 'Manrope', sans-serif; letter-spacing: -.15px; }
.ds-loved-name a { color: inherit; text-decoration: none; transition: color .2s ease; }
.ds-loved-name a:hover { color: var(--ds-violet); }
.ds-loved-description { display: -webkit-box; min-height: 38px; margin: 7px 0 12px; overflow: hidden; color: var(--ds-muted); font: 400 11px/1.65 'Manrope', sans-serif; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
.ds-loved-meta { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 7px; min-height: 24px; margin-top: auto; }
.ds-loved-rating { display: inline-flex; align-items: center; flex-wrap: wrap; gap: 5px; color: var(--ds-muted); font: 500 10px/1.3 'Manrope', sans-serif; }
.ds-loved-stars { display: inline-flex; align-items: center; }
.ds-loved-stars .star-rating { float: none; width: 5.4em; height: 1em; margin: 0; color: #C084FC; font-size: 11px; line-height: 1; }
.ds-loved-stars .star-rating::before { color: #E9DDF5; }
.ds-loved-stars .star-rating span::before { color: #9B5DE5; }
.ds-loved-rating-number { color: var(--ds-text); font-weight: 700; }
.ds-loved-review-count { color: var(--ds-muted); }
.ds-loved-no-rating { color: #927FA5; font: 500 10px/1.3 'Manrope', sans-serif; }
.ds-loved-price { color: var(--ds-plum); font: 800 15px/1.35 'Manrope', sans-serif; white-space: nowrap; }
.ds-loved-price del { margin-right: 5px; color: #9A8BA7; font-size: 11px; font-weight: 400; }
.ds-loved-price ins { color: var(--ds-violet); text-decoration: none; }
.ds-loved-cart-button { display: flex !important; align-items: center; justify-content: center; gap: 10px; width: 100%; min-height: 32px; margin: 0 !important; border-radius: 7px !important; background: var(--ds-violet) !important; color: #fff !important; font: 700 11px/1.3 'Manrope', sans-serif !important; text-align: center; text-decoration: none !important; transition: background .2s ease, border-color .2s ease, transform .2s ease; }
.ds-loved-cart-button:hover { border-color: var(--ds-violet-hover) !important; background: var(--ds-violet-hover) !important; color: #fff !important; }
.ds-loved-cart-button svg { width: 15px; height: 15px; }
.ds-loved-cart-button.loading { opacity: .65; pointer-events: none; }
.ds-loved-cart-button.added { border-color: #4F7D61 !important; background: #4F7D61 !important; }
.ds-loved-progress { height: 2px; margin-top: 22px; overflow: hidden; border-radius: 5px; background: #F0E8F7; }
.ds-loved-progress-bar { display: block; width: 0; height: 100%; border-radius: inherit; background: var(--ds-violet); transition: width .18s ease; }

/* Mobile sticky purchase bar is activated only while this showcase is on screen. */
.ds-loved-mobile-sticky { display: none; }

@media (max-width: 1180px) {
    .ds-loved-card { flex-basis: calc((100% - 40px) / 3); }
    .ds-loved-container { width: min(100% - 48px, 1380px); }
}
@media (max-width: 820px) {
    .ds-loved-section { padding: 60px 0; }
    .ds-loved-header { align-items: flex-start; }
    .ds-loved-header-actions { flex-direction: column-reverse; align-items: flex-end; gap: 14px; }
    .ds-loved-card { flex-basis: calc((100% - 18px) / 2); }
    .ds-loved-track { gap: 18px; }
}
@media (max-width: 600px) {
    .ds-loved-section { padding: 16px 0 16px; }
    .ds-loved-container { width: calc(100% - 36px); }
    .ds-loved-header { display: block; margin-bottom: 23px; }
    .ds-loved-eyebrow { margin-bottom: 10px; font-size: 9px; letter-spacing: 1.8px; }
    .ds-loved-heading-copy h2 { max-width: 440px; font-size: clamp(31px, 8.5vw, 39px); line-height: 1.12; }
    .ds-loved-heading-copy p { max-width: 340px; margin-top: 10px; font-size: 12px; line-height: 1.7; }
    .ds-loved-header-actions { flex-direction: row; align-items: center; justify-content: space-between; gap: 12px; margin-top: 18px; }
    .ds-loved-shop-link { font-size: 11px; }
    .ds-loved-controls { gap: 7px; }
    .ds-loved-arrow { width: 36px; height: 36px; }
    .ds-loved-arrow svg { width: 15px; height: 15px; }
    .ds-loved-track { gap: 13px; }
    .ds-loved-card { flex-basis: 79%; border-radius: 0; }
    .ds-loved-media { border-radius: 13px; }
    .ds-loved-image-link { padding: 0; }
    .ds-loved-image { max-width: 100% !important; max-height: 100% !important; }
    .ds-loved-badge { top: 10px; left: 10px; min-height: 23px; padding: 5px 8px; font-size: 8px; }
    .ds-loved-cart-overlay { display: none; }
    .ds-loved-details { padding: 0; margin-top: 12px; }
    .ds-loved-name { font-size: 13px; }
    .ds-loved-description { min-height: 34px; margin: 6px 0 9px; font-size: 10px; }
    .ds-loved-rating { gap: 4px; font-size: 9px; }
    .ds-loved-stars .star-rating { font-size: 10px; }
    .ds-loved-no-rating { font-size: 9px; }
    .ds-loved-price { font-size: 14px; }
    .ds-loved-price del { font-size: 10px; }
    .ds-loved-mobile-cart { display: block; margin-top: 12px; }
    .ds-loved-mobile-cart-button { min-height: 40px; font-size: 10px !important; }
    .ds-loved-progress { margin-top: 17px; }

    /* Fixed mobile Add to Bag bar. Safe-area padding supports iPhone home indicators. */
    .ds-loved-mobile-sticky {
        position: fixed;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 99999;
        display: block;
        padding: 10px 14px calc(10px + env(safe-area-inset-bottom, 0px));
        border-top: 1px solid rgba(233, 221, 245, .95);
        background: rgba(255, 255, 255, .97);
        box-shadow: 0 -8px 28px rgba(46, 16, 101, .10);
        -webkit-backdrop-filter: blur(14px);
        backdrop-filter: blur(14px);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(110%);
        transition: opacity .22s ease, visibility .22s ease, transform .22s ease;
    }
    .ds-loved-mobile-sticky.is-visible {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0);
    }
    .ds-loved-mobile-sticky-inner {
        display: flex;
        align-items: center;
        gap: 10px;
        width: min(100%, 560px);
        margin: 0 auto;
    }
    .ds-loved-sticky-image {
        display: block;
        flex: 0 0 46px;
        width: 46px;
        height: 46px;
        padding: 3px;
        border: 1px solid var(--ds-border);
        border-radius: 8px;
        background: var(--ds-soft);
        object-fit: contain;
    }
    .ds-loved-sticky-info { display: flex; flex: 1 1 auto; flex-direction: column; min-width: 0; gap: 3px; }
    .ds-loved-sticky-name { overflow: hidden; color: var(--ds-plum); font: 700 10px/1.35 'Manrope', sans-serif; text-overflow: ellipsis; white-space: nowrap; }
    .ds-loved-sticky-price { overflow: hidden; color: var(--ds-violet); font: 800 12px/1.3 'Manrope', sans-serif; text-overflow: ellipsis; white-space: nowrap; }
    .ds-loved-sticky-price del { margin-right: 4px; color: #9A8BA7; font-size: 9px; font-weight: 400; }
    .ds-loved-sticky-price ins { text-decoration: none; }
    .ds-loved-sticky-button {
        flex: 0 0 auto;
        width: auto !important;
        min-width: 112px;
        min-height: 42px;
        margin: 0 !important;
        padding: 10px 12px !important;
        border-radius: 7px !important;
        font-size: 10px !important;
        white-space: nowrap;
    }
    .ds-loved-sticky-button svg { width: 13px; height: 13px; }
}
@media (max-width: 360px) {
    .ds-loved-container { width: calc(100% - 28px); }
    .ds-loved-card { flex-basis: 86%; }
}
@media (prefers-reduced-motion: reduce) {
    .ds-loved-section *, .ds-loved-section *::before, .ds-loved-section *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; }
}
</style>

<script>
(function () {
    'use strict';

    function initDsLovedCarousel() {
        document.querySelectorAll('.ds-loved-section').forEach(function (section) {
            if (section.dataset.carouselInitialized === 'true') return;

            var viewport = section.querySelector('.ds-loved-viewport');
            var track = section.querySelector('.ds-loved-track');
            var previous = section.querySelector('.ds-loved-prev');
            var next = section.querySelector('.ds-loved-next');
            var progress = section.querySelector('.ds-loved-progress-bar');
            var sticky = section.nextElementSibling && section.nextElementSibling.classList.contains('ds-loved-mobile-sticky')
                ? section.nextElementSibling
                : null;

            if (!viewport || !track || !previous || !next || !progress) return;
            section.dataset.carouselInitialized = 'true';

            var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var cards = Array.prototype.slice.call(track.querySelectorAll('.ds-loved-card'));
            var stickyImage = sticky ? sticky.querySelector('.ds-loved-sticky-image') : null;
            var stickyName = sticky ? sticky.querySelector('.ds-loved-sticky-name') : null;
            var stickyPrice = sticky ? sticky.querySelector('.ds-loved-sticky-price') : null;
            var stickyButton = sticky ? sticky.querySelector('.ds-loved-sticky-button') : null;
            var stickyFrame = null;

            function getStep() {
                var card = track.querySelector('.ds-loved-card');
                if (!card) return viewport.clientWidth;
                var styles = window.getComputedStyle(track);
                var gap = parseFloat(styles.columnGap || styles.gap) || 0;
                return card.getBoundingClientRect().width + gap;
            }

            function updateControls() {
                var maxScroll = Math.max(0, viewport.scrollWidth - viewport.clientWidth);
                var current = Math.max(0, Math.min(viewport.scrollLeft, maxScroll));
                previous.disabled = current <= 2;
                next.disabled = maxScroll <= 2 || current >= maxScroll - 2;
                progress.style.width = maxScroll > 2 ? ((current / maxScroll) * 100) + '%' : '100%';
            }

            function getActiveCard() {
                if (!cards.length) return null;
                var viewportRect = viewport.getBoundingClientRect();
                var center = viewportRect.left + (viewportRect.width / 2);
                var active = cards[0];
                var shortestDistance = Infinity;

                cards.forEach(function (card) {
                    var rect = card.getBoundingClientRect();
                    var cardCenter = rect.left + (rect.width / 2);
                    var distance = Math.abs(center - cardCenter);
                    if (distance < shortestDistance) {
                        shortestDistance = distance;
                        active = card;
                    }
                });
                return active;
            }

            function syncStickyContent(card) {
                if (!sticky || !stickyButton || !card) return;
                var sourceButton = card.querySelector('.ds-loved-cart-button');
                var image = card.querySelector('.ds-loved-image');
                var name = card.querySelector('.ds-loved-name');
                var price = card.querySelector('.ds-loved-price');
                if (!sourceButton) return;

                // Keep WooCommerce's product type and AJAX classes so simple products
                // still use the native add-to-cart handler; variable products open options.
                stickyButton.className = sourceButton.className + ' ds-loved-sticky-button';
                stickyButton.href = sourceButton.getAttribute('href') || '#';
                ['data-quantity', 'data-product_id', 'data-product_sku', 'rel', 'aria-label'].forEach(function (attribute) {
                    var value = sourceButton.getAttribute(attribute);
                    if (value === null) stickyButton.removeAttribute(attribute);
                    else stickyButton.setAttribute(attribute, value);
                });
                // Clear jQuery's cached data so WooCommerce reads the currently
                // selected product after the shopper swipes to another card.
                if (window.jQuery) {
                    window.jQuery(stickyButton).removeData('quantity').removeData('product_id').removeData('product_sku');
                }
                stickyButton.innerHTML = sourceButton.innerHTML;

                if (image && stickyImage) {
                    stickyImage.src = image.currentSrc || image.src;
                    stickyImage.alt = image.alt || '';
                }
                if (name && stickyName) stickyName.textContent = name.textContent.trim();
                if (price && stickyPrice) stickyPrice.innerHTML = price.innerHTML;
            }

            function updateSticky() {
                if (!sticky) return;
                var isMobile = window.matchMedia('(max-width: 600px)').matches;
                var sectionRect = section.getBoundingClientRect();
                var sectionVisible = sectionRect.bottom > 80 && sectionRect.top < window.innerHeight - 40;
                var shouldShow = isMobile && sectionVisible;

                if (shouldShow) {
                    syncStickyContent(getActiveCard());
                    sticky.classList.add('is-visible');
                    sticky.setAttribute('aria-hidden', 'false');
                } else {
                    sticky.classList.remove('is-visible');
                    sticky.setAttribute('aria-hidden', 'true');
                }
            }

            function scheduleStickyUpdate() {
                if (stickyFrame) return;
                stickyFrame = window.requestAnimationFrame(function () {
                    stickyFrame = null;
                    updateSticky();
                });
            }

            previous.addEventListener('click', function () {
                viewport.scrollBy({ left: -getStep(), behavior: reducedMotion ? 'auto' : 'smooth' });
            });

            next.addEventListener('click', function () {
                viewport.scrollBy({ left: getStep(), behavior: reducedMotion ? 'auto' : 'smooth' });
            });

            viewport.addEventListener('scroll', function () {
                updateControls();
                scheduleStickyUpdate();
            }, { passive: true });
            window.addEventListener('scroll', scheduleStickyUpdate, { passive: true });
            window.addEventListener('resize', function () {
                updateControls();
                scheduleStickyUpdate();
            }, { passive: true });

            if ('ResizeObserver' in window) {
                var resizeObserver = new ResizeObserver(function () {
                    updateControls();
                    scheduleStickyUpdate();
                });
                resizeObserver.observe(viewport);
                resizeObserver.observe(track);
            }

            requestAnimationFrame(function () {
                updateControls();
                updateSticky();
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDsLovedCarousel, { once: true });
    } else {
        initDsLovedCarousel();
    }
})();
</script>
