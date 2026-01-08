@extends('admin.layouts.master')

@section('title', 'Add New Patient')

@push('styles')
<style>
    .form-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }
    .form-select:disabled {
    background-color: #f8f9fa;
    cursor: not-allowed;
}

#doctor-info {
    display: block;
    margin-top: 5px;
    font-size: 0.875rem;
    color: #6c757d;
}

/* تنسيق خيارات الأطباء */
option[data-specialization]::after {
    content: attr(data-specialization);
    float: right;
    color: #6c757d;
    font-size: 0.8em;
}
    .form-section {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    .form-section h4 {
        color: #2563eb;
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 10px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .required-field::after {
        content: " *";
        color: #dc2626;
    }
</style>
@endpush

@section('content')
<div class="dashboard-content">
    <header class="top-header">
        <div>
            <h2 style="margin:0;">Add New Patient 🏥</h2>
            <p style="color:#64748b; margin:0; font-size:14px;">Register a new patient in the system</p>
        </div>
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="text-align: right;">
                <div style="font-weight: 700; font-size: 14px;">New Admin</div>
                <div style="font-size: 11px; color: #2563eb;">System Administrator</div>
            </div>
            <div style="width: 40px; height: 40px; background: #cbd5e1; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800;">NA</div>
        </div>
    </header>

    <div class="form-container">
        <form id="addPatientForm" action="{{ route('admin.patients.store') }}" method="POST">
            @csrf
            
            <!-- معلومات المريض الأساسية -->
            <div class="form-section">
                <h4><i class="fas fa-user-circle"></i> Basic Information</h4>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label required-field">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   required placeholder="Enter patient's full name">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label required-field">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   required placeholder="patient@example.com">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="phone" class="form-label required-field">Phone Number</label>
                            <input type="text" class="form-control" id="phone" name="phone" 
                                   required placeholder="+1 234 567 8900">
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="dob" class="form-label required-field">Date of Birth</label>
                            <input type="date" class="form-control" id="dob" name="dob" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="gender" class="form-label required-field">Gender</label>
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- قسم جديد: القسم والدكتور -->
                   <div class="col-md-6">
    <div class="mb-3">
        <label for="department_id" class="form-label">Department</label>
        <select class="form-select" id="department_id" name="department_id">
            <option value="">Select Department</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}" 
                        {{ old('department_id') == $department->id ? 'selected' : '' }}>
                    {{ $department->name }} ({{ $department->code }})
                </option>
            @endforeach
        </select>
        @if($departments->isEmpty())
            <small class="text-muted">No active departments available. Please contact admin.</small>
        @endif
    </div>
</div>

<div class="col-md-6">
    <div class="mb-3">
        <label for="doctor_id" class="form-label">Assigned Doctor</label>
        <select class="form-select" id="doctor_id" name="doctor_id" disabled>
            <option value="">Please select a department first</option>
        </select>
        <small class="text-muted" id="doctor-info"></small>
    </div>
</div>

            <!-- معلومات العنوان -->
            <div class="form-section">
                <h4><i class="fas fa-map-marker-alt"></i> Address Information</h4>
                
                <div class="row g-3">
                    <div class="col-12">
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" 
                                      rows="3" placeholder="Street address, apartment, suite..."></textarea>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city" name="city" 
                                   placeholder="City name">
                        </div>
                    </div>
                </div>
            </div>

            <!-- التاريخ الطبي -->
            <div class="form-section">
                <h4><i class="fas fa-notes-medical"></i> Medical Information</h4>
                
                <div class="mb-3">
                    <label for="medical_history" class="form-label">Medical History</label>
                    <textarea class="form-control" id="medical_history" name="medical_history" 
                              rows="4" placeholder="Previous medical conditions, allergies, medications..."></textarea>
                </div>
            </div>

            <!-- أزرار -->
            <div class="form-section">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.patients.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back to Patients
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i> Save Patient
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    
    const departmentSelect = document.getElementById('department_id');
    const doctorSelect = document.getElementById('doctor_id');
    
    // عند تغيير القسم
    departmentSelect.addEventListener('change', function() {
        const departmentId = this.value;
        
        if (departmentId) {
            // تمكين حقل الدكتور
            doctorSelect.disabled = false;
            doctorSelect.innerHTML = '<option value="">Loading doctors...</option>';
            
            // إظهار spinner
            const loadingOption = doctorSelect.options[0];
            loadingOption.disabled = true;
            
            // جلب الأطباء النشطين في هذا القسم
            fetch(`/admin/patients/get-doctors/${departmentId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // تفريغ الخيارات السابقة
                    doctorSelect.innerHTML = '<option value="">Select a Doctor</option>';
                    
                    if (data.success && data.doctors && data.doctors.length > 0) {
                        // إضافة الأطباء الجدد
                      data.doctors.forEach(doctor => {
    const option = document.createElement('option');
    option.value = doctor.id;

    let doctorText = doctor.user.name;
    if (doctor.specialization) {
        doctorText += ` - ${doctor.specialization}`;
    }
    if (doctor.years_of_experience > 0) {
        doctorText += ` (${doctor.years_of_experience} yrs exp)`;
    }

    option.textContent = doctorText;
    doctorSelect.appendChild(option);
});

                        
                        // إضافة خيار "No doctor needed" في الأعلى
                        const noDoctorOption = document.createElement('option');
                        noDoctorOption.value = "";
                        noDoctorOption.textContent = "No doctor assignment needed";
                        doctorSelect.insertBefore(noDoctorOption, doctorSelect.firstChild);
                        
                    } else {
                        // لا يوجد أطباء في هذا القسم
                        const noDoctorsOption = document.createElement('option');
                        noDoctorsOption.value = "";
                        noDoctorsOption.textContent = "No active doctors available in this department";
                        doctorSelect.appendChild(noDoctorsOption);
                    }
                })
                .catch(error => {
                    console.error('Error fetching doctors:', error);
                    doctorSelect.innerHTML = '<option value="">Error loading doctors. Please try again.</option>';
                });
        } else {
            // تعطيل حقل الدكتور وإعادة تعيينه
            doctorSelect.disabled = true;
            doctorSelect.innerHTML = '<option value="">Please select a department first</option>';
        }
    });
    
    // عند اختيار طبيب، عرض معلوماته
    doctorSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value && selectedOption.getAttribute('data-specialization')) {
            // يمكنك إضافة كود هنا لعرض معلومات الطبيب
            console.log('Doctor selected:', {
                specialization: selectedOption.getAttribute('data-specialization'),
                phone: selectedOption.getAttribute('data-phone')
            });
        }
    });
    
    // التحقق من النموذج عند الإرسال
    const form = document.getElementById('addPatientForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const departmentId = departmentSelect.value;
            const doctorId = doctorSelect.value;
            const selectedOption = doctorSelect.options[doctorSelect.selectedIndex];
            
            // إذا تم اختيار قسم ولكن لم يتم اختيار طبيب
          if (departmentId && doctorId === "") {
    // السماح بالحفظ بدون طبيب
    return true;
}

            
            // إذا تم اختيار طبيب، تأكد أنه ينتمي للقسم المختار
            if (doctorId && departmentId) {
                // يمكنك إضافة تحقق إضافي هنا إذا أردت
            }
            
            return true;
        });
    }
    
    // تهيئة الحقول إذا كان هناك بيانات محفوظة
    const savedDepartmentId = "{{ old('department_id') }}";
    if (savedDepartmentId) {
        departmentSelect.value = savedDepartmentId;
        departmentSelect.dispatchEvent(new Event('change'));
        
        // بعد تحميل الأطباء، اختيار الطبيب المحفوظ
        setTimeout(() => {
            const savedDoctorId = "{{ old('doctor_id') }}";
            if (savedDoctorId) {
                doctorSelect.value = savedDoctorId;
            }
        }, 1000);
    }
});
</script>
@endpush