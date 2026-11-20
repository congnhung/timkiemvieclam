<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserReport extends Model
{
    use HasFactory;

    protected $table = 'user_reports';

    protected $fillable = [
        'user_id',
        'report_type',
        'title',
        'content',
        'attachment',
        'reporter_name',
        'reporter_email',
        'reporter_phone',
        'status',
        'admin_notes',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
        'status' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public static function getTypes()
    {
        return [
            'fraud' => 'Báo cáo lừa đảo / Thu phí trái phép',
            'violation' => 'Báo cáo vi phạm tiêu chuẩn cộng đồng',
            'harassment' => 'Quấy rối / Hành vi không phù hợp',
            'fake_account' => 'Tài khoản giả mạo danh tính',
            'technical_bug' => 'Báo lỗi sự cố kỹ thuật website',
            'complaint' => 'Khiếu nại chất lượng dịch vụ',
            'suggestion' => 'Đóng góp ý kiến cải tiến',
            'other' => 'Vấn đề khác',
        ];
    }

    public function getTypeTextAttribute()
    {
        $types = self::getTypes();
        return $types[$this->report_type] ?? 'Phản ánh chung';
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            1 => '<span class="badge bg-warning-subtle text-warning border border-warning-subtle">Đang xử lý</span>',
            2 => '<span class="badge bg-success-subtle text-success border border-success-subtle">Đã giải quyết</span>',
            3 => '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Từ chối / Đóng</span>',
            default => '<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Chờ tiếp nhận</span>',
        };
    }
}
