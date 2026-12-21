<?php
/**
 * Dr. Saffron — editorial single-product page.
 *
 * Install at:
 * wp-content/themes/drsaffron-custom/woocommerce/content-single-product.php
 *
 * Keeps WooCommerce's native gallery, ratings, price, variations, quantity,
 * Add to Cart, stock messages and product review functionality.
 *
 * Optional product data can be supplied through the custom fields documented
 * in the comments below. Sections are hidden when no matching data exists.
 *
 * Pure Tailwind CSS presentation using the active theme's compiled assets/css/tailwind.css.
 * No inline CSS, style blocks, style attributes, CDN, or custom stylesheet are used.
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

do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
    echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    return;
}

$product_id = $product->get_id();

/* Build a predictable main-image + clickable-thumbnail gallery. */
$ds_sp_gallery_ids = array_values(
    array_unique(
        array_filter(
            array_map(
                'absint',
                array_merge(
                    array( $product->get_image_id() ),
                    $product->get_gallery_image_ids()
                )
            )
        )
    )
);
$ds_sp_main_image_id = ! empty( $ds_sp_gallery_ids ) ? (int) $ds_sp_gallery_ids[0] : 0;

/**
 * Read the first populated product meta value from a list of possible keys.
 * Arrays and serialized values are supported for repeater-style fields.
 */
$ds_sp_meta = static function ( $keys ) use ( $product_id ) {
    foreach ( (array) $keys as $key ) {
        $value = get_post_meta( $product_id, $key, true );
        if ( '' !== $value && null !== $value && array() !== $value ) {
            return maybe_unserialize( $value );
        }
    }
    return '';
};

/**
 * Convert a simple text field or array into a clean list of strings.
 */
$ds_sp_list = static function ( $value ) {
    if ( is_string( $value ) ) {
        $value = trim( $value );
        if ( '' === $value ) {
            return array();
        }
        $decoded = json_decode( $value, true );
        if ( JSON_ERROR_NONE === json_last_error() && is_array( $decoded ) ) {
            $value = $decoded;
        } else {
            $value = preg_split( '/[\r\n|;]+/', $value );
        }
    }

    if ( ! is_array( $value ) ) {
        return array();
    }

    $items = array();
    foreach ( $value as $item ) {
        if ( is_array( $item ) ) {
            $item = $item['text'] ?? $item['title'] ?? $item['url'] ?? '';
        }
        if ( is_scalar( $item ) ) {
            $item = trim( (string) $item );
            if ( '' !== $item ) {
                $items[] = $item;
            }
        }
    }
    return array_values( array_unique( $items ) );
};

/*
 * Optional product custom fields:
 * _ds_product_benefits       Benefit list (array, one item per line, or | separated).
 * _ds_how_to_use             Usage steps (array, one step per line, or | separated).
 * _ds_clinical_report_title  Clinical report title.
 * _ds_clinical_report_text   Short report description.
 * _ds_clinical_report_url    Report/document URL.
 * _ds_product_video_urls     Video URLs (MP4 URLs or public video page URLs).
 * _ds_how_to_use_image       Optional How to Use graphic URL (defaults to the supplied Sunglaze steps image).
 * Local video fallback: assets/videos/sunscreen.mp4, sunscreen2.mp4, bodywash.MP4, fashwash2.mp4, fashwash.MP4.
 * _ds_ingredients            Ingredient text or list.
 * _ds_product_highlights     Short chips such as skin type or formulation notes.
 * _ds_product_offers         Offer list (optional; do not add unverified claims).
 */
$ds_sp_benefits = $ds_sp_list(
    $ds_sp_meta(
        array(
            '_ds_product_benefits',
            'ds_product_benefits',
            'product_benefits'
        )
    )
);

if ( empty( $ds_sp_benefits ) ) {
    $ds_sp_benefits = $ds_sp_list(
        $product->get_attribute( 'benefits' )
    );
}

// Remove duplicates and limit the displayed benefits.
$ds_sp_benefits = array_slice(
    array_values( array_unique( $ds_sp_benefits ) ),
    0,
    3
);

$ds_sp_steps = $ds_sp_list( $ds_sp_meta( array( '_ds_how_to_use', 'ds_how_to_use', 'how_to_use' ) ) );

$ds_sp_highlights = $ds_sp_list( $ds_sp_meta( array( '_ds_product_highlights', 'ds_product_highlights', 'product_highlights' ) ) );
if ( empty( $ds_sp_highlights ) ) {
    foreach ( array( 'skin-type', 'skin type', 'formulation', 'free-from' ) as $attribute_name ) {
        $attribute_value = $product->get_attribute( $attribute_name );
        if ( '' !== trim( wp_strip_all_tags( $attribute_value ) ) ) {
            $ds_sp_highlights[] = wp_strip_all_tags( $attribute_value );
        }
    }
}

$ds_sp_report_title = (string) $ds_sp_meta( array( '_ds_clinical_report_title', 'ds_clinical_report_title' ) );
$ds_sp_report_text  = (string) $ds_sp_meta( array( '_ds_clinical_report_text', 'ds_clinical_report_text' ) );
$ds_sp_report_url   = (string) $ds_sp_meta( array( '_ds_clinical_report_url', 'ds_clinical_report_url' ) );

$ds_sp_videos = $ds_sp_list( $ds_sp_meta( array( '_ds_product_video_urls', 'ds_product_video_urls', 'product_video_urls' ) ) );

$ds_sp_ingredients = $ds_sp_meta( array( '_ds_ingredients', 'ds_ingredients', 'product_ingredients' ) );
if ( '' === $ds_sp_ingredients ) {
    $ds_sp_ingredients = $product->get_attribute( 'ingredients' );
}

$ds_sp_offers = $ds_sp_list( $ds_sp_meta( array( '_ds_product_offers', 'ds_product_offers', 'product_offers' ) ) );

$ds_sp_description = $product->get_description();
$ds_sp_attributes   = $product->get_attributes();

$ds_sp_category = '';
$ds_sp_terms    = get_the_terms( $product_id, 'product_cat' );
if ( $ds_sp_terms && ! is_wp_error( $ds_sp_terms ) ) {
    foreach ( $ds_sp_terms as $ds_sp_term ) {
        if ( 'uncategorized' !== strtolower( $ds_sp_term->slug ) ) {
            $ds_sp_category = $ds_sp_term->name;
            break;
        }
    }
}

/* Brand-specific product highlights and benefits requested for the product panel. */
$ds_sp_highlights = array_values(
    array_unique(
        array_merge(
            array( 'Suitable for all skin type', 'No harsh chemicals' ),
            $ds_sp_highlights
        )
    )
);

if ( empty( $ds_sp_benefits ) ) {
    $ds_sp_benefits = array( 'Hydration', 'Brightens skin', 'Strengthens Skin Barrier' );
}

$ds_sp_how_to_image_url = (string) $ds_sp_meta( array( '_ds_how_to_use_image', 'ds_how_to_use_image', 'how_to_use_image' ) );
if ( '' === $ds_sp_how_to_image_url ) {
    $ds_sp_how_to_image_url = 'assets/images/HowtoUse.png';
}

$ds_sp_dermatologically_tested = $ds_sp_meta( array( '_ds_dermatologically_tested', 'ds_dermatologically_tested' ) );
if ( '' === $ds_sp_dermatologically_tested ) {
    $ds_sp_dermatologically_tested = true;
}

/* Resolve product videos from /assets/videos using the product category.
 * Existing video URL custom fields override this automatic local-file mapping.
 */
if ( empty( $ds_sp_videos ) ) {
    $ds_sp_video_directory = trailingslashit( get_template_directory() ) . 'assets/videos/';
    $ds_sp_video_base_url  = trailingslashit( get_template_directory_uri() ) . 'assets/videos/';
    $ds_sp_video_candidates = array();
    $ds_sp_product_tokens = array( sanitize_title( $product->get_name() ), sanitize_title( $product->get_slug() ) );

    if ( $ds_sp_terms && ! is_wp_error( $ds_sp_terms ) ) {
        foreach ( $ds_sp_terms as $ds_sp_term ) {
            $ds_sp_product_tokens[] = sanitize_title( $ds_sp_term->slug );
        }
    }

    foreach ( $ds_sp_product_tokens as $ds_sp_token ) {
        if ( false !== strpos( $ds_sp_token, 'sunscreen' ) || false !== strpos( $ds_sp_token, 'sun-screen' ) ) {
            $ds_sp_video_candidates = array_merge( $ds_sp_video_candidates, array( 'sunscreen.mp4', 'sunscreen2.mp4' ) );
        } elseif ( false !== strpos( $ds_sp_token, 'bodywash' ) || false !== strpos( $ds_sp_token, 'body-wash' ) ) {
            $ds_sp_video_candidates[] = 'bodywash.MP4';
        } elseif ( false !== strpos( $ds_sp_token, 'facewash' ) || false !== strpos( $ds_sp_token, 'face-wash' ) ) {
            $ds_sp_video_candidates = array_merge( $ds_sp_video_candidates, array( 'fashwash2.mp4', 'fashwash.MP4' ) );
        } elseif ( false !== strpos( $ds_sp_token, 'soap' ) ) {
            $ds_sp_video_candidates = array_merge( $ds_sp_video_candidates, array( 'soap.mp4', 'soap.MP4' ) );
        }
    }

    foreach ( array_unique( $ds_sp_video_candidates ) as $ds_sp_video_file ) {
        if ( file_exists( $ds_sp_video_directory . $ds_sp_video_file ) ) {
            $ds_sp_videos[] = $ds_sp_video_base_url . rawurlencode( $ds_sp_video_file );
        }
    }

    // If no known filename exists, find videos whose filename matches the product type.
    if ( empty( $ds_sp_videos ) && is_dir( $ds_sp_video_directory ) ) {
        $ds_sp_all_video_files = glob( $ds_sp_video_directory . '*.{mp4,MP4,webm,WEBM}', GLOB_BRACE );
        foreach ( (array) $ds_sp_all_video_files as $ds_sp_video_path ) {
            $ds_sp_video_name = strtolower( basename( $ds_sp_video_path ) );
            foreach ( $ds_sp_product_tokens as $ds_sp_token ) {
                $ds_sp_token = str_replace( '-', '', strtolower( $ds_sp_token ) );
                if ( '' !== $ds_sp_token && false !== strpos( str_replace( '-', '', $ds_sp_video_name ), $ds_sp_token ) ) {
                    $ds_sp_videos[] = $ds_sp_video_base_url . rawurlencode( basename( $ds_sp_video_path ) );
                    break;
                }
            }
        }
    }
}

/* Related products selected as cross-sells, then upsells, for the ritual block. */
$ds_sp_ritual_ids = array_values(
    array_unique(
        array_filter(
            array_merge( $product->get_cross_sell_ids(), $product->get_upsell_ids() )
        )
    )
);
$ds_sp_ritual_ids = array_slice( $ds_sp_ritual_ids, 0, 2 );

/* Reorder native WooCommerce summary elements. The description is rendered with
 * Tailwind classes so the five-line clamp and View More control need no CSS. */
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );


add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 4 );


// Remove default WooCommerce Related Products.
remove_action(
    'woocommerce_after_single_product_summary',
    'woocommerce_output_related_products',
    20
);



// Product title.
add_action(
    'woocommerce_single_product_summary',
    static function () {
        global $product;

        if ( ! $product instanceof WC_Product ) {
            return;
        }
        ?>
        <h1 class="mb-3 text-[20px] font-semibold leading-[1.12] tracking-[-0.025em] text-[#342344] sm:mb-4 sm:text-[28px]">
            <?php echo esc_html( $product->get_name() ); ?>
        </h1>
        <?php
    },
    5
);


// Product short description.
add_action(
    'woocommerce_single_product_summary',
    static function () {
        global $product;

        if ( ! $product instanceof WC_Product ) {
            return;
        }

        $short_description = apply_filters(
            'woocommerce_short_description',
            $product->get_short_description()
        );

        if ( '' === trim( wp_strip_all_tags( $short_description ) ) ) {
            return;
        }
        ?>

        <div
            data-ds-product-description
            class="mb-0 line-clamp-5 text-[12px] leading-[1.7] text-[#300261] sm:text-[12px] sm:leading-[1.75] lg:text-[14px] [&_p]:mb-2 [&_p:last-child]:mb-0 [&_a]:text-[#5B40A1]"
        >
            <?php echo wp_kses_post( $short_description ); ?>
        </div>

        <button
            type="button"
            data-ds-description-toggle
            class="mt-1 hidden cursor-pointer text-[11px] text-[#5B40A1] underline underline-offset-4 hover:text-[#49327F] sm:text-xs"
            aria-expanded="false"
            hidden
        >
            <?php esc_html_e( 'View More', 'drsaffron-custom' ); ?>
        </button>

        <?php
    },
    10
);


// Styled product price.
add_action(
    'woocommerce_single_product_summary',
    static function () {
        global $product;

        if ( ! $product instanceof WC_Product ) {
            return;
        }

        $price_html = $product->get_price_html();

        if ( '' === $price_html ) {
            return;
        }
        ?>

        <div class="mb-4 mt-3 flex flex-wrap items-baseline gap-2 text-[20px] font-semibold leading-none text-[#5B40A1] sm:mt-4 sm:text-[24px] [&_.woocommerce-Price-amount]:font-semibold [&_.woocommerce-Price-currencySymbol]:mr-0.5 [&_del]:text-[14px] [&_del]:font-normal [&_del]:text-[#9A8EAA] [&_del]:opacity-100 [&_ins]:text-[#5B40A1] [&_ins]:no-underline">
            <?php echo wp_kses_post( $price_html ); ?> <span class="text-[12px] font-normal text-[#1d0755]">Inclusive of all taxes</span>
        </div>

        <?php
    },
    20
);






$ds_sp_steps = $ds_sp_list(
    $ds_sp_meta(
        array(
            '_ds_how_to_use',
            'ds_how_to_use',
            'how_to_use'
        )
    )
);

if ( empty( $ds_sp_steps ) ) {
    $ds_sp_steps = $ds_sp_list(
        $product->get_attribute( 'how-to-use' )
    );
}
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'w-full min-w-0 max-w-full overflow-x-clip bg-[#EDECFA] text-[#342344] antialiased', $product ); ?>>
    <div class="mx-auto grid min-w-0 w-[calc(100%_-_24px)] max-w-[1420px] grid-cols-1 items-start gap-5 py-3 pb-10 sm:w-[calc(100%_-_36px)] sm:gap-6 sm:py-5 sm:pb-12 lg:w-[calc(100%_-_48px)] lg:grid-cols-[minmax(0,1.02fr)_minmax(0,0.98fr)] lg:items-start lg:gap-7 lg:py-6 lg:pb-16 xl:gap-9">
        <!-- Product gallery: one large image; thumbnails replace it on click. -->
        <section
        class="relative min-w-0 w-full self-start lg:sticky lg:top-24"
        data-ds-product-gallery
        aria-label="<?php esc_attr_e( 'Product images', 'drsaffron-custom' ); ?>"
    >
        <!-- MAIN PRODUCT IMAGE -->
        <div class="relative flex aspect-square max-h-[min(78vw,560px)] w-full items-center justify-center overflow-hidden rounded-2xl lg:max-h-[min(42vw,600px)]">

            <?php if ( $ds_sp_main_image_id ) : ?>

            <?php
    $ds_sp_main_full = wp_get_attachment_image_url( $ds_sp_main_image_id, 'full' );
    $ds_sp_main_src  = $ds_sp_main_full;
    $ds_sp_main_alt  = get_post_meta( $ds_sp_main_image_id, '_wp_attachment_image_alt', true );
    $ds_sp_main_meta = wp_get_attachment_metadata( $ds_sp_main_image_id );
    ?>

        <img
        data-ds-gallery-main-image
        src="<?php echo esc_url( $ds_sp_main_src ); ?>"
        alt="<?php echo esc_attr( $ds_sp_main_alt ? $ds_sp_main_alt : $product->get_name() ); ?>"
        width="<?php echo esc_attr( $ds_sp_main_meta['width'] ?? '900' ); ?>"
        height="<?php echo esc_attr( $ds_sp_main_meta['height'] ?? '900' ); ?>"
    class="!block !h-auto !w-auto !max-h-[99%] !max-w-[99%] !object-contain object-center p-0 transition-opacity duration-300 rounded-2xl"    
    loading="eager"
        decoding="async"
        fetchpriority="high"
    >

            <?php else : ?>

                <?php
                echo wp_kses_post(
                    wc_placeholder_img(
                        'woocommerce_single',
                        array( 'class' => 'h-full w-full object-contain p-0' )
                    )
                );
                ?>

            <?php endif; ?>

            <!-- SALE BADGE -->
            <?php if ( $product->is_on_sale() ) : ?>
                <span class="absolute left-3 top-3 z-10 rounded-full bg-[#5B41A1] px-3 py-1.5 text-[14px] text-white sm:left-4 sm:top-4">
                    <?php esc_html_e( 'SALE', 'drsaffron-custom' ); ?>
                </span>
            <?php endif; ?>

            

        </div>

        <!-- SMALL PRODUCT THUMBNAILS -->
        <?php if ( count( $ds_sp_gallery_ids ) > 1 ) : ?>

            <div
                class="mt-3 flex w-full pl-10 max-w-full gap-2 overflow-x-auto overscroll-x-contain pb-2 sm:mt-4 sm:gap-2.5"
                role="group"
                aria-label="<?php esc_attr_e( 'Choose a product image', 'drsaffron-custom' ); ?>"
            >

                <?php foreach ( $ds_sp_gallery_ids as $ds_sp_gallery_index => $ds_sp_gallery_image_id ) : ?>

                    <?php
                    $ds_sp_thumb_src    = wp_get_attachment_image_url( $ds_sp_gallery_image_id, 'woocommerce_single' );
                    $ds_sp_thumb_srcset = wp_get_attachment_image_srcset( $ds_sp_gallery_image_id, 'woocommerce_single' );
                    $ds_sp_thumb_sizes  = wp_get_attachment_image_sizes( $ds_sp_gallery_image_id, 'woocommerce_single' );
                    $ds_sp_thumb_full   = wp_get_attachment_image_url( $ds_sp_gallery_image_id, 'full' );
                    $ds_sp_thumb_alt    = get_post_meta( $ds_sp_gallery_image_id, '_wp_attachment_image_alt', true );
                    ?>

                    <button
                        type="button"
                        class="aspect-square w-[14%] min-w-[46px] max-w-[72px] flex-none overflow-hidden rounded-lg border-2 bg-white p-0 transition-all duration-200 hover:opacity-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5B41A1] <?php echo 0 === $ds_sp_gallery_index ? 'border-[#5B41A1] opacity-100' : 'border-transparent opacity-60'; ?>"
                        data-ds-gallery-thumb
                        data-image-src="<?php echo esc_url( $ds_sp_thumb_src ? $ds_sp_thumb_src : $ds_sp_thumb_full ); ?>"
                        data-image-full="<?php echo esc_url( $ds_sp_thumb_full ? $ds_sp_thumb_full : $ds_sp_thumb_src ); ?>"
                        <?php if ( $ds_sp_thumb_srcset ) : ?>
                            data-image-srcset="<?php echo esc_attr( $ds_sp_thumb_srcset ); ?>"
                        <?php endif; ?>
                        <?php if ( $ds_sp_thumb_sizes ) : ?>
                            data-image-sizes="<?php echo esc_attr( $ds_sp_thumb_sizes ); ?>"
                        <?php endif; ?>
                        data-image-alt="<?php echo esc_attr( $ds_sp_thumb_alt ? $ds_sp_thumb_alt : $product->get_name() ); ?>"
                        aria-label="<?php echo esc_attr( sprintf( __( 'Show product image %d', 'drsaffron-custom' ), $ds_sp_gallery_index + 1 ) ); ?>"
                        aria-pressed="<?php echo 0 === $ds_sp_gallery_index ? 'true' : 'false'; ?>"
                    >

                        <?php
                        echo wp_get_attachment_image(
                            $ds_sp_gallery_image_id,
                            'woocommerce_thumbnail',
                            false,
                            array(
                                'class'    => 'block h-full w-full object-contain p-0',
                                'alt'      => $ds_sp_thumb_alt ? $ds_sp_thumb_alt : $product->get_name(),
                                'loading'  => 0 === $ds_sp_gallery_index ? 'eager' : 'lazy',
                                'decoding' => 'async',
                            )
                        );
                        ?>

                    </button>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        </section>
 
        <!-- Purchase panel. Arbitrary Tailwind variants style WooCommerce's generated markup. -->
        <section
            class="min-w-0 max-w-full rounded-xl  p-4 sm:rounded-2xl sm:p-6 lg:p-7 xl:p-8
            [&_.woocommerce-product-rating]:!mb-2 [&_.woocommerce-product-rating]:!flex [&_.woocommerce-product-rating]:!flex-wrap [&_.woocommerce-product-rating]:!items-center [&_.woocommerce-product-rating]:!gap-2 sm:[&_.woocommerce-product-rating]:!mb-3
            [&_.star-rating]:!m-0 [&_.star-rating]:!text-[10px] [&_.star-rating]:!text-[#D4A43A] sm:[&_.star-rating]:!text-xs
            [&_.woocommerce-review-link]:!text-[10px] [&_.woocommerce-review-link]:!text-[#78658C] [&_.woocommerce-review-link]:!no-underline sm:[&_.woocommerce-review-link]:!text-xs
            [&_.product_title]:!mb-2 [&_.product_title]:!break-words [&_.product_title]:!text-[clamp(24px,6.5vw,29px)] [&_.product_title]:!font-semibold [&_.product_title]:!leading-[1.12] [&_.product_title]:!tracking-[-.025em] [&_.product_title]:!text-[#342344] sm:[&_.product_title]:!mb-3 sm:[&_.product_title]:!text-[32px] md:[&_.product_title]:!text-[35px] lg:[&_.product_title]:!text-[38px] xl:[&_.product_title]:!text-[42px]
            [&_.price]:!my-2 [&_.price]:!flex [&_.price]:!flex-wrap [&_.price]:!items-baseline [&_.price]:!gap-2 [&_.price]:!text-[18px] [&_.price]:!font-medium [&_.price]:!leading-snug [&_.price]:!text-[#342344] sm:[&_.price]:!my-3 sm:[&_.price]:!text-xl lg:[&_.price]:!text-2xl
            [&_.price_del]:!text-xs [&_.price_del]:!font-normal [&_.price_del]:!text-[#9B90A8] [&_.price_ins]:!text-[#5B40A1] [&_.price_ins]:!no-underline
            [&_.cart]:!my-3 [&_.cart]:!flex [&_.cart]:!w-full [&_.cart]:!min-w-0 [&_.cart]:!flex-wrap [&_.cart]:!items-center [&_.cart]:!gap-2 sm:[&_.cart]:!my-4 [&_.quantity]:!m-0
            [&_.qty]:!h-10 [&_.qty]:!w-14 [&_.qty]:!rounded-full [&_.qty]:!border [&_.qty]:!border-[#DCD5EC] [&_.qty]:!bg-white [&_.qty]:!px-2 [&_.qty]:!text-center [&_.qty]:!text-xs [&_.qty]:!font-normal [&_.qty]:!text-[#342344] sm:[&_.qty]:!h-11 sm:[&_.qty]:!w-16
            [&_.single_add_to_cart_button]:!min-h-11 [&_.single_add_to_cart_button]:!min-w-0 [&_.single_add_to_cart_button]:!flex-1 [&_.single_add_to_cart_button]:!rounded-lg [&_.single_add_to_cart_button]:!border-[#5B40A1] [&_.single_add_to_cart_button]:!bg-[#5B40A1] [&_.single_add_to_cart_button]:!px-3 [&_.single_add_to_cart_button]:!text-[11px] [&_.single_add_to_cart_button]:!font-medium [&_.single_add_to_cart_button]:!uppercase [&_.single_add_to_cart_button]:!tracking-[.06em] [&_.single_add_to_cart_button]:!text-white [&_.single_add_to_cart_button]:hover:!border-[#49327F] [&_.single_add_to_cart_button]:hover:!bg-[#49327F] sm:[&_.single_add_to_cart_button]:!min-h-12 sm:[&_.single_add_to_cart_button]:!px-5 sm:[&_.single_add_to_cart_button]:!text-xs
            [&_.variations_form]:!mt-3 [&_.variations]:!mb-3 [&_.variations]:!w-full [&_.variations]:!border-0 [&_.variations_th]:!p-1 [&_.variations_th]:!text-left [&_.variations_td]:!border-0 [&_.variations_td]:!p-1 [&_.variations_label]:!text-[11px] [&_.variations_label]:!font-medium [&_.variations_select]:!min-h-10 [&_.variations_select]:!w-full [&_.variations_select]:!max-w-full [&_.variations_select]:!rounded-lg [&_.variations_select]:!border-[#DCD5EC] [&_.variations_select]:!bg-white [&_.variations_select]:!text-xs
            [&_.woocommerce-variation-add-to-cart]:!flex [&_.woocommerce-variation-add-to-cart]:!w-full [&_.woocommerce-variation-add-to-cart]:!min-w-0 [&_.woocommerce-variation-add-to-cart]:!flex-wrap [&_.woocommerce-variation-add-to-cart]:!items-center [&_.woocommerce-variation-add-to-cart]:!gap-2
            [&_.stock]:!text-xs [&_.stock]:!text-[#78658C] sm:[&_.stock]:!text-xs [&_form]:!max-w-full [&_table]:!max-w-full [&_img]:!max-w-full"
            aria-label="<?php esc_attr_e( 'Product details', 'drsaffron-custom' ); ?>"
        >


            <?php do_action( 'woocommerce_single_product_summary' ); ?>

            <div class="mt-3 mb-4 flex flex-wrap items-center gap-1.5 sm:gap-2" aria-label="<?php esc_attr_e( 'Product suitability', 'drsaffron-custom' ); ?>">
                <?php foreach ( $ds_sp_highlights as $highlight ) : ?>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F8F3F7] px-2.5 py-1.5 text-[12px] leading-tight text-[#342344] sm:text-[11px]">
                        <svg class="size-3 shrink-0 text-[#5B40A1]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                        <?php echo esc_html( $highlight ); ?>
                    </span>
                <?php endforeach; ?>
            </div>


            <?php if ( ! empty( $ds_sp_benefits ) ) : ?>
                <section class="mt-6" aria-label="<?php esc_attr_e( 'Product benefits', 'drsaffron-custom' ); ?>">

                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="font-serif text-lg font-normal text-[#342344] sm:text-xl">
                            <?php esc_html_e( 'Benefits', 'drsaffron-custom' ); ?>
                        </h2>
                        <span class="text-[9px] tracking-wide text-[#8B7BA5]">
                            <?php echo esc_html( count( $ds_sp_benefits ) ); ?> key benefits
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-2">

                        <?php foreach ( $ds_sp_benefits as $benefit ) : ?>

                            <span class="inline-flex max-w-full items-center gap-2 rounded-full bg-white px-3 py-2 text-[12px] leading-snug text-[#514461] shadow-sm ring-1 ring-[#E8E2F2] sm:px-3.5 sm:text-[11px]">

                                    <svg
                                        class="size-4 shrink-0 text-[#F5C331]"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        aria-hidden="true"
                                    >
                                    <path
                                        d="M12 1.2 C13.1 5.9 15.2 8.5 22.8 11.7 C15.7 13.3 13.4 16.1 12 22.8 C10.6 16.1 8.3 13.3 1.2 11.7 C8.8 8.5 10.9 5.9 12 1.2 Z"
                                        fill="currentColor"
                                    />
                                </svg>
                                <span><?php echo esc_html( $benefit ); ?></span>

                            </span>

                        <?php endforeach; ?>

                    </div>
                </section>
            <?php endif; ?>

            <?php if ( ! empty( $ds_sp_videos ) ) : ?>
    <section
        class="mt-6"
        aria-label="<?php esc_attr_e( 'Product videos', 'drsaffron-custom' ); ?>"
    >
        <h2 class="mb-3 font-serif text-base font-normal leading-tight text-[#342344] sm:text-lg">
            <?php esc_html_e( 'Watch it in use', 'drsaffron-custom' ); ?>
        </h2>

        <div class="mt-3 grid grid-cols-2 items-start gap-2.5 sm:gap-3">

            <?php foreach ( $ds_sp_videos as $video_url ) : ?>
                <?php $video_url = esc_url( $video_url ); ?>

                <?php if ( $video_url && preg_match( '/\.(mp4|webm|ogg)(\?.*)?$/i', $video_url ) ) : ?>

                    <video
                        class="block h-[360px] w-full min-w-0 rounded-xl bg-[#F7F5FC] object-cover sm:h-[460px] lg:h-[540px]"
                        autoplay
                        muted
                        loop
                        playsinline
                        controls
                        preload="auto"
                        controlslist="nodownload"
                        aria-label="<?php echo esc_attr( $product->get_name() . ' product video' ); ?>"
                    >
                        <source src="<?php echo esc_url( $video_url ); ?>">
                    </video>

                <?php elseif ( $video_url ) : ?>

                    <a
                        class="flex min-h-[180px] items-center justify-center rounded-xl bg-[#F7F5FC] p-3 text-center text-xs text-[#5B40A1] no-underline"
                        href="<?php echo esc_url( $video_url ); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <?php esc_html_e( 'Watch product video ↗', 'drsaffron-custom' ); ?>
                    </a>

                <?php endif; ?>

            <?php endforeach; ?>

        </div>
    </section>
            <?php endif; ?>

         







<?php if ( ! empty( $ds_sp_ritual_ids ) ) : ?>

    <section
        class="mt-5 rounded-lg bg-[#F5F2FA] p-3 sm:p-4"
        aria-label="<?php esc_attr_e( 'Complete your routine', 'drsaffron-custom' ); ?>"
    >

        <!-- SECTION HEADING -->
        <div class="mb-3 flex items-center justify-between gap-2">
            <div>
                <h2 class="m-0 font-serif text-base font-normal leading-tight text-[#342344] sm:text-lg">
                    <?php esc_html_e( 'Complete your routine', 'drsaffron-custom' ); ?>
                </h2>

                <p class="mt-1 text-[10px] leading-relaxed text-[#78658C]">
                    Pair your skincare essentials for a complete routine.
                </p>
            </div>

            <span class="shrink-0 rounded-lg bg-white px-2 py-1 text-[9px] font-medium text-[#5B40A1]">
                <?php echo esc_html( count( $ds_sp_ritual_ids ) ); ?> ITEMS
            </span>
        </div>

        <!-- PRODUCT LIST -->
        <div class="grid gap-2.5">

            <?php foreach ( $ds_sp_ritual_ids as $ritual_id ) : ?>

                <?php
                $ritual_product = wc_get_product( $ritual_id );

                if ( ! $ritual_product || ! $ritual_product->is_visible() ) {
                    continue;
                }

                $ritual_url = $ritual_product->get_permalink();

                $ritual_image = $ritual_product->get_image(
                    'woocommerce_thumbnail',
                    array(
                        'class'   => 'h-full w-full object-contain',
                        'loading' => 'lazy',
                        'alt'     => $ritual_product->get_name(),
                    )
                );
                ?>

                <article class="grid min-w-0 grid-cols-[60px_minmax(0,1fr)_auto] items-center gap-3 rounded-lg  p-2.5 transition-all duration-200 hover:border-[#CFC0E5] shadow-sm sm:gap-3.5 sm:p-3">

                    <!-- PRODUCT IMAGE -->
                    <a
                        href="<?php echo esc_url( $ritual_url ); ?>"
                        class="flex size-[60px] items-center justify-center overflow-hidden rounded-lg"
                        aria-label="<?php echo esc_attr( $ritual_product->get_name() ); ?>"
                    >
                        <?php echo wp_kses_post( $ritual_image ); ?>
                    </a>

                    <!-- PRODUCT DETAILS -->
                    <div class="min-w-0">

                        <a
                            href="<?php echo esc_url( $ritual_url ); ?>"
                            class="block truncate text-[12px] font-medium leading-snug text-[#342344] no-underline transition-colors hover:text-[#5B40A1] sm:text-[13px]"
                        >
                            <?php echo esc_html( $ritual_product->get_name() ); ?>
                        </a>

                        <div class="mt-1 text-[12px] font-semibold text-[#5B40A1] [&_del]:mr-1 [&_del]:text-[10px] [&_del]:font-normal [&_del]:text-[#9B90A8] [&_ins]:no-underline">
                            <?php echo wp_kses_post( $ritual_product->get_price_html() ); ?>
                        </div>

                    </div>

                    <!-- ACTION BUTTON -->
                    <div class="shrink-0 text-white">

                        <?php if (
                            $ritual_product->is_purchasable() &&
                            $ritual_product->is_in_stock() &&
                            $ritual_product->is_type( 'simple' )
                        ) : ?>

                            <a
                                class="inline-flex min-h-8 items-center justify-center gap-1 rounded-lg bg-[#5B41A1] px-3 text-[11px] font-medium text-black no-underline transition-colors duration-200 hover:bg-[#49327F]  hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A995D5] sm:min-h-9 sm:px-3.5 sm:text-[11px]"
                                href="<?php echo esc_url( $ritual_product->add_to_cart_url() ); ?>"
                                data-quantity="1"
                                data-product_id="<?php echo esc_attr( $ritual_id ); ?>"
                                data-product_sku="<?php echo esc_attr( $ritual_product->get_sku() ); ?>"
                                rel="nofollow"
                                aria-label="<?php echo esc_attr( $ritual_product->add_to_cart_description() ); ?>"
                            >
                                Add To Cart
                            </a>

                        <?php else : ?>

                            <a
                                class="inline-flex min-h-8 items-center justify-center rounded-lg border border-[#5B40A1] bg-white px-3 text-[10px] font-medium text-[#5B40A1] no-underline transition-colors hover:bg-[#F3EFFA] sm:min-h-9 sm:px-3.5 sm:text-[11px]"
                                href="<?php echo esc_url( $ritual_url ); ?>"
                            >
                                View
                            </a>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

<?php endif; ?>
            

            <?php if ( ! empty( $ds_sp_offers ) ) : ?>
                <section class="mt-5" aria-label="<?php esc_attr_e( 'Available offers', 'drsaffron-custom' ); ?>">
                    <h2 class="mb-2.5 font-serif text-base font-normal leading-tight text-[#342344] sm:text-lg"><?php esc_html_e( 'Available offers', 'drsaffron-custom' ); ?></h2>
                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <?php foreach ( $ds_sp_offers as $offer ) : ?>
                            <div class="bg-[#F7F5FC] p-3 text-[10px] leading-relaxed text-[#78658C] sm:text-[11px]"><?php echo esc_html( $offer ); ?></div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            

            <div class="mt-5 min-w-0 max-w-full text-[24px] border-t border-[#DCD5EC] [&_details]:border-b [&_details]:border-[#DCD5EC] [&_summary]:flex [&_summary]:min-h-11 [&_summary]:cursor-pointer [&_summary]:items-center [&_summary]:justify-between [&_summary]:gap-3 [&_summary]:text-[11px] [&_summary]:text-[#342344] [&_summary]:list-none [&_summary::-webkit-details-marker]:hidden [&_.ds-accordion-content]:max-w-full [&_.ds-accordion-content]:overflow-x-auto [&_.ds-accordion-content]:break-words [&_.ds-accordion-content]:pb-3.5 [&_.ds-accordion-content]:text-[11px] [&_.ds-accordion-content]:leading-relaxed [&_.ds-accordion-content]:text-[#78658C] [&_.ds-accordion-content_p]:mb-2 [&_.ds-accordion-content_ul]:my-0 [&_.ds-accordion-content_ul]:pl-4 [&_.ds-accordion-content_a]:text-[#5B40A1] sm:[&_.ds-accordion-content]:text-xs sm:[&_summary]:text-xs [&_.ds-accordion-content_img]:h-auto [&_.ds-accordion-content_img]:max-w-full [&_.ds-accordion-content_table]:block [&_.ds-accordion-content_table]:max-w-full [&_.ds-accordion-content_table]:overflow-x-auto">
                <?php if ( '' !== trim( wp_strip_all_tags( $ds_sp_description ) ) ) : ?>
                    <details>
                        <summary>
                            <span><?php esc_html_e( 'More information', 'drsaffron-custom' ); ?></span>
                            <span data-ds-accordion-icon aria-hidden="true" class="font-serif text-lg text-[#40a17d]">+</span>
                        </summary>
                        <div class="ds-accordion-content min-w-0 max-w-full break-words ">
                            <?php echo wp_kses_post( apply_filters( 'the_content', $ds_sp_description ) ); ?>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if ( is_string( $ds_sp_ingredients ) && '' !== trim( $ds_sp_ingredients ) ) : ?>
                    <details>
                        <summary><span><?php esc_html_e( 'All ingredients', 'drsaffron-custom' ); ?></span><span data-ds-accordion-icon aria-hidden="true" class="font-serif text-lg text-[#5B40A1]">+</span></summary>
                        <div class="ds-accordion-content min-w-0 max-w-full break-words"><?php echo wp_kses_post( wpautop( $ds_sp_ingredients ) ); ?></div>
                    </details>
                <?php elseif ( is_array( $ds_sp_ingredients ) && ! empty( $ds_sp_ingredients ) ) : ?>
                    <details>
                        <summary><span><?php esc_html_e( 'All ingredients', 'drsaffron-custom' ); ?></span><span data-ds-accordion-icon aria-hidden="true" class="font-serif text-lg text-[#5B40A1]">+</span></summary>
                        <div class="ds-accordion-content min-w-0 max-w-full break-words"><ul><?php foreach ( $ds_sp_list( $ds_sp_ingredients ) as $ingredient ) : ?><li><?php echo esc_html( $ingredient ); ?></li><?php endforeach; ?></ul></div>
                    </details>
                <?php endif; ?>

                <?php if ( ! empty( $ds_sp_attributes ) ) : ?>
                    <details>
                        <summary><span><?php esc_html_e( 'Product Specifications', 'drsaffron-custom' ); ?></span><span data-ds-accordion-icon aria-hidden="true" class="font-serif text-lg text-[#5B40A1]">+</span></summary>
                        <div class="ds-accordion-content min-w-0 max-w-full break-words">
                            <ul>
                                <?php foreach ( $ds_sp_attributes as $attribute ) : ?>
                                    <?php
                                    if ( ! $attribute instanceof WC_Product_Attribute ) {
                                        continue;
                                    }
                                    $attribute_label = wc_attribute_label( $attribute->get_name() );
                                    $attribute_value = $product->get_attribute( $attribute->get_name() );
                                    if ( '' === trim( wp_strip_all_tags( $attribute_value ) ) ) {
                                        continue;
                                    }
                                    ?>
                                    <li><span class="text-[#342344]"><?php echo esc_html( $attribute_label ); ?>:</span> <?php echo esc_html( wp_strip_all_tags( $attribute_value ) ); ?></li>
                                <?php endforeach; ?>
                                <?php if ( $product->get_sku() ) : ?>
                                    <li><span class="text-[#342344]"><?php esc_html_e( 'SKU:', 'drsaffron-custom' ); ?></span> <?php echo esc_html( $product->get_sku() ); ?></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if ( comments_open() || get_comments_number() ) : ?>
                    <details>
                        <summary><span><?php esc_html_e( 'Customer reviews', 'drsaffron-custom' ); ?></span><span data-ds-accordion-icon aria-hidden="true" class="font-serif text-lg text-[#5B40A1]">+</span></summary>
                        <div class="ds-accordion-content min-w-0 max-w-full break-words [&_#review_form]:mt-4 [&_#respond]:mt-4 [&_#reply-title]:mb-3 [&_#reply-title]:font-serif [&_#reply-title]:text-lg [&_#reply-title]:font-normal [&_#reply-title]:text-[#342344] [&_label]:mb-1 [&_label]:block [&_label]:text-[10px] [&_label]:text-[#78658C] [&_textarea]:w-full [&_textarea]:rounded-lg [&_textarea]:border [&_textarea]:border-[#DCD5EC] [&_textarea]:bg-white [&_textarea]:p-3 [&_textarea]:text-xs [&_textarea]:text-[#342344] [&_input:not([type=checkbox]):not([type=radio])]:min-h-10 [&_input:not([type=checkbox]):not([type=radio])]:rounded-lg [&_input:not([type=checkbox]):not([type=radio])]:border [&_input:not([type=checkbox]):not([type=radio])]:border-[#DCD5EC] [&_input:not([type=checkbox]):not([type=radio])]:bg-white [&_input:not([type=checkbox]):not([type=radio])]:px-3 [&_input:not([type=checkbox]):not([type=radio])]:text-xs [&_input:not([type=checkbox]):not([type=radio])]:text-[#342344] [&_input[type=submit]]:cursor-pointer [&_input[type=submit]]:rounded-full [&_input[type=submit]]:border-0 [&_input[type=submit]]:bg-[#5B40A1] [&_input[type=submit]]:px-5 [&_input[type=submit]]:py-2.5 [&_input[type=submit]]:text-[10px] [&_input[type=submit]]:text-white">
                            <?php comments_template(); ?>
                        </div>
                    </details>
                <?php endif; ?>
            </div>

        </section>
    </div>

    <?php
    /** Render extension output and the custom Related Products section below the full product layout. */
    do_action( 'woocommerce_after_single_product_summary' );
    ?>
</div>

        <script>
        (function () {
            'use strict';

            function initProductDescription() {
                document.querySelectorAll('[data-ds-product-description]').forEach(function (description) {
                    if (description.dataset.ready === 'true') return;
                    description.dataset.ready = 'true';
                    var toggle = description.parentElement.querySelector('[data-ds-description-toggle]');
                    if (!toggle) return;

                    function updateToggle() {
                        if (description.classList.contains('line-clamp-none')) {
                            toggle.hidden = false;
                            toggle.classList.remove('hidden');
                            return;
                        }
                        var hasMore = description.scrollHeight > description.clientHeight + 2;
                        toggle.hidden = !hasMore;
                        toggle.classList.toggle('hidden', !hasMore);
                    }

                    window.requestAnimationFrame(function () {
                        window.requestAnimationFrame(updateToggle);
                    });
                    if ('ResizeObserver' in window) {
                        var descriptionObserver = new ResizeObserver(updateToggle);
                        descriptionObserver.observe(description);
                    }
                    toggle.addEventListener('click', function () {
                        var expanded = description.classList.toggle('line-clamp-none');
                        description.classList.toggle('line-clamp-5', !expanded);
                        toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                        toggle.textContent = expanded ? 'View Less' : 'View More';
                    });
                    window.addEventListener('resize', updateToggle, { passive: true });
                });
            }

            function initProductGallery() {
                document.querySelectorAll('[data-ds-product-gallery]').forEach(function (gallery) {
                    if (gallery.dataset.galleryReady === 'true') return;
                    gallery.dataset.galleryReady = 'true';

                    var mainImage = gallery.querySelector('[data-ds-gallery-main-image]');
                    var thumbnails = Array.prototype.slice.call(gallery.querySelectorAll('[data-ds-gallery-thumb]'));
                    var counter = gallery.querySelector('[data-ds-gallery-counter]');
                    if (!mainImage || !thumbnails.length) return;

                    thumbnails.forEach(function (button) {
                        button.addEventListener('click', function () {
                            var nextSrc = button.getAttribute('data-image-src');
                            if (!nextSrc) return;

                            mainImage.classList.add('opacity-50');
                            var nextSrcset = button.getAttribute('data-image-srcset');
                            var nextSizes = button.getAttribute('data-image-sizes');
                            if (nextSrcset) mainImage.setAttribute('srcset', nextSrcset);
                            else mainImage.removeAttribute('srcset');
                            if (nextSizes) mainImage.setAttribute('sizes', nextSizes);
                            else mainImage.removeAttribute('sizes');

                            mainImage.alt = button.getAttribute('data-image-alt') || '';
                            mainImage.onload = function () { mainImage.classList.remove('opacity-50'); };
                            mainImage.onerror = function () { mainImage.classList.remove('opacity-50'); };
                            mainImage.src = nextSrc;
                            thumbnails.forEach(function (item) {
            var active = item === button;

            item.setAttribute('aria-pressed', active ? 'true' : 'false');

            item.classList.toggle('border-[#5B41A1]', active);
            item.classList.toggle('border-transparent', !active);

            item.classList.toggle('opacity-100', active);
            item.classList.toggle('opacity-60', !active);
        });

                    
                        });
                    });
                });
            }

            function initAccordionIndicators() {
                document.querySelectorAll('details').forEach(function (details) {
                    if (details.dataset.iconReady === 'true') return;
                    var icon = details.querySelector('[data-ds-accordion-icon]');
                    if (!icon) return;
                    details.dataset.iconReady = 'true';
                    details.addEventListener('toggle', function () {
                        icon.textContent = details.open ? '−' : '+';
                    });
                });
            }

            function initProductPage() {
                initProductDescription();
                initProductGallery();
                initAccordionIndicators();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initProductPage, { once: true });
            } else {
                initProductPage();
            }
            window.addEventListener('load', initProductDescription, { once: true });
        })();
        </script>

        <?php
        do_action( 'woocommerce_after_single_product' );
