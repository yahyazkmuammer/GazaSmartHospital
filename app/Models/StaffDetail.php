<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffDetail extends Model
{
    protected $table = 'staff_details';
    
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'staff_type',
        'phone',
        'dob',
        'gender',
        'address',
        'department',
        'department_id',
        'designation',
        'qualification',
        'specialization',
        'experience',
        'employee_id'
    ];

    // العلاقة مع القسم
    public function departmentRelation()
    {
        return $this->belongsTo(Department::class, 'department_id')
            ->withDefault(['name' => 'Not Assigned']);
    }

    // العلاقة مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}