<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // العلاقة مع تفاصيل الموظف
    public function staffDetail()
    {
        return $this->hasOne(StaffDetail::class, 'user_id')->withDefault();
    }

    public function doctorProfile()
{
    return $this->hasOne(DoctorProfile::class, 'user_id');
}

public function patientProfile()
{
    return $this->hasOne(PatientProfile::class, 'user_id');
}
}
