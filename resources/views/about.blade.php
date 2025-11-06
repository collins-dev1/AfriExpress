<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - AfriExpress Market</title>
    <link rel="stylesheet" href="{{asset('AfriExpress/css/about.css')}}">
    <link rel="stylesheet" href="{{asset('AfriExpress/css/style.css')}}">
    <!-- <link rel="stylesheet" href="css/bootstrap.min.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="icon" href="{{asset('AfriExpress/img/afrilogo.png')}}" type="image/png">
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-content">
            <div class="loader-logo">
                <img src="{{asset('AfriExpress/img/afrilogo.png')}}" alt="">
            </div>
            <div class="loader-text">AFRIEXPRESS</div>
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
<!-- <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel"
        style="height: 100%;">
        <div class="offcanvas-header">
            <a href="index.html" class="logo">
                <span class="logo-icon">🌍</span>
                GlobalFood
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="offcanvas-body">
            <ul class="nav-linking">
                <li><a href="index.html">Home</a></li>
                <li><a href="shop.html">Shop</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li class="cart-icon" onclick="window.location.href='cart.html'">
                    <i class="ri-shopping-cart-2-fill"></i>
                    <span class="cart-count" id="cartCount">0</span>
                </li>
            </ul>
        </div>
    </div> -->
    <!-- Page Hero -->
    <section class="page-hero">
        <h1>About AfriExpress Market</h1>
        <p>Connecting the world through fresh, quality food since 2015</p>
    </section>

    <!-- Our Story -->
    <section class="story-section">
        <div class="story-content">
            <h2>Our Story</h2>
            <p>AfriExpress Market was founded with a simple yet powerful vision: to make fresh, quality food accessible to everyone, everywhere. What started as a small local farmers market has grown into a global marketplace connecting producers and consumers across 150+ countries.</p>
            <p>We believe that everyone deserves access to nutritious, sustainably-sourced food. Our platform bridges the gap between local farmers, artisan producers, and food lovers worldwide, creating a community built on trust, quality, and shared values.</p>
            <p>Today, we're proud to serve millions of customers globally, working with thousands of verified suppliers to deliver the freshest products right to your doorstep.</p>
        </div>
        <div class="story-image">
            <img src="{{asset('AfriExpress/img/afrilogo.png')}}" alt="" width="250px" height="250px">
        </div>
    </section>

    <!-- Mission Vision Values -->
    <section class="mvv-section">
        <div class="mvv-container">
            <h2 class="section-title">Our Principles</h2>
            <p class="section-subtitle">The values that guide everything we do</p>
            <div class="mvv-grid">
                <div class="mvv-card">
                    <div class="mvv-icon">🎯</div>
                    <h3>Our Mission</h3>
                    <p>To revolutionize the global food supply chain by connecting local producers with consumers worldwide, ensuring fresh, sustainable, and affordable food for all. We're committed to supporting local farmers while delivering exceptional quality to every customer.</p>
                </div>
                <div class="mvv-card">
                    <div class="mvv-icon">👁️</div>
                    <h3>Our Vision</h3>
                    <p>To become the world's most trusted food marketplace, where quality meets convenience, and where every purchase supports sustainable farming practices and fair trade. We envision a future where fresh, healthy food is accessible to everyone.</p>
                </div>
                <div class="mvv-card">
                    <div class="mvv-icon">💎</div>
                    <h3>Our Values</h3>
                    <p>Quality, transparency, sustainability, and customer satisfaction are at the heart of everything we do. We believe in building long-term relationships based on trust, supporting local communities, and minimizing our environmental footprint.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats">
        <div class="stat-card">
            <div class="stat-number" data-target="50000">0</div>
            <div class="stat-label">Happy Customers</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" data-target="2500">0</div>
            <div class="stat-label">Products Available</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" data-target="150">0</div>
            <div class="stat-label">Countries Served</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" data-target="1000">0</div>
            <div class="stat-label">Partner Farmers</div>
        </div>
    </section>

    <!-- Timeline -->
    <section class="timeline-section">
        <div class="mvv-container">
            <h2 class="section-title">Our Journey</h2>
            <p class="section-subtitle">Milestones that shaped our story</p>
        </div>
        <div class="timeline-container">
            <div class="timeline-line"></div>

            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">2015</div>
                    <h3>The Beginning</h3>
                    <p>GlobalFood Market was founded with just 5 local farmers and a dream to connect communities through fresh food.</p>
                </div>
                <div class="timeline-empty"></div>
                <div class="timeline-dot"></div>
            </div>

            <div class="timeline-item">
                <div class="timeline-empty"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2017</div>
                    <h3>Going Digital</h3>
                    <p>Launched our online platform, making it easier for customers to order fresh food from the comfort of their homes.</p>
                </div>
                <div class="timeline-dot"></div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">2019</div>
                    <h3>Global Expansion</h3>
                    <p>Expanded operations to 50 countries, partnering with hundreds of local farmers and producers worldwide.</p>
                </div>
                <div class="timeline-empty"></div>
                <div class="timeline-dot"></div>
            </div>

            <div class="timeline-item">
                <div class="timeline-empty"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2021</div>
                    <h3>Sustainability Initiative</h3>
                    <p>Launched our carbon-neutral delivery program and committed to 100% sustainable packaging.</p>
                </div>
                <div class="timeline-dot"></div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">2023</div>
                    <h3>Million Orders Milestone</h3>
                    <p>Celebrated delivering our millionth order and reached 100+ countries with our services.</p>
                </div>
                <div class="timeline-empty"></div>
                <div class="timeline-dot"></div>
            </div>

            <div class="timeline-item">
                <div class="timeline-empty"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2025</div>
                    <h3>Present Day</h3>
                    <p>Serving 150+ countries with 1000+ partner farmers, committed to excellence and sustainability.</p>
                </div>
                <div class="timeline-dot"></div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="team-container">
            <h2 class="section-title">Meet Our Team</h2>
            <p class="section-subtitle">The passionate people behind AfriExpress Market</p>
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-image">👨‍💼</div>
                    <div class="team-info">
                        <h3>John Anderson</h3>
                        <p class="team-role">Chief Executive Officer</p>
                        <div class="team-social">
                            <a href="#" class="social-link">📘</a>
                            <a href="#" class="social-link">🐦</a>
                            <a href="#" class="social-link">💼</a>
                        </div>
                    </div>
                </div>

                <div class="team-card">
                    <div class="team-image">👩‍💼</div>
                    <div class="team-info">
                        <h3>Sarah Mitchell</h3>
                        <p class="team-role">Chief Operations Officer</p>
                        <div class="team-social">
                            <a href="#" class="social-link">📘</a>
                            <a href="#" class="social-link">🐦</a>
                            <a href="#" class="social-link">💼</a>
                        </div>
                    </div>
                </div>

                <div class="team-card">
                    <div class="team-image">👨‍🔬</div>
                    <div class="team-info">
                        <h3>Michael Chen</h3>
                        <p class="team-role">Head of Quality Assurance</p>
                        <div class="team-social">
                            <a href="#" class="social-link">📘</a>
                            <a href="#" class="social-link">🐦</a>
                            <a href="#" class="social-link">💼</a>
                        </div>
                    </div>
                </div>

                <div class="team-card">
                    <div class="team-image">👩‍💻</div>
                    <div class="team-info">
                        <h3>Emily Rodriguez</h3>
                        <p class="team-role">Chief Technology Officer</p>
                        <div class="team-social">
                            <a href="#" class="social-link">📘</a>
                            <a href="#" class="social-link">🐦</a>
                            <a href="#" class="social-link">💼</a>
                        </div>
                    </div>
                </div>

                <div class="team-card">
                    <div class="team-image">👨‍🌾</div>
                    <div class="team-info">
                        <h3>David Thompson</h3>
                        <p class="team-role">Farmer Relations Manager</p>
                        <div class="team-social">
                            <a href="#" class="social-link">📘</a>
                            <a href="#" class="social-link">🐦</a>
                            <a href="#" class="social-link">💼</a>
                        </div>
                    </div>
                </div>

                <div class="team-card">
                    <div class="team-image">👩‍🎨</div>
                    <div class="team-info">
                        <h3>Lisa Wang</h3>
                        <p class="team-role">Marketing Director</p>
                        <div class="team-social">
                            <a href="#" class="social-link">📘</a>
                            <a href="#" class="social-link">🐦</a>
                            <a href="#" class="social-link">💼</a>
                        </div>
                    </div>
                </div>

                <div class="team-card">
                    <div class="team-image">👨‍🚀</div>
                    <div class="team-info">
                        <h3>James Wilson</h3>
                        <p class="team-role">Logistics Coordinator</p>
                        <div class="team-social">
                            <a href="#" class="social-link">📘</a>
                            <a href="#" class="social-link">🐦</a>
                            <a href="#" class="social-link">💼</a>
                        </div>
                    </div>
                </div>

                <div class="team-card">
                    <div class="team-image">👩‍⚕️</div>
                    <div class="team-info">
                        <h3>Dr. Rachel Green</h3>
                        <p class="team-role">Nutrition Specialist</p>
                        <div class="team-social">
                            <a href="#" class="social-link">📘</a>
                            <a href="#" class="social-link">🐦</a>
                            <a href="#" class="social-link">💼</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-content">
            <h2>Ready to Experience Fresh?</h2>
            <p>Join thousands of satisfied customers worldwide who trust AfriExpress Market for their daily fresh food needs. Start your journey to healthier eating today!</p>
            <a href="{{route('shop')}}" class="cta-button">Start Shopping Now</a>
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

        // Counter Animation
        function animateCounter() {
            const counters = document.querySelectorAll('.stat-number');
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;

                const updateCounter = () => {
                    current += step;
                    if (current < target) {
                        counter.textContent = Math.floor(current).toLocaleString();
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target.toLocaleString();
                    }
                };

                updateCounter();
            });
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

                    if (entry.target.classList.contains('stats')) {
                        animateCounter();
                    }
                }
            });
        }, observerOptions);

        // Observe sections for scroll animations
        document.querySelectorAll('.story-section, .mvv-section, .stats, .timeline-section, .team-section, .cta-section').forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(section);
        });

        // Timeline items animation
        document.querySelectorAll('.timeline-item').forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(30px)';
            item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            item.style.transitionDelay = `${index * 0.1}s`;
            observer.observe(item);
        });

        // Team cards animation
        document.querySelectorAll('.team-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            card.style.transitionDelay = `${index * 0.1}s`;
            observer.observe(card);
        });

        // Initialize
        window.addEventListener('DOMContentLoaded', () => {
            createParticles();
            updateCartCount();
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

        <script src="{{asset('AfriExpress/js/dropdown.js')}}"></script>
</body>
</html>
