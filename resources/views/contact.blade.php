<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - GlobalFood Market</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('AfriExpress/css/contact.css')}}">
    <link rel="stylesheet" href="{{asset('AfriExpress/css/style.css')}}">
    <link rel="icon" href="{{asset('AfriExpress/img/afrilogo.png')}}" type="image/png">
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-content">
            <div class="loader-logo">📞</div>
            <div class="loader-text">Get In Touch</div>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
        </div>
    </div>

    <!-- Particle Background -->
    <div class="particle-container" id="particles"></div>

    <!-- Header -->
    <header id="header">
        <nav>
            <a href="{{url('/')}}" class="logo">
                <img src="{{asset('AfriExpress/img/afrilogo.png')}}" alt="">
            </a>
            <button class="mobile-menu-btn" onclick="toggleMenu()">
                ☰
            </button>
            <ul class="nav-links" id="navLinks">
                <li><a href="{{url('/')}}">Home</a></li>
                <li><a href="{{route('shop')}}">Shop</a></li>
                <li><a href="{{route('about')}}">About</a></li>
                <li><a href="{{route('contact')}}">Contact</a></li>
                @auth
                    <li class="dropdown">
                        <a href="" class="dropdown-toggle">
                            Hello {{ auth()->user()->name }} <span class="dropdown-arrow">▼</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="terms.html">Profile</a></li>
                            <li><a href="privacy.html">Setting</a></li>

                            <li>
                                <a href="{{route('logout')}}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                    class="block px-4 py-2 hover:bg-gray-200">
                                    Logout
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                    @csrf
                                </form>
                            </li>

                        </ul>
                    </li>
                @else
                    <!-- When NOT logged in -->
                    <li><a href="{{ route('login') }}">Login</a></li>
                @endauth
                <li class="cart-icon" onclick="window.location.href='{{route('cart')}}'">
                    <i class="ri-shopping-cart-2-fill"></i>
                    <span class="cart-count" id="cartCount">0</span>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Page Hero -->
    <section class="page-hero">
        <h1>Get In Touch</h1>
        <p>We'd love to hear from you! Reach out to us for any questions or inquiries</p>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <!-- Contact Info -->
        <div class="contact-info">
            <div class="info-card">
                <div class="info-content">
                    <div class="info-icon">📍</div>
                    <h3>Visit Us</h3>
                    <p>123 Food Street, Global City</p>
                    <p>Port Harcourt, Rivers State</p>
                    <p>Nigeria</p>
                </div>
            </div>

            <div class="info-card">
                <div class="info-content">
                    <div class="info-icon">📞</div>
                    <h3>Call Us</h3>
                    <p><a href="tel:+12345678900">+1 (234) 567-8900</a></p>
                    <p><a href="tel:+12345678901">+1 (234) 567-8901</a></p>
                    <p>Mon-Fri: 8AM - 8PM</p>
                </div>
            </div>

            <div class="info-card">
                <div class="info-content">
                    <div class="info-icon">📧</div>
                    <h3>Email Us</h3>
                    <p><a href="mailto:info@globalfood.com">info@globalfood.com</a></p>
                    <p><a href="mailto:support@globalfood.com">support@globalfood.com</a></p>
                    <p>24/7 Email Support</p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-form-container">
            <h2>Send Us a Message</h2>
            <p>Fill out the form below and we'll get back to you as soon as possible</p>

            <form id="contactForm" onsubmit="handleSubmit(event)">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number">
                </div>

                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <select id="subject" name="subject" required>
                        <option value="">Select a subject</option>
                        <option value="general">General Inquiry</option>
                        <option value="order">Order Support</option>
                        <option value="product">Product Question</option>
                        <option value="partnership">Partnership</option>
                        <option value="feedback">Feedback</option>
                        <option value="complaint">Complaint</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>
                </div>

                <button type="submit" class="submit-btn">Send Message</button>
            </form>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="map-container">
            <h2 class="section-title">Find Us On The Map</h2>
            <p class="section-subtitle">Visit our headquarters and experience quality first-hand</p>
            <div class="map-frame">
                🗺️
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="faq-container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="section-subtitle">Quick answers to common questions</p>

            <div class="faq-item" onclick="toggleFAQ(this)">
                <div class="faq-question">
                    <span>What are your delivery hours?</span>
                    <span class="faq-icon">▼</span>
                </div>
                <div class="faq-answer">
                    We deliver 7 days a week from 8AM to 8PM. For express delivery, orders placed before 2PM will be delivered the same day. Standard delivery takes 1-3 business days depending on your location.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFAQ(this)">
                <div class="faq-question">
                    <span>Do you deliver internationally?</span>
                    <span class="faq-icon">▼</span>
                </div>
                <div class="faq-answer">
                    Yes! We deliver to over 150 countries worldwide. International shipping times vary by location, typically ranging from 3-10 business days. All international orders include tracking information.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFAQ(this)">
                <div class="faq-question">
                    <span>What is your return policy?</span>
                    <span class="faq-icon">▼</span>
                </div>
                <div class="faq-answer">
                    We offer a 100% satisfaction guarantee. If you're not satisfied with your order, contact us within 24 hours of delivery for a full refund or replacement. For perishable items, please provide photos of the issue.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFAQ(this)">
                <div class="faq-question">
                    <span>How can I track my order?</span>
                    <span class="faq-icon">▼</span>
                </div>
                <div class="faq-answer">
                    Once your order ships, you'll receive a tracking number via email and SMS. You can track your order in real-time through our website or mobile app. For assistance, contact our support team 24/7.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFAQ(this)">
                <div class="faq-question">
                    <span>Are your products organic and certified?</span>
                    <span class="faq-icon">▼</span>
                </div>
                <div class="faq-answer">
                    Yes! All our organic products are certified by recognized organic certification bodies. We work directly with local farmers and conduct regular quality checks to ensure the highest standards.
                </div>
            </div>

            <div class="faq-item" onclick="toggleFAQ(this)">
                <div class="faq-question">
                    <span>What payment methods do you accept?</span>
                    <span class="faq-icon">▼</span>
                </div>
                <div class="faq-answer">
                    We accept all major credit cards (Visa, Mastercard, American Express), debit cards, PayPal, bank transfers, and mobile payment options. All transactions are encrypted and secure.
                </div>
            </div>
        </div>
    </section>

    <!-- Social Media Section -->
    <section class="social-section">
        <h2 class="section-title">Connect With Us</h2>
        <p class="section-subtitle">Follow us on social media for updates, recipes, and special offers</p>

        <div class="social-grid">
            <a href="#" class="social-card">
                <div class="social-card-icon">📘</div>
                <h3>Facebook</h3>
                <p>@GlobalFoodMarket</p>
            </a>

            <a href="#" class="social-card">
                <div class="social-card-icon">📷</div>
                <h3>Instagram</h3>
                <p>@globalfood</p>
            </a>

            <a href="#" class="social-card">
                <div class="social-card-icon">🐦</div>
                <h3>Twitter</h3>
                <p>@GlobalFood</p>
            </a>

            <a href="#" class="social-card">
                <div class="social-card-icon">📺</div>
                <h3>YouTube</h3>
                <p>GlobalFood TV</p>
            </a>

            <a href="#" class="social-card">
                <div class="social-card-icon">💼</div>
                <h3>LinkedIn</h3>
                <p>GlobalFood Market</p>
            </a>

            <a href="#" class="social-card">
                <div class="social-card-icon">📱</div>
                <h3>TikTok</h3>
                <p>@globalfoodtv</p>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>About AfriExpress</h3>
                <p>Your trusted partner for fresh food delivery worldwide. We connect farmers and producers with
                    customers globally, ensuring quality and freshness in every delivery.</p>
                <div class="social-links">
                    <a href="#" class="social-link">📘</a>
                    <a href="#" class="social-link">📷</a>
                    <a href="#" class="social-link">🐦</a>
                    <a href="#" class="social-link">📺</a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="{{ route('shop') }}">Shop</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{route('policy')}}">Privacy Policy</a></li>
                    <li><a href="{{route('terms')}}">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Categories</h3>
                <ul>
                    <li><a href="{{ route('shop') }}?category=fruits">Fruits</a></li>
                    <li><a href="{{ route('shop') }}?category=vegetables">Vegetables</a></li>
                    <li><a href="{{ route('shop') }}?category=dairy">Dairy</a></li>
                    <li><a href="{{ route('shop') }}?category=grains">Grains</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Info</h3>
                <ul>
                    <li>📧 info@globalfood.com</li>
                    <li>📱 +1 (234) 567-8900</li>
                    <li>📍 123 Food Street, Global City</li>
                    <li>🕐 Mon-Fri: 8AM - 8PM</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 AfriExpress Market. All rights reserved. Designed with ❤️ for food lovers</p>
        </div>
    </footer>

    <!-- Scroll to Top -->
    <div class="scroll-top" id="scrollTop" onclick="scrollToTop()">↑</div>

    <script>
        // Initialize cart
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        // Preloader
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('preloader').classList.add('hidden');
                document.body.style.overflow = 'auto';
            }, 2000);
        });

        // Create Particles
        function createParticles() {
            const container = document.getElementById('particles');
            for (let i = 0; i < 30; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 15 + 's';
                particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
                container.appendChild(particle);
            }
        }

        // Update Cart Count
        function updateCartCount() {
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            document.getElementById('cartCount').textContent = count;
        }

        // Handle Form Submit
        function handleSubmit(event) {
            event.preventDefault();

            const formData = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                subject: document.getElementById('subject').value,
                message: document.getElementById('message').value,
                timestamp: new Date().toISOString()
            };

            // Store in localStorage (in real app, send to server)
            let messages = JSON.parse(localStorage.getItem('contactMessages')) || [];
            messages.push(formData);
            localStorage.setItem('contactMessages', JSON.stringify(messages));

            // Show success notification
            showNotification('Thank you! Your message has been sent successfully. We\'ll get back to you soon!');

            // Reset form
            document.getElementById('contactForm').reset();

            // Optional: Send email using a service like EmailJS
            console.log('Form submitted:', formData);
        }

        // Toggle FAQ
        function toggleFAQ(element) {
            // Close all other FAQs
            document.querySelectorAll('.faq-item').forEach(item => {
                if (item !== element) {
                    item.classList.remove('active');
                }
            });

            // Toggle clicked FAQ
            element.classList.toggle('active');
        }

        // Show Notification
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 30px;
                background: linear-gradient(135deg, #6366f1, #ec4899);
                color: white;
                padding: 1.5rem 2rem;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
                z-index: 10000;
                animation: slideInRight 0.5s ease;
                max-width: 400px;
            `;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.5s ease';
                setTimeout(() => notification.remove(), 500);
            }, 5000);
        }

        // Scroll Effects
        window.addEventListener('scroll', () => {
            const header = document.getElementById('header');
            const scrollTop = document.getElementById('scrollTop');

            if (window.scrollY > 100) {
                header.classList.add('scrolled');
                scrollTop.classList.add('visible');
            } else {
                header.classList.remove('scrolled');
                scrollTop.classList.remove('visible');
            }
        });

        // Scroll to Top
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Toggle Mobile Menu
        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('active');
        }

        // Intersection Observer for Animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe sections for scroll animations
        document.querySelectorAll('.contact-section, .map-section, .faq-section, .social-section').forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(section);
        });

        // Animate info cards
        document.querySelectorAll('.info-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            card.style.transitionDelay = `${index * 0.1}s`;
            observer.observe(card);
        });

        // Animate FAQ items
        document.querySelectorAll('.faq-item').forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(30px)';
            item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            item.style.transitionDelay = `${index * 0.1}s`;
            observer.observe(item);
        });

        // Animate social cards
        document.querySelectorAll('.social-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            card.style.transitionDelay = `${index * 0.1}s`;
            observer.observe(card);
        });

        // Form validation enhancement
        const form = document.getElementById('contactForm');
        const inputs = form.querySelectorAll('input, textarea, select');

        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value) {
                    this.style.borderColor = '#ff4757';
                } else {
                    this.style.borderColor = 'rgba(255, 255, 255, 0.2)';
                }
            });

            input.addEventListener('input', function() {
                if (this.value) {
                    this.style.borderColor = 'var(--primary)';
                }
            });
        });

        // Initialize
        window.addEventListener('DOMContentLoaded', () => {
            createParticles();
            updateCartCount();
        });

        // Add CSS animations for notifications
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInRight {
                from {
                    opacity: 0;
                    transform: translateX(100px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }

            @keyframes slideOutRight {
                from {
                    opacity: 1;
                    transform: translateX(0);
                }
                to {
                    opacity: 0;
                    transform: translateX(100px);
                }
            }
        `;
        document.head.appendChild(style);
    </script>
    <script src="{{asset('AfriExpress/js/dropdown.js')}}"></script>
</body>
</html>
