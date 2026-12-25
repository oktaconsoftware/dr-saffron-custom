<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup.
 */
function drsaffron_custom_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('woocommerce');

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'drsaffron-custom'),
        'footer'  => __('Footer Menu', 'drsaffron-custom'),
    ));
}
add_action('after_setup_theme', 'drsaffron_custom_setup');

/**
 * Enqueue theme assets.
 * Empty JavaScript files are skipped to avoid an unnecessary request.
 */
function drsaffron_custom_assets() {
    // Compiled Tailwind CSS.
    $tailwind_file = get_template_directory() . '/assets/css/tailwind.css';

    if (is_file($tailwind_file)) {
        wp_enqueue_style(
            'drsaffron-tailwind',
            get_template_directory_uri() . '/assets/css/tailwind.css',
            array(),
            (string) filemtime($tailwind_file)
        );
    }

    // Main WordPress theme stylesheet.
    $style_file = get_stylesheet_directory() . '/style.css';

    if (is_file($style_file)) {
        wp_enqueue_style(
            'drsaffron-theme',
            get_stylesheet_uri(),
            array('drsaffron-tailwind'),
            (string) filemtime($style_file)
        );
    }

    // Theme JavaScript. Do not enqueue the file if it is empty.
    $js_file = get_template_directory() . '/assets/js/storefront.js';

    if (is_file($js_file) && filesize($js_file) > 0) {
        wp_enqueue_script(
            'drsaffron-script',
            get_template_directory_uri() . '/assets/js/storefront.js',
            array(),
            (string) filemtime($js_file),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'drsaffron_custom_assets');


/**
 * Dr. Saffron global page loader.
 * The logo and animated ring are retained, but the white card behind them
 * has been removed. The loader now hides after DOMContentLoaded rather than
 * waiting for every image, video, font and other resource to finish loading.
 */

/**
 * Output the loader styles and add the initial loading class early.
 */
function drsaffron_global_loader_head() {
    if (is_admin()) {
        return;
    }
    ?>
    <style id="drsaffron-global-loader-css">
        #ds-global-page-loader {
            position: fixed;
            inset: 0;
            z-index: 999999;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #EDECFA;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity .18s ease, visibility .18s ease;
        }

        html.ds-global-loading #ds-global-page-loader {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        html.ds-global-loaded #ds-global-page-loader {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        /* Transparent loader wrapper: no white block, border or shadow. */
        #ds-global-page-loader .ds-loader-widget {
            display: flex;
            width: auto;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            text-align: center;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
        }

        #ds-global-page-loader .ds-loader-logo-wrap {
            position: relative;
            display: grid;
            width: 96px;
            height: 96px;
            flex: 0 0 96px;
            place-items: center;
            margin: 0 auto;
        }

        /* Animated purple ring around the brand logo. */
        #ds-global-page-loader .ds-loader-logo-wrap::before {
            position: absolute;
            inset: 0;
            border: 2px solid #E6E0F1;
            border-top-color: #5B40A1;
            border-right-color: #BDA7E7;
            border-radius: 50%;
            content: "";
            animation: ds-global-spin .9s linear infinite;
        }

        #ds-global-page-loader .ds-loader-logo {
            display: block;
            width: 70px;
            height: 70px;
            max-width: 70px;
            max-height: 70px;
            margin: 0;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            object-fit: contain;
            animation: ds-global-logo-pulse 1.8s ease-in-out infinite;
        }

        @keyframes ds-global-spin {
            to { transform: rotate(360deg); }
        }

        @keyframes ds-global-logo-pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(.96); }
        }

        @media (max-width: 480px) {
            #ds-global-page-loader .ds-loader-logo-wrap {
                width: 82px;
                height: 82px;
                flex-basis: 82px;
            }

            #ds-global-page-loader .ds-loader-logo {
                width: 60px;
                height: 60px;
                max-width: 60px;
                max-height: 60px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #ds-global-page-loader,
            #ds-global-page-loader * {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>

    <script>
        document.documentElement.classList.add('ds-global-loading');
    </script>
    <?php
}
add_action('wp_head', 'drsaffron_global_loader_head', 1);


/**
 * Add the loader immediately after the opening body tag.
 */
function drsaffron_global_loader_markup() {
    if (is_admin()) {
        return;
    }

    $ds_loader_logo_path = get_template_directory() . '/assets/images/logo.avif';
    $ds_loader_logo = get_template_directory_uri() . '/assets/images/logo.avif';

    if (file_exists($ds_loader_logo_path)) {
        $ds_loader_logo .= '?ver=' . filemtime($ds_loader_logo_path);
    }
    ?>
    <div
        id="ds-global-page-loader"
        role="status"
        aria-live="polite"
        aria-label="Loading Dr. Saffron"
        aria-hidden="false"
    >
        <div class="ds-loader-widget">
            <div class="ds-loader-logo-wrap" aria-hidden="true">
                <img
                    class="ds-loader-logo"
                    src="<?php echo esc_url($ds_loader_logo); ?>"
                    alt=""
                    width="70"
                    height="70"
                    fetchpriority="high"
                    loading="eager"
                    decoding="async"
                >
            </div>
        </div>
    </div>
    <?php
}
add_action('wp_body_open', 'drsaffron_global_loader_markup', 1);

/**
 * Loader behavior.
 * Hide after the document has been parsed; do not wait for window.load.
 */
function drsaffron_global_loader_script() {
    if (is_admin()) {
        return;
    }
    ?>
    <script id="drsaffron-global-loader-js">
    (function () {
        'use strict';

        var html = document.documentElement;
        var loader = document.getElementById('ds-global-page-loader');
        var failsafe = null;
        var hideTimer = null;

        function hideLoader() {
            html.classList.remove('ds-global-loading');
            html.classList.add('ds-global-loaded');

            if (loader) {
                loader.setAttribute('aria-hidden', 'true');
            }

            if (failsafe) {
                window.clearTimeout(failsafe);
                failsafe = null;
            }

            if (hideTimer) {
                window.clearTimeout(hideTimer);
            }

            hideTimer = window.setTimeout(function () {
                html.classList.remove('ds-global-loaded');
                hideTimer = null;
            }, 220);
        }

        function showLoader() {
            if (!loader) {
                loader = document.getElementById('ds-global-page-loader');
            }

            if (!loader) {
                return;
            }

            if (hideTimer) {
                window.clearTimeout(hideTimer);
                hideTimer = null;
            }

            html.classList.remove('ds-global-loaded');
            html.classList.add('ds-global-loading');
            loader.setAttribute('aria-hidden', 'false');

            if (failsafe) {
                window.clearTimeout(failsafe);
            }

            // Never leave the screen covered if a navigation is interrupted.
            failsafe = window.setTimeout(hideLoader, 8000);
        }

        // Hide as soon as the HTML is parsed, not after every asset is loaded.
        function finishInitialDocumentLoad() {
            window.setTimeout(hideLoader, 80);
        }

        if (document.readyState === 'loading') {
            document.addEventListener(
                'DOMContentLoaded',
                finishInitialDocumentLoad,
                { once: true }
            );
        } else {
            finishInitialDocumentLoad();
        }

        // Show the loader only for normal same-site page navigations.
        document.addEventListener('click', function (event) {
            if (event.defaultPrevented ||
                event.button !== 0 ||
                event.metaKey ||
                event.ctrlKey ||
                event.shiftKey ||
                event.altKey) {
                return;
            }

            var target = event.target;
            var link = target && typeof target.closest === 'function'
                ? target.closest('a[href]')
                : null;

            if (!link ||
                link.hasAttribute('download') ||
                (link.target && link.target !== '_self') ||
                link.matches('.ajax_add_to_cart, .add_to_cart_button')) {
                return;
            }

            var href = link.getAttribute('href');

            if (!href ||
                href.charAt(0) === '#' ||
                /^(mailto:|tel:|javascript:)/i.test(href)) {
                return;
            }

            try {
                var destination = new URL(link.href, window.location.href);

                if (destination.origin !== window.location.origin) {
                    return;
                }

                if (
                    destination.pathname === window.location.pathname &&
                    destination.search === window.location.search
                ) {
                    return;
                }

                showLoader();
            } catch (error) {
                // Ignore invalid URLs.
            }
        });

        // Cover regular form submissions/navigation only while the old page exits.
        window.addEventListener('beforeunload', showLoader);

        // Restore the correct state when returning through browser history.
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                hideLoader();
            }
        });

        // Safety fallback for interrupted or unusually slow navigations.
        failsafe = window.setTimeout(hideLoader, 8000);
    })();
    </script>
    <?php
}
add_action('wp_footer', 'drsaffron_global_loader_script', 99);


/**
 * Remove the default WooCommerce sidebar from single product pages.
 */
function drsaffron_remove_single_product_sidebar() {
    if (function_exists('is_product') && is_product()) {
        remove_action(
            'woocommerce_sidebar',
            'woocommerce_get_sidebar',
            10
        );
    }
}
add_action('wp', 'drsaffron_remove_single_product_sidebar', 20);


/**
 * Hide WooCommerce's "added to cart" success notice on single product pages.
 * This does not disable add-to-cart functionality or other notices.
 */
function drsaffron_remove_single_product_cart_success_notice() {
    if (!function_exists('is_product') || !is_product()) {
        return;
    }
    ?>
    <script id="drsaffron-remove-cart-success-notice">
    (function () {
        'use strict';

        var selectors = [
            '.woocommerce-message',
            '.wc-block-components-notice-banner.is-success'
        ].join(',');

        function removeCartSuccessNotices(root) {
            if (!root) {
                return;
            }

            var notices = [];

            if (root.nodeType === 1 && root.matches && root.matches(selectors)) {
                notices.push(root);
            }

            if (root.querySelectorAll) {
                notices = notices.concat(
                    Array.prototype.slice.call(root.querySelectorAll(selectors))
                );
            }

            notices.forEach(function (notice) {
                var message = (notice.textContent || '').toLowerCase();

                if (
                    message.indexOf('added to your cart') !== -1 ||
                    message.indexOf('added to the cart') !== -1
                ) {
                    notice.remove();
                }
            });
        }

        function initCartNoticeObserver() {
            if (!document.body || !('MutationObserver' in window)) {
                return;
            }

            removeCartSuccessNotices(document.body);

            var observer = new MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    mutation.addedNodes.forEach(function (node) {
                        if (node.nodeType === 1) {
                            removeCartSuccessNotices(node);
                        }
                    });

                    if (mutation.type === 'characterData' && mutation.target.parentElement) {
                        removeCartSuccessNotices(mutation.target.parentElement);
                    }
                });
            });

            observer.observe(document.body, {
                childList: true,
                subtree: true,
                characterData: true
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCartNoticeObserver, { once: true });
        } else {
            initCartNoticeObserver();
        }
    })();
    </script>
    <?php
}
add_action('wp_footer', 'drsaffron_remove_single_product_cart_success_notice', 999);
