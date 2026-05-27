<?php
/**
 * Front Page Template
 *
 * @package RS_Cleaning
 */

get_header(); ?>

<main class="site-main">

    <!-- ===== HERO SECTION ===== -->
    <section class="hero">
        <div class="hero__overlay"></div>
        <div class="container">
            <div class="hero__content">
                <span class="hero__label">Professional Commercial Cleaning</span>
                <h1>Commercial Cleaning<br><span class="text-accent">Excellence</span></h1>
                <p>Trusted by businesses across the region, FRS Cleaning delivers spotless results with professional-grade equipment, trained staff, and customized cleaning plans tailored to your facility.</p>
                <div class="hero__buttons">
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary btn-lg">Get a Free Quote</a>
                    <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn btn-outline-white btn-lg">Our Services</a>
                </div>
                <div class="hero__trust">
                    <div class="hero__trust-item">
                        <i class="fas fa-shield-halved"></i>
                        <span>Fully Insured</span>
                    </div>
                    <div class="hero__trust-item">
                        <i class="fas fa-award"></i>
                        <span>Licensed &amp; Bonded</span>
                    </div>
                    <div class="hero__trust-item">
                        <i class="fas fa-leaf"></i>
                        <span>Eco-Friendly</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SERVICES SECTION ===== -->
    <section class="services section-padding" id="services">
        <div class="container">
            <div class="section-header">
                <span class="section-label">What We Do</span>
                <h2>Our Commercial Cleaning Services</h2>
                <p>From daily office maintenance to specialized industrial cleaning, we provide comprehensive solutions for every commercial environment.</p>
            </div>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-card__icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3>Office Cleaning</h3>
                    <p>Daily, weekly, or custom schedules for offices of all sizes. Workstations, common areas, restrooms, and break rooms maintained to the highest standards.</p>
                    <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="service-card__link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-card__icon">
                        <i class="fas fa-industry"></i>
                    </div>
                    <h3>Industrial Cleaning</h3>
                    <p>Heavy-duty cleaning for warehouses, manufacturing plants, and industrial facilities. Equipment, floors, and high-traffic areas cleaned to compliance standards.</p>
                    <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="service-card__link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-card__icon">
                        <i class="fas fa-hospital"></i>
                    </div>
                    <h3>Medical Facility Cleaning</h3>
                    <p>OSHA-compliant cleaning and sanitization for clinics, dental offices, and healthcare facilities. Strict protocols for patient safety and infection control.</p>
                    <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="service-card__link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-card__icon">
                        <i class="fas fa-hard-hat"></i>
                    </div>
                    <h3>Post-Construction Cleanup</h3>
                    <p>Thorough removal of construction debris, dust, and residue. We prepare your newly built or renovated space for immediate occupancy.</p>
                    <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="service-card__link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-card__icon">
                        <i class="fas fa-broom"></i>
                    </div>
                    <h3>Floor Care &amp; Maintenance</h3>
                    <p>Professional stripping, waxing, buffing, and carpet care. We restore and maintain all types of commercial flooring to like-new condition.</p>
                    <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="service-card__link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="service-card">
                    <div class="service-card__icon">
                        <i class="fas fa-droplet"></i>
                    </div>
                    <h3>Window Cleaning</h3>
                    <p>Interior and exterior window cleaning for commercial buildings. Crystal-clear results using professional equipment and streak-free techniques.</p>
                    <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="service-card__link">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== WHY CHOOSE US ===== -->
    <section class="why-us section-padding bg-light">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Why FRS Cleaning</span>
                <h2>The FRS Cleaning Difference</h2>
                <p>We go beyond cleaning — we deliver peace of mind with every service.</p>
            </div>
            <div class="why-us-grid">
                <div class="why-us-card">
                    <div class="why-us-card__icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3>Trained &amp; Vetted Staff</h3>
                    <p>Every team member is background-checked, professionally trained, and held to the highest standards of quality and conduct.</p>
                </div>
                <div class="why-us-card">
                    <div class="why-us-card__icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Eco-Friendly Products</h3>
                    <p>We use environmentally responsible, non-toxic cleaning products that are safe for your employees, clients, and the planet.</p>
                </div>
                <div class="why-us-card">
                    <div class="why-us-card__icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>24/7 Availability</h3>
                    <p>Flexible scheduling including nights, weekends, and holidays. We work around your business hours so you never miss a beat.</p>
                </div>
                <div class="why-us-card">
                    <div class="why-us-card__icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3>Custom Cleaning Plans</h3>
                    <p>No two facilities are the same. We create tailored cleaning programs based on your space, industry requirements, and budget.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== STATS BAR ===== -->
    <section class="stats-bar">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number" data-count="500">500+</span>
                    <span class="stat-label">Clients Served</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-count="15">15+</span>
                    <span class="stat-label">Years Experience</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-count="50">50+</span>
                    <span class="stat-label">Team Members</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-count="99">99%</span>
                    <span class="stat-label">Client Satisfaction</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== TESTIMONIALS ===== -->
    <section class="testimonials section-padding">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Testimonials</span>
                <h2>What Our Clients Say</h2>
                <p>Don't just take our word for it — hear from businesses that trust FRS Cleaning.</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-card__stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <blockquote>
                        &ldquo;FRS Cleaning transformed our office space. Their attention to detail is remarkable, and the staff is always professional and courteous. Highly recommend for any commercial facility.&rdquo;
                    </blockquote>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div>
                            <strong>James Mitchell</strong>
                            <span>Facility Manager, TechCorp Inc.</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-card__stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <blockquote>
                        &ldquo;We've used several cleaning companies before, but FRS Cleaning is in a league of their own. Consistent quality, reliable scheduling, and their green cleaning approach aligns perfectly with our values.&rdquo;
                    </blockquote>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div>
                            <strong>Sarah Chen</strong>
                            <span>Operations Director, GreenLeaf Partners</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-card__stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <blockquote>
                        &ldquo;After our building renovation, FRS Cleaning handled the post-construction cleanup flawlessly. They were thorough, efficient, and the space was move-in ready ahead of schedule.&rdquo;
                    </blockquote>
                    <div class="testimonial-card__author">
                        <div class="testimonial-card__avatar">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div>
                            <strong>Michael Torres</strong>
                            <span>Property Manager, Metro Realty Group</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== INDUSTRIES ===== -->
    <section class="industries section-padding-sm bg-light">
        <div class="container">
            <div class="section-header">
                <span class="section-label">Industries We Serve</span>
                <h2>Trusted Across Industries</h2>
            </div>
            <div class="industries-grid">
                <div class="industry-item">
                    <i class="fas fa-building-columns"></i>
                    <span>Corporate Offices</span>
                </div>
                <div class="industry-item">
                    <i class="fas fa-hospital"></i>
                    <span>Healthcare</span>
                </div>
                <div class="industry-item">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Education</span>
                </div>
                <div class="industry-item">
                    <i class="fas fa-cart-shopping"></i>
                    <span>Retail</span>
                </div>
                <div class="industry-item">
                    <i class="fas fa-warehouse"></i>
                    <span>Warehouses</span>
                </div>
                <div class="industry-item">
                    <i class="fas fa-utensils"></i>
                    <span>Restaurants</span>
                </div>
                <div class="industry-item">
                    <i class="fas fa-hotel"></i>
                    <span>Hospitality</span>
                </div>
                <div class="industry-item">
                    <i class="fas fa-gavel"></i>
                    <span>Government</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== BOTTOM CTA ===== -->
    <section class="cta-section">
        <div class="cta-section__overlay"></div>
        <div class="container">
            <div class="cta-section__content">
                <h2>Ready for a Cleaner Workspace?</h2>
                <p>Get a free, no-obligation quote for your commercial cleaning needs. Our team is ready to create a custom plan that fits your facility and budget.</p>
                <div class="cta-section__buttons">
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary btn-lg">Request a Free Quote</a>
                    <a href="tel:+15551234567" class="btn btn-outline-white btn-lg"><i class="fas fa-phone-alt"></i> Call (555) 123-4567</a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
