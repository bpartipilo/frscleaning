<?php
/**
 * Template Name: About Page
 * Slug: about
 *
 * @package RS_Cleaning
 */

get_header(); ?>

<main class="site-main">

    <!-- Page Banner -->
    <section class="page-banner">
        <div class="page-banner__overlay"></div>
        <div class="container">
            <h1>About FRS Cleaning</h1>
            <div class="page-banner__breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                <span>/</span>
                <span>About Us</span>
            </div>
        </div>
    </section>

    <!-- Company Story -->
    <section class="about-intro section-padding">
        <div class="container">
            <div class="about-intro__grid">
                <div class="about-intro__content">
                    <span class="section-label">Our Story</span>
                    <h2>Building Trust, One Facility at a Time</h2>
                    <p>Founded in 2010 by the Sosa Reyes family, FRS Cleaning &mdash; short for <strong>Familia Sosa Reyes</strong> &mdash; began with a simple mission: to provide businesses with reliable, high-quality cleaning services they can count on. What started as a family-run operation serving local offices has grown into a full-service commercial cleaning company trusted by hundreds of businesses across the region — and we're still proudly family owned and operated.</p>
                    <p>The Sosa Reyes family built this company on one principle — <strong>do the job right, every single time</strong>. That personal commitment drives everything we do, from how we hire and train our team to how we treat every client's facility as if it were our own. You'll never be just a number to us — you'll always have a direct line to the family behind the name.</p>
                    <p>Today, FRS Cleaning employs over 50 trained professionals and serves clients across healthcare, education, corporate, industrial, and retail sectors. We remain committed to the values the Sosa Reyes family instilled from day one: integrity, reliability, and attention to detail.</p>
                </div>
                <div class="about-intro__image">
                    <div class="about-placeholder">
                        <i class="fas fa-users"></i>
                        <span>Our Team at Work</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Values -->
    <section class="mission section-padding bg-light">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Our Foundation</span>
                <h2>Mission &amp; Values</h2>
            </div>
            <div class="mission-statement">
                <div class="mission-statement__icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3>Our Mission</h3>
                <p>To deliver exceptional commercial cleaning services that create healthier, more productive work environments — while building lasting partnerships with the businesses we serve.</p>
            </div>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-card__icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4>Integrity</h4>
                    <p>We operate with honesty and transparency in every interaction. Our word is our bond, and we stand behind the quality of our work.</p>
                </div>
                <div class="value-card">
                    <div class="value-card__icon">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h4>Excellence</h4>
                    <p>We pursue excellence in everything we do — from hiring and training to execution and follow-up. Good enough is never good enough.</p>
                </div>
                <div class="value-card">
                    <div class="value-card__icon">
                        <i class="fas fa-rotate"></i>
                    </div>
                    <h4>Reliability</h4>
                    <p>Consistency is key. Our clients trust us to deliver the same outstanding results every visit, on schedule and without exception.</p>
                </div>
                <div class="value-card">
                    <div class="value-card__icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h4>Sustainability</h4>
                    <p>We are committed to reducing our environmental impact through eco-friendly products, responsible waste management, and green cleaning practices.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Certifications -->
    <section class="certifications section-padding">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Our Credentials</span>
                <h2>Certifications &amp; Affiliations</h2>
                <p>We maintain the highest industry standards through ongoing training and professional certifications.</p>
            </div>
            <div class="cert-grid">
                <div class="cert-item">
                    <i class="fas fa-certificate"></i>
                    <h4>ISSA Member</h4>
                    <p>International Sanitary Supply Association</p>
                </div>
                <div class="cert-item">
                    <i class="fas fa-shield-halved"></i>
                    <h4>Fully Insured</h4>
                    <p>General liability &amp; workers' compensation</p>
                </div>
                <div class="cert-item">
                    <i class="fas fa-leaf"></i>
                    <h4>Green Seal Certified</h4>
                    <p>Eco-friendly cleaning products &amp; practices</p>
                </div>
                <div class="cert-item">
                    <i class="fas fa-clipboard-check"></i>
                    <h4>OSHA Compliant</h4>
                    <p>Full workplace safety compliance</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="cta-section__overlay"></div>
        <div class="container">
            <div class="cta-section__content">
                <h2>Partner With FRS Cleaning Today</h2>
                <p>Discover why hundreds of businesses trust FRS Cleaning for their commercial cleaning needs.</p>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary btn-lg">Get a Free Quote</a>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
