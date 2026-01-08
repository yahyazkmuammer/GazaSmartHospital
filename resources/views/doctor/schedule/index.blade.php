@extends('doctor.layouts.master')

@section('title', 'Set Schedule - Doctor Portal')

@section('page-title', 'Set Schedule')
@section('page-subtitle', 'Configure your weekly working hours')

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
    
    /* Section Header */
    .section-header {
        text-align: center;
        margin-bottom: 30px;
        padding: 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .section-header h3 {
        font-size: 1.5rem;
        color: #1f2937;
        margin-bottom: 8px;
    }
    
    .section-header p {
        color: #6b7280;
        font-size: 1rem;
    }
    
    /* Schedule Grid */
    .schedule-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    /* Day Card */
    .day-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        padding: 20px;
        border: 1px solid #e5e7eb;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .day-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    }
    
    .day-card.disabled {
        opacity: 0.6;
        background: #f9fafb;
    }
    
    .day-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .day-name {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1f2937;
    }
    
    /* Toggle Switch */
    .day-toggle {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 26px;
    }
    
    .day-toggle input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    
    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #d1d5db;
        transition: .4s;
        border-radius: 34px;
    }
    
    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    
    input:checked + .toggle-slider {
        background-color: #10b981;
    }
    
    input:checked + .toggle-slider:before {
        transform: translateX(24px);
    }
    
    /* Time Slots */
    .time-slots {
        margin-bottom: 15px;
    }
    
    .time-slot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px;
        background: #f8fafc;
        border-radius: 8px;
        margin-bottom: 10px;
        border: 1px solid #e5e7eb;
    }
    
    .time-inputs {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
    }
    
    .time-input {
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
        width: 100px;
    }
    
    .time-inputs span {
        color: #6b7280;
        font-size: 14px;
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
    
    .btn-secondary {
        background: #6b7280;
        color: white;
    }
    
    .btn-secondary:hover {
        background: #4b5563;
    }
    
    .btn-small {
        padding: 6px 12px;
        font-size: 12px;
    }
    
    .btn-danger {
        background: #ef4444;
        color: white;
    }
    
    .btn-danger:hover {
        background: #dc2626;
    }
    
    /* Add Slot Button */
    .add-slot-btn {
        width: 100%;
        padding: 10px;
        background: #f3f4f6;
        border: 1px dashed #d1d5db;
        border-radius: 8px;
        color: #6b7280;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 14px;
        margin-top: 10px;
    }
    
    .add-slot-btn:hover {
        background: #e5e7eb;
        border-color: #9ca3af;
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
    
    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        background: white;
        border-radius: 10px;
        margin: 20px 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .empty-icon {
        font-size: 48px;
        color: #d1d5db;
        margin-bottom: 15px;
    }
    
    .empty-state h4 {
        color: #374151;
        margin-bottom: 10px;
    }
    
    .empty-state p {
        color: #6b7280;
        margin-bottom: 20px;
    }
    
    /* Status Indicator */
    .status-indicator {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 15px;
        background: #f0f9ff;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid #3b82f6;
    }
    
    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #10b981;
    }
    
    .status-text {
        font-size: 14px;
        color: #1f2937;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-left">
            <h1>Set Schedule</h1>
            <p>Configure your weekly working hours</p>
        </div>
        <div class="header-actions">
            <button class="btn btn-secondary" onclick="resetSchedule()">
                <i class="fas fa-redo"></i> Reset
            </button>
            <button class="btn btn-primary" onclick="saveSchedule()">
                <i class="fas fa-save"></i> Save Schedule
            </button>
        </div>
    </div>
    
    <!-- Status Indicator -->
    <div class="status-indicator">
        <div class="status-dot"></div>
        <div class="status-text">
            Your schedule is automatically saved as you make changes
        </div>
    </div>
    
    <!-- Section Header -->
    <div class="section-header">
        <h3>Weekly Schedule</h3>
        <p>Set your working days and hours for each day of the week</p>
    </div>
    
    <!-- Schedule Grid -->
    <div class="schedule-grid" id="schedule-grid">
        <!-- Days will be loaded by JavaScript -->
    </div>
    
    <!-- Action Buttons -->
    <div class="action-buttons">
        <button class="btn btn-success" onclick="applyToAll()">
            <i class="fas fa-copy"></i> Apply to All Days
        </button>
        <button class="btn btn-secondary" onclick="clearAll()">
            <i class="fas fa-trash"></i> Clear All
        </button>
        <button class="btn btn-primary" onclick="saveSchedule()">
            <i class="fas fa-save"></i> Save Schedule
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
    // Days of the week
    const days = [
        { id: 'monday', name: 'Monday' },
        { id: 'tuesday', name: 'Tuesday' },
        { id: 'wednesday', name: 'Wednesday' },
        { id: 'thursday', name: 'Thursday' },
        { id: 'friday', name: 'Friday' },
        { id: 'saturday', name: 'Saturday' },
        { id: 'sunday', name: 'Sunday' }
    ];
    
    // Load schedule from localStorage
    function loadSchedule() {
        const schedule = JSON.parse(localStorage.getItem('doctorSchedule')) || {};
        const grid = document.getElementById('schedule-grid');
        grid.innerHTML = '';
        
        days.forEach(day => {
            const daySchedule = schedule[day.id] || { 
                enabled: true, 
                slots: [{ start: '09:00', end: '17:00' }] 
            };
            
            const dayCard = document.createElement('div');
            dayCard.className = `day-card ${daySchedule.enabled ? '' : 'disabled'}`;
            dayCard.id = `day-${day.id}`;
            
            dayCard.innerHTML = `
                <div class="day-header">
                    <span class="day-name">${day.name}</span>
                    <label class="day-toggle">
                        <input type="checkbox" ${daySchedule.enabled ? 'checked' : ''} 
                               onchange="toggleDay('${day.id}', this.checked)">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="time-slots" id="slots-${day.id}">
                    ${daySchedule.slots.map((slot, index) => `
                        <div class="time-slot" id="slot-${day.id}-${index}">
                            <div class="time-inputs">
                                <input type="time" class="time-input" value="${slot.start}" 
                                       onchange="updateSlot('${day.id}', ${index}, 'start', this.value)"
                                       ${!daySchedule.enabled ? 'disabled' : ''}>
                                <span>to</span>
                                <input type="time" class="time-input" value="${slot.end}" 
                                       onchange="updateSlot('${day.id}', ${index}, 'end', this.value)"
                                       ${!daySchedule.enabled ? 'disabled' : ''}>
                            </div>
                            ${daySchedule.slots.length > 1 ? `
                                <button class="btn btn-danger btn-small" 
                                        onclick="removeSlot('${day.id}', ${index})"
                                        ${!daySchedule.enabled ? 'disabled' : ''}>
                                    <i class="fas fa-trash"></i>
                                </button>
                            ` : ''}
                        </div>
                    `).join('')}
                </div>
                <button class="add-slot-btn" onclick="addSlot('${day.id}')"
                        ${!daySchedule.enabled ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : ''}>
                    <i class="fas fa-plus"></i> Add Time Slot
                </button>
            `;
            
            grid.appendChild(dayCard);
        });
    }
    
    // Toggle day on/off
    function toggleDay(dayId, enabled) {
        const schedule = JSON.parse(localStorage.getItem('doctorSchedule')) || {};
        
        if (!schedule[dayId]) {
            schedule[dayId] = { enabled: true, slots: [{ start: '09:00', end: '17:00' }] };
        }
        
        schedule[dayId].enabled = enabled;
        localStorage.setItem('doctorSchedule', JSON.stringify(schedule));
        
        // Update UI
        const dayCard = document.getElementById(`day-${dayId}`);
        const timeInputs = dayCard.querySelectorAll('.time-input');
        const addBtn = dayCard.querySelector('.add-slot-btn');
        const deleteBtns = dayCard.querySelectorAll('.btn-danger');
        
        if (enabled) {
            dayCard.classList.remove('disabled');
            timeInputs.forEach(input => input.disabled = false);
            addBtn.disabled = false;
            addBtn.style.opacity = '';
            addBtn.style.cursor = '';
            deleteBtns.forEach(btn => btn.disabled = false);
        } else {
            dayCard.classList.add('disabled');
            timeInputs.forEach(input => input.disabled = true);
            addBtn.disabled = true;
            addBtn.style.opacity = '0.5';
            addBtn.style.cursor = 'not-allowed';
            deleteBtns.forEach(btn => btn.disabled = true);
        }
    }
    
    // Update time slot
    function updateSlot(dayId, index, type, value) {
        const schedule = JSON.parse(localStorage.getItem('doctorSchedule')) || {};
        
        if (!schedule[dayId]) {
            schedule[dayId] = { enabled: true, slots: [{ start: '09:00', end: '17:00' }] };
        }
        
        schedule[dayId].slots[index][type] = value;
        localStorage.setItem('doctorSchedule', JSON.stringify(schedule));
    }
    
    // Add new time slot
    function addSlot(dayId) {
        const schedule = JSON.parse(localStorage.getItem('doctorSchedule')) || {};
        
        if (!schedule[dayId]) {
            schedule[dayId] = { enabled: true, slots: [{ start: '09:00', end: '17:00' }] };
        }
        
        schedule[dayId].slots.push({ start: '09:00', end: '17:00' });
        localStorage.setItem('doctorSchedule', JSON.stringify(schedule));
        loadSchedule();
    }
    
    // Remove time slot
    function removeSlot(dayId, index) {
        const schedule = JSON.parse(localStorage.getItem('doctorSchedule')) || {};
        
        if (schedule[dayId] && schedule[dayId].slots.length > 1) {
            schedule[dayId].slots.splice(index, 1);
            localStorage.setItem('doctorSchedule', JSON.stringify(schedule));
            loadSchedule();
        } else {
            alert('You must have at least one time slot per day.');
        }
    }
    
    // Save schedule
    function saveSchedule() {
        const schedule = JSON.parse(localStorage.getItem('doctorSchedule')) || {};
        
        // في تطبيق حقيقي، هنا راح يكون AJAX request
        console.log('Saving schedule:', schedule);
        
        // Show success message
        showNotification('Schedule saved successfully!', 'success');
    }
    
    // Reset schedule
    function resetSchedule() {
        if (confirm('Are you sure you want to reset your schedule to default?')) {
            localStorage.removeItem('doctorSchedule');
            loadSchedule();
            showNotification('Schedule reset to default', 'info');
        }
    }
    
    // Apply to all days
    function applyToAll() {
        const schedule = JSON.parse(localStorage.getItem('doctorSchedule')) || {};
        const mondaySchedule = schedule.monday || { enabled: true, slots: [{ start: '09:00', end: '17:00' }] };
        
        days.forEach(day => {
            schedule[day.id] = JSON.parse(JSON.stringify(mondaySchedule));
        });
        
        localStorage.setItem('doctorSchedule', JSON.stringify(schedule));
        loadSchedule();
        showNotification('Schedule applied to all days', 'success');
    }
    
    // Clear all
    function clearAll() {
        if (confirm('Are you sure you want to clear all time slots?')) {
            days.forEach(day => {
                const schedule = JSON.parse(localStorage.getItem('doctorSchedule')) || {};
                schedule[day.id] = { enabled: true, slots: [{ start: '09:00', end: '17:00' }] };
                localStorage.setItem('doctorSchedule', JSON.stringify(schedule));
            });
            loadSchedule();
            showNotification('All time slots cleared', 'info');
        }
    }
    
    // Show notification
    function showNotification(message, type) {
        // Create notification element
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: ${type === 'success' ? '#10b981' : '#3b82f6'};
            color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 1000;
            animation: slideIn 0.3s ease;
        `;
        
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
            ${message}
        `;
        
        document.body.appendChild(notification);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    // Add CSS animations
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
    
    // Load schedule when page loads
    document.addEventListener('DOMContentLoaded', loadSchedule);
</script>
@endpush