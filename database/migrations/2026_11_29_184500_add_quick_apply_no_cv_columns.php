<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('jobs', 'allow_no_cv')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->boolean('allow_no_cv')->default(false)->after('isFeatured');
            });
        }

        if (!Schema::hasColumn('job_applications', 'quick_apply_data')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->json('quick_apply_data')->nullable()->after('cover_letter');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('jobs', 'allow_no_cv')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->dropColumn('allow_no_cv');
            });
        }

        if (Schema::hasColumn('job_applications', 'quick_apply_data')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->dropColumn('quick_apply_data');
            });
        }
    }
};
