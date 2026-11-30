<?php
/**
 *
 * @Packge      ambrox
 * @Author      Validthemes
 * @Author URL  https://themeforest.net/user/validthemes/portfolio
 * @version     1.0
 *
 */

/**
 * Enqueue style of child theme
 */
function ambrox_child_enqueue_styles() {

    wp_enqueue_style( 'ambrox-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'ambrox-child-style', get_stylesheet_directory_uri() . '/style.css',array( 'ambrox-style' ),wp_get_theme()->get('Version'));
}
add_action( 'wp_enqueue_scripts', 'ambrox_child_enqueue_styles', 100000 );