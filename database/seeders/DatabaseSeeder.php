<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. إنشاء الأدمن الأساسي
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'System Admin',
                'email'    => 'admin@admin.com',
                'password' => Hash::make('12345678'),
                'role'     => 'admin',
                'status'   => 'active',
            ]
        );

        // 2. استدعاء بيانات المستشفى (الطبيب والمواعيد)
        $this->call([
            HospitalSeeder::class,
        ]);
    }
}