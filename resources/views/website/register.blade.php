<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Smart Hospital System</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{asset('website/styles/main.css')}}">
    <link rel="stylesheet" href="{{asset('website/styles/auth.css')}}">

    <style>
        .nav-link.active {
            color: var(--primary);
            font-weight: bold;
            border-bottom: 2px solid var(--primary);
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <div class="container">
            <nav class="navbar">

                <a href="{{ route('website.index') }}" class="logo">
                    <div class="logo-icon">🏥</div>
                    <div class="logo-text">SmartHospital</div>
                </a>

                <div class="nav-links">

                    <a href="{{ route('website.index') }}#home" class="nav-link">Home</a>

                    <a href="{{ route('website.index') }}#features" class="nav-link">Features</a>

                    <a href="{{ route('website.index') }}#roles" class="nav-link">For Users</a>

                </div>

                <div class="auth-buttons">
                    <a href="{{route('website.login')}}" class="btn btn-outline">Login</a>
                </div>

                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>

            </nav>
        </div>
    </header>


    <!-- REGISTER SECTION -->
    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-card">

                    <h2>Create Your Account</h2>
                    <p>Join Smart Hospital System today</p>

                    <form class="auth-form" id="registerForm">

                        <div class="form-group">
                            <label for="fullName">Full Name</label>
                            <input type="text" id="fullName" name="fullName" required placeholder="Enter your full name">
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required placeholder="Enter your email">
                        </div>

                        <div class="form-group">
                            <label for="userType">I am a *</label>
                            <select id="userType" name="userType" required onchange="checkUserType()">
                                <option value="">Select your role</option>
                                <option value="patient">Patient</option>
                                <option value="Doctor" disabled>Doctor</option>
                                <option value="hospital_staff" disabled>Hospital Staff</option>
                            </select>
                            <div class="form-hint" id="roleHint">
                                Only patient self-registration is available
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required placeholder="Create a password">
                        </div>

                        <div class="form-group">
                            <label for="confirmPassword">Confirm Password</label>
                            <input type="password" id="confirmPassword" name="confirmPassword" required placeholder="Confirm your password">
                        </div>

                        <div class="form-options">
                            <label class="checkbox">
                                <input type="checkbox" name="terms" required>
                                <span>
                                    I agree to the 
                                    <a href="#">Terms of Service</a> 
                                    and 
                                    <a href="#">Privacy Policy</a>
                                </span>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary btn-full">Create Account</button>
                    </form>

                    <!-- INFO CARDS -->
                    <div class="registration-info">
                        <h4><i class="fas fa-info-circle"></i> Account Registration Information</h4>

                        <div class="info-cards">

                            <div class="info-card patient-card">
                                <div class="info-icon"><i class="fas fa-user-injured"></i></div>
                                <h5>Patient Accounts</h5>
                                <p>Self-registration available for patients.</p>
                                <div class="info-features">
                                    <span><i class="fas fa-check"></i> Self-registration</span>
                                    <span><i class="fas fa-check"></i> Instant access</span>
                                    <span><i class="fas fa-check"></i> Full patient features</span>
                                </div>
                            </div>

                            <div class="info-card staff-card">
                                <div class="info-icon"><i class="fas fa-user-md"></i></div>
                                <h5>Doctors</h5>
                                <p>Requires admin approval.</p>
                                <div class="info-features">
                                    <span><i class="fas fa-lock"></i> Admin Verified</span>
                                </div>
                                <a href="contact.html" class="btn btn-outline btn-small">
                                    <i class="fas fa-envelope"></i> Contact Administration
                                </a>
                            </div>

                            <div class="info-card admin-card">
                                <div class="info-icon"><i class="fas fa-user-tie"></i></div>
                                <h5>Hospital Staff</h5>
                                <p>Created internally by administration only.</p>
                                <div class="info-features">
                                    <span><i class="fas fa-cog"></i> Internal creation</span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="auth-footer">
                        <p>Already have an account? 
                            <a href="{{route('website.login')}}">Sign in here</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <footer></footer>


    <!-- JS -->
    <script>
        document.getElementById('registerForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const userType = document.getElementById('userType').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            if (password !== confirmPassword) {
                alert('Passwords do not match');
                return;
            }
            if (password.length < 6) {
                alert('Password must be at least 6 characters');
                return;
            }
            if (userType === 'patient') {
                window.location.href = 'dashboard-patient.html';
            }
        });


        function checkUserType() {
            const userType = document.getElementById('userType').value;
            const roleHint = document.getElementById('roleHint');
            const submitBtn = document.querySelector('.btn-full');

            if (userType === 'patient') {
                roleHint.innerHTML = '<i class="fas fa-check-circle"></i> Patient registration available';
                roleHint.style.color = '#10b981';
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-user-plus"></i> Create Account';
            } else {
                roleHint.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Contact admin for staff accounts';
                roleHint.style.color = '#f59e0b';
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-lock"></i> Registration Not Available';
            }
        }
        document.addEventListener('DOMContentLoaded', checkUserType);
    </script>

</body>

</html>
