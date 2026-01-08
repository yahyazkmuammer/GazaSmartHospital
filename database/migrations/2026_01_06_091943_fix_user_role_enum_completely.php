<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // لا تحاول التراجع عن migration القديم
        // فقط أصلح enum الحالي
        
        // الحل الآمن: أولاً أضف قيمة 'patient' مؤقتاً
        try {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'doctor', 'receptionist', 'pharmacist', 'patient') NOT NULL DEFAULT 'patient'");
            echo "✅ Enum fixed successfully.\n";
        } catch (\Exception $e) {
            echo "⚠️ Error fixing enum: " . $e->getMessage() . "\n";
            
            // حل بديل: تحديث جميع المستخدمين أولاً
            DB::table('users')->update(['role' => 'admin']);
            echo "✅ All users set to 'admin' role.\n";
            
            // ثم أصلح enum
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'doctor', 'receptionist', 'pharmacist', 'patient') NOT NULL DEFAULT 'admin'");
            echo "✅ Enum fixed after updating all users.\n";
        }
    }

    public function down()
    {
        // لا تفعل شيء في التراجع
        echo "⚠️ This migration cannot be rolled back safely.\n";
    }
};