<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientProfile extends Model
{
    use HasFactory;

    protected $table = 'patients';

    protected $fillable = [
        'user_id',
        'patient_id',
        'dob',
        'gender',
        'phone',
        'address',
        'city',
        'department_id',
        'doctor_id',
        'medical_history',
        'status',
    ];

    // العلاقة مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // العلاقة مع القسم
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    // العلاقة مع الدكتور
    public function doctor()
    {
        return $this->belongsTo(DoctorProfile::class, 'doctor_id');
    }
}