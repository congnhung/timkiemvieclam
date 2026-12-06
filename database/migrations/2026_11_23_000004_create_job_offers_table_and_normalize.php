<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tạo bảng job_offers chuẩn 3NF (quan hệ 1-1 với job_applications)
        if (!Schema::hasTable('job_offers')) {
            Schema::create('job_offers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('job_application_id')->unique();
                $table->dateTime('start_date')->nullable();
                $table->string('salary', 150)->nullable();
                $table->string('probation', 150)->nullable();
                $table->string('location', 500)->nullable();
                $table->string('contact', 255)->nullable();
                $table->text('notes')->nullable();
                $table->string('candidate_response', 30)->default('pending');
                $table->text('candidate_response_note')->nullable();
                $table->timestamp('responded_at')->nullable();
                $table->timestamps();

                $table->foreign('job_application_id')
                    ->references('id')->on('job_applications')
                    ->onDelete('cascade');
            });
        }

        // 2. Di chuyển dữ liệu offer_* cũ (nếu có) từ job_applications sang job_offers
        if (Schema::hasColumn('job_applications', 'offer_start_date')) {
            $appsWithOffer = DB::table('job_applications')
                ->where(function ($q) {
                    $q->whereNotNull('offer_start_date')
                      ->orWhereNotNull('offer_salary')
                      ->orWhereNotNull('offer_probation')
                      ->orWhereNotNull('offer_location')
                      ->orWhereNotNull('offer_contact')
                      ->orWhereNotNull('offer_notes')
                      ->orWhereNotNull('offer_response');
                })
                ->get();

            foreach ($appsWithOffer as $app) {
                DB::table('job_offers')->updateOrInsert(
                    ['job_application_id' => $app->id],
                    [
                        'start_date' => $app->offer_start_date,
                        'salary' => $app->offer_salary,
                        'probation' => $app->offer_probation,
                        'location' => $app->offer_location,
                        'contact' => $app->offer_contact,
                        'notes' => $app->offer_notes,
                        'candidate_response' => $app->offer_response ?: 'pending',
                        'candidate_response_note' => $app->offer_response_note,
                        'responded_at' => $app->offer_responded_at,
                        'created_at' => $app->created_at ?: now(),
                        'updated_at' => $app->updated_at ?: now(),
                    ]
                );
            }

            // 3. Xóa 9 cột offer_* khỏi bảng job_applications để chuẩn hóa 3NF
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
    }

    public function down(): void
    {
        if (!Schema::hasColumn('job_applications', 'offer_start_date')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->dateTime('offer_start_date')->nullable()->after('viewed_at');
                $table->string('offer_salary', 150)->nullable()->after('offer_start_date');
                $table->string('offer_probation', 150)->nullable()->after('offer_salary');
                $table->string('offer_location', 500)->nullable()->after('offer_probation');
                $table->string('offer_contact', 255)->nullable()->after('offer_location');
                $table->text('offer_notes')->nullable()->after('offer_contact');
                $table->string('offer_response', 30)->nullable()->after('offer_notes');
                $table->text('offer_response_note')->nullable()->after('offer_response');
                $table->timestamp('offer_responded_at')->nullable()->after('offer_response_note');
            });
        }

        if (Schema::hasTable('job_offers')) {
            foreach (DB::table('job_offers')->get() as $of) {
                DB::table('job_applications')->where('id', $of->job_application_id)->update([
                    'offer_start_date' => $of->start_date,
                    'offer_salary' => $of->salary,
                    'offer_probation' => $of->probation,
                    'offer_location' => $of->location,
                    'offer_contact' => $of->contact,
                    'offer_notes' => $of->notes,
                    'offer_response' => $of->candidate_response,
                    'offer_response_note' => $of->candidate_response_note,
                    'offer_responded_at' => $of->responded_at,
                ]);
            }
            Schema::dropIfExists('job_offers');
        }
    }
};
