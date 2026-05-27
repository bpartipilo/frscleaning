<!-- Footer -->
<footer class="site-footer">
    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">
                <!-- Company Info -->
                <div class="footer-col">
                    <div class="footer-logo">
                        <span class="logo-icon"><i class="fas fa-spray-can-sparkles"></i></span>
                        <span class="logo-text">
                            <span class="logo-name">FRS Cleaning</span>
                            <span class="logo-tagline">Commercial Cleaning Services</span>
                        </span>
                    </div>
                    <p>A proudly family owned and operated commercial cleaning company. Delivering professional solutions with integrity, reliability, and attention to detail since 2010.</p>
                    <div class="footer-social">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Google"><i class="fab fa-google"></i></a>
                    </div>
                </div>

                <!-- Our Services -->
                <div class="footer-col">
                    <h4>Our Services</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Office Cleaning</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Industrial Cleaning</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Medical Facility Cleaning</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Post-Construction Cleanup</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Floor Care &amp; Maintenance</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Window Cleaning</a></li>
                    </ul>
                </div>

                <!-- Quick Links -->
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About Us</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>123 Business Ave, Suite 100<br>Your City, ST 12345</span>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <span><a href="tel:+15551234567">(555) 123-4567</a></span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span><a href="mailto:info@frscleaning.com">info@frscleaning.com</a></span>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <span>Mon - Fri: 6:00 AM - 10:00 PM<br>Sat: 8:00 AM - 6:00 PM</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom__inner">
                <p>&copy; <?php echo date( 'Y' ); ?> FRS Cleaning. All Rights Reserved.</p>
                <p>Professional Commercial Cleaning Services</p>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<button class="back-to-top" id="back-to-top" aria-label="Back to top">
    <i class="fas fa-chevron-up"></i>
</button>

<?php wp_footer(); ?>
</body>
</html>
