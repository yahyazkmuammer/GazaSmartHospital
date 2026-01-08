<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\PatientProfile;
use App\Http\Controllers\Controller;
use App\Models\Patient; // تأكد من إنشاء الموديل كما فعلنا سابقاً
// use App\Models\Appointment; // فعلها عندما تنشئ جدول المواعيد

class DashboardController extends Controller
{
    public function index()
    {
        // 1. جلب عدد الأطباء الذين يحملون دور doctor وحالتهم active
        $activeDoctorsCount = User::where('role', 'doctor')
                                  ->where('status', 'active')
                                  ->count();

        // 2. جلب إحصائيات المرضى من جدول Patients
        // نستخدم class_exists للتأكد أنك أنشأت الموديل لكي لا يظهر خطأ
        $totalPatients = class_exists(PatientProfile::class) ? PatientProfile::count() : 0;
        $activePatients = class_exists(PatientProfile::class) ? PatientProfile::where('status', 'active')->count() : 0;

        // 3. المواعيد (مؤقتاً 0 حتى تبني جدول المواعيد)
        $todaysAppointments = 0;

        // تمرير البيانات للـ Blade
        return view('admin.dashboard', compact(
            'activeDoctorsCount', 
            'totalPatients', 
            'activePatients', 
            'todaysAppointments'
        ));
    }
}