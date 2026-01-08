@extends('admin.layouts.master')

@push('styles')
<style>

/* ===============================
   Admin Header (Top)
================================ */
.admin-header {
    background: #fff;
    padding: 16px 24px;
    border-radius: 12px;
    margin-bottom: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.admin-header h1 {
    margin: 0;
    font-size: 20px;
    font-weight: 700;
}

.admin-header p {
    margin: 4px 0 0;
    font-size: 14px;
    color: #6b7280;
}

.admin-user {
    display: flex;
    align-items: center;
    gap: 10px;
}

.admin-user .avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #2563eb;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.admin-user span {
    font-size: 13px;
    color: #6b7280;
}

/* ===============================
   Welcome Gradient Banner
================================ */
.welcome-banner {
    background: linear-gradient(135deg, #6a7be7, #8b5fbf);
    color: #fff;
    padding: 26px 30px;          /* مصغّر */
    border-radius: 16px;
    margin-bottom: 30px;
    position: relative;
    overflow: hidden;
}

.welcome-banner::after {
    content: "";
    position: absolute;
    right: -120px;
    top: 0;
    width: 260px;
    height: 100%;
    background: rgba(255,255,255,0.08);
    transform: skewX(-20deg);
}

.welcome-banner h2 {
    margin: 0 0 8px;
    font-size: 22px;             /* كان أكبر */
    font-weight: 700;
}

.welcome-banner p {
    margin: 0 0 18px;
    max-width: 600px;
    font-size: 14px;
    opacity: 0.95;
}

.welcome-actions {
    display: flex;
    gap: 12px;
}

.welcome-actions .btn-primary {
    background: #1e6bf1;
    border: none;
    padding: 9px 18px;
    border-radius: 10px;
}

.welcome-actions .btn-outline-primary {
    color: #1e6bf1;
    border: 2px solid #1e6bf1;
    background: transparent;
    padding: 9px 18px;
    border-radius: 10px;
}

/* ===============================
   Stats Cards
================================ */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 18px;
    margin-bottom: 34px;
}

.stat-card {
    background: #fff;
    border-radius: 14px;
    padding: 18px;               /* مصغّر */
    display: flex;
    gap: 16px;
    align-items: center;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    position: relative;
}

.stat-card::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 4px;
    height: 100%;
}

.stat-card.patients::before { background: #2563eb; }
.stat-card.appointments::before { background: #22c55e; }
.stat-card.doctors::before { background: #f59e0b; }

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 20px;
}

.stat-icon.patients { background: #2563eb; }
.stat-icon.appointments { background: #22c55e; }
.stat-icon.doctors { background: #f59e0b; }

.stat-info h3 {
    margin: 0;
    font-size: 22px;
    font-weight: 700;
}

.stat-info p {
    margin: 2px 0;
    font-size: 14px;
    color: #6b7280;
}

.stat-info span {
    font-size: 13px;
    color: #374151;
}

/* ===============================
   Initial Setup
================================ */
.initial-setup {
    background: #fff;
    padding: 24px;               /* مصغّر */
    border-radius: 18px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
}

.initial-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.initial-header h3 {
    margin: 0;
    font-size: 20px;
}

.initial-header p {
    margin: 0;
    font-size: 14px;
    color: #6b7280;
}

.setup-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 18px;
}

.setup-card {
    border: 2px dashed #dbeafe;
    border-radius: 16px;
    padding: 22px 18px;          /* مصغّر */
    text-align: center;
    text-decoration: none;
    color: #111827;
    transition: all .2s ease;
}

.setup-card:hover {
    background: #f8fafc;
    border-color: #2563eb;
}

.setup-card i {
    font-size: 24px;
    color: #2563eb;
    margin-bottom: 10px;
}

.setup-card span {
    display: block;
    font-weight: 600;
}

</style>
@endpush



@section('content')

<div class="dashboard-content">

    <div class="admin-header">
    <div>
        <h1>Welcome to Admin Portal! 🛠️</h1>
        <p>Your administrator account is ready</p>
    </div>

    <div class="admin-user">
        <div class="avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <strong>{{ auth()->user()->name }}</strong><br>
            <span>System Administrator</span>
        </div>
    </div>
</div>

    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <h2>Welcome to Hospital Management System! 📊</h2>
        <p>
            Your administrator account has been created.
            Start by setting up hospital departments and managing system settings.
        </p>

        <div class="welcome-actions">
            <a href="#" class="btn btn-primary">
                <i class="fas fa-cog"></i> System Setup
            </a>

            <a href="{{ route('admin.patients.create') }}" class="btn btn-outline-primary">
                <i class="fas fa-user-plus"></i> Add Staff
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">

        <div class="stat-card patients">
            <div class="stat-icon patients">
                <i class="fas fa-user-injured"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $totalPatients }}</h3>
                <p>Total Patients</p>
                <span>{{ $activePatients }} active</span>
            </div>
        </div>

        <div class="stat-card appointments">
            <div class="stat-icon appointments">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $todaysAppointments }}</h3>
                <p>Today's Appointments</p>
                <span>No appointments yet</span>
            </div>
        </div>

        <div class="stat-card doctors">
            <div class="stat-icon doctors">
                <i class="fas fa-user-md"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $activeDoctorsCount }}</h3>
                <p>Active Doctors</p>
                <span>{{ $activeDoctorsCount }} available</span>
            </div>
        </div>

    </div>

    <!-- Initial Setup -->
    <div class="initial-setup">
        <div class="initial-header">
            <h3>Initial Setup</h3>
            <p>Configure your hospital management system</p>
        </div>

        <div class="setup-grid">
            <a href="{{ route('admin.departments.index') }}" class="setup-card">
                <i class="fas fa-building"></i>
                <span>Departments</span>
            </a>

           <a href="{{ route('admin.patients.create') }}" class="setup-card">
                <i class="fas fa-user-plus"></i>
                <span>Add Staff</span>
            </a>

            <a href="#" class="setup-card">
                <i class="fas fa-cogs"></i>
                <span>System Settings</span>
            </a>
        </div>
    </div>

</div>

@endsection
