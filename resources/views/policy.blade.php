<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - AfriExpress Market</title>
    <link rel="stylesheet" href="{{ asset('AfriExpress/css/policy.css') }}">
    <link rel="stylesheet" href="{{ asset('AfriExpress/css/style.css') }}">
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
            <div class="loader-text">Loading Privacy Policy...</div>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
        </div>
    </div>
    <div class="particle-container" id="particles"></div>

    <header id="header">
        <nav>
            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('AfriExpress/img/afrilogo.png') }}" alt="">
            </a>
            <button class="mobile-menu-btn" onclick="toggleMenu()">☰</button>
            <ul class="nav-links" id="navLinks">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ route('shop') }}">Shop</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                @auth
                    <li class="dropdown">
                        <a href="" class="dropdown-toggle">
                            Hello {{ auth()->user()->name }} <span class="dropdown-arrow">▼</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="terms.html">Profile</a></li>
                            <li><a href="privacy.html">Setting</a></li>

                            <li>
                                <a href="{{ route('logout') }}"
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

    <section class="page-hero">
        <h1>Privacy Policy</h1>
        <p>Your privacy is important to us</p>
    </section>

    <section class="content-section">
        <div class="content-card">
            <h2>1. Introduction</h2>
            <p>AfriExpress Market ("we," "us," or "our") is committed to protecting your privacy. This Privacy Policy
                explains how we collect, use, disclose, and safeguard your personal information when you use our website
                and services.</p>

            <div class="highlight-box">
                <strong>Key Point:</strong> By using AfriExpress Market, you consent to the data practices described in
                this policy.
            </div>
        </div>

        <div class="content-card">
            <h2>2. Information We Collect</h2>

            <h3>2.1 Personal Information You Provide</h3>
            <p>We collect information that you voluntarily provide to us:</p>
            <ul>
                <li><strong>Account Information:</strong> Name, email address, phone number, password</li>
                <li><strong>Shipping Information:</strong> Delivery address, city, state, postal code, country</li>
                <li><strong>Payment Information:</strong> Credit card details, billing address (processed securely
                    through payment providers)</li>
                <li><strong>Order Information:</strong> Purchase history, product preferences</li>
                <li><strong>Communication:</strong> Messages, reviews, feedback you send us</li>
            </ul>

            <h3>2.2 Information Automatically Collected</h3>
            <p>When you visit our website, we automatically collect:</p>
            <ul>
                <li><strong>Device Information:</strong> IP address, browser type, operating system</li>
                <li><strong>Usage Data:</strong> Pages viewed, time spent, clickstream data</li>
                <li><strong>Location Data:</strong> General geographic location based on IP address</li>
                <li><strong>Cookies:</strong> Small data files stored on your device (see Cookie Policy below)</li>
            </ul>

            <h3>2.3 Information from Third Parties</h3>
            <ul>
                <li>Social media platforms (if you log in via social media)</li>
                <li>Payment processors</li>
                <li>Analytics providers</li>
            </ul>
        </div>

        <div class="content-card">
            <h2>3. How We Use Your Information</h2>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Purpose</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Order Processing</td>
                        <td>To process and fulfill your orders, send confirmations, and track deliveries</td>
                    </tr>
                    <tr>
                        <td>Account Management</td>
                        <td>To create and manage your account, provide customer support</td>
                    </tr>
                    <tr>
                        <td>Communication</td>
                        <td>To send order updates, promotional offers, newsletters (with your consent)</td>
                    </tr>
                    <tr>
                        <td>Improvement</td>
                        <td>To improve our website, products, and services based on your feedback</td>
                    </tr>
                    <tr>
                        <td>Security</td>
                        <td>To protect against fraud, unauthorized access, and other security issues</td>
                    </tr>
                    <tr>
                        <td>Legal Compliance</td>
                        <td>To comply with legal obligations and enforce our terms</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="content-card">
            <h2>4. How We Share Your Information</h2>

            <p>We do NOT sell your personal information. We may share your information with:</p>

            <h3>4.1 Service Providers</h3>
            <ul>
                <li><strong>Payment Processors:</strong> To process transactions securely</li>
                <li><strong>Shipping Companies:</strong> To deliver your orders</li>
                <li><strong>Cloud Hosting:</strong> To store data securely</li>
                <li><strong>Email Services:</strong> To send communications</li>
                <li><strong>Analytics Tools:</strong> To understand website usage</li>
            </ul>

            <h3>4.2 Legal Requirements</h3>
            <p>We may disclose information if required by law, court order, or to protect our rights and safety.</p>

            <h3>4.3 Business Transfers</h3>
            <p>If we merge with or are acquired by another company, your information may be transferred.</p>
        </div>

        <div class="content-card">
            <h2>5. Cookies and Tracking Technologies</h2>

            <h3>5.1 What Are Cookies?</h3>
            <p>Cookies are small text files stored on your device when you visit our website.</p>

            <h3>5.2 Types of Cookies We Use</h3>
            <ul>
                <li><strong>Essential Cookies:</strong> Required for website functionality (shopping cart, login)</li>
                <li><strong>Analytics Cookies:</strong> Help us understand how visitors use our site</li>
                <li><strong>Marketing Cookies:</strong> Used to show relevant ads</li>
                <li><strong>Preference Cookies:</strong> Remember your settings and preferences</li>
            </ul>

            <h3>5.3 Managing Cookies</h3>
            <p>You can control cookies through your browser settings. Note that disabling cookies may affect website
                functionality.</p>
        </div>

        <div class="content-card">
            <h2>6. Data Security</h2>

            <p>We implement appropriate technical and organizational measures to protect your data:</p>
            <ul>
                <li>SSL/TLS encryption for data transmission</li>
                <li>Secure servers with firewall protection</li>
                <li>Regular security audits and updates</li>
                <li>Access controls and authentication</li>
                <li>Password hashing and encryption</li>
            </ul>

            <div class="highlight-box">
                <strong>Important:</strong> No method of transmission over the internet is 100% secure. While we strive
                to protect your information, we cannot guarantee absolute security.
            </div>
        </div>

        <div class="content-card">
            <h2>7. Your Privacy Rights</h2>

            <h3>7.1 Access and Correction</h3>
            <p>You have the right to access and update your personal information through your account settings.</p>

            <h3>7.2 Data Portability</h3>
            <p>You can request a copy of your data in a commonly used format.</p>

            <h3>7.3 Deletion</h3>
            <p>You can request deletion of your account and personal data (subject to legal retention requirements).</p>

            <h3>7.4 Marketing Opt-Out</h3>
            <p>You can unsubscribe from marketing emails using the link in any email or through your account settings.
            </p>

            <h3>7.5 Do Not Track</h3>
            <p>We honor Do Not Track signals from your browser.</p>

            <h3>7.6 How to Exercise Your Rights</h3>
            <p>Contact us at <a href="mailto:privacy@globalfood.com"
                    style="color: var(--primary);">privacy@globalfood.com</a> to exercise any of these rights.</p>
        </div>

        <div class="content-card">
            <h2>8. Data Retention</h2>

            <p>We retain your personal information for as long as necessary to:</p>
            <ul>
                <li>Provide our services</li>
                <li>Comply with legal obligations</li>
                <li>Resolve disputes</li>
                <li>Enforce our agreements</li>
            </ul>

            <p>Typical retention periods:</p>
            <ul>
                <li><strong>Account Information:</strong> Until you delete your account</li>
                <li><strong>Order History:</strong> 7 years (for tax and legal purposes)</li>
                <li><strong>Marketing Data:</strong> Until you opt-out or 3 years of inactivity</li>
                <li><strong>Analytics Data:</strong> 26 months</li>
            </ul>
        </div>

        <div class="content-card">
            <h2>9. Children's Privacy</h2>

            <p>Our services are not intended for children under 18. We do not knowingly collect information from
                children. If you believe we have collected information from a child, please contact us immediately.</p>
        </div>

        <div class="content-card">
            <h2>10. International Data Transfers</h2>

            <p>Your information may be transferred to and stored in countries outside your country of residence. We
                ensure appropriate safeguards are in place to protect your data in accordance with this Privacy Policy.
            </p>
        </div>

        <div class="content-card">
            <h2>11. Third-Party Links</h2>

            <p>Our website may contain links to third-party sites. We are not responsible for the privacy practices of
                these sites. We encourage you to read their privacy policies.</p>
        </div>

        <div class="content-card">
            <h2>12. Changes to This Privacy Policy</h2>

            <p>We may update this Privacy Policy from time to time. We will notify you of significant changes by:</p>
            <ul>
                <li>Posting the new policy on our website</li>
                <li>Updating the "Last Updated" date</li>
                <li>Sending you an email notification (for material changes)</li>
            </ul>
        </div>

        <div class="content-card">
            <h2>13. Contact Us</h2>

            <p>If you have questions or concerns about this Privacy Policy, please contact us:</p>
            <ul>
                <li>📧 <strong>Email:</strong> <a href="mailto:privacy@globalfood.com"
                        style="color: var(--primary);">privacy@globalfood.com</a></li>
                <li>📱 <strong>Phone:</strong> +1 (234) 567-8900</li>
                <li>📍 <strong>Address:</strong> Data Protection Officer, GlobalFood Market, 123 Food Street, Global
                    City</li>
            </ul>

            <div class="highlight-box">
                <strong>Data Protection Officer:</strong> For EU residents, you can contact our Data Protection Officer
                at dpo@globalfood.com
            </div>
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
                    <li><a href="{{ route('policy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}">Terms & Conditions</a></li>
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

        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            document.getElementById('cartCount').textContent = count;
        }

        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('active');
        }

        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    this.parentElement.classList.toggle('active');
                }
            });
        });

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
