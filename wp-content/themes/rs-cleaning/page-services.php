<?php
/**
 * Template Name: Services Page
 * Slug: services
 *
 * @package RS_Cleaning
 */

get_header(); ?>

<main class="site-main">

    <!-- Page Banner -->
    <section class="page-banner">
        <div class="page-banner__overlay"></div>
        <div class="container">
            <h1>Our Services</h1>
            <div class="page-banner__breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                <span>/</span>
                <span>Services</span>
            </div>
        </div>
    </section>

    <!-- Services Intro -->
    <section class="section-padding">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Comprehensive Solutions</span>
                <h2>Commercial Cleaning Services</h2>
                <p>FRS Cleaning offers a full range of commercial cleaning services designed to keep your facility spotless, safe, and welcoming. Every service is backed by our satisfaction guarantee.</p>
            </div>
        </div>
    </section>

    <!-- Service Details -->
    <section class="service-details">
        <div class="container">

            <!-- Office Cleaning -->
            <div class="service-detail" id="office-cleaning">
                <div class="service-detail__icon-col">
                    <div class="service-detail__icon">
                        <i class="fas fa-building"></i>
                    </div>
                </div>
                <div class="service-detail__content">
                    <h3>Office Cleaning</h3>
                    <p>A clean office is a productive office. Our office cleaning services cover everything from daily maintenance to deep cleaning, ensuring your workspace is always fresh, organized, and hygienic.</p>
                    <ul class="service-detail__list">
                        <li><i class="fas fa-check"></i> Desk and workstation sanitization</li>
                        <li><i class="fas fa-check"></i> Restroom cleaning and restocking</li>
                        <li><i class="fas fa-check"></i> Break room and kitchen cleaning</li>
                        <li><i class="fas fa-check"></i> Vacuuming and floor mopping</li>
                        <li><i class="fas fa-check"></i> Trash removal and recycling</li>
                        <li><i class="fas fa-check"></i> Lobby and reception area cleaning</li>
                    </ul>
                </div>
            </div>

            <!-- Industrial Cleaning -->
            <div class="service-detail" id="industrial-cleaning">
                <div class="service-detail__icon-col">
                    <div class="service-detail__icon">
                        <i class="fas fa-industry"></i>
                    </div>
                </div>
                <div class="service-detail__content">
                    <h3>Industrial Cleaning</h3>
                    <p>Industrial environments demand specialized cleaning approaches. We deploy heavy-duty equipment and trained crews to tackle the toughest cleaning challenges in manufacturing, warehousing, and production facilities.</p>
                    <ul class="service-detail__list">
                        <li><i class="fas fa-check"></i> Warehouse floor scrubbing and degreasing</li>
                        <li><i class="fas fa-check"></i> Equipment and machinery cleaning</li>
                        <li><i class="fas fa-check"></i> High-ceiling dusting and vent cleaning</li>
                        <li><i class="fas fa-check"></i> Loading dock and exterior cleaning</li>
                        <li><i class="fas fa-check"></i> Hazardous material cleanup (certified)</li>
                        <li><i class="fas fa-check"></i> Compliance-ready facility maintenance</li>
                    </ul>
                </div>
            </div>

            <!-- Medical Facility Cleaning -->
            <div class="service-detail" id="medical-cleaning">
                <div class="service-detail__icon-col">
                    <div class="service-detail__icon">
                        <i class="fas fa-hospital"></i>
                    </div>
                </div>
                <div class="service-detail__content">
                    <h3>Medical Facility Cleaning</h3>
                    <p>Healthcare environments require the highest level of cleanliness and infection control. Our medical cleaning team follows strict OSHA and CDC-compliant protocols to protect patients, staff, and visitors.</p>
                    <ul class="service-detail__list">
                        <li><i class="fas fa-check"></i> Patient room disinfection</li>
                        <li><i class="fas fa-check"></i> Waiting area and lobby sanitization</li>
                        <li><i class="fas fa-check"></i> Biohazard waste removal</li>
                        <li><i class="fas fa-check"></i> Surgical suite and exam room cleaning</li>
                        <li><i class="fas fa-check"></i> Restroom deep cleaning</li>
                        <li><i class="fas fa-check"></i> High-touch surface disinfection</li>
                    </ul>
                </div>
            </div>

            <!-- Post-Construction -->
            <div class="service-detail" id="post-construction">
                <div class="service-detail__icon-col">
                    <div class="service-detail__icon">
                        <i class="fas fa-hard-hat"></i>
                    </div>
                </div>
                <div class="service-detail__content">
                    <h3>Post-Construction Cleanup</h3>
                    <p>After construction or renovation, there's always a mess. Our post-construction cleaning service ensures your space is move-in ready — free of dust, debris, and construction residue.</p>
                    <ul class="service-detail__list">
                        <li><i class="fas fa-check"></i> Construction debris removal</li>
                        <li><i class="fas fa-check"></i> Dust and fine particle cleaning</li>
                        <li><i class="fas fa-check"></i> Window and glass cleaning</li>
                        <li><i class="fas fa-check"></i> Paint splatter and adhesive removal</li>
                        <li><i class="fas fa-check"></i> HVAC vent and duct cleaning</li>
                        <li><i class="fas fa-check"></i> Final inspection-ready deep clean</li>
                    </ul>
                </div>
            </div>

            <!-- Floor Care -->
            <div class="service-detail" id="floor-care">
                <div class="service-detail__icon-col">
                    <div class="service-detail__icon">
                        <i class="fas fa-broom"></i>
                    </div>
                </div>
                <div class="service-detail__content">
                    <h3>Floor Care &amp; Maintenance</h3>
                    <p>Your floors make a first impression. We provide comprehensive floor care for all commercial surfaces — from VCT and hardwood to carpet and epoxy. Our treatments extend floor life and keep them looking their best.</p>
                    <ul class="service-detail__list">
                        <li><i class="fas fa-check"></i> Strip, wax, and buff hard floors</li>
                        <li><i class="fas fa-check"></i> Commercial carpet cleaning and extraction</li>
                        <li><i class="fas fa-check"></i> Tile and grout deep cleaning</li>
                        <li><i class="fas fa-check"></i> Concrete floor sealing and polishing</li>
                        <li><i class="fas fa-check"></i> Anti-slip treatment application</li>
                        <li><i class="fas fa-check"></i> Scheduled maintenance programs</li>
                    </ul>
                </div>
            </div>

            <!-- Window Cleaning -->
            <div class="service-detail" id="window-cleaning">
                <div class="service-detail__icon-col">
                    <div class="service-detail__icon">
                        <i class="fas fa-droplet"></i>
                    </div>
                </div>
                <div class="service-detail__content">
                    <h3>Window Cleaning</h3>
                    <p>Crystal-clear windows enhance your building's appearance and let in natural light. Our professional window cleaning services cover both interior and exterior glass surfaces for commercial properties of all sizes.</p>
                    <ul class="service-detail__list">
                        <li><i class="fas fa-check"></i> Interior and exterior window cleaning</li>
                        <li><i class="fas fa-check"></i> High-rise window cleaning (certified)</li>
                        <li><i class="fas fa-check"></i> Storefront glass cleaning</li>
                        <li><i class="fas fa-check"></i> Frame and sill detailing</li>
                        <li><i class="fas fa-check"></i> Screen cleaning and replacement</li>
                        <li><i class="fas fa-check"></i> Scheduled quarterly or monthly service</li>
                    </ul>
                </div>
            </div>

        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="cta-section__overlay"></div>
        <div class="container">
            <div class="cta-section__content">
                <h2>Need a Custom Cleaning Solution?</h2>
                <p>Every facility is unique. Contact us today and we'll create a tailored cleaning plan that meets your specific needs and budget.</p>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary btn-lg">Request a Free Quote</a>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
