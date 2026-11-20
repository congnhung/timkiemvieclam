<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminExportController extends Controller
{
    /**
     * Bật / Tắt nhanh trạng thái Tin VIP nổi bật (isFeatured) bằng 1 click
     */
    public function toggleFeaturedJob($id)
    {
        $job = Job::findOrFail($id);
        $job->isFeatured = $job->isFeatured ? 0 : 1;
        $job->save();

        if ($job->isFeatured) {
            toastr()->success('Đã bật nhãn Tin VIP nổi bật cho tin tuyển dụng!', ' ');
        } else {
            toastr()->success('Đã tắt nhãn Tin VIP của tin tuyển dụng.', ' ');
        }

        return redirect()->back();
    }

    /**
     * Xuất danh sách việc làm ra file CSV chuẩn UTF-8 BOM (mở trực tiếp bằng Excel không lỗi font)
     */
    public function exportJobs(Request $request)
    {
        $query = Job::with(['career', 'user'])->orderBy('created_at', 'DESC');

        if (!empty($request->keyword)) {
            $query->where('title', 'like', '%' . $request->keyword . '%');
        }
        if (!empty($request->date)) {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->has('status') && $request->status !== '' && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->get('vip') == '1') {
            $query->where('isFeatured', 1);
        }

        $jobs = $query->get();

        $columns = ['ID', 'Tiêu đề', 'Công ty', 'Ngành nghề', 'Mức lương', 'Tin VIP', 'Trạng thái', 'Ngày tạo'];
        $rows = [];

        foreach ($jobs as $job) {
            $statusLabel = (int) $job->status === 1
                ? 'Đã duyệt'
                : ((int) $job->status === 0 ? 'Chờ duyệt' : 'Đã khóa');

            $rows[] = [
                $job->id,
                $job->title ?? '',
                $job->company_name ?: ($job->user->company_name ?? ($job->user->fullname ?? '')),
                $job->career->name ?? 'Chưa phân loại',
                $job->salary ?: 'Thỏa thuận',
                $job->isFeatured ? 'Tin VIP' : 'Tin thường',
                $statusLabel,
                $job->created_at ? Carbon::parse($job->created_at)->format('d/m/Y H:i') : '',
            ];
        }

        return $this->streamCsv('Danh_sach_viec_lam_TopWork_' . date('dmY_His') . '.csv', $columns, $rows);
    }

    /**
     * Xuất danh sách Nhà tuyển dụng ra file CSV chuẩn UTF-8 BOM
     */
    public function exportEmployers(Request $request)
    {
        $query = User::where('role', 'employer')->orderBy('created_at', 'DESC');

        if (!empty($request->keyword)) {
            $kw = trim($request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->where('fullname', 'like', '%' . $kw . '%')
                    ->orWhereHas('company', function ($cq) use ($kw) {
                        $cq->where('company_name', 'like', '%' . $kw . '%');
                    })
                    ->orWhere('email', 'like', '%' . $kw . '%')
                    ->orWhere('mobile', 'like', '%' . $kw . '%')
                    ->orWhere('location_detail', 'like', '%' . $kw . '%');
            });
        }
        if (!empty($request->date)) {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->has('status') && $request->status !== '' && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $employers = $query->get();

        $columns = ['ID', 'Tên doanh nghiệp', 'Người đại diện', 'Email', 'SĐT', 'Tỉnh/Thành', 'Trạng thái', 'Ngày tạo'];
        $rows = [];

        foreach ($employers as $emp) {
            $statusLabel = (int) $emp->status === 1
                ? 'Hoạt động'
                : ((int) $emp->status === 0 ? 'Chờ duyệt' : 'Đã khóa');

            $rows[] = [
                $emp->id,
                $emp->company_name ?: 'Chưa cập nhật',
                $emp->fullname ?? $emp->name ?? '',
                $emp->email ?? '',
                $emp->mobile ?: 'Chưa cập nhật',
                $emp->province ?: ($emp->location_detail ?: 'Chưa cập nhật'),
                $statusLabel,
                $emp->created_at ? Carbon::parse($emp->created_at)->format('d/m/Y H:i') : '',
            ];
        }

        return $this->streamCsv('Danh_sach_nha_tuyen_dung_TopWork_' . date('dmY_His') . '.csv', $columns, $rows);
    }

    /**
     * Xuất danh sách Ứng viên ra file CSV chuẩn UTF-8 BOM
     */
    public function exportUsers(Request $request)
    {
        $query = User::where('role', 'user')->orderBy('created_at', 'DESC');

        if (!empty($request->keyword)) {
            $query->where('fullname', 'like', '%' . $request->keyword . '%');
        }
        if (!empty($request->date)) {
            $query->whereDate('created_at', $request->date);
        }

        $users = $query->get();

        $columns = ['ID', 'Họ tên', 'Email', 'SĐT', 'Bật tìm việc', 'Trạng thái', 'Ngày đăng ký'];
        $rows = [];

        foreach ($users as $user) {
            $rows[] = [
                $user->id,
                $user->fullname ?? $user->name ?? '',
                $user->email ?? '',
                $user->mobile ?: 'Chưa cập nhật',
                $user->is_open_to_work ? 'Đang bật' : 'Tắt',
                (int) $user->status === 1 ? 'Hoạt động' : 'Đã khóa',
                $user->created_at ? Carbon::parse($user->created_at)->format('d/m/Y H:i') : '',
            ];
        }

        return $this->streamCsv('Danh_sach_ung_vien_TopWork_' . date('dmY_His') . '.csv', $columns, $rows);
    }

    /**
     * Xuất danh sách Hồ sơ ứng tuyển ra file CSV chuẩn UTF-8 BOM
     */
    public function exportApplications(Request $request)
    {
        $query = JobApplication::with(['user', 'job', 'employer'])->orderBy('created_at', 'DESC');

        if (!empty($request->keyword)) {
            $kw = trim($request->keyword);
            $query->whereHas('user', function ($q) use ($kw) {
                $q->where('fullname', 'like', '%' . $kw . '%');
            });
        }
        if (!empty($request->date)) {
            $query->whereDate('applied_date', $request->date);
        }

        $applications = $query->get();

        $statusLabels = [
            '0' => 'Chờ duyệt',
            '1' => 'Đã tiếp nhận',
            '2' => 'Mời phỏng vấn',
            '3' => 'Trúng tuyển',
            '4' => 'Chưa phù hợp',
        ];

        $columns = ['ID', 'Ứng viên', 'Email', 'Vị trí', 'Công ty', 'Điểm AI Match', 'Trạng thái', 'Ngày nộp'];
        $rows = [];

        foreach ($applications as $app) {
            $appliedAt = !empty($app->applied_date)
                ? Carbon::parse($app->applied_date)->format('d/m/Y H:i')
                : ($app->created_at ? Carbon::parse($app->created_at)->format('d/m/Y H:i') : '');

            $rows[] = [
                $app->id,
                $app->user->fullname ?? 'N/A',
                $app->user->email ?? '',
                $app->job->title ?? 'N/A',
                $app->job->company_name ?? ($app->employer->company_name ?? ($app->employer->fullname ?? 'N/A')),
                $app->ai_match_score !== null ? ($app->ai_match_score . '%') : 'Chưa tính',
                $statusLabels[(string) $app->status] ?? 'Đã duyệt',
                $appliedAt,
            ];
        }

        return $this->streamCsv('Danh_sach_ung_tuyen_TopWork_' . date('dmY_His') . '.csv', $columns, $rows);
    }

    /**
     * Helper stream CSV kèm UTF-8 BOM (\xEF\xBB\xBF)
     */
    private function streamCsv(string $fileName, array $columns, array $rows)
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function () use ($columns, $rows) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, $columns);

            foreach ($rows as $row) {
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
