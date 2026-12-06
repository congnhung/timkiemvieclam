<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            if (!Schema::hasColumn('jobs', 'department')) {
                $table->string('department', 120)->nullable()->after('career_id')->index();
            }
        });

        Schema::table('job_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('job_applications', 'hr_note')) {
                $table->text('hr_note')->nullable()->after('cover_letter');
            }
        });

        // Tự động gán Phòng ban / Bộ phận hợp lý cho các tin tuyển dụng hiện có dựa trên ngành nghề & tiêu đề
        $careers = DB::table('careers')->pluck('name', 'id');
        $jobs = DB::table('jobs')
            ->whereNull('department')
            ->orWhere('department', '')
            ->select('id', 'title', 'career_id')
            ->get();

        foreach ($jobs as $job) {
            $careerName = mb_strtolower((string) ($careers[$job->career_id] ?? ''), 'UTF-8');
            $title = mb_strtolower((string) ($job->title ?? ''), 'UTF-8');
            $haystack = $careerName . ' ' . $title;

            if (preg_match('/(it|phần mềm|lập trình|developer|backend|frontend|fullstack|devops|data|ai|qa|tester|kiểm thử|mạng|an ninh|công nghệ|system|cloud|mobile)/u', $haystack)) {
                $dept = 'Khối Công nghệ & IT';
            } elseif (preg_match('/(kế toán|kiểm toán|tài chính|ngân hàng|thuế|tín dụng|đầu tư)/u', $haystack)) {
                $dept = 'Phòng Tài chính - Kế toán';
            } elseif (preg_match('/(marketing|truyền thông|pr|content|seo|quảng cáo|thương hiệu|digital|social)/u', $haystack)) {
                $dept = 'Phòng Marketing & Truyền thông';
            } elseif (preg_match('/(nhân sự|hr|tuyển dụng|hành chính|c&b|đào tạo|pháp chế|luật)/u', $haystack)) {
                $dept = 'Phòng Nhân sự - Hành chính';
            } elseif (preg_match('/(thiết kế|design|đồ họa|ui|ux|sáng tạo|kiến trúc|nội thất|dựng phim|video)/u', $haystack)) {
                $dept = 'Phòng Thiết kế & Sáng tạo';
            } elseif (preg_match('/(chăm sóc khách hàng|cskh|tổng đài|tư vấn viên|call center|dịch vụ khách hàng)/u', $haystack)) {
                $dept = 'Phòng Chăm sóc Khách hàng';
            } elseif (preg_match('/(vận hành|logistics|xuất nhập khẩu|kho|mua hàng|thu mua|chuỗi cung ứng|giao nhận|tài xế)/u', $haystack)) {
                $dept = 'Khối Vận hành & Logistics';
            } elseif (preg_match('/(sản xuất|cơ khí|điện|tự động hóa|xây dựng|kỹ thuật|nhà máy|kỹ sư|qc|bảo trì)/u', $haystack)) {
                $dept = 'Khối Sản xuất & Kỹ thuật';
            } elseif (preg_match('/(kinh doanh|sales|bán hàng|bất động sản|thương mại|phát triển thị trường|b2b|telesales)/u', $haystack)) {
                $dept = 'Phòng Kinh doanh / Sales';
            } else {
                $dept = 'Khối Nghiệp vụ & Chuyên môn';
            }

            DB::table('jobs')->where('id', $job->id)->update(['department' => $dept]);
        }
    }

    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            if (Schema::hasColumn('job_applications', 'hr_note')) {
                $table->dropColumn('hr_note');
            }
        });

        Schema::table('jobs', function (Blueprint $table) {
            if (Schema::hasColumn('jobs', 'department')) {
                $table->dropIndex(['department']);
                $table->dropColumn('department');
            }
        });
    }
};
