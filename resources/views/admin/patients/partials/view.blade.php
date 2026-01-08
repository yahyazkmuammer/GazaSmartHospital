@php
    // استخراج البيانات
    $patientId = $patient->id ?? null;
    $name = $patient->user->name ?? 'غير محدد';
    $email = $patient->user->email ?? 'غير محدد';
    $patientIdNumber = $patient->patient_id ?? 'غير محدد';
    $dob = $patient->dob ?? 'غير محدد';
    $age = $dob ? \Carbon\Carbon::parse($dob)->age . ' سنة' : 'غير محدد';
    $gender = $patient->gender ?? 'غير محدد';
    $phone = $patient->phone ?? 'غير محدد';
    $address = $patient->address ?? 'غير محدد';
    $city = $patient->city ?? 'غير محدد';
    $medicalHistory = $patient->medical_history ?? 'لا يوجد';
    $status = $patient->status ?? 'غير محدد';
    $createdAt = $patient->created_at ? \Carbon\Carbon::parse($patient->created_at)->format('Y-m-d H:i') : 'غير محدد';
    $statusColor = $status == 'Active' ? 'success' : 'secondary';
    $statusText = $status == 'Active' ? 'نشط' : 'مُخرج';
    
    // بيانات القسم
    $departmentName = $patient->department->name ?? 'غير محدد';
    $departmentCode = $patient->department->code ?? 'غير محدد';
    
    // بيانات الدكتور
    $doctorName = $patient->doctor->user->name ?? 'غير محدد';
    $doctorSpecialization = $patient->doctor->specialization ?? 'غير محدد';
@endphp

<div class="patient-details">
    <!-- رأس البطاقة -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">{{ $name }}</h4>
            <p class="text-muted mb-0">{{ $patientIdNumber }}</p>
        </div>
        <div>
            <span class="badge bg-{{ $statusColor }}">{{ $statusText }}</span>
        </div>
    </div>

    <!-- معلومات المريض -->
    <div class="row g-3">
        <!-- العمود الأول -->
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>معلومات أساسية</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td width="40%"><strong>البريد الإلكتروني:</strong></td>
                            <td>{{ $email }}</td>
                        </tr>
                        <tr>
                            <td><strong>رقم الهاتف:</strong></td>
                            <td>{{ $phone }}</td>
                        </tr>
                        <tr>
                            <td><strong>تاريخ الميلاد:</strong></td>
                            <td>{{ $dob }} ({{ $age }})</td>
                        </tr>
                        <tr>
                            <td><strong>الجنس:</strong></td>
                            <td>{{ $gender }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- العمود الثاني -->
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-hospital me-2"></i>معلومات القسم والدكتور</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td width="40%"><strong>القسم:</strong></td>
                            <td>{{ $departmentName }}</td>
                        </tr>
                        <tr>
                            <td><strong>كود القسم:</strong></td>
                            <td>{{ $departmentCode }}</td>
                        </tr>
                        <tr>
                            <td><strong>الدكتور المعالج:</strong></td>
                            <td>{{ $doctorName }}</td>
                        </tr>
                        <tr>
                            <td><strong>تخصص الدكتور:</strong></td>
                            <td>{{ $doctorSpecialization }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- معلومات العنوان -->
    <div class="row g-3">
        <div class="col-12">
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>معلومات العنوان والتسجيل</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td width="30%"><strong>العنوان:</strong></td>
                            <td>{{ $address }}</td>
                        </tr>
                        <tr>
                            <td><strong>المدينة:</strong></td>
                            <td>{{ $city }}</td>
                        </tr>
                        <tr>
                            <td><strong>تاريخ التسجيل:</strong></td>
                            <td>{{ $createdAt }}</td>
                        </tr>
                        <tr>
                            <td><strong>الحالة:</strong></td>
                            <td>
                                <span class="badge bg-{{ $statusColor }}">{{ $statusText }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- التاريخ الطبي -->
    <div class="card mb-3">
        <div class="card-header bg-light">
            <h6 class="mb-0"><i class="fas fa-notes-medical me-2"></i>التاريخ الطبي</h6>
        </div>
        <div class="card-body">
            @if($medicalHistory && $medicalHistory != 'لا يوجد')
                <div style="white-space: pre-line;">{{ $medicalHistory }}</div>
            @else
                <p class="text-muted text-center py-3">لا يوجد تاريخ طبي مسجل</p>
            @endif
        </div>
    </div>

    <!-- أزرار الإجراءات -->
    <div class="d-flex justify-content-between border-top pt-3">
        <div>
            <button type="button" class="btn btn-outline-secondary" onclick="closeModal('viewPatientModal')">
                <i class="fas fa-times me-1"></i> إغلاق
            </button>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary" onclick="printPatientDetails()">
                <i class="fas fa-print me-1"></i> طباعة
            </button>
            <button type="button" class="btn btn-primary" onclick="switchToEditMode({{ $patientId }})">
                <i class="fas fa-edit me-1"></i> تعديل المريض
            </button>
        </div>
    </div>
</div>

<script>
// دالة للتبديل من وضع العرض إلى وضع التعديل
function switchToEditMode(patientId) {
    // إغلاق مودال العرض
    closeModal('viewPatientModal');
    
    // فتح مودال التعديل بعد 300 مللي ثانية
    setTimeout(() => {
        editPatient(patientId);
    }, 300);
}

// دالة للطباعة
function printPatientDetails() {
    const printContent = document.querySelector('.patient-details').innerHTML;
    const originalContent = document.body.innerHTML;
    
    document.body.innerHTML = `
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <title>تفاصيل المريض - {{ $name }}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                h4 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
                table { width: 100%; margin-bottom: 15px; }
                th { background: #f8f9fa; padding: 8px; text-align: right; }
                td { padding: 8px; border-bottom: 1px solid #eee; }
                .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
                .badge-success { background: #d4edda; color: #155724; }
                .badge-secondary { background: #e2e3e5; color: #383d41; }
                @media print {
                    .no-print { display: none; }
                    body { margin: 0; }
                }
            </style>
        </head>
        <body>
            <div class="container">
                ${printContent}
            </div>
            <div class="no-print text-center mt-4">
                <button onclick="window.close()" class="btn btn-secondary">إغلاق</button>
                <button onclick="window.print()" class="btn btn-primary">طباعة</button>
            </div>
        </body>
        </html>
    `;
    
    window.print();
    document.body.innerHTML = originalContent;
    location.reload();
}
</script>