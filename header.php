<?php
/**
 * Dr. Saffron — responsive storefront header.
 * Uses the WordPress "primary" menu and WooCommerce account/cart URLs.
 * Replace the active theme's header.php with this file.
 *
 * @package DrSaffron
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$ds_account_url = function_exists( 'wc_get_page_permalink' )
    ? wc_get_page_permalink( 'myaccount' )
    : wp_login_url();

$ds_cart_url = function_exists( 'wc_get_cart_url' )
    ? wc_get_cart_url()
    : home_url( '/' );

$ds_cart_count = ( function_exists( 'WC' ) && WC() && WC()->cart )
    ? WC()->cart->get_cart_contents_count()
    : 0;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Announcement ticker -->
<div class="ds-ticker" aria-label="Store announcements">
    <div class="ds-ticker-track">
        <div class="ds-ticker-content">
            <span>✦ 5% OFF — LIMITED OFFER UNTIL 31 OCTOBER 2027</span>
            <span>☼ YOUR SKIN DESERVES DAILY SUNSCREEN</span>
            <span>♡ DISCOVER YOUR DAILY SKINCARE ESSENTIALS</span>
            <span>✦ 5% OFF — LIMITED OFFER UNTIL 31 OCTOBER 2027</span>
            <span>☼ YOUR SKIN DESERVES DAILY SUNSCREEN</span>
            <span>♡ DISCOVER YOUR DAILY SKINCARE ESSENTIALS</span>
        </div>
    </div>
</div>

<header class="ds-header" id="ds-site-header">
    <div class="ds-header-inner">
        <!-- Brand -->
        <div class="ds-brand">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ds-brand-text">
                    <span class="ds-brand-doctor">Dr.</span>
                    <span class="ds-brand-name">Saffron</span>
                </a>
            <?php endif; ?>
        </div>

        <!-- Desktop navigation: edit links in Appearance > Menus -->
        <nav class="ds-nav" aria-label="Main navigation">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'ds-nav-list',
                    'fallback_cb'    => false,
                    'depth'          => 2,
                )
            );
            ?>
        </nav>

        <!-- Header actions -->
        <div class="ds-actions">
            <button
                type="button"
                class="ds-action-button ds-search-button"
                aria-label="Open product search"
                aria-controls="ds-search-panel"
                aria-expanded="false"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="10.8" cy="10.8" r="7"></circle>
                    <path d="m16 16 5 5"></path>
                </svg>
            </button>

            <a
                href="<?php echo esc_url( $ds_account_url ); ?>"
                class="ds-action-button"
                aria-label="My account"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                </svg>
            </a>

            <a
                href="<?php echo esc_url( $ds_cart_url ); ?>"
                class="ds-action-button ds-cart-button"
                aria-label="Shopping cart, <?php echo esc_attr( $ds_cart_count ); ?> items"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h9.1a2 2 0 0 0 2-1.6L22 7H6"></path>
                    <circle cx="10" cy="21" r="1"></circle>
                    <circle cx="19" cy="21" r="1"></circle>
                </svg>
                <span class="ds-cart-count" <?php echo $ds_cart_count ? '' : 'hidden'; ?>>
                    <?php echo esc_html( $ds_cart_count ); ?>
                </span>
            </a>

            <button
                type="button"
                class="ds-mobile-toggle"
                aria-label="Open navigation menu"
                aria-controls="ds-mobile-nav"
                aria-expanded="false"
            >
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <!-- Search drawer -->
    <div class="ds-search-panel" id="ds-search-panel" hidden>
        <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="ds-search-form">
            <label class="screen-reader-text" for="ds-header-search">Search products</label>
            <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="10.8" cy="10.8" r="7"></circle>
                <path d="m16 16 5 5"></path>
            </svg>
            <input
                id="ds-header-search"
                type="search"
                name="s"
                placeholder="Search skincare essentials..."
                value="<?php echo esc_attr( get_search_query() ); ?>"
            >
            <input type="hidden" name="post_type" value="product">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- Mobile navigation uses the same WordPress menu -->
    <nav class="ds-mobile-nav" id="ds-mobile-nav" aria-label="Mobile navigation" hidden>
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'ds-mobile-menu-list',
                'fallback_cb'    => false,
                'depth'          => 2,
            )
        );
        ?>
        <div class="ds-mobile-quick-links">
            <a href="<?php echo esc_url( $ds_account_url ); ?>">My Account</a>
            <a href="<?php echo esc_url( $ds_cart_url ); ?>">Shopping Bag <span>(<?php echo esc_html( $ds_cart_count ); ?>)</span></a>
        </div>
    </nav>
</header>

<style id="ds-header-styles">

    
:root {
    --ds-header-purple: #8b35cf;
    --ds-header-purple-dark: #64239c;
    --ds-header-purple-soft: #f7f0fc;
    --ds-header-ink: #2c2432;
    --ds-header-muted: #756b7d;
    --ds-header-border: #eee7f3;
    --ds-header-white: #fff;
}

/* Announcement strip */
.ds-ticker {
    position: relative;
    z-index: 100001;
    width: 100%;
    overflow: hidden;
    background: linear-gradient(90deg, #8e35d1 0%, #a044df 52%, #8732ca 100%);
    color: #fff;
}
.ds-ticker-track { width: 100%; overflow: hidden; }
.ds-ticker-content {
    display: flex;
    width: max-content;
    align-items: center;
    animation: ds-ticker-scroll 38s linear infinite;
    will-change: transform;
}
.ds-ticker-content span {
    flex: 0 0 auto;
    padding: 10px clamp(24px, 3vw, 48px);
    color: #fff;
    font-family: inherit;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .15em;
    line-height: 1.2;
    text-transform: uppercase;
    white-space: nowrap;
}
.ds-ticker:hover .ds-ticker-content { animation-play-state: paused; }
@keyframes ds-ticker-scroll {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}

/* Main header */
.ds-header {
    position: sticky;
    top: 0;
    z-index: 100000;
    width: 100%;
    background: rgba(255,255,255,.97);
    border-bottom: 1px solid var(--ds-header-border);
    box-shadow: 0 5px 24px rgba(44, 25, 58, .035);
    -webkit-backdrop-filter: blur(14px);
    backdrop-filter: blur(14px);
}
.ds-header-inner {
    display: grid;
    /* Keep the logo on the left and group navigation + actions on the right. */
    grid-template-columns: minmax(220px, 1fr) auto auto;
    align-items: center;
    gap: clamp(24px, 3vw, 54px);
    width: min(100% - 72px, 1540px);
    min-height: 112px;
    margin: 0 auto;
}

/* Brand */
.ds-brand { display: flex; align-items: center; justify-self: start; min-width: 0; }
.ds-brand a { display: inline-flex; align-items: center; text-decoration: none; }
.ds-brand .custom-logo-link { max-width: 100%; }
.ds-brand img.custom-logo {
    display: block;
    width: auto;
    height: auto;
    max-width: 238px;
    max-height: 82px;
    object-fit: contain;
}
.ds-brand-text { flex-direction: column; align-items: flex-start !important; color: var(--ds-header-purple-dark); }
.ds-brand-doctor { margin: 0 0 -7px 5px; font: italic 600 18px/1 Georgia,serif; }
.ds-brand-name { font: italic 600 47px/.95 Georgia,serif; letter-spacing: -.065em; }

/* Desktop navigation */
.ds-nav { display: flex; align-items: center; justify-content: flex-end; min-width: 0; }
.ds-nav ul.ds-nav-list {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: clamp(28px, 3.1vw, 54px);
    margin: 0;
    padding: 0;
    list-style: none;
}
.ds-nav .ds-nav-list > li { position: relative; margin: 0; padding: 0; list-style: none; }
.ds-nav .ds-nav-list > li > a {
    position: relative;
    display: inline-flex;
    align-items: center;
    min-height: 48px;
    padding: 4px 0;
    color: var(--ds-header-ink);
    font-family: inherit;
    font-size: 15px;
    font-weight: 650;
    letter-spacing: .025em;
    line-height: 1.2;
    text-decoration: none;
    white-space: nowrap;
    transition: color .2s ease;
}
.ds-nav .ds-nav-list > li > a::after {
    position: absolute;
    right: 0;
    bottom: 4px;
    left: 0;
    height: 2px;
    border-radius: 2px;
    background: var(--ds-header-purple);
    content: "";
    transform: scaleX(0);
    transform-origin: left;
    transition: transform .22s ease;
}
.ds-nav .ds-nav-list > li:hover > a,
.ds-nav .ds-nav-list > li:focus-within > a,
.ds-nav .ds-nav-list > li.current-menu-item > a,
.ds-nav .ds-nav-list > li.current-menu-ancestor > a { color: var(--ds-header-purple-dark); }
.ds-nav .ds-nav-list > li:hover > a::after,
.ds-nav .ds-nav-list > li:focus-within > a::after,
.ds-nav .ds-nav-list > li.current-menu-item > a::after,
.ds-nav .ds-nav-list > li.current-menu-ancestor > a::after { transform: scaleX(1); }

/* Desktop submenu */
.ds-nav .sub-menu {
    position: absolute;
    top: calc(100% - 2px);
    left: -22px;
    z-index: 20;
    display: block;
    min-width: 225px;
    margin: 0;
    padding: 10px;
    border: 1px solid var(--ds-header-border);
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 18px 45px rgba(47, 22, 65, .12);
    opacity: 0;
    visibility: hidden;
    transform: translateY(8px);
    transition: opacity .2s ease, visibility .2s ease, transform .2s ease;
}
.ds-nav li:hover > .sub-menu,
.ds-nav li:focus-within > .sub-menu { opacity: 1; visibility: visible; transform: translateY(0); }
.ds-nav .sub-menu li { margin: 0; padding: 0; list-style: none; }
.ds-nav .sub-menu a {
    display: block;
    padding: 12px 13px;
    border-radius: 9px;
    color: var(--ds-header-ink);
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: background .18s ease, color .18s ease;
}
.ds-nav .sub-menu a:hover,
.ds-nav .sub-menu .current-menu-item > a { background: var(--ds-header-purple-soft); color: var(--ds-header-purple-dark); }

/* Header icons */
.ds-actions {
    display: flex;
    align-items: center;
    justify-self: end;
    gap: clamp(17px, 1.7vw, 27px);
}
.ds-action-button {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: transparent;
    color: var(--ds-header-ink);
    text-decoration: none;
    cursor: pointer;
    transition: color .2s ease, background .2s ease, transform .2s ease;
}
.ds-action-button svg { display: block; width: 24px; height: 24px; }
.ds-action-button:hover { background: var(--ds-header-purple-soft); color: var(--ds-header-purple-dark); transform: translateY(-1px); }
.ds-cart-count {
    position: absolute;
    top: -1px;
    right: -2px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 19px;
    height: 19px;
    padding: 0 5px;
    border: 2px solid #fff;
    border-radius: 999px;
    background: var(--ds-header-purple);
    color: #fff;
    font-size: 10px;
    font-weight: 800;
    line-height: 1;
}
.ds-cart-count[hidden] { display: none !important; }
.ds-mobile-toggle { display: none; }

/* Search panel */
.ds-search-panel {
    position: absolute;
    top: 100%;
    right: max(36px, calc((100vw - 1540px) / 2 + 36px));
    z-index: 30;
    width: min(520px, calc(100vw - 32px));
    padding: 18px;
    border: 1px solid var(--ds-header-border);
    border-top: 0;
    border-radius: 0 0 18px 18px;
    background: #fff;
    box-shadow: 0 20px 45px rgba(47, 22, 65, .12);
}
.ds-search-panel[hidden] { display: none !important; }
.ds-search-form {
    display: flex;
    align-items: center;
    gap: 12px;
    max-width: 100%;
    margin: 0;
    padding: 5px 6px 5px 14px;
    border: 1px solid #e9deef;
    border-radius: 999px;
    background: #fff;
}
.ds-search-form > svg { flex: 0 0 auto; width: 19px; height: 19px; color: var(--ds-header-muted); }
.ds-search-form input[type="search"] {
    flex: 1 1 auto;
    width: 100%;
    min-width: 0;
    min-height: 42px;
    padding: 0;
    border: 0;
    outline: 0;
    background: transparent;
    box-shadow: none;
    color: var(--ds-header-ink);
    font-family: inherit;
    font-size: 13px;
    font-weight: 500;
    line-height: 1.4;
}
.ds-search-form input[type="search"]:focus { border: 0; outline: 0; box-shadow: none; }
.ds-search-form button {
    flex: 0 0 auto;
    min-height: 40px;
    padding: 0 20px;
    border: 0;
    border-radius: 999px;
    background: var(--ds-header-purple);
    color: #fff;
    font-family: inherit;
    font-size: 10px;
    font-weight: 800;
    line-height: 1;
    letter-spacing: .1em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background .2s ease;
}
.ds-search-form button:hover { background: var(--ds-header-purple-dark); }

/* Mobile navigation */
.ds-mobile-nav { display: none; }
.ds-mobile-nav[hidden] { display: none !important; }
.ds-mobile-menu-list,
.ds-mobile-menu-list ul { margin: 0; padding: 0; list-style: none; }
.ds-mobile-menu-list > li { margin: 0; border-bottom: 1px solid #f0eaf4; }
.ds-mobile-menu-list a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 52px;
    padding: 13px 4px;
    color: var(--ds-header-ink);
    font-size: 15px;
    font-weight: 650;
    text-decoration: none;
}
.ds-mobile-menu-list a:hover,
.ds-mobile-menu-list .current-menu-item > a { color: var(--ds-header-purple-dark); }
.ds-mobile-menu-list .sub-menu { padding: 0 0 8px 15px; }
.ds-mobile-menu-list .sub-menu a { min-height: 42px; color: var(--ds-header-muted); font-size: 13px; font-weight: 550; }
.ds-mobile-quick-links { display: flex; gap: 12px; padding-top: 18px; }
.ds-mobile-quick-links a {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 43px;
    padding: 8px 12px;
    border: 1px solid #eadcf3;
    border-radius: 999px;
    color: var(--ds-header-purple-dark);
    font-size: 12px;
    font-weight: 750;
    text-decoration: none;
}

/* Tablet / compact desktop */
@media (max-width: 1100px) {
    .ds-header-inner {
        grid-template-columns: minmax(160px, 1fr) auto auto;
        width: calc(100% - 48px);
        min-height: 98px;
        gap: 22px;
    }
    .ds-brand img.custom-logo { max-width: 205px; max-height: 72px; }
    .ds-nav ul.ds-nav-list { gap: 23px; }
    .ds-nav .ds-nav-list > li > a { font-size: 14px; }
    .ds-actions { gap: 12px; }
}

/* Mobile and tablet navigation */
@media (max-width: 900px) {
    .ds-header-inner {
        display: grid;
        grid-template-columns: 1fr auto;
        width: calc(100% - 40px);
        min-height: 82px;
        gap: 18px;
    }
    .ds-nav { display: none; }
    .ds-brand img.custom-logo { max-width: 190px; max-height: 64px; }
    .ds-actions { gap: 8px; }
    .ds-action-button { width: 40px; height: 40px; }
    .ds-action-button svg { width: 22px; height: 22px; }
    .ds-mobile-toggle {
        display: flex;
        flex: 0 0 auto;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
        width: 42px;
        height: 42px;
        margin-left: 2px;
        padding: 10px;
        border: 1px solid #eee4f4;
        border-radius: 50%;
        background: #fff;
        cursor: pointer;
    }
    .ds-mobile-toggle span {
        display: block;
        width: 19px;
        height: 2px;
        border-radius: 2px;
        background: var(--ds-header-ink);
        transition: transform .22s ease, opacity .18s ease;
    }
    .ds-mobile-toggle.is-active span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
    .ds-mobile-toggle.is-active span:nth-child(2) { opacity: 0; }
    .ds-mobile-toggle.is-active span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }
    .ds-mobile-nav {
        display: block;
        max-height: min(75vh, 640px);
        overflow-y: auto;
        padding: 5px 24px 22px;
        border-top: 1px solid var(--ds-header-border);
        background: #fff;
        box-shadow: 0 18px 30px rgba(47, 22, 65, .08);
    }
    .ds-search-panel { right: 16px; }
}

@media (max-width: 520px) {
    .ds-ticker-content span { padding: 9px 22px; font-size: 9px; letter-spacing: .11em; }
    .ds-header-inner { width: calc(100% - 28px); min-height: 72px; gap: 10px; }
    .ds-brand img.custom-logo { max-width: 146px; max-height: 54px; }
    .ds-brand-doctor { font-size: 14px; }
    .ds-brand-name { font-size: 37px; }
    .ds-actions { gap: 3px; }
    .ds-action-button { width: 34px; height: 38px; }
    .ds-action-button svg { width: 20px; height: 20px; }
    .ds-mobile-toggle { width: 38px; height: 38px; margin-left: 1px; }
    .ds-mobile-toggle span { width: 17px; }
    .ds-search-panel { right: 8px; width: calc(100vw - 16px); padding: 12px; }
    .ds-search-form { gap: 8px; padding-left: 11px; }
    .ds-search-form button { padding: 0 14px; }
    .ds-mobile-nav { padding-right: 17px; padding-left: 17px; }
}

@media (prefers-reduced-motion: reduce) {
    .ds-ticker-content { animation-duration: 80s; }
    .ds-header *, .ds-header *::before, .ds-header *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
}
</style>

<script id="ds-header-interactions">
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    var header = document.getElementById('ds-site-header');
    if (!header) return;

    var menuToggle = header.querySelector('.ds-mobile-toggle');
    var mobileNav = header.querySelector('.ds-mobile-nav');
    var searchButton = header.querySelector('.ds-search-button');
    var searchPanel = header.querySelector('.ds-search-panel');

    function closeMobileMenu() {
        if (!menuToggle || !mobileNav) return;
        mobileNav.hidden = true;
        menuToggle.classList.remove('is-active');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Open navigation menu');
    }

    function closeSearch() {
        if (!searchButton || !searchPanel) return;
        searchPanel.hidden = true;
        searchButton.setAttribute('aria-expanded', 'false');
    }

    if (menuToggle && mobileNav) {
        menuToggle.addEventListener('click', function () {
            var willOpen = mobileNav.hidden;
            closeSearch();
            mobileNav.hidden = !willOpen;
            menuToggle.classList.toggle('is-active', willOpen);
            menuToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            menuToggle.setAttribute('aria-label', willOpen ? 'Close navigation menu' : 'Open navigation menu');
        });

        mobileNav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMobileMenu);
        });
    }

    if (searchButton && searchPanel) {
        searchButton.addEventListener('click', function () {
            var willOpen = searchPanel.hidden;
            closeMobileMenu();
            searchPanel.hidden = !willOpen;
            searchButton.setAttribute('aria-expanded', willOpen ? 'true' : 'false');

            if (willOpen) {
                var input = searchPanel.querySelector('input[type="search"]');
                if (input) window.setTimeout(function () { input.focus(); }, 30);
            }
        });
    }

    document.addEventListener('click', function (event) {
        if (!header.contains(event.target)) {
            closeMobileMenu();
            closeSearch();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeMobileMenu();
            closeSearch();
        }
    });
});
</script>

