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
        if (Schema::hasTable('job_applications')) {
            Schema::table('job_applications', function (Blueprint $table) {
                if (!Schema::hasColumn('job_applications', 'viewed_at')) {
                    $table->timestamp('viewed_at')->nullable()->after('applied_date');
                }
                if (!Schema::hasColumn('job_applications', 'ai_match_score')) {
                    $table->unsignedTinyInteger('ai_match_score')->nullable()->after('viewed_at');
                }
                if (!Schema::hasColumn('job_applications', 'ai_match_data')) {
                    $table->text('ai_match_data')->nullable()->after('ai_match_score');
                }
                if (!Schema::hasColumn('job_applications', 'interview_date')) {
                    $table->timestamp('interview_date')->nullable()->after('ai_match_data');
                }
                if (!Schema::hasColumn('job_applications', 'interview_type')) {
                    $table->string('interview_type', 50)->nullable()->after('interview_date');
                }
                if (!Schema::hasColumn('job_applications', 'interview_location')) {
                    $table->string('interview_location', 255)->nullable()->after('interview_type');
                }
                if (!Schema::hasColumn('job_applications', 'interview_contact')) {
                    $table->string('interview_contact', 255)->nullable()->after('interview_location');
                }
                if (!Schema::hasColumn('job_applications', 'interview_notes')) {
                    $table->text('interview_notes')->nullable()->after('interview_contact');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('job_applications')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $columns = [
                    'viewed_at',
                    'ai_match_score',
                    'ai_match_data',
                    'interview_date',
                    'interview_type',
                    'interview_location',
                    'interview_contact',
                    'interview_notes',
                ];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('job_applications', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
