@php
    // استخراج البيانات
    $patientId = $patient->id ?? null;
    $name = $patient->user->name ?? '';
    $email = $patient->user->email ?? '';
    $patientIdNumber = $patient->patient_id ?? '';
    $dob = $patient->dob ?? '';
    $gender = $patient->gender ?? '';
    $phone = $patient->phone ?? '';
    $address = $patient->address ?? '';
    $city = $patient->city ?? '';
    $medicalHistory = $patient->medical_history ?? '';
    $status = $patient->status ?? 'Active';
    $departmentId = $patient->department_id ?? null;
    $doctorId = $patient->doctor_id ?? null;
@endphp

<form id="editPatientForm" method="POST">
    @csrf
    @method('PUT')
    
    <input type="hidden" name="_method" value="PUT">
    <input type="hidden" name="patient_id" value="{{ $patientId }}">
    
    <div class="row g-3">
        <!-- معلومات المريض الأساسية -->
        <div class="col-md-6">
            <h6 class="mb-3 text-primary">معلومات أساسية</h6>
            
            <div class="mb-3">
                <label for="name" class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="{{ $name }}" required>
                <div class="invalid-feedback">الرجاء إدخال الاسم</div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" name="email" 
                       value="{{ $email }}" required>
                <div class="invalid-feedback">الرجاء إدخال بريد إلكتروني صحيح</div>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">رقم الهاتف <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="phone" name="phone" 
                       value="{{ $phone }}" required>
            </div>

            <div class="mb-3">
                <label for="patient_id" class="form-label">رقم المريض</label>
                <input type="text" class="form-control" id="patient_id" 
                       value="{{ $patientIdNumber }}" disabled style="background: #f8f9fa;">
            </div>
        </div>

        <!-- معلومات إضافية -->
        <div class="col-md-6">
            <h6 class="mb-3 text-primary">معلومات إضافية</h6>
            
            <div class="mb-3">
                <label for="dob" class="form-label">تاريخ الميلاد <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="dob" name="dob" 
                       value="{{ $dob }}" required>
            </div>

            <div class="mb-3">
                <label for="gender" class="form-label">الجنس <span class="text-danger">*</span></label>
                <select class="form-select" id="gender" name="gender" required>
                    <option value="Male" {{ $gender == 'Male' ? 'selected' : '' }}>ذكر</option>
                    <option value="Female" {{ $gender == 'Female' ? 'selected' : '' }}>أنثى</option>
                </select>
            </div>

            <!-- القسم -->
            <div class="mb-3">
                <label for="department_id" class="form-label">القسم</label>
                <select class="form-select" id="department_id" name="department_id">
                    <option value="">اختر القسم</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" 
                                {{ $departmentId == $department->id ? 'selected' : '' }}>
                            {{ $department->name }} ({{ $department->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- الدكتور -->
            <div class="mb-3">
                <label for="doctor_id" class="form-label">الدكتور المعالج</label>
                <select class="form-select" id="doctor_id" name="doctor_id" 
                        {{ !$departmentId ? 'disabled' : '' }}>
                    <option value="">اختر الدكتور</option>
                </select>
            </div>
        </div>

        <!-- معلومات العنوان -->
        <div class="col-md-6">
            <h6 class="mb-3 text-primary">معلومات العنوان</h6>
            
            <div class="mb-3">
                <label for="address" class="form-label">العنوان</label>
                <textarea class="form-control" id="address" name="address" rows="2">{{ $address }}</textarea>
            </div>

            <div class="mb-3">
                <label for="city" class="form-label">المدينة</label>
                <input type="text" class="form-control" id="city" name="city" 
                       value="{{ $city }}">
            </div>
        </div>

        <!-- معلومات طبية -->
        <div class="col-md-6">
            <h6 class="mb-3 text-primary">معلومات طبية</h6>
            
            <div class="mb-3">
                <label for="medical_history" class="form-label">التاريخ الطبي</label>
                <textarea class="form-control" id="medical_history" name="medical_history" 
                          rows="3" placeholder="أي حالات طبية سابقة، حساسية، أدوية...">{{ $medicalHistory }}</textarea>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">الحالة <span class="text-danger">*</span></label>
                <select class="form-select" id="status" name="status" required>
                    <option value="Active" {{ $status == 'Active' ? 'selected' : '' }}>نشط</option>
                    <option value="Discharged" {{ $status == 'Discharged' ? 'selected' : '' }}>مُخرج</option>
                </select>
            </div>
        </div>

        <!-- أزرار -->
        <div class="col-12">
            <hr>
            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editPatientModal')">
                    <i class="fas fa-times me-1"></i> إلغاء
                </button>
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save me-1"></i> حفظ التغييرات
                </button>
            </div>
        </div>
    </div>
</form>

<script>
// عند تحميل النموذج
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editPatientForm');
    const submitBtn = document.getElementById('submitBtn');
    const deptSelect = document.getElementById('department_id');
    const doctorSelect = document.getElementById('doctor_id');
    const patientDoctorId = {{ $doctorId ?? 'null' }};
    
    // عند تغيير القسم
    deptSelect.addEventListener('change', function() {
        const deptId = this.value;
        
        if (deptId) {
            doctorSelect.disabled = false;
            doctorSelect.innerHTML = '<option value="">جاري التحميل...</option>';
            
            // جلب الأطباء
            fetch(`/admin/patients/get-doctors/${deptId}`)
                .then(response => response.json())
                .then(data => {
                    doctorSelect.innerHTML = '<option value="">اختر الدكتور</option>';
                    
                    if (data.success && data.doctors.length > 0) {
                        data.doctors.forEach(doctor => {
                            const option = document.createElement('option');
                            option.value = doctor.id;
                            option.textContent = doctor.user.name + 
                                (doctor.specialization ? ` - ${doctor.specialization}` : '');
                            
                            if (doctor.id == patientDoctorId) {
                                option.selected = true;
                            }
                            
                            doctorSelect.appendChild(option);
                        });
                    }
                });
        } else {
            doctorSelect.disabled = true;
            doctorSelect.innerHTML = '<option value="">الرجاء اختيار قسم أولاً</option>';
        }
    });
    
    // إذا كان هناك قسم محدد بالفعل، تحميل أطبائه
    if (deptSelect.value) {
        deptSelect.dispatchEvent(new Event('change'));
    }
    
    // عند إرسال النموذج
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // تعطيل الزر وإظهار التحميل
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري الحفظ...';
        
        // جمع البيانات
        const formData = new FormData(form);
        formData.append('_method', 'PUT');
        
        // إرسال الطلب
        fetch(`/admin/patients/{{ $patientId }}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // إظهار رسالة النجاح
                alert(data.message || 'تم تحديث بيانات المريض بنجاح');
                
                // إغلاق المودال
                closeModal('editPatientModal');
                
                // إعادة تحميل الصفحة بعد 1 ثانية
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                // إظهار رسالة الخطأ
                if (data.errors) {
                    let errorMessage = 'خطأ في البيانات:\n';
                    for (const field in data.errors) {
                        errorMessage += `- ${data.errors[field][0]}\n`;
                    }
                    alert(errorMessage);
                } else {
                    alert(data.message || 'حدث خطأ في تحديث البيانات');
                }
                
                // إعادة تمكين الزر
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('حدث خطأ في الاتصال بالخادم');
            
            // إعادة تمكين الزر
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    });