<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - AfriExpress Market</title>
   <link rel="stylesheet" href="{{asset('AfriExpress/css/login.css')}}">
</head>
<body>
    <!-- Particle Background -->
    <div class="particle-container" id="particles"></div>

    <!-- Back to Home -->
    <a href="{{url('/')}}" class="back-home">
        ← Back to Home
    </a>

    <!-- Auth Container -->
    <div class="auth-container">
        <!-- Left Side - Branding -->
         <div class="auth-branding">
            <a href="{{ url('/') }}">
                <div class="brand-logo">
                    <img src="{{ asset('AfriExpress/img/afrilogo.png') }}" alt="">
                </div>
            </a>
            <p class="brand-subtitle">Your trusted partner for fresh food delivery worldwide</p>

            <div class="brand-features">
                <div class="feature-item">
                    <span class="feature-icon">✅</span>
                    <span>100% Fresh & Organic Products</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">🚚</span>
                    <span>Fast Worldwide Delivery</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">🔒</span>
                    <span>Secure & Safe Payments</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">💯</span>
                    <span>Quality Guaranteed</span>
                </div>
            </div>
        </div>

        <!-- Right Side - Forms -->
        <div class="auth-forms">
            <!-- Login Form -->
            <div class="form-container active" id="loginForm">
                <div class="form-header">
                    <h2>Welcome Back!</h2>
                    <p>Login to access your account</p>
                </div>

                <div class="message" id="loginMessage"></div>

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="form-group">
                        <label for="loginEmail">Email Address</label>
                        <div class="input-wrapper">
                            <span class="input-icon">📧</span>
                            <input type="email" name="email" value="{{old('email')}}" id="loginEmail" placeholder="Enter your email" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="loginPassword">Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔒</span>
                            <input type="password" name="password" id="loginPassword" placeholder="Enter your password" required>
                            <span class="password-toggle" onclick="togglePassword('loginPassword')">👁️</span>
                        </div>
                    </div>

                    <div class="remember-forgot">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" id="rememberMe">
                            <span>Remember me</span>
                        </label>
                        <a href="#" class="forgot-password">Forgot Password?</a>
                    </div>

                    <button type="submit" class="submit-btn">Login</button>
                </form>

                <div class="divider">OR</div>

                <div class="social-login">
                    <button class="social-btn" onclick="socialLogin('google')">
                        <span>🔍</span> Google
                    </button>
                    <button class="social-btn" onclick="socialLogin('facebook')">
                        <span>📘</span> Facebook
                    </button>
                </div>

                <div class="toggle-form">
                    Don't have an account? <a onclick="showRegister()">Sign Up</a>
                </div>
            </div>

            <!-- Register Form -->
            <div class="form-container" id="registerForm">
                <div class="form-header">
                    <h2>Create Account</h2>
                    <p>Join us today and start shopping</p>
                </div>

                <div class="message" id="registerMessage"></div>

                <form method="POST" action="{{ route('register.post') }}">
                    @csrf
                    <div class="form-group">
                        <label for="registerName">Full Name</label>
                        <div class="input-wrapper">
                            <span class="input-icon">👤</span>
                            <input type="text" name="name" value="{{old('name')}}" id="registerName" placeholder="Enter your full name" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="registerEmail">Email Address</label>
                        <div class="input-wrapper">
                            <span class="input-icon">📧</span>
                            <input type="email" name="email" value="{{old('email')}}" id="registerEmail" placeholder="Enter your email" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="registerPhone">Phone Number</label>
                        <div class="input-wrapper">
                            <span class="input-icon">📱</span>
                            <input type="tel" name="phone" value="{{old('phone')}}" id="registerPhone" placeholder="Enter your phone number" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="registerPassword">Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔒</span>
                            <input type="password" name="password" id="registerPassword" placeholder="Create a password" required minlength="8">
                            <span class="password-toggle" onclick="togglePassword('registerPassword')">👁️</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="registerConfirmPassword">Confirm Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔒</span>
                            <input type="password" name="password_confirmation" id="registerConfirmPassword" placeholder="Confirm your password" required minlength="8">
                            <span class="password-toggle" onclick="togglePassword('registerConfirmPassword')">👁️</span>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">Create Account</button>
                </form>

                <div class="divider">OR</div>

                <div class="social-login">
                    <button class="social-btn" onclick="socialLogin('google')">
                        <span>🔍</span> Google
                    </button>
                    <button class="social-btn" onclick="socialLogin('facebook')">
                        <span>📘</span> Facebook
                    </button>
                </div>

                <div class="toggle-form">
                    Already have an account? <a onclick="showLogin()">Login</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const API_BASE_URL = 'http://localhost:8000/api'; // Change this to your Laravel API URL

        // Create Particles
        function createParticles() {
            const container = document.getElementById('particles');
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 15 + 's';
                particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
                container.appendChild(particle);
            }
        }

        // Toggle between Login and Register
        function showRegister() {
            document.getElementById('loginForm').classList.remove('active');
            document.getElementById('registerForm').classList.add('active');
            clearMessages();
        }

        function showLogin() {
            document.getElementById('registerForm').classList.remove('active');
            document.getElementById('loginForm').classList.add('active');
            clearMessages();
        }

        // Toggle Password Visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        // Show Message
        function showMessage(elementId, message, type) {
            const msgElement = document.getElementById(elementId);
            msgElement.textContent = message;
            msgElement.className = `message ${type} show`;

            setTimeout(() => {
                msgElement.classList.remove('show');
            }, 5000);
        }

        function clearMessages() {
            document.querySelectorAll('.message').forEach(msg => {
                msg.classList.remove('show');
            });
        }

        // Social Login
        function socialLogin(provider) {
            alert(`Social login with ${provider} - Coming soon!`);
            // Implement OAuth flow here
        }

        // Initialize
        window.addEventListener('DOMContentLoaded', () => {
            createParticles();
            checkAuth();
        });
    </script>
</body>
</html>
