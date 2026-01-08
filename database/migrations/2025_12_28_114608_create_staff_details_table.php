<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('staff_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
        
        // المعلومات الشخصية
        $table->string('first_name');
        $table->string('last_name');
        $table->string('phone');
        $table->date('dob')->nullable();
        $table->enum('gender', ['male', 'female', 'other'])->nullable();
        $table->text('address')->nullable();
        
        // المعلومات المهنية
        $table->string('employee_id')->unique();
        $table->string('staff_type');
        $table->string('department');            // اسم القسم كنص (للتوافق القديم)
        $table->foreignId('department_id')->nullable()->constrained('departments'); // أضف هذا السطر
        $table->string('designation')->nullable();
        $table->string('qualification')->nullable();
        $table->string('specialization')->nullable();
        $table->integer('experience')->default(0);
        
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_details');
    }
};
