@extends('admin.layouts.master')

@section('title', 'Patient Records')

@push('styles')
<style>
    /* الحاوية الأساسية */
    .dashboard-content { padding: 20px; background: #f1f5f9; min-height: 100vh; }
    
    /* الهيدر العلوي */
    header.top-header {
        margin: -20px -20px 20px -20px;
        width: calc(100% + 40px);
        background: #fff;
        padding: 15px 30px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    }

    /* أزرار الإجراءات العلوية */
    .action-header { display: flex; gap: 10px; margin-bottom: 20px; }
    .btn-action { 
        padding: 8px 18px; 
        border-radius: 8px; 
        font-weight: 600; 
        display: flex; 
        align-items: center; 
        gap: 8px; 
        font-size: 14px;
        transition: 0.3s;
        text-decoration: none;
        cursor: pointer;
    }
    .btn-add { background: #2563eb; color: #fff; border: none; }
    .btn-export { background: #fff; color: #475569; border: 1px solid #e2e8f0; }

    /* كروت الإحصائيات */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }
    .stat-card {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        text-align: center;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }
    .stat-card h3 { font-size: 30px; font-weight: 800; color: #1e293b; margin: 0; }
    .stat-card p { color: #64748b; margin-top: 5px; font-size: 13px; }

    /* صندوق البحث */
    .search-box {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .search-inner { display: flex; gap: 10px; margin-bottom: 15px; }
    .search-input { flex: 1; padding: 10px 15px; border: 1px solid #e2e8f0; border-radius: 8px; outline: none; }

    /* الجدول */
    .table-wrapper { background: #fff; border-radius: 12px; overflow: hidden; border: 1px solid #eef2f6; }
    .patient-table { width: 100%; border-collapse: collapse; }
    .patient-table th { 
        background: #f8fafc; 
        padding: 15px; 
        text-align: left; 
        font-size: 12px; 
        color: #64748b; 
        text-transform: uppercase;
        font-weight: 600;
    }
    .patient-table td { 
        padding: 15px; 
        border-top: 1px solid #f1f5f9; 
        font-size: 14px;
        vertical-align: middle;
    }
    
    /* أزرار العمليات (العين والقلم والحذف) */
    .action-icons { display: flex; gap: 10px; }
    .icon-btn { 
        width: 36px; height: 36px; 
        border-radius: 10px; 
        border: 1px solid #e5e7eb; 
        background: #fff; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        cursor: pointer; 
        transition: .2s; 
        font-size: 14px;
    }
    .icon-btn:hover { 
        background: #f1f5f9; 
        transform: translateY(-1px); 
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .icon-btn.view { color: #2563eb; }
    .icon-btn.edit { color: #7c3aed; }
    .icon-btn.delete { color: #dc2626; }

    /* شارات الحالة */
    .badge-active { 
        background: #dcfce7; 
        color: #15803d; 
        padding: 6px 14px; 
        border-radius: 20px; 
        font-weight: 700; 
        font-size: 11px; 
        display: inline-block;
    }
    .badge-discharged { 
        background: #f8d7da; 
        color: #842029; 
        padding: 6px 14px; 
        border-radius: 20px; 
        font-weight: 700; 
        font-size: 11px; 
        display: inline-block;
    }

    /* مودال */
    .modal-overlay {
        position: fixed; 
        top: 0; 
        left: 0; 
        width: 100%; 
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: none;
        justify-content: center; 
        align-items: center;
        z-index: 9999;
        animation: fadeIn 0.3s ease;
    }
    .modal-container {
        background: #fff;
        width: 90%;
        max-width: 800px;
        max-height: 90vh;
        border-radius: 15px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        animation: slideIn 0.3s ease;
    }
    .modal-header {
        padding: 18px 25px;
        background: #fff;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .modal-body { 
        padding: 25px; 
        max-height: calc(80vh - 70px); 
        overflow-y: auto; 
    }
    .modal-close-btn { 
        font-size: 28px; 
        cursor: pointer; 
        border: none; 
        background: none; 
        color: #64748b; 
        line-height: 1;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .modal-close-btn:hover {
        color: #334155;
    }

    /* تنسيقات النماذج داخل المودال */
    .form-label {
        font-weight: 600;
        margin-bottom: 5px;
        display: block;
        color: #374151;
        font-size: 14px;
    }
    .form-control, .form-select {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 10px 12px;
        transition: all 0.2s;
        width: 100%;
        font-size: 14px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        outline: none;
    }
    textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    /* تنسيقات البطاقات في العرض */
    .patient-details .card {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        margin-bottom: 1rem;
        overflow: hidden;
    }
    .patient-details .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
        font-weight: 600;
        color: #374151;
        padding: 12px 20px;
        font-size: 15px;
    }
    .patient-details .card-body {
        padding: 20px;
    }
    .patient-details .table-borderless td {
        padding: 10px 0;
        color: #4b5563;
        border-bottom: 1px solid #f3f4f6;
    }
    .patient-details .table-borderless tr:last-child td {
        border-bottom: none;
    }

    /* تنسيقات الأزرار */
    .btn {
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 14px;
        cursor: pointer;
        border: 1px solid transparent;
    }
    .btn-primary {
        background-color: #3b82f6;
        border-color: #3b82f6;
        color: white;
    }
    .btn-primary:hover {
        background-color: #2563eb;
        border-color: #2563eb;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
    }
    .btn-secondary {
        background-color: #6b7280;
        border-color: #6b7280;
        color: white;
    }
    .btn-outline-secondary {
        color: #6b7280;
        border-color: #6b7280;
        background: white;
    }
    .btn-outline-primary {
        color: #3b82f6;
        border-color: #3b82f6;
        background: white;
    }

    /* تنسيق spinner التحميل */
    .spinner-border {
        width: 3rem;
        height: 3rem;
        border-width: 3px;
    }
    .alert {
        border-radius: 8px;
        padding: 15px 20px;
        border: 1px solid transparent;
        margin-bottom: 1rem;
    }
    .alert-danger {
        background-color: #fef2f2;
        border-color: #fee2e2;
        color: #dc2626;
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideIn {
        from { transform: translateY(-20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* تنسيقات للرسائل */
    .text-muted {
        color: #6b7280 !important;
    }
    .text-danger {
        color: #dc2626 !important;
    }
    .text-primary {
        color: #3b82f6 !important;
    }

    /* تحسينات للجدول */
    .patient-row:hover {
        background-color: #f8fafc;
    }
    .no-data-row {
        background-color: #f9fafb;
    }

    /* scrollbar personalizado */
    .modal-body::-webkit-scrollbar {
        width: 8px;
    }
    .modal-body::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    .modal-body::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
    }
    .modal-body::-webkit-scrollbar-thumb:hover {
        background: #a1a1a1;
    }

    /* تنسيقات الصفوف الفارغة */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #6b7280;
    }
    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stats-container {
            grid-template-columns: repeat(2, 1fr);
        }
        .modal-container {
            width: 95%;
            margin: 10px;
        }
        .action-icons {
            flex-wrap: wrap;
        }
        .search-inner {
            flex-direction: column;
        }
        .btn-action {
            justify-content: center;
        }
    }

    @media (max-width: 576px) {
        .stats-container {
            grid-template-columns: 1fr;
        }
        .modal-container {
            width: 98%;
        }
    }
</style>
@endpush

@section('content')
<div class="dashboard-content">
    
    {{-- الهيدر --}}
    <header class="top-header">
        <div>
            <h2 style="margin:0; font-size: 24px;">Patient Records 🏥</h2>
            <p style="color:#64748b; margin:5px 0 0 0; font-size:14px;">Manage and view patient medical records</p>
        </div>
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="text-align: right;">
                <div style="font-weight: 700; font-size: 14px;">New Admin</div>
                <div style="font-size: 11px; color: #2563eb;">System Administrator</div>
            </div>
            <div style="width: 40px; height: 40px; background: #cbd5e1; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; color: #475569;">NA</div>
        </div>
    </header>

    {{-- الأزرار العلوية --}}
    <div class="action-header">
        <a href="{{ route('admin.patients.create') }}" class="btn-action btn-add">
            <i class="fas fa-user-plus"></i> Add New Patient
        </a>
        <button class="btn-action btn-export"><i class="fas fa-file-export"></i> Export</button>
        <button class="btn-action btn-export"><i class="fas fa-print"></i> Print</button>
    </div>

    {{-- الإحصائيات --}}
    <div class="stats-container">
        <div class="stat-card">
            <h3>{{ $patients->count() }}</h3>
            <p>Total Patients</p>
        </div>
        <div class="stat-card">
            <h3>{{ $patients->where('status', 'Active')->count() }}</h3>
            <p>Active Cases</p>
        </div>
        <div class="stat-card">
            <h3>0</h3>
            <p>Today's Admissions</p>
        </div>
        <div class="stat-card">
            <h3>0</h3>
            <p>Discharged Today</p>
        </div>
    </div>

    {{-- البحث --}}
    <div class="search-box">
        <div class="search-inner">
            <input type="text" class="search-input" id="patientSearchInput"
                   placeholder="Search patients by name, ID, email or phone..." onkeyup="filterPatientsLive()">
            <button class="btn-action btn-add" style="padding: 0 25px;" type="button" onclick="filterPatientsLive()">
                <i class="fas fa-search"></i> Search
            </button>
            <button class="btn-action btn-export" type="button" onclick="clearPatientSearch()">Clear</button>
        </div>
    </div>

    {{-- الجدول --}}
    {{-- الجدول --}}
<div class="table-wrapper">
    <table class="patient-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient Name</th>
                <th>Age/Gender</th>
                <th>Contact</th>
                <th>Department</th> <!-- 🔥 أضف هذا -->
                <th>Registration Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="patientsTbody">
            @forelse($patients as $patient)
            <tr class="patient-row"
                data-search="{{ strtolower(($patient->patient_id ?? '') . ' ' . ($patient->user->name ?? '') . ' ' . ($patient->user->email ?? '') . ' ' . ($patient->phone ?? '') . ' ' . ($patient->gender ?? '')) }}">
                <td>
                    <span class="fw-bold" style="color: #2563eb;">{{ $patient->patient_id }}</span>
                </td>
                <td>
                    @if($patient->user->name)
                        <strong style="color: #1e293b; font-size: 15px;">{{ $patient->user->name }}</strong><br>
                        <small class="text-muted" style="font-size: 13px;">{{ $patient->user->email }}</small>
                    @else
                        <span class="text-danger small">
                            <i class="fas fa-exclamation-triangle"></i>
                            بيانات المستخدم مفقودة
                        </span>
                    @endif
                </td>
                <td>
                    @if($patient->dob)
                        <span style="font-weight: 600;">{{ \Carbon\Carbon::parse($patient->dob)->age }} years</span><br>
                        <small class="text-muted" style="font-size: 13px;">{{ $patient->gender }}</small>
                    @else
                        N/A
                    @endif
                </td>
                <td>
                    <span style="font-weight: 500;">{{ $patient->phone }}</span>
                </td>
                <td>
                    <!-- 🔥 عرض القسم هنا -->
                    @if($patient->department)
                        <span style="font-weight: 600; color: #2563eb;">
                            {{ $patient->department->name }}
                        </span>
                        @if($patient->department->code)
                            <br>
                            <small class="text-muted" style="font-size: 12px;">
                                {{ $patient->department->code }}
                            </small>
                        @endif
                    @else
                        <span class="text-muted">No department</span>
                    @endif
                </td>
                <td>
                    @if($patient->created_at)
                        <span style="color: #6b7280;">{{ \Carbon\Carbon::parse($patient->created_at)->format('Y-m-d') }}</span>
                    @else
                        N/A
                    @endif
                </td>
                <td>
                    @if($patient->status === 'Active')
                        <span class="badge-active">Active</span>
                    @else
                        <span class="badge-discharged">Discharged</span>
                    @endif
                </td>
                <td>
                    <div class="action-icons">
                        <button class="icon-btn view" title="View Patient" type="button" onclick="viewPatient({{ $patient->id }})">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="icon-btn edit" title="Edit Patient" type="button" onclick="editPatient({{ $patient->id }})">
                            <i class="fas fa-pen"></i>
                        </button>
                        <button class="icon-btn delete" title="Delete Patient" type="button" onclick="deletePatient({{ $patient->id }})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr class="no-data-row">
                <td colspan="8" class="empty-state">
                    <i class="fas fa-user-slash"></i>
                    <h5 style="margin: 10px 0 5px 0; color: #6b7280;">No patients found</h5>
                    <p style="margin: 0; color: #9ca3af;">Start by adding your first patient</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>

{{-- مودال العرض (View Patient Modal) --}}
<div class="modal-overlay" id="viewPatientModal">
    <div class="modal-container">
        <div class="modal-header">
            <h3 style="margin:0; font-size: 20px;"><i class="fas fa-user-injured me-2"></i> Patient Details</h3>
            <button class="modal-close-btn" onclick="closeModal('viewPatientModal')">&times;</button>
        </div>
        <div class="modal-body" id="viewPatientContent">
            {{-- المحتوى يتم تحميله هنا عبر AJAX --}}
        </div>
    </div>
</div>

{{-- مودال التعديل (Edit Patient Modal) --}}
<div class="modal-overlay" id="editPatientModal">
    <div class="modal-container">
        <div class="modal-header">
            <h3 style="margin:0; font-size: 20px;"><i class="fas fa-edit me-2"></i> Edit Patient Record</h3>
            <button class="modal-close-btn" onclick="closeModal('editPatientModal')">&times;</button>
        </div>
        <div class="modal-body" id="editPatientContent">
            {{-- المحتوى يتم تحميله هنا عبر AJAX --}}
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // ✅ البحث (Live Search)
    function filterPatientsLive(){
        const input = document.getElementById('patientSearchInput');
        const q = (input ? input.value : '').toLowerCase().trim();

        const rows = document.querySelectorAll('tbody#patientsTbody tr');
        let anyVisible = false;

        rows.forEach(row => {
            // تجاهل صف "No patients found"
            if(row.classList.contains('no-data-row')) return;

            const text = row.innerText.toLowerCase();
            const match = text.includes(q);

            row.style.display = match ? '' : 'none';
            if(match) anyVisible = true;
        });

        // التحكم بصف No Data
        const noRow = document.querySelector('.no-data-row');
        if(noRow){
            noRow.style.display = anyVisible ? 'none' : '';
        }
    }

    function clearPatientSearch(){
        const inp = document.getElementById('patientSearchInput');
        if(inp) inp.value = '';
        filterPatientsLive();
    }

    // ✅ ربط البحث على الكتابة
    document.addEventListener('DOMContentLoaded', function(){
        const inp = document.getElementById('patientSearchInput');
        if(inp){
            inp.addEventListener('input', filterPatientsLive);
        }
        filterPatientsLive();
    });

    // وظائف التحكم في المودال
    function openModal(id){
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden'; // منع scroll للخلفية
        }
    }

    function closeModal(id){
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto'; // إعادة scroll للخلفية
        }
    }

    // عرض بيانات المريض
    function viewPatient(id){
        // إظهار مؤشر التحميل
        document.getElementById('viewPatientContent').innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">جاري التحميل...</span>
                </div>
                <p class="mt-3">جاري تحميل بيانات المريض...</p>
            </div>
        `;
        
        // فتح المودال
        openModal('viewPatientModal');
        
        // جلب بيانات العرض
        fetch(`/admin/patients/${id}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text();
            })
            .then(html => {
                document.getElementById('viewPatientContent').innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('viewPatientContent').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        حدث خطأ في تحميل بيانات المريض. يرجى المحاولة مرة أخرى.
                    </div>
                    <div class="text-center mt-3">
                        <button class="btn btn-secondary" onclick="closeModal('viewPatientModal')">
                            إغلاق
                        </button>
                    </div>
                `;
            });
    }

    // تعديل بيانات المريض
    function editPatient(id){
        // إظهار مؤشر التحميل
        document.getElementById('editPatientContent').innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">جاري التحميل...</span>
                </div>
                <p class="mt-3">جاري تحميل نموذج التعديل...</p>
            </div>
        `;
        
        // فتح المودال
        openModal('editPatientModal');
        
        // جلب بيانات التعديل
        fetch(`/admin/patients/${id}/edit`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text();
            })
            .then(html => {
                document.getElementById('editPatientContent').innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('editPatientContent').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        حدث خطأ في تحميل نموذج التعديل. يرجى المحاولة مرة أخرى.
                    </div>
                    <div class="text-center mt-3">
                        <button class="btn btn-secondary" onclick="closeModal('editPatientModal')">
                            إغلاق
                        </button>
                    </div>
                `;
            });
    }

    // دالة للتبديل من وضع العرض إلى وضع التعديل
    function switchToEditMode(patientId) {
        // إغلاق مودال العرض
        closeModal('viewPatientModal');
        
        // فتح مودال التعديل بعد 300 مللي ثانية
        setTimeout(() => {
            editPatient(patientId);
        }, 300);
    }

    // دالة لحذف المريض
    function deletePatient(id) {
        if (confirm('Are you sure you want to delete this patient?\nThis action cannot be undone!')) {
            // إظهار تحميل
            const row = document.querySelector(`tr[data-search*="${id}"]`);
            if (row) {
                row.style.opacity = '0.5';
                row.style.pointerEvents = 'none';
            }
            
            fetch(`/admin/patients/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // إظهار رسالة نجاح
                    alert('Patient deleted successfully');
                    // إعادة تحميل الصفحة
                    location.reload();
                } else {
                    alert(data.message || 'Error deleting patient');
                    if (row) {
                        row.style.opacity = '1';
                        row.style.pointerEvents = 'auto';
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Network error. Please try again.');
                if (row) {
                    row.style.opacity = '1';
                    row.style.pointerEvents = 'auto';
                }
            });
        }
    }

    // إغلاق المودال عند الضغط بالخارج أو زر ESC
    window.addEventListener('click', function(event){
        if (event.target.classList && event.target.classList.contains('modal-overlay')) {
            event.target.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });

    // إغلاق المودال عند الضغط على زر ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const modals = document.querySelectorAll('.modal-overlay');
            modals.forEach(modal => {
                if (modal.style.display === 'flex') {
                    modal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
        }
    });

    // منع إغلاق المودال عند الضغط داخله
    document.querySelectorAll('.modal-container').forEach(modalContainer => {
        modalContainer.addEventListener('click', function(event) {
            event.stopPropagation();
        });
    });
</script>
@endpush