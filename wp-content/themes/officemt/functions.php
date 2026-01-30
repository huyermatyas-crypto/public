<?php
/**
 * OfficeMT Theme Functions
 */

// Přidání podpory pro title tag
add_theme_support('title-tag');
add_theme_support('post-thumbnails');
add_theme_support('html5', array('search-form'));

// Registrace menu
register_nav_menus(array(
    'primary' => __('Primary Menu', 'officemt'),
));

// Přidání CSS
function officemt_enqueue_styles() {
    wp_enqueue_style('officemt-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'officemt_enqueue_styles');

// Třídy pro body tag
function officemt_body_classes($classes) {
    if (!is_single()) {
        $classes[] = 'hfeed';
    }
    return $classes;
}
add_filter('body_class', 'officemt_body_classes');
