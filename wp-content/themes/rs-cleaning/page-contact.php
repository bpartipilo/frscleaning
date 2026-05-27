<?php
/**
 * Template Name: Contact Page
 * Slug: contact
 *
 * @package RS_Cleaning
 */

get_header(); ?>

<main class="site-main">

    <!-- Page Banner -->
    <section class="page-banner">
        <div class="page-banner__overlay"></div>
        <div class="container">
            <h1>Contact Us</h1>
            <div class="page-banner__breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
                <span>/</span>
                <span>Contact</span>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact section-padding">
        <div class="container">
            <div class="contact-grid">

                <!-- Contact Form -->
                <div class="contact-form-wrap">
                    <span class="section-label">Get In Touch</span>
                    <h2>Request a Free Quote</h2>
                    <p>Fill out the form below and a member of our team will get back to you within 24 hours to discuss your cleaning needs.</p>

                    <form class="contact-form" id="contact-form" method="post" action="#">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first-name">First Name <span class="required">*</span></label>
                                <input type="text" id="first-name" name="first_name" required placeholder="John">
                            </div>
                            <div class="form-group">
                                <label for="last-name">Last Name <span class="required">*</span></label>
                                <input type="text" id="last-name" name="last_name" required placeholder="Smith">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email Address <span class="required">*</span></label>
                                <input type="email" id="email" name="email" required placeholder="john@company.com">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" placeholder="(555) 123-4567">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="company">Company Name</label>
                            <input type="text" id="company" name="company" placeholder="Your Company Name">
                        </div>
                        <div class="form-group">
                            <label for="service">Service Interested In</label>
                            <select id="service" name="service">
                                <option value="">Select a Service</option>
                                <option value="office">Office Cleaning</option>
                                <option value="industrial">Industrial Cleaning</option>
                                <option value="medical">Medical Facility Cleaning</option>
                                <option value="post-construction">Post-Construction Cleanup</option>
                                <option value="floor-care">Floor Care &amp; Maintenance</option>
                                <option value="window">Window Cleaning</option>
                                <option value="other">Other / Multiple Services</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Message <span class="required">*</span></label>
                            <textarea id="message" name="message" rows="5" required placeholder="Tell us about your facility, square footage, and any specific cleaning needs..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                    </form>
                </div>

                <!-- Contact Info Sidebar -->
                <div class="contact-info-sidebar">
                    <div class="contact-info-card">
                        <h3>Contact Information</h3>
                        <ul class="contact-info-list">
                            <li>
                                <div class="contact-info-list__icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <strong>Our Office</strong>
                                    <p>123 Business Ave, Suite 100<br>Your City, ST 12345</p>
                                </div>
                            </li>
                            <li>
                                <div class="contact-info-list__icon">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div>
                                    <strong>Phone</strong>
                                    <p><a href="tel:+15551234567">(555) 123-4567</a></p>
                                </div>
                            </li>
                            <li>
                                <div class="contact-info-list__icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <strong>Email</strong>
                                    <p><a href="mailto:info@frscleaning.com">info@frscleaning.com</a></p>
                                </div>
                            </li>
                            <li>
                                <div class="contact-info-list__icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <strong>Business Hours</strong>
                                    <p>Mon - Fri: 6:00 AM - 10:00 PM<br>Sat: 8:00 AM - 6:00 PM<br>Sun: Closed</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="contact-info-card contact-info-card--dark">
                        <h3><i class="fas fa-phone-alt"></i> Prefer to Talk?</h3>
                        <p>Our team is ready to answer your questions and provide a custom quote for your facility.</p>
                        <a href="tel:+15551234567" class="btn btn-primary">Call Us Now</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Map Placeholder -->
    <section class="map-section">
        <div class="map-placeholder">
            <i class="fas fa-map-marked-alt"></i>
            <p>Map integration available — add your Google Maps embed code here.<br>WordPress Admin → Appearance → Customize → Contact Settings</p>
        </div>
    </section>

</main>

<?php get_footer(); ?>
