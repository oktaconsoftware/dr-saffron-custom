
<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ================= ANNOUNCEMENT TICKER ================= -->
<div class="ds-ticker">
    <div class="ds-ticker-track">
        <div class="ds-ticker-content">
            <span>✨ 5% OFF — LIMITED OFFER UNTIL 31 OCTOBER 2027</span>
            <span>☀ YOUR SKIN DESERVES DAILY SUNSCREEN</span>
            <span>♡ DISCOVER YOUR DAILY SKINCARE ESSENTIALS</span>
            <span>✨ 5% OFF — LIMITED OFFER UNTIL 31 OCTOBER 2027</span>
            <span>☀ YOUR SKIN DESERVES DAILY SUNSCREEN</span>
            <span>♡ DISCOVER YOUR DAILY SKINCARE ESSENTIALS</span>
        </div>
    </div>
</div>

<!-- ================= MAIN HEADER ================= -->
<header class="ds-header">
    <div class="ds-header-inner">

        <!-- Logo -->
        <div class="ds-brand">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="ds-brand-text">
                    DR. SAFFRON
                </a>
            <?php endif; ?>
        </div>

        <!-- Desktop Menu -->
        <nav class="ds-nav" aria-label="Main Navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'ds-nav-list',
                'fallback_cb'    => false,
            ));
            ?>
        </nav>

        <!-- Actions -->
        <div class="ds-actions">

            <!-- Search -->
            <button type="button"
                    class="ds-action-icon ds-search-button"
                    aria-label="Search"
                    aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="10.8" cy="10.8" r="7"></circle>
                    <path d="M16 16L21 21"></path>
                </svg>
            </button>

            <!-- Account -->
            <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : wp_login_url()); ?>"
               class="ds-action-icon"
               aria-label="My Account">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                </svg>
            </a>

            <!-- Cart -->
            <a href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/')); ?>"
               class="ds-action-icon ds-cart-icon"
               aria-label="Shopping Cart">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h9.1a2 2 0 0 0 2-1.6L22 7H6"></path>
                    <circle cx="10" cy="21" r="1"></circle>
                    <circle cx="19" cy="21" r="1"></circle>
                </svg>

                <?php if (function_exists('WC') && WC()->cart) : ?>
                    <span class="ds-cart-count">
                        <?php echo esc_html(WC()->cart->get_cart_contents_count()); ?>
                    </span>
                <?php endif; ?>
            </a>

            <!-- Mobile Menu -->
            <button type="button"
                    class="ds-mobile-toggle"
                    aria-label="Toggle Menu"
                    aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>
    </div>

    <!-- Search Panel -->
    <div class="ds-search-panel">
        <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <input type="search"
                   name="s"
                   placeholder="Search your skincare essentials..."
                   value="<?php echo esc_attr(get_search_query()); ?>">

            <input type="hidden" name="post_type" value="product">

            <button type="submit">SEARCH</button>
        </form>
    </div>

    <!-- Mobile Navigation -->
    <div class="ds-mobile-nav">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'ds-mobile-menu-list',
            'fallback_cb'    => false,
        ));
        ?>
    </div>

</header>

<!-- ================= INLINE CSS ================= -->
<style>

/* ================= COLORS ================= */

:root {
    --ds-purple: #9740db;
    --ds-purple-dark: #7b29bd;
    --ds-purple-light: #f5edfc;
    --ds-text: #25212a;
    --ds-border: #eeeeee;
    --ds-white: #ffffff;
}

/* ================= TICKER ================= */

.ds-ticker {
    width: 100%;
    background: var(--ds-purple);
    color: #ffffff;
    overflow: hidden;
    position: relative;
}

.ds-ticker-track {
    width: 100%;
    overflow: hidden;
}

.ds-ticker-content {
    display: flex;
    width: max-content;
    align-items: center;
    animation: ds-ticker-scroll 35s linear infinite;
}

.ds-ticker-content span {
    flex-shrink: 0;
    padding: 11px 40px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    white-space: nowrap;
}

.ds-ticker:hover .ds-ticker-content {
    animation-play-state: paused;
}

@keyframes ds-ticker-scroll {
    from {
        transform: translateX(0);
    }
    to {
        transform: translateX(-50%);
    }
}

/* ================= HEADER ================= */

.ds-header {
    width: 100%;
    position: sticky;
    top: 0;
    z-index: 99999;
    background: #ffffff;
    border-bottom: 1px solid var(--ds-border);
}

.ds-header-inner {
    max-width: 1440px;
    margin: auto;
    padding: 20px 45px;
    min-height: 85px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 35px;
}

/* ================= BRAND ================= */

.ds-brand {
    display: flex;
    align-items: center;
    flex-shrink: 0;
}

.ds-brand a {
    text-decoration: none;
}

.ds-brand .custom-logo-link {
    display: flex;
    align-items: center;
}

.ds-brand img {
    display: block;
    max-width: 185px;
    max-height: 70px;
    width: auto;
    height: auto;
}

.ds-brand-text {
    font-family: Georgia, serif;
    color: var(--ds-purple);
    font-size: 26px;
    font-weight: 600;
    letter-spacing: 2px;
}

/* ================= DESKTOP NAV ================= */

.ds-nav {
    display: flex;
    justify-content: center;
    align-items: center;
    flex: 1;
}

.ds-nav ul {
    display: flex;
    align-items: center;
    gap: 35px;
    list-style: none;
    padding: 0;
    margin: 0;
}

.ds-nav li {
    list-style: none;
    padding: 0;
    margin: 0;
}

.ds-nav a {
    color: var(--ds-text);
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    letter-spacing: 0.7px;
    transition: color 0.25s ease;
}

.ds-nav a:hover {
    color: var(--ds-purple);
}

/* ================= ACTIONS ================= */

.ds-actions {
    display: flex;
    align-items: center;
    gap: 23px;
    flex-shrink: 0;
}

.ds-action-icon {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 25px;
    height: 25px;
    padding: 0;
    border: none;
    background: transparent;
    color: var(--ds-text);
    text-decoration: none;
    cursor: pointer;
}

.ds-action-icon svg {
    width: 22px;
    height: 22px;
    display: block;
}

.ds-action-icon:hover {
    color: var(--ds-purple);
}

/* Cart */

.ds-cart-count {
    position: absolute;
    top: -8px;
    right: -10px;
    width: 17px;
    height: 17px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--ds-purple);
    color: #ffffff;
    font-size: 10px;
    font-weight: 700;
}

/* ================= SEARCH ================= */

.ds-search-panel {
    display: none;
    padding: 22px;
    border-top: 1px solid var(--ds-border);
    background: #ffffff;
}

.ds-search-panel.ds-search-open {
    display: block;
}

.ds-search-panel form {
    display: flex;
    max-width: 650px;
    margin: auto;
    gap: 10px;
}

.ds-search-panel input[type="search"] {
    flex: 1;
    min-width: 0;
    padding: 14px 18px;
    background: #ffffff;
    border: 1px solid #dddddd;
    border-radius: 50px;
    outline: none;
    color: var(--ds-text);
    font-size: 14px;
}

.ds-search-panel input[type="search"]:focus {
    border-color: var(--ds-purple);
}

.ds-search-panel button {
    background: var(--ds-purple);
    color: #ffffff;
    border: none;
    padding: 13px 25px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.ds-search-panel button:hover {
    background: var(--ds-purple-dark);
}

/* ================= MOBILE TOGGLE ================= */

.ds-mobile-toggle {
    display: none;
    flex-direction: column;
    justify-content: center;
    gap: 5px;
    width: 28px;
    height: 28px;
    padding: 3px;
    background: transparent;
    border: none;
    cursor: pointer;
}

.ds-mobile-toggle span {
    display: block;
    width: 23px;
    height: 2px;
    background: var(--ds-text);
    transition: 0.3s ease;
}

/* Toggle animation */

.ds-mobile-toggle.is-active span:nth-child(1) {
    transform: translateY(7px) rotate(45deg);
}

.ds-mobile-toggle.is-active span:nth-child(2) {
    opacity: 0;
}

.ds-mobile-toggle.is-active span:nth-child(3) {
    transform: translateY(-7px) rotate(-45deg);
}

/* ================= MOBILE NAV ================= */

.ds-mobile-nav {
    display: none;
    background: #ffffff;
    padding: 0 20px 20px;
    border-top: 1px solid var(--ds-border);
}

.ds-mobile-nav.ds-mobile-open {
    display: block;
}

.ds-mobile-nav ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.ds-mobile-nav li {
    list-style: none;
    margin: 0;
    padding: 0;
    border-bottom: 1px solid #f0f0f0;
}

.ds-mobile-nav a {
    display: block;
    padding: 17px 5px;
    text-decoration: none;
    color: var(--ds-text);
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.5px;
}

.ds-mobile-nav a:hover {
    color: var(--ds-purple);
}

/* ================= TABLET ================= */

@media (max-width: 1024px) {

    .ds-header-inner {
        padding: 18px 25px;
        gap: 20px;
    }

    .ds-nav ul {
        gap: 20px;
    }

    .ds-nav a {
        font-size: 12px;
    }

    .ds-brand img {
        max-width: 150px;
    }

    .ds-actions {
        gap: 17px;
    }
}

/* ================= MOBILE ================= */

@media (max-width: 768px) {

    .ds-ticker-content span {
        padding: 10px 25px;
        font-size: 10px;
        letter-spacing: 1px;
    }

    .ds-header-inner {
        min-height: 70px;
        padding: 13px 18px;
    }

    .ds-nav {
        display: none;
    }

    .ds-brand img {
        max-width: 125px;
        max-height: 50px;
    }

    .ds-brand-text {
        font-size: 21px;
    }

    .ds-actions {
        gap: 15px;
    }

    .ds-mobile-toggle {
        display: flex;
    }

    .ds-search-panel {
        padding: 15px;
    }

    .ds-search-panel form {
        gap: 8px;
    }

    .ds-search-panel input[type="search"] {
        padding: 12px 15px;
    }

    .ds-search-panel button {
        padding: 12px 18px;
    }
}

/* ================= SMALL MOBILE ================= */

@media (max-width: 480px) {

    .ds-header-inner {
        padding: 12px 15px;
    }

    .ds-actions {
        gap: 12px;
    }

    .ds-action-icon svg {
        width: 20px;
        height: 20px;
    }

    .ds-brand img {
        max-width: 110px;
    }

    .ds-search-panel form {
        flex-direction: row;
    }
}

/* Reduced motion */

@media (prefers-reduced-motion: reduce) {
    .ds-ticker-content {
        animation-duration: 60s;
    }
}

</style>

<!-- ================= INLINE JAVASCRIPT ================= -->
<script>
document.addEventListener('DOMContentLoaded', function() {

    /* Mobile Menu */
    const menuToggle = document.querySelector('.ds-mobile-toggle');
    const mobileNav = document.querySelector('.ds-mobile-nav');

    if (menuToggle && mobileNav) {

        menuToggle.addEventListener('click', function() {

            const isOpen = mobileNav.classList.toggle('ds-mobile-open');

            menuToggle.classList.toggle('is-active', isOpen);

            menuToggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

        });

        mobileNav.querySelectorAll('a').forEach(function(link) {

            link.addEventListener('click', function() {

                mobileNav.classList.remove('ds-mobile-open');
                menuToggle.classList.remove('is-active');

                menuToggle.setAttribute('aria-expanded', 'false');

            });

        });
    }

    /* Search Toggle */
    const searchButton = document.querySelector('.ds-search-button');
    const searchPanel = document.querySelector('.ds-search-panel');

    if (searchButton && searchPanel) {

        searchButton.addEventListener('click', function() {

            const isOpen = searchPanel.classList.toggle('ds-search-open');

            searchButton.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

            if (isOpen) {
                const searchInput = searchPanel.querySelector('input[type="search"]');
                if (searchInput) {
                    searchInput.focus();
                }
            }

        });

    }

    /* Close Search on Outside Click */
    document.addEventListener('click', function(event) {

        if (!searchPanel || !searchButton) return;

        if (
            !searchPanel.contains(event.target) &&
            !searchButton.contains(event.target)
        ) {

            searchPanel.classList.remove('ds-search-open');
            searchButton.setAttribute('aria-expanded', 'false');

        }

    });

});
</script>

</body>
</html>
<?php wp_head(); ?>