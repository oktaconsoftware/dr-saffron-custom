
<?php
/**
 * Dr. Saffron — Modern Responsive Header
 *
 * @package DrSaffron
 */

if (!defined('ABSPATH')) {
    exit;
}

$ds_account_url = function_exists('wc_get_page_permalink')
    ? wc_get_page_permalink('myaccount')
    : wp_login_url();

$ds_cart_url = function_exists('wc_get_cart_url')
    ? wc_get_cart_url()
    : home_url('/');

$ds_cart_count = (
    function_exists('WC') && WC() && WC()->cart
)
    ? WC()->cart->get_cart_contents_count()
    : 0;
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


<!-- ANNOUNCEMENT TICKER -->
<div class="relative z-[60] w-full overflow-hidden bg-[#5B40A1] py-2 text-white sm:py-2.5">

    <div class="flex w-max animate-[ds-ticker-scroll_38s_linear_infinite] items-center motion-reduce:animate-none hover:[animation-play-state:paused]">

        <?php for ($i = 0; $i < 2; $i++) : ?>

            <div
                class="flex shrink-0 items-center gap-5 pr-5 sm:gap-10 sm:pr-10"
                <?php echo $i === 1 ? 'aria-hidden="true"' : ''; ?>
            >

                <span class="whitespace-nowrap text-[9px] font-bold uppercase tracking-[1px] sm:text-[11px] sm:tracking-[1.5px]">
                    <span class="mr-1.5 text-[#EEE6FB]">✦</span>
                    5% OFF — LIMITED OFFER
                </span>

                <span class="text-[#EEE6FB]">✧</span>

                <span class="whitespace-nowrap text-[9px] font-bold uppercase tracking-[1px] sm:text-[11px] sm:tracking-[1.5px]">
                    Your Skin Deserves Daily Sunscreen
                </span>

                <span class="text-[#EEE6FB]">✧</span>

                <span class="whitespace-nowrap text-[9px] font-bold uppercase tracking-[1px] sm:text-[11px] sm:tracking-[1.5px]">
                    Discover Your Daily Skincare Essentials
                </span>

                <span class="text-[#EEE6FB]">✧</span>

            </div>

        <?php endfor; ?>

    </div>

</div>


<!-- MAIN HEADER -->
<header
    id="ds-site-header"
    class="sticky top-0 z-50 w-full border-b border-[#DCD7EF] bg-[#EEE6FB] shadow-[0_3px_18px_rgba(44,25,58,0.06)]"
>

    <!-- HEADER MAIN ROW -->
    <div class="mx-auto flex h-[76px] w-full max-w-[1600px] items-center justify-between gap-2 px-3 sm:h-[82px] sm:px-6 lg:h-[92px] lg:px-10 xl:px-12">

        <!-- BRAND LOGO -->
        <div class="flex min-w-0 shrink-0 items-center">

            <?php if (has_custom_logo()) : ?>

                <div class="[&_a]:flex [&_a]:items-center [&_img]:block [&_img]:h-auto [&_img]:max-h-[55px] [&_img]:w-auto [&_img]:max-w-[145px] sm:[&_img]:max-h-[62px] sm:[&_img]:max-w-[175px] lg:[&_img]:max-h-[72px] lg:[&_img]:max-w-[215px]">
                    <?php the_custom_logo(); ?>
                </div>

            <?php else : ?>

                <a
                    href="<?php echo esc_url(home_url('/')); ?>"
                    class="flex flex-col text-[#5B40A1] no-underline"
                    aria-label="Dr. Saffron Home"
                >

                    <span class="ml-1 text-[11px] italic leading-none sm:text-sm">
                        Dr.
                    </span>

                    <span class="font-serif text-[31px] font-semibold italic leading-[0.95] tracking-[-2px] sm:text-[40px] lg:text-[44px]">
                        Saffron
                    </span>

                </a>

            <?php endif; ?>

        </div>


        <!-- DESKTOP NAVIGATION: RIGHT ALIGNED -->
        <nav
            class="ml-auto hidden items-center justify-end lg:flex lg:mr-5 xl:mr-8 [&_ul]:m-0 [&_ul]:flex [&_ul]:list-none [&_ul]:items-center [&_ul]:justify-end [&_ul]:gap-6 [&_ul]:p-0 xl:[&_ul]:gap-9 [&_li]:m-0 [&_li]:list-none [&_a]:inline-flex [&_a]:items-center [&_a]:py-3 [&_a]:text-[16px] [&_a]:font-semibold [&_a]:text-[#342344] [&_a]:no-underline [&_a]:transition-colors [&_a]:duration-200 [&_a:hover]:text-[#5B40A1] [&_.current-menu-item>a]:font-semibold [&_.current-menu-item>a]:text-[#5B40A1]"
            aria-label="Main navigation"
        >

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


        <!-- HEADER ACTIONS -->
        <div class="ml-auto flex shrink-0 items-center justify-end gap-1 sm:gap-2 lg:ml-0 lg:gap-3">


            <!-- SEARCH -->
            <button
                type="button"
                id="ds-search-button"
                aria-label="Open product search"
                aria-controls="ds-search-panel"
                aria-expanded="false"
                class="flex size-9 items-center justify-center rounded-full text-[#342344] transition-colors duration-200 hover:bg-[#E2DEF2] hover:text-[#5B40A1] sm:size-10 lg:size-11"
            >

                <svg
                    class="size-[21px] sm:size-[22px]"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.65"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <circle cx="10.8" cy="10.8" r="7"></circle>
                    <path d="m16 16 5 5"></path>
                </svg>

            </button>


            <!-- ACCOUNT: DESKTOP ONLY -->
            <a
                href="<?php echo esc_url($ds_account_url); ?>"
                aria-label="My account"
                class="hidden size-10 items-center justify-center rounded-full text-[#342344] transition-colors duration-200 hover:bg-[#E2DEF2] hover:text-[#5B40A1] lg:flex"
            >

                <svg
                    class="size-[22px]"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.65"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                </svg>

            </a>


            <!-- CART -->
            <a
                href="<?php echo esc_url($ds_cart_url); ?>"
                aria-label="<?php echo esc_attr('Shopping bag, ' . $ds_cart_count . ' items'); ?>"
                class="relative flex size-9 items-center justify-center rounded-full text-[#342344] transition-colors duration-200 hover:bg-[#E2DEF2] hover:text-[#5B40A1] sm:size-10 lg:size-11"
            >

                <svg
                    class="size-[21px] sm:size-[23px]"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.65"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h9.1a2 2 0 0 0 2-1.6L22 7H6"></path>
                    <circle cx="10" cy="21" r="1"></circle>
                    <circle cx="19" cy="21" r="1"></circle>
                </svg>

                <span
                    id="ds-cart-count"
                    class="<?php echo $ds_cart_count ? 'flex' : 'hidden'; ?> absolute -right-0.5 -top-0.5 min-h-[17px] min-w-[17px] items-center justify-center rounded-full border-2 border-[#EEE6FB] bg-[#5B40A1] px-1 text-[9px] font-bold leading-none text-white"
                >
                    <?php echo esc_html($ds_cart_count); ?>
                </span>

            </a>


            <!-- MODERN MOBILE HAMBURGER -->
            <button
                type="button"
                id="ds-mobile-toggle"
                aria-label="Open navigation menu"
                aria-controls="ds-mobile-nav"
                aria-expanded="false"
                class="flex size-[44px] shrink-0 items-center justify-center rounded-lg border border-[#D8D2EA] bg-[#EEE6FB] text-[#5B40A1] shadow-[0_2px_7px_rgba(91,64,161,0.06)] transition-all duration-200 hover:border-[#5B40A1] hover:bg-[#5B40A1] hover:text-white active:scale-95 lg:hidden"
            >

                <!-- MENU ICON -->
                <svg
                    id="ds-menu-icon"
                    class="size-[21px]"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    aria-hidden="true"
                >
                    <path d="M4 7h16M4 12h16M4 17h16"></path>
                </svg>

                <!-- CLOSE ICON -->
                <svg
                    id="ds-close-icon"
                    class="hidden size-[21px]"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    aria-hidden="true"
                >
                    <path d="m6 6 12 12M18 6 6 18"></path>
                </svg>

            </button>

        </div>

    </div>


    <!-- SEARCH PANEL -->
    <div
        id="ds-search-panel"
        class="absolute left-0 right-0 top-full z-50 hidden border-t border-[#DCD7EF] bg-[#EEE6FB] p-3 shadow-[0_12px_25px_rgba(44,25,58,0.09)] sm:p-5"
    >

        <form
            role="search"
            method="get"
            action="<?php echo esc_url(home_url('/')); ?>"
            class="mx-auto flex w-full max-w-2xl items-center gap-2 rounded-lg border border-[#D8D2EA] bg-[#EEE6FB] p-1.5 pl-3 focus-within:border-[#5B40A1] sm:pl-4"
        >

            <svg
                class="size-5 shrink-0 text-[#5B40A1]"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <circle cx="10.8" cy="10.8" r="7"></circle>
                <path d="m16 16 5 5"></path>
            </svg>

            <label class="sr-only" for="ds-header-search">
                Search products
            </label>

            <input
                id="ds-header-search"
                type="search"
                name="s"
                placeholder="Search skincare essentials..."
                value="<?php echo esc_attr(get_search_query()); ?>"
                class="min-w-0 flex-1 border-0 bg-transparent px-1 py-2.5 text-sm text-[#342344] outline-none placeholder:text-[#807895] focus:border-0 focus:outline-none focus:ring-0"
            >

            <input type="hidden" name="post_type" value="product">

            <button
                type="submit"
                class="rounded-lg bg-[#5B40A1] px-4 py-3 text-xs font-bold text-white transition-colors hover:bg-[#49327F] sm:px-6"
            >
                Search
            </button>

        </form>

    </div>


    <!-- MOBILE NAVIGATION -->
    <div
        id="ds-mobile-nav"
        class="hidden max-h-[calc(100dvh-76px)] overflow-y-auto border-t border-[#DCD7EF] bg-[#EEE6FB] px-4 pb-5 pt-2 shadow-[0_15px_25px_rgba(44,25,58,0.09)] sm:px-6 lg:hidden"
    >

        <!-- MOBILE MENU LINKS -->
        <nav
            aria-label="Mobile navigation"
            class="[&_ul]:m-0 [&_ul]:list-none [&_ul]:p-0 [&_li]:m-0 [&_li]:list-none [&_li]:border-b [&_li]:border-[#DCD7EF] [&_a]:flex [&_a]:min-h-[50px] [&_a]:items-center [&_a]:justify-between [&_a]:py-3 [&_a]:text-[15px] [&_a]:font-semibold [&_a]:text-[#342344] [&_a]:no-underline [&_a]:transition-colors [&_a:hover]:text-[#5B40A1] [&_.sub-menu]:ml-4 [&_.sub-menu]:border-l [&_.sub-menu]:border-[#D8D2EA] [&_.sub-menu]:pl-3 [&_.sub-menu_a]:min-h-[42px] [&_.sub-menu_a]:text-[14px] [&_.current-menu-item>a]:text-[#5B40A1]"
        >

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

        </nav>


        <!-- MOBILE QUICK LINKS -->
        <div class="mt-5 grid grid-cols-2 gap-3">

            <a
                href="<?php echo esc_url($ds_account_url); ?>"
                class="flex min-h-[48px] items-center justify-center gap-2 rounded-lg border border-[#D8D2EA] bg-[#EEE6FB] px-3 text-xs font-bold text-[#5B40A1] no-underline transition-colors hover:border-[#5B40A1] hover:bg-[#E2DEF2]"
            >

                <svg
                    class="size-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    aria-hidden="true"
                >
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                </svg>

                My Account

            </a>


            <a
                href="<?php echo esc_url($ds_cart_url); ?>"
                class="flex min-h-[48px] items-center justify-center gap-2 rounded-lg bg-[#5B40A1] px-3 text-xs font-bold text-white no-underline transition-colors hover:bg-[#49327F]"
            >

                <svg
                    class="size-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h9.1a2 2 0 0 0 2-1.6L22 7H6"></path>
                </svg>

                Shopping Bag (<?php echo esc_html($ds_cart_count); ?>)

            </a>

        </div>

    </div>

</header>


<!-- HEADER INTERACTIONS -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const header = document.getElementById('ds-site-header');

    if (!header) return;

    const menuButton = document.getElementById('ds-mobile-toggle');
    const mobileNav = document.getElementById('ds-mobile-nav');

    const searchButton = document.getElementById('ds-search-button');
    const searchPanel = document.getElementById('ds-search-panel');

    const menuIcon = document.getElementById('ds-menu-icon');
    const closeIcon = document.getElementById('ds-close-icon');


    function closeMenu() {

        if (!menuButton || !mobileNav) return;

        mobileNav.classList.add('hidden');

        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.setAttribute('aria-label', 'Open navigation menu');

        if (menuIcon) menuIcon.classList.remove('hidden');
        if (closeIcon) closeIcon.classList.add('hidden');

    }


    function closeSearch() {

        if (!searchButton || !searchPanel) return;

        searchPanel.classList.add('hidden');
        searchButton.setAttribute('aria-expanded', 'false');

    }


    // MOBILE MENU
    if (menuButton && mobileNav) {

        menuButton.addEventListener('click', function () {

            const willOpen = mobileNav.classList.contains('hidden');

            closeSearch();

            if (willOpen) {

                mobileNav.classList.remove('hidden');

                menuButton.setAttribute('aria-expanded', 'true');
                menuButton.setAttribute('aria-label', 'Close navigation menu');

                if (menuIcon) menuIcon.classList.add('hidden');
                if (closeIcon) closeIcon.classList.remove('hidden');

            } else {

                closeMenu();

            }

        });


        mobileNav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });

    }


    // SEARCH
    if (searchButton && searchPanel) {

        searchButton.addEventListener('click', function () {

            const willOpen = searchPanel.classList.contains('hidden');

            closeMenu();

            if (willOpen) {

                searchPanel.classList.remove('hidden');
                searchButton.setAttribute('aria-expanded', 'true');

                const input = searchPanel.querySelector('input[type="search"]');

                if (input) input.focus();

            } else {

                closeSearch();

            }

        });

    }


    // CLOSE WHEN CLICKING OUTSIDE HEADER
    document.addEventListener('click', function (event) {

        if (!header.contains(event.target)) {
            closeMenu();
            closeSearch();
        }

    });


    // CLOSE ON ESCAPE
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeMenu();
            closeSearch();
        }

    });


    // RESET WHEN SWITCHING TO DESKTOP
    window.addEventListener('resize', function () {

        if (window.innerWidth >= 1024) {
            closeMenu();
            closeSearch();
        }

    });

});
</script>
