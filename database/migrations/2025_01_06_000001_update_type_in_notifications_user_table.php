<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('notifications_user')) {
            // Chuyển cột type sang VARCHAR(50) để hỗ trợ các loại thông báo: viewed, interview, hired, approved, rejected, ...
            DB::statement("ALTER TABLE `notifications_user` MODIFY `type` VARCHAR(50) NOT NULL DEFAULT 'approved'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('notifications_user')) {
            DB::statement("ALTER TABLE `notifications_user` MODIFY `type` ENUM('approved','rejected','expired','deleted','job_near_expiration') NOT NULL");
        }
    }
};
