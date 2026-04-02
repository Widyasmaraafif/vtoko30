<?php

/**
 * Fuction yang digunakan di theme ini.
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

add_action('after_setup_theme', 'velocitychild_theme_setup', 9);

function velocitychild_theme_setup() {
    //remove action from Parent Theme
    remove_action('justg_header', 'justg_header_menu');
    remove_action('justg_do_footer', 'justg_the_footer_open');
    remove_action('justg_do_footer', 'justg_the_footer_content');
    remove_action('justg_do_footer', 'justg_the_footer_close');
    remove_theme_support('widgets-block-editor');
}

if (!function_exists('justg_header_open')) {
    function justg_header_open()
    {
        echo '<header id="wrapper-header">';
        echo '<div id="wrapper-navbar" class="wrapper-fluid wrapper-navbar position-relative pb-0 p-md-0 p-2" itemscope itemtype="http://schema.org/WebSite">';
        echo '<div class="card rounded-0 border-light border-top-0 border-bottom-0 shadow container">';
    }
}
if (!function_exists('justg_header_close')) {
    function justg_header_close()
    {
        echo '</div>';
        echo '</div>';
        echo '</header>';
    }
}

///add action builder part

add_action('justg_header', 'justg_header_toko30');
function justg_header_toko30() {
    require_once(get_stylesheet_directory() . '/inc/part/header.php');
}

add_action('justg_do_footer', 'justg_footer_toko30');
function justg_footer_toko30() {
    do_action('justg_the_footer_content');
    require_once(get_stylesheet_directory() . '/inc/part/footer.php');
}
