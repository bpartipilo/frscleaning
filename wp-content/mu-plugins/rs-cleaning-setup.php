<?php
/**
 * Plugin Name: FRS Cleaning Auto Setup
 * Description: Automatically creates pages, sets the static front page, and activates the FRS Cleaning theme on first run.
 * Version: 1.0.0
 * Author: FRS Cleaning
 *
 * This is a Must-Use (MU) plugin that runs automatically.
 * It will only execute its setup routine once.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Run the auto-setup on 'init' so WordPress is fully loaded.
 */
function rs_cleaning_auto_setup() {
    // Only run once
    if ( get_option( 'rs_cleaning_setup_complete' ) ) {
        return;
    }

    // Make sure we have the required functions
    if ( ! function_exists( 'wp_insert_post' ) ) {
        return;
    }

    // ========================================
    // Create Pages
    // ========================================
    $pages = array(
        'home' => array(
            'title'    => 'Home',
            'slug'     => 'home',
            'template' => '',  // Uses front-page.php automatically
            'content'  => '',  // Content is in the template
        ),
        'about' => array(
            'title'    => 'About',
            'slug'     => 'about',
            'template' => 'page-about.php',
            'content'  => '',
        ),
        'services' => array(
            'title'    => 'Services',
            'slug'     => 'services',
            'template' => 'page-services.php',
            'content'  => '',
        ),
        'contact' => array(
            'title'    => 'Contact',
            'slug'     => 'contact',
            'template' => 'page-contact.php',
            'content'  => '',
        ),
    );

    $created_pages = array();

    foreach ( $pages as $key => $page ) {
        // Check if page already exists
        $existing = get_page_by_path( $page['slug'] );
        if ( $existing ) {
            $created_pages[ $key ] = $existing->ID;
            // Make sure the template is set
            if ( ! empty( $page['template'] ) ) {
                update_post_meta( $existing->ID, '_wp_page_template', $page['template'] );
            }
            continue;
        }

        $page_data = array(
            'post_title'   => $page['title'],
            'post_name'    => $page['slug'],
            'post_content' => $page['content'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_author'  => 1,
        );

        $page_id = wp_insert_post( $page_data );

        if ( ! is_wp_error( $page_id ) ) {
            $created_pages[ $key ] = $page_id;

            // Set page template
            if ( ! empty( $page['template'] ) ) {
                update_post_meta( $page_id, '_wp_page_template', $page['template'] );
            }
        }
    }

    // ========================================
    // Set Static Front Page
    // ========================================
    if ( isset( $created_pages['home'] ) ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $created_pages['home'] );
    }

    // ========================================
    // Set Permalinks to Post Name (pretty URLs)
    // ========================================
    update_option( 'permalink_structure', '/%postname%/' );
    flush_rewrite_rules();

    // ========================================
    // Activate FRS Cleaning Theme
    // ========================================
    $theme = wp_get_theme( 'rs-cleaning' );
    if ( $theme->exists() ) {
        switch_theme( 'rs-cleaning' );
    }

    // ========================================
    // Create Navigation Menu
    // ========================================
    $menu_name = 'Main Navigation';
    $menu_exists = wp_get_nav_menu_object( $menu_name );

    if ( ! $menu_exists ) {
        $menu_id = wp_create_nav_menu( $menu_name );

        if ( ! is_wp_error( $menu_id ) ) {
            // Add menu items
            $menu_items = array(
                'Home'     => 'home',
                'About'    => 'about',
                'Services' => 'services',
                'Contact'  => 'contact',
            );

            $position = 0;
            foreach ( $menu_items as $title => $key ) {
                if ( isset( $created_pages[ $key ] ) ) {
                    wp_update_nav_menu_item( $menu_id, 0, array(
                        'menu-item-title'     => $title,
                        'menu-item-object'    => 'page',
                        'menu-item-object-id' => $created_pages[ $key ],
                        'menu-item-type'      => 'post_type',
                        'menu-item-status'    => 'publish',
                        'menu-item-position'  => $position++,
                    ) );
                }
            }

            // Assign menu to primary location
            $locations = get_theme_mod( 'nav_menu_locations' );
            if ( ! is_array( $locations ) ) {
                $locations = array();
            }
            $locations['primary'] = $menu_id;
            set_theme_mod( 'nav_menu_locations', $locations );
        }
    }

    // ========================================
    // Set Site Title & Tagline
    // ========================================
    update_option( 'blogname', 'FRS Cleaning' );
    update_option( 'blogdescription', 'Professional Commercial Cleaning Services' );

    // ========================================
    // Disable comments on pages by default
    // ========================================
    update_option( 'default_comment_status', 'closed' );

    // ========================================
    // Delete default "Hello World" post and "Sample Page"
    // ========================================
    $hello_world = get_page_by_path( 'hello-world', OBJECT, 'post' );
    if ( $hello_world ) {
        wp_delete_post( $hello_world->ID, true );
    }

    $sample_page = get_page_by_path( 'sample-page', OBJECT, 'page' );
    if ( $sample_page ) {
        wp_delete_post( $sample_page->ID, true );
    }

    // Mark setup as complete
    update_option( 'rs_cleaning_setup_complete', true );
}
add_action( 'init', 'rs_cleaning_auto_setup', 20 );
