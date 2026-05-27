<?php
/**
 * RS Cleaning Theme Functions
 *
 * @package RS_Cleaning
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'RS_THEME_VERSION', '1.0.0' );
define( 'RS_THEME_DIR', get_template_directory() );
define( 'RS_THEME_URI', get_template_directory_uri() );

/**
 * Theme Setup
 */
function rs_cleaning_setup() {
    // Add title tag support
    add_theme_support( 'title-tag' );

    // Post thumbnails
    add_theme_support( 'post-thumbnails' );

    // Custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 250,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // HTML5 markup
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Register navigation menus
    register_nav_menus( array(
        'primary'   => __( 'Primary Menu', 'rs-cleaning' ),
        'footer'    => __( 'Footer Menu', 'rs-cleaning' ),
    ) );

    // Content width
    if ( ! isset( $content_width ) ) {
        $content_width = 1200;
    }
}
add_action( 'after_setup_theme', 'rs_cleaning_setup' );

/**
 * Enqueue Styles & Scripts
 */
function rs_cleaning_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'rs-google-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Open+Sans:wght@300;400;500;600;700&display=swap',
        array(),
        null
    );

    // Font Awesome
    wp_enqueue_style(
        'rs-font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        array(),
        '6.5.1'
    );

    // Theme stylesheet
    wp_enqueue_style(
        'rs-theme-style',
        get_stylesheet_uri(),
        array(),
        RS_THEME_VERSION
    );

    // Custom styles
    wp_enqueue_style(
        'rs-custom-style',
        RS_THEME_URI . '/assets/css/custom.css',
        array( 'rs-theme-style' ),
        RS_THEME_VERSION
    );

    // Main JS
    wp_enqueue_script(
        'rs-main-js',
        RS_THEME_URI . '/assets/js/main.js',
        array(),
        RS_THEME_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'rs_cleaning_enqueue_assets' );

/**
 * Custom nav walker for Bootstrap-style menus (simplified)
 */
class RS_Nav_Walker extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<ul class="sub-menu">';
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</ul>';
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        if ( in_array( 'current-menu-item', $classes ) ) {
            $classes[] = 'active';
        }

        $class_names = join( ' ', array_filter( $classes ) );
        $output .= '<li class="' . esc_attr( $class_names ) . '">';

        $attributes  = ! empty( $item->attr_title ) ? ' title="' . esc_attr( $item->attr_title ) . '"' : '';
        $attributes .= ! empty( $item->target ) ? ' target="' . esc_attr( $item->target ) . '"' : '';
        $attributes .= ! empty( $item->url ) ? ' href="' . esc_attr( $item->url ) . '"' : '';

        $output .= '<a' . $attributes . '>';
        $output .= apply_filters( 'the_title', $item->title, $item->ID );
        $output .= '</a>';
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        $output .= '</li>';
    }
}

/**
 * Fallback menu if no menu is assigned
 */
function rs_cleaning_fallback_menu() {
    $pages = array(
        'Home'     => home_url( '/' ),
        'About'    => home_url( '/about/' ),
        'Services' => home_url( '/services/' ),
        'Contact'  => home_url( '/contact/' ),
    );

    echo '<ul id="primary-menu" class="nav-menu">';
    foreach ( $pages as $title => $url ) {
        $active = ( untrailingslashit( $url ) === untrailingslashit( home_url( $_SERVER['REQUEST_URI'] ) ) ) ? ' class="active"' : '';
        echo '<li' . $active . '><a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a></li>';
    }
    echo '</ul>';
}

/**
 * Register widget areas
 */
function rs_cleaning_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Footer Column 1', 'rs-cleaning' ),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Column 2', 'rs-cleaning' ),
        'id'            => 'footer-2',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'rs_cleaning_widgets_init' );

/**
 * Include customizer options
 */
require_once RS_THEME_DIR . '/inc/customizer.php';
