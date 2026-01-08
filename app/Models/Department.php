<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'code',
        'description',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ===== العلاقات القديمة (DoctorProfile) =====
    public function doctorProfiles()
    {
        return $this->hasMany(DoctorProfile::class, 'department_id');
    }

    public function doctors()
    {
        return $this->hasMany(DoctorProfile::class, 'department_id')
            ->whereHas('user', function($query) {
                $query->where('status', 'active');
            });
    }

    // ===== العلاقات الجديدة (StaffDetail) =====
    
    // العلاقة مع جميع الموظفين عبر staff_details
    public function staffMembers()
    {
        return $this->hasMany(StaffDetail::class, 'department_id');
    }

    // العلاقة مع الأطباء فقط عبر staff_details
  public function staffDoctors()
{
    return $this->hasMany(StaffDetail::class, 'department_id')
        ->where('staff_type', 'doctor')
        ->whereHas('user', function($query) {
            $query->where('status', 'active');
        });
}

    // علاقة مباشرة مع مستخدمين الأطباء
    public function usersDoctors()
    {
        return $this->hasManyThrough(
            User::class,
            StaffDetail::class,
            'department_id', // المفتاح الخارجي في StaffDetail
            'id',            // المفتاح المحلي في User  
            'id',            // المفتاح المحلي في Department
            'user_id'        // المفتاح الخارجي في StaffDetail
        )->where('role', 'doctor')->where('status', 'active');
    }

    // العلاقة مع المرضى
    public function patients()
    {
        return $this->hasMany(PatientProfile::class, 'department_id');
    }

    // ===== دالة مساعدة للحصول على عدد الأطباء =====
    public function getDoctorsCountAttribute()
    {
        return $this->usersDoctors()->count();
    }
}