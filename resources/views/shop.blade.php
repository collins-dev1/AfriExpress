<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - AfriExpress Market</title>
    <link rel="stylesheet" href="{{ asset('AfriExpress/css/shop.css') }}">
    <link rel="stylesheet" href="{{ asset('AfriExpress/css/style.css') }}">
    <link rel="icon" href="{{ asset('AfriExpress/img/afrilogo.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
</head>

<body>
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-content">
            <div class="loader-logo">🛒</div>
            <div class="loader-text">Loading Products...</div>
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
                    <!-- When logged in -->
                    <div class="relative inline-block">
                        <button class="font-semibold focus:outline-none">
                            {{ auth()->user()->name }}
                            <svg class="inline w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div class="absolute right-0 mt-2 w-48 bg-white text-black rounded shadow-lg">
                            <a href="#" class="block px-4 py-2 hover:bg-gray-200">Profile</a>

                            @if (auth()->user()->userType === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-gray-200">Admin
                                    Dashboard</a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-200">Logout</button>
                            </form>
                        </div>
                    </div>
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
        <h1>Shop Fresh Products</h1>
        <p>Discover our wide selection of premium quality food items</p>
    </section>

    <!-- Shop Container -->
    <div class="shop-container">
        <!-- Sidebar Filters -->
        <aside class="sidebar" id="sidebar">
            <!-- Category Filter -->
            <div class="filter-section">
                <h3>Categories</h3>
                <div class="filter-group">
                    <label class="filter-label">
                        <input type="radio" name="category" value="fruits" onchange="filterProducts()">
                        <span>🍎 Fresh Fruits</span>
                    </label>
                    <label class="filter-label">
                        <input type="radio" name="category" value="vegetables" onchange="filterProducts()">
                        <span>🥗 Vegetables</span>
                    </label>
                    <label class="filter-label">
                        <input type="radio" name="category" value="dairy" onchange="filterProducts()">
                        <span>🥛 Dairy Products</span>
                    </label>
                    <label class="filter-label">
                        <input type="radio" name="category" value="grains" onchange="filterProducts()">
                        <span>🌾 Grains & Cereals</span>
                    </label>
                    <label class="filter-label">
                        <input type="radio" name="category" value="meat" onchange="filterProducts()">
                        <span>🥩 Meat & Poultry</span>
                    </label>
                    <label class="filter-label">
                        <input type="radio" name="category" value="seafood" onchange="filterProducts()">
                        <span>🐟 Seafood</span>
                    </label>
                </div>
            </div>

            <!-- Price Filter -->
            <div class="filter-section">
                <h3>Price Range</h3>
                <div class="price-range">
                    <input type="number" class="price-input" id="minPrice" placeholder="Min" min="0">
                    <span style="color: rgba(255,255,255,0.5);">-</span>
                    <input type="number" class="price-input" id="maxPrice" placeholder="Max" min="0">
                </div>
                <button class="filter-btn" onclick="filterProducts()">Apply Price</button>
            </div>

            <!-- Rating Filter -->
            <div class="filter-section">
                <h3>Rating</h3>
                <div class="filter-group">
                    <label class="filter-label">
                        <input type="checkbox" value="5" onchange="filterProducts()">
                        <span>⭐⭐⭐⭐⭐ 5 Stars</span>
                    </label>
                    <label class="filter-label">
                        <input type="checkbox" value="4" onchange="filterProducts()">
                        <span>⭐⭐⭐⭐ 4 Stars & Up</span>
                    </label>
                    <label class="filter-label">
                        <input type="checkbox" value="3" onchange="filterProducts()">
                        <span>⭐⭐⭐ 3 Stars & Up</span>
                    </label>
                </div>
            </div>

            <!-- Availability Filter -->
            <div class="filter-section">
                <h3>Availability</h3>
                <div class="filter-group">
                    <label class="filter-label">
                        <input type="checkbox" id="inStock" onchange="filterProducts()">
                        <span>In Stock Only</span>
                    </label>
                    <label class="filter-label">
                        <input type="checkbox" id="onSale" onchange="filterProducts()">
                        <span>On Sale</span>
                    </label>
                </div>
            </div>

            <button class="clear-filters" onclick="clearFilters()">Clear All Filters</button>
        </aside>

        <!-- Products Section -->
        <main class="products-section">
            <button class="mobile-filter-btn" onclick="toggleFilters()">🔍 Show Filters</button>

            <div class="products-header">
                <div class="search-bar">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchInput" placeholder="Search products..."
                        oninput="searchProducts()">
                </div>

                <select class="sort-dropdown" id="sortSelect" onchange="sortProducts()">
                    <option value="featured">Featured</option>
                    <option value="price-low">Price: Low to High</option>
                    <option value="price-high">Price: High to Low</option>
                    <option value="name-az">Name: A to Z</option>
                    <option value="name-za">Name: Z to A</option>
                    <option value="rating">Highest Rated</option>
                </select>

                <div class="view-toggle">
                    <button class="view-btn active" onclick="toggleView('grid')">⊞</button>
                    <button class="view-btn" onclick="toggleView('list')">☰</button>
                </div>
            </div>

            <div class="products-grid" id="productsGrid">
                <!-- Products will be loaded here dynamically -->
            </div>

            <!-- Pagination -->
            <div class="pagination" id="pagination">
                <button class="page-btn" onclick="changePage('prev')" id="prevBtn">← Previous</button>
                <button class="page-btn active" onclick="goToPage(1)">1</button>
                <button class="page-btn" onclick="goToPage(2)">2</button>
                <button class="page-btn" onclick="goToPage(3)">3</button>
                <button class="page-btn" onclick="changePage('next')" id="nextBtn">Next →</button>
            </div>
        </main>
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
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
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
            <p>&copy; 2025 GlobalFood Market. All rights reserved. Designed with ❤️ for food lovers</p>
        </div>
    </footer>

    <!-- Scroll to Top -->
    <div class="scroll-top" id="scrollTop" onclick="scrollToTop()">↑</div>

    <script>
        // Products Database
        const allProducts = [{
                id: 1,
                name: "Organic Apples",
                price: 4.99,
                category: "fruits",
                icon: "🍎",
                description: "Fresh organic apples from local farms",
                badge: "Organic",
                rating: 5,
                inStock: true,
                onSale: false
            },
            {
                id: 2,
                name: "Fresh Tomatoes",
                price: 3.49,
                category: "vegetables",
                icon: "🍅",
                description: "Vine-ripened juicy tomatoes",
                badge: "Fresh",
                rating: 4.5,
                inStock: true,
                onSale: true
            },
            {
                id: 3,
                name: "Whole Milk",
                price: 2.99,
                category: "dairy",
                icon: "🥛",
                description: "Pure farm-fresh whole milk",
                badge: "Popular",
                rating: 4.8,
                inStock: true,
                onSale: false
            },
            {
                id: 4,
                name: "Brown Rice",
                price: 5.99,
                category: "grains",
                icon: "🍚",
                description: "Premium quality brown rice",
                badge: "Bestseller",
                rating: 4.6,
                inStock: true,
                onSale: false
            },
            {
                id: 5,
                name: "Fresh Bananas",
                price: 2.49,
                category: "fruits",
                icon: "🍌",
                description: "Sweet ripe bananas",
                badge: "Sale",
                rating: 4.7,
                inStock: true,
                onSale: true
            },
            {
                id: 6,
                name: "Organic Carrots",
                price: 1.99,
                category: "vegetables",
                icon: "🥕",
                description: "Crunchy organic carrots",
                badge: "Organic",
                rating: 4.9,
                inStock: true,
                onSale: false
            },
            {
                id: 7,
                name: "Cheddar Cheese",
                price: 6.99,
                category: "dairy",
                icon: "🧀",
                description: "Aged cheddar cheese",
                badge: "Premium",
                rating: 4.8,
                inStock: true,
                onSale: false
            },
            {
                id: 8,
                name: "Organic Quinoa",
                price: 7.99,
                category: "grains",
                icon: "🌾",
                description: "High-protein superfood quinoa",
                badge: "New",
                rating: 4.9,
                inStock: true,
                onSale: false
            },
            {
                id: 9,
                name: "Fresh Strawberries",
                price: 5.49,
                category: "fruits",
                icon: "🍓",
                description: "Sweet and juicy strawberries",
                badge: "Fresh",
                rating: 4.8,
                inStock: true,
                onSale: true
            },
            {
                id: 10,
                name: "Green Lettuce",
                price: 2.29,
                category: "vegetables",
                icon: "🥬",
                description: "Crispy fresh lettuce",
                badge: "Organic",
                rating: 4.5,
                inStock: true,
                onSale: false
            },
            {
                id: 11,
                name: "Greek Yogurt",
                price: 3.99,
                category: "dairy",
                icon: "🥛",
                description: "Creamy Greek yogurt",
                badge: "Popular",
                rating: 4.7,
                inStock: true,
                onSale: false
            },
            {
                id: 12,
                name: "Oats",
                price: 4.49,
                category: "grains",
                icon: "🌾",
                description: "Rolled oats for breakfast",
                badge: "Healthy",
                rating: 4.6,
                inStock: true,
                onSale: false
            },
            {
                id: 13,
                name: "Fresh Oranges",
                price: 3.99,
                category: "fruits",
                icon: "🍊",
                description: "Juicy sweet oranges",
                badge: "Fresh",
                rating: 4.8,
                inStock: true,
                onSale: false
            },
            {
                id: 14,
                name: "Bell Peppers",
                price: 2.99,
                category: "vegetables",
                icon: "🫑",
                description: "Colorful bell peppers",
                badge: "Fresh",
                rating: 4.6,
                inStock: true,
                onSale: true
            },
            {
                id: 15,
                name: "Butter",
                price: 4.29,
                category: "dairy",
                icon: "🧈",
                description: "Creamy farm butter",
                badge: "Premium",
                rating: 4.7,
                inStock: true,
                onSale: false
            },
            {
                id: 16,
                name: "Whole Wheat Bread",
                price: 3.49,
                category: "grains",
                icon: "🍞",
                description: "Freshly baked whole wheat",
                badge: "Fresh",
                rating: 4.5,
                inStock: true,
                onSale: false
            },
            {
                id: 17,
                name: "Fresh Grapes",
                price: 4.79,
                category: "fruits",
                icon: "🍇",
                description: "Seedless sweet grapes",
                badge: "Popular",
                rating: 4.9,
                inStock: true,
                onSale: false
            },
            {
                id: 18,
                name: "Broccoli",
                price: 2.79,
                category: "vegetables",
                icon: "🥦",
                description: "Fresh green broccoli",
                badge: "Healthy",
                rating: 4.6,
                inStock: true,
                onSale: false
            },
            {
                id: 19,
                name: "Fresh Eggs",
                price: 5.99,
                category: "dairy",
                icon: "🥚",
                description: "Farm-fresh organic eggs",
                badge: "Organic",
                rating: 4.9,
                inStock: true,
                onSale: false
            },
            {
                id: 20,
                name: "Pasta",
                price: 3.29,
                category: "grains",
                icon: "🍝",
                description: "Italian pasta variety",
                badge: "Popular",
                rating: 4.7,
                inStock: true,
                onSale: true
            },
            {
                id: 21,
                name: "Chicken Breast",
                price: 8.99,
                category: "meat",
                icon: "🍗",
                description: "Fresh boneless chicken breast",
                badge: "Premium",
                rating: 4.8,
                inStock: true,
                onSale: false
            },
            {
                id: 22,
                name: "Ground Beef",
                price: 9.99,
                category: "meat",
                icon: "🥩",
                description: "Lean ground beef",
                badge: "Fresh",
                rating: 4.7,
                inStock: true,
                onSale: false
            },
            {
                id: 23,
                name: "Salmon Fillet",
                price: 12.99,
                category: "seafood",
                icon: "🐟",
                description: "Fresh Atlantic salmon",
                badge: "Premium",
                rating: 4.9,
                inStock: true,
                onSale: true
            },
            {
                id: 24,
                name: "Shrimp",
                price: 11.49,
                category: "seafood",
                icon: "🦐",
                description: "Wild-caught fresh shrimp",
                badge: "Fresh",
                rating: 4.8,
                inStock: true,
                onSale: false
            }
        ];

        let currentProducts = [...allProducts];
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
        let currentPage = 1;
        let productsPerPage = 12;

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

        // Load Products
        function loadProducts() {
            const grid = document.getElementById('productsGrid');
            const start = (currentPage - 1) * productsPerPage;
            const end = start + productsPerPage;
            const productsToShow = currentProducts.slice(start, end);

            grid.innerHTML = '';

            productsToShow.forEach(product => {
                const isWishlisted = wishlist.some(item => item.id === product.id);
                const stars = '⭐'.repeat(Math.floor(product.rating));

                const productCard = `
                    <div class="product-card" onclick="viewProduct(${product.id})">
                        <div class="product-image">
                            ${product.icon}
                            <div class="product-badge">${product.badge}</div>
                            <button class="wishlist-btn ${isWishlisted ? 'active' : ''}" onclick="event.stopPropagation(); toggleWishlist(${product.id})">
                                ${isWishlisted ? '❤️' : '🤍'}
                            </button>
                        </div>
                        <div class="product-info">
                            <div class="product-category">${product.category}</div>
                            <h3>${product.name}</h3>
                            <p class="product-description">${product.description}</p>
                            <div class="product-rating">
                                <span class="stars">${stars}</span>
                                <span class="rating-count">(${product.rating})</span>
                            </div>
                            <div class="product-footer">
                                <span class="product-price">${product.price}</span>
                                <button class="add-to-cart" onclick="event.stopPropagation(); addToCart(${product.id})">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                grid.innerHTML += productCard;
            });

            updatePagination();
        }

        // Add to Cart
        function addToCart(productId) {
            const product = allProducts.find(p => p.id === productId);
            const existingItem = cart.find(item => item.id === productId);

            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    ...product,
                    quantity: 1
                });
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            showNotification(`${product.name} added to cart!`);
        }

        // Toggle Wishlist
        function toggleWishlist(productId) {
            const product = allProducts.find(p => p.id === productId);
            const index = wishlist.findIndex(item => item.id === productId);

            if (index > -1) {
                wishlist.splice(index, 1);
                showNotification(`${product.name} removed from wishlist`);
            } else {
                wishlist.push(product);
                showNotification(`${product.name} added to wishlist!`);
            }

            localStorage.setItem('wishlist', JSON.stringify(wishlist));
            loadProducts();
        }

        // Filter Products
        function filterProducts() {
            let filtered = [...allProducts];

            // Category filter
            const selectedCategory = document.querySelector('input[name="category"]:checked').value;
            if (selectedCategory !== 'all') {
                filtered = filtered.filter(p => p.category === selectedCategory);
            }

            // Price filter
            const minPrice = parseFloat(document.getElementById('minPrice').value) || 0;
            const maxPrice = parseFloat(document.getElementById('maxPrice').value) || Infinity;
            filtered = filtered.filter(p => p.price >= minPrice && p.price <= maxPrice);

            // Rating filter
            const ratingCheckboxes = document.querySelectorAll('.filter-section input[type="checkbox"][value]');
            const selectedRatings = Array.from(ratingCheckboxes)
                .filter(cb => cb.checked)
                .map(cb => parseFloat(cb.value));

            if (selectedRatings.length > 0) {
                const minRating = Math.min(...selectedRatings);
                filtered = filtered.filter(p => p.rating >= minRating);
            }

            // Availability filters
            if (document.getElementById('inStock').checked) {
                filtered = filtered.filter(p => p.inStock);
            }
            if (document.getElementById('onSale').checked) {
                filtered = filtered.filter(p => p.onSale);
            }

            currentProducts = filtered;
            currentPage = 1;
            loadProducts();
        }

        // Search Products
        function searchProducts() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            currentProducts = allProducts.filter(p =>
                p.name.toLowerCase().includes(searchTerm) ||
                p.description.toLowerCase().includes(searchTerm) ||
                p.category.toLowerCase().includes(searchTerm)
            );
            currentPage = 1;
            loadProducts();
        }

        // Sort Products
        function sortProducts() {
            const sortValue = document.getElementById('sortSelect').value;

            switch (sortValue) {
                case 'price-low':
                    currentProducts.sort((a, b) => a.price - b.price);
                    break;
                case 'price-high':
                    currentProducts.sort((a, b) => b.price - a.price);
                    break;
                case 'name-az':
                    currentProducts.sort((a, b) => a.name.localeCompare(b.name));
                    break;
                case 'name-za':
                    currentProducts.sort((a, b) => b.name.localeCompare(a.name));
                    break;
                case 'rating':
                    currentProducts.sort((a, b) => b.rating - a.rating);
                    break;
                default:
                    currentProducts = [...allProducts];
            }

            loadProducts();
        }

        // Toggle View
        function toggleView(view) {
            const grid = document.getElementById('productsGrid');
            const buttons = document.querySelectorAll('.view-btn');

            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            if (view === 'list') {
                grid.classList.add('list-view');
            } else {
                grid.classList.remove('list-view');
            }
        }

        // Pagination
        function updatePagination() {
            const totalPages = Math.ceil(currentProducts.length / productsPerPage);
            const pagination = document.getElementById('pagination');

            pagination.innerHTML = `
                <button class="page-btn" onclick="changePage('prev')" ${currentPage === 1 ? 'disabled' : ''}>← Previous</button>
            `;

            for (let i = 1; i <= Math.min(totalPages, 5); i++) {
                pagination.innerHTML += `
                    <button class="page-btn ${i === currentPage ? 'active' : ''}" onclick="goToPage(${i})">${i}</button>
                `;
            }

            pagination.innerHTML += `
                <button class="page-btn" onclick="changePage('next')" ${currentPage === totalPages ? 'disabled' : ''}>Next →</button>
            `;
        }

        function goToPage(page) {
            currentPage = page;
            loadProducts();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        function changePage(direction) {
            const totalPages = Math.ceil(currentProducts.length / productsPerPage);

            if (direction === 'prev' && currentPage > 1) {
                currentPage--;
            } else if (direction === 'next' && currentPage < totalPages) {
                currentPage++;
            }

            loadProducts();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Clear Filters
        function clearFilters() {
            document.querySelector('input[name="category"][value="all"]').checked = true;
            document.getElementById('minPrice').value = '';
            document.getElementById('maxPrice').value = '';
            document.querySelectorAll('.filter-section input[type="checkbox"]').forEach(cb => cb.checked = false);
            currentProducts = [...allProducts];
            currentPage = 1;
            loadProducts();
        }

        // View Product
        function viewProduct(productId) {
            window.location.href = `product-detail.html?id=${productId}`;
        }

        // Toggle Mobile Filters
        function toggleFilters() {
            document.getElementById('sidebar').classList.toggle('active');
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
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Toggle Mobile Menu
        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('active');
        }

        // Check URL Parameters
        function checkURLParams() {
            const urlParams = new URLSearchParams(window.location.search);
            const category = urlParams.get('category');

            if (category) {
                document.querySelector(`input[name="category"][value="${category}"]`).checked = true;
                filterProducts();
            }
        }

        // Initialize
        window.addEventListener('DOMContentLoaded', () => {
            createParticles();
            loadProducts();
            updateCartCount();
            checkURLParams();
        });
    </script>
</body>

</html>
