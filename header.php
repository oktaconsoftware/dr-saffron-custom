<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="site-header">

    <div class="header-inner">

        <div class="site-logo">

            <a href="<?php echo esc_url(home_url('/')); ?>">

                <?php
                if (has_custom_logo()) {
                    the_custom_logo();
                } else {
                    echo esc_html(get_bloginfo('name'));
                }
                ?>

            </a>

        </div>

        <nav class="main-navigation">

            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'     => false,
                'fallback_cb'   => false,
            ));
            ?>

        </nav>

        <div class="header-actions">

            <a href="<?php echo esc_url(home_url('/?s=')); ?>">
                Search
            </a>

            <?php if (class_exists('WooCommerce')) : ?>

                <a href="<?php echo esc_url(wc_get_cart_url()); ?>">
                    Cart
                </a>

            <?php endif; ?>

        </div>

    </div>

</header>

<main class="site-main"></main>