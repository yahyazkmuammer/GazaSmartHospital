@extends('admin.layouts.master')

@section('content')
<div class="staff-module-wrapper">
    <div class="module-header">
        <div class="title-area">
            <h1>Edit Staff Member 📝</h1>
            <p>Full Profile Update for: <strong>{{ $member->name }}</strong></p>
        </div>
        <div class="action-area">
            <a href="{{ route('admin.staff.index') }}" class="btn-icon-gray"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>

    <form action="{{ route('admin.staff.update', $member->id) }}" method="POST" class="modern-form">
        @csrf @method('PUT')

        <div class="form-grid">
            <div class="form-section-card">
                <h3 class="section-title"><i class="fas fa-id-card"></i> Personal Details</h3>
                
                <div class="input-row">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" value="{{ $member->name }}" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="{{ $member->email }}" required>
                    </div>
                </div>

                <div class="input-row">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" value="{{ $member->staffDetail->phone ?? '' }}" required>
                    </div>
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" value="{{ $member->staffDetail->dob ?? '' }}">
                    </div>
                </div>

                <div class="input-row">
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender">
                            <option value="male" {{ optional($member->staffDetail)->gender == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ optional($member->staffDetail)->gender == 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" value="{{ $member->staffDetail->address ?? '' }}">
                    </div>
                </div>
            </div>

            <div class="form-section-card">
                <h3 class="section-title"><i class="fas fa-user-md"></i> Professional Details</h3>
                
                <div class="input-row">
                    <div class="form-group">
                        <label>Staff Role</label>
                        <select name="staff_type">
                            <option value="doctor" {{ $member->role == 'doctor' ? 'selected' : '' }}>Doctor</option>
                            <option value="nurse" {{ $member->role == 'nurse' ? 'selected' : '' }}>Nurse</option>
                            <option value="pharmacist" {{ $member->role == 'pharmacist' ? 'selected' : '' }}>Pharmacist</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="active" {{ $member->status == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="pending" {{ $member->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>
                </div>

                <div class="input-row">
                    <div class="form-group">
                        <label>Department</label>
                        <input type="text" name="department" value="{{ $member->staffDetail->department ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label>Specialization</label>
                        <input type="text" name="specialization" value="{{ $member->staffDetail->specialization ?? '' }}">
                    </div>
                </div>

                <div class="input-row">
                    <div class="form-group">
                        <label>Qualification</label>
                        <input type="text" name="qualification" value="{{ $member->staffDetail->qualification ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label>Designation (Job Title)</label>
                        <input type="text" name="designation" value="{{ $member->staffDetail->designation ?? '' }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn-save-big"><i class="fas fa-check-double"></i> Save All Changes</button>
        </div>
    </form>
</div>

<style>
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-top: 20px; }
    .form-section-card { background: white; padding: 25px; border-radius: 15px; border: 1px solid #e2e8f0; }
    .input-row { display: flex; gap: 15px; margin-bottom: 15px; }
    .form-group { flex: 1; }
    .form-group label { display: block; font-weight: 700; font-size: 0.85rem; color: #64748b; margin-bottom: 8px; }
    .form-group input, .form-group select { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 10px; }
    .btn-save-big { background: #2563eb; color: white; padding: 15px 40px; border: none; border-radius: 12px; font-weight: 800; cursor: pointer; margin-top: 20px; width: 100%; }
    .section-title { border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; margin-bottom: 20px; color: #1e293b; }
</style>
@endsection