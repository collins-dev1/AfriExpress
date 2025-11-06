<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - GlobalFood Market</title>
    <link rel="stylesheet" href="{{asset('AfriExpress/css/terms.css')}}">
    <link rel="stylesheet" href="{{asset('AfriExpress/css/style.css')}}">
    <link rel="icon" href="{{ asset('AfriExpress/img/afrilogo.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-content">
            <div class="loader-logo">
                <img src="{{asset('AfriExpress/img/afrilogo.png')}}" alt="">
            </div>
            <div class="loader-text">Terms and Conditions...</div>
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
            <button class="mobile-menu-btn" onclick="toggleMenu()">☰</button>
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
                <li class="cart-icon" onclick="window.location.href='{{ route('cart') }}'">
                    <i class="ri-shopping-cart-2-fill"></i>
                    <span class="cart-count" id="cartCount">0</span>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Page Hero -->
    <section class="page-hero">
        <h1>Terms & Conditions</h1>
        <p>Please read these terms carefully before using our services</p>
    </section>

    <!-- Content Section -->
    <section class="content-section">
        <div class="content-card">
            <h2>1. Introduction</h2>
            <p>Welcome to AfriExpress Market. These Terms and Conditions ("Terms") govern your use of our website and services. By accessing or using AfriExpress Market, you agree to be bound by these Terms. If you do not agree with any part of these Terms, please do not use our services.</p>

            <h3>1.1 Who We Are</h3>
            <p>AfriExpress Market is an online food marketplace connecting customers with fresh, quality food products from around the world. We are committed to providing exceptional service and ensuring customer satisfaction.</p>
        </div>

        <div class="content-card">
            <h2>2. Use of Our Services</h2>

            <h3>2.1 Eligibility</h3>
            <p>You must be at least 18 years old to use our services. By using AfriExpress Market, you represent and warrant that you meet this age requirement.</p>

            <h3>2.2 Account Registration</h3>
            <p>To place orders, you must create an account. You agree to:</p>
            <ul>
                <li>Provide accurate, current, and complete information</li>
                <li>Maintain and promptly update your account information</li>
                <li>Keep your password secure and confidential</li>
                <li>Notify us immediately of any unauthorized use of your account</li>
                <li>Accept responsibility for all activities under your account</li>
            </ul>

            <h3>2.3 Prohibited Activities</h3>
            <p>You agree NOT to:</p>
            <ul>
                <li>Use our services for any illegal purpose</li>
                <li>Impersonate any person or entity</li>
                <li>Interfere with or disrupt our services</li>
                <li>Attempt to gain unauthorized access to our systems</li>
                <li>Harvest or collect information about other users</li>
                <li>Upload viruses or malicious code</li>
            </ul>
        </div>

        <div class="content-card">
            <h2>3. Orders and Payments</h2>

            <h3>3.1 Product Information</h3>
            <p>We strive to display accurate product information, including descriptions, prices, and availability. However, we do not warrant that product descriptions or other content is error-free, complete, or current.</p>

            <h3>3.2 Pricing</h3>
            <ul>
                <li>All prices are displayed in USD unless otherwise stated</li>
                <li>Prices are subject to change without notice</li>
                <li>We reserve the right to correct pricing errors</li>
                <li>Additional fees (shipping, taxes) will be clearly displayed at checkout</li>
            </ul>

            <h3>3.3 Payment</h3>
            <p>We accept the following payment methods:</p>
            <ul>
                <li>Credit/Debit Cards (Visa, Mastercard, American Express)</li>
                <li>PayPal</li>
                <li>Bank Transfer</li>
                <li>Cash on Delivery (where available)</li>
            </ul>

            <div class="highlight-box">
                <strong>Important:</strong> By placing an order, you authorize us to charge your selected payment method for the total amount, including all applicable fees and taxes.
            </div>

            <h3>3.4 Order Confirmation</h3>
            <p>After placing an order, you will receive an email confirmation. This confirmation does not constitute our acceptance of your order. We reserve the right to refuse or cancel any order for any reason.</p>
        </div>

        <div class="content-card">
            <h2>4. Shipping and Delivery</h2>

            <h3>4.1 Shipping Policy</h3>
            <ul>
                <li>We ship to 150+ countries worldwide</li>
                <li>Delivery times vary based on location (1-10 business days)</li>
                <li>Shipping costs are calculated at checkout</li>
                <li>Free shipping on orders over $50 (standard delivery)</li>
            </ul>

            <h3>4.2 Delivery</h3>
            <p>You are responsible for providing accurate delivery information. We are not liable for delays caused by incorrect addresses or unavailability at the delivery location.</p>

            <h3>4.3 Risk of Loss</h3>
            <p>Risk of loss and title for products pass to you upon delivery to the carrier.</p>
        </div>

        <div class="content-card">
            <h2>5. Returns and Refunds</h2>

            <h3>5.1 Return Policy</h3>
            <p>We offer a 100% satisfaction guarantee. If you're not satisfied with your order:</p>
            <ul>
                <li>Contact us within 24 hours of delivery</li>
                <li>Provide photos of any damaged or unsatisfactory products</li>
                <li>We will offer a full refund or replacement</li>
            </ul>

            <h3>5.2 Non-Returnable Items</h3>
            <p>Due to health and safety regulations, perishable food items cannot be returned unless damaged or defective.</p>

            <h3>5.3 Refund Process</h3>
            <ul>
                <li>Approved refunds are processed within 5-10 business days</li>
                <li>Refunds are issued to the original payment method</li>
                <li>Shipping costs are non-refundable except in cases of our error</li>
            </ul>
        </div>

        <div class="content-card">
            <h2>6. Intellectual Property</h2>
            <p>All content on AfriExpress Market, including text, graphics, logos, images, and software, is the property of AfriExpress Market or its content suppliers and is protected by intellectual property laws.</p>

            <p>You may not:</p>
            <ul>
                <li>Reproduce, distribute, or modify any content without permission</li>
                <li>Use our trademarks or branding without authorization</li>
                <li>Remove copyright or proprietary notices</li>
            </ul>
        </div>

        <div class="content-card">
            <h2>7. Limitation of Liability</h2>
            <p>To the maximum extent permitted by law:</p>
            <ul>
                <li>AfriExpress Market is not liable for any indirect, incidental, or consequential damages</li>
                <li>Our total liability shall not exceed the amount you paid for the product</li>
                <li>We are not responsible for delays or failures due to circumstances beyond our control</li>
            </ul>
        </div>

        <div class="content-card">
            <h2>8. Privacy and Data Protection</h2>
            <p>Your privacy is important to us. Please review our <a href="{{route('policy')}}" style="color: var(--primary);">Privacy Policy</a> to understand how we collect, use, and protect your personal information.</p>
        </div>

        <div class="content-card">
            <h2>9. Modifications to Terms</h2>
            <p>We reserve the right to modify these Terms at any time. Changes will be effective immediately upon posting. Your continued use of our services after changes constitutes acceptance of the modified Terms.</p>
        </div>

        <div class="content-card">
            <h2>10. Governing Law</h2>
            <p>These Terms are governed by and construed in accordance with the laws of [Your Jurisdiction]. Any disputes shall be resolved in the courts of [Your Jurisdiction].</p>
        </div>

        <div class="content-card">
            <h2>11. Contact Us</h2>
            <p>If you have any questions about these Terms, please contact us:</p>
            <ul>
                <li>📧 Email: legal@globalfood.com</li>
                <li>📱 Phone: +1 (234) 567-8900</li>
                <li>📍 Address: 123 Food Street, Global City</li>
            </ul>
        </div>

        <p class="last-updated">Last Updated: January 2025</p>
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

    <script>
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
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            document.getElementById('cartCount').textContent = count;
        }

        // Toggle Mobile Menu
        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('active');
        }

        // Toggle Mobile Dropdown
        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    this.parentElement.classList.toggle('active');
                }
            });
        });

        // Initialize
        window.addEventListener('DOMContentLoaded', () => {
            createParticles();
            updateCartCount();
        });

        // Preloader
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('preloader').classList.add('hidden');
                document.body.style.overflow = 'auto';
            }, 2000);
        });
    </script>
</body>
</html>
