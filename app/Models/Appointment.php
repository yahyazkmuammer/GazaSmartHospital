<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PatientProfile;
use App\Models\DoctorProfile;
use App\Models\User;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_time',
        'status',
        'duration',
        'notes',
        'created_by',
        'updated_by',
    ];

    // 🧑‍⚕️ المريض
    public function patient()
    {
        return $this->belongsTo(PatientProfile::class, 'patient_id');
    }

    // 👨‍⚕️ الطبيب
    public function doctor()
    {
        return $this->belongsTo(DoctorProfile::class, 'doctor_id');
    }

    // 👤 من أنشأ الموعد
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ✏️ من عدّل الموعد
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
