<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('user_reports')) {
            Schema::create('user_reports', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('report_type', 50)->default('general');
                $table->string('title', 255);
                $table->text('content');
                $table->string('attachment', 255)->nullable();
                $table->string('reporter_name', 150)->nullable();
                $table->string('reporter_email', 150)->nullable();
                $table->string('reporter_phone', 50)->nullable();
                $table->tinyInteger('status')->default(0); // 0: Chờ xử lý, 1: Đang xử lý, 2: Đã giải quyết, 3: Từ chối
                $table->text('admin_notes')->nullable();
                $table->foreignId('resolved_by')->nullable()->constrained('users')->onDelete('set null');
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_reports');
    }
};
