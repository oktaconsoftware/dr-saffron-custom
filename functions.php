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

    $version = wp_get_theme()->get('Version');

    wp_enqueue_style(
        'drsaffron-theme',
        get_stylesheet_uri(),
        array(),
        $version
    );

    $tailwind_file = get_template_directory() . '/assets/css/tailwind.css';

    if (file_exists($tailwind_file)) {
        wp_enqueue_style(
            'drsaffron-tailwind',
            get_template_directory_uri() . '/assets/css/tailwind.css',
            array(),
            filemtime($tailwind_file)
        );
    }

    wp_enqueue_script(
        'drsaffron-script',
        get_template_directory_uri() . '/assets/js/storefront.js',
        array(),
        $version,
        true
    );
}
add_action('wp_enqueue_scripts', 'drsaffron_custom_assets');