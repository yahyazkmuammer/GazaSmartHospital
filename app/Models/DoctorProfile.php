<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialization',
        'department_id',
        'phone',
        'years_of_experience',
        'created_by',
        'updated_by',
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

    // العلاقة مع المرضى
   public function patients()
{
    return $this->hasMany(PatientProfile::class, 'doctor_id');
}
public function appointments()
{
    return $this->hasMany(Appointment::class, 'doctor_id');
}
public function prescriptions()
{
    return $this->hasMany(Prescription::class, 'doctor_id');
}
}