<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorProfile;
use App\Models\PatientProfile;
use App\Models\Appointment;
use App\Models\Prescription;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // جلب DoctorProfile أو إنشاء object فارغ
        $doctor = DoctorProfile::where('user_id', $user->id)->first();
        
        if (!$doctor) {
            // إنشاء object فارغ للعرض فقط
            $doctor = (object) [
                'id' => null,
                'specialization' => 'General Medicine',
                'phone' => '+970 59 000 0000',
                'years_of_experience' => 5,
                'user' => $user,
                'department' => (object) ['name' => 'General Medicine'] // حل المشكلة
            ];
        }
        
        // إحصائيات
        $stats = [
            'total_patients' => 0,
            'today_appointments' => 0,
            'total_prescriptions' => 0,
        ];
        
        // إذا فيه دكتور حقيقي، احسب الإحصائيات
        if ($doctor && isset($doctor->id) && $doctor->id) {
            $stats = [
                'total_patients' => PatientProfile::where('doctor_id', $doctor->id)->count(),
                'today_appointments' => Appointment::where('doctor_id', $doctor->id)
                    ->whereDate('appointment_time', Carbon::today())
                    ->count(),
                'total_prescriptions' => Prescription::where('doctor_id', $doctor->id)->count(),
            ];
        }
        
        return view('doctor.profile.index', compact('doctor', 'stats'));
    }
}