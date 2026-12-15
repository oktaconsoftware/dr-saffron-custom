<?php

if (!defined('ABSPATH')) {
    exit;
}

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



function drsaffron_custom_assets() {

    $theme_version = wp_get_theme()->get('Version');

    // Compiled Tailwind CSS
    $tailwind_file = get_template_directory() . '/assets/css/tailwind.css';

    if (file_exists($tailwind_file)) {
        wp_enqueue_style(
            'drsaffron-tailwind',
            get_template_directory_uri() . '/assets/css/tailwind.css',
            array(),
            filemtime($tailwind_file)
        );
    }

    // Main WordPress theme stylesheet
    $style_file = get_stylesheet_directory() . '/style.css';

    if (file_exists($style_file)) {
        wp_enqueue_style(
            'drsaffron-theme',
            get_stylesheet_uri(),
            array('drsaffron-tailwind'),
            filemtime($style_file)
        );
    }

    // Theme JavaScript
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
 * Dr. Saffron — Global branded page loader
 * Works across all frontend pages.
 */

// 1. Loader styles and early loading state.
add_action('wp_head', 'drsaffron_global_loader_head', 1);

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
            background: #FAF7FF;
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

        #ds-global-page-loader .ds-loader-content {
            text-align: center;
        }

        #ds-global-page-loader .ds-loader-brand {
            color: #2E1065;
            font: 400 29px/1.1 Georgia, serif;
            letter-spacing: -.025em;
        }

        #ds-global-page-loader .ds-loader-subtitle {
            margin-top: 10px;
            color: #78658C;
            font: 700 9px/1.5 Manrope, sans-serif;
            letter-spacing: .2em;
            text-transform: uppercase;
        }

        #ds-global-page-loader .ds-loader-spinner {
            width: 36px;
            height: 36px;
            margin: 0 auto 20px;
            border: 2px solid #E9DDF5;
            border-top-color: #6D28D9;
            border-right-color: #6D28D9;
            border-radius: 50%;
            animation: ds-global-spin .8s linear infinite;
        }

        @keyframes ds-global-spin {
            to { transform: rotate(360deg); }
        }

        @media (prefers-reduced-motion: reduce) {
            #ds-global-page-loader {
                transition: none;
            }

            #ds-global-page-loader .ds-loader-spinner {
                animation-duration: 1.8s;
            }
        }
    </style>

    <script>
        document.documentElement.classList.add('ds-global-loading');
    </script>
    <?php
}


// 2. Loader HTML at the beginning of the body.
add_action('wp_body_open', 'drsaffron_global_loader_markup', 1);

function drsaffron_global_loader_markup() {
    if (is_admin()) {
        return;
    }
    ?>
    <div
        id="ds-global-page-loader"
        role="status"
        aria-live="polite"
        aria-label="Loading Dr. Saffron"
        aria-hidden="false"
    >
        <div class="ds-loader-content">
            <div class="ds-loader-spinner" aria-hidden="true"></div>
            <div class="ds-loader-brand">Dr. Saffron</div>
            <div class="ds-loader-subtitle">
                Preparing your skincare ritual
            </div>
        </div>
    </div>
    <?php
}


// 3. Loader behavior.
add_action('wp_footer', 'drsaffron_global_loader_script', 99);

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

            clearTimeout(failsafe);

            window.setTimeout(function () {
                html.classList.remove('ds-global-loaded');
            }, 350);
        }

        function showLoader() {
            html.classList.remove('ds-global-loaded');
            html.classList.add('ds-global-loading');

            if (loader) {
                loader.setAttribute('aria-hidden', 'false');
            }

            clearTimeout(failsafe);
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

            var link = event.target.closest('a[href]');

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

        // Failsafe.
        failsafe = window.setTimeout(hideLoader, 10000);

    })();
    </script>
    <?php
}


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