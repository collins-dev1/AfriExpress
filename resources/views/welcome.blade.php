<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfriExpress Market - Fresh Food Delivered Worldwide</title>
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> --}}
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="icon" href="{{asset('AfriExpress/img/afrilogo.png')}}" type="image/png">
   <link rel="stylesheet" href="{{asset('AfriExpress/css/style.css')}}">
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
    {{-- <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel"
        style="height: 100%;">
        <div class="offcanvas-header">
            <a href="{{url('/')}}" class="logo">
                <img src="{{asset('AfriExpress/img/afrilogo.png')}}" alt="">
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="offcanvas-body">
            <ul class="nav-linking">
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
        </div>
    </div> --}}
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Africa Food Delivered Worldwide</h1>
                <p>Discover premium quality organic food products from local farms to your doorstep. Experience the
                    taste of freshness delivered across the globe.</p>
                <div class="cta-buttons">
                    <a href="{{route('shop')}}" class="cta-primary">Shop Now</a>
                    <a href="#categories" class="cta-secondary">Explore Categories</a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="floating-cards">
                    <div class="float-card">
                        <div class="float-card-icon">🍎</div>
                        <h3>Fresh Fruits</h3>
                        <p>Farm-fresh organic produce</p>
                    </div>
                    <div class="float-card">
                        <div class="float-card-icon">🥗</div>
                        <h3>Vegetables</h3>
                        <p>Locally sourced daily</p>
                    </div>
                    <div class="float-card">
                        <div class="float-card-icon">🥛</div>
                        <h3>Dairy</h3>
                        <p>Pure & natural products</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stat-card">
            <div class="stat-number" data-target="10000">0</div>
            <div class="stat-label">Happy Customers</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" data-target="500">0</div>
            <div class="stat-label">Products</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" data-target="150">0</div>
            <div class="stat-label">Countries</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" data-target="99">0</div>
            <div class="stat-label">Satisfaction %</div>
        </div>
    </section>

    <!-- Categories -->
    <section class="categories" id="categories">
        <h2 class="section-title">Shop by Category</h2>
        <p class="section-subtitle">Explore our wide range of fresh food categories</p>
        <div class="category-grid">
            <div class="category-card" onclick="window.location.href='shop.html?category=fruits'">
                <div class="category-content">
                    <div class="category-icon">🍎</div>
                    <h3>Fresh Fruits</h3>
                    <p>Organic and locally sourced fruits delivered fresh</p>
                </div>
            </div>
            <div class="category-card" onclick="window.location.href='shop.html?category=vegetables'">
                <div class="category-content">
                    <div class="category-icon">🥗</div>
                    <h3>Vegetables</h3>
                    <p>Farm fresh vegetables picked daily</p>
                </div>
            </div>
            <div class="category-card" onclick="window.location.href='shop.html?category=dairy'">
                <div class="category-content">
                    <div class="category-icon">🥛</div>
                    <h3>Dairy Products</h3>
                    <p>Pure and natural dairy from trusted farms</p>
                </div>
            </div>
            <div class="category-card" onclick="window.location.href='shop.html?category=grains'">
                <div class="category-content">
                    <div class="category-icon">🌾</div>
                    <h3>Grains & Cereals</h3>
                    <p>Wholesome nutrition for your family</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products">
        <div class="products-container">
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Hand-picked selections just for you</p>
            <div class="product-grid" id="featuredProducts"></div>
        </div>
    </section>

    <!-- Features -->
    <section class="features">
        <h2 class="section-title">Why Choose AfriExpress?</h2>
        <p class="section-subtitle">Your trusted partner for fresh food worldwide</p>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">🚚</div>
                <h3>Worldwide Delivery</h3>
                <p>Fast and reliable shipping to over 150 countries with real-time tracking</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">✅</div>
                <h3>Quality Guaranteed</h3>
                <p>100% fresh and certified products with money-back guarantee</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">💳</div>
                <h3>Secure Payment</h3>
                <p>Safe and encrypted transactions with multiple payment options</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📞</div>
                <h3>24/7 Support</h3>
                <p>Always here to help you with our dedicated customer service</p>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter">
        <div class="newsletter-content">
            <h2>Subscribe to Our Newsletter</h2>
            <p>Get exclusive deals and updates delivered to your inbox</p>
            <form class="newsletter-form" onsubmit="subscribeNewsletter(event)">
                <input type="email" placeholder="Enter your email address" required>
                <button type="submit">Subscribe</button>
            </form>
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
                    <li><a href="{{route('shop')}}">Shop</a></li>
                    <li><a href="{{route('about')}}">About Us</a></li>
                    <li><a href="{{route('contact')}}">Contact</a></li>
                    <li><a href="{{route('policy')}}">Privacy Policy</a></li>
                    <li><a href="{{route('terms')}}">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Categories</h3>
                <ul>
                    <li><a href="{{route('shop')}}?category=fruits">Fruits</a></li>
                    <li><a href="{{route('shop')}}?category=vegetables">Vegetables</a></li>
                    <li><a href="{{route('shop')}}?category=dairy">Dairy</a></li>
                    <li><a href="{{route('shop')}}?category=grains">Grains</a></li>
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

    <script src="{{asset('AfriExpress/js/dropdown.js')}}"></script>
    <script>
        // Products Data
        const products = [
            { id: 1, name: "Organic Apples", price: 4.99, category: "fruits", icon: "🍎", description: "Fresh organic apples from local farms", badge: "Organic" },
            { id: 2, name: "Fresh Tomatoes", price: 3.49, category: "vegetables", icon: "🍅", description: "Vine-ripened juicy tomatoes", badge: "Fresh" },
            { id: 3, name: "Whole Milk", price: 2.99, category: "dairy", icon: "🥛", description: "Pure farm-fresh whole milk", badge: "Popular" },
            { id: 4, name: "Brown Rice", price: 5.99, category: "grains", icon: "🍚", description: "Premium quality brown rice", badge: "Bestseller" },
            { id: 5, name: "Fresh Bananas", price: 2.49, category: "fruits", icon: "🍌", description: "Sweet ripe bananas", badge: "Sale" },
            { id: 6, name: "Organic Carrots", price: 1.99, category: "vegetables", icon: "🥕", description: "Crunchy organic carrots", badge: "Organic" },
            { id: 7, name: "Cheddar Cheese", price: 6.99, category: "dairy", icon: "🧀", description: "Aged cheddar cheese", badge: "Premium" },
            { id: 8, name: "Organic Quinoa", price: 7.99, category: "grains", icon: "🌾", description: "High-protein superfood quinoa", badge: "New" }
        ];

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

        // Load Featured Products
        function loadFeaturedProducts() {
            const container = document.getElementById('featuredProducts');
            products.slice(0, 4).forEach(product => {
                const productCard = `
                    <div class="product-card">
                        <div class="product-image">
                            ${product.icon}
                            <div class="product-badge">${product.badge}</div>
                        </div>
                        <div class="product-info">
                            <h3>${product.name}</h3>
                            <p class="product-description">${product.description}</p>
                            <div class="product-footer">
                                <span class="product-price">${product.price}</span>
                                <button class="add-to-cart" onclick="addToCart(${product.id})">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                `;
                container.innerHTML += productCard;
            });
        }

        // Add to Cart
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            const existingItem = cart.find(item => item.id === productId);

            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({ ...product, quantity: 1 });
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            showNotification(`${product.name} added to cart!`);
        }

        // Update Cart Count
        function updateCartCount() {
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            document.getElementById('cartCount').textContent = count;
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
                padding: 1rem 2rem;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
                z-index: 10000;
                animation: slideInRight 0.5s ease;
            `;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.5s ease';
                setTimeout(() => notification.remove(), 500);
            }, 3000);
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
                        counter.textContent = target.toLocaleString() + (counter.textContent.includes('%') ? '' : '');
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

        // Newsletter Subscribe
        function subscribeNewsletter(e) {
            e.preventDefault();
            const email = e.target.querySelector('input').value;
            showNotification('Thank you for subscribing!');
            e.target.reset();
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

        // Observe sections
        document.querySelectorAll('.stats, .categories, .featured-products, .features, .newsletter').forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(section);
        });

        // Initialize
        window.addEventListener('DOMContentLoaded', () => {
            createParticles();
            loadFeaturedProducts();
            updateCartCount();
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

</body>

</html>
