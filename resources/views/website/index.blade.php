<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Smart Hospital' }} - {{ config('app.name') }}</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{asset('website/styles/main.css')}}">

    <style>
        .nav-link.active {
            color: var(--primary);
            font-weight: bold;
            border-bottom: 2px solid var(--primary);
        }
    </style>
</head>

<body>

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
                    <a href="{{ route('website.index') }}#testimonials" class="nav-link">Testimonials</a>
                    <a href="{{ route('website.index') }}#About" class="nav-link">About</a>
                </div>

                <div class="auth-buttons">
                    <a href="{{route('website.login')}}" class="btn btn-outline">Login</a>
                    <a href="{{route('website.register')}}" class="btn btn-primary">Register</a>
                </div>

                <div class="mobile-menu"><i class="fas fa-bars"></i></div>

            </nav>
        </div>
    </header>

    <!-- HOME -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Transforming Healthcare with <span>Smart Technology</span></h1>
                    <p>An integrated hospital management system that streamlines operations, enhances patient care, and connects medical staff with modern tools.</p>

                    <div class="hero-buttons">
                        <a href="{{route('website.register')}}" class="btn btn-primary">Get Started</a>
                        <a href="demo.html" class="btn btn-outline">Watch Demo</a>
                    </div>

                </div>

                <div class="hero-image">
                    <img src="https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=1180&q=80">
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Smart Features</h2>
                <p>Our system solves real healthcare challenges with smart technology</p>
            </div>

            <div class="features-grid">

                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-file-medical"></i></div>
                    <h3>Digital Health Records</h3>
                    <p>Access full patient history instantly.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-calendar-check"></i></div>
                    <h3>Smart Scheduling</h3>
                    <p>Manage appointments effortlessly.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-pills"></i></div>
                    <h3>Pharmacy System</h3>
                    <p>Smart drug tracking and prescriptions.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bell"></i></div>
                    <h3>Notifications</h3>
                    <p>Alerts for tests, results, and checkups.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Secure Access</h3>
                    <p>Role-based secure data protection.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Analytics</h3>
                    <p>Full insight into hospital performance.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- ROLES -->
    <section class="roles" id="roles">
        <div class="container">
            <div class="section-title">
                <h2>Designed For Global Healthcare</h2>
                <p>Tools for doctors, patients, families, and administrators</p>
            </div>

            <div class="roles-grid">

                <div class="role-card">
                    <div class="role-icon"><i class="fas fa-user-md"></i></div>
                    <h3>Medical Staff</h3>
                    <ul class="role-features">
                        <li><i class="fas fa-check"></i> Access to patient files</li>
                        <li><i class="fas fa-check"></i> Electronic prescriptions</li>
                        <li><i class="fas fa-check"></i> Multi-language interface</li>
                    </ul>
                </div>

                <div class="role-card">
                    <div class="role-icon"><i class="fas fa-user-injured"></i></div>
                    <h3>Patients & Families</h3>
                    <ul class="role-features">
                        <li><i class="fas fa-check"></i> Appointment booking</li>
                        <li><i class="fas fa-check"></i> Online health records</li>
                        <li><i class="fas fa-check"></i> Telehealth support</li>
                    </ul>
                </div>

                <div class="role-card">
                    <div class="role-icon"><i class="fas fa-user-tie"></i></div>
                    <h3>Administrators</h3>
                    <ul class="role-features">
                        <li><i class="fas fa-check"></i> Staff management</li>
                        <li><i class="fas fa-check"></i> Compliance tools</li>
                        <li><i class="fas fa-check"></i> Hospital analytics</li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <!-- STATS -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item"><div class="stat-number">150+</div><div class="stat-text">Hospitals</div></div>
                <div class="stat-item"><div class="stat-number">40+</div><div class="stat-text">Countries</div></div>
                <div class="stat-item"><div class="stat-number">2M+</div><div class="stat-text">Patients</div></div>
                <div class="stat-item"><div class="stat-number">98%</div><div class="stat-text">Satisfaction</div></div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS — FULL RESTORED VERSION -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-title"><h2>What Our Users Say</h2></div>

            <div class="testimonial-grid">

                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "The Smart Hospital System has transformed how we deliver care at our facility. 
                        The seamless integration and multilingual support have been game-changers 
                        for our diverse patient population."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">DR</div>
                        <div class="author-info">
                            <h4>Dr. Sarah Johnson</h4>
                            <p>Chief Medical Officer, UK</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "As a patient with chronic conditions, having access to my health records and being able to 
                        schedule appointments online has made managing my health so much easier, no matter where 
                        I am in the world."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">MJ</div>
                        <div class="author-info">
                            <h4>Michael Johnson</h4>
                            <p>Patient, USA</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "Implementing this system across our hospital network in Southeast Asia was seamless. 
                        The localization features and compliance with various international standards 
                        made the transition smooth."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">AL</div>
                        <div class="author-info">
                            <h4>Dr. Amina Lee</h4>
                            <p>Hospital Administrator, Singapore</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ABOUT — FULL RESTORED VERSION -->
    <section class="About" id="About">
        <footer>
            <div class="container">

                <div class="footer-content">

                    <div class="footer-section">
                        <h3>Smart Hospital System</h3>
                        <p>Transforming global healthcare through innovative technology solutions for better patient outcomes and operational excellence.</p>
                    </div>

                    <div class="footer-section">
                        <h3>Quick Links</h3>
                        <ul class="footer-links">
                            <li><a href="{{ route('website.index') }}#home"><i class="fas fa-chevron-right"></i> Home</a></li>
                            <li><a href="{{ route('website.index') }}#features"><i class="fas fa-chevron-right"></i> Features</a></li>
                            <li><a href="{{ route('website.index') }}#roles"><i class="fas fa-chevron-right"></i> For Users</a></li>
                            <li><a href="{{ route('website.index') }}#testimonials"><i class="fas fa-chevron-right"></i> Testimonials</a></li>
                        </ul>
                    </div>

                    <!-- RESTORED Resources Section -->
                    <div class="footer-section">
                        <h3>Resources</h3>
                        <ul class="footer-links">
                            <li><a href="#"><i class="fas fa-chevron-right"></i> Documentation</a></li>
                            <li><a href="#"><i class="fas fa-chevron-right"></i> Help Center</a></li>
                            <li><a href="#"><i class="fas fa-chevron-right"></i> Privacy Policy</a></li>
                            <li><a href="#"><i class="fas fa-chevron-right"></i> Terms of Service</a></li>
                        </ul>
                    </div>

                    <div class="footer-section">
                        <h3>Contact Us</h3>
                        <ul class="footer-links">
                            <li><a href="#"><i class="fas fa-map-marker-alt"></i> Palestine Gaza-Strip </a></li>
                            <li><a href="#"><i class="fas fa-phone"></i> +970 123 456 789 </a></li>
                            <li><a href="#"><i class="fas fa-envelope"></i> info@smarthospital.com</a></li>
                            <li><a href="#"><i class="fas fa-globe"></i> www.smarthospitalsystem.com</a></li>
                        </ul>
                    </div>

                </div>

                <div class="copyright">
                    <p>&copy; 2025 Smart Hospital System. All rights reserved. | Developed by Computer Engineering Team</p>
                </div>

            </div>
        </footer>
    </section>

    <!-- ACTIVE SCRIPT — 100% WORKING -->
 <script>
    const sections = document.querySelectorAll("section[id]");
    const navLinks = document.querySelectorAll(".nav-link");

    function activateLinkOnScroll() {
        let scrollPos = window.scrollY + 200;

        sections.forEach(section => {
            const top = section.offsetTop;
            const height = section.offsetHeight;
            const id = section.getAttribute("id");

            if (scrollPos >= top && scrollPos < top + height) {
                navLinks.forEach(l => l.classList.remove("active"));

                const activeLink = document.querySelector(`.nav-link[href*="#${id}"]`);
                if (activeLink) activeLink.classList.add("active");
            }
        });
    }

    window.addEventListener("scroll", activateLinkOnScroll);
    window.addEventListener("load", activateLinkOnScroll);
</script>


</body>
</html>
