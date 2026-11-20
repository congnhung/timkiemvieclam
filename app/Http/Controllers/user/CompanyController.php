<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Danh sách tất cả các doanh nghiệp / nhà tuyển dụng
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'employer')
            ->where('status', 1)
            ->withCount(['jobs' => function ($q) {
                $q->where('status', 1);
            }]);

        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->whereHas('company', function ($cq) use ($kw) {
                        $cq->where('company_name', 'like', "%{$kw}%")
                            ->orWhere('company_industry', 'like', "%{$kw}%");
                    })
                    ->orWhere('province', 'like', "%{$kw}%");
            });
        }

        if ($request->filled('province')) {
            $prov = trim($request->province);
            $cleanProv = preg_replace('/^(Thành phố|Tỉnh)\s+/ui', '', $prov);
            $query->where(function ($q) use ($prov, $cleanProv) {
                $q->where('province', 'like', "%{$prov}%")
                    ->orWhere('province', 'like', "%{$cleanProv}%");
            });
        }

        $companies = $query->orderBy('jobs_count', 'DESC')
            ->orderBy('id', 'DESC')
            ->paginate(12);

        // Lấy danh sách 34 Tỉnh / Thành phố mới theo chuẩn hệ thống
        $provinces = config('vietnam_provinces_34.provinces', []);

        return view('front.company.index', compact('companies', 'provinces'));
    }

    /**
     * Trang chi tiết hồ sơ công ty / nhà tuyển dụng
     */
    public function detail($id)
    {
        $employer = User::findOrFail($id);

        // Lấy danh sách việc làm đang mở tuyển của công ty này
        $jobs = Job::where('user_id', $employer->id)
            ->where('status', 1)
            ->with(['jobType', 'career'])
            ->orderBy('isFeatured', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->get();

        $activeJobsCount = $jobs->count();

        // Gợi ý một số doanh nghiệp khác cùng khu vực hoặc nổi bật
        $otherCompanies = User::where('role', 'employer')
            ->where('id', '!=', $employer->id)
            ->where('status', 1)
            ->withCount(['jobs' => function ($q) {
                $q->where('status', 1);
            }])
            ->orderBy('jobs_count', 'DESC')
            ->take(5)
            ->get();

        $isFollowing = false;
        if (auth()->check()) {
            $isFollowing = \App\Models\CompanyFollower::where('user_id', auth()->id())
                ->where('employer_id', (int) $employer->id)
                ->exists();
        }
        $followersCount = RecruitmentWorkflowController::countCompanyFollowers((int) $employer->id);

        return view('front.company.detail', compact(
            'employer',
            'jobs',
            'activeJobsCount',
            'otherCompanies',
            'isFollowing',
            'followersCount'
        ));
    }
}
