<?php
/**
 * Servidor2025 Theme functions and definitions
 *
 * @package Servidor2025
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue scripts and styles
 */
function servidor2025_scripts() {
    // Enqueue the theme's style.css
    wp_enqueue_style(
        'servidor2025-style',
        get_stylesheet_uri(), // Automatically gets style.css from theme root
        array(), // No dependencies
        '1.0.0' // Version
    );
    // Enqueue Bootstrap CSS from CDN
    wp_enqueue_style(
        'bootstrap-css',
        get_template_directory_uri(). '/assets/vendor/bootstrap/css/bootstrap.min.css',
        //'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css',
        array(),
        '5.3.2',
        'all'
    );
    // Enqueue Bootstrap Icons CSS
    wp_enqueue_style(
        'bootstrap-icons',
        get_template_directory_uri(  ) . '/assets/vendor/bootstrap-icons/bootstrap-icons.css',
        //'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css',
        array(),
        '1.10.5',
        'all'
    );

    // Enqueue AOS CSS
    wp_enqueue_style(
        'aos-css',
        'https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css',
        array(),
        '2.3.4',
        'all'
    );

    // Enqueue GLightbox CSS
    wp_enqueue_style(
        'glightbox-css',
        'https://cdn.jsdelivr.net/npm/glightbox@3.1.0/dist/css/glightbox.min.css',
        array(),
        '3.1.0',
        'all'
    );

    // Enqueue Swiper CSS
    wp_enqueue_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css',
        array(),
        '10',
        'all'
    );

    // Enqueue Main CSS
    wp_enqueue_style(
        'servidor2025-main-css',
        get_template_directory_uri() . '/assets/css/main.css',
        array('bootstrap-css', 'bootstrap-icons', 'aos-css', 'glightbox-css', 'swiper-css'), // Dependencies
        '1.0.0', // Version
        'all' // Media type
    );

    // Enqueue Roboto and Poppins fonts
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap',
        array(),
        null // No version for Google Fonts
    );

    // Enqueue Font Awesome CSS
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        array(),
        '6.4.0',
        'all'
    );

    // Enqueue the main JavaScript file
    wp_enqueue_script(
        'servidor2025-bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js',
        array('jquery'), // jQuery dependency
        '5.3.2', // Version
        true // Load in footer
    );
    // Enqueue AOS JS
    wp_enqueue_script(
        'aos-js',
        'https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js',
        array(),
        '2.3.4',
        true // Load in footer
    );

    // Enqueue GLightbox JS
    wp_enqueue_script(
        'glightbox-js',
        'https://cdn.jsdelivr.net/npm/glightbox@3.1.0/dist/js/glightbox.min.js',
        array(),
        '3.1.0',
        true // Load in footer
    );

    // Enqueue Swiper JS
    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js',
        array(),
        '10',
        true // Load in footer
    );

    // Enqueue purecounter JS
    wp_enqueue_script(
        'purecounter-js',
        get_template_directory_uri(  ) . '/assets/vendor/purecounter/purecounter_vanilla.js',
        //'https://cdn.jsdelivr.net/npm/purecounterjs@2.1.0/dist/purecounter_vanilla.js',
        array(),
        '2.1.0',
        true // Load in footer
    );

    // Enqueue main JS
    wp_enqueue_script(
        'servidor2025-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        array('jquery'), // jQuery dependency
        '1.0.0', // Version
        true // Load in footer
    );
}
add_action('wp_enqueue_scripts', 'servidor2025_scripts');

/**
 * Add theme support for custom logo
 */
function servidor2025_theme_setup() {
    // Add custom logo support
    add_theme_support('custom-logo', array(
        'height'      => 69,
        'width'       => 640,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array('site-title', 'site-description'),
    ));

    // Add other theme supports as needed
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    // Add custom image size for noticias
    add_image_size('noticia', 400, 267, true); // true for hard crop
}
add_action('after_setup_theme', 'servidor2025_theme_setup');

/**
 * Add excerpt and thumbnail support for pages
 */
function servidor2025_add_page_supports() {
    add_post_type_support('page', 'excerpt');
}
add_action('init', 'servidor2025_add_page_supports');

function cpt_redirect() {
    if (is_post_type_archive('curso')) {
        wp_redirect(home_url('/capacitacoes/'));
        exit;
    }
    if (is_post_type_archive('noticia')) {
        wp_redirect(home_url('/noticias/'));
        exit;
    }
}
add_action('template_redirect', 'cpt_redirect');

require_once get_template_directory() . '/inc/menu.php';
require_once get_template_directory() . '/inc/class_wp_bootstrap_walker.php';
require_once get_template_directory() . '/inc/widgets.php';
require_once get_template_directory() . '/inc/post_type.php';
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/forms/rh.php';