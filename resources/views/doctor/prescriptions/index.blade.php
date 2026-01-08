@extends('doctor.layouts.master')

@section('title', 'Prescriptions - Doctor Portal')

@section('page-title', 'My Prescriptions')
@section('page-subtitle', 'Create and manage prescriptions')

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
    
    .btn-warning {
        background: #f59e0b;
        color: white;
    }
    
    .btn-secondary {
        background: #6b7280;
        color: white;
    }
    
    .btn-add {
        background: #8b5cf6;
        color: white;
    }
    
    /* Search & Filter */
    .search-section {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 25px;
    }
    
    .search-grid {
        display: grid;
        grid-template-columns: 1fr 200px 150px;
        gap: 15px;
        align-items: center;
    }
    
    .search-box {
        position: relative;
    }
    
    .search-box i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
    }
    
    .search-input {
        width: 100%;
        padding: 12px 15px 12px 45px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
    }
    
    .filter-select {
        padding: 12px 15px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: white;
        font-size: 14px;
        width: 100%;
    }
    
    /* Prescriptions Table */
    .prescriptions-table {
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
    
    .status-active {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-completed {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .status-expired {
        background: #fee2e2;
        color: #991b1b;
    }
    
    /* Patient & Doctor Info */
    .patient-info, .doctor-info {
        display: flex;
        flex-direction: column;
    }
    
    .patient-name, .doctor-name {
        font-weight: 600;
        color: #1f2937;
    }
    
    .patient-id, .doctor-id {
        color: #6b7280;
        font-size: 12px;
        margin-top: 2px;
    }
    
    /* Medication Info */
    .medication-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    
    .medication-name {
        font-weight: 600;
        color: #1f2937;
    }
    
    .medication-dosage {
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
    
    .btn-view {
        background: #0ea5e9;
        color: white;
    }
    
    .btn-print {
        background: #6366f1;
        color: white;
    }
    
    .btn-renew {
        background: #10b981;
        color: white;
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
    
    /* Date Badge */
    .date-badge {
        display: inline-block;
        padding: 4px 10px;
        background: #f3f4f6;
        color: #374151;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
    }
    
    /* Instructions */
    .instructions {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #6b7280;
        font-size: 13px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-left">
            <h1>My Prescriptions</h1>
            <p>Create and manage prescriptions for your patients</p>
        </div>
        <div class="header-actions">
            <a href="#" class="btn btn-add">
                <i class="fas fa-plus"></i> New Prescription
            </a>
            <button class="btn btn-secondary">
                <i class="fas fa-file-export"></i> Export
            </button>
        </div>
    </div>
    
    <!-- Search Section -->
    <div class="search-section">
        <div class="search-grid">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" class="search-input" placeholder="Search by patient name or medication...">
            </div>
            <select class="filter-select">
                <option>All Status</option>
                <option>Active</option>
                <option>Completed</option>
                <option>Expired</option>
            </select>
            <select class="filter-select">
                <option>All Time</option>
                <option>Last 7 days</option>
                <option>This Month</option>
                <option>Last 3 Months</option>
            </select>
        </div>
    </div>
    
    <!-- Prescriptions Table -->
    <div class="prescriptions-table">
       <div class="table-header">
    <h3>Prescription List</h3>
    <p style="color: #6b7280; margin-top: 5px; font-size: 14px;">
        @if(isset($prescriptions) && $prescriptions->count() > 0)
            Total: {{ $prescriptions->count() }} prescriptions
        @else
            No prescriptions found
        @endif
    </p>
</div>

@if(isset($prescriptions) && $prescriptions->count() > 0)
<table>
    <!-- ... -->
</table>
@else
<div class="empty-state">
    <!-- ... -->
</div>
@endif
        
        @if(isset($prescriptions) && $prescriptions->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Prescription ID</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Medication</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prescriptions as $prescription)
                <tr>
                    <td>
                        <div>#{{ $prescription->id }}</div>
                        <div class="patient-id">RX-{{ str_pad($prescription->id, 4, '0', STR_PAD_LEFT) }}</div>
                    </td>
                    <td>
                        <div class="patient-info">
                            <span class="patient-name">
                                {{ $prescription->patient->name ?? 'Unknown Patient' }}
                            </span>
                            <span class="patient-id">
                                @if($prescription->patient)
                                    PID-{{ str_pad($prescription->patient->id, 4, '0', STR_PAD_LEFT) }}
                                @endif
                            </span>
                        </div>
                    </td>
                    <td>
                        <div class="doctor-info">
                            <span class="doctor-name">
                                {{ $prescription->doctor->name ?? 'Dr. Unknown' }}
                            </span>
                            <span class="doctor-id">
                                @if($prescription->doctor)
                                    DR-{{ str_pad($prescription->doctor->id, 4, '0', STR_PAD_LEFT) }}
                                @endif
                            </span>
                        </div>
                    </td>
                    <td>
                        <div class="medication-info">
                            <span class="medication-name">
                                {{ $prescription->medication_name ?? 'Unknown Medication' }}
                            </span>
                            <span class="medication-dosage">
                                {{ $prescription->dosage ?? 'N/A' }}
                            </span>
                            @if($prescription->instructions)
                            <span class="instructions" title="{{ $prescription->instructions }}">
                                {{ Str::limit($prescription->instructions, 30) }}
                            </span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="date-badge">
                            @if($prescription->created_at)
                                {{ $prescription->created_at->format('M d, Y') }}
                            @else
                                N/A
                            @endif
                        </span>
                    </td>
                    <td>
                        @php
                            $status = $prescription->status ?? 'active';
                        @endphp
                        <span class="status-badge status-{{ $status }}">
                            {{ ucfirst($status) }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-view btn-sm" onclick="viewPrescription({{ $prescription->id }})">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="btn btn-print btn-sm" onclick="printPrescription({{ $prescription->id }})">
                                <i class="fas fa-print"></i> Print
                            </button>
                            @if($status === 'active')
                            <button class="btn btn-renew btn-sm" onclick="renewPrescription({{ $prescription->id }})">
                                <i class="fas fa-redo"></i> Renew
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
                <i class="fas fa-prescription-bottle-alt"></i>
            </div>
            <h4>No Prescriptions Yet</h4>
            <p>Start by creating your first prescription</p>
            <a href="#" class="btn btn-add">
                <i class="fas fa-plus"></i> Create First Prescription
            </a>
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
    console.log('Prescriptions page loaded');
    
    // Search functionality
    document.querySelector('.search-input').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    
    // Prescription actions
    function viewPrescription(id) {
        console.log('Viewing prescription:', id);
        alert('Prescription details would open here.\nID: ' + id);
        // In real app: window.location.href = `/doctor/prescriptions/${id}`;
    }
    
    function printPrescription(id) {
        console.log('Printing prescription:', id);
        alert('Print dialog would open here for prescription ' + id);
        // In real app: window.open(`/doctor/prescriptions/${id}/print`, '_blank');
    }
    
    function renewPrescription(id) {
        if (confirm('Create a renewal for this prescription?')) {
            console.log('Renewing prescription:', id);
            alert('Prescription renewal created!');
            // In real app: AJAX request to renew
        }
    }
    
    // Filter functionality
    document.querySelectorAll('.filter-select').forEach(select => {
        select.addEventListener('change', function(e) {
            console.log('Filter changed:', e.target.value);
            // In real app: AJAX request to filter prescriptions
        });
    });
</script>
@endpush