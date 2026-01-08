<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PatientProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Department;
use App\Models\DoctorProfile;

class PatientRecordsController extends Controller
{
    /**
     * 📋 عرض صفحة المرضى مع العلاقات
     */
    public function index(Request $request)
    {
        // استخدم Eloquent مع العلاقات
        $patients = PatientProfile::with(['user', 'department', 'doctor.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.patients.index', compact('patients'));
    }

    /**
     * ➕ صفحة إضافة مريض مع الأقسام
     */
    public function create()
    {
        // جلب الأقسام النشطة فقط
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'description']);
            
        return view('admin.patients.create', compact('departments'));
    }

    /**
     * 💾 حفظ مريض جديد مع القسم والدكتور
     */
    public function store(Request $request)
    {
        // التحقق من البيانات
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'phone'         => 'required',
            'dob'           => 'required|date',
            'gender'        => 'required|in:Male,Female',
            'department_id' => 'nullable|exists:departments,id',
            'doctor_id'     => 'nullable|exists:doctor_profiles,id',
        ]);

        // تحقق إضافي: إذا تم اختيار طبيب، تأكد أنه ينتمي للقسم المختار
        if ($validated['doctor_id'] && $validated['department_id']) {
            $doctor = DoctorProfile::find($validated['doctor_id']);
            if ($doctor && $doctor->department_id != $validated['department_id']) {
                return back()
                    ->with('error', 'The selected doctor does not belong to the chosen department')
                    ->withInput();
            }
        }

        try {
            DB::beginTransaction();

            // 1️⃣ إنشاء المستخدم
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'username' => strstr($validated['email'], '@', true) . rand(10, 99),
                'password' => bcrypt('12345678'),
                'role'     => 'patient',
                'status'   => 'active',
            ]);

            // 2️⃣ إنشاء ملف المريض مع القسم والدكتور
            $patient = PatientProfile::create([
                'user_id'          => $user->id,
                'patient_id'       => 'P-' . (1000 + PatientProfile::count() + 1),
                'dob'              => $validated['dob'],
                'gender'           => $validated['gender'],
                'phone'            => $validated['phone'],
                'address'          => $request->address,
                'city'             => $request->city,
                'department_id'    => $validated['department_id'] ?? null,
                'doctor_id'        => $validated['doctor_id'] ?? null,
                'medical_history'  => $request->medical_history,
                'status'           => 'Active',
            ]);

            DB::commit();

            Log::info('تم إضافة مريض جديد', [
                'patient_id'    => $patient->patient_id,
                'user_id'       => $user->id,
                'department_id' => $patient->department_id,
                'doctor_id'     => $patient->doctor_id
            ]);

            return redirect()
                ->route('admin.patients.index')
                ->with('success', 'تم حفظ المريض بنجاح')
                ->with('patient_id', $patient->patient_id);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('خطأ في حفظ المريض: ' . $e->getMessage());
            
            return back()
                ->with('error', 'حدث خطأ: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * 📋 جلب الأطباء حسب القسم
     */
    public function getDoctorsByDepartment($departmentId)
    {
        $doctors = DoctorProfile::where('department_id', $departmentId)
            ->with('user')
            ->whereHas('user', function($q) {
                $q->where('status', 'active');
            })
            ->get();

        return response()->json([
            'success' => true,
            'doctors' => $doctors
        ]);
    }

    /**
     * 👁️ عرض بيانات المريض مع القسم والدكتور
     */
    public function show($id)
    {
        $patient = PatientProfile::with(['user', 'department', 'doctor.user'])
            ->findOrFail($id);

        return view('admin.patients.partials.view', compact('patient'));
    }

    /**
     * ✏️ صفحة تعديل المريض مع الأقسام
     */
    public function edit($id)
    {
        $patient = PatientProfile::with(['user', 'department', 'doctor.user'])
            ->findOrFail($id);
            
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return view('admin.patients.partials.edit', compact('patient', 'departments'));
    }

    /**
     * 💾 تحديث بيانات المريض
     */
    public function update(Request $request, $id)
    {
        try {
            // البحث عن المريض
            $patient = PatientProfile::findOrFail($id);
            
            // التحقق من البيانات
            $validated = $request->validate([
                'name'            => 'required|string|max:255',
                'email'           => 'required|email',
                'dob'             => 'required|date',
                'gender'          => 'required|in:Male,Female',
                'phone'           => 'required|string',
                'address'         => 'nullable|string',
                'city'            => 'nullable|string',
                'department_id'   => 'nullable|exists:departments,id',
                'doctor_id'       => 'nullable|exists:doctor_profiles,id',
                'medical_history' => 'nullable|string',
                'status'          => 'required|in:Active,Discharged',
            ]);

            DB::beginTransaction();

            // 1. تحديث بيانات المستخدم
            if ($patient->user) {
                $user = $patient->user;
                if ($user->email != $validated['email']) {
                    $emailExists = User::where('email', $validated['email'])
                        ->where('id', '!=', $user->id)
                        ->exists();
                    
                    if ($emailExists) {
                        return response()->json([
                            'success' => false,
                            'message' => 'البريد الإلكتروني مستخدم بالفعل'
                        ], 422);
                    }
                }
                
                $user->update([
                    'name'  => $validated['name'],
                    'email' => $validated['email'],
                ]);
            }

            // 2. تحديث بيانات المريض
            $patient->update([
                'dob'              => $validated['dob'],
                'gender'           => $validated['gender'],
                'phone'            => $validated['phone'],
                'address'          => $validated['address'] ?? $patient->address,
                'city'             => $validated['city'] ?? $patient->city,
                'department_id'    => $validated['department_id'] ?? $patient->department_id,
                'doctor_id'        => $validated['doctor_id'] ?? $patient->doctor_id,
                'medical_history'  => $validated['medical_history'] ?? $patient->medical_history,
                'status'           => $validated['status'],
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث بيانات المريض بنجاح'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'خطأ في التحقق من البيانات',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('خطأ في تحديث المريض: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 🗑️ حذف المريض
     */
    public function destroy($id)
    {
        try {
            $patient = PatientProfile::findOrFail($id);
            
            // حذف المريض والمستخدم المرتبط به
            $patient->user()->delete();
            $patient->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'تم حذف المريض بنجاح'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }
}