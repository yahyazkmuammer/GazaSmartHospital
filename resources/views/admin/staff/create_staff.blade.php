@extends('admin.layouts.master')

@section('content')
<style>
    /* التنسيق العام للحاوية */
    .staff-form-container { padding: 25px; max-width: 1100px; margin: auto; font-family: 'Segoe UI', Tahoma, sans-serif; }
    
    /* --- تصميم التنبيه الجديد (الأنيق) --- */
    .custom-alert {
        background: #ffffff;
        border-radius: 12px;
        padding: 15px 20px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: 1px solid #edf2f7;
        animation: slideDown 0.4s ease-out;
    }

    .alert-icon-square {
        background: #48bb78;
        color: white;
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .alert-text-box h4 {
        margin: 0;
        color: #1a202c;
        font-weight: 800;
        font-size: 1.1rem;
    }

    .alert-text-box p {
        margin: 2px 0 0 0;
        color: #4a5568;
        font-size: 0.95rem;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    /* --- نهاية تصميم التنبيه --- */

    /* تصميم البطاقة الرئيسية */
    .form-card { 
        background: #ffffff; 
        padding: 40px; 
        border-radius: 15px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
        border: 1px solid #f0f4f8; 
    }

    .sections-stack { display: flex; flex-direction: column; gap: 40px; }

    .section-title { 
        color: #1a4d8c; 
        font-size: 1.25rem; 
        font-weight: 700; 
        margin-bottom: 25px; 
        border-bottom: 2px solid #eef2f7; 
        padding-bottom: 12px; 
        display: flex; 
        align-items: center; 
        gap: 12px; 
    }

    .form-grid { 
        display: grid; 
        grid-template-columns: 1fr 1fr; 
        gap: 25px; 
    }

    .form-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 5px; }
    .form-label { font-weight: 600; color: #4a5568; font-size: 0.95rem; }
    .required::after { content: " *"; color: #e53e3e; }

    .form-input, .form-select {
        padding: 12px 15px; 
        border: 1px solid #dcdfe6; 
        border-radius: 10px; 
        font-size: 1rem; 
        background-color: #fff; 
        transition: all 0.3s ease;
        width: 100%;
    }
    .form-input:focus, .form-select:focus { 
        border-color: #1a4d8c; 
        outline: none; 
        box-shadow: 0 0 0 4px rgba(26, 77, 140, 0.1); 
    }

    .full-width { grid-column: span 2; }

    .credentials-box { 
        background: #f8faff; 
        padding: 30px; 
        border-radius: 12px; 
        border: 1px dashed #cbd5e0; 
    }

    .form-actions { 
        display: flex; 
        gap: 15px; 
        margin-top: 40px; 
        padding-top: 30px; 
        border-top: 2px solid #f7fafc; 
    }
    .btn { 
        padding: 14px 28px; 
        border-radius: 10px; 
        font-weight: 700; 
        cursor: pointer; 
        display: inline-flex; 
        align-items: center; 
        gap: 10px; 
        border: none; 
        text-decoration: none; 
        font-size: 1rem; 
    }
    .btn-primary { background: #1a4d8c; color: white; transition: 0.3s; }
    .btn-primary:hover { background: #143d6e; transform: translateY(-2px); }
    .btn-outline { background: #fff; color: #64748b; border: 1px solid #e2e8f0; transition: 0.3s; }

    .radio-group { display: flex; gap: 25px; margin-top: 10px; }
    .radio-option { display: flex; align-items: center; gap: 8px; cursor: pointer; }

    @media (max-width: 768px) { 
        .form-grid { grid-template-columns: 1fr; } 
        .full-width { grid-column: span 1; }
    }
</style>

<div class="staff-form-container">
    <div class="page-header" style="margin-bottom: 30px;">
        <h1 style="color: #2d3748; font-size: 1.8rem; margin-bottom: 8px;">
            {{ isset($member) ? 'Update Staff Member 📝' : 'Add New Staff Member 👨‍⚕️' }}
        </h1>
        <p style="color: #718096;">Fill in the information below to manage your hospital team</p>
    </div>

    {{-- عرض أخطاء التحقق --}}
    @if ($errors->any())
        <div style="padding: 15px; background: #fff5f5; color: #c53030; border-radius: 10px; margin-bottom: 20px; border-left: 5px solid #e53e3e;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ظهور التنبيه الاحترافي عند النجاح (المربع الأخضر) --}}
    @if(session('success'))
        <div class="custom-alert">
            <div class="alert-icon-square">
                <i class="fas fa-check"></i>
            </div>
            <div class="alert-text-box">
                <h4>Success!</h4>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- عرض رسالة الخطأ من السيرفر --}}
    @if(session('error'))
        <div style="padding: 15px; background: #f8d7da; color: #721c24; border-radius: 10px; margin-bottom: 20px; border-left: 5px solid #dc3545;">
            {{ session('error') }}
        </div>
    @endif

    <div class="form-card">
        <form action="{{ isset($member) ? route('admin.staff.update', $member->id) : route('admin.staff.store') }}" method="POST">
            @csrf
            @if(isset($member)) @method('PUT') @endif

            <div class="sections-stack">
                
                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-id-card"></i> Personal Details</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label required">First Name</label>
                            <input type="text" name="first_name" class="form-input" placeholder="e.g. John" value="{{ old('first_name', $member->staffDetail->first_name ?? '') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Last Name</label>
                            <input type="text" name="last_name" class="form-input" placeholder="e.g. Doe" value="{{ old('last_name', $member->staffDetail->last_name ?? '') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Email Address</label>
                            <input type="email" name="email" class="form-input" placeholder="john.doe@hospital.com" value="{{ old('email', $member->email ?? '') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Phone Number</label>
                            <input type="text" name="phone" class="form-input" placeholder="+970 59x xxx xxx" value="{{ old('phone', $member->staffDetail->phone ?? '') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="dob" class="form-input" value="{{ old('dob', $member->staffDetail->dob ?? '') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select Gender</option>
                                <option value="male" {{ (old('gender', $member->staffDetail->gender ?? '') == 'male') ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ (old('gender', $member->staffDetail->gender ?? '') == 'female') ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ (old('gender', $member->staffDetail->gender ?? '') == 'other') ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label class="form-label">Residential Address</label>
                            <input type="text" name="address" class="form-input" placeholder="Street, City, Country" value="{{ old('address', $member->staffDetail->address ?? '') }}">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-user-md"></i> Professional Information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label required">Staff Type (Role)</label>
                            <select name="staff_type" class="form-select" required>
                                <option value="">Select Role</option>
                                <option value="doctor" {{ (old('staff_type', $member->role ?? '') == 'doctor') ? 'selected' : '' }}>Doctor</option>
                                <option value="nurse" {{ (old('staff_type', $member->role ?? '') == 'nurse') ? 'selected' : '' }}>Nurse</option>
                                <option value="pharmacist" {{ (old('staff_type', $member->role ?? '') == 'pharmacist') ? 'selected' : '' }}>Pharmacist</option>
                                <option value="receptionist" {{ (old('staff_type', $member->role ?? '') == 'receptionist') ? 'selected' : '' }}>Receptionist</option>
                                <option value="admin" {{ (old('staff_type', $member->role ?? '') == 'admin') ? 'selected' : '' }}>Administrator</option>
                                <option value="lab_technician" {{ (old('staff_type', $member->role ?? '') == 'lab_technician') ? 'selected' : '' }}>Lab Technician</option>
                            </select>
                        </div>
                        
                       <div class="form-group">
    <label>Department</label>
    <select name="department_id" required>
        <option value="">-- اختر القسم --</option>
        @foreach($departments as $dept)
            <option value="{{ $dept->id }}"
                {{ ($member->staffDetail->department_id ?? '') == $dept->id ? 'selected' : '' }}>
                {{ $dept->name }}
            </option>
        @endforeach
    </select>
</div>
                        
                        <div class="form-group">
                            <label class="form-label">Qualification</label>
                            <input type="text" name="qualification" class="form-input" placeholder="e.g. MBBS, PhD" value="{{ old('qualification', $member->staffDetail->qualification ?? '') }}">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Specialization</label>
                            <input type="text" name="specialization" class="form-input" placeholder="e.g. Surgery" value="{{ old('specialization', $member->staffDetail->specialization ?? '') }}">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Designation / Position</label>
                            <input type="text" name="designation" class="form-input" placeholder="e.g. Senior Staff" value="{{ old('designation', $member->staffDetail->designation ?? '') }}">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Years of Experience</label>
                            <input type="number" name="experience" class="form-input" min="0" value="{{ old('experience', $member->staffDetail->experience ?? 0) }}">
                        </div>
                        
                        <div class="form-group full-width">
                            <label class="form-label">Employee ID</label>
                            <input type="text" name="employee_id" class="form-input" 
                                   value="{{ old('employee_id', $member->staffDetail->employee_id ?? 'EMP-' . strtoupper(\Illuminate\Support\Str::random(5))) }}" 
                                   readonly style="background: #f1f5f9; cursor: not-allowed; font-weight: bold; color: #1a4d8c;">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3 class="section-title"><i class="fas fa-lock"></i> Account Credentials</h3>
                    <div class="credentials-box">
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label required">Username</label>
                                <input type="text" name="username" class="form-input" placeholder="Choose a unique username" value="{{ old('username', $member->username ?? '') }}" required>
                            </div>
                            
                            @if(!isset($member))
                            <div class="form-group">
                                <label class="form-label required">Password</label>
                                <input type="password" name="password" class="form-input" placeholder="Enter 8+ characters" required>
                            </div>
                            @else
                            <div class="form-group">
                                <label class="form-label">New Password (optional)</label>
                                <input type="password" name="password" class="form-input" placeholder="Leave empty to keep current">
                            </div>
                            @endif
                        </div>
                        
                        <div class="form-group" style="margin-top: 20px;">
                            <label class="form-label">Initial Account Status</label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="status" value="active" {{ (old('status', $member->status ?? 'active') == 'active') ? 'checked' : '' }}> 
                                    <span>Active</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="status" value="inactive" {{ (old('status', $member->status ?? '') == 'inactive') ? 'checked' : '' }}> 
                                    <span>Inactive</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> {{ isset($member) ? 'Update Records' : 'Save Staff Member' }}
                </button>
                
                @if(!isset($member))
                <button type="submit" name="save_and_add_another" value="1" class="btn btn-outline" style="background: #eef2f7; color: #1a4d8c;">
                    <i class="fas fa-plus"></i> Save & Add Another
                </button>
                @endif

                <a href="{{ route('admin.staff.index') }}" class="btn btn-outline">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // توليد تلقائي للـ username من الاسم
    const firstNameField = document.querySelector('input[name="first_name"]');
    const lastNameField = document.querySelector('input[name="last_name"]');
    const usernameField = document.querySelector('input[name="username"]');
    
    function generateUsername() {
        const firstName = firstNameField.value.trim().toLowerCase();
        const lastName = lastNameField.value.trim().toLowerCase();
        
        if (firstName && lastName && !usernameField.value) {
            const firstPart = firstName.substring(0, 3);
            const lastPart = lastName.substring(0, 3);
            const randomNum = Math.floor(Math.random() * 1000);
            const username = (firstPart + lastPart + randomNum).toLowerCase();
            
            usernameField.value = username;
        }
    }
    
    if (firstNameField) firstNameField.addEventListener('blur', generateUsername);
    if (lastNameField) lastNameField.addEventListener('blur', generateUsername);
    
    // توليد تلقائي لـ Employee ID
    const staffTypeField = document.querySelector('select[name="staff_type"]');
    const employeeIdField = document.querySelector('input[name="employee_id"]');
    
    if (staffTypeField && employeeIdField) {
        staffTypeField.addEventListener('change', function() {
            const staffType = this.value;
            
            if (staffType && employeeIdField.value.startsWith('EMP-')) {
                const prefixes = {
                    'doctor': 'DOC',
                    'nurse': 'NUR',
                    'pharmacist': 'PHA',
                    'receptionist': 'REC',
                    'admin': 'ADM',
                    'lab_technician': 'LAB'
                };
                
                const prefix = prefixes[staffType] || 'EMP';
                const randomNum = Math.floor(Math.random() * 10000).toString().padStart(4, '0');
                employeeIdField.value = `${prefix}-${randomNum}`;
            }
        });
    }
});
</script>
@endsection