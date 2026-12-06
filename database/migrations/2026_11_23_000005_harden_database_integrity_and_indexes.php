<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $db = DB::connection()->getDatabaseName();

        // 1. Đổi notifications_employer.type từ ENUM sang VARCHAR(50) để hỗ trợ đủ sự kiện (interview_confirmed, interview_reschedule, offer_accepted, offer_declined...)
        if (Schema::hasTable('notifications_employer')) {
            DB::statement("ALTER TABLE `notifications_employer` MODIFY COLUMN `type` VARCHAR(50) NOT NULL DEFAULT 'applied'");
        }

        // 2. Bổ sung PRIMARY KEY (id) và INDEX (notifiable_type, notifiable_id) cho bảng notifications
        if (Schema::hasTable('notifications')) {
            $hasPrimary = DB::select("SHOW KEYS FROM `notifications` WHERE Key_name = 'PRIMARY'");
            if (empty($hasPrimary)) {
                DB::statement("ALTER TABLE `notifications` ADD PRIMARY KEY (`id`)");
            }

            $hasMorphIdx = DB::select(
                "SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'notifications' AND INDEX_NAME = 'notifications_notifiable_type_notifiable_id_index' LIMIT 1",
                [$db]
            );
            if (empty($hasMorphIdx)) {
                DB::statement("ALTER TABLE `notifications` ADD INDEX `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`(191), `notifiable_id`)");
            }
        }

        // 3. Sửa lỗi font chữ giá trị mặc định của resumes.title
        if (Schema::hasTable('resumes')) {
            DB::statement("ALTER TABLE `resumes` MODIFY COLUMN `title` VARCHAR(255) NOT NULL DEFAULT 'CV chưa đặt tên'");
            DB::table('resumes')
                ->where('title', 'CV Chua d?t tÛn')
                ->update(['title' => 'CV chưa đặt tên']);
        }

        // 4. Bổ sung ràng buộc UNIQUE chống trùng lặp nghiệp vụ (dọn trùng an toàn trước khi tạo)
        if (Schema::hasTable('saved_jobs')) {
            $hasIdx = DB::select(
                "SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'saved_jobs' AND INDEX_NAME = 'saved_jobs_user_job_unique' LIMIT 1",
                [$db]
            );
            if (empty($hasIdx)) {
                DB::statement("DELETE s1 FROM `saved_jobs` s1 INNER JOIN `saved_jobs` s2 ON s1.user_id = s2.user_id AND s1.job_id = s2.job_id AND s1.id < s2.id");
                DB::statement("ALTER TABLE `saved_jobs` ADD UNIQUE KEY `saved_jobs_user_job_unique` (`user_id`, `job_id`)");
            }
        }

        if (Schema::hasTable('company_followers')) {
            $hasIdx = DB::select(
                "SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'company_followers' AND INDEX_NAME = 'company_followers_user_employer_unique' LIMIT 1",
                [$db]
            );
            if (empty($hasIdx)) {
                DB::statement("DELETE c1 FROM `company_followers` c1 INNER JOIN `company_followers` c2 ON c1.user_id = c2.user_id AND c1.employer_id = c2.employer_id AND c1.id < c2.id");
                DB::statement("ALTER TABLE `company_followers` ADD UNIQUE KEY `company_followers_user_employer_unique` (`user_id`, `employer_id`)");
            }
        }

        if (Schema::hasTable('job_applications')) {
            $hasIdx = DB::select(
                "SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'job_applications' AND INDEX_NAME = 'job_applications_user_job_unique' LIMIT 1",
                [$db]
            );
            if (empty($hasIdx)) {
                DB::statement("DELETE a1 FROM `job_applications` a1 INNER JOIN `job_applications` a2 ON a1.user_id = a2.user_id AND a1.job_id = a2.job_id AND a1.id < a2.id");
                DB::statement("ALTER TABLE `job_applications` ADD UNIQUE KEY `job_applications_user_job_unique` (`user_id`, `job_id`)");
            }
        }

        // 5. Chuẩn hóa kiểu dữ liệu jobs.job_level từ TEXT sang VARCHAR(100)
        if (Schema::hasTable('jobs')) {
            $maxLen = (int) (DB::table('jobs')->selectRaw('MAX(CHAR_LENGTH(job_level)) as m')->value('m') ?? 0);
            $targetLen = $maxLen > 100 ? min(255, $maxLen + 20) : 100;
            DB::statement("ALTER TABLE `jobs` MODIFY COLUMN `job_level` VARCHAR({$targetLen}) NOT NULL");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('jobs')) {
            DB::statement("ALTER TABLE `jobs` MODIFY COLUMN `job_level` TEXT NOT NULL");
        }
        if (Schema::hasTable('job_applications')) {
            try {
                DB::statement("ALTER TABLE `job_applications` DROP INDEX `job_applications_user_job_unique`");
            } catch (\Throwable $e) {}
        }
        if (Schema::hasTable('company_followers')) {
            try {
                DB::statement("ALTER TABLE `company_followers` DROP INDEX `company_followers_user_employer_unique`");
            } catch (\Throwable $e) {}
        }
        if (Schema::hasTable('saved_jobs')) {
            try {
                DB::statement("ALTER TABLE `saved_jobs` DROP INDEX `saved_jobs_user_job_unique`");
            } catch (\Throwable $e) {}
        }
        if (Schema::hasTable('notifications_employer')) {
            DB::statement("ALTER TABLE `notifications_employer` MODIFY COLUMN `type` ENUM('applied','canceled','job_expired','job_near_expiration') NOT NULL");
        }
    }
};
