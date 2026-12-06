<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\EmployerOrder;
use App\Models\Job;
use App\Models\ServicePackage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EmployerBillingController extends Controller
{
    public const BANK_ID = 'MB';
    public const BANK_NAME = 'Ngân hàng Quân Đội (MB Bank)';
    public const ACCOUNT_NO = '0987654321';
    public const ACCOUNT_NAME = 'HE THONG TUYEN DUNG VIEC LAM';

    public function index()
    {
        $employerId = Auth::id();
        $activePlan = EmployerOrder::activePlanFor($employerId);
        $packages = ServicePackage::where('is_active', true)->orderBy('price', 'ASC')->get();
        $orders = EmployerOrder::where('employer_id', $employerId)
            ->with('package')
            ->orderByDesc('created_at')
            ->get();

        return view('front.account.employer.billing', [
            'activePlan' => $activePlan,
            'packages' => $packages,
            'orders' => $orders,
            'bankInfo' => [
                'bank_id' => self::BANK_ID,
                'bank_name' => self::BANK_NAME,
                'account_no' => self::ACCOUNT_NO,
                'account_name' => self::ACCOUNT_NAME,
            ],
        ]);
    }

    public function createOrder(Request $request)
    {
        $request->validate([
            'package_id' => 'required|integer|exists:service_packages,id',
            'transfer_note' => 'nullable|string|max:200',
        ]);

        $package = ServicePackage::where('id', $request->package_id)
            ->where('is_active', true)
            ->first();

        if (!$package || $package->price <= 0) {
            return redirect()->route('employer.billing')
                ->with('toastr', ['warning' => 'Gói Miễn phí đã được áp dụng mặc định cho tài khoản của bạn.']);
        }

        $employerId = Auth::id();

        // Tránh tạo trùng đơn chờ duyệt cùng gói
        $existingPending = EmployerOrder::where('employer_id', $employerId)
            ->where('package_id', $package->id)
            ->where('status', 'pending')
            ->first();

        if ($existingPending) {
            if ($request->filled('transfer_note')) {
                $existingPending->transfer_note = trim($request->transfer_note);
                $existingPending->save();
            }
            return redirect()->route('employer.billing')
                ->with('toastr', ['info' => 'Bạn đã có đơn hàng ' . $existingPending->order_code . ' đang chờ Admin duyệt.']);
        }

        $orderCode = 'DH' . now()->format('ymd') . strtoupper(Str::random(4));
        while (EmployerOrder::where('order_code', $orderCode)->exists()) {
            $orderCode = 'DH' . now()->format('ymd') . strtoupper(Str::random(4));
        }

        $order = EmployerOrder::create([
            'order_code' => $orderCode,
            'employer_id' => $employerId,
            'package_id' => $package->id,
            'amount' => $package->price,
            'payment_method' => 'vietqr',
            'transfer_note' => $request->filled('transfer_note') ? trim($request->transfer_note) : null,
            'status' => 'pending',
        ]);

        return redirect()->route('employer.billing')
            ->with('new_order_id', $order->id)
            ->with('toastr', ['success' => 'Đã tạo đơn ' . $order->order_code . '. Vui lòng chờ Quản trị viên xác nhận thanh toán!']);
    }

    public function cancelOrder($id)
    {
        $order = EmployerOrder::where('id', $id)
            ->where('employer_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if (!$order) {
            return redirect()->route('employer.billing')
                ->with('toastr', ['error' => 'Không thể hủy đơn hàng này.']);
        }

        $order->delete();

        return redirect()->route('employer.billing')
            ->with('toastr', ['info' => 'Đã hủy đơn hàng ' . $order->order_code . '.']);
    }

    /**
     * Đẩy tin tuyển dụng lên Top danh sách (dành cho gói Pro / VIP)
     */
    public function pushJobTop($id)
    {
        $employerId = Auth::id();
        $activePlan = EmployerOrder::activePlanFor($employerId);

        if (!$activePlan['allow_featured']) {
            return redirect()->route('account.myJobs')
                ->with('toastr', ['warning' => 'Tính năng Đẩy Top dành cho Gói Pro / VIP. Vui lòng nâng cấp tại mục Gói dịch vụ!']);
        }

        $job = Job::where('id', $id)->where('user_id', $employerId)->first();
        if (!$job) {
            return redirect()->route('account.myJobs')
                ->with('toastr', ['error' => 'Không tìm thấy tin tuyển dụng.']);
        }

        $job->isFeatured = 1;
        $job->created_at = now();
        $job->updated_at = now();
        $job->save();

        return redirect()->route('account.myJobs')
            ->with('toastr', ['success' => 'Đã đẩy tin "' . Str::limit(strip_tags($job->title), 45) . '" lên Top & gắn nhãn Nổi bật!']);
    }
}
