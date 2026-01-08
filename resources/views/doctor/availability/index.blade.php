@extends('doctor.layouts.master')

@section('title', 'Set Availability - Doctor Portal')

@section('page-title', 'Set Availability')
@section('page-subtitle', 'Manage your availability and time off')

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
    
    /* Availability Grid */
    .availability-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .availability-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        padding: 25px;
        border: 1px solid #e5e7eb;
        transition: transform 0.2s;
    }
    
    .availability-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    }
    
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1f2937;
    }
    
    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .status-available {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-unavailable {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .status-emergency {
        background: #fef3c7;
        color: #92400e;
    }
    
    /* Card Content */
    .card-content {
        margin-bottom: 20px;
    }
    
    .card-content p {
        color: #6b7280;
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 15px;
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
        transition: all 0.2s;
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
    
    .btn-success:hover {
        background: #059669;
    }
    
    .btn-danger {
        background: #ef4444;
        color: white;
    }
    
    .btn-danger:hover {
        background: #dc2626;
    }
    
    .btn-secondary {
        background: #6b7280;
        color: white;
    }
    
    .btn-secondary:hover {
        background: #4b5563;
    }
    
    /* Form Styles */
    .form-section {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        padding: 25px;
        margin-bottom: 30px;
        border: 1px solid #e5e7eb;
    }
    
    .section-title {
        font-size: 1.25rem;
        color: #1f2937;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f3f4f6;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        display: block;
        font-size: 0.875rem;
        color: #374151;
        margin-bottom: 8px;
        font-weight: 500;
    }
    
    .form-input {
        width: 100%;
        padding: 12px 15px;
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
    
    textarea.form-input {
        min-height: 100px;
        resize: vertical;
    }
    
    /* Unavailable List */
    .unavailable-list {
        margin-top: 20px;
    }
    
    .unavailable-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
        background: #f9fafb;
        border-radius: 8px;
        margin-bottom: 10px;
        border-left: 4px solid #ef4444;
    }
    
    .unavailable-details strong {
        display: block;
        color: #1f2937;
        margin-bottom: 4px;
    }
    
    .unavailable-details small {
        color: #6b7280;
        font-size: 0.875rem;
    }
    
    /* Action Buttons */
    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 30px;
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
    
    /* Emergency Notice */
    .emergency-notice {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 15px;
        background: #fef3c7;
        border-radius: 8px;
        margin-top: 20px;
        border-left: 4px solid #f59e0b;
    }
    
    .emergency-notice i {
        color: #d97706;
        font-size: 1.2rem;
    }
    
    .emergency-notice p {
        color: #92400e;
        margin: 0;
        font-size: 0.95rem;
    }
    
    /* Empty State */
    .empty-list {
        text-align: center;
        padding: 30px 20px;
        background: #f9fafb;
        border-radius: 8px;
        color: #6b7280;
        font-size: 0.95rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .availability-grid {
            grid-template-columns: 1fr;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-left">
            <h1>Set Availability</h1>
            <p>Manage your availability and time off</p>
        </div>
        <div class="header-actions">
            <button class="btn btn-primary" onclick="saveAvailability()">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </div>
    </div>
    
    <!-- Current Status -->
    <div class="availability-section">
        <h3 class="section-title">Current Status</h3>
        <div class="availability-grid">
            <div class="availability-card">
                <div class="card-header">
                    <span class="card-title">Overall Availability</span>
                    <span class="status-badge" id="overall-status-badge">
                        <i class="fas fa-check-circle"></i> Available
                    </span>
                </div>
                <div class="card-content">
                    <p id="availability-text">
                        You are currently accepting new appointments.
                    </p>
                </div>
                <button class="btn btn-danger" id="availability-btn" onclick="toggleAvailability()">
                    <i class="fas fa-pause"></i> Set Unavailable
                </button>
            </div>
            
            <div class="availability-card">
                <div class="card-header">
                    <span class="card-title">Emergency Cases</span>
                    <span class="status-badge status-emergency">
                        <i class="fas fa-ambulance"></i> Always Available
                    </span>
                </div>
                <div class="card-content">
                    <p>Emergency cases will always be accepted regardless of availability status.</p>
                    <div class="emergency-notice">
                        <i class="fas fa-exclamation-triangle"></i>
                        <p>Emergency contact: +970 59 123 4567</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Time Off / Unavailable Dates -->
    <div class="form-section">
        <h3 class="section-title">Time Off / Unavailable Dates</h3>
        
        <div class="form-group">
            <label class="form-label">Add Unavailable Date</label>
            <input type="date" class="form-input" id="unavailable-date" 
                   min="{{ date('Y-m-d') }}">
        </div>
        
        <div class="form-group">
            <label class="form-label">Reason for Unavailability (Optional)</label>
            <textarea class="form-input" id="unavailable-reason" 
                      placeholder="e.g., Vacation, Conference, Personal Day..."></textarea>
        </div>
        
        <button class="btn btn-danger" onclick="addUnavailableDate()">
            <i class="fas fa-plus"></i> Add Unavailable Date
        </button>
        
        <div class="unavailable-list" id="unavailable-list">
            <!-- Unavailable dates will be loaded here -->
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="action-buttons">
        <button class="btn btn-success" onclick="saveAvailability()">
            <i class="fas fa-save"></i> Save Availability Settings
        </button>
        <button class="btn btn-secondary" onclick="resetAvailability()">
            <i class="fas fa-redo"></i> Reset to Default
        </button>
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
    // Load availability settings
    function loadAvailability() {
        const availability = JSON.parse(localStorage.getItem('doctorAvailability')) || {
            status: 'available',
            unavailableDates: []
        };
        
        // Update overall status
        const statusBadge = document.getElementById('overall-status-badge');
        const textElement = document.getElementById('availability-text');
        const btnElement = document.getElementById('availability-btn');
        
        if (availability.status === 'unavailable') {
            statusBadge.className = 'status-badge status-unavailable';
            statusBadge.innerHTML = '<i class="fas fa-times-circle"></i> Unavailable';
            textElement.textContent = 'You are currently not accepting new appointments.';
            btnElement.innerHTML = '<i class="fas fa-play"></i> Set Available';
            btnElement.className = 'btn btn-success';
        } else {
            statusBadge.className = 'status-badge status-available';
            statusBadge.innerHTML = '<i class="fas fa-check-circle"></i> Available';
            textElement.textContent = 'You are currently accepting new appointments.';
            btnElement.innerHTML = '<i class="fas fa-pause"></i> Set Unavailable';
            btnElement.className = 'btn btn-danger';
        }
        
        // Load unavailable dates
        const list = document.getElementById('unavailable-list');
        list.innerHTML = '';
        
        if (availability.unavailableDates.length === 0) {
            list.innerHTML = `
                <div class="empty-list">
                    <i class="fas fa-calendar-check fa-2x" style="color: #d1d5db; margin-bottom: 10px;"></i>
                    <p>No unavailable dates scheduled</p>
                </div>
            `;
            return;
        }
        
        availability.unavailableDates.forEach((item, index) => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'unavailable-item';
            itemDiv.innerHTML = `
                <div class="unavailable-details">
                    <strong>${formatDate(item.date)}</strong>
                    ${item.reason ? `<small>${item.reason}</small>` : ''}
                </div>
                <button class="btn btn-secondary btn-small" onclick="removeUnavailableDate(${index})">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            list.appendChild(itemDiv);
        });
    }
    
    // Format date for display
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        });
    }
    
    // Toggle availability status
    function toggleAvailability() {
        const availability = JSON.parse(localStorage.getItem('doctorAvailability')) || {
            status: 'available',
            unavailableDates: []
        };
        
        const currentStatus = availability.status;
        const newStatus = currentStatus === 'available' ? 'unavailable' : 'available';
        
        availability.status = newStatus;
        localStorage.setItem('doctorAvailability', JSON.stringify(availability));
        
        loadAvailability();
        
        // Show notification
        const message = newStatus === 'unavailable' 
            ? 'You are now set as unavailable for new appointments.' 
            : 'You are now set as available for new appointments.';
        
        showNotification(message, newStatus === 'unavailable' ? 'warning' : 'success');
    }
    
    // Add unavailable date
    function addUnavailableDate() {
        const dateInput = document.getElementById('unavailable-date');
        const reasonInput = document.getElementById('unavailable-reason');
        
        const date = dateInput.value;
        const reason = reasonInput.value.trim();
        
        if (!date) {
            showNotification('Please select a date.', 'error');
            dateInput.focus();
            return;
        }
        
        const availability = JSON.parse(localStorage.getItem('doctorAvailability')) || {
            status: 'available',
            unavailableDates: []
        };
        
        // Check if date already exists
        const exists = availability.unavailableDates.some(item => item.date === date);
        if (exists) {
            showNotification('This date is already marked as unavailable.', 'error');
            return;
        }
        
        availability.unavailableDates.push({ 
            date, 
            reason: reason || 'No reason provided' 
        });
        
        // Sort dates
        availability.unavailableDates.sort((a, b) => new Date(a.date) - new Date(b.date));
        
        localStorage.setItem('doctorAvailability', JSON.stringify(availability));
        
        // Clear inputs
        dateInput.value = '';
        reasonInput.value = '';
        
        loadAvailability();
        showNotification('Unavailable date added successfully.', 'success');
    }
    
    // Remove unavailable date
    function removeUnavailableDate(index) {
        const availability = JSON.parse(localStorage.getItem('doctorAvailability')) || {
            status: 'available',
            unavailableDates: []
        };
        
        if (confirm('Are you sure you want to remove this unavailable date?')) {
            availability.unavailableDates.splice(index, 1);
            localStorage.setItem('doctorAvailability', JSON.stringify(availability));
            loadAvailability();
            showNotification('Unavailable date removed.', 'info');
        }
    }
    
    // Save availability settings
    function saveAvailability() {
        const availability = JSON.parse(localStorage.getItem('doctorAvailability')) || {
            status: 'available',
            unavailableDates: []
        };
        
        // في تطبيق حقيقي، هنا راح يكون AJAX request للـ server
        console.log('Saving availability:', availability);
        
        showNotification('Availability settings saved successfully!', 'success');
        
        // Simulate API call
        setTimeout(() => {
            // يمكن إضافة منطق حقيقي هنا
        }, 500);
    }
    
    // Reset availability
    function resetAvailability() {
        if (confirm('Are you sure you want to reset all availability settings? This will remove all unavailable dates.')) {
            const defaultAvailability = {
                status: 'available',
                unavailableDates: []
            };
            
            localStorage.setItem('doctorAvailability', JSON.stringify(defaultAvailability));
            loadAvailability();
            showNotification('Availability settings reset to default.', 'info');
        }
    }
    
    // Show notification
    function showNotification(message, type) {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.custom-notification');
        existingNotifications.forEach(notification => notification.remove());
        
        // Create notification element
        const notification = document.createElement('div');
        notification.className = 'custom-notification';
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: ${getNotificationColor(type)};
            color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 1000;
            animation: slideIn 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        `;
        
        const icon = getNotificationIcon(type);
        notification.innerHTML = `
            <i class="fas fa-${icon}"></i>
            <span>${message}</span>
        `;
        
        document.body.appendChild(notification);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    // Helper functions for notifications
    function getNotificationColor(type) {
        switch(type) {
            case 'success': return '#10b981';
            case 'error': return '#ef4444';
            case 'warning': return '#f59e0b';
            case 'info': return '#3b82f6';
            default: return '#6b7280';
        }
    }
    
    function getNotificationIcon(type) {
        switch(type) {
            case 'success': return 'check-circle';
            case 'error': return 'exclamation-circle';
            case 'warning': return 'exclamation-triangle';
            case 'info': return 'info-circle';
            default: return 'bell';
        }
    }
    
    // Add CSS animations for notifications
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
    
    // Set minimum date to today
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('unavailable-date').min = today;
        
        // Load availability data
        loadAvailability();
    });
</script>
@endpush