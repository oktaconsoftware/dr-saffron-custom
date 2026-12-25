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
 */
function drsaffron_custom_assets() {
    // Compiled Tailwind CSS.
    $tailwind_file = get_template_directory() . '/assets/css/tailwind.css';

    if (file_exists($tailwind_file)) {
        wp_enqueue_style(
            'drsaffron-tailwind',
            get_template_directory_uri() . '/assets/css/tailwind.css',
            array(),
            filemtime($tailwind_file)
        );
    }

    // Main WordPress theme stylesheet.
    $style_file = get_stylesheet_directory() . '/style.css';

    if (file_exists($style_file)) {
        wp_enqueue_style(
            'drsaffron-theme',
            get_stylesheet_uri(),
            array('drsaffron-tailwind'),
            filemtime($style_file)
        );
    }

    // Theme JavaScript.
    $js_file = get_template_directory() . '/assets/js/storefront.js';

    if (file_exists($js_file)) {
        wp_enqueue_script(
            'drsaffron-script',
            get_template_directory_uri() . '/assets/js/storefront.js',
            array(),
            filemtime($js_file),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'drsaffron_custom_assets');


/**
 * Dr. Saffron — global branded page loader.
 * Uses assets/images/logo.png with an animated ring.
 */

// 1. Loader styles and early loading state.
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
            transition: opacity .28s ease, visibility .28s ease;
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

        #ds-global-page-loader .ds-loader-widget {
            display: flex;
            width: min(100%, 280px);
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px 28px 26px;
            border: 1px solid rgba(91, 64, 161, .10);
            border-radius: 24px;
            background: rgba(255, 255, 255, .82);
            box-shadow: 0 18px 55px rgba(52, 35, 68, .08);
            text-align: center;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        #ds-global-page-loader .ds-loader-logo-wrap {
            position: relative;
            display: grid;
            width: 96px;
            height: 96px;
            flex: 0 0 96px;
            place-items: center;
            margin: 0 auto 21px;
        }

        /* Animated spinner ring around the brand logo. */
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

        #ds-global-page-loader .ds-loader-brand {
            margin: 0;
            color: #342344;
            font: 400 25px/1.15 Georgia, serif;
            letter-spacing: -.025em;
        }

        #ds-global-page-loader .ds-loader-subtitle {
            margin-top: 9px;
            color: #78658C;
            font: 400 9px/1.6 "Avenir Next", Avenir, sans-serif;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        #ds-global-page-loader .ds-loader-progress {
            width: 112px;
            height: 2px;
            margin-top: 19px;
            overflow: hidden;
            border-radius: 999px;
            background: #E7E0F1;
        }

        #ds-global-page-loader .ds-loader-progress::after {
            display: block;
            width: 42%;
            height: 100%;
            border-radius: inherit;
            background: #5B40A1;
            content: "";
            animation: ds-global-progress 1.35s ease-in-out infinite;
        }

        @keyframes ds-global-spin {
            to { transform: rotate(360deg); }
        }

        @keyframes ds-global-logo-pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(.96); }
        }

        @keyframes ds-global-progress {
            0% { transform: translateX(-110%); }
            100% { transform: translateX(270%); }
        }

        @media (max-width: 480px) {
            #ds-global-page-loader .ds-loader-widget {
                width: min(100%, 250px);
                padding: 26px 22px 23px;
                border-radius: 21px;
            }

        

            #ds-global-page-loader .ds-loader-logo {
                width: 62px;
                height: 62px;
                max-width: 62px;
                max-height: 62px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #ds-global-page-loader,
            #ds-global-page-loader * {
                transition: none !important;
                animation-duration: 1.8s !important;
            }
        }
    </style>

    <script>
        document.documentElement.classList.add('ds-global-loading');
    </script>
    <?php
}

//add_action('wp_head', 'drsaffron_global_loader_head', 1);


// 2. Loader HTML at the beginning of the body.
function drsaffron_global_loader_markup() {
    if (is_admin()) {
        return;
    }

    $ds_loader_logo = get_template_directory_uri() . '/assets/images/logo.png';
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
                    decoding="async"
                >
            </div>
            
        </div>
    </div>
    <?php
}
//add_action('wp_body_open', 'drsaffron_global_loader_markup', 1);


// 3. Loader behavior.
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
        var failsafe;

        function hideLoader() {
            html.classList.remove('ds-global-loading');
            html.classList.add('ds-global-loaded');

            if (loader) {
                loader.setAttribute('aria-hidden', 'true');
            }

            window.clearTimeout(failsafe);

            window.setTimeout(function () {
                html.classList.remove('ds-global-loaded');
            }, 350);
        }

        function showLoader() {
            // Keep the loader element in the DOM so it can be reused
            // for subsequent internal page navigations.
            if (!loader) {
                loader = document.getElementById('ds-global-page-loader');
            }

            if (!loader) return;

            html.classList.remove('ds-global-loaded');
            html.classList.add('ds-global-loading');
            loader.setAttribute('aria-hidden', 'false');

            window.clearTimeout(failsafe);
            failsafe = window.setTimeout(hideLoader, 10000);
        }

        // Finish initial page loading.
        if (document.readyState === 'complete') {
            window.setTimeout(hideLoader, 180);
        } else {
            window.addEventListener('load', function () {
                window.setTimeout(hideLoader, 180);
            }, { once: true });
        }

        // Show loader when navigating to another internal page.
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
                href.startsWith('#') ||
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
                    destination.search === window.location.search &&
                    destination.hash
                ) {
                    return;
                }

                showLoader();
            } catch (error) {
                // Ignore invalid URLs.
            }
        });

        // Also handle refreshes and regular form/page navigation.
        window.addEventListener('beforeunload', showLoader);

        // Handle browser back/forward cache.
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                hideLoader();
            }
        });

        // Failsafe: never leave the page covered indefinitely.
        failsafe = window.setTimeout(hideLoader, 10000);
    })();
    </script>
    <?php
}
//add_action('wp_footer', 'drsaffron_global_loader_script', 99);


/**
 * Remove default WooCommerce sidebar from single product pages.
 */
add_action('wp', function () {
    if (is_product()) {
        remove_action(
            'woocommerce_sidebar',
            'woocommerce_get_sidebar',
            10
        );
    }
}, 20);


/**
 * Hide WooCommerce added-to-cart success message
 * on single product pages only.
 */
/**
 * Remove WooCommerce "Added to cart" notification
 * on single product pages only.
 */
add_action('wp_footer', function () {

    if (!is_product()) {
        return;
    }
    ?>
    <script>
    (function () {
        'use strict';

        function removeCartSuccessNotices(root) {
            var selectors = [
                '.woocommerce-message',
                '.wc-block-components-notice-banner.is-success'
            ].join(',');

            var notices = [];

            if (root && root.nodeType === 1 && root.matches(selectors)) {
                notices.push(root);
            }

            if (root && root.querySelectorAll) {
                notices = notices.concat(
                    Array.from(root.querySelectorAll(selectors))
                );
            }

            notices.forEach(function (notice) {
                var message = (notice.textContent || '').toLowerCase();

                if (
                    message.includes('added to your cart') ||
                    message.includes('added to the cart')
                ) {
                    notice.remove();
                }
            });
        }

        // Remove notices already present.
        removeCartSuccessNotices(document.body);

        // Watch for notices inserted by WooCommerce AJAX.
        var observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                mutation.addedNodes.forEach(function (node) {
                    removeCartSuccessNotices(node);
                });

                if (mutation.type === 'characterData') {
                    removeCartSuccessNotices(mutation.target.parentElement);
                }
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true,
            characterData: true
        });

    })();
    </script>
    <?php
}, 999);



