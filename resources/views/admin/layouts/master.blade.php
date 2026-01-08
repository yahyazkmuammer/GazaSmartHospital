<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Portal - Gaza Smart Hospital')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="{{ asset('assets/styles/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/styles/dashboard.css') }}">

    <style>

        body{
            margin:0;
            padding:0;
            display:flex;
            font-family:sans-serif;
            background:#f0f2f5;
        }

        .sidebar{
            width:250px;
            background:#1e5bb9;
            height:100vh;
            color:#fff;
            position:fixed;
            display:flex;
            flex-direction:column;
            z-index:1000;
        }

        .sidebar-header{
            background:#0d47a1;
            height:60px;
            display:flex;
        }

        .home-link{
            display:flex;
            align-items:center;
            width:100%;
            height:100%;
            padding:0 15px;
            text-decoration:none;
            color:#fff;
        }

        .home-link:hover{ background:rgba(255,255,255,.1); }

        .sidebar-header img{
            width:35px;
            height:35px;
            margin-right:10px;
            object-fit:contain;
            background:#fff;
            border-radius:4px;
            padding:2px;
        }

        .logo-text{ font-size:1.1rem; font-weight:700; white-space:nowrap; }

        .sidebar-nav{ margin-top:10px; flex-grow:1; }

        .nav-item{
            display:flex;
            align-items:center;
            padding:12px 20px;
            color:#fff;
            text-decoration:none;
            transition:.2s;
        }

        .nav-item:hover,
        .nav-item.active{
            background:rgba(255,255,255,.1);
        }

        .nav-item i{
            margin-right:15px;
            width:20px;
            text-align:center;
        }

        .logout-section{
            border-top:1px solid rgba(255,255,255,.1);
            padding-bottom:20px;
        }

        .main-content{
            margin-left:250px;
            width:calc(100% - 250px);
            min-height:100vh;
            background:#fff;
        }

        .top-header{
            background:#fff;
            padding:15px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            border-bottom:1px solid #ddd;
        }

        /* padding أعلى = 1px لمنع انهيار الهامش */
        .dashboard-content{
            padding:0px 35px 30px 35px;
        }

        .dashboard-content h1{
            margin-top:0;
        }

    </style>

    @stack('styles')
</head>
<meta name="csrf-token" content="{{ csrf_token() }}">


<body>

<aside class="sidebar">
    <div class="sidebar-header">
        <a href="{{ url('/') }}" class="home-link">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo">
            <span class="logo-text">GazaSmartHospital</span>
        </a>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ url('/admin') }}" class="nav-item {{ Request::is('admin') ? 'active' : '' }}">
            <i class="fas fa-home"></i> <span>Dashboard</span>
        </a>

        <a href="{{ url('/admin/staff') }}" class="nav-item {{ Request::is('admin/staff*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> <span>Staff Management</span>
        </a>

        <a href="{{ url('/admin/patients') }}" class="nav-item {{ Request::is('admin/patients*') ? 'active' : '' }}">
            <i class="fas fa-user-injured"></i> <span>Patient Records</span>
        </a>

        <a href="{{ url('/admin/profile') }}" class="nav-item {{ Request::is('admin/profile') ? 'active' : '' }}">
            <i class="fas fa-user-circle"></i> <span>Profile</span>
        </a>
    </nav>

   <div class="logout-section">
    <a href="#" class="nav-item" onclick="confirmLogout(event)">
        <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
</div>

</aside>

<div class="main-content">
    <main class="dashboard-content">
        @include('flash::message')
        @yield('content')
    </main>
</div>

@stack('scripts')
<script>
function confirmLogout(e) {
    e.preventDefault();

    if (confirm('هل أنت متأكد أنك تريد تسجيل الخروج؟')) {
        document.getElementById('logout-form').submit();
    }
}
</script>

</body>
</html>
