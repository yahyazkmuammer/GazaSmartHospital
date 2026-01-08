<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'medication_name',
        'dosage',
        'instructions',
        'status', // مثل: Active, Completed
    ];

  // داخل ملف app/Models/Prescription.php



public function patient()
{
    return $this->belongsTo(PatientProfile::class);
}

public function doctor()
{
    return $this->belongsTo(DoctorProfile::class, 'doctor_id');
}
}