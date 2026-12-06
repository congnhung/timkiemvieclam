<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class EmployerOrder extends Model
{
    protected $table = 'employer_orders';

    protected $fillable = [
        'order_code',
        'employer_id',
        'package_id',
        'amount',
        'payment_method',
        'transfer_note',
        'status',
        'admin_note',
        'approved_at',
        'starts_at',
        'expires_at',
    ];

    protected $casts = [
        'amount' => 'integer',
        'approved_at' => 'datetime',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function employer()
    {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function package()
    {
        return $this->belongsTo(ServicePackage::class, 'package_id');
    }

    /**
     * Lấy thông tin gói dịch vụ đang có hiệu lực & hạn mức tin đăng của Nhà tuyển dụng
     */
    public static function activePlanFor(int $employerId): array
    {
        $usedJobs = Job::where('user_id', $employerId)
            ->whereIn('status', [0, 1])
            ->count();

        $default = [
            'package' => null,
            'order' => null,
            'is_paid' => false,
            'code' => 'free',
            'name' => 'Gói Miễn phí',
            'badge_label' => 'FREE',
            'job_limit' => 3,
            'used_jobs' => $usedJobs,
            'can_post_more' => $usedJobs < 3,
            'allow_featured' => false,
            'expires_at' => null,
        ];

        if (!Schema::hasTable('service_packages') || !Schema::hasTable('employer_orders')) {
            return $default;
        }

        $activeOrder = self::where('employer_id', $employerId)
            ->where('status', 'approved')
            ->whereNotNull('expires_at')
            ->where('expires_at', '>', now())
            ->with('package')
            ->orderByDesc('expires_at')
            ->first();

        if ($activeOrder && $activeOrder->package) {
            $pkg = $activeOrder->package;
            $limit = (int) $pkg->job_limit; // 0 = không giới hạn
            return [
                'package' => $pkg,
                'order' => $activeOrder,
                'is_paid' => $pkg->code !== 'free',
                'code' => $pkg->code,
                'name' => $pkg->name,
                'badge_label' => $pkg->badge_label ?: strtoupper($pkg->code),
                'job_limit' => $limit,
                'used_jobs' => $usedJobs,
                'can_post_more' => $limit === 0 || $usedJobs < $limit,
                'allow_featured' => (bool) $pkg->allow_featured,
                'expires_at' => $activeOrder->expires_at,
            ];
        }

        $freePkg = ServicePackage::where('code', 'free')->first();
        if ($freePkg) {
            $limit = (int) $freePkg->job_limit;
            $default['package'] = $freePkg;
            $default['name'] = $freePkg->name;
            $default['badge_label'] = $freePkg->badge_label ?: 'FREE';
            $default['job_limit'] = $limit;
            $default['can_post_more'] = $limit === 0 || $usedJobs < $limit;
            $default['allow_featured'] = (bool) $freePkg->allow_featured;
        }

        return $default;
    }
}
