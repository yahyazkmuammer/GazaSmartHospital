<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['staffDetail.departmentRelation'])
            ->whereIn('role', ['doctor', 'nurse', 'pharmacist', 'receptionist', 'admin']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhereHas('staffDetail', function($q) use ($request) {
                      $q->where('employee_id', 'like', '%' . $request->search . '%')
                        ->orWhere('department', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $staff = $query->latest()->get();
        return view('admin.staff.staff_index', compact('staff'));
    }

    public function create()
    {
        $departments = Department::where('is_active', 1)->get();
        return view('admin.staff.create_staff', compact('departments'));
    }

    public function store(Request $request)
    {
        $allowedRoles = ['doctor', 'nurse', 'pharmacist', 'receptionist', 'admin', 'lab_technician', 'radiologist'];
        
        $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email',
            'username'      => 'required|alpha_dash|unique:users,username',
            'password'      => 'required|min:8',
            'staff_type'    => ['required', Rule::in($allowedRoles)],
            'department_id' => 'required|exists:departments,id',
            'phone'         => 'required|string|max:20',
            'employee_id'   => 'nullable|string|max:50',
        ]);

        try {
            DB::transaction(function () use ($request, $allowedRoles) {
                $role = in_array($request->staff_type, $allowedRoles) 
                    ? $request->staff_type 
                    : 'staff';
                
                $fullName = trim($request->first_name . ' ' . $request->last_name);
                
                // 1. إنشاء المستخدم
                $user = User::create([
                    'name'     => $fullName,
                    'email'    => $request->email,
                    'username' => $request->username,
                    'password' => Hash::make($request->password),
                    'role'     => $role,
                    'status'   => $request->status ?? 'active',
                ]);

                // 2. جلب معلومات القسم
                $department = Department::find($request->department_id);
                $departmentName = $department ? $department->name : 'General';
                
                // 3. توليد Employee ID تلقائياً
                if (!$request->filled('employee_id')) {
                    $prefixes = [
                        'doctor' => 'DOC',
                        'nurse' => 'NUR', 
                        'pharmacist' => 'PHA',
                        'receptionist' => 'REC',
                        'admin' => 'ADM',
                        'lab_technician' => 'LAB',
                        'radiologist' => 'RAD'
                    ];
                    $prefix = $prefixes[$role] ?? 'EMP';
                    $employeeId = $prefix . '-' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
                } else {
                    $employeeId = $request->employee_id;
                }
                
                // 4. إنشاء تفاصيل الموظف
             $user->staffDetail()->create([
    'first_name'     => $request->first_name,
    'last_name'      => $request->last_name,
    'staff_type'     => $role,
    'phone'          => $request->phone,
    'dob'            => $request->dob,
    'gender'         => $request->gender,
    'address'        => $request->address,
    // 'department'     => $departmentName,      // تم حذف هذا العمود
    'department_id'  => $request->department_id, // استخدم هذا فقط
    'designation'    => $request->designation,
    'qualification'  => $request->qualification,
    'specialization' => $request->specialization,
    'experience'     => $request->experience ?? 0,
    'employee_id'    => $employeeId,
]);
            });

            if ($request->has('save_and_add_another')) {
                return redirect()->back()->with('success', 'Staff member added successfully!');
            }

            return redirect()->route('admin.staff.index')->with('success', 'Staff member added successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

  public function edit($id)
{
    $member = User::with(['staffDetail.departmentRelation'])->findOrFail($id);
    $departments = Department::where('is_active', 1)->get();
    
    // غير هذا السطر - استخدم اسم الـ view الصحيح:
    return view('admin.staff.create_staff', compact('member', 'departments'));
    // اسم الملف هو: create_staff.blade.php
}

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $allowedRoles = ['doctor', 'nurse', 'pharmacist', 'receptionist', 'admin', 'lab_technician', 'radiologist'];

        $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email,' . $user->id,
            'username'      => 'required|alpha_dash|unique:users,username,' . $user->id,
            'staff_type'    => ['required', Rule::in($allowedRoles)],
            'department_id' => 'required|exists:departments,id',
            'phone'         => 'required|string|max:20',
            'employee_id'   => 'nullable|string|max:50',
            'password'      => 'nullable|min:8',
        ]);

        try {
            DB::transaction(function () use ($request, $user, $allowedRoles) {
                $role = in_array($request->staff_type, $allowedRoles) 
                    ? $request->staff_type 
                    : $user->role;
                
                $fullName = trim($request->first_name . ' ' . $request->last_name);
                
                // 1. تحديث بيانات المستخدم
                $user->update([
                    'name'     => $fullName,
                    'email'    => $request->email,
                    'username' => $request->username,
                    'role'     => $role,
                    'status'   => $request->status ?? $user->status,
                ]);

                // 2. تحديث كلمة المرور إذا تم إدخالها
                if ($request->filled('password')) {
                    $user->update([
                        'password' => Hash::make($request->password)
                    ]);
                }

                // 3. جلب معلومات القسم
                $department = Department::find($request->department_id);
                $departmentName = $department ? $department->name : 
                    ($user->staffDetail->department ?? 'General');
                
                // 4. Employee ID
                $employeeId = $request->employee_id ?? $user->staffDetail->employee_id;
                if (!$employeeId) {
                    $prefixes = [
                        'doctor' => 'DOC',
                        'nurse' => 'NUR', 
                        'pharmacist' => 'PHA',
                        'receptionist' => 'REC',
                        'admin' => 'ADM',
                        'lab_technician' => 'LAB',
                        'radiologist' => 'RAD'
                    ];
                    $prefix = $prefixes[$role] ?? 'EMP';
                    $employeeId = $prefix . '-' . str_pad($user->id, 4, '0', STR_PAD_LEFT);
                }
                
                // 5. تحديث أو إنشاء تفاصيل الموظف
             $user->staffDetail()->updateOrCreate(
    ['user_id' => $user->id],
    [
        'first_name'     => $request->first_name,
        'last_name'      => $request->last_name,
        'staff_type'     => $role,
        'phone'          => $request->phone,
        'dob'            => $request->dob,
        'gender'         => $request->gender,
        'address'        => $request->address,
        // 'department'     => $departmentName,    // احذف هذا
        'department_id'  => $request->department_id,
        'designation'    => $request->designation,
        'qualification'  => $request->qualification,
        'specialization' => $request->specialization,
        'experience'     => $request->experience ?? 0,
        'employee_id'    => $employeeId,
    ]
);
            });

            return redirect()->route('admin.staff.index')->with('success', 'Staff record updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Update failed: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->staffDetail) {
            $user->staffDetail()->delete();
        }

        $user->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Staff member deleted!');
    }
}