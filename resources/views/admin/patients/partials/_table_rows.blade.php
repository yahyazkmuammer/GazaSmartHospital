@forelse($patients as $patient)
@php
    $userName = $patient->user ? $patient->user->name : ($patient->user_name ?? 'غير متوفر');
    $userEmail = $patient->user ? $patient->user->email : ($patient->user_email ?? 'غير متوفر');
@endphp
<tr>
    <td><span class="fw-bold text-primary">{{ $patient->patient_id }}</span></td>

    <td>
        @if($userName && $userName !== 'غير متوفر')
            <div class="d-flex flex-column">
                <strong class="text-dark">{{ $userName }}</strong>
                <small class="text-muted" style="font-size: 0.85rem;">{{ $userEmail }}</small>
                @if(!$patient->user)
                    <small class="text-warning" style="font-size: 0.7rem;">(مربوط يدويًا)</small>
                @endif
            </div>
        @else
            <span class="text-danger small">
                <i class="fas fa-exclamation-triangle"></i>
                بيانات المستخدم مفقودة
                @if($patient->user_id)
                    <br><small>User ID: {{ $patient->user_id }}</small>
                @endif
            </span>
        @endif
    </td>

    <td>
        @if($patient->dob)
            {{ \Carbon\Carbon::parse($patient->dob)->age }} years
        @else
            N/A
        @endif
        <br>
        <small class="text-muted text-capitalize">{{ $patient->gender ?? 'غير محدد' }}</small>
    </td>

    <td>{{ $patient->phone ?? 'غير محدد' }}</td>

    <td>
        @if($patient->created_at)
            {{ \Carbon\Carbon::parse($patient->created_at)->format('Y-m-d') }}
        @else
            N/A
        @endif
    </td>

    <td>
        @if(($patient->status ?? 'Active') === 'Active')
            <span class="badge bg-light-success text-success border border-success px-3">Active</span>
        @else
            <span class="badge bg-light-secondary text-secondary border border-secondary px-3">Discharged</span>
        @endif
    </td>

    <td>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" title="عرض" onclick="viewPatient({{ $patient->id }})">
                <i class="fas fa-eye"></i>
            </button>
            <button class="btn btn-sm btn-outline-warning" title="تعديل" onclick="editPatient({{ $patient->id }})">
                <i class="fas fa-pen"></i>
            </button>
            <button class="btn btn-sm btn-outline-danger" title="حذف" onclick="deletePatient({{ $patient->id }})">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="text-center py-5">
        <div class="text-muted">
            <i class="fas fa-user-slash fa-3x mb-3"></i>
            <p>لا يوجد مرضى مسجلين حالياً</p>
        </div>
    </td>
</tr>
@endforelse
@section('scripts')
<script>
$(document).ready(function() {
    // تحميل البيانات تلقائيًا كل 5 ثواني (اختياري)
    setInterval(function() {
        reloadPatientsTable();
    }, 5000);

    // إعادة تحميل الجدول بعد إضافة مريض
    @if(session('success'))
        toastr.success('{{ session('success') }}');
        reloadPatientsTable();
    @endif
});

// دالة لإعادة تحميل الجدول
function reloadPatientsTable() {
    $.ajax({
        url: '{{ route("admin.patients.index") }}',
        method: 'GET',
        data: { ajax: true },
        success: function(response) {
            var data = typeof response === 'string' ? JSON.parse(response) : response;
            $('#patientsTable tbody').html(data.html);
        },
        error: function() {
            console.log('فشل في تحميل البيانات');
        }
    });
}

// دالة لعرض المريض
function viewPatient(id) {
    $.ajax({
        url: '/admin/patients/' + id,
        method: 'GET',
        success: function(response) {
            $('#viewModal .modal-body').html(response);
            $('#viewModal').modal('show');
        }
    });
}

// دالة لتعديل المريض
function editPatient(id) {
    $.ajax({
        url: '/admin/patients/' + id + '/edit',
        method: 'GET',
        success: function(response) {
            $('#editModal .modal-body').html(response);
            $('#editModal').modal('show');
        }
    });
}

// دالة لحذف المريض
function deletePatient(id) {
    if (confirm('هل أنت متأكد من حذف هذا المريض؟')) {
        $.ajax({
            url: '/admin/patients/' + id,
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    toastr.success('تم حذف المريض بنجاح');
                    reloadPatientsTable();
                }
            }
        });
    }
}
</script>
@endsection