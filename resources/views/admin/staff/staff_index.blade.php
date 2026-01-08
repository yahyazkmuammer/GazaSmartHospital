@extends('admin.layouts.master')

@section('content')
<div class="staff-module-wrapper">

    {{-- التنبيهات --}}
    @if(session('success'))
    <div class="toast-overlay" id="flash-toast">
        <div class="ui-toast success">
            <div class="toast-icon"><i class="fas fa-check-circle"></i></div>
            <div class="toast-body">
                <strong>Success!</strong>
                <p>{{ session('success') }}</p>
            </div>
            <button class="toast-close" onclick="this.parentElement.parentElement.remove()">&times;</button>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="toast-overlay" id="flash-toast">
        <div class="ui-toast error">
            <div class="toast-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="toast-body">
                <strong>Error!</strong>
                <p>{{ session('error') }}</p>
            </div>
            <button class="toast-close" onclick="this.parentElement.parentElement.remove()">&times;</button>
        </div>
    </div>
    @endif

    {{-- الهيدر الثابت --}}
    <div class="sticky-master-container">
        <div class="header-top-row">
            <div class="titles">
                <h1 class="main-title">Welcome to Admin Portal! 🛠️</h1>
                <p class="sub-title">Manage your hospital staff members and their roles.</p>
            </div>
            <a href="{{ route('admin.staff.create') }}" class="btn-add-staff">
                <i class="fas fa-plus-circle"></i> Add New Staff
            </a>
        </div>

        {{-- الكروت الإحصائية --}}
        <div class="stats-grid">
            <div class="s-card blue-border">
                <div class="s-icon i-blue"><i class="fas fa-user-md"></i></div>
                <div class="s-info">
                    <h3 id="count-doctors">0</h3>
                    <p>Doctors</p>
                </div>
            </div>
            <div class="s-card red-border">
                <div class="s-icon i-red"><i class="fas fa-pills"></i></div>
                <div class="s-info">
                    <h3 id="count-pharmacists">0</h3>
                    <p>Pharmacists</p>
                </div>
            </div>
            <div class="s-card green-border">
                <div class="s-icon i-green"><i class="fas fa-users"></i></div>
                <div class="s-info">
                    <h3 id="count-total">0</h3>
                    <p>Total Staff</p>
                </div>
            </div>
            <div class="s-card purple-border">
                <div class="s-icon i-purple"><i class="fas fa-check-circle"></i></div>
                <div class="s-info">
                    <h3 id="count-active">0</h3>
                    <p>Active Now</p>
                </div>
            </div>
        </div>

        {{-- شريط البحث والفلترة --}}
        <div class="filter-bar">
            <div class="search-input-group">
                <i class="fas fa-search"></i>
                <input type="text" id="liveSearch" placeholder="Search by name, ID, or department..." autocomplete="off">
            </div>
            <div class="filter-options">
                <select id="roleFilter">
                    <option value="">All Roles</option>
                    <option value="doctor">Doctor</option>
                    <option value="pharmacist">Pharmacist</option>
                    <option value="nurse">Nurse</option>
                    <option value="receptionist">Receptionist</option>
                </select>
                <button class="btn-clear" onclick="resetFilters()">Clear Filters</button>
            </div>
        </div>
    </div>

    {{-- منطقة الجدول --}}
    <div class="table-area">
        <div class="table-card">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Staff Member</th>
                        <th>Employee ID</th>
                        <th>Role / Dept</th>
                        <th>Join Date</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @foreach($staff as $member)
                    <tr class="staff-row" data-role="{{ strtolower($member->role) }}" data-status="{{ strtolower($member->status) }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="user-cell">
                                <div class="avatar">{{ strtoupper(substr($member->name,0,1)) }}</div>
                                <div class="user-meta">
                                    <span class="u-name">{{ $member->name }}</span>
                                    <small class="u-email">{{ $member->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td><code>{{ $member->staffDetail->employee_id ?? 'N/A' }}</code></td>
                        <td>
                            <div class="role-dept">
                                <strong>{{ ucfirst($member->role) }}</strong>
                                <span>{{ $member->staffDetail->departmentRelation->name ?? '—' }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="date-txt">
                                <i class="far fa-calendar-alt"></i>
                                {{ optional($member->created_at)->format('M d, Y') ?? 'N/A' }}
                            </span>
                        </td>
                        <td><span class="pill-status {{ $member->status }}">{{ ucfirst($member->status) }}</span></td>
                        <td>
                            <div class="action-btns">
                                <button class="a-btn view" title="View Details"
                                    onclick="showStaffDetails(
                                        {{ $member->id }},
                                        '{{ $member->name }}',
                                        '{{ $member->email }}',
                                        '{{ $member->role }}',
                                        '{{ $member->status }}',
                                        '{{ $member->staffDetail->employee_id ?? 'N/A' }}',
                                        '{{ $member->staffDetail->phone ?? '—' }}',
                                        '{{ $member->staffDetail->departmentRelation->name ?? '—' }}',
                                        '{{ $member->staffDetail->specialization ?? '—' }}',
                                        '{{ optional($member->created_at)->format('M d, Y') ?? 'N/A' }}'
                                    )">
                                    <i class="fas fa-eye"></i>
                                </button>

                                <a href="{{ route('admin.staff.edit',$member->id) }}" class="a-btn edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.staff.destroy',$member->id) }}" method="POST" style="display:inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="a-btn delete" title="Delete" onclick="return confirm('Delete this staff member?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- الـ Modal --}}
    <div class="modal-overlay" id="detailsModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fas fa-id-card"></i> Staff Profile</h3>
                <button class="btn-close-modal" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="profile-header">
                    <div id="modal-avatar" class="avatar-l"></div>
                    <div class="profile-main">
                        <h2 id="modal-name"></h2>
                        <p id="modal-subtitle"></p>
                        <span id="modal-status" class="pill-status"></span>
                    </div>
                </div>
                <div class="info-grid">
                    <div class="info-sec">
                        <label>Personal Information</label>
                        <div class="i-row"><span>ID:</span> <strong id="modal-id"></strong></div>
                        <div class="i-row"><span>Email:</span> <strong id="modal-email"></strong></div>
                        <div class="i-row"><span>Phone:</span> <strong id="modal-phone"></strong></div>
                    </div>
                    <div class="info-sec">
                        <label>Professional Information</label>
                        <div class="i-row"><span>Role:</span> <strong id="modal-role"></strong></div>
                        <div class="i-row"><span>Department:</span> <strong id="modal-dept"></strong></div>
                        <div class="i-row"><span>Specialization:</span> <strong id="modal-spec"></strong></div>
                        <div class="i-row"><span>Join Date:</span> <strong id="modal-join"></strong></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" onclick="closeModal()">Close</button>
                <a href="#" id="modal-edit-btn" class="btn-confirm-edit"><i class="fas fa-edit"></i> Edit Staff</a>
            </div>
        </div>
    </div>

</div>

<style>
    /* 🎨 التصميم العام */
    :root {
        --blue: #4318ff;
        --text: #2b3674;
        --sub: #a3aed0;
        --bg: #f4f7fe;
        --success: #05cd99;
        --danger: #ee5d50;
    }

    .staff-module-wrapper {
        background: var(--bg);
        min-height: 100vh;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* 🚀 حل مشكلة الشفافية والتداخل */
    .sticky-master-container {
        position: sticky;
        top: 0;
        z-index: 1000;
        background: var(--bg);
        padding: 25px 30px 15px 30px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .header-top-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .main-title {
        font-size: 26px;
        color: var(--text);
        font-weight: 800;
        margin: 0;
    }

    .btn-add-staff {
        background: var(--blue);
        color: #fff !important;
        padding: 12px 25px;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(67, 24, 255, 0.3);
    }

    /* الكروت */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }

    .s-card {
        background: #fff;
        padding: 18px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
        border-left: 5px solid #eee;
    }

    .s-card.blue-border {
        border-left-color: var(--blue);
    }

    .s-card.red-border {
        border-left-color: var(--danger);
    }

    .s-card.green-border {
        border-left-color: var(--success);
    }

    .s-card.purple-border {
        border-left-color: #7551ff;
    }

    .s-icon {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .i-blue {
        background: #e9f3ff;
        color: var(--blue);
    }

    .i-red {
        background: #feeff2;
        color: var(--danger);
    }

    .i-green {
        background: #e2f9ef;
        color: var(--success);
    }

    .i-purple {
        background: #f4f7fe;
        color: #7551ff;
    }

    .s-info h3 {
        margin: 0;
        font-size: 22px;
        color: var(--text);
    }

    .s-info p {
        margin: 0;
        font-size: 12px;
        color: var(--sub);
        font-weight: 700;
    }

    /* البحث والفلترة */
    .filter-bar {
        background: #fff;
        padding: 10px 20px;
        border-radius: 16px;
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .search-input-group {
        flex: 1;
        display: flex;
        align-items: center;
        background: #f4f7fe;
        border-radius: 12px;
        padding: 0 15px;
    }

    .search-input-group input {
        border: none;
        background: none;
        padding: 12px;
        width: 100%;
        outline: none;
        font-weight: 600;
        color: var(--text);
    }

    .filter-options select {
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #eee;
        font-weight: 700;
        color: var(--text);
    }

    .btn-clear {
        border: none;
        background: none;
        color: var(--blue);
        font-weight: 800;
        cursor: pointer;
    }

    /* الجدول */
    .table-area {
        padding: 0 30px 40px 30px;
    }

    .table-card {
        background: #fff;
        border-radius: 25px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
    }

    .modern-table {
        width: 100%;
        border-collapse: collapse;
    }

    .modern-table th {
        text-align: left;
        padding: 15px;
        color: var(--sub);
        font-size: 11px;
        text-transform: uppercase;
        border-bottom: 1px solid #f4f7fe;
    }

    .modern-table td {
        padding: 18px 15px;
        border-bottom: 1px solid #f4f7fe;
        font-size: 14px;
        color: var(--text);
    }

    .user-cell {
        display: flex;
        align-items: center;
    }

    .avatar {
        width: 38px;
        height: 38px;
        background: var(--bg);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        color: var(--blue);
        margin-right: 12px;
    }

    .u-name {
        font-weight: 700;
        display: block;
    }

    .u-email {
        color: var(--sub);
        font-size: 12px;
    }

    .date-txt {
        font-weight: 600;
        color: #4a5568;
    }

    .pill-status {
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
    }

    .pill-status.active {
        background: #e2f9ef;
        color: var(--success);
    }

    .pill-status.inactive {
        background: #feeef2;
        color: var(--danger);
    }

    .action-btns {
        display: flex;
        gap: 8px;
    }

    .a-btn {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        border: 1px solid #eee;
        background: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
    }

    .a-btn.view,
    .a-btn.edit {
        color: var(--blue);
    }

    .a-btn.delete {
        color: var(--danger);
    }

    /* الـ Modal */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 2000;
        backdrop-filter: blur(4px);
    }

    .modal-box {
        background: #fff;
        width: 620px;
        border-radius: 24px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        animation: zoomIn 0.3s;
    }

    .modal-header {
        padding: 20px 30px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
    }

    .modal-body {
        padding: 30px;
    }

    .profile-header {
        display: flex;
        gap: 20px;
        margin-bottom: 25px;
        align-items: center;
    }

    .avatar-l {
        width: 70px;
        height: 70px;
        background: var(--bg);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 800;
        color: var(--blue);
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .info-sec label {
        display: block;
        font-size: 11px;
        font-weight: 800;
        color: var(--sub);
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .i-row {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        margin-bottom: 8px;
        border-bottom: 1px dashed #eee;
        padding-bottom: 4px;
    }

    .modal-footer {
        padding: 20px 30px;
        background: #fafafa;
        border-radius: 0 0 24px 24px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-confirm-edit {
        background: var(--blue);
        color: #fff !important;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-cancel {
        background: #fff;
        border: 1px solid #ddd;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    /* التنبيه */
    .toast-overlay {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 3000;
    }

    .ui-toast {
        background: #fff;
        border-radius: 15px;
        padding: 15px 25px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        min-width: 320px;
        animation: slideIn 0.4s;
    }

    .ui-toast.success {
        border-left: 6px solid var(--success);
    }

    .ui-toast.error {
        border-left: 6px solid var(--danger);
    }

    @keyframes slideIn {
        from {
            transform: translateX(100%);
        }
        to {
            transform: translateX(0);
        }
    }

    @keyframes zoomIn {
        from {
            transform: scale(0.9);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }
</style>

<script>
    // --- 🛠️ البحث وتحديث الإحصائيات لحظياً ---
    const search = document.getElementById('liveSearch');
    const filter = document.getElementById('roleFilter');
    const rows = document.querySelectorAll('.staff-row');

    function updateStaffStats() {
        const q = search.value.toLowerCase();
        const roleVal = filter.value.toLowerCase();
        let d = 0, p = 0, t = 0, a = 0;

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            const role = row.getAttribute('data-role');
            const status = row.getAttribute('data-status');
            const isMatch = text.includes(q) && (roleVal === "" || role === roleVal);

            if (isMatch) {
                row.style.display = "";
                t++;
                if (role === 'doctor') d++;
                if (role === 'pharmacist') p++;
                if (status === 'active') a++;
            } else {
                row.style.display = "none";
            }
        });

        document.getElementById('count-doctors').innerText = d;
        document.getElementById('count-pharmacists').innerText = p;
        document.getElementById('count-total').innerText = t;
        document.getElementById('count-active').innerText = a;
    }

    search.addEventListener('input', updateStaffStats);
    filter.addEventListener('change', updateStaffStats);
    window.onload = updateStaffStats;

    function resetFilters() {
        search.value = "";
        filter.value = "";
        updateStaffStats();
    }

    // --- 🕒 إخفاء التنبيه تلقائياً ---
    setTimeout(() => {
        const toast = document.getElementById('flash-toast');
        if (toast) {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 600);
        }
    }, 3000);

    // --- 📦 الـ Modal ووظائفها ---
    function showStaffDetails(
        userId, name, email, role, status, 
        employeeId, phone, department, specialization, joinDate
    ) {
        document.getElementById('modal-name').innerText = name;
        document.getElementById('modal-avatar').innerText = name[0].toUpperCase();
        document.getElementById('modal-subtitle').innerText = `${role} • ${department}`;

        const statusPill = document.getElementById('modal-status');
        statusPill.innerText = status;
        statusPill.className = 'pill-status ' + status;

        document.getElementById('modal-id').innerText = employeeId;
        document.getElementById('modal-email').innerText = email;
        document.getElementById('modal-phone').innerText = phone;
        document.getElementById('modal-role').innerText = role;
        document.getElementById('modal-dept').innerText = department;
        document.getElementById('modal-spec').innerText = specialization;
        document.getElementById('modal-join').innerText = joinDate;

        document.getElementById('modal-edit-btn').href = `/admin/staff/${userId}/edit`;
        document.getElementById('detailsModal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('detailsModal').style.display = 'none';
    }

    window.onclick = function(e) {
        if (e.target == document.getElementById('detailsModal')) closeModal();
    }
</script>
@endsection