<?php

namespace App\Http\Controllers\Doctor;

use Carbon\Carbon;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\PatientProfile;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\DoctorProfile; // استدعاء الموديل الصحيح

class DashboardController extends Controller
{
    public function index()
    {
        // ملاحظة: حالياً سنفترض أن الطبيب يحمل الرقم 1 
        // لاحقاً سنستخدم Auth::user()->doctorProfile->id
        $doctorId = 1; 

        $stats = [
            // إحصائية المرضى (عامة أو حسب الطبيب إذا كان هناك علاقة)
            'total_patients'      => PatientProfile::count(),
            
            // إحصائية مواعيد اليوم (تم تعديل اسم العمود إلى appointment_time)
            'today_appointments'  => Appointment::where('doctor_id', $doctorId)
                                              ->whereDate('appointment_time', Carbon::today())
                                              ->count(),
            
            // إحصائية الوصفات الطبية الخاصة بهذا الطبيب
            'total_prescriptions' => Prescription::where('doctor_id', $doctorId)->count(),
            
            // التحقق مما إذا كان الطبيب قد وضع جدولاً أم لا (سنربطها بـ DoctorProfile لاحقاً)
            'has_availability'    => true, 
        ];

        return view('doctor.index', compact('stats'));
    }
}