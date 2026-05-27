/**
 * RS Cleaning - Main JavaScript
 */
(function () {
    'use strict';

    // ========================================
    // Mobile Navigation
    // ========================================
    const mobileToggle = document.getElementById('mobile-toggle');
    const mainNav = document.getElementById('main-nav');
    let overlay = null;

    if (mobileToggle && mainNav) {
        // Create overlay element
        overlay = document.createElement('div');
        overlay.className = 'nav-overlay';
        document.body.appendChild(overlay);

        mobileToggle.addEventListener('click', function () {
            this.classList.toggle('active');
            mainNav.classList.toggle('open');
            overlay.classList.toggle('active');
            document.body.style.overflow = mainNav.classList.contains('open') ? 'hidden' : '';
        });

        overlay.addEventListener('click', function () {
            mobileToggle.classList.remove('active');
            mainNav.classList.remove('open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        });

        // Close mobile menu on link click
        const navLinks = mainNav.querySelectorAll('a');
        navLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                mobileToggle.classList.remove('active');
                mainNav.classList.remove('open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    }

    // ========================================
    // Sticky Header Scroll Effect
    // ========================================
    const header = document.getElementById('site-header');
    if (header) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    // ========================================
    // Back to Top Button
    // ========================================
    const backToTop = document.getElementById('back-to-top');
    if (backToTop) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 400) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });

        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ========================================
    // Scroll Animations (Intersection Observer)
    // ========================================
    const animateElements = document.querySelectorAll(
        '.service-card, .why-us-card, .testimonial-card, .industry-item, ' +
        '.value-card, .cert-item, .stat-item, .service-detail'
    );

    if (animateElements.length > 0 && 'IntersectionObserver' in window) {
        // Add initial hidden state
        animateElements.forEach(function (el) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        });

        const observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        // Stagger animation based on element index within its parent
                        const siblings = entry.target.parentElement.children;
                        const index = Array.prototype.indexOf.call(siblings, entry.target);
                        const delay = index * 100;

                        setTimeout(function () {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }, delay);

                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.15, rootMargin: '0px 0px -50px 0px' }
        );

        animateElements.forEach(function (el) {
            observer.observe(el);
        });
    }

    // ========================================
    // Contact Form Handler (front-end only)
    // ========================================
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();

            // Basic validation visual feedback
            const requiredFields = contactForm.querySelectorAll('[required]');
            let valid = true;

            requiredFields.forEach(function (field) {
                if (!field.value.trim()) {
                    field.style.borderColor = '#e53e3e';
                    valid = false;
                } else {
                    field.style.borderColor = '';
                }
            });

            if (valid) {
                // Show success message
                const btn = contactForm.querySelector('button[type="submit"]');
                const originalText = btn.textContent;
                btn.textContent = 'Message Sent!';
                btn.style.background = '#38a169';
                btn.style.borderColor = '#38a169';
                btn.disabled = true;

                setTimeout(function () {
                    btn.textContent = originalText;
                    btn.style.background = '';
                    btn.style.borderColor = '';
                    btn.disabled = false;
                    contactForm.reset();
                }, 3000);
            }
        });

        // Clear error state on input
        const formInputs = contactForm.querySelectorAll('input, textarea, select');
        formInputs.forEach(function (input) {
            input.addEventListener('input', function () {
                this.style.borderColor = '';
            });
        });
    }
})();
