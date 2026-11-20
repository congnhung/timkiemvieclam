<?php

namespace App\Http\Controllers;

use App\Models\UserReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class UserReportController extends Controller
{
    /**
     * Tiếp nhận báo cáo vi phạm / phản ánh từ người dùng (AJAX)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'report_type' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:3000',
            'reporter_name' => 'nullable|string|max:150',
            'reporter_email' => 'nullable|email|max:150',
            'reporter_phone' => 'nullable|string|max:50',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf,doc,docx|max:5120',
        ], [
            'report_type.required' => 'Vui lòng chọn loại phản ánh / báo cáo.',
            'title.required' => 'Vui lòng nhập tiêu đề phản ánh.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
            'content.required' => 'Vui lòng nhập nội dung chi tiết phản ánh.',
            'content.max' => 'Nội dung phản ánh tối đa 3000 ký tự.',
            'reporter_email.email' => 'Địa chỉ email không đúng định dạng.',
            'attachment.mimes' => 'Tệp đính kèm phải có định dạng hình ảnh (JPG, PNG, WEBP) hoặc tài liệu (PDF, DOC).',
            'attachment.max' => 'Dung lượng tệp đính kèm tối đa là 5MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        $userId = Auth::id() ?: null;
        $name = $request->reporter_name;
        $email = $request->reporter_email;
        $phone = $request->reporter_phone;

        if (Auth::check()) {
            $u = Auth::user();
            $name = $name ?: ($u->fullname ?: $u->name);
            $email = $email ?: $u->email;
            $phone = $phone ?: $u->mobile;
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment') && $request->file('attachment')->isValid()) {
            $file = $request->file('attachment');
            $fileName = 'report_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/reports'), $fileName);
            $attachmentPath = 'uploads/reports/' . $fileName;
        }

        $report = UserReport::create([
            'user_id' => $userId,
            'report_type' => $request->report_type,
            'title' => $request->title,
            'content' => $request->content,
            'attachment' => $attachmentPath,
            'reporter_name' => $name ?: 'Khách ẩn danh',
            'reporter_email' => $email,
            'reporter_phone' => $phone,
            'status' => 0, // Chờ tiếp nhận
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Gửi báo cáo vi phạm thành công! Ban quản trị TopWork sẽ tiếp nhận và xử lý trong thời gian sớm nhất.',
            'report_id' => $report->id,
        ]);
    }

    /**
     * Admin: Danh sách báo cáo vi phạm chung / CSKH
     */
    public function adminIndex(Request $request)
    {
        $query = UserReport::with(['user', 'resolver'])->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', (int) $request->status);
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('report_type', $request->type);
        }

        if ($request->filled('keyword')) {
            $kw = '%' . trim($request->keyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('title', 'like', $kw)
                  ->orWhere('content', 'like', $kw)
                  ->orWhere('reporter_name', 'like', $kw)
                  ->orWhere('reporter_email', 'like', $kw);
            });
        }

        $reports = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => UserReport::count(),
            'pending' => UserReport::where('status', 0)->count(),
            'processing' => UserReport::where('status', 1)->count(),
            'resolved' => UserReport::where('status', 2)->count(),
            'rejected' => UserReport::where('status', 3)->count(),
        ];

        return view('admin.user_reports.index', [
            'reports' => $reports,
            'counts' => $counts,
            'types' => UserReport::getTypes(),
        ]);
    }

    /**
     * Admin: Xem chi tiết báo cáo qua AJAX
     */
    public function adminShow($id)
    {
        $report = UserReport::with(['user', 'resolver'])->findOrFail($id);
        return response()->json([
            'status' => true,
            'data' => [
                'id' => $report->id,
                'type_text' => $report->type_text,
                'title' => $report->title,
                'content' => $report->content,
                'reporter_name' => $report->reporter_name,
                'reporter_email' => $report->reporter_email,
                'reporter_phone' => $report->reporter_phone,
                'status' => $report->status,
                'status_badge' => $report->status_badge,
                'admin_notes' => $report->admin_notes,
                'attachment' => $report->attachment ? asset($report->attachment) : null,
                'attachment_name' => $report->attachment ? basename($report->attachment) : null,
                'created_at' => $report->created_at->format('d/m/Y H:i:s'),
                'resolved_at' => $report->resolved_at ? $report->resolved_at->format('d/m/Y H:i:s') : null,
                'resolver_name' => $report->resolver ? ($report->resolver->fullname ?: $report->resolver->name) : null,
            ]
        ]);
    }

    /**
     * Admin: Cập nhật trạng thái xử lý
     */
    public function adminUpdateStatus(Request $request, $id)
    {
        $report = UserReport::findOrFail($id);
        $status = (int) $request->input('status', 0);
        $adminNotes = $request->input('admin_notes');

        $report->status = $status;
        $report->admin_notes = $adminNotes;
        if ($status === 2 || $status === 3) {
            $report->resolved_by = Auth::id();
            $report->resolved_at = now();
        } else {
            $report->resolved_by = null;
            $report->resolved_at = null;
        }
        $report->save();

        return response()->json([
            'status' => true,
            'message' => 'Cập nhật tiến trình xử lý báo cáo thành công!',
        ]);
    }

    /**
     * Admin: Xóa bản ghi báo cáo
     */
    public function adminDestroy($id)
    {
        $report = UserReport::findOrFail($id);
        if ($report->attachment && file_exists(public_path($report->attachment))) {
            @unlink(public_path($report->attachment));
        }
        $report->delete();

        return redirect()->back()->with('success', 'Đã xóa bản ghi báo cáo thành công.');
    }
}
