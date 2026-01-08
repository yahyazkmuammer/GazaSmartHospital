<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->unsignedBigInteger('department_id')->nullable()->after('city');
            $table->unsignedBigInteger('doctor_id')->nullable()->after('department_id');
            
            $table->foreign('department_id')
                  ->references('id')
                  ->on('departments')
                  ->onDelete('set null');
                  
            $table->foreign('doctor_id')
                  ->references('id')
                  ->on('doctor_profiles')
                  ->onDelete('set null');
        });
    }
    
    public function down()
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropForeign(['doctor_id']);
            $table->dropColumn(['department_id', 'doctor_id']);
        });
    }
};