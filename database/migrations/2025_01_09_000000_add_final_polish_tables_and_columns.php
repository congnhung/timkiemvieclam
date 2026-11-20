<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Bổ sung cột phản hồi 2 chiều của Ứng viên vào bảng `interviews`
        Schema::table('interviews', function (Blueprint $table) {
            if (!Schema::hasColumn('interviews', 'candidate_response')) {
                $table->string('candidate_response', 30)->default('pending')->after('interview_notes');
            }
            if (!Schema::hasColumn('interviews', 'candidate_response_note')) {
                $table->text('candidate_response_note')->nullable()->after('candidate_response');
            }
            if (!Schema::hasColumn('interviews', 'responded_at')) {
                $table->timestamp('responded_at')->nullable()->after('candidate_response_note');
            }
        });

        // 2. Tạo bảng `mbti_results` lưu lịch sử Trắc nghiệm nghề nghiệp MBTI của người dùng
        if (!Schema::hasTable('mbti_results')) {
            Schema::create('mbti_results', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('mbti_type', 10);
                $table->string('personality_name', 150);
                $table->json('scores_json')->nullable();
                $table->json('recommended_careers')->nullable();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        // 3. Tạo bảng `cv_reviews` lưu lịch sử AI chấm điểm & gợi ý sửa CV
        if (!Schema::hasTable('cv_reviews')) {
            Schema::create('cv_reviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('resume_id')->nullable();
                $table->unsignedBigInteger('user_id');
                $table->unsignedTinyInteger('overall_score')->default(0);
                $table->json('criteria_json')->nullable();
                $table->json('strengths_json')->nullable();
                $table->json('improvements_json')->nullable();
                $table->text('rewritten_objective')->nullable();
                $table->string('ai_source', 30)->default('gemini');
                $table->timestamps();

                $table->foreign('resume_id')->references('id')->on('resumes')->onDelete('cascade');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cv_reviews');
        Schema::dropIfExists('mbti_results');

        Schema::table('interviews', function (Blueprint $table) {
            $cols = [];
            foreach (['candidate_response', 'candidate_response_note', 'responded_at'] as $col) {
                if (Schema::hasColumn('interviews', $col)) {
                    $cols[] = $col;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
