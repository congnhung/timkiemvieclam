<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('service_packages')) {
            Schema::create('service_packages', function (Blueprint $table) {
                $table->id();
                $table->string('code', 40)->unique();
                $table->string('name', 120);
                $table->unsignedBigInteger('price')->default(0);
                $table->unsignedInteger('duration_days')->default(30);
                $table->unsignedInteger('job_limit')->default(3); // 0 = Không giới hạn
                $table->boolean('allow_featured')->default(false);
                $table->string('badge_label', 40)->nullable();
                $table->string('description', 255)->nullable();
                $table->json('features_json')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            $now = now();
            DB::table('service_packages')->insert([
                [
                    'code' => 'free',
                    'name' => 'Gói Miễn phí',
                    'price' => 0,
                    'duration_days' => 0,
                    'job_limit' => 3,
                    'allow_featured' => false,
                    'badge_label' => 'FREE',
                    'description' => 'Phù hợp doanh nghiệp nhỏ đăng tuyển cơ bản.',
                    'features_json' => json_encode([
                        'Tối đa 3 tin tuyển dụng đang hoạt động',
                        'Hiển thị tin tuyển dụng tiêu chuẩn',
                        'Quản lý ứng viên trên bảng ATS & phân tích AI Match',
                    ], JSON_UNESCAPED_UNICODE),
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'code' => 'pro',
                    'name' => 'Gói Pro',
                    'price' => 299000,
                    'duration_days' => 30,
                    'job_limit' => 15,
                    'allow_featured' => true,
                    'badge_label' => 'PRO',
                    'description' => 'Tối ưu tiếp cận ứng viên với Tin Nổi bật & Đẩy Top.',
                    'features_json' => json_encode([
                        'Tối đa 15 tin tuyển dụng đang hoạt động (30 ngày)',
                        'Bật nhãn Tin Nổi bật / Tuyển gấp lên đầu trang chủ',
                        'Hỗ trợ nút Đẩy Top làm mới tin tuyển dụng',
                        'Ưu tiên hiển thị trên trang tìm kiếm việc làm',
                    ], JSON_UNESCAPED_UNICODE),
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'code' => 'vip',
                    'name' => 'Gói VIP',
                    'price' => 799000,
                    'duration_days' => 90,
                    'job_limit' => 0,
                    'allow_featured' => true,
                    'badge_label' => 'VIP',
                    'description' => 'Giải pháp toàn diện cho doanh nghiệp tuyển dụng liên tục.',
                    'features_json' => json_encode([
                        'Không giới hạn số lượng tin tuyển dụng (90 ngày)',
                        'Không giới hạn bật Tin Nổi bật / Tuyển gấp',
                        'Nút Đẩy Top chiến dịch không giới hạn',
                        'Gắn huy hiệu Doanh nghiệp VIP nổi bật',
                    ], JSON_UNESCAPED_UNICODE),
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }

        if (!Schema::hasTable('employer_orders')) {
            Schema::create('employer_orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_code', 40)->unique();
                $table->unsignedBigInteger('employer_id')->index();
                $table->unsignedBigInteger('package_id')->index();
                $table->unsignedBigInteger('amount')->default(0);
                $table->string('payment_method', 40)->default('vietqr');
                $table->string('transfer_note', 255)->nullable();
                $table->string('status', 20)->default('pending')->index(); // pending, approved, rejected
                $table->string('admin_note', 255)->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('starts_at')->nullable();
                $table->timestamp('expires_at')->nullable()->index();
                $table->timestamps();

                $table->foreign('employer_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('package_id')->references('id')->on('service_packages')->onDelete('restrict');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('employer_orders');
        Schema::dropIfExists('service_packages');
    }
};
