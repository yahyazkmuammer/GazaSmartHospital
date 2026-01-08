<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('patient_id')->unique();
            
            $table->date('dob');
            $table->enum('gender', ['Male', 'Female']);
            $table->string('phone');
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->text('medical_history')->nullable();
            $table->enum('status', ['Active', 'Discharged'])->default('Active');
            
            // 🔥 إضافة الحقول الجديدة
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('doctor_id')->nullable();
            
            $table->timestamps();
            
            // 🔥 FK إلى users
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
            
            // 🔥 FK إلى departments
            $table->foreign('department_id')
                  ->references('id')
                  ->on('departments')
                  ->onDelete('set null');
                  
            // 🔥 FK إلى doctor_profiles
            $table->foreign('doctor_id')
                  ->references('id')
                  ->on('doctor_profiles')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};