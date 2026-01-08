<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('staff_details', function (Blueprint $table) {
        // تحقق أولاً إذا كان العمود موجوداً
        if (!Schema::hasColumn('staff_details', 'department_id')) {
            $table->foreignId('department_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('departments')
                  ->onDelete('set null');
        }
    });
}

    public function down()
    {
        Schema::table('staff_details', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
        });
    }
};