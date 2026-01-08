<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{
    public function index()
    {
        $doctor = Auth::user()->doctorProfile;
        
        if (!$doctor) {
            $prescriptions = collect();
        } else {
            $prescriptions = Prescription::where('doctor_id', $doctor->id)
                ->with(['patient', 'doctor'])
                ->get();
        }
        
        return view('doctor.prescriptions.index', compact('prescriptions'));
    }
}