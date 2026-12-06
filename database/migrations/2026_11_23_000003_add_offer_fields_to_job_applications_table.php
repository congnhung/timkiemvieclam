<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('job_applications')) {
            return;
        }

        Schema::table('job_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('job_applications', 'offer_start_date')) {
                $table->dateTime('offer_start_date')->nullable()->after('viewed_at');
            }
            if (!Schema::hasColumn('job_applications', 'offer_salary')) {
                $table->string('offer_salary', 150)->nullable()->after('offer_start_date');
            }
            if (!Schema::hasColumn('job_applications', 'offer_probation')) {
                $table->string('offer_probation', 150)->nullable()->after('offer_salary');
            }
            if (!Schema::hasColumn('job_applications', 'offer_location')) {
                $table->string('offer_location', 500)->nullable()->after('offer_probation');
            }
            if (!Schema::hasColumn('job_applications', 'offer_contact')) {
                $table->string('offer_contact', 255)->nullable()->after('offer_location');
            }
            if (!Schema::hasColumn('job_applications', 'offer_notes')) {
                $table->text('offer_notes')->nullable()->after('offer_contact');
            }
            if (!Schema::hasColumn('job_applications', 'offer_response')) {
                $table->string('offer_response', 30)->nullable()->after('offer_notes');
            }
            if (!Schema::hasColumn('job_applications', 'offer_response_note')) {
                $table->text('offer_response_note')->nullable()->after('offer_response');
            }
            if (!Schema::hasColumn('job_applications', 'offer_responded_at')) {
                $table->timestamp('offer_responded_at')->nullable()->after('offer_response_note');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('job_applications')) {
            return;
        }

        Schema::table('job_applications', function (Blueprint $table) {
            $cols = [];
            foreach ([
                'offer_start_date',
                'offer_salary',
                'offer_probation',
                'offer_location',
                'offer_contact',
                'offer_notes',
                'offer_response',
                'offer_response_note',
                'offer_responded_at',
            ] as $c) {
                if (Schema::hasColumn('job_applications', $c)) {
                    $cols[] = $c;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
