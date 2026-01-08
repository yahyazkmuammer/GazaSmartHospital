@extends('admin.layouts.master')

@section('title', 'Departments')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/styles/admin_pages.css') }}">
    <style>
        /* 1. تنسيق الهيدر العلوي */
        header.top-header {
            margin: 0 -35px 20px -35px;
            width: calc(100% + 70px);
            border-bottom: 1px solid #e5e7eb;
            background: #fff;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        /* زر الحذف في القائمة الرئيسية */
.btn-outline.text-danger {
    border-color: #fecaca !important;
    color: #ef4444 !important;
}

.btn-outline.text-danger:hover {
    background-color: #fee2e2 !important;
    border-color: #fca5a5 !important;
}

/* زر الحذف في المودال */
.btn-delete-main {
    background: #fee2e2;
    color: #dc2626;
    border: 1px solid #fecaca;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-delete-main:hover {
    background: #ef4444;
    color: white;
    border-color: #ef4444;
}

        /* 2. تنسيقات المودالات العامة */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.4);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .modal-overlay.active { display: flex; }

        .modal-wide { /* مودال الإضافة والتعديل */
            background: #fff;
            width: 900px;
            max-width: 95%;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 20px 25px rgba(0,0,0,0.1);
        }

        .view-modal-content { /* مودال العرض */
            background: #fff;
            width: 550px;
            max-width: 95%;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 20px 25px rgba(0,0,0,0.1);
        }

        /* ⭐ تكبير مربع الـ Description في الإضافة والتعديل فقط */
        #addDepartmentModal .form-textarea,
        #editDepartmentModal .form-textarea {
            min-height: 170px;     /* ارتفاع أكبر */
            width: 100%;
            resize: vertical;
            font-size: 15px;
            padding: 10px 12px;
        }

        /* 3. تنسيق الشريط البنفسجي في العرض */
        .view-purple-banner {
            height: 12px; width: 100%;
            background: linear-gradient(90deg, #6366f1 0%, #a855f7 100%);
            border-radius: 6px; margin-bottom: 15px; position: relative;
        }
        .view-purple-banner i {
            position: absolute;
            left: 10px; top: 50%;
            transform: translateY(-50%);
            color: white; font-size: 8px;
        }

        /* ⭐ إعادة ستايل مودال العرض (العين) ليظهر بشكل أنيق */
        .view-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .view-modal-header h2 {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 22px;
            color: #1e293b;
            margin: 0;
            font-weight: 700;
        }
        .view-modal-close {
            cursor: pointer;
            font-size: 20px;
            color: #94a3b8;
            background: none;
            border: none;
        }

        .view-dept-name {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }
        .view-dept-code-status {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .view-info-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 12px;
            font-size: 15px;
        }
        .view-desc-container {
            display: grid;
            grid-template-columns: 100px 1fr;
            gap: 10px;
            font-size: 14px;
            color: #475569;
            line-height: 1.6;
        }
        .view-modal-footer {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }
        .btn-close-view {
            flex: 1;
            padding: 10px;
            border: 1px solid #3b82f6;
            color: #3b82f6;
            background: white;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-edit-view {
            flex: 2;
            padding: 10px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        /* 4. توزيع الحقول (Grid) */
        .form-grid-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .full-width { grid-column: span 2; }

        /* 5. أزرار التعديل والحذف */
        .btn-save-main {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-delete-main {
            background: #f1f5f9;
            color: #475569;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-delete-main:hover { background: #fee2e2; color: #ef4444; }

        /* 6. تنسيق حاوية الأزرار في مودال التعديل */
        .modal-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            width: 100%;
        }
        /* ===== FIX: أزرار القسم داخل الكرت ===== */
.department-card {
    display: flex;
    flex-direction: column;
}

.department-actions {
    margin-top: auto;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;                 /* ⭐ يمنع الخروج */
    justify-content: space-between;  /* توزيع جميل */
}

.department-actions .btn,
.department-actions form {
    flex: 1 1 calc(33.333% - 8px);   /* 3 أزرار بنفس السطر */
}

.department-actions .btn {
    display: flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
}

/* زر الحذف */
.department-actions .text-danger {
    border-color: #fecaca !important;
    color: #ef4444 !important;
}

.department-actions .text-danger:hover {
    background-color: #fee2e2 !important;
}

/* موبايل */
@media (max-width: 768px) {
    .department-actions .btn,
    .department-act

    </style>
@endpush

@section('content')

    <header class="top-header">
        <div class="header-left">
            <h1>Hospital Departments 🏢</h1>
            <p>Manage and configure hospital departments</p>
        </div>
        <div class="header-right">
            <button class="btn btn-primary" onclick="openAddDepartmentModal()">
                <i class="fas fa-plus"></i> Add New Department
            </button>
        </div>
    </header>

  <div class="departments-grid">
    @foreach($departments as $dept)
        <div class="department-card">
            <div class="department-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                <i class="fas fa-hospital"></i> {{-- يمكنك لاحقاً جعل الأيقونة متغيرة --}}
            </div>
            <div class="department-header">
                <div>
                    <h3>{{ $dept->name }}</h3>
                    <p style="color: #64748b; font-size: 13px;">{{ $dept->code }}</p>
                </div>
                <span class="badge {{ $dept->is_active ? 'badge-success' : 'badge-danger' }}">
                    {{ $dept->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <p>{{ Str::limit($dept->description, 80) }}</p>
            <div class="department-stats">
                <div class="stat-item">
                    <div class="stat-value">{{ $dept->doctors_count }}</div>
                    <div class="stat-label">Doctors</div>
                </div>
            </div>


     <div class="department-actions">
    <button type="button" class="btn btn-sm btn-outline"
        onclick="openEditModal(
            '{{ $dept->id }}',
            '{{ $dept->name }}',
            '{{ $dept->description }}',
            '{{ $dept->code }}',
            '{{ $dept->is_active }}'
        )">
        <i class="fas fa-edit"></i>&nbsp; Edit
    </button>

    <button type="button" class="btn btn-sm btn-outline"
        onclick="openViewModal(
            '{{ $dept->name }}',
            '{{ $dept->code }}',
            '{{ $dept->description }}',
            '{{ $dept->is_active ? 'Active' : 'Inactive' }}',
            'fas fa-hospital'
        )">
        <i class="fas fa-eye"></i>&nbsp; View
    </button>

    <form action="{{ route('admin.departments.destroy', $dept->id) }}"
          method="POST"
          onsubmit="return confirmDeleteDepartment('{{ $dept->name }}')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline text-danger w-100">
            <i class="fas fa-trash"></i>&nbsp; Delete
        </button>
    </form>
</div>

        </div>
    @endforeach

    {{-- زر الإضافة يبقى كما هو --}}
    <div class="add-department-btn" onclick="openAddDepartmentModal()">
        <i class="fas fa-plus-circle"></i>
        <h3>Add New Department</h3>
        <p>Click to create a new department</p>
    </div>
</div>

    {{-- MODAL 1: ADD --}}
   {{-- MODAL 1: ADD --}}
<div class="modal-overlay" id="addDepartmentModal">
    <div class="modal-wide">
        <div class="modal-header">
            <h2>Add New Department</h2>
            <button class="modal-close" onclick="closeAddDepartmentModal()">&times;</button>
        </div>
        <form action="{{ route('admin.departments.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Department Name *</label>
                <input type="text" name="name" class="form-input" placeholder="Enter department name" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-textarea" placeholder="Describe the department..."></textarea>
            </div>
            <div class="form-grid-layout">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Department Code</label>
                    <input type="text" name="code" class="form-input" placeholder="e.g., EMG" required>
                </div>
            </div>
            <div class="form-actions" style="margin-top: 20px; display: flex; gap: 10px;">
                <button type="button" class="btn btn-outline" onclick="closeAddDepartmentModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Department</button>
            </div>
        </form>
    </div>
</div>

    {{-- MODAL 2: VIEW --}}
    <div class="modal-overlay" id="viewDepartmentModal">
        <div class="view-modal-content">
            <div class="view-modal-header">
                <h2 id="view-header-title">---</h2>
                <button class="view-modal-close" onclick="closeViewModal()">&times;</button>
            </div>
            <div class="view-purple-banner">
                <i id="view-banner-icon"></i>
            </div>
            <div class="view-dept-name" id="view-name-text">---</div>
            <div class="view-dept-code-status" id="view-sub-text">---</div>
            <div class="view-info-label">
                <i class="fas fa-info-circle"></i> Department Information
            </div>
            <div class="view-desc-container">
                <span style="font-weight: 600;">Description:</span>
                <span id="view-desc-text">---</span>
            </div>
            <div class="view-modal-footer">
                <button class="btn-close-view" onclick="closeViewModal()">Close</button>
                <button class="btn-edit-view" onclick="transferToEdit()">
                    <i class="fas fa-edit"></i> Edit Department
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL 3: EDIT --}}
   {{-- MODAL 3: EDIT --}}
<div class="modal-overlay" id="editDepartmentModal">
    <div class="modal-wide">
        <div class="modal-header">
            <h2><i class="fas fa-edit"></i> Edit Department</h2>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editDepartmentForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit-id" name="id">
            
            <div class="form-grid-layout">
                <div class="form-group full-width">
                    <label class="form-label">Department Name *</label>
                    <input type="text" id="edit-name" name="name" class="form-input" required>
                </div>
                <div class="form-group full-width">
                    <label class="form-label">Description</label>
                    <textarea id="edit-desc" name="description" class="form-textarea"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Department Code</label>
                    <input type="text" id="edit-code" name="code" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select id="edit-status" name="is_active" class="form-select">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>
            <!-- 🔥 حاوية الأزرار المحسنة -->
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeEditModal()">Cancel</button>
                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn-save-main">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <button type="button" class="btn-delete-main" onclick="confirmDelete()">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
    <script>
        function openAddDepartmentModal() { document.getElementById('addDepartmentModal').classList.add('active'); }
        function closeAddDepartmentModal() { document.getElementById('addDepartmentModal').classList.remove('active'); }

        function openViewModal(name, code, desc, status, icon) {
            document.getElementById('view-header-title').innerHTML = `<i class="${icon}"></i> ${name}`;
            document.getElementById('view-banner-icon').className = icon;
            document.getElementById('view-name-text').innerText = name;
            document.getElementById('view-sub-text').innerText = `${code} • ${status}`;
            document.getElementById('view-desc-text').innerText = desc;
            document.getElementById('viewDepartmentModal').classList.add('active');
        }
        function closeViewModal() { document.getElementById('viewDepartmentModal').classList.remove('active'); }

    function openEditModal(id, name, desc, code, isActive) {
    // تعبئة الفورم بالبيانات الحالية
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-name').value = name;
    document.getElementById('edit-desc').value = desc;
    document.getElementById('edit-code').value = code;
    
    // تحويل الحالة لنص (1 أو 0) ليتناسب مع الـ Select
    document.getElementById('edit-status').value = isActive;
    
    // تحديث رابط الفورم ليحتوي على الـ ID الصحيح
    document.getElementById('editDepartmentForm').action = "/admin/departments/" + id;
    
    document.getElementById('editDepartmentModal').classList.add('active');
}
function confirmDelete() {
    if (confirm('Are you sure you want to delete this department?')) {
        let id = document.getElementById('edit-id').value;
        let form = document.createElement('form');
        form.action = '/admin/departments/' + id;
        form.method = 'POST';
        form.innerHTML = `
            @csrf
            @method('DELETE')
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
    // دالة تأكيد الحذف من القائمة الرئيسية
function confirmDeleteDepartment(deptName) {
    return confirm(`Are you sure you want to delete "${deptName}" department?\n\n⚠️ This action cannot be undone!`);
}

// دالة حذف من مودال التعديل (موجودة مسبقاً)
function confirmDelete() {
    if (confirm('Are you sure you want to delete this department?')) {
        let id = document.getElementById('edit-id').value;
        let form = document.createElement('form');
        form.action = '/admin/departments/' + id;
        form.method = 'POST';
        form.innerHTML = `
            @csrf
            @method('DELETE')
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
        function closeEditModal() { document.getElementById('editDepartmentModal').classList.remove('active'); }

        function transferToEdit() {
            let name = document.getElementById('view-name-text').innerText;
            let desc = document.getElementById('view-desc-text').innerText;
            let sub = document.getElementById('view-sub-text').innerText.split(' • ');
            closeViewModal();
            setTimeout(() => { openEditModal(name, desc, sub[0], sub[1]); }, 300);
        }

        window.onclick = function(e) {
            if (e.target.classList.contains('modal-overlay')) {
                closeAddDepartmentModal();
                closeViewModal();
                closeEditModal();
            }
        }
    </script>
@endpush