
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

<!-- Announcement Bar -->
<div class="ds-announcement-bar">
    <p>FREE SHIPPING ON ORDERS ABOVE ₹999</p>
</div>

<!-- Main Header -->
<header class="ds-header">
    <div class="ds-header-container">

        <!-- Logo -->
        <div class="ds-logo">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="ds-logo-text">
                    DR. SAFFRON
                </a>
            <?php endif; ?>
        </div>

        <!-- Desktop Navigation -->
        <nav class="ds-desktop-nav" aria-label="Primary Navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'ds-nav-menu',
                'fallback_cb'    => false,
            ));
            ?>
        </nav>

        <!-- Header Actions -->
        <div class="ds-header-actions">

            <!-- Search -->
            <button class="ds-icon-button ds-search-toggle"
                    type="button"
                    aria-label="Search products"
                    onclick="document.querySelector('.ds-search-panel').classList.toggle('ds-search-open')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="10.8" cy="10.8" r="7"></circle>
                    <path d="M16 16L21 21"></path>
                </svg>
            </button>

            <!-- Account -->
            <a href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : wp_login_url()); ?>"
               class="ds-icon-button"
               aria-label="My Account">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                </svg>
            </a>

            <!-- Cart -->
            <a href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/')); ?>"
               class="ds-icon-button ds-cart-button"
               aria-label="Shopping cart">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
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

            <!-- Mobile Menu Toggle -->
            <button class="ds-menu-toggle"
                    type="button"
                    aria-label="Toggle navigation"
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
                   placeholder="Search skincare products..."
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

<style>
/* =========================================
   DR. SAFFRON HEADER
========================================= */

.ds-announcement-bar {
    background: #351B50;
    color: #ffffff;
    text-align: center;
    padding: 10px 15px;
    font-size: 11px;
    letter-spacing: 2px;
    font-weight: 600;
    margin: 0;
}

.ds-announcement-bar p {
    margin: 0;
}

/* Header */

.ds-header {
    background: #FAF7F2;
    width: 100%;
    position: sticky;
    top: 0;
    z-index: 9999;
    border-bottom: 1px solid rgba(53, 27, 80, 0.08);
}

.ds-header-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 16px 40px;
    min-height: 82px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
}

/* Logo */

.ds-logo {
    display: flex;
    align-items: center;
    flex-shrink: 0;
}

.ds-logo a {
    text-decoration: none;
}

.ds-logo .custom-logo-link {
    display: inline-flex;
    align-items: center;
}

.ds-logo img {
    max-width: 180px;
    max-height: 65px;
    width: auto;
    height: auto;
    display: block;
}

.ds-logo-text {
    font-family: Georgia, serif;
    font-size: 25px;
    font-weight: 700;
    letter-spacing: 2px;
    color: #351B50;
}

/* Desktop Navigation */

.ds-desktop-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 1;
}

.ds-desktop-nav ul {
    list-style: none;
    display: flex;
    align-items: center;
    gap: 35px;
    padding: 0;
    margin: 0;
}

.ds-desktop-nav li {
    list-style: none;
    margin: 0;
    padding: 0;
}

.ds-desktop-nav a {
    text-decoration: none;
    color: #351B50;
    font-size: 13px;
    font-weight: 500;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: color 0.25s ease;
}

.ds-desktop-nav a:hover {
    color: #D4A43A;
}

/* Actions */

.ds-header-actions {
    display: flex;
    align-items: center;
    gap: 22px;
}

.ds-icon-button {
    color: #351B50;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    position: relative;
    width: 25px;
    height: 25px;
    border: none;
    background: transparent;
    padding: 0;
    cursor: pointer;
    text-decoration: none;
}

.ds-icon-button svg {
    width: 22px;
    height: 22px;
    display: block;
}

.ds-icon-button:hover {
    color: #D4A43A;
}

.ds-cart-count {
    position: absolute;
    top: -8px;
    right: -10px;
    background: #D4A43A;
    color: #351B50;
    width: 17px;
    height: 17px;
    border-radius: 50%;
    font-size: 10px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Search */

.ds-search-panel {
    display: none;
    padding: 20px 40px;
    background: #FAF7F2;
    border-top: 1px solid rgba(53, 27, 80, 0.08);
}

.ds-search-panel.ds-search-open {
    display: block;
}

.ds-search-panel form {
    max-width: 700px;
    margin: 0 auto;
    display: flex;
    gap: 10px;
}

.ds-search-panel input[type="search"] {
    flex: 1;
    padding: 14px 16px;
    border: 1px solid #ddd3e4;
    border-radius: 0;
    background: #ffffff;
    color: #351B50;
    font-size: 14px;
    outline: none;
}

.ds-search-panel input[type="search"]:focus {
    border-color: #6B3FA0;
}

.ds-search-panel button {
    padding: 14px 24px;
    background: #351B50;
    color: #ffffff;
    border: none;
    cursor: pointer;
    letter-spacing: 1px;
    font-size: 12px;
}

.ds-search-panel button:hover {
    background: #6B3FA0;
}

/* Mobile Menu Button */

.ds-menu-toggle {
    display: none;
    width: 28px;
    height: 28px;
    background: transparent;
    border: none;
    padding: 4px 0;
    cursor: pointer;
    flex-direction: column;
    justify-content: center;
    gap: 5px;
}

.ds-menu-toggle span {
    display: block;
    height: 2px;
    width: 24px;
    background: #351B50;
    transition: all 0.3s ease;
}

/* Mobile Navigation */

.ds-mobile-nav {
    display: none;
    background: #FAF7F2;
    border-top: 1px solid rgba(53, 27, 80, 0.08);
    padding: 0 25px 20px;
}

.ds-mobile-nav.ds-mobile-open {
    display: block;
}

.ds-mobile-nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.ds-mobile-nav li {
    list-style: none;
    border-bottom: 1px solid rgba(53, 27, 80, 0.08);
    margin: 0;
}

.ds-mobile-nav a {
    display: block;
    padding: 16px 5px;
    text-decoration: none;
    color: #351B50;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.ds-mobile-nav a:hover {
    color: #D4A43A;
}

/* Toggle animation */

.ds-menu-toggle.is-active span:nth-child(1) {
    transform: translateY(7px) rotate(45deg);
}

.ds-menu-toggle.is-active span:nth-child(2) {
    opacity: 0;
}

.ds-menu-toggle.is-active span:nth-child(3) {
    transform: translateY(-7px) rotate(-45deg);
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 1024px) {

    .ds-header-container {
        padding: 15px 25px;
        gap: 20px;
    }

    .ds-desktop-nav ul {
        gap: 20px;
    }

    .ds-desktop-nav a {
        font-size: 12px;
    }

    .ds-logo img {
        max-width: 150px;
    }

    .ds-header-actions {
        gap: 17px;
    }
}

@media (max-width: 768px) {

    .ds-announcement-bar {
        font-size: 10px;
        letter-spacing: 1.5px;
        padding: 9px 10px;
    }

    .ds-header-container {
        min-height: 70px;
        padding: 12px 18px;
    }

    .ds-desktop-nav {
        display: none;
    }

    .ds-logo img {
        max-width: 130px;
        max-height: 50px;
    }

    .ds-logo-text {
        font-size: 21px;
    }

    .ds-header-actions {
        gap: 15px;
    }

    .ds-menu-toggle {
        display: flex;
    }

    .ds-search-panel {
        padding: 15px;
    }

    .ds-search-panel form {
        gap: 5px;
    }

    .ds-search-panel input[type="search"] {
        min-width: 0;
        padding: 12px;
    }

    .ds-search-panel button {
        padding: 12px 15px;
    }
}

@media (max-width: 480px) {

    .ds-header-container {
        padding: 12px 15px;
    }

    .ds-header-actions {
        gap: 12px;
    }

    .ds-icon-button svg {
        width: 20px;
        height: 20px;
    }

    .ds-logo img {
        max-width: 115px;
    }

    .ds-search-panel form {
        flex-direction: row;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {

    /* Mobile menu */
    const menuToggle = document.querySelector('.ds-menu-toggle');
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

        /* Close mobile menu when a link is clicked */
        mobileNav.querySelectorAll('a').forEach(function(link) {

            link.addEventListener('click', function() {

                mobileNav.classList.remove('ds-mobile-open');
                menuToggle.classList.remove('is-active');
                menuToggle.setAttribute('aria-expanded', 'false');

            });

        });
    }

    /* Close search when clicking outside */
    document.addEventListener('click', function(event) {

        const searchPanel = document.querySelector('.ds-search-panel');
        const searchToggle = document.querySelector('.ds-search-toggle');

        if (!searchPanel || !searchToggle) return;

        if (
            !searchPanel.contains(event.target) &&
            !searchToggle.contains(event.target)
        ) {
            searchPanel.classList.remove('ds-search-open');
        }
    });

});
</script>

<?php
</body>
</html>
