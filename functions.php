<?php
function bashartheme_assets() {
    wp_enqueue_style('theme-style', get_stylesheet_uri());
    wp_enqueue_style('custom-style', get_template_directory_uri() . '/css/custom-style.css');
    wp_enqueue_script('custom-script', get_template_directory_uri() . '/js/custom-script.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'bashartheme_assets');

function register_my_menu() {
    register_nav_menus(array(
        'main-menu' => __('Main Menu', 'bashartheme'),
    ));
}
add_action('init', 'register_my_menu');

