<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
  use HasFactory;

  protected $table = 'jobs';
  protected $guarded = [];

  protected $casts = [
    'allow_no_cv' => 'boolean',
  ];

  public static function departmentPresets(): array
  {
    return [
      'Khối Công nghệ & IT',
      'Phòng Kinh doanh / Sales',
      'Phòng Marketing & Truyền thông',
      'Phòng Tài chính - Kế toán',
      'Phòng Nhân sự - Hành chính',
      'Phòng Chăm sóc Khách hàng',
      'Khối Vận hành & Logistics',
      'Khối Sản xuất & Kỹ thuật',
      'Phòng Thiết kế & Sáng tạo',
      'Khối Nghiệp vụ & Chuyên môn',
    ];
  }

  public function getExperienceLabelAttribute(): string
  {
    $raw = trim((string) ($this->experience ?? ''));
    $lower = mb_strtolower($raw, 'UTF-8');
    if ($raw === '' || $raw === '0' || $lower === 'none' || str_contains($lower, 'không') || str_contains($lower, 'chưa')) {
      return 'Không yêu cầu';
    }
    if ($lower === 'under_1') {
      return 'Dưới 1 năm';
    }
    if ($lower === '5_plus') {
      return 'Trên 5 năm';
    }
    if ($lower === '10_plus') {
      return 'Trên 10 năm';
    }
    if (is_numeric($raw)) {
      return $raw . ' năm';
    }
    return $raw;
  }

  public function jobType()
  {
    return $this->belongsTo(JobType::class);
  }

  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function career()
  {
    return $this->belongsTo(Careers::class);
  }

  public function applications()
  {
    return $this->hasMany(JobApplication::class);
  }
}
