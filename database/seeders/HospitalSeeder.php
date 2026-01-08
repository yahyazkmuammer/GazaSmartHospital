<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\PatientProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class HospitalSeeder extends Seeder
{
    public function run()
    {



        
        /**
         * ===============================
         * 1️⃣ إنشاء طبيب
         * ===============================
         */
        $doctorUser = User::create([
            'name'     => 'Dr. Yahya',
            'username' => 'dryahya',
            'email'    => 'doctor@hospital.com',
            'password' => Hash::make('password'),
            'role'     => 'doctor',
            'status'   => 'active',
        ]);

        $doctorProfile = DoctorProfile::create([
            'user_id'             => $doctorUser->id,
            'specialization'      => 'Cardiology',
            'department_id'       => null,
            'phone'               => '123456789',
            'years_of_experience' => 10,
        ]);

        /**
         * ===============================
         * 2️⃣ إنشاء مرضى + مواعيد
         * ===============================
         */
        $names = ['Ahmed Ali', 'Sara Hassan', 'Mohamed Omar', 'Lila Nour', 'Zaid Khalid'];

        foreach ($names as $key => $name) {

            // إنشاء حساب مستخدم للمريض
            $patientUser = User::create([
                'name'     => $name,
                'username' => strtolower(str_replace(' ', '', $name)) . rand(10,99),
                'email'    => strtolower(str_replace(' ', '', $name)) . '@example.com',
                'password' => Hash::make('12345678'),
                'role'     => 'patient',
                'status'   => 'active',
            ]);

            // إنشاء ملف المريض
            $patientProfile = PatientProfile::create([
                'user_id'    => $patientUser->id,
                'patient_id' => 'P-' . (1000 + $key),
                'dob'        => '1990-01-01',
                'gender'     => 'Male',
                'phone'      => '059900000',
                'status'     => 'Active',
            ]);

            // إنشاء موعد
            Appointment::create([
                'patient_id'       => $patientProfile->id,
                'doctor_id'        => $doctorProfile->id,
                'appointment_time' => Carbon::now()->addDays($key),
                'status'           => 'Scheduled',
                'duration'         => 30,
                'created_by'       => $doctorUser->id,
            ]);
        }
    }
}
