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
    Schema::table('users', function (Blueprint $table) {

        $table->string('username')->unique()->after('id');

        // ❌ لا نضيف role مرة ثانية — لأنه موجود أصلاً

        $table->enum('status', ['active', 'inactive', 'pending'])
              ->default('active')
              ->after('password');   // اجعلها بعد password أو بعد role حسب الموجود
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['username', 'status']);
        // ❌ لا نحذف role لأننا لم نضفه هنا
    });
}


    /**
     * Reverse the migrations.
     */

};