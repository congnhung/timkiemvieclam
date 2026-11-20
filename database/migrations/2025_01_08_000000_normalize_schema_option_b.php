<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tách bảng companies từ users (chuẩn 3NF cho hồ sơ Doanh nghiệp / NTD)
        if (!Schema::hasTable('companies')) {
            Schema::create('companies', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->unique();
                $table->string('company_name')->nullable();
                $table->string('company_website')->nullable();
                $table->text('company_description')->nullable();
                $table->string('company_size', 100)->nullable();
                $table->string('company_industry', 150)->nullable();
                $table->string('company_cover', 255)->nullable();
                $table->string('company_facebook', 255)->nullable();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        if (Schema::hasColumn('users', 'company_name')) {
            $employers = DB::table('users')
                ->where(function ($q) {
                    $q->where('role', 'employer')
                      ->orWhereNotNull('company_name')
                      ->orWhereNotNull('company_website')
                      ->orWhereNotNull('company_description');
                })
                ->get();

            foreach ($employers as $emp) {
                DB::table('companies')->updateOrInsert(
                    ['user_id' => $emp->id],
                    [
                        'company_name' => $emp->company_name,
                        'company_website' => $emp->company_website,
                        'company_description' => $emp->company_description ?? null,
                        'company_size' => $emp->company_size ?? null,
                        'company_industry' => $emp->company_industry ?? null,
                        'company_cover' => $emp->company_cover ?? null,
                        'company_facebook' => $emp->company_facebook ?? null,
                        'created_at' => $emp->created_at ?: now(),
                        'updated_at' => $emp->updated_at ?: now(),
                    ]
                );
            }

            Schema::table('users', function (Blueprint $table) {
                $cols = [];
                foreach ([
                    'company_name',
                    'company_website',
                    'company_description',
                    'company_size',
                    'company_industry',
                    'company_cover',
                    'company_facebook',
                ] as $c) {
                    if (Schema::hasColumn('users', $c)) {
                        $cols[] = $c;
                    }
                }
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        // 2. Tách bảng interviews từ job_applications
        if (!Schema::hasTable('interviews')) {
            Schema::create('interviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('job_application_id')->unique();
                $table->dateTime('interview_date')->nullable();
                $table->string('interview_type', 30)->default('offline');
                $table->string('interview_location', 500)->nullable();
                $table->string('interview_contact', 255)->nullable();
                $table->text('interview_notes')->nullable();
                $table->timestamps();

                $table->foreign('job_application_id')
                    ->references('id')->on('job_applications')
                    ->onDelete('cascade');
            });
        }

        if (Schema::hasColumn('job_applications', 'interview_date')) {
            $oldApps = DB::table('job_applications')
                ->where(function ($q) {
                    $q->where('status', '2')
                      ->orWhereNotNull('interview_date')
                      ->orWhereNotNull('interview_location')
                      ->orWhereNotNull('interview_contact')
                      ->orWhereNotNull('interview_notes');
                })
                ->get();

            foreach ($oldApps as $app) {
                DB::table('interviews')->updateOrInsert(
                    ['job_application_id' => $app->id],
                    [
                        'interview_date' => $app->interview_date,
                        'interview_type' => $app->interview_type ?: 'offline',
                        'interview_location' => $app->interview_location,
                        'interview_contact' => $app->interview_contact,
                        'interview_notes' => $app->interview_notes,
                        'created_at' => $app->created_at ?: now(),
                        'updated_at' => $app->updated_at ?: now(),
                    ]
                );
            }

            Schema::table('job_applications', function (Blueprint $table) {
                $cols = [];
                foreach (['interview_date', 'interview_type', 'interview_location', 'interview_contact', 'interview_notes'] as $c) {
                    if (Schema::hasColumn('job_applications', $c)) {
                        $cols[] = $c;
                    }
                }
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        // 3. Tách bảng trung gian N-N company_followers từ users.followed_companies
        if (!Schema::hasTable('company_followers')) {
            Schema::create('company_followers', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('employer_id');
                $table->timestamps();

                $table->unique(['user_id', 'employer_id']);
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('employer_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        if (Schema::hasColumn('users', 'followed_companies')) {
            $validUserIds = DB::table('users')->pluck('id')->map(fn($v) => (int) $v)->flip()->all();
            $usersWithFollows = DB::table('users')
                ->whereNotNull('followed_companies')
                ->get(['id', 'followed_companies']);

            foreach ($usersWithFollows as $u) {
                $list = json_decode($u->followed_companies, true);
                if (!is_array($list)) {
                    continue;
                }
                foreach (array_unique(array_map('intval', $list)) as $empId) {
                    if ($empId > 0 && $empId !== (int) $u->id && isset($validUserIds[$empId])) {
                        DB::table('company_followers')->insertOrIgnore([
                            'user_id' => (int) $u->id,
                            'employer_id' => $empId,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('followed_companies');
            });
        }

        // 4. Tách bảng job_reports từ notifications(type = job_report)
        if (!Schema::hasTable('job_reports')) {
            Schema::create('job_reports', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('job_id')->nullable();
                $table->unsignedBigInteger('employer_id')->nullable();
                $table->unsignedBigInteger('reporter_id')->nullable();
                $table->string('job_title')->nullable();
                $table->string('company_name')->nullable();
                $table->string('reporter_name', 150)->nullable();
                $table->string('reporter_email', 150)->nullable();
                $table->string('reason');
                $table->text('details');
                $table->string('status', 30)->default('pending');
                $table->string('resolution', 100)->nullable();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();

                $table->foreign('job_id')->references('id')->on('jobs')->onDelete('set null');
                $table->foreign('employer_id')->references('id')->on('users')->onDelete('set null');
                $table->foreign('reporter_id')->references('id')->on('users')->onDelete('set null');
            });
        }

        $oldReports = DB::table('notifications')->where('type', 'job_report')->get();
        if ($oldReports->isNotEmpty()) {
            $validJobs = DB::table('jobs')->pluck('id')->map(fn($v) => (int) $v)->flip()->all();
            $validUsers = DB::table('users')->pluck('id')->map(fn($v) => (int) $v)->flip()->all();

            foreach ($oldReports as $r) {
                $d = json_decode($r->data, true) ?: [];
                $jobId = !empty($d['job_id']) && isset($validJobs[(int) $d['job_id']]) ? (int) $d['job_id'] : null;
                $employerId = !empty($d['employer_id']) && isset($validUsers[(int) $d['employer_id']]) ? (int) $d['employer_id'] : null;
                $reporterId = !empty($d['reporter_id']) && isset($validUsers[(int) $d['reporter_id']]) ? (int) $d['reporter_id'] : null;
                $isResolved = !is_null($r->read_at);

                DB::table('job_reports')->insert([
                    'job_id' => $jobId,
                    'employer_id' => $employerId,
                    'reporter_id' => $reporterId,
                    'job_title' => $d['job_title'] ?? null,
                    'company_name' => $d['company_name'] ?? null,
                    'reporter_name' => $d['reporter_name'] ?? 'Ứng viên',
                    'reporter_email' => $d['reporter_email'] ?? null,
                    'reason' => $d['reason'] ?? 'Vi phạm quy định',
                    'details' => $d['details'] ?? '',
                    'status' => $isResolved ? 'resolved' : 'pending',
                    'resolution' => $d['resolution'] ?? ($isResolved ? 'Đã kiểm tra' : null),
                    'resolved_at' => $r->read_at,
                    'created_at' => $r->created_at ?: now(),
                    'updated_at' => $r->updated_at ?: now(),
                ]);
            }

            DB::table('notifications')->where('type', 'job_report')->delete();
        }

        // 5. Tách bảng articles cho Cẩm nang nghề nghiệp
        if (!Schema::hasTable('articles')) {
            Schema::create('articles', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('title');
                $table->string('category', 60)->default('cv_tips');
                $table->string('badge', 100)->nullable();
                $table->string('read_time', 50)->default('5 phút đọc');
                $table->unsignedInteger('views')->default(0);
                $table->string('published_at', 50)->nullable();
                $table->string('author', 150)->default('Ban Biên Tập TopWork');
                $table->string('image', 500)->nullable();
                $table->string('gradient', 500)->nullable();
                $table->string('icon', 60)->nullable();
                $table->text('summary')->nullable();
                $table->json('key_takeaways')->nullable();
                $table->longText('content');
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
        }

        // 6. Bổ sung khóa ngoại còn thiếu cho resumes.user_id và job_applications.resume_id (chuẩn sơ đồ ERD)
        try {
            $hasResumeUserFk = DB::selectOne("
                SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'resumes'
                  AND COLUMN_NAME = 'user_id' AND REFERENCED_TABLE_NAME = 'users'
            ");
            if (!$hasResumeUserFk) {
                DB::table('resumes')->whereNotIn('user_id', DB::table('users')->pluck('id'))->delete();
                Schema::table('resumes', function (Blueprint $table) {
                    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                });
            }
        } catch (\Throwable $e) {}

        try {
            $hasAppResumeFk = DB::selectOne("
                SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'job_applications'
                  AND COLUMN_NAME = 'resume_id' AND REFERENCED_TABLE_NAME = 'resumes'
            ");
            if (!$hasAppResumeFk) {
                DB::table('job_applications')
                    ->whereNotNull('resume_id')
                    ->whereNotIn('resume_id', DB::table('resumes')->pluck('id'))
                    ->update(['resume_id' => null]);
                Schema::table('job_applications', function (Blueprint $table) {
                    $table->foreign('resume_id')->references('id')->on('resumes')->onDelete('set null');
                });
            }
        } catch (\Throwable $e) {}
    }

    public function down(): void
    {
        if (!Schema::hasColumn('users', 'company_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('company_name')->nullable()->after('image');
                $table->string('company_website')->nullable()->after('location_detail');
                $table->text('company_description')->nullable()->after('company_website');
                $table->string('company_size', 100)->nullable()->after('company_description');
                $table->string('company_industry', 150)->nullable()->after('company_size');
                $table->string('company_cover', 255)->nullable()->after('company_industry');
                $table->string('company_facebook', 255)->nullable()->after('company_cover');
            });
        }
        if (Schema::hasTable('companies')) {
            foreach (DB::table('companies')->get() as $c) {
                DB::table('users')->where('id', $c->user_id)->update([
                    'company_name' => $c->company_name,
                    'company_website' => $c->company_website,
                    'company_description' => $c->company_description,
                    'company_size' => $c->company_size,
                    'company_industry' => $c->company_industry,
                    'company_cover' => $c->company_cover,
                    'company_facebook' => $c->company_facebook,
                ]);
            }
            Schema::dropIfExists('companies');
        }

        if (!Schema::hasColumn('job_applications', 'interview_date')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->dateTime('interview_date')->nullable()->after('ai_match_data');
                $table->string('interview_type', 30)->nullable()->after('interview_date');
                $table->string('interview_location', 500)->nullable()->after('interview_type');
                $table->string('interview_contact', 255)->nullable()->after('interview_location');
                $table->text('interview_notes')->nullable()->after('interview_contact');
            });
        }
        if (Schema::hasTable('interviews')) {
            foreach (DB::table('interviews')->get() as $iv) {
                DB::table('job_applications')->where('id', $iv->job_application_id)->update([
                    'interview_date' => $iv->interview_date,
                    'interview_type' => $iv->interview_type,
                    'interview_location' => $iv->interview_location,
                    'interview_contact' => $iv->interview_contact,
                    'interview_notes' => $iv->interview_notes,
                ]);
            }
            Schema::dropIfExists('interviews');
        }

        if (!Schema::hasColumn('users', 'followed_companies')) {
            Schema::table('users', function (Blueprint $table) {
                $table->json('followed_companies')->nullable()->after('is_open_to_work');
            });
        }
        Schema::dropIfExists('company_followers');
        Schema::dropIfExists('job_reports');
        Schema::dropIfExists('articles');
    }
};
