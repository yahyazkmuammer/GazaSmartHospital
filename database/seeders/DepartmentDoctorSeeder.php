<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Department;
use App\Models\User;
use App\Models\DoctorProfile;

class DepartmentDoctorSeeder extends Seeder
{
    public function run()
    {
        // إنشاء الأقسام
        $departments = [
            [
                'name' => 'Cardiology',
                'slug' => Str::slug('Cardiology'), // 🔥 أضف slug
                'code' => 'CARD',
                'description' => 'Heart and cardiovascular diseases',
                'is_active' => true,
            ],
            [
                'name' => 'Orthopedics',
                'slug' => Str::slug('Orthopedics'), // 🔥 أضف slug
                'code' => 'ORTHO',
                'description' => 'Bones and musculoskeletal system',
                'is_active' => true,
            ],
            [
                'name' => 'Pediatrics',
                'slug' => Str::slug('Pediatrics'), // 🔥 أضف slug
                'code' => 'PED',
                'description' => 'Children healthcare',
                'is_active' => true,
            ],
            [
                'name' => 'Neurology',
                'slug' => Str::slug('Neurology'), // 🔥 أضف slug
                'code' => 'NEURO',
                'description' => 'Nervous system disorders',
                'is_active' => true,
            ],
            [
                'name' => 'Dermatology',
                'slug' => Str::slug('Dermatology'), // 🔥 أضف slug
                'code' => 'DERMA',
                'description' => 'Skin diseases and treatments',
                'is_active' => true,
            ],
            [
                'name' => 'General Medicine',
                'slug' => Str::slug('General Medicine'), // 🔥 أضف قسم عام
                'code' => 'GEN',
                'description' => 'General medical consultations',
                'is_active' => true,
            ],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        // إنشاء أطباء تجريبيين
        $doctors = [
            [
                'name' => 'Dr. Ahmed Ali',
                'email' => 'ahmed.ali@hospital.com',
                'department' => 'Cardiology',
                'specialization' => 'Cardiologist',
                'phone' => '+1 234 567 8901',
                'years_of_experience' => 10,
            ],
            [
                'name' => 'Dr. Sarah Johnson',
                'email' => 'sarah.j@hospital.com',
                'department' => 'Orthopedics',
                'specialization' => 'Orthopedic Surgeon',
                'phone' => '+1 234 567 8902',
                'years_of_experience' => 15,
            ],
            [
                'name' => 'Dr. Michael Brown',
                'email' => 'michael.b@hospital.com',
                'department' => 'Pediatrics',
                'specialization' => 'Pediatrician',
                'phone' => '+1 234 567 8903',
                'years_of_experience' => 8,
            ],
            [
                'name' => 'Dr. Emma Wilson',
                'email' => 'emma.w@hospital.com',
                'department' => 'Neurology',
                'specialization' => 'Neurologist',
                'phone' => '+1 234 567 8904',
                'years_of_experience' => 12,
            ],
            [
                'name' => 'Dr. John Smith',
                'email' => 'john.s@hospital.com',
                'department' => 'Dermatology',
                'specialization' => 'Dermatologist',
                'phone' => '+1 234 567 8905',
                'years_of_experience' => 7,
            ],
            [
                'name' => 'Dr. Lisa Taylor',
                'email' => 'lisa.t@hospital.com',
                'department' => 'General Medicine',
                'specialization' => 'General Physician',
                'phone' => '+1 234 567 8906',
                'years_of_experience' => 9,
            ],
        ];

        foreach ($doctors as $doctorData) {
            // إنشاء مستخدم للطبيب
            $user = User::create([
                'name' => $doctorData['name'],
                'email' => $doctorData['email'],
                'username' => strstr($doctorData['email'], '@', true),
                'password' => bcrypt('password123'),
                'role' => 'doctor',
                'status' => 'active',
            ]);

            // الحصول على القسم
            $department = Department::where('name', $doctorData['department'])->first();
            
            if ($department) {
                DoctorProfile::create([
                    'user_id' => $user->id,
                    'department_id' => $department->id,
                    'specialization' => $doctorData['specialization'],
                    'phone' => $doctorData['phone'],
                    'years_of_experience' => $doctorData['years_of_experience'],
                    'created_by' => 1,
                ]);
            }
        }

        // رسالة تأكيد
        $this->command->info('✅ Departments and Doctors seeded successfully!');
        $this->command->info('Total Departments: ' . Department::count());
        $this->command->info('Total Doctors: ' . DoctorProfile::count());
    }
}