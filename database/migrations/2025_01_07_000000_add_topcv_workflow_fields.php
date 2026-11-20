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
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'is_open_to_work')) {
                    $table->boolean('is_open_to_work')->default(true)->after('status');
                }
                if (!Schema::hasColumn('users', 'followed_companies')) {
                    $table->text('followed_companies')->nullable()->after('is_open_to_work');
                }
            });
        }

        if (Schema::hasTable('job_applications')) {
            Schema::table('job_applications', function (Blueprint $table) {
                if (!Schema::hasColumn('job_applications', 'cover_letter')) {
                    $table->text('cover_letter')->nullable()->after('cv_type');
                }
            });
        }

        if (Schema::hasTable('notifications_user')) {
            Schema::table('notifications_user', function (Blueprint $table) {
                if (!Schema::hasColumn('notifications_user', 'is_read')) {
                    $table->boolean('is_read')->default(false)->after('type');
                }
            });
        }

        if (Schema::hasTable('notifications_employer')) {
            Schema::table('notifications_employer', function (Blueprint $table) {
                if (!Schema::hasColumn('notifications_employer', 'is_read')) {
                    $table->boolean('is_read')->default(false)->after('type');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'followed_companies')) {
                    $table->dropColumn('followed_companies');
                }
                if (Schema::hasColumn('users', 'is_open_to_work')) {
                    $table->dropColumn('is_open_to_work');
                }
            });
        }

        if (Schema::hasTable('job_applications')) {
            Schema::table('job_applications', function (Blueprint $table) {
                if (Schema::hasColumn('job_applications', 'cover_letter')) {
                    $table->dropColumn('cover_letter');
                }
            });
        }

        if (Schema::hasTable('notifications_user')) {
            Schema::table('notifications_user', function (Blueprint $table) {
                if (Schema::hasColumn('notifications_user', 'is_read')) {
                    $table->dropColumn('is_read');
                }
            });
        }

        if (Schema::hasTable('notifications_employer')) {
            Schema::table('notifications_employer', function (Blueprint $table) {
                if (Schema::hasColumn('notifications_employer', 'is_read')) {
                    $table->dropColumn('is_read');
                }
            });
        }
    }
};
