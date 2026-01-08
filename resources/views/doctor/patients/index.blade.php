@extends('doctor.layouts.master')

@section('title', 'My Patients - Doctor Portal')

@section('page-title', 'My Patients')
@section('page-subtitle', 'Manage your patients and their records')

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
    
    .header-left h2 {
        font-size: 1.75rem;
        color: #1f2937;
        margin-bottom: 5px;
    }
    
    .header-left p {
        color: #6b7280;
        font-size: 0.95rem;
        margin-bottom: 0;
    }
    
    .btn-add {
        background: #3b82f6;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        border: none;
        cursor: pointer;
    }
    
    .search-section {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 25px;
    }
    
    .search-grid {
        display: grid;
        grid-template-columns: 1fr 200px;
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
    
    /* Table Styles */
    .patients-table {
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
    
    /* Status Badge */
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
    
    /* Actions */
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .btn-icon {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: 1px solid #d1d5db;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #6b7280;
    }
    
    .btn-icon:hover {
        background: #f3f4f6;
    }
    
    .btn-view:hover {
        color: #3b82f6;
        border-color: #3b82f6;
    }
    
    .btn-edit:hover {
        color: #f59e0b;
        border-color: #f59e0b;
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
    
    /* Patient Info */
    .patient-name {
        font-weight: 600;
        color: #1f2937;
    }
    
    .patient-id {
        color: #6b7280;
        font-size: 12px;
        margin-top: 2px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-left">
            <h2>My Patients</h2>
            <p>Manage your patients and their records</p>
        </div>
        <button class="btn-add">
            <i class="fas fa-plus"></i> Add New Patient
        </button>
    </div>
    
    <!-- Search Section -->
    <div class="search-section">
        <div class="search-grid">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" class="search-input" placeholder="Search patients by name or ID...">
            </div>
            <select class="filter-select">
                <option>All Patients</option>
                <option>Active</option>
                <option>Inactive</option>
            </select>
        </div>
    </div>
    
    <!-- Patients Table -->
    <div class="patients-table">
        <div class="table-header">
            <h3>Patient List</h3>
        </div>
        
        @if(isset($patients) && $patients->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Patient ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Phone</th>
                    <th>Last Visit</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patients as $patient)
                <tr>
                    <td>
    <span class="fw-bold" style="color: #2563eb;">{{ $patient->patient_id ?? 'ID-' . $patient->id }}</span>
</td>   
                   <td>
    <div class="patient-name">{{ $patient->user->name ?? 'Unknown Patient' }}</div>
</td>
                    <td>
                        @if($patient->dob)
                            {{ \Carbon\Carbon::parse($patient->dob)->age }} years
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $patient->gender ?? 'N/A' }}</td>
                    <td>{{ $patient->phone ?? 'N/A' }}</td>
                    <td>
                        @if($patient->updated_at)
                            {{ $patient->updated_at->format('M d, Y') }}
                        @else
                            Never
                        @endif
                    </td>
                    <td>
                        <span class="status-badge status-active">Active</span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-icon btn-view" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-icon btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-users"></i>
            </div>
            <h4>No Patients Yet</h4>
            <p>Start by adding your first patient</p>
            <button class="btn-add">
                <i class="fas fa-user-plus"></i> Add First Patient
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
<script>
    console.log('Patients page loaded');
    
    // Simple search functionality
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
    
    // Filter functionality
    document.querySelector('.filter-select').addEventListener('change', function(e) {
        const filterValue = e.target.value;
        // يمكن إضافة منطق التصفية هنا
        console.log('Filter changed to:', filterValue);
    });
</script>
@endpush