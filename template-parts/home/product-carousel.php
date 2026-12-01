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
<section class="ds-loved-section w-full bg-white py-12 sm:py-16 lg:py-20" id="ds-most-loved" aria-labelledby="ds-loved-title">
    <div class="ds-loved-container mx-auto w-full max-w-9xl px-4 sm:px-6 lg:px-8">
        <header class="ds-loved-header mb-7 flex flex-col gap-6 md:mb-10 md:flex-row md:items-end md:justify-between">
            <div class="ds-loved-heading-copy max-w-2xl">
                <span class="ds-loved-eyebrow mb-3 inline-block text-xs font-bold uppercase tracking-[.22em] text-violet-700">THE DR. SAFFRON EDIT</span>
                <h2 id="ds-loved-title" class="text-3xl font-medium leading-tight tracking-tight text-purple-950 sm:text-4xl lg:text-5xl">Discover Your <span class="text-violet-700">Skincare Ritual.</span></h2>
                <p class="mt-3 max-w-xl text-sm leading-7 text-slate-500 sm:text-base">Thoughtfully crafted essentials for your everyday skincare routine.</p>
            </div>

            <div class="ds-loved-header-actions flex items-center justify-between gap-4 md:justify-end">
                <a class="ds-loved-shop-link inline-flex items-center gap-2 text-sm font-semibold text-violet-700 transition hover:text-violet-900" href="<?php echo esc_url($ds_loved_shop_url); ?>">
                    Explore all products <span aria-hidden="true">↗</span>
                </a>
                <div class="ds-loved-controls flex items-center gap-2" aria-label="Product carousel controls">
                    <button type="button" class="ds-loved-arrow ds-loved-prev flex h-10 w-10 items-center justify-center rounded-full border border-purple-100 bg-white text-purple-950 transition hover:bg-violet-700 hover:text-white disabled:opacity-30" aria-label="Scroll to previous products" disabled>
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 12H5M12 19l-7-7 7-7" /></svg>
                    </button>
                    <button type="button" class="ds-loved-arrow ds-loved-next flex h-10 w-10 items-center justify-center rounded-full border border-purple-100 bg-white text-purple-950 transition hover:bg-violet-700 hover:text-white disabled:opacity-30" aria-label="Scroll to next products">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14m-7-7 7 7-7 7" /></svg>
                    </button>
                </div>
            </div>
        </header>

        <div class="ds-loved-carousel">
            <div class="ds-loved-viewport w-full overflow-x-auto overscroll-x-contain scroll-smooth" tabindex="0" role="region" aria-label="Dr. Saffron products. Swipe or use the arrow buttons to browse.">
                <div class="ds-loved-track flex items-stretch gap-4 sm:gap-5 lg:gap-6">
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

                        // Optional second gallery image for desktop hover swap.
                        $ds_loved_gallery_ids = $ds_loved_product->get_gallery_image_ids();
                        $ds_loved_hover_image = '';
                        if (!empty($ds_loved_gallery_ids)) {
                            $ds_loved_hover_image = wp_get_attachment_image(
                                $ds_loved_gallery_ids[0],
                                'full',
                                false,
                                [
                                    'class'    => 'ds-loved-image ds-loved-image-hover',
                                    'alt'      => esc_attr($ds_loved_name),
                                    'loading'  => 'lazy',
                                    'decoding' => 'async',
                                ]
                            );
                        }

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

                        <article class="ds-loved-card flex min-w-0 flex-[0_0_82%] flex-col sm:flex-[0_0_calc(50%-10px)] lg:flex-[0_0_calc(25%-18px)]">
                            <div class="ds-loved-media relative isolate flex aspect-square items-center justify-center overflow-hidden rounded-2xl bg-purple-50/80">
                                <a
                                    class="ds-loved-image-link flex h-full w-full items-center justify-center"
                                    href="<?php echo esc_url($ds_loved_url); ?>"
                                    aria-label="<?php echo esc_attr(sprintf(__('View %s', 'drsaffron-custom'), $ds_loved_name)); ?>"
                                >
                                    <?php echo $ds_loved_image; // WooCommerce generates the product image markup. ?>
                                    <?php if ($ds_loved_hover_image) : ?>
                                        <?php echo $ds_loved_hover_image; // First gallery image shown on hover. ?>
                                    <?php endif; ?>
                                </a>

                                <?php if ($ds_loved_badge) : ?>
                                    <span class="ds-loved-badge absolute left-3 top-3 z-10 rounded-full bg-white/95 px-3 py-1.5 text-xs font-semibold text-purple-950 shadow-sm<?php echo $ds_loved_product->is_on_sale() ? ' is-sale' : ''; ?>">
                                        <?php echo esc_html($ds_loved_badge); ?>
                                    </span>
                                <?php endif; ?>

                                <div class="ds-loved-cart-overlay absolute inset-x-3 bottom-3 z-10 hidden translate-y-2 opacity-0 transition duration-300 md:block">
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

                            <div class="ds-loved-details mt-4 flex flex-1 flex-col">
                                <h3 class="ds-loved-name text-sm font-bold leading-6 text-slate-900 sm:text-base">
                                    <a href="<?php echo esc_url($ds_loved_url); ?>"><?php echo esc_html($ds_loved_name); ?></a>
                                </h3>

                                <?php if (!empty($ds_loved_description)) : ?>
                                    <p class="ds-loved-description mt-2 line-clamp-2 min-h-[2.8rem] text-xs leading-5 text-slate-500 sm:text-sm"><?php echo esc_html($ds_loved_description); ?></p>
                                <?php endif; ?>

                                <div class="ds-loved-meta mt-auto flex flex-wrap items-center justify-between gap-2 pt-3">
                                    <?php if ($ds_loved_review_count > 0 && $ds_loved_rating_html) : ?>
                                        <div class="ds-loved-rating" aria-label="<?php echo esc_attr(sprintf(__('%1$s out of 5 from %2$s reviews', 'drsaffron-custom'), number_format_i18n($ds_loved_rating, 1), number_format_i18n($ds_loved_review_count))); ?>">
                                            <span class="ds-loved-stars"><?php echo wp_kses_post($ds_loved_rating_html); ?></span>
                                            <span class="ds-loved-rating-number"><?php echo esc_html(number_format_i18n($ds_loved_rating, 1)); ?></span>
                                            <span class="ds-loved-review-count">(<?php echo esc_html(number_format_i18n($ds_loved_review_count)); ?>)</span>
                                        </div>
                                    <?php else : ?>
                                        <span class="ds-loved-no-rating">Discover the collection</span>
                                    <?php endif; ?>

                                    <div class="ds-loved-price whitespace-nowrap text-base font-extrabold text-purple-950"><?php echo wp_kses_post($ds_loved_product->get_price_html()); ?></div>
                                </div>

                                <!-- Mobile card action: visible without hover on touch devices. -->
                                <div class="ds-loved-mobile-cart mt-3 md:hidden">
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

            <div class="ds-loved-progress mt-5 h-1 overflow-hidden rounded-full bg-purple-100" aria-hidden="true"><span class="ds-loved-progress-bar block h-full rounded-full bg-violet-700 transition-all"></span></div>
        </div>
    </div>
</section>

<div class="ds-loved-mobile-sticky fixed inset-x-0 bottom-0 z-[99999] hidden border-t border-purple-100 bg-white/95 p-3 shadow-2xl backdrop-blur-xl" aria-label="Quick add to cart" aria-hidden="true">
    <div class="ds-loved-mobile-sticky-inner mx-auto flex max-w-xl items-center gap-3">
        <img class="ds-loved-sticky-image h-12 w-12 shrink-0 rounded-lg border border-purple-100 bg-purple-50 object-contain p-1" src="" alt="" />
        <div class="ds-loved-sticky-info min-w-0 flex-1">
            <span class="ds-loved-sticky-name block truncate text-xs font-bold text-purple-950"></span>
            <span class="ds-loved-sticky-price block truncate text-sm font-extrabold text-violet-700"></span>
        </div>
        <a class="button ds-loved-cart-button ds-loved-sticky-button flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-violet-700 px-4 text-sm font-bold text-white" href="#" rel="nofollow">
            <span><?php esc_html_e('Add to bag', 'drsaffron-custom'); ?></span>
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14m-7-7 7 7-7 7" /></svg>
        </a>
    </div>
</div>
<?php endif; ?>

<style>
/* Scoped responsive showcase fallback: max-w-9xl (1600px) */
.ds-loved-section,.ds-loved-section *{box-sizing:border-box}
.ds-loved-section{width:100%;padding:clamp(36px,5vw,76px) 0;background:#fff;color:#342344;overflow:hidden}
.ds-loved-container{width:100%;max-width:1600px;margin:0 auto;padding:0 clamp(16px,3vw,36px)}
.ds-loved-header{display:flex;align-items:flex-end;justify-content:space-between;gap:24px;margin-bottom:clamp(22px,3vw,36px)}
.ds-loved-heading-copy{max-width:720px}
.ds-loved-eyebrow{display:inline-block;margin-bottom:12px;color:#6d28d9;font:700 11px/1.4 'Manrope',sans-serif;letter-spacing:2px;text-transform:uppercase}
.ds-loved-heading-copy h2{margin:0;color:#2e1065;font:500 clamp(30px,3.5vw,52px)/1.15 'DM Serif Display',Georgia,serif}
.ds-loved-heading-copy h2 span{color:#6d28d9}
.ds-loved-heading-copy p{margin:12px 0 0;color:#78658c;font:14px/1.7 'Manrope',sans-serif}
.ds-loved-header-actions{display:flex;align-items:center;justify-content:flex-end;gap:18px;flex-shrink:0}
.ds-loved-shop-link{display:inline-flex;gap:8px;align-items:center;color:#6d28d9;text-decoration:none;font:600 13px/1.5 'Manrope',sans-serif;white-space:nowrap}
.ds-loved-controls{display:flex;gap:8px}
.ds-loved-arrow{display:flex;align-items:center;justify-content:center;width:42px;height:42px;padding:0;border:1px solid #e9ddf5;border-radius:50%;background:#fff;color:#2e1065;cursor:pointer}
.ds-loved-arrow:disabled{opacity:.35;cursor:default}
.ds-loved-arrow svg,.ds-loved-cart-button svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
.ds-loved-viewport{width:100%;overflow-x:auto;overflow-y:hidden;scroll-snap-type:x mandatory;scroll-behavior:smooth;scrollbar-width:none;-webkit-overflow-scrolling:touch}
.ds-loved-viewport::-webkit-scrollbar{display:none}
.ds-loved-track{display:flex;align-items:stretch;gap:clamp(14px,1.8vw,28px);width:max-content;min-width:100%;padding:2px 0 8px}
.ds-loved-card{display:flex;flex:0 0 calc((min(100vw,1600px) - 2*clamp(16px,3vw,36px) - 3*clamp(14px,1.8vw,28px))/4);min-width:0;flex-direction:column;scroll-snap-align:start}
.ds-loved-media{position:relative;display:flex;align-items:center;justify-content:center;overflow:hidden;aspect-ratio:1/1;border-radius:clamp(12px,1.3vw,20px);background:#faf7ff}
.ds-loved-image-link{display:flex;width:100%;height:100%;align-items:center;justify-content:center;text-decoration:none;padding:8px}
.ds-loved-image{display:block;width:100%!important;height:100%!important;max-width:100%!important;max-height:100%!important;object-fit:contain!important;object-position:center;transition:opacity .35s ease,transform .4s ease}
.ds-loved-image-hover{position:absolute;inset:0;opacity:0;pointer-events:none}
@media(hover:hover) and (pointer:fine){.ds-loved-media:hover .ds-loved-image-hover{opacity:1}.ds-loved-media:hover .ds-loved-image:not(.ds-loved-image-hover){opacity:0}.ds-loved-media:hover .ds-loved-image-hover{transform:scale(1.035)}}
.ds-loved-card:hover .ds-loved-image:not(.ds-loved-image-hover){transform:scale(1.025)}
.ds-loved-badge{position:absolute;left:12px;top:12px;z-index:2;padding:6px 10px;border-radius:999px;background:#fff;color:#2e1065;font:700 10px 'Manrope',sans-serif;box-shadow:0 2px 8px #2e106510}
.ds-loved-badge.is-sale{background:#6d28d9;color:#fff}
.ds-loved-cart-overlay{position:absolute;left:12px;right:12px;bottom:12px;z-index:3;opacity:0;visibility:hidden;transform:translateY(8px);transition:opacity .25s ease,transform .25s ease,visibility .25s ease}
.ds-loved-details{display:flex;flex:1;flex-direction:column;min-width:0;margin-top:14px;padding:0}
.ds-loved-name{margin:0;color:#342344;font:700 14px/1.5 'Manrope',sans-serif}
.ds-loved-name a{color:inherit;text-decoration:none}
.ds-loved-description{display:-webkit-box;min-height:2.8em;margin:7px 0 10px;overflow:hidden;color:#78658c;font:12px/1.6 'Manrope',sans-serif;-webkit-box-orient:vertical;-webkit-line-clamp:2}
.ds-loved-meta{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;margin-top:auto;padding-top:10px}
.ds-loved-rating{display:flex;align-items:center;gap:5px;color:#78658c;font:10px 'Manrope',sans-serif}
.ds-loved-stars .star-rating{float:none;margin:0;font-size:11px}
.ds-loved-rating-number{font-weight:700;color:#342344}
.ds-loved-no-rating{color:#927fa5;font:10px 'Manrope',sans-serif}
.ds-loved-price{color:#2e1065;font:800 15px/1.4 'Manrope',sans-serif;white-space:nowrap}
.ds-loved-price del{margin-right:5px;color:#94a3b8;font-size:12px;font-weight:400}
.ds-loved-price ins{color:#6d28d9;text-decoration:none}
.ds-loved-cart-button{display:flex!important;align-items:center;justify-content:center;gap:8px;width:100%;min-height:44px;margin:0!important;padding:11px 14px;border:0!important;border-radius:10px!important;background:#6d28d9!important;color:#fff!important;font:700 12px/1.4 'Manrope',sans-serif!important;text-align:center;text-decoration:none!important;transition:background .2s ease}
.ds-loved-cart-button:hover{background:#5b21b6!important;color:#fff!important}
.ds-loved-cart-button.loading{opacity:.6;pointer-events:none}.ds-loved-cart-button.added{background:#47795b!important}
.ds-loved-mobile-cart{display:none}
.ds-loved-progress{height:3px;margin-top:20px;overflow:hidden;border-radius:99px;background:#f0e8f7}
.ds-loved-progress-bar{display:block;width:0;height:100%;border-radius:inherit;background:#6d28d9;transition:width .18s ease}
.ds-loved-mobile-sticky{display:none}
.ds-loved-sticky-price del{margin-right:4px;color:#94a3b8;font-size:10px}.ds-loved-sticky-price ins{text-decoration:none}
@media(hover:hover) and (pointer:fine){.ds-loved-cart-overlay{display:block!important}.ds-loved-card:hover .ds-loved-cart-overlay,.ds-loved-card:focus-within .ds-loved-cart-overlay{opacity:1;visibility:visible;pointer-events:auto;transform:translateY(0)}.ds-loved-cart-overlay .ds-loved-cart-button{box-shadow:0 10px 24px rgba(46,16,101,.22)}}
@media(max-width:1200px){.ds-loved-card{flex-basis:calc((100% - 2*clamp(14px,1.8vw,28px))/3)}}
@media(max-width:900px){.ds-loved-header{align-items:flex-start}.ds-loved-header-actions{flex-direction:column-reverse;align-items:flex-end}.ds-loved-card{flex-basis:calc((100% - 24px)/2)}.ds-loved-track{gap:24px}}
@media(max-width:640px){.ds-loved-section{padding:30px 0 22px}.ds-loved-container{padding:0 16px}.ds-loved-header{display:block;margin-bottom:20px}.ds-loved-heading-copy h2{font-size:clamp(29px,8vw,36px)}.ds-loved-heading-copy p{font-size:12px;line-height:1.65}.ds-loved-header-actions{flex-direction:row;justify-content:space-between;align-items:center;margin-top:16px;gap:10px}.ds-loved-shop-link{font-size:11px}.ds-loved-arrow{width:36px;height:36px}.ds-loved-track{gap:14px}.ds-loved-card{flex-basis:min(84%,340px)}.ds-loved-media{border-radius:14px}.ds-loved-image-link{padding:5px}.ds-loved-details{margin-top:12px}.ds-loved-name{font-size:13px}.ds-loved-description{font-size:11px;min-height:2.8em}.ds-loved-price{font-size:14px}.ds-loved-cart-overlay{display:none}.ds-loved-mobile-cart{display:block;margin-top:12px}.ds-loved-mobile-cart-button{min-height:40px}.ds-loved-progress{margin-top:16px}
.ds-loved-mobile-sticky{position:fixed;left:0;right:0;bottom:0;z-index:99999;padding:10px 14px calc(10px + env(safe-area-inset-bottom,0px));border-top:1px solid #e9ddf5;background:rgba(255,255,255,.97);box-shadow:0 -8px 28px rgba(46,16,101,.1);backdrop-filter:blur(14px);opacity:0;visibility:hidden;pointer-events:none;transform:translateY(110%);transition:opacity .22s ease,transform .22s ease,visibility .22s ease}
.ds-loved-mobile-sticky.is-visible{opacity:1;visibility:visible;pointer-events:auto;transform:translateY(0)}.ds-loved-mobile-sticky[aria-hidden=true]{pointer-events:none}
.ds-loved-mobile-sticky-inner{display:flex;align-items:center;gap:10px;width:100%;max-width:560px;margin:0 auto}.ds-loved-sticky-image{width:46px;height:46px;flex:0 0 46px;padding:3px;border:1px solid #e9ddf5;border-radius:9px;background:#faf7ff;object-fit:contain}.ds-loved-sticky-info{display:flex;flex:1;flex-direction:column;gap:3px;min-width:0}.ds-loved-sticky-name,.ds-loved-sticky-price{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.ds-loved-sticky-name{color:#2e1065;font:700 10px/1.35 'Manrope',sans-serif}.ds-loved-sticky-price{color:#6d28d9;font:800 12px/1.3 'Manrope',sans-serif}.ds-loved-sticky-button{flex:0 0 auto;width:auto!important;min-width:108px;min-height:42px;padding:10px 12px!important;font-size:10px!important}}
@media(max-width:380px){.ds-loved-container{padding:0 12px}.ds-loved-card{flex-basis:88%}.ds-loved-header-actions{gap:6px}.ds-loved-shop-link{font-size:10px}}
@media(prefers-reduced-motion:reduce){.ds-loved-section *{scroll-behavior:auto!important;transition-duration:.01ms!important}}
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
