@extends('doctor.layouts.master')

@section('title', 'Appointments - Doctor Portal')

@section('page-title', 'My Appointments')
@section('page-subtitle', 'Manage your patient appointments')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/styles/admin_pages.css') }}">
<style>
    .container-fluid {
        padding: 20px;
    }
    
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .header-left h1 {
        font-size: 1.75rem;
        color: #1f2937;
        margin-bottom: 5px;
    }
    
    .header-left p {
        color: #6b7280;
        font-size: 0.95rem;
        margin-bottom: 0;
    }
    
    .header-actions {
        display: flex;
        gap: 10px;
    }
    
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }
    
    .btn-primary {
        background: #3b82f6;
        color: white;
    }
    
    .btn-primary:hover {
        background: #2563eb;
    }
    
    .btn-success {
        background: #10b981;
        color: white;
    }
    
    .btn-danger {
        background: #ef4444;
        color: white;
    }
    
    .btn-secondary {
        background: #6b7280;
        color: white;
    }
    
    /* Tabs */
    .tabs {
        display: flex;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 25px;
        background: white;
        border-radius: 10px 10px 0 0;
        overflow: hidden;
    }
    
    .tab {
        padding: 15px 25px;
        background: none;
        border: none;
        font-weight: 500;
        color: #6b7280;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        transition: all 0.2s;
    }
    
    .tab:hover {
        color: #374151;
        background: #f9fafb;
    }
    
    .tab.active {
        color: #3b82f6;
        border-bottom-color: #3b82f6;
        background: #f0f9ff;
    }
    
    /* Appointments Table */
    .appointments-table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    
    .table-header {
        background: #f8fafc;
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .table-header h3 {
        margin: 0;
        color: #374151;
        font-size: 1.25rem;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    thead {
        background: #f9fafb;
    }
    
    th {
        padding: 16px 20px;
        text-align: left;
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        font-size: 14px;
    }
    
    td {
        padding: 16px 20px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
        font-size: 14px;
    }
    
    tbody tr:hover {
        background: #f8fafc;
    }
    
    /* Status Badges */
    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .status-scheduled {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .status-completed {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-cancelled {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }
    
    /* Patient Info */
    .patient-info {
        display: flex;
        flex-direction: column;
    }
    
    .patient-name {
        font-weight: 600;
        color: #1f2937;
    }
    
    .patient-id {
        color: #6b7280;
        font-size: 12px;
        margin-top: 2px;
    }
    
    /* Time Slot */
    .time-slot {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .time {
        font-weight: 600;
        color: #1f2937;
    }
    
    .date {
        color: #6b7280;
        font-size: 13px;
    }
    
    /* Actions */
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .btn-sm {
        padding: 6px 12px;
        font-size: 12px;
    }
    
    /* Empty State */
    .empty-state {
        padding: 60px 20px;
        text-align: center;
        background: white;
        border-radius: 10px;
        margin: 20px 0;
    }
    
    .empty-icon {
        font-size: 64px;
        color: #d1d5db;
        margin-bottom: 20px;
    }
    
    .empty-state h4 {
        color: #374151;
        margin-bottom: 10px;
    }
    
    .empty-state p {
        color: #6b7280;
        margin-bottom: 20px;
    }
    
    /* Back Button */
    .back-section {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }
    
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: #6b7280;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
    }
    
    .btn-back:hover {
        background: #4b5563;
    }
    
    /* Appointment Type */
    .appointment-type {
        display: inline-block;
        padding: 4px 10px;
        background: #f3f4f6;
        color: #374151;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-left">
            <h1>My Appointments</h1>
            <p>Manage your patient appointments</p>
        </div>
        <div class="header-actions">
            <button class="btn btn-primary">
                <i class="fas fa-plus"></i> New Appointment
            </button>
            <button class="btn btn-secondary">
                <i class="fas fa-calendar-alt"></i> Calendar View
            </button>
        </div>
    </div>
    
    <!-- Tabs -->
    <div class="tabs">
        <button class="tab active" onclick="filterAppointments('today')">
            <i class="fas fa-calendar-day"></i> Today
        </button>
        <button class="tab" onclick="filterAppointments('upcoming')">
            <i class="fas fa-calendar-week"></i> Upcoming
        </button>
        <button class="tab" onclick="filterAppointments('past')">
            <i class="fas fa-history"></i> Past
        </button>
        <button class="tab" onclick="filterAppointments('all')">
            <i class="fas fa-list"></i> All Appointments
        </button>
    </div>
    
    <!-- Appointments Table -->
    <div class="appointments-table">
        <div class="table-header">
            <h3>Today's Appointments</h3>
            <p style="color: #6b7280; margin-top: 5px; font-size: 14px;">
                {{ now()->format('l, F j, Y') }}
            </p>
        </div>
        
        @if(isset($appointments) && $appointments->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Appointment ID</th>
                    <th>Patient</th>
                    <th>Date & Time</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appointments as $appointment)
                <tr>
                    <td>
                        <div>#{{ $appointment->id }}</div>
                        <div class="patient-id">APT-{{ str_pad($appointment->id, 4, '0', STR_PAD_LEFT) }}</div>
                    </td>
                    <td>
                        <div class="patient-info">
                            <span class="patient-name">
                                {{ $appointment->patient->name ?? 'Unknown Patient' }}
                            </span>
                            <span class="patient-id">
                                @if($appointment->patient)
                                    PID-{{ str_pad($appointment->patient->id, 4, '0', STR_PAD_LEFT) }}
                                @endif
                            </span>
                        </div>
                    </td>
                    <td>
                        <div class="time-slot">
                            <i class="fas fa-clock" style="color: #6b7280;"></i>
                            <div>
                                <div class="time">
                                    @if($appointment->appointment_time)
                                        {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                    @else
                                        N/A
                                    @endif
                                </div>
                                <div class="date">
                                    @if($appointment->appointment_date)
                                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                                    @else
                                        N/A
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="appointment-type">
                            {{ $appointment->type ?? 'Regular Checkup' }}
                        </span>
                    </td>
                    <td>
                        @php
                            $status = $appointment->status ?? 'scheduled';
                        @endphp
                        <span class="status-badge status-{{ $status }}">
                            {{ ucfirst($status) }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            @if($status === 'scheduled')
                                <button class="btn btn-success btn-sm" onclick="completeAppointment({{ $appointment->id }})">
                                    <i class="fas fa-check"></i> Complete
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="cancelAppointment({{ $appointment->id }})">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            @else
                                <button class="btn btn-secondary btn-sm" onclick="viewAppointment({{ $appointment->id }})">
                                    <i class="fas fa-eye"></i> View
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h4>No Appointments Today</h4>
            <p>You have no scheduled appointments for today</p>
            <button class="btn btn-primary">
                <i class="fas fa-plus"></i> Schedule First Appointment
            </button>
        </div>
        @endif
    </div>
    
    <!-- Back Button -->
    <div class="back-section">
        <a href="{{ route('doctor.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Doctor Dashboard
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/script.js') }}"></script>
<script>
    console.log('Appointments page loaded');
    
    // Tab switching
    function filterAppointments(filter) {
        // Remove active class from all tabs
        document.querySelectorAll('.tab').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Add active class to clicked tab
        event.target.classList.add('active');
        
        // In a real app, you would fetch filtered data here
        console.log('Filtering appointments by:', filter);
        
        // Update table header
        const header = document.querySelector('.table-header h3');
        const subheader = document.querySelector('.table-header p');
        
        switch(filter) {
            case 'today':
                header.textContent = "Today's Appointments";
                subheader.textContent = new Date().toLocaleDateString('en-US', { 
                    weekday: 'long', 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });
                break;
            case 'upcoming':
                header.textContent = "Upcoming Appointments";
                subheader.textContent = "Next 7 days";
                break;
            case 'past':
                header.textContent = "Past Appointments";
                subheader.textContent = "Previous appointments";
                break;
            case 'all':
                header.textContent = "All Appointments";
                subheader.textContent = "Complete appointment history";
                break;
        }
    }
    
    // Appointment actions
    function completeAppointment(id) {
        if (confirm('Mark this appointment as completed?')) {
            console.log('Completing appointment:', id);
            // AJAX request to update status
            alert('Appointment marked as completed!');
            location.reload();
        }
    }
    
    function cancelAppointment(id) {
        if (confirm('Are you sure you want to cancel this appointment?')) {
            console.log('Cancelling appointment:', id);
            // AJAX request to update status
            alert('Appointment cancelled!');
            location.reload();
        }
    }
    
    function viewAppointment(id) {
        console.log('Viewing appointment details:', id);
        alert('Appointment details would open here.');
    }
</script>
@endpush