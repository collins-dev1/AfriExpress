<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - GlobalFood Market</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
   <link rel="stylesheet" href="{{asset('AfriExpress/css/cart.css')}}">
   <link rel="stylesheet" href="{{asset('AfriExpress/css/style.css')}}">
   <link rel="icon" href="{{asset('AfriExpress/img/afrilogo.png')}}" type="image/png">
</head>
<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-content">
            <div class="loader-logo">🛒</div>
            <div class="loader-text">Loading Cart...</div>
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
                <li class="cart-icon" onclick="window.location.href='{{route('cart')}}'">
                    <i class="ri-shopping-cart-2-fill"></i>
                    <span class="cart-count" id="cartCount">0</span>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Page Hero -->
    <section class="page-hero">
        <h1>Shopping Cart</h1>
        <p id="cartItemCount">You have 0 items in your cart</p>
    </section>

    <!-- Cart Container -->
    <div class="cart-container">
        <!-- Cart Items Section -->
        <div class="cart-items-section" id="cartItemsSection">
            <!-- Cart items will be loaded here dynamically -->
        </div>

        <!-- Order Summary -->
        <div class="order-summary">
            <h2 class="summary-title">Order Summary</h2>

            <div class="summary-row">
                <span>Subtotal</span>
                <span class="value" id="subtotal">$0.00</span>
            </div>

            <div class="summary-row">
                <span>Shipping</span>
                <span class="value" id="shipping">$5.00</span>
            </div>

            <div class="summary-row">
                <span>Tax (10%)</span>
                <span class="value" id="tax">$0.00</span>
            </div>

            <div class="discount-input">
                <input type="text" id="couponCode" placeholder="Enter coupon code">
                <button class="apply-btn" onclick="applyCoupon()">Apply</button>
            </div>

            <div class="summary-row" id="discountRow" style="display: none;">
                <span>Discount</span>
                <span class="value" id="discount" style="color: #4ade80;">-$0.00</span>
            </div>

            <div class="summary-row total">
                <span>Total</span>
                <span class="value" id="total">$0.00</span>
            </div>

            <button class="checkout-btn" onclick="proceedToCheckout()">
                Proceed to Checkout
            </button>

            <a href="{{route('shop')}}" class="continue-shopping">
                Continue Shopping
            </a>

            <div class="security-badges">
                <div class="badge">
                    <span>🔒</span>
                    <span>Secure</span>
                </div>
                <div class="badge">
                    <span>✅</span>
                    <span>Safe Payment</span>
                </div>
                <div class="badge">
                    <span>🚚</span>
                    <span>Fast Delivery</span>
                </div>
            </div>
        </div>
    </div>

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
        // Initialize cart from localStorage
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let discountAmount = 0;
        let couponApplied = false;

        // Coupon codes
        const coupons = {
            'SAVE10': 10,
            'WELCOME20': 20,
            'FRESH15': 15,
            'FOOD25': 25
        };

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

        // Load Cart Items
        function loadCartItems() {
            const container = document.getElementById('cartItemsSection');
            const itemCountText = document.getElementById('cartItemCount');

            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="empty-cart">
                        <div class="empty-cart-icon">🛒</div>
                        <h2>Your Cart is Empty</h2>
                        <p>Looks like you haven't added any items to your cart yet</p>
                        <a href="{{route('shop')}}" class="shop-now-btn">Start Shopping</a>
                    </div>
                `;
                itemCountText.textContent = 'Your cart is empty';
                return;
            }

            itemCountText.textContent = `You have ${cart.length} item${cart.length > 1 ? 's' : ''} in your cart`;

            container.innerHTML = '';
            cart.forEach((item, index) => {
                const itemTotal = (item.price * item.quantity).toFixed(2);
                const cartItem = `
                    <div class="cart-item">
                        <div class="item-image">${item.icon}</div>
                        <div class="item-details">
                            <div class="item-category">${item.category}</div>
                            <div class="item-name">${item.name}</div>
                            <div class="item-description">${item.description}</div>
                            <div class="item-price">${item.price} each</div>
                        </div>
                        <div class="item-actions">
                            <div class="quantity-control">
                                <button class="qty-btn" onclick="updateQuantity(${index}, -1)">−</button>
                                <span class="qty-display">${item.quantity}</span>
                                <button class="qty-btn" onclick="updateQuantity(${index}, 1)">+</button>
                            </div>
                            <div class="item-price" style="font-size: 1.5rem;">${itemTotal}</div>
                            <button class="remove-btn" onclick="removeItem(${index})">Remove</button>
                        </div>
                    </div>
                `;
                container.innerHTML += cartItem;
            });

            updateOrderSummary();
        }

        // Update Quantity
        function updateQuantity(index, change) {
            if (cart[index].quantity + change > 0) {
                cart[index].quantity += change;
                localStorage.setItem('cart', JSON.stringify(cart));
                loadCartItems();
                updateCartCount();
                showNotification(`Quantity updated for ${cart[index].name}`);
            } else if (cart[index].quantity + change === 0) {
                removeItem(index);
            }
        }

        // Remove Item
        function removeItem(index) {
            const itemName = cart[index].name;
            cart.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            loadCartItems();
            updateCartCount();
            showNotification(`${itemName} removed from cart`);
        }

        // Update Order Summary
        function updateOrderSummary() {
            const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            const shipping = subtotal > 0 ? 5.00 : 0;
            const tax = subtotal * 0.10;

            let total = subtotal + shipping + tax - discountAmount;

            document.getElementById('subtotal').textContent = `${subtotal.toFixed(2)}`;
            document.getElementById('shipping').textContent = shipping > 0 ? `${shipping.toFixed(2)}` : 'Free';
            document.getElementById('tax').textContent = `${tax.toFixed(2)}`;
            document.getElementById('total').textContent = `${total.toFixed(2)}`;

            if (discountAmount > 0) {
                document.getElementById('discountRow').style.display = 'flex';
                document.getElementById('discount').textContent = `-${discountAmount.toFixed(2)}`;
            } else {
                document.getElementById('discountRow').style.display = 'none';
            }
        }

        // Apply Coupon
        function applyCoupon() {
            const couponCode = document.getElementById('couponCode').value.toUpperCase().trim();

            if (!couponCode) {
                showNotification('Please enter a coupon code', 'error');
                return;
            }

            if (couponApplied) {
                showNotification('A coupon has already been applied', 'error');
                return;
            }

            if (cart.length === 0) {
                showNotification('Your cart is empty', 'error');
                return;
            }

            if (coupons[couponCode]) {
                const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
                discountAmount = (subtotal * coupons[couponCode]) / 100;
                couponApplied = true;

                updateOrderSummary();
                showNotification(`Coupon applied! You saved ${discountAmount.toFixed(2)}`);
                document.getElementById('couponCode').disabled = true;
            } else {
                showNotification('Invalid coupon code', 'error');
            }
        }

        // Update Cart Count
        function updateCartCount() {
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            document.getElementById('cartCount').textContent = count;
        }

        // Proceed to Checkout
        function proceedToCheckout() {
            if (cart.length === 0) {
                showNotification('Your cart is empty', 'error');
                return;
            }

            // Store order summary for checkout page
            const orderData = {
                items: cart,
                subtotal: cart.reduce((total, item) => total + (item.price * item.quantity), 0),
                shipping: 5.00,
                tax: cart.reduce((total, item) => total + (item.price * item.quantity), 0) * 0.10,
                discount: discountAmount,
                couponCode: couponApplied ? document.getElementById('couponCode').value : null
            };

            localStorage.setItem('orderData', JSON.stringify(orderData));
            window.location.href = 'checkout.html';
        }

        // Show Notification
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            const bgColor = type === 'error' ? 'linear-gradient(135deg, #ff4757, #ff6b81)' : 'linear-gradient(135deg, #6366f1, #ec4899)';

            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 30px;
                background: ${bgColor};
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
            }, 3000);
        }

        // Clear Cart
        function clearCart() {
            if (confirm('Are you sure you want to clear your cart?')) {
                cart = [];
                localStorage.setItem('cart', JSON.stringify(cart));
                discountAmount = 0;
                couponApplied = false;
                document.getElementById('couponCode').disabled = false;
                document.getElementById('couponCode').value = '';
                loadCartItems();
                updateCartCount();
                showNotification('Cart cleared successfully');
            }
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

        // Save Cart for Later
        function saveForLater(index) {
            const item = cart[index];
            let savedItems = JSON.parse(localStorage.getItem('savedItems')) || [];

            savedItems.push(item);
            localStorage.setItem('savedItems', JSON.stringify(savedItems));

            cart.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cart));

            loadCartItems();
            updateCartCount();
            showNotification(`${item.name} saved for later`);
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

        // Observe cart items for scroll animations
        function observeCartItems() {
            document.querySelectorAll('.cart-item').forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(30px)';
                item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                item.style.transitionDelay = `${index * 0.1}s`;
                observer.observe(item);
            });
        }

        // Initialize
        window.addEventListener('DOMContentLoaded', () => {
            createParticles();
            loadCartItems();
            updateCartCount();

            // Observe cart items after they're loaded
            setTimeout(() => {
                observeCartItems();
            }, 100);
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

            /* Shake animation for invalid coupon */
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                20%, 40%, 60%, 80% { transform: translateX(5px); }
            }

            .shake {
                animation: shake 0.5s;
            }
        `;
        document.head.appendChild(style);

        // Auto-save cart on page unload
        window.addEventListener('beforeunload', () => {
            localStorage.setItem('cart', JSON.stringify(cart));
        });

        // Check for returning user
        if (cart.length > 0) {
            console.log(`Welcome back! You have ${cart.length} item(s) in your cart.`);
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            // Press 'Escape' to go back to shop
            if (e.key === 'Escape') {
                window.location.href = 'shop.html';
            }

            // Press 'Enter' when on checkout button to proceed
            if (e.key === 'Enter' && document.activeElement.classList.contains('checkout-btn')) {
                proceedToCheckout();
            }
        });

        // Handle back button
        window.addEventListener('popstate', () => {
            loadCartItems();
            updateCartCount();
        });

        // Update cart display when storage changes (for multiple tabs)
        window.addEventListener('storage', (e) => {
            if (e.key === 'cart') {
                cart = JSON.parse(e.newValue) || [];
                loadCartItems();
                updateCartCount();
            }
        });

        // Add quick view functionality
        function quickView(index) {
            const item = cart[index];
            showNotification(`${item.name} - ${item.description}`);
        }

        // Calculate savings
        function calculateSavings() {
            if (discountAmount > 0) {
                const savings = document.createElement('div');
                savings.style.cssText = `
                    position: fixed;
                    bottom: 100px;
                    right: 30px;
                    background: linear-gradient(135deg, #4ade80, #22c55e);
                    color: white;
                    padding: 1rem 2rem;
                    border-radius: 15px;
                    box-shadow: 0 10px 30px rgba(34, 197, 94, 0.4);
                    z-index: 10000;
                    font-weight: 600;
                `;
                savings.textContent = `🎉 You're saving ${discountAmount.toFixed(2)}!`;
                document.body.appendChild(savings);

                setTimeout(() => savings.remove(), 5000);
            }
        }

        // Show recommended products (could be expanded)
        function showRecommendations() {
            if (cart.length > 0) {
                console.log('Based on your cart, we recommend checking out our fresh vegetables section!');
            }
        }

        // Call recommendations on load
        setTimeout(() => {
            showRecommendations();
            if (discountAmount > 0) calculateSavings();
        }, 3000);
    </script>
    <script src="{{asset('AfriExpress/js/dropdown.js')}}"></script>
</body>
</html>
