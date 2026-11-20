<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class JobReportController extends Controller
{
    /**
     * Ứng viên / người dùng gửi báo cáo tin tuyển dụng vi phạm qua AJAX.
     */
    public function submitReport(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'job_id' => 'required|integer|exists:jobs,id',
                'reason' => 'required|string|max:255',
                'details' => 'required|string|max:2000',
                'reporter_name' => 'nullable|string|max:150',
                'reporter_email' => 'nullable|email|max:150',
            ],
            [
                'job_id.required' => 'Không xác định được tin tuyển dụng cần báo cáo.',
                'job_id.exists' => 'Tin tuyển dụng không tồn tại hoặc đã bị gỡ.',
                'reason.required' => 'Vui lòng chọn lý do báo cáo vi phạm.',
                'details.required' => 'Vui lòng nhập mô tả chi tiết dấu hiệu vi phạm.',
                'details.max' => 'Nội dung mô tả không vượt quá 2000 ký tự.',
                'reporter_email.email' => 'Địa chỉ email liên hệ không hợp lệ.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ]);
        }

        $job = Job::with('user')->findOrFail($request->job_id);
        $companyName = $job->company_name ?: ($job->user->company_name ?? ($job->user->fullname ?? 'Nhà tuyển dụng'));

        $reporterName = trim((string) $request->input('reporter_name', ''));
        $reporterEmail = trim((string) $request->input('reporter_email', ''));

        if (Auth::check()) {
            if ($reporterName === '') {
                $reporterName = Auth::user()->fullname ?: (Auth::user()->name ?: 'Ứng viên');
            }
            if ($reporterEmail === '') {
                $reporterEmail = Auth::user()->email ?: '';
            }
        } elseif ($reporterName === '') {
            $reporterName = 'Người dùng ẩn danh';
        }

        JobReport::create([
            'job_id' => (int) $job->id,
            'employer_id' => $job->user_id ? (int) $job->user_id : null,
            'reporter_id' => Auth::id(),
            'job_title' => $job->title,
            'company_name' => $companyName,
            'reporter_name' => $reporterName,
            'reporter_email' => $reporterEmail ?: null,
            'reason' => trim($request->reason),
            'details' => trim($request->details),
            'status' => 'pending',
            'resolution' => null,
            'resolved_at' => null,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Đã gửi báo cáo vi phạm tới Ban quản trị TopWork!',
        ]);
    }

    /**
     * Danh sách & hàng đợi kiểm duyệt báo cáo vi phạm trong Admin (đọc từ bảng `job_reports`).
     */
    public function index(Request $request)
    {
        $allCount = JobReport::count();
        $pendingCount = JobReport::where('status', 'pending')->count();
        $resolvedCount = JobReport::where('status', 'resolved')->count();

        $query = JobReport::with(['job', 'employer'])->orderBy('created_at', 'DESC');

        $status = $request->input('status', 'all');
        if ($status === 'pending') {
            $query->where('status', 'pending');
        } elseif ($status === 'resolved') {
            $query->where('status', 'resolved');
        }

        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->where('job_title', 'like', "%{$kw}%")
                    ->orWhere('company_name', 'like', "%{$kw}%")
                    ->orWhere('reporter_name', 'like', "%{$kw}%")
                    ->orWhere('reporter_email', 'like', "%{$kw}%")
                    ->orWhere('reason', 'like', "%{$kw}%")
                    ->orWhere('details', 'like', "%{$kw}%")
                    ->orWhere('resolution', 'like', "%{$kw}%");
            });
        }

        $reports = $query->paginate(10)->withQueryString();
        $reports->getCollection()->transform(function (JobReport $r) {
            $r->is_resolved = ($r->status === 'resolved');
            $r->read_at = $r->resolved_at;
            $r->job_title = $r->job_title ?: ($r->job->title ?? 'Tin tuyển dụng đã xóa');
            $r->company_name = $r->company_name ?: ($r->job->company_name ?? ($r->employer->company_name ?? 'Chưa rõ công ty'));
            $r->resolution = $r->resolution ?: ($r->is_resolved ? 'Đã kiểm tra' : 'pending');
            return $r;
        });

        return view('admin.report.list', compact('reports', 'allCount', 'pendingCount', 'resolvedCount'));
    }

    /**
     * Khóa tin tuyển dụng vi phạm (status = 2) và đánh dấu báo cáo đã xử lý.
     */
    public function lockJob($id)
    {
        $report = JobReport::find($id);
        if (!$report) {
            toastr()->error('Báo cáo vi phạm không tồn tại.', ' ');
            return redirect()->back();
        }

        if ($report->job_id) {
            Job::where('id', $report->job_id)->update(['status' => 2]);
        }

        $report->update([
            'status' => 'resolved',
            'resolution' => 'Đã khóa tin',
            'resolved_at' => now(),
        ]);

        toastr()->success('Đã khóa tin tuyển dụng vi phạm!', ' ');
        return redirect()->back();
    }

    /**
     * Khóa tài khoản NTD (status = 2) cùng toàn bộ tin đăng và đánh dấu đã xử lý.
     */
    public function lockEmployer($id)
    {
        $report = JobReport::find($id);
        if (!$report) {
            toastr()->error('Báo cáo vi phạm không tồn tại.', ' ');
            return redirect()->back();
        }

        $employerId = $report->employer_id ?: ($report->job_id ? Job::where('id', $report->job_id)->value('user_id') : null);
        if ($employerId) {
            User::where('id', $employerId)->where('role', '!=', 'admin')->update(['status' => 2]);
            Job::where('user_id', $employerId)->update(['status' => 2]);
        } elseif ($report->job_id) {
            Job::where('id', $report->job_id)->update(['status' => 2]);
        }

        $report->update([
            'status' => 'resolved',
            'resolution' => 'Đã khóa NTD',
            'resolved_at' => now(),
        ]);

        toastr()->success('Đã khóa tài khoản Nhà tuyển dụng và toàn bộ tin đăng!', ' ');
        return redirect()->back();
    }

    /**
     * Đánh dấu báo cáo đã kiểm tra mà không khóa tin.
     */
    public function resolve($id)
    {
        $report = JobReport::find($id);
        if (!$report) {
            toastr()->error('Báo cáo vi phạm không tồn tại.', ' ');
            return redirect()->back();
        }

        $report->update([
            'status' => 'resolved',
            'resolution' => 'Đã kiểm tra',
            'resolved_at' => now(),
        ]);

        toastr()->success('Đã đánh dấu kiểm tra báo cáo vi phạm!', ' ');
        return redirect()->back();
    }

    /**
     * Xóa báo cáo vi phạm.
     */
    public function destroy($id)
    {
        $deleted = JobReport::where('id', $id)->delete();
        if ($deleted) {
            toastr()->success('Đã xóa báo cáo vi phạm.', ' ');
        } else {
            toastr()->error('Báo cáo vi phạm không tồn tại.', ' ');
        }

        return redirect()->back();
    }
}
