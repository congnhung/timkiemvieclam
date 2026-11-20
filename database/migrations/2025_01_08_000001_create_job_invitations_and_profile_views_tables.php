<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tạo bảng job_invitations (Lời mời ứng tuyển từ Nhà tuyển dụng)
        if (!Schema::hasTable('job_invitations')) {
            Schema::create('job_invitations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employer_id');
                $table->unsignedBigInteger('candidate_id');
                $table->unsignedBigInteger('job_id')->nullable();
                $table->unsignedBigInteger('resume_id')->nullable();
                $table->unsignedBigInteger('conversation_id')->nullable();
                $table->text('hr_note')->nullable();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();

                $table->foreign('employer_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('candidate_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('job_id')->references('id')->on('jobs')->onDelete('set null');
                $table->foreign('resume_id')->references('id')->on('resumes')->onDelete('set null');
                $table->foreign('conversation_id')->references('id')->on('conversations')->onDelete('set null');
            });
        }

        // 2. Tạo bảng profile_views (Lịch sử Nhà tuyển dụng xem hồ sơ CV ứng viên)
        if (!Schema::hasTable('profile_views')) {
            Schema::create('profile_views', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employer_id');
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('resume_id')->nullable();
                $table->timestamp('viewed_at')->nullable();
                $table->timestamps();

                $table->foreign('employer_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('resume_id')->references('id')->on('resumes')->onDelete('set null');
            });
        }

        $validUsers = DB::table('users')->pluck('id')->map(fn($v) => (int) $v)->flip()->all();
        $validJobs = DB::table('jobs')->pluck('id')->map(fn($v) => (int) $v)->flip()->all();
        $validResumes = DB::table('resumes')->pluck('id')->map(fn($v) => (int) $v)->flip()->all();
        $validConvs = DB::table('conversations')->pluck('id')->map(fn($v) => (int) $v)->flip()->all();

        // Di chuyển dữ liệu job_invitation cũ từ notifications sang job_invitations
        $oldInvites = DB::table('notifications')->where('type', 'job_invitation')->get();
        foreach ($oldInvites as $row) {
            $d = json_decode($row->data, true) ?: [];
            $empId = (int) ($d['employer_id'] ?? 0);
            $candId = (int) $row->notifiable_id;
            if (!isset($validUsers[$empId]) || !isset($validUsers[$candId])) {
                continue;
            }
            $jobId = !empty($d['job_id']) && isset($validJobs[(int) $d['job_id']]) ? (int) $d['job_id'] : null;
            $resumeId = !empty($d['resume_id']) && isset($validResumes[(int) $d['resume_id']]) ? (int) $d['resume_id'] : null;
            $convId = !empty($d['conversation_id']) && isset($validConvs[(int) $d['conversation_id']]) ? (int) $d['conversation_id'] : null;

            $invId = DB::table('job_invitations')->insertGetId([
                'employer_id' => $empId,
                'candidate_id' => $candId,
                'job_id' => $jobId,
                'resume_id' => $resumeId,
                'conversation_id' => $convId,
                'hr_note' => !empty($d['hr_note']) ? $d['hr_note'] : null,
                'read_at' => $row->read_at,
                'created_at' => $row->created_at ?: now(),
                'updated_at' => $row->updated_at ?: now(),
            ]);

            // Gắn invitation_id vào notification để đồng bộ nếu HR thu hồi lời mời
            $d['invitation_id'] = $invId;
            DB::table('notifications')->where('id', $row->id)->update([
                'data' => json_encode($d, JSON_UNESCAPED_UNICODE),
            ]);
        }

        // Di chuyển dữ liệu profile_view cũ từ notifications sang profile_views
        $oldViews = DB::table('notifications')->where('type', 'profile_view')->get();
        foreach ($oldViews as $row) {
            $d = json_decode($row->data, true) ?: [];
            $empId = (int) ($d['employer_id'] ?? 0);
            $userId = (int) $row->notifiable_id;
            if (!isset($validUsers[$empId]) || !isset($validUsers[$userId])) {
                continue;
            }
            $resumeId = !empty($d['resume_id']) && isset($validResumes[(int) $d['resume_id']]) ? (int) $d['resume_id'] : null;

            DB::table('profile_views')->insert([
                'employer_id' => $empId,
                'user_id' => $userId,
                'resume_id' => $resumeId,
                'viewed_at' => $row->created_at ?: now(),
                'created_at' => $row->created_at ?: now(),
                'updated_at' => $row->updated_at ?: now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('job_invitations');
        Schema::dropIfExists('profile_views');
    }
};
