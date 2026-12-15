
<?php
/**
 * Dr. Saffron — Responsive Tailwind Header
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
<div class="relative z-[60] w-full overflow-hidden bg-[#7040ff] py-2 text-white sm:py-2.5">

    <div class="flex w-max animate-[ds-ticker-scroll_38s_linear_infinite] items-center motion-reduce:animate-none hover:[animation-play-state:paused]">

        <?php for ($i = 0; $i < 2; $i++) : ?>

            <div
                class="flex shrink-0 items-center gap-5 pr-5 sm:gap-10 sm:pr-10"
                <?php echo $i === 1 ? 'aria-hidden="true"' : ''; ?>
            >

                <span class="whitespace-nowrap text-[9px] font-bold uppercase tracking-[1px] sm:text-[11px] sm:tracking-[1.5px]">
                    ✦ 5% OFF — LIMITED OFFER
                </span>

                <span class="text-fuchsia-200">✧</span>

                <span class="whitespace-nowrap text-[9px] font-bold uppercase tracking-[1px] sm:text-[11px] sm:tracking-[1.5px]">
                    Your Skin Deserves Daily Sunscreen
                </span>

                <span class="text-fuchsia-200">✧</span>

                <span class="whitespace-nowrap text-[9px] font-bold uppercase tracking-[1px] sm:text-[11px] sm:tracking-[1.5px]">
                    Discover Your Daily Skincare Essentials
                </span>

                <span class="text-fuchsia-200">✧</span>

            </div>

        <?php endfor; ?>

    </div>

</div>


<!-- MAIN HEADER -->
<header
    id="ds-site-header"
    class="sticky top-0 z-50 w-full border-b border-purple-100/80 bg-white/95 shadow-[0_4px_24px_rgba(44,25,58,0.05)] backdrop-blur-xl"
>

    <div class="mx-auto flex min-h-[72px] w-full max-w-[1540px] items-center justify-between gap-3 px-4 sm:px-6 lg:min-h-[94px] lg:px-10 xl:px-12">


        <!-- BRAND -->
        <div class="flex min-w-0 shrink-0 items-center">

            <?php if (has_custom_logo()) : ?>

                <div class="[&_a]:flex [&_a]:items-center [&_img]:block [&_img]:h-auto [&_img]:max-h-14 [&_img]:w-auto [&_img]:max-w-[145px] sm:[&_img]:max-w-[185px] lg:[&_img]:max-h-[72px] lg:[&_img]:max-w-[220px]">
                    <?php the_custom_logo(); ?>
                </div>

            <?php else : ?>

                <a
                    href="<?php echo esc_url(home_url('/')); ?>"
                    class="flex flex-col text-[#64239c] no-underline"
                >
                    <span class="ml-1 text-xs italic leading-none sm:text-sm">Dr.</span>
                    <span class="font-serif text-[32px] font-semibold italic leading-[0.95] tracking-[-2px] sm:text-[40px]">
                        Saffron
                    </span>
                </a>

            <?php endif; ?>

        </div>


        <!-- DESKTOP NAVIGATION -->
        <nav
            class="hidden flex-1 items-center justify-center lg:flex"
            aria-label="Main navigation"
        >

            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'ds-nav-list flex items-center justify-center gap-5 xl:gap-9',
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
                class="flex size-10 items-center justify-center rounded-full text-[#342344] transition hover:bg-purple-50 hover:text-[#7040ff] sm:size-11"
                aria-label="Open product search"
                aria-controls="ds-search-panel"
                aria-expanded="false"
                id="ds-search-button"
            >

                <svg class="size-[21px] sm:size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="7"></circle>
                    <path d="m16 16 5 5"></path>
                </svg>

            </button>


            <!-- ACCOUNT: DESKTOP -->
            <a
                href="<?php echo esc_url($ds_account_url); ?>"
                aria-label="My account"
                class="hidden size-10 items-center justify-center rounded-full text-[#342344] transition hover:bg-purple-50 hover:text-[#7040ff] sm:flex sm:size-11"
            >

                <svg class="size-[21px] sm:size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                </svg>

            </a>


            <!-- CART -->
            <a
                href="<?php echo esc_url($ds_cart_url); ?>"
                aria-label="<?php echo esc_attr('Shopping bag, ' . $ds_cart_count . ' items'); ?>"
                class="relative flex size-10 items-center justify-center rounded-full text-[#342344] transition hover:bg-purple-50 hover:text-[#7040ff] sm:size-11"
            >

                <svg class="size-[21px] sm:size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h9.1a2 2 0 0 0 2-1.6L22 7H6"></path>
                    <circle cx="10" cy="21" r="1"></circle>
                    <circle cx="19" cy="21" r="1"></circle>
                </svg>

                <span
                    id="ds-cart-count"
                    class="<?php echo $ds_cart_count ? 'flex' : 'hidden'; ?> absolute -right-0.5 -top-0.5 min-h-[18px] min-w-[18px] items-center justify-center rounded-full border-2 border-white bg-[#7040ff] px-1 text-[9px] font-bold leading-none text-white"
                >
                    <?php echo esc_html($ds_cart_count); ?>
                </span>

            </a>


            <!-- MOBILE MENU BUTTON -->
            <button
                type="button"
                id="ds-mobile-toggle"
                aria-label="Open navigation menu"
                aria-controls="ds-mobile-nav"
                aria-expanded="false"
                class="flex size-10 items-center justify-center rounded-xl border border-purple-100 bg-purple-50/60 text-[#342344] transition hover:bg-purple-100 lg:hidden"
            >

                <svg
                    id="ds-menu-icon"
                    class="size-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    aria-hidden="true"
                >
                    <path d="M4 7h16M4 12h16M4 17h16"></path>
                </svg>

                <svg
                    id="ds-close-icon"
                    class="hidden size-5"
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
        class="absolute left-0 right-0 top-full z-50 hidden border-t border-purple-100 bg-white p-4 shadow-xl sm:p-5"
    >

        <form
            role="search"
            method="get"
            action="<?php echo esc_url(home_url('/')); ?>"
            class="mx-auto flex w-full max-w-2xl items-center gap-2 rounded-full border border-purple-100 bg-[#FAF7FF] p-1.5 pl-4 focus-within:border-[#7040ff]"
        >

            <svg class="size-5 shrink-0 text-[#78658C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="10.8" cy="10.8" r="7"></circle>
                <path d="m16 16 5 5"></path>
            </svg>

            <label class="sr-only" for="ds-header-search">Search products</label>

            <input
                id="ds-header-search"
                type="search"
                name="s"
                placeholder="Search skincare essentials..."
                value="<?php echo esc_attr(get_search_query()); ?>"
                class="min-w-0 flex-1 border-0 bg-transparent px-1 py-2.5 text-sm text-[#342344] outline-none placeholder:text-[#9B8DA7] focus:border-0 focus:outline-none focus:ring-0"
            >

            <input type="hidden" name="post_type" value="product">

            <button
                type="submit"
                class="rounded-full bg-[#7040ff] px-5 py-3 text-xs font-bold text-white transition hover:bg-[#64239c]"
            >
                Search
            </button>

        </form>

    </div>


    <!-- MOBILE NAVIGATION -->
    <div
        id="ds-mobile-nav"
        class="hidden max-h-[calc(100dvh-85px)] overflow-y-auto border-t border-purple-100 bg-white px-4 pb-6 pt-3 shadow-xl lg:hidden sm:px-6"
    >

        <!-- MOBILE MENU -->
        <nav
            aria-label="Mobile navigation"
            class="[&_ul]:m-0 [&_ul]:list-none [&_ul]:p-0 [&_li]:m-0 [&_li]:list-none [&_li]:border-b [&_li]:border-purple-50 [&_a]:flex [&_a]:min-h-12 [&_a]:items-center [&_a]:justify-between [&_a]:py-3 [&_a]:text-sm [&_a]:font-semibold [&_a]:text-[#342344] [&_a]:no-underline [&_a:hover]:text-[#7040ff] [&_.sub-menu]:ml-4 [&_.sub-menu]:border-l [&_.sub-menu]:border-purple-100 [&_.sub-menu]:pl-3 [&_.sub-menu_a]:min-h-10 [&_.sub-menu_a]:text-[13px] [&_.current-menu-item>a]:text-[#7040ff]"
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
                class="flex min-h-12 items-center justify-center gap-2 rounded-xl border border-purple-100 bg-[#FAF7FF] px-3 text-xs font-bold text-[#64239c] no-underline transition hover:bg-purple-100"
            >

                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 21a8 8 0 0 1 16 0"></path>
                </svg>

                My Account

            </a>


            <a
                href="<?php echo esc_url($ds_cart_url); ?>"
                class="flex min-h-12 items-center justify-center gap-2 rounded-xl bg-[#7040ff] px-3 text-xs font-bold text-white no-underline transition hover:bg-[#64239c]"
            >

                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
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
        mobileNav.classList.add('hidden');

        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.setAttribute('aria-label', 'Open navigation menu');

        menuIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');
    }


    function closeSearch() {
        searchPanel.classList.add('hidden');
        searchButton.setAttribute('aria-expanded', 'false');
    }


    menuButton.addEventListener('click', function () {

        const willOpen = mobileNav.classList.contains('hidden');

        closeSearch();

        if (willOpen) {
            mobileNav.classList.remove('hidden');

            menuButton.setAttribute('aria-expanded', 'true');
            menuButton.setAttribute('aria-label', 'Close navigation menu');

            menuIcon.classList.add('hidden');
            closeIcon.classList.remove('hidden');

        } else {
            closeMenu();
        }

    });


    searchButton.addEventListener('click', function () {

        const willOpen = searchPanel.classList.contains('hidden');

        closeMenu();

        if (willOpen) {
            searchPanel.classList.remove('hidden');
            searchButton.setAttribute('aria-expanded', 'true');

            const input = searchPanel.querySelector('input[type="search"]');

            if (input) {
                input.focus();
            }

        } else {
            closeSearch();
        }

    });


    mobileNav.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });


    document.addEventListener('click', function (event) {

        if (!header.contains(event.target)) {
            closeMenu();
            closeSearch();
        }

    });


    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeMenu();
            closeSearch();
        }

    });


    window.addEventListener('resize', function () {

        if (window.innerWidth >= 1024) {
            closeMenu();
        }

    });

});
</script>
</body>
</html>
