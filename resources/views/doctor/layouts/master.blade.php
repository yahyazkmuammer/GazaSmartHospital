<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Doctor Dashboard')</title>

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Optional global styles -->
    <link rel="stylesheet" href="{{ asset('assets/styles/main.css') }}">

    <style>
        /* ===== Base ===== */
        body {
            margin: 0;
            padding: 0;
            display: flex;
            font-family: sans-serif;
            background: #f0f2f5;
        }

        /* ===== Sidebar ===== */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(to bottom, #0d47a1, #1976d2, #1e88e5);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        /* ===== GazaSmartHospital Header ===== */
        .sidebar-header {
            height: 60px;
            background: #0b3c91;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 15px;
        }

        .sidebar-title {
            color: #fff;
            font-size: 1.2rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 6px;
        }

        .sidebar-title:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-1px);
        }

        .sidebar-title i {
            font-size: 1.1rem;
            color: #4caf50;
        }

        /* ===== Sidebar Nav ===== */
        .sidebar-nav {
            margin-top: 12px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            margin: 6px 12px;
            color: #eaf2ff;
            text-decoration: none;
            font-size: 15px;
            border-radius: 8px;
            position: relative;
            transition: background 0.2s ease;
            outline: none;
            user-select: none;
        }

        .nav-item i {
            width: 22px;
            margin-right: 14px;
            text-align: center;
            font-size: 16px;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }

        /* ===== Active Button ===== */
        .nav-item.active {
            background: rgba(255,255,255,0.22);
            color: #fff;
        }

        .nav-item.active::before {
            content: "";
            position: absolute;
            left: -12px;
            top: 0;
            height: 100%;
            width: 4px;
            background: #2ecc71;
            border-radius: 0 4px 4px 0;
        }

        /* ===== Logout Button ===== */
        .logout-container {
            margin-top: auto;
            margin-bottom: 20px;
            padding: 0 12px;
        }

        .logout-item {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            margin: 6px 12px;
            color: #ffcccc;
            text-decoration: none;
            font-size: 15px;
            border-radius: 8px;
            position: relative;
            transition: all 0.2s ease;
            outline: none;
            user-select: none;
            border: none;
            background: rgba(255, 255, 255, 0.1);
            width: calc(100% - 24px);
            cursor: pointer;
            font-family: inherit;
            text-align: left;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .logout-item i {
            width: 22px;
            margin-right: 14px;
            text-align: center;
            font-size: 16px;
            color: #ff6b6b;
        }

        .logout-item:hover {
            background: rgba(255, 107, 107, 0.15);
            color: #fff;
            border-color: rgba(255, 107, 107, 0.3);
        }

        .logout-item:hover i {
            color: #ff3838;
        }

        /* تأثير الضغط */
        .logout-item:active {
            transform: translateY(1px);
            background: rgba(255, 107, 107, 0.25);
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* ===== Main Content ===== */
        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
            background: #fff;
            display: flex;
            flex-direction: column;
        }

        /* ===== Header ===== */
        .top-header {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 20px 30px;
        }

        .dashboard-content {
            padding: 30px;
        }

        .top-header h1 {
            margin: 0;
            font-size: 22px;
            line-height: 1.4;
        }

        .top-header p {
            margin: 4px 0 0;
            font-size: 14px;
            color: #6b7280;
        }
    </style>

    @stack('styles')
</head>

<body>

<!-- Sidebar -->
<aside class="sidebar">
    <!-- GazaSmartHospital Title -->
    <div class="sidebar-header">
       <a href="{{ route('index') }}" class="sidebar-title">
            <i class="fas fa-hospital"></i>
            <span>GazaSmartHospital</span>
        </a>
    </div>

    <nav class="sidebar-nav">
        @php
            $currentRoute = request()->route()->getName();
        @endphp
        
        <a href="{{ route('doctor.dashboard') }}" 
           class="nav-item {{ $currentRoute == 'doctor.dashboard' ? 'active' : '' }}">
            <i class="fas fa-home"></i> <span>Dashboard</span>
        </a>

        <a href="{{ route('doctor.patients') }}" 
           class="nav-item {{ $currentRoute == 'doctor.patients' ? 'active' : '' }}">
            <i class="fas fa-user-injured"></i> <span>My Patients</span>
        </a>

        <a href="{{ route('doctor.appointments') }}" 
           class="nav-item {{ $currentRoute == 'doctor.appointments' ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i> <span>Appointments</span>
        </a>

        <a href="{{ route('doctor.prescriptions') }}" 
           class="nav-item {{ $currentRoute == 'doctor.prescriptions' ? 'active' : '' }}">
            <i class="fas fa-prescription"></i> <span>Prescriptions</span>
        </a>

        <a href="{{ route('doctor.profile') }}" 
           class="nav-item {{ $currentRoute == 'doctor.profile' ? 'active' : '' }}">
            <i class="fas fa-user-circle"></i> <span>Profile</span>
        </a>

        <a href="{{ route('doctor.schedule') }}" 
           class="nav-item {{ $currentRoute == 'doctor.schedule' ? 'active' : '' }}">
            <i class="fas fa-clock"></i> <span>Set Schedule</span>
        </a>

        <a href="{{ route('doctor.availability') }}" 
           class="nav-item {{ $currentRoute == 'doctor.availability' ? 'active' : '' }}">
            <i class="fas fa-calendar-alt"></i> <span>Set Availability</span>
        </a>

        <!-- زر Logout -->
        <div class="logout-container">
            <form id="logoutForm" action="{{ route('doctor.logout') }}" method="POST">
                @csrf
                <button type="button" id="logoutBtn" class="logout-item">
                    <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                </button>
            </form>
        </div>
    </nav>
</aside>

<!-- Main -->
<div class="main-content">
    <header class="top-header">
        <h1>@yield('page-title')</h1>
        <p>@yield('page-subtitle')</p>
    </header>

    <main class="dashboard-content">
        @yield('content')
    </main>
</div>

@stack('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const logoutBtn = document.getElementById('logoutBtn');
        const logoutForm = document.getElementById('logoutForm');
        
        logoutBtn.addEventListener('click', function() {
            // إضافة تأثير الضغط
            this.classList.add('active');
            
            // إرسال النموذج
            setTimeout(() => {
                logoutForm.submit();
            }, 300);
        });
    });
</script>

</body>
</html>