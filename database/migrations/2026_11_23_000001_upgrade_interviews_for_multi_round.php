<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('interviews')) {
            return;
        }

        // 1. Đảm bảo có index thường trên job_application_id trước khi gỡ UNIQUE (tránh lỗi FK trên MySQL)
        $hasRegularIdx = DB::selectOne("
            SELECT INDEX_NAME FROM INFORMATION_SCHEMA.STATISTICS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'interviews'
              AND INDEX_NAME = 'interviews_job_application_id_index'
        ");
        if (!$hasRegularIdx) {
            DB::statement("ALTER TABLE interviews ADD INDEX interviews_job_application_id_index (job_application_id)");
        }

        // 2. Gỡ ràng buộc UNIQUE cũ trên job_application_id để chuyển sang quan hệ 1 - N (nhiều vòng phỏng vấn)
        $uniqueIndexes = DB::select("
            SELECT INDEX_NAME, COUNT(*) as col_cnt
            FROM INFORMATION_SCHEMA.STATISTICS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'interviews'
              AND NON_UNIQUE = 0
              AND INDEX_NAME != 'PRIMARY'
            GROUP BY INDEX_NAME
            HAVING col_cnt = 1
        ");
        foreach ($uniqueIndexes as $uIdx) {
            $colCheck = DB::selectOne("
                SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.STATISTICS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'interviews'
                  AND INDEX_NAME = ?
            ", [$uIdx->INDEX_NAME]);

            if ($colCheck && $colCheck->COLUMN_NAME === 'job_application_id') {
                DB::statement("ALTER TABLE interviews DROP INDEX `{$uIdx->INDEX_NAME}`");
            }
        }

        // 3. Thêm các cột quản lý nhiều vòng phỏng vấn (Vòng 1, Vòng 2, Vòng 3...)
        Schema::table('interviews', function (Blueprint $table) {
            if (!Schema::hasColumn('interviews', 'round_number')) {
                $table->unsignedTinyInteger('round_number')->default(1)->after('job_application_id');
            }
            if (!Schema::hasColumn('interviews', 'round_name')) {
                $table->string('round_name', 150)->default('Vòng 1: Phỏng vấn Nhân sự (HR)')->after('round_number');
            }
            if (!Schema::hasColumn('interviews', 'result')) {
                $table->string('result', 20)->default('pending')->after('round_name');
            }
            if (!Schema::hasColumn('interviews', 'evaluation_notes')) {
                $table->text('evaluation_notes')->nullable()->after('result');
            }
        });

        // 4. Tạo composite unique index (job_application_id, round_number) để mỗi hồ sơ không bị trùng số vòng
        $hasCompositeUnique = DB::selectOne("
            SELECT INDEX_NAME FROM INFORMATION_SCHEMA.STATISTICS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'interviews'
              AND INDEX_NAME = 'interviews_app_round_unique'
        ");
        if (!$hasCompositeUnique) {
            Schema::table('interviews', function (Blueprint $table) {
                $table->unique(['job_application_id', 'round_number'], 'interviews_app_round_unique');
            });
        }

        // 5. Đồng bộ dữ liệu cũ: hồ sơ đã trúng tuyển (3) -> passed, từ chối (4) -> failed
        DB::statement("
            UPDATE interviews i
            INNER JOIN job_applications ja ON ja.id = i.job_application_id
            SET i.result = CASE
                WHEN ja.status = '3' THEN 'passed'
                WHEN ja.status = '4' THEN 'failed'
                ELSE i.result
            END
            WHERE i.result = 'pending'
        ");
    }

    public function down(): void
    {
        if (!Schema::hasTable('interviews')) {
            return;
        }

        try {
            Schema::table('interviews', function (Blueprint $table) {
                $table->dropUnique('interviews_app_round_unique');
            });
        } catch (\Throwable $e) {
        }

        Schema::table('interviews', function (Blueprint $table) {
            $cols = [];
            foreach (['round_number', 'round_name', 'result', 'evaluation_notes'] as $c) {
                if (Schema::hasColumn('interviews', $c)) {
                    $cols[] = $c;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
