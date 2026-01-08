@extends('doctor.layouts.master')

@section('title', 'Doctor Dashboard - Smart Hospital System')

@section('page-title', "Welcome to Doctor's Portal! 🩺")
@section('page-subtitle', 'Your medical professional account is ready')

@push('styles')
    {{-- Dashboard CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/styles/dashboard.css') }}">

    <style>
        /* ===== Welcome Banner ===== */
        .welcome-banner {
            background: linear-gradient(135deg, #1e88e5, #1565c0);
            color: #fff;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 6px 18px rgba(0,0,0,.12);
        }

        .welcome-actions {
            margin-top: 20px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-light-primary {
            background: #fff;
            color: #1565c0;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-white-outline {
            background: transparent;
            border: 2px solid #fff;
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        /* ===== Stats ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff;
            padding: 22px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 14px rgba(0,0,0,.08);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 28px rgba(0,0,0,.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.patients { background: #e3f2fd; color: #1976d2; }
        .stat-icon.appointments { background: #e8f5e9; color: #2e7d32; }
        .stat-icon.prescriptions { background: #f3e5f5; color: #8e24aa; }

        /* ===== Empty State ===== */
        .empty-state {
            background: #fff;
            border-radius: 14px;
            padding: 40px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 4px 14px rgba(0,0,0,.08);
        }

        .empty-icon {
            font-size: 48px;
            color: #bdbdbd;
            margin-bottom: 15px;
        }

        /* ===== Quick Actions ===== */
        .quick-actions {
            background: #fff;
            padding: 26px;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0,0,0,.08);
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 16px;
            margin-top: 20px;
        }

        .action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #eee;
            text-decoration: none;
            color: #333;
            transition: all .2s ease;
        }

        .action-btn:hover {
            background: #f8fbff;
            border-color: #1976d2;
            color: #1976d2;
        }
    </style>
@endpush

@section('content')

    {{-- Welcome Banner --}}
    <div class="welcome-banner">
        <h2>Welcome to Smart Hospital System! 👨‍⚕️</h2>
        <p>
            Your medical professional account has been created.
            Complete your profile and set availability to start seeing patients.
        </p>

        <div class="welcome-actions">
            <a href="{{ route('doctor.profile') }}" class="btn-light-primary">
                <i class="fas fa-user-md"></i> Complete Profile
            </a>

            <a href="{{ route('doctor.availability') }}" class="btn-white-outline">
                <i class="fas fa-clock"></i> Set Availability
            </a>

            @if(empty($stats['has_availability']))
                <span style="
                    background:#ffebee;
                    color:#c62828;
                    padding:6px 14px;
                    border-radius:20px;
                    font-size:13px;
                    display:flex;
                    align-items:center;
                ">
                    ⚠ Availability not set
                </span>
            @endif
        </div>
    </div>

    {{-- Stats --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon patients">
                <i class="fas fa-user-injured"></i>
            </div>
            <div>
                <h3>{{ $stats['total_patients'] ?? 0 }}</h3>
                <p>Total Patients</p>
                <small class="text-muted">
                    {{ ($stats['total_patients'] ?? 0) > 0 ? 'Patients registered' : 'No patients yet' }}
                </small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon appointments">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div>
                <h3>{{ $stats['today_appointments'] ?? 0 }}</h3>
                <p>Today's Appointments</p>
                <small class="text-muted">
                    {{ ($stats['today_appointments'] ?? 0) > 0 ? 'Scheduled today' : 'No appointments today' }}
                </small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon prescriptions">
                <i class="fas fa-prescription"></i>
            </div>
            <div>
                <h3>{{ $stats['total_prescriptions'] ?? 0 }}</h3>
                <p>Prescriptions</p>
                <small class="text-muted">
                    {{ ($stats['total_prescriptions'] ?? 0) > 0 ? 'Prescriptions written' : 'Start writing prescriptions' }}
                </small>
            </div>
        </div>
    </div>

    {{-- Empty Queue --}}
    <div class="empty-state">
        <div class="empty-icon">
            <i class="fas fa-users-slash"></i>
        </div>
        <h4>No Patients in Queue</h4>
        <p>Your patient queue will appear once appointments are scheduled.</p>

        <a href="{{ route('doctor.availability') }}" class="btn btn-primary">
            Set Your Availability
        </a>
    </div>

    {{-- Quick Actions --}}
    <div class="quick-actions">
        <h3>Get Started</h3>

        <div class="actions-grid">
            <a href="{{ route('doctor.profile') }}" class="action-btn">
                <i class="fas fa-user-md"></i>
                <span>Doctor Profile</span>
            </a>

            <a href="{{ route('doctor.schedule') }}" class="action-btn">
                <i class="fas fa-clock"></i>
                <span>Set Schedule</span>
            </a>

            <a href="{{ route('doctor.prescriptions') }}" class="action-btn">
                <i class="fas fa-prescription"></i>
                <span>Prescriptions</span>
            </a>

            <a href="{{ route('doctor.appointments') }}" class="action-btn">
                <i class="fas fa-calendar-check"></i>
                <span>Appointments</span>
            </a>

            <a href="{{ route('doctor.patients') }}" class="action-btn">
                <i class="fas fa-users"></i>
                <span>My Patients</span>
            </a>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script>
        console.log('Doctor Dashboard Loaded Successfully');
    </script>
@endpush
