<?php
/**
 * Dr. Saffron — Tailwind footer
 * Location: wp-content/themes/drsaffron-custom/footer.php
 * Uses the theme's compiled Tailwind stylesheet. No custom CSS or inline styles.
 */

defined( 'ABSPATH' ) || exit;

$ds_footer_site_name = get_bloginfo( 'name' );
if ( ! $ds_footer_site_name ) {
    $ds_footer_site_name = 'Dr. Saffron';
}

$ds_footer_logo_path = get_theme_file_path( 'assets/images/whitelogo.avif' );
$ds_footer_logo_url  = get_theme_file_uri( 'assets/images/whitelogo.avif' );

// Add a file version so browsers refresh the logo when it is replaced.
if ( file_exists( $ds_footer_logo_path ) ) {
    $ds_footer_logo_url = add_query_arg(
        'ver',
        (string) filemtime( $ds_footer_logo_path ),
        $ds_footer_logo_url
    );
}

$ds_footer_shop = function_exists( 'wc_get_page_permalink' )
    ? wc_get_page_permalink( 'shop' )
    : home_url( '/shop/' );
if ( ! $ds_footer_shop ) {
    $ds_footer_shop = home_url( '/shop/' );
}

$ds_footer_account_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'myaccount' ) : 0;
$ds_footer_cart_id    = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'cart' ) : 0;
$ds_footer_terms_id   = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'terms' ) : 0;

$ds_footer_account = $ds_footer_account_id > 0 ? get_permalink( $ds_footer_account_id ) : home_url( '/my-account/' );
$ds_footer_cart    = $ds_footer_cart_id > 0 ? get_permalink( $ds_footer_cart_id ) : home_url( '/cart/' );
$ds_footer_terms   = $ds_footer_terms_id > 0 ? get_permalink( $ds_footer_terms_id ) : home_url( '/terms-and-conditions/' );

$ds_footer_privacy = get_privacy_policy_url();
if ( ! $ds_footer_privacy ) {
    $ds_footer_privacy = home_url( '/privacy-policy/' );
}

$ds_footer_about_page    = get_page_by_path( 'about-us' );
$ds_footer_contact_page  = get_page_by_path( 'contact' );
if ( ! $ds_footer_contact_page ) {
    $ds_footer_contact_page = get_page_by_path( 'contact-us' );
}
$ds_footer_faq_page      = get_page_by_path( 'faq' );
$ds_footer_shipping_page = get_page_by_path( 'shipping-policy' );
$ds_footer_returns_page  = get_page_by_path( 'refund-return-policy' );

$ds_footer_about_url    = $ds_footer_about_page ? get_permalink( $ds_footer_about_page ) : home_url( '/about' );
$ds_footer_contact_url  = $ds_footer_contact_page ? get_permalink( $ds_footer_contact_page ) : home_url( '/contact/' );
$ds_footer_faq_url      = $ds_footer_faq_page ? get_permalink( $ds_footer_faq_page ) : home_url( '/faq/' );
$ds_footer_shipping_url = $ds_footer_shipping_page ? get_permalink( $ds_footer_shipping_page ) : home_url( '/shipping-policy/' );
$ds_footer_returns_url  = $ds_footer_returns_page ? get_permalink( $ds_footer_returns_page ) : home_url( '/refund-return-policy/' );

$ds_footer_products = array(
    array( 'label' => 'Sunscreen', 'url' => home_url( '/shop/dr-saffrons-sunscreen/' ) ),
    array( 'label' => 'Facewash',  'url' => home_url( '/shop/dr-saffrons-facewash/' ) ),
    array( 'label' => 'Soap',      'url' => home_url( '/shop/dr-saffrons-soap/' ) ),
    array( 'label' => 'Bodywash',  'url' => home_url( '/shop/dr-saffrons-bodywash/' ) ),
);
?>

<footer class="relative isolate w-full overflow-hidden bg-[#5B41A1] text-white" role="contentinfo">
    <div aria-hidden="true" class="pointer-events-none absolute -right-32 -top-40 -z-10 size-[26rem] rounded-full border border-white/10"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -bottom-56 left-[28%] -z-10 size-[31rem] rounded-full border border-white/10"></div>

    <div class="mx-auto w-full max-w-[1480px] px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-2 gap-x-6 gap-y-10 py-12 sm:gap-x-10 sm:gap-y-12 sm:py-14 lg:grid-cols-[1.45fr_0.9fr_1fr_1.15fr] lg:gap-12 lg:py-[72px]">

            <!-- Brand -->
            <div class="col-span-2 max-w-[390px] lg:col-span-1">
                <a
                    href="<?php echo esc_url( home_url( '/' ) ); ?>"
                    aria-label="<?php echo esc_attr( $ds_footer_site_name . ' homepage' ); ?>"
                    class="mb-5 inline-flex w-fit items-center no-underline"
                >
                    <?php if ( file_exists( $ds_footer_logo_path ) ) : ?>
                        <img
                            src="<?php echo esc_url( $ds_footer_logo_url ); ?>"
                            alt="<?php echo esc_attr( $ds_footer_site_name ); ?>"
                            class="block h-auto max-h-20 w-auto max-w-[410px] object-contain"
                            loading="lazy"
                            decoding="async"
                        >
                    <?php else : ?>
                        <span class="font-serif text-3xl font-normal tracking-tight text-white">
                            <?php echo esc_html( $ds_footer_site_name ); ?>
                        </span>
                    <?php endif; ?>
                </a>

                <p class="m-0 max-w-[340px] text-[12px] font-normal leading-7 text-white/80 sm:text-[13px]">
                    A thoughtful approach to everyday skincare. Discover essentials designed to make your daily self-care ritual feel special.
                </p>

                <div class="mt-5 inline-flex items-center gap-2 text-[11px] font-normal tracking-wide text-[#EDE9FA]">
                    <span aria-hidden="true" class="text-lg leading-none text-[#F0C7D7]">♡</span>
                    <span>Made for your everyday self-care.</span>
                </div>
            </div>

            <!-- Shop links -->
            <nav aria-label="Explore Dr. Saffron">
                <h2 class="mb-5 text-[10px] font-medium uppercase tracking-[.2em] text-[#E8DFFB] sm:mb-6 sm:text-[11px]">Explore</h2>
                <ul class="m-0 flex list-none flex-col gap-3.5 p-0 text-[12px] font-normal text-white/80 sm:gap-4 sm:text-[13px]">
                    <li><a class="w-fit text-white/80 no-underline transition-colors hover:text-white" href="<?php echo esc_url( $ds_footer_shop ); ?>">Shop all</a></li>
                    <?php foreach ( $ds_footer_products as $ds_footer_product ) : ?>
                        <li><a class="w-fit text-white/80 no-underline transition-colors hover:text-white" href="<?php echo esc_url( $ds_footer_product['url'] ); ?>"><?php echo esc_html( $ds_footer_product['label'] ); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <!-- Customer care and policies -->
            <nav aria-label="Customer care">
                <h2 class="mb-5 text-[10px] font-medium uppercase tracking-[.2em] text-[#E8DFFB] sm:mb-6 sm:text-[11px]">Customer care</h2>
                <ul class="m-0 flex list-none flex-col gap-3.5 p-0 text-[12px] font-normal text-white/80 sm:gap-4 sm:text-[13px]">
                    <li><a class="text-white/80 no-underline transition-colors hover:text-white" href="<?php echo esc_url( $ds_footer_account ); ?>">My account</a></li>
                    <li><a class="text-white/80 no-underline transition-colors hover:text-white" href="<?php echo esc_url( $ds_footer_cart ); ?>">Shopping cart</a></li>
                    <li><a class="text-white/80 no-underline transition-colors hover:text-white" href="<?php echo esc_url( $ds_footer_contact_url ); ?>">Contact us</a></li>
                    <li><a class="text-white/80 no-underline transition-colors hover:text-white" href="<?php echo esc_url( $ds_footer_faq_url ); ?>">Frequently asked questions</a></li>
                    <li><a class="text-white/80 no-underline transition-colors hover:text-white" href="<?php echo esc_url( $ds_footer_shipping_url ); ?>">Shipping policy</a></li>
                    <li><a class="text-white/80 no-underline transition-colors hover:text-white" href="<?php echo esc_url( $ds_footer_returns_url ); ?>">Refund &amp; return policy</a></li>
                </ul>
            </nav>

            <!-- Contact and about -->
            <div class="col-span-2 grid grid-cols-2 gap-x-6 gap-y-8 sm:gap-x-10 lg:col-span-1 lg:grid-cols-1 lg:gap-8">
                <nav aria-label="About Dr. Saffron">
                    <h2 class="mb-5 text-[10px] font-medium uppercase tracking-[.2em] text-[#E8DFFB] sm:mb-6 sm:text-[11px]">About us</h2>
                    <ul class="m-0 flex list-none flex-col gap-3.5 p-0 text-[12px] font-normal text-white/80 sm:gap-4 sm:text-[13px]">
                        <li><a class="text-white/80 no-underline transition-colors hover:text-white" href="<?php echo esc_url( $ds_footer_about_url ); ?>">Our story</a></li>
                        <li><a class="text-white/80 no-underline transition-colors hover:text-white" href="<?php echo esc_url( $ds_footer_privacy ); ?>">Privacy policy</a></li>
                        <li><a class="text-white/80 no-underline transition-colors hover:text-white" href="<?php echo esc_url( $ds_footer_terms ); ?>">Terms &amp; conditions</a></li>
                    </ul>
                </nav>

                <div>
                    <h2 class="mb-5 text-[10px] font-medium uppercase tracking-[.2em] text-[#E8DFFB] sm:mb-6 sm:text-[11px]">Get in touch</h2>
                    <div class="flex flex-col gap-2.5 text-[12px] font-normal leading-6 text-white/80 sm:text-[13px]">
                        <a class="w-fit text-white/80 no-underline transition-colors hover:text-white" href="tel:+919325855012">+91 93258 55012</a>
                        <a class="w-fit break-all text-white/80 no-underline transition-colors hover:text-white" href="mailto:info@drsaffron.in">info@drsaffron.in</a>
              
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer bottom -->
        <div class="flex flex-col gap-4 border-t border-white/20 py-5 sm:flex-row sm:items-center sm:justify-between sm:gap-6 sm:py-6">
            <p class="m-0 flex flex-wrap gap-x-1 text-[10px] font-normal leading-6 text-white/65 sm:text-[11px]">
                <span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $ds_footer_site_name ); ?>.</span>
                <span>All rights reserved.</span>
            </p>

            <p class="m-0 text-[10px] font-normal leading-6 text-white/75 sm:text-[11px]">
                Crafted with <span class="text-[#F0C7D7]" aria-label="love">♥</span> for your skin.
            </p>

            <p class="m-0 text-[10px] font-normal leading-6 text-white/65 sm:text-[11px]">
                Website designed &amp; developed by
                <a class="text-white underline decoration-white/40 underline-offset-4 transition-colors hover:text-[#E8DFFB]" href="https://oktacon.com" target="_blank" rel="noopener noreferrer">Oktacon Softwares & Co </a>
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
