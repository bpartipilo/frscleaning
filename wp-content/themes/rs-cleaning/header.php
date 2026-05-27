<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FRS Cleaning - Professional Commercial Cleaning Services. Office, industrial, medical facility, and specialty cleaning solutions.">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="top-bar__inner">
            <div class="top-bar__left">
                <span><i class="fas fa-clock"></i> Mon - Fri: 6:00 AM - 10:00 PM | Sat: 8:00 AM - 6:00 PM</span>
            </div>
            <div class="top-bar__right">
                <a href="tel:+15551234567"><i class="fas fa-phone-alt"></i> (555) 123-4567</a>
                <a href="mailto:info@frscleaning.com"><i class="fas fa-envelope"></i> info@frscleaning.com</a>
            </div>
        </div>
    </div>
</div>

<!-- Header -->
<header class="site-header" id="site-header">
    <div class="container">
        <div class="header__inner">
            <!-- Logo -->
            <div class="header__logo">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
                        <span class="logo-icon"><i class="fas fa-spray-can-sparkles"></i></span>
                        <span class="logo-text">
                            <span class="logo-name">FRS Cleaning</span>
                            <span class="logo-tagline">Commercial Cleaning Services</span>
                        </span>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Navigation -->
            <nav class="header__nav" id="main-nav">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'menu_class'     => 'nav-menu',
                    'container'      => false,
                    'walker'         => new RS_Nav_Walker(),
                    'fallback_cb'    => 'rs_cleaning_fallback_menu',
                ) );
                ?>
            </nav>

            <!-- CTA Button -->
            <div class="header__cta">
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary">Get a Quote</a>
            </div>

            <!-- Mobile Menu Toggle -->
            <button class="mobile-toggle" id="mobile-toggle" aria-label="Toggle navigation menu">
                <span class="mobile-toggle__bar"></span>
                <span class="mobile-toggle__bar"></span>
                <span class="mobile-toggle__bar"></span>
            </button>
        </div>
    </div>
</header>
