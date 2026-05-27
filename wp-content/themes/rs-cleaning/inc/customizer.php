<?php
/**
 * RS Cleaning Theme Customizer
 *
 * @package RS_Cleaning
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function rs_cleaning_customize_register( $wp_customize ) {

    // ========================================
    // Company Info Section
    // ========================================
    $wp_customize->add_section( 'rs_company_info', array(
        'title'    => __( 'Company Information', 'rs-cleaning' ),
        'priority' => 30,
    ) );

    // Phone Number
    $wp_customize->add_setting( 'rs_phone', array(
        'default'           => '(555) 123-4567',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'rs_phone', array(
        'label'   => __( 'Phone Number', 'rs-cleaning' ),
        'section' => 'rs_company_info',
        'type'    => 'text',
    ) );

    // Email
    $wp_customize->add_setting( 'rs_email', array(
        'default'           => 'info@rscleaning.com',
        'sanitize_callback' => 'sanitize_email',
    ) );

    $wp_customize->add_control( 'rs_email', array(
        'label'   => __( 'Email Address', 'rs-cleaning' ),
        'section' => 'rs_company_info',
        'type'    => 'email',
    ) );

    // Address
    $wp_customize->add_setting( 'rs_address', array(
        'default'           => '123 Business Ave, Suite 100, Your City, ST 12345',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'rs_address', array(
        'label'   => __( 'Business Address', 'rs-cleaning' ),
        'section' => 'rs_company_info',
        'type'    => 'text',
    ) );

    // Business Hours
    $wp_customize->add_setting( 'rs_hours', array(
        'default'           => 'Mon - Fri: 6:00 AM - 10:00 PM | Sat: 8:00 AM - 6:00 PM',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'rs_hours', array(
        'label'   => __( 'Business Hours', 'rs-cleaning' ),
        'section' => 'rs_company_info',
        'type'    => 'text',
    ) );

    // ========================================
    // Social Media Section
    // ========================================
    $wp_customize->add_section( 'rs_social_media', array(
        'title'    => __( 'Social Media Links', 'rs-cleaning' ),
        'priority' => 35,
    ) );

    $social_networks = array(
        'facebook'  => 'Facebook URL',
        'linkedin'  => 'LinkedIn URL',
        'instagram' => 'Instagram URL',
        'google'    => 'Google Business URL',
    );

    foreach ( $social_networks as $network => $label ) {
        $wp_customize->add_setting( 'rs_social_' . $network, array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ) );

        $wp_customize->add_control( 'rs_social_' . $network, array(
            'label'   => __( $label, 'rs-cleaning' ),
            'section' => 'rs_social_media',
            'type'    => 'url',
        ) );
    }
}
add_action( 'customize_register', 'rs_cleaning_customize_register' );
