@extends('doctor.layouts.master')

@section('title', 'My Profile - Doctor Portal')

@section('page-title', 'My Profile')
@section('page-subtitle', 'Manage your personal and professional information')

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
    
    /* Profile Container */
    .profile-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        overflow: hidden;
        margin-bottom: 30px;
    }
    
    .profile-header {
        background: linear-gradient(135deg, #1e88e5, #1565c0);
        padding: 30px;
        color: white;
        display: flex;
        align-items: center;
        gap: 25px;
    }
    
    .profile-avatar {
        position: relative;
    }
    
    .avatar-circle {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        border: 4px solid white;
    }
    
    .change-photo-btn {
        position: absolute;
        bottom: 0;
        right: 0;
        background: white;
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #1e88e5;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    
    .profile-title h2 {
        margin: 0 0 8px 0;
        font-size: 1.75rem;
        color: white;
    }
    
    .profile-title p {
        margin: 0;
        opacity: 0.9;
        font-size: 1rem;
    }
    
    /* Profile Content */
    .profile-content {
        padding: 30px;
    }
    
    .section-title {
        font-size: 1.25rem;
        color: #1f2937;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f3f4f6;
    }
    
    /* Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }
    
    .info-card {
        background: #f9fafb;
        padding: 20px;
        border-radius: 10px;
        border-left: 4px solid #3b82f6;
    }
    
    .info-group {
        margin-bottom: 15px;
    }
    
    .info-label {
        display: block;
        font-size: 0.875rem;
        color: #6b7280;
        margin-bottom: 4px;
        font-weight: 500;
    }
    
    .info-value {
        display: block;
        font-size: 1rem;
        color: #1f2937;
        font-weight: 500;
    }
    
    /* Edit Mode */
    .edit-mode {
        display: none;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        display: block;
        font-size: 0.875rem;
        color: #374151;
        margin-bottom: 6px;
        font-weight: 500;
    }
    
    .form-input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
        transition: border-color 0.2s;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    /* Buttons */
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
        margin-right: 10px;
        margin-bottom: 10px;
    }
    
    .btn-primary {
        background: #3b82f6;
        color: white;
    }
    
    .btn-primary:hover {
        background: #2563eb;
    }
    
    .btn-secondary {
        background: #6b7280;
        color: white;
    }
    
    .btn-secondary:hover {
        background: #4b5563;
    }
    
    .btn-success {
        background: #10b981;
        color: white;
    }
    
    .btn-danger {
        background: #ef4444;
        color: white;
    }
    
    /* Stats Cards */
    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        text-align: center;
        border: 1px solid #e5e7eb;
    }
    
    .stat-icon {
        font-size: 32px;
        color: #3b82f6;
        margin-bottom: 10px;
    }
    
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 0.875rem;
        color: #6b7280;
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
    
    /* Verification Badge */
    .verification-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        background: #d1fae5;
        color: #065f46;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 10px;
    }
    
    /* Experience Badge */
    .experience-badge {
        display: inline-block;
        padding: 8px 16px;
        background: #fef3c7;
        color: #92400e;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        margin-top: 10px;
    }
</style>
@endpush

@section('content')
@php
    $doctor = isset($doctor) ? $doctor : (auth()->user()->doctorProfile ?? null);
@endphp

<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-left">
            <h1>My Profile</h1>
            <p>Manage your personal and professional information</p>
        </div>
        <div class="header-actions">
            <button class="btn btn-primary" onclick="toggleEditMode()" id="editBtn">
                <i class="fas fa-edit"></i> Edit Profile
            </button>
            <button class="btn btn-secondary" onclick="printProfile()">
                <i class="fas fa-print"></i> Print Profile
            </button>
        </div>
    </div>
    
    <!-- Profile Container -->
    <div class="profile-container">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">
                <div class="avatar-circle">
                    👨‍⚕️
                </div>
                <button class="change-photo-btn" onclick="changeAvatar()">
                    <i class="fas fa-camera"></i>
                </button>
            </div>
            <div class="profile-title">
                <h2 id="displayName">
                    {{ $doctor ? 'Dr. ' . ($doctor->user->name ?? 'Unknown') : 'Dr. Unknown' }}
                </h2>
                <p id="displaySpecialization">
                    {{ $doctor->specialization ?? 'General Medicine' }}
                    <span class="verification-badge">
                        <i class="fas fa-check-circle"></i> Verified Doctor
                    </span>
                </p>
                <div class="experience-badge" id="displayExperience">
                    {{ $doctor->years_of_experience ?? '5' }} years of experience
                </div>
            </div>
        </div>
        
        <!-- Profile Content -->
        <div class="profile-content">
            <!-- View Mode -->
            <div id="viewMode">
                <!-- Personal Information -->
                <h3 class="section-title">Personal Information</h3>
                <div class="info-grid">
                  <div class="info-card">
    <div class="info-group">
        <span class="info-label">License Number</span>
        <span class="info-value" id="viewLicense">
            @if($doctor && $doctor->id)
                MD-{{ str_pad($doctor->id, 4, '0', STR_PAD_LEFT) }}
            @else
                MD-0001
            @endif
        </span>
    </div>
    <div class="info-group">
        <span class="info-label">Department</span>
        <span class="info-value" id="viewDepartment">
            @if($doctor && $doctor->department)
                {{ $doctor->department->name }}
            @else
                General Medicine
            @endif
        </span>
    </div>
    <div class="info-group">
        <span class="info-label">Years of Experience</span>
        <span class="info-value" id="viewExperience">
            {{ $doctor->years_of_experience ?? '5' }} years
        </span>
    </div>
</div>
                </div>
                
                <!-- Professional Stats -->
                <h3 class="section-title">Professional Statistics</h3>
                <div class="stats-cards">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-user-injured"></i>
                        </div>
                        <div class="stat-number" id="statPatients">
                            {{ $stats['total_patients'] ?? 0 }}
                        </div>
                        <div class="stat-label">Total Patients</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-number" id="statAppointments">
                            {{ $stats['today_appointments'] ?? 0 }}
                        </div>
                        <div class="stat-label">Today's Appointments</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-prescription"></i>
                        </div>
                        <div class="stat-number" id="statPrescriptions">
                            {{ $stats['total_prescriptions'] ?? 0 }}
                        </div>
                        <div class="stat-label">Prescriptions</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-number">4.8</div>
                        <div class="stat-label">Average Rating</div>
                    </div>
                </div>
            </div>
            
            <!-- Edit Mode -->
            <div id="editMode" class="edit-mode">
                <h3 class="section-title">Edit Profile Information</h3>
                <form id="profileForm">
                    <div class="info-grid">
                        <div class="info-card">
                            <div class="form-group">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-input" id="editName" 
                                       value="{{ $doctor ? ($doctor->user->name ?? '') : '' }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-input" id="editEmail" 
                                       value="{{ auth()->user()->email ?? '' }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-input" id="editPhone" 
                                       value="{{ $doctor->phone ?? '' }}">
                            </div>
                        </div>
                        
                       <div class="info-card">
    <div class="form-group">
        <label class="form-label">License Number</label>
        <input type="text" class="form-input" id="editLicense" 
               value="@if($doctor && $doctor->id)MD-{{ str_pad($doctor->id, 4, '0', STR_PAD_LEFT) }}@else MD-0001 @endif">
    </div>
    <div class="form-group">
        <label class="form-label">Specialization</label>
        <input type="text" class="form-input" id="editSpecialization" 
               value="{{ $doctor->specialization ?? '' }}">
    </div>
    <div class="form-group">
        <label class="form-label">Years of Experience</label>
        <input type="number" class="form-input" id="editExperience" 
               value="{{ $doctor->years_of_experience ?? '' }}">
    </div>
</div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Biography / About</label>
                        <textarea class="form-input" id="editBio" rows="4" placeholder="Tell patients about your experience and specialties...">
{{ $doctor->bio ?? 'Experienced medical professional dedicated to providing excellent healthcare services.' }}
                        </textarea>
                    </div>
                    
                    <div class="button-group">
                        <button type="button" class="btn btn-success" onclick="saveProfile()">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="toggleEditMode()">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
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
    console.log('Profile page loaded');
    
    // Toggle between view and edit mode
    function toggleEditMode() {
        const viewMode = document.getElementById('viewMode');
        const editMode = document.getElementById('editMode');
        const editBtn = document.getElementById('editBtn');
        
        if (viewMode.style.display === 'none') {
            // Switch to View Mode
            viewMode.style.display = 'block';
            editMode.style.display = 'none';
            editBtn.innerHTML = '<i class="fas fa-edit"></i> Edit Profile';
            editBtn.className = 'btn btn-primary';
        } else {
            // Switch to Edit Mode
            viewMode.style.display = 'none';
            editMode.style.display = 'block';
            editBtn.innerHTML = '<i class="fas fa-eye"></i> View Profile';
            editBtn.className = 'btn btn-secondary';
        }
    }
    
    // Save profile changes
    function saveProfile() {
        // جمع البيانات من الحقول
        const profileData = {
            name: document.getElementById('editName').value,
            email: document.getElementById('editEmail').value,
            phone: document.getElementById('editPhone').value,
            license: document.getElementById('editLicense').value,
            specialization: document.getElementById('editSpecialization').value,
            experience: document.getElementById('editExperience').value,
            bio: document.getElementById('editBio').value
        };
        
        // في تطبيق حقيقي، هنا راح يكون AJAX request
        console.log('Saving profile:', profileData);
        
        // تحديث عرض View Mode
        document.getElementById('viewName').textContent = 'Dr. ' + profileData.name;
        document.getElementById('viewEmail').textContent = profileData.email;
        document.getElementById('viewPhone').textContent = profileData.phone;
        document.getElementById('viewLicense').textContent = profileData.license;
        document.getElementById('viewDepartment').textContent = profileData.specialization;
        document.getElementById('viewExperience').textContent = profileData.experience + ' years';
        
        // تحديث ال Header
        document.getElementById('displayName').textContent = 'Dr. ' + profileData.name;
        document.getElementById('displaySpecialization').textContent = profileData.specialization;
        document.getElementById('displayExperience').textContent = profileData.experience + ' years of experience';
        
        // العودة لـ View Mode
        toggleEditMode();
        
        // رسالة نجاح
        alert('Profile updated successfully!');
        
        // في تطبيق حقيقي:
        // fetch('/doctor/profile', {
        //     method: 'POST',
        //     headers: {
        //         'Content-Type': 'application/json',
        //         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        //     },
        //     body: JSON.stringify(profileData)
        // })
        // .then(response => response.json())
        // .then(data => {
        //     if (data.success) {
        //         alert('Profile updated successfully!');
        //         toggleEditMode();
        //     } else {
        //         alert('Error updating profile: ' + data.message);
        //     }
        // })
        // .catch(error => {
        //     console.error('Error:', error);
        //     alert('Error updating profile');
        // });
    }
    
    // Change avatar (placeholder)
    function changeAvatar() {
        alert('Avatar change functionality would open file picker here.');
        // في تطبيق حقيقي: document.getElementById('avatarInput').click();
    }
    
    // Print profile
    function printProfile() {
        alert('Print functionality would open print dialog here.');
        // في تطبيق حقيقي: window.print();
    }
    
    // Initialize page
    document.addEventListener('DOMContentLoaded', function() {
        // إخفاء Edit Mode افتراضياً
        document.getElementById('editMode').style.display = 'none';
        
        // إذا مافيش دكتور، عرض رسالة
        @if(!$doctor)
            alert('Please complete your doctor profile first.');
        @endif
    });
</script>
@endpush