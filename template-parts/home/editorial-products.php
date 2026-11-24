<?php
/**
 * Dr. Saffron — Auto-rotating editorial product showcase (WooCommerce)
 * Location: template-parts/home/editorial-products.php
 */

if (!defined('ABSPATH')) {
    exit;
}

$ds_edit_products = [];
$ds_edit_shop_url = function_exists('wc_get_page_permalink')
    ? wc_get_page_permalink('shop')
    : home_url('/shop/');

if (function_exists('wc_get_products')) {
    $ds_edit_featured_products = wc_get_products([
        'status'   => 'publish',
        'limit'    => 8,
        'featured' => true,
        'orderby'  => 'menu_order',
        'order'    => 'ASC',
    ]);

    if (count($ds_edit_featured_products) < 4) {
        $ds_edit_latest_products = wc_get_products([
            'status'  => 'publish',
            'limit'   => 8,
            'orderby' => 'date',
            'order'   => 'DESC',
        ]);

        $ds_edit_seen_ids = array_map(
            static function ($product) {
                return $product->get_id();
            },
            $ds_edit_featured_products
        );

        foreach ($ds_edit_latest_products as $ds_edit_latest_product) {
            if (!$ds_edit_latest_product instanceof WC_Product) {
                continue;
            }

            if (!in_array($ds_edit_latest_product->get_id(), $ds_edit_seen_ids, true)) {
                $ds_edit_featured_products[] = $ds_edit_latest_product;
                $ds_edit_seen_ids[] = $ds_edit_latest_product->get_id();
            }

            if (count($ds_edit_featured_products) >= 4) {
                break;
            }
        }
    }

    foreach ($ds_edit_featured_products as $ds_edit_product_candidate) {
        if (
            $ds_edit_product_candidate instanceof WC_Product &&
            $ds_edit_product_candidate->is_visible()
        ) {
            $ds_edit_products[] = $ds_edit_product_candidate;
        }

        if (count($ds_edit_products) >= 4) {
            break;
        }
    }

    if (!$ds_edit_shop_url) {
        $ds_edit_shop_url = home_url('/shop/');
    }

    if (!empty($ds_edit_products)) {
        wp_enqueue_script('wc-add-to-cart');
    }
}

/**
 * Return a WooCommerce-compatible action for a product.
 * Simple products use WooCommerce AJAX where supported. Products that need
 * options (such as variable products) link to their product page.
 */
$ds_edit_get_button = static function ($product) {
    $is_available = $product->is_purchasable() && $product->is_in_stock();
    $is_simple_ajax = $is_available
        && $product->is_type('simple')
        && $product->supports('ajax_add_to_cart');

    if (!$is_available) {
        $url = get_permalink($product->get_id());
        $button_text = __('View product', 'woocommerce');
    } elseif ($is_simple_ajax) {
        $url = $product->add_to_cart_url();
        $button_text = __('Add to bag', 'drsaffron-custom');
    } else {
        $url = get_permalink($product->get_id());
        $button_text = $product->is_type('variable')
            ? __('Choose options', 'woocommerce')
            : $product->add_to_cart_text();
    }

    $classes = [
        'button',
        'ds-edit-cart-button',
        'product_type_' . $product->get_type(),
    ];

    if ($is_simple_ajax) {
        $classes[] = 'add_to_cart_button';
        $classes[] = 'ajax_add_to_cart';
    }

    return [
        'url'     => $url,
        'text'    => $button_text,
        'classes' => implode(' ', $classes),
    ];
};
?>

<?php if (!empty($ds_edit_products)) : ?>
    <section
        class="ds-editorial-section"
        id="ds-editorial-products"
        aria-labelledby="ds-editorial-title"
        data-interval="5000"
    >
        <div class="ds-editorial-container">
            <header class="ds-editorial-header">
                <div class="ds-editorial-heading-copy">
                    <span class="ds-editorial-eyebrow">THE DR. SAFFRON EDIT</span>
                    <h2 id="ds-editorial-title">Find Your <span>Skin Essential.</span></h2>
                    <p>Thoughtfully selected skincare essentials to elevate your everyday routine.</p>
                </div>

                <a class="ds-editorial-shop-link" href="<?php echo esc_url($ds_edit_shop_url); ?>">
                    <span><?php esc_html_e('Explore all products', 'drsaffron-custom'); ?></span>
                    <span class="ds-editorial-link-icon" aria-hidden="true">↗</span>
                </a>
            </header>

            <div class="ds-editorial-carousel" data-editorial-carousel>
                <div class="ds-editorial-stage" aria-live="off">
                    <?php foreach ($ds_edit_products as $ds_edit_index => $ds_edit_product) : ?>
                        <?php
                        $ds_edit_id = $ds_edit_product->get_id();
                        $ds_edit_url = get_permalink($ds_edit_id);
                        $ds_edit_button = $ds_edit_get_button($ds_edit_product);
                        $ds_edit_description = $ds_edit_product->get_short_description();

                        if (empty($ds_edit_description)) {
                            $ds_edit_description = $ds_edit_product->get_description();
                        }

                        $ds_edit_description = wp_trim_words(
                            wp_strip_all_tags($ds_edit_description),
                            24,
                            '…'
                        );

                        $ds_edit_rating = (float) $ds_edit_product->get_average_rating();
                        $ds_edit_reviews = (int) $ds_edit_product->get_review_count();
                        $ds_edit_rating_html = $ds_edit_reviews > 0
                            ? wc_get_rating_html($ds_edit_rating, $ds_edit_reviews)
                            : '';
                        $ds_edit_slide_active = $ds_edit_index === 0;
                        ?>

                        <article
                            class="ds-editorial-slide<?php echo $ds_edit_slide_active ? ' is-active' : ''; ?>"
                            data-slide-index="<?php echo esc_attr((string) $ds_edit_index); ?>"
                            aria-hidden="<?php echo $ds_edit_slide_active ? 'false' : 'true'; ?>"
                            <?php echo $ds_edit_slide_active ? '' : 'inert'; ?>
                        >
                            <a
                                class="ds-editorial-slide-media"
                                href="<?php echo esc_url($ds_edit_url); ?>"
                                aria-label="<?php echo esc_attr(sprintf(__('View %s', 'drsaffron-custom'), $ds_edit_product->get_name())); ?>"
                                tabindex="<?php echo $ds_edit_slide_active ? '0' : '-1'; ?>"
                            >
                                <?php
                                // Full source image with contain styling keeps the complete packaging visible.
                                echo $ds_edit_product->get_image(
                                    'full',
                                    [
                                        'class'    => 'ds-editorial-slide-image',
                                        'alt'      => $ds_edit_product->get_name(),
                                        'loading'  => $ds_edit_index === 0 ? 'eager' : 'lazy',
                                        'decoding' => 'async',
                                    ]
                                );
                                ?>

                                <?php if ($ds_edit_product->is_on_sale()) : ?>
                                    <span class="ds-editorial-badge is-sale"><?php esc_html_e('Special price', 'drsaffron-custom'); ?></span>
                                <?php elseif ($ds_edit_product->is_featured()) : ?>
                                    <span class="ds-editorial-badge"><?php esc_html_e('Featured formula', 'drsaffron-custom'); ?></span>
                                <?php endif; ?>

                                <span class="ds-editorial-image-caption" aria-hidden="true">
                                    <span><?php esc_html_e('DR. SAFFRON', 'drsaffron-custom'); ?></span>
                                    <span><?php echo esc_html(sprintf('%02d', $ds_edit_index + 1)); ?></span>
                                </span>
                            </a>

                            <div class="ds-editorial-slide-content">
                                <div class="ds-editorial-slide-topline">
                                    <span class="ds-editorial-product-kicker"><?php esc_html_e('CURATED FOR YOUR SKIN', 'drsaffron-custom'); ?></span>
                                    <span class="ds-editorial-slide-number">
                                        <?php echo esc_html(sprintf('%02d', $ds_edit_index + 1)); ?>
                                        <span>/ <?php echo esc_html(sprintf('%02d', count($ds_edit_products))); ?></span>
                                    </span>
                                </div>

                                <div class="ds-editorial-slide-copy">
                                    <h3>
                                        <a href="<?php echo esc_url($ds_edit_url); ?>" tabindex="<?php echo $ds_edit_slide_active ? '0' : '-1'; ?>">
                                            <?php echo esc_html($ds_edit_product->get_name()); ?>
                                        </a>
                                    </h3>

                                    <?php if (!empty($ds_edit_description)) : ?>
                                        <p class="ds-editorial-description"><?php echo esc_html($ds_edit_description); ?></p>
                                    <?php endif; ?>

                                    <?php if ($ds_edit_reviews > 0 && $ds_edit_rating_html) : ?>
                                        <div class="ds-editorial-rating" aria-label="<?php echo esc_attr(sprintf(__('%1$s out of 5 from %2$s reviews', 'drsaffron-custom'), number_format_i18n($ds_edit_rating, 1), number_format_i18n($ds_edit_reviews))); ?>">
                                            <span class="ds-editorial-stars"><?php echo wp_kses_post($ds_edit_rating_html); ?></span>
                                            <span class="ds-editorial-rating-value"><?php echo esc_html(number_format_i18n($ds_edit_rating, 1)); ?></span>
                                            <span class="ds-editorial-review-count"><?php echo esc_html(sprintf('(%s)', number_format_i18n($ds_edit_reviews))); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="ds-editorial-slide-bottom">
                                    <div class="ds-editorial-price"><?php echo wp_kses_post($ds_edit_product->get_price_html()); ?></div>

                                    <div class="ds-editorial-actions">
                                        <a
                                            href="<?php echo esc_url($ds_edit_button['url']); ?>"
                                            data-quantity="1"
                                            data-product_id="<?php echo esc_attr($ds_edit_id); ?>"
                                            data-product_sku="<?php echo esc_attr($ds_edit_product->get_sku()); ?>"
                                            class="<?php echo esc_attr($ds_edit_button['classes']); ?>"
                                            rel="nofollow"
                                            aria-label="<?php echo esc_attr($ds_edit_button['text'] . ' ' . $ds_edit_product->get_name()); ?>"
                                            tabindex="<?php echo $ds_edit_slide_active ? '0' : '-1'; ?>"
                                        >
                                            <span><?php echo esc_html($ds_edit_button['text']); ?></span>
                                            <span class="ds-editorial-button-arrow" aria-hidden="true">→</span>
                                        </a>

                                        <a class="ds-editorial-view-link" href="<?php echo esc_url($ds_edit_url); ?>" tabindex="<?php echo $ds_edit_slide_active ? '0' : '-1'; ?>">
                                            <?php esc_html_e('Discover product', 'drsaffron-custom'); ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if (count($ds_edit_products) > 1) : ?>
                    <div class="ds-editorial-controls" aria-label="Product showcase controls">
                        <div class="ds-editorial-controls-left">
                            <button type="button" class="ds-editorial-control ds-editorial-prev" aria-label="Previous product">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 12H5M12 19l-7-7 7-7" /></svg>
                            </button>
                            <button type="button" class="ds-editorial-control ds-editorial-next" aria-label="Next product">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14m-7-7 7 7-7 7" /></svg>
                            </button>
                            <button type="button" class="ds-editorial-control ds-editorial-toggle" aria-label="Pause automatic product rotation" aria-pressed="false">
                                <svg class="ds-editorial-pause-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5v14M16 5v14" /></svg>
                                <svg class="ds-editorial-play-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m8 5 11 7-11 7z" /></svg>
                            </button>
                        </div>

                        <div class="ds-editorial-pagination" aria-label="Choose a product">
                            <?php foreach ($ds_edit_products as $ds_edit_dot_index => $ds_edit_dot_product) : ?>
                                <button
                                    type="button"
                                    class="ds-editorial-dot<?php echo $ds_edit_dot_index === 0 ? ' is-active' : ''; ?>"
                                    data-go-to="<?php echo esc_attr((string) $ds_edit_dot_index); ?>"
                                    aria-label="<?php echo esc_attr(sprintf(__('Show product %d', 'drsaffron-custom'), $ds_edit_dot_index + 1)); ?>"
                                    aria-current="<?php echo $ds_edit_dot_index === 0 ? 'true' : 'false'; ?>"
                                ></button>
                            <?php endforeach; ?>
                        </div>

                        <div class="ds-editorial-timer" aria-hidden="true">
                            <span class="ds-editorial-timer-fill"></span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<style>
/* =========================================================
   DR. SAFFRON — AUTO-ROTATING PRODUCT EDITORIAL
   Modern responsive experience, no visible card borders.
========================================================= */
.ds-editorial-section,
.ds-editorial-section * {
    box-sizing: border-box;
}

.ds-editorial-section {
    --ds-editorial-violet: #6D28D9;
    --ds-editorial-violet-hover: #5B21B6;
    --ds-editorial-plum: #2E1065;
    --ds-editorial-text: #342344;
    --ds-editorial-muted: #78658C;
    --ds-editorial-soft: #FAF7FF;
    --ds-editorial-orchid: #E9D5FF;
    width: 100%;
    margin: 0;
    padding: clamp(56px, 7vw, 96px) 0;
    overflow: hidden;
    background: #fff;
}

.ds-editorial-container {
    width: min(100% - 72px, 1380px);
    margin-inline: auto;
}

.ds-editorial-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 28px;
    margin-bottom: clamp(24px, 3vw, 38px);
}

.ds-editorial-heading-copy {
    max-width: 720px;
}

.ds-editorial-eyebrow {
    display: inline-block;
    margin-bottom: 12px;
    color: var(--ds-editorial-violet);
    font: 700 10px/1.4 'Manrope', sans-serif;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.ds-editorial-heading-copy h2 {
    margin: 0;
    color: var(--ds-editorial-plum);
    font: 400 clamp(34px, 4.3vw, 54px)/1.12 'DM Serif Display', Georgia, serif;
    letter-spacing: -.7px;
}

.ds-editorial-heading-copy h2 span {
    color: var(--ds-editorial-violet);
}

.ds-editorial-heading-copy p {
    max-width: 520px;
    margin: 13px 0 0;
    color: var(--ds-editorial-muted);
    font: 400 14px/1.8 'Manrope', sans-serif;
}

.ds-editorial-shop-link {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    flex: 0 0 auto;
    color: var(--ds-editorial-violet);
    font: 700 12px/1.4 'Manrope', sans-serif;
    text-decoration: none;
    transition: color .2s ease;
}

.ds-editorial-shop-link:hover {
    color: var(--ds-editorial-violet-hover);
}

.ds-editorial-link-icon {
    font-size: 18px;
    transition: transform .2s ease;
}

.ds-editorial-shop-link:hover .ds-editorial-link-icon {
    transform: translate(2px, -2px);
}

/* One full-width stage; all product slides occupy the same grid cell. */
.ds-editorial-stage {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    align-items: stretch;
    overflow: hidden;
    border-radius: 24px;
    background: var(--ds-editorial-soft);
    box-shadow: 0 18px 55px rgba(46, 16, 101, .055);
}

.ds-editorial-slide {
    grid-area: 1 / 1;
    display: grid;
    grid-template-columns: minmax(0, 1.03fr) minmax(0, .97fr);
    min-width: 0;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translateX(22px);
    transition: opacity .45s ease, transform .45s ease, visibility .45s ease;
}

.ds-editorial-slide.is-active {
    z-index: 1;
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateX(0);
}

.ds-editorial-slide-media {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-width: 0;
    min-height: 490px;
    overflow: hidden;
    padding: clamp(24px, 4vw, 58px);
    background: #F1E8F8;
    text-decoration: none;
}

/* Complete product image: never crop the bottle or packaging. */
.ds-editorial-slide-image {
    display: block;
    width: 100% !important;
    height: 100% !important;
    max-width: 100% !important;
    max-height: 100% !important;
    margin: 0 !important;
    object-fit: contain !important;
    object-position: center;
    transition: transform .55s cubic-bezier(.2, .7, .2, 1);
}

.ds-editorial-slide.is-active:hover .ds-editorial-slide-image {
    transform: scale(1.035);
}

.ds-editorial-badge {
    position: absolute;
    top: 20px;
    left: 20px;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    min-height: 28px;
    padding: 7px 11px;
    border-radius: 30px;
    background: rgba(255, 255, 255, .9);
    color: var(--ds-editorial-plum);
    font: 700 9px/1 'Manrope', sans-serif;
    letter-spacing: .65px;
    text-transform: uppercase;
}

.ds-editorial-badge.is-sale {
    background: var(--ds-editorial-violet);
    color: #fff;
}

.ds-editorial-image-caption {
    position: absolute;
    right: 22px;
    bottom: 18px;
    left: 22px;
    display: flex;
    justify-content: space-between;
    color: rgba(46, 16, 101, .58);
    font: 700 8px/1.2 'Manrope', sans-serif;
    letter-spacing: 1.5px;
}

.ds-editorial-slide-content {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-width: 0;
    padding: clamp(28px, 4vw, 64px);
    background: var(--ds-editorial-soft);
}

.ds-editorial-slide-topline {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
}

.ds-editorial-product-kicker {
    color: var(--ds-editorial-violet);
    font: 700 9px/1.4 'Manrope', sans-serif;
    letter-spacing: 1.8px;
}

.ds-editorial-slide-number {
    flex: 0 0 auto;
    color: var(--ds-editorial-plum);
    font: 700 13px/1 'Manrope', sans-serif;
    letter-spacing: .4px;
}

.ds-editorial-slide-number span {
    color: #A494B5;
    font-weight: 500;
}

.ds-editorial-slide-copy {
    max-width: 500px;
    margin-block: auto;
    padding: 42px 0;
}

.ds-editorial-slide-copy h3 {
    margin: 0;
    color: var(--ds-editorial-plum);
    font: 400 clamp(30px, 3.1vw, 44px)/1.16 'DM Serif Display', Georgia, serif;
    overflow-wrap: anywhere;
}

.ds-editorial-slide-copy h3 a {
    color: inherit;
    text-decoration: none;
    transition: color .2s ease;
}

.ds-editorial-slide-copy h3 a:hover {
    color: var(--ds-editorial-violet);
}

.ds-editorial-description {
    max-width: 450px;
    margin: 16px 0 0;
    color: var(--ds-editorial-muted);
    font: 400 13px/1.8 'Manrope', sans-serif;
}

.ds-editorial-rating {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 20px;
    color: var(--ds-editorial-muted);
    font: 500 11px/1.4 'Manrope', sans-serif;
}

.ds-editorial-stars {
    display: inline-flex;
    align-items: center;
}

.ds-editorial-stars .star-rating {
    float: none;
    margin: 0;
    color: #C084FC;
    font-size: 12px;
}

.ds-editorial-stars .star-rating::before {
    color: #E9D5FF;
}

.ds-editorial-stars .star-rating span::before {
    color: var(--ds-editorial-violet);
}

.ds-editorial-rating-value {
    color: var(--ds-editorial-text);
    font-weight: 700;
}

.ds-editorial-review-count {
    color: var(--ds-editorial-muted);
}

.ds-editorial-slide-bottom {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 17px;
}

.ds-editorial-price {
    color: var(--ds-editorial-plum);
    font: 800 25px/1.3 'Manrope', sans-serif;
}

.ds-editorial-price del {
    margin-right: 8px;
    color: #9A8BA7;
    font-size: .65em;
    font-weight: 400;
}

.ds-editorial-price ins {
    color: var(--ds-editorial-violet);
    text-decoration: none;
}

.ds-editorial-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.ds-editorial-section .ds-edit-cart-button {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    gap: 12px;
    min-width: 160px;
    min-height: 48px;
    margin: 0 !important;
    padding: 13px 20px !important;
    border: 0 !important;
    border-radius: 8px !important;
    background: var(--ds-editorial-violet) !important;
    color: #fff !important;
    font: 700 12px/1.3 'Manrope', sans-serif !important;
    text-align: center;
    text-decoration: none !important;
    transition: background .2s ease, transform .2s ease;
}

.ds-editorial-section .ds-edit-cart-button:hover {
    transform: translateY(-2px);
    background: var(--ds-editorial-violet-hover) !important;
    color: #fff !important;
}

.ds-editorial-button-arrow {
    font-size: 18px;
    line-height: 1;
    transition: transform .2s ease;
}

.ds-editorial-section .ds-edit-cart-button:hover .ds-editorial-button-arrow {
    transform: translateX(3px);
}

.ds-editorial-view-link {
    color: var(--ds-editorial-plum);
    font: 700 11px/1.4 'Manrope', sans-serif;
    text-decoration: none;
    text-underline-offset: 4px;
}

.ds-editorial-view-link:hover {
    color: var(--ds-editorial-violet);
    text-decoration: underline;
}

/* Carousel controls */
.ds-editorial-controls {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-top: 20px;
}

.ds-editorial-controls-left {
    display: flex;
    align-items: center;
    gap: 8px;
}

.ds-editorial-control {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: #F1E8F8;
    color: var(--ds-editorial-plum);
    cursor: pointer;
    transition: background .2s ease, color .2s ease, transform .2s ease;
}

.ds-editorial-control:hover {
    background: var(--ds-editorial-violet);
    color: #fff;
    transform: translateY(-1px);
}

.ds-editorial-control svg {
    width: 17px;
    height: 17px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.ds-editorial-play-icon {
    display: none;
}

.ds-editorial-toggle.is-paused .ds-editorial-pause-icon {
    display: none;
}

.ds-editorial-toggle.is-paused .ds-editorial-play-icon {
    display: block;
}

.ds-editorial-pagination {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.ds-editorial-dot {
    display: block;
    width: 7px;
    height: 7px;
    padding: 0;
    border: 0;
    border-radius: 20px;
    background: #DCCBEA;
    cursor: pointer;
    transition: width .25s ease, background .25s ease;
}

.ds-editorial-dot.is-active {
    width: 24px;
    background: var(--ds-editorial-violet);
}

.ds-editorial-timer {
    flex: 0 0 110px;
    height: 3px;
    overflow: hidden;
    border-radius: 5px;
    background: #F0E7F7;
}

.ds-editorial-timer-fill {
    display: block;
    width: 0;
    height: 100%;
    border-radius: inherit;
    background: var(--ds-editorial-violet);
}

.ds-editorial-timer-fill.is-running {
    animation: ds-editorial-timer 5s linear forwards;
}

@keyframes ds-editorial-timer {
    from { width: 0; }
    to { width: 100%; }
}

.ds-editorial-control:focus-visible,
.ds-editorial-dot:focus-visible,
.ds-editorial-section a:focus-visible {
    outline: 2px solid var(--ds-editorial-violet);
    outline-offset: 4px;
}

/* Tablet layout */
@media (max-width: 900px) {
    .ds-editorial-container {
        width: min(100% - 48px, 1380px);
    }

    .ds-editorial-slide {
        grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
    }

    .ds-editorial-slide-media {
        min-height: 430px;
        padding: 28px;
    }

    .ds-editorial-slide-content {
        padding: 30px;
    }

    .ds-editorial-slide-copy {
        padding: 30px 0;
    }
}

/* Mobile-first vertical presentation */
@media (max-width: 640px) {
    .ds-editorial-section {
        padding: 52px 0 58px;
    }

    .ds-editorial-container {
        width: calc(100% - 32px);
    }

    .ds-editorial-header {
        display: block;
        margin-bottom: 22px;
    }

    .ds-editorial-eyebrow {
        margin-bottom: 9px;
        font-size: 9px;
        letter-spacing: 1.7px;
    }

    .ds-editorial-heading-copy h2 {
        font-size: clamp(31px, 8.6vw, 39px);
        line-height: 1.1;
    }

    .ds-editorial-heading-copy p {
        margin-top: 10px;
        font-size: 12px;
        line-height: 1.7;
    }

    .ds-editorial-shop-link {
        margin-top: 13px;
        font-size: 11px;
    }

    .ds-editorial-stage {
        border-radius: 18px;
    }

    .ds-editorial-slide {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .ds-editorial-slide-media {
        min-height: 0;
        aspect-ratio: 1 / 1;
        padding: 22px;
    }

    .ds-editorial-slide-image {
        width: 100% !important;
        height: 100% !important;
        object-fit: contain !important;
    }

    .ds-editorial-badge {
        top: 12px;
        left: 12px;
        min-height: 24px;
        padding: 6px 9px;
        font-size: 8px;
    }

    .ds-editorial-image-caption {
        right: 14px;
        bottom: 12px;
        left: 14px;
        font-size: 7px;
    }

    .ds-editorial-slide-content {
        min-height: 300px;
        padding: 22px 20px 23px;
    }

    .ds-editorial-product-kicker {
        font-size: 8px;
        letter-spacing: 1.4px;
    }

    .ds-editorial-slide-number {
        font-size: 11px;
    }

    .ds-editorial-slide-copy {
        padding: 27px 0;
    }

    .ds-editorial-slide-copy h3 {
        font-size: clamp(27px, 7.5vw, 34px);
        line-height: 1.15;
    }

    .ds-editorial-description {
        margin-top: 10px;
        font-size: 11px;
        line-height: 1.7;
    }

    .ds-editorial-rating {
        margin-top: 13px;
        font-size: 10px;
    }

    .ds-editorial-slide-bottom {
        gap: 13px;
    }

    .ds-editorial-price {
        font-size: 22px;
    }

    .ds-editorial-actions {
        width: 100%;
        gap: 13px;
    }

    .ds-editorial-section .ds-edit-cart-button {
        min-width: 0;
        min-height: 46px;
        padding: 12px 16px !important;
        font-size: 11px !important;
    }

    .ds-editorial-view-link {
        font-size: 10px;
    }

    .ds-editorial-controls {
        flex-wrap: wrap;
        gap: 13px;
        margin-top: 16px;
    }

    .ds-editorial-controls-left {
        gap: 7px;
    }

    .ds-editorial-control {
        width: 38px;
        height: 38px;
    }

    .ds-editorial-pagination {
        gap: 6px;
    }

    .ds-editorial-timer {
        flex: 1 1 100%;
        order: 3;
        width: 100%;
    }
}

@media (max-width: 380px) {
    .ds-editorial-container {
        width: calc(100% - 26px);
    }

    .ds-editorial-slide-content {
        padding-inline: 17px;
    }

    .ds-editorial-actions {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (prefers-reduced-motion: reduce) {
    .ds-editorial-slide,
    .ds-editorial-slide-image,
    .ds-editorial-control,
    .ds-editorial-dot {
        transition: none !important;
    }

    .ds-editorial-timer-fill.is-running {
        animation: none !important;
    }
}
</style>

<script>
(function () {
    'use strict';

    function initDsEditorialCarousel() {
        document.querySelectorAll('[data-editorial-carousel]').forEach(function (carousel) {
            if (carousel.dataset.initialized === 'true') return;

            var section = carousel.closest('.ds-editorial-section');
            var slides = Array.prototype.slice.call(carousel.querySelectorAll('.ds-editorial-slide'));
            var dots = Array.prototype.slice.call(carousel.querySelectorAll('.ds-editorial-dot'));
            var previous = carousel.querySelector('.ds-editorial-prev');
            var next = carousel.querySelector('.ds-editorial-next');
            var toggle = carousel.querySelector('.ds-editorial-toggle');
            var timerFill = carousel.querySelector('.ds-editorial-timer-fill');

            if (!section || slides.length < 2 || !previous || !next || !toggle || !timerFill) return;
            carousel.dataset.initialized = 'true';

            var interval = Math.max(3000, parseInt(section.getAttribute('data-interval'), 10) || 5000);
            var activeIndex = 0;
            var timer = null;
            // Start rotating automatically. Visitors can pause explicitly with the control.
            // Reduced-motion preferences disable visual transitions in CSS, not the timer.
            var userPaused = false;
            var pageHidden = document.hidden;

            function shouldPause() {
                return userPaused || pageHidden;
            }

            function updateTimerVisual() {
                timerFill.classList.remove('is-running');
                timerFill.style.animationDuration = interval + 'ms';
                // Force a style flush so restarting the animation resets its progress.
                void timerFill.offsetWidth;
                if (!shouldPause()) timerFill.classList.add('is-running');
            }

            function updatePauseButton() {
                toggle.classList.toggle('is-paused', userPaused);
                toggle.setAttribute('aria-pressed', userPaused ? 'true' : 'false');
                toggle.setAttribute(
                    'aria-label',
                    userPaused ? 'Play automatic product rotation' : 'Pause automatic product rotation'
                );
            }

            function showSlide(index, resetTimer) {
                activeIndex = (index + slides.length) % slides.length;

                slides.forEach(function (slide, slideIndex) {
                    var active = slideIndex === activeIndex;
                    slide.classList.toggle('is-active', active);
                    slide.setAttribute('aria-hidden', active ? 'false' : 'true');
                    if (active) {
                        slide.removeAttribute('inert');
                    } else {
                        slide.setAttribute('inert', '');
                    }
                    slide.querySelectorAll('a, button, input, select, textarea, [tabindex]').forEach(function (element) {
                        if (active) {
                            if (element.dataset.editorialTabindex !== undefined) {
                                element.setAttribute('tabindex', element.dataset.editorialTabindex);
                                delete element.dataset.editorialTabindex;
                            } else if (element.getAttribute('tabindex') === '-1') {
                                // Initial inactive slides use -1 in the server markup.
                                // Remove it when the slide becomes active so links are focusable again.
                                element.removeAttribute('tabindex');
                            }
                        } else if (element.getAttribute('tabindex') !== '-1') {
                            element.dataset.editorialTabindex = element.getAttribute('tabindex') || '0';
                            element.setAttribute('tabindex', '-1');
                        }
                    });
                });

                dots.forEach(function (dot, dotIndex) {
                    var active = dotIndex === activeIndex;
                    dot.classList.toggle('is-active', active);
                    dot.setAttribute('aria-current', active ? 'true' : 'false');
                });

                if (resetTimer !== false) scheduleNext();
            }

            function clearTimer() {
                if (timer) {
                    window.clearTimeout(timer);
                    timer = null;
                }
                timerFill.classList.remove('is-running');
            }

            function scheduleNext() {
                clearTimer();
                if (shouldPause()) return;
                updateTimerVisual();
                timer = window.setTimeout(function () {
                    showSlide(activeIndex + 1, true);
                }, interval);
            }

            function syncPlayback() {
                updatePauseButton();
                if (shouldPause()) {
                    clearTimer();
                } else {
                    scheduleNext();
                }
            }

            previous.addEventListener('click', function () {
                showSlide(activeIndex - 1, true);
            });

            next.addEventListener('click', function () {
                showSlide(activeIndex + 1, true);
            });

            dots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    var targetIndex = parseInt(dot.getAttribute('data-go-to'), 10);
                    if (!Number.isNaN(targetIndex)) showSlide(targetIndex, true);
                });
            });

            toggle.addEventListener('click', function () {
                userPaused = !userPaused;
                syncPlayback();
            });

            // Do not pause on hover or keyboard focus: the showcase must keep rotating
            // while visitors inspect products. Only the pause control and hidden tab stop it.

            document.addEventListener('visibilitychange', function () {
                pageHidden = document.hidden;
                syncPlayback();
            });

            showSlide(0, false);
            updatePauseButton();
            if (!shouldPause()) scheduleNext();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDsEditorialCarousel, { once: true });
    } else {
        initDsEditorialCarousel();
    }
})();
</script>
