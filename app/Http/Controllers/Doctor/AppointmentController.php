<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        $doctor = Auth::user()->doctorProfile;
        
        if (!$doctor) {
            $appointments = collect();
        } else {
            $appointments = Appointment::where('doctor_id', $doctor->id)
                ->with('patient')
                ->orderBy('appointment_time', 'desc')
                ->get();
        }
        
        return view('doctor.appointments.index', compact('appointments'));
    }
}