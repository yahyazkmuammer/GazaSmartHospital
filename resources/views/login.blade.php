<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Hospital System</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('assets/styles/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/auth.css') }}">

    <style>
        /* ستايل active للروابط */
        .nav-link.active {
            color: #1e5bb9;
            font-weight: bold;
            border-bottom: 2px solid #1e5bb9;
        }
    </style>
</head>

<body>

    <header>
        <div class="container">
            <nav class="navbar">

                <a href="{{ route('index') }}" class="logo">
                    <div class="logo-icon">🏥</div>
                    <div class="logo-text">SmartHospital</div>
                </a>

                <div class="nav-links">
                    <a href="{{ route('index') }}" class="nav-link">Home</a>
                    <a href="{{ route('index') }}#features" class="nav-link">Features</a>
                    <a href="{{ route('index') }}#roles" class="nav-link">For Users</a>
                </div>

                <div class="auth-buttons">
                    <a href="{{ route('register') }}" class="btn btn-outline">Register</a>
                </div>

                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>

            </nav>
        </div>
    </header>

    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-card">
                    <h2>Welcome Back</h2>
                    <p>Sign in to your account</p>

                    <form class="auth-form" method="POST" action="{{ route('login.submit') }}">

                        @csrf

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required placeholder="Enter your email">
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required placeholder="Enter your password">
                        </div>

                        <div class="form-options">
                            <label class="checkbox">
                                <input type="checkbox" name="remember">
                                <span>Remember me</span>
                            </label>
                            <a href="#" class="forgot-password">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary btn-full">Sign In</button>

                    </form>

                    <div class="auth-footer">
                        <p>Don't have an account? <a href="{{ route('register') }}">Create one here</a></p>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <footer style="text-align: center; padding: 20px; color: #666;">
        <p>&copy; 2025 Smart Hospital System | Computer Engineering Team</p>
    </footer>

    <script>
        document.querySelector('.mobile-menu').addEventListener('click', function() {
            document.querySelector('.nav-links').classList.toggle('active');
        });
    </script>

</body>

</html>