<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\PatientProfile;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    public function index()
    {
        // جلب الدكتور المسجل دخول
        $user = Auth::user();
        
        // تحقق إذا الدكتور له بروفايل
        if (!$user->doctorProfile) {
            // إذا مافيش بروفايل، أرجع بيانات فارغة
            $patients = collect(); // مجموعة فارغة
        } else {
            // جلب مرضى الدكتور
            $doctorId = $user->doctorProfile->id;
            $patients = PatientProfile::where('doctor_id', $doctorId)->get();
        }
        
        // للاختبار: أرجع بيانات تجريبية إذا مافيش مرضى
        if ($patients->count() === 0) {
            $patients = PatientProfile::take(3)->get(); // أول 3 مرضى للاختبار
        }
        
        
        return view('doctor.patients.index', compact('patients'));
    }
}