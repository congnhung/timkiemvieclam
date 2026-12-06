<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\EmployerOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminOrderController extends Controller
{
    /**
     * Tính toán khoảng thời gian lọc & các chỉ số Doanh thu - Thuế - Lợi nhuận
     */
    private function buildFinancialReport(Request $request): array
    {
        $period = (string) $request->get('period', '1m');
        $fromInput = trim((string) $request->get('from_date', ''));
        $toInput = trim((string) $request->get('to_date', ''));

        $vatRate = max(0, min(30, (float) $request->get('vat_rate', 10)));
        $citRate = max(0, min(50, (float) $request->get('cit_rate', 20)));
        $operatingCost = max(0, (int) preg_replace('/[^\d]/', '', (string) $request->get('operating_cost', '0')));

        $startDate = null;
        $endDate = now()->endOfDay();
        $periodLabel = '1 tháng gần nhất';

        if ($period === 'custom' && $fromInput !== '' && $toInput !== '') {
            try {
                $startDate = Carbon::parse($fromInput)->startOfDay();
                $endDate = Carbon::parse($toInput)->endOfDay();
                if ($startDate->gt($endDate)) {
                    [$startDate, $endDate] = [$endDate->copy()->startOfDay(), $startDate->copy()->endOfDay()];
                }
                $periodLabel = $startDate->format('d/m/Y') . ' – ' . $endDate->format('d/m/Y');
            } catch (\Throwable $e) {
                $period = '1m';
                $startDate = now()->subDays(29)->startOfDay();
            }
        } elseif ($period === '1m') {
            $startDate = now()->subMonthsNoOverflow(1)->startOfDay();
            $periodLabel = '1 tháng gần nhất (' . $startDate->format('d/m/Y') . ' – ' . $endDate->format('d/m/Y') . ')';
        } elseif ($period === '2m') {
            $startDate = now()->subMonthsNoOverflow(2)->startOfDay();
            $periodLabel = '2 tháng gần nhất (' . $startDate->format('d/m/Y') . ' – ' . $endDate->format('d/m/Y') . ')';
        } elseif ($period === '3m') {
            $startDate = now()->subMonthsNoOverflow(3)->startOfDay();
            $periodLabel = '3 tháng gần nhất (' . $startDate->format('d/m/Y') . ' – ' . $endDate->format('d/m/Y') . ')';
        } else {
            $period = 'all';
            $startDate = null;
            $periodLabel = 'Toàn bộ thời gian';
        }

        $approvedQuery = EmployerOrder::where('status', 'approved')->with(['employer', 'package']);
        if ($startDate) {
            $approvedQuery->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('approved_at', [$startDate, $endDate])
                    ->orWhere(function ($q2) use ($startDate, $endDate) {
                        $q2->whereNull('approved_at')->whereBetween('created_at', [$startDate, $endDate]);
                    });
            });
        }

        $approvedOrders = $approvedQuery->orderByDesc('approved_at')->get();

        $grossRevenue = (int) $approvedOrders->sum('amount');
        // Giá gói đã bao gồm VAT -> tách VAT chuẩn kế toán: VAT = Gross * rate / (100 + rate)
        $vatTax = $vatRate > 0 ? (int) round($grossRevenue * $vatRate / (100 + $vatRate)) : 0;
        $revenueExclVat = $grossRevenue - $vatTax;
        $profitBeforeTax = max(0, $revenueExclVat - $operatingCost);
        $citTax = (int) round($profitBeforeTax * $citRate / 100);
        $totalTax = $vatTax + $citTax;
        $netProfit = $revenueExclVat - $operatingCost - $citTax;

        // Gom nhóm theo từng tháng để hiển thị bảng kê khai thuế theo tháng
        $monthlyBreakdown = [];
        foreach ($approvedOrders as $ord) {
            $dt = $ord->approved_at ?? $ord->created_at;
            $ym = $dt ? $dt->format('Y-m') : now()->format('Y-m');
            if (!isset($monthlyBreakdown[$ym])) {
                $monthlyBreakdown[$ym] = [
                    'month_key' => $ym,
                    'month_label' => $dt ? ('Tháng ' . $dt->format('m/Y')) : $ym,
                    'order_count' => 0,
                    'gross' => 0,
                    'vat' => 0,
                    'excl_vat' => 0,
                    'cit' => 0,
                    'total_tax' => 0,
                    'net_profit' => 0,
                ];
            }
            $monthlyBreakdown[$ym]['order_count']++;
            $monthlyBreakdown[$ym]['gross'] += (int) $ord->amount;
        }

        krsort($monthlyBreakdown);
        foreach ($monthlyBreakdown as &$row) {
            $row['vat'] = $vatRate > 0 ? (int) round($row['gross'] * $vatRate / (100 + $vatRate)) : 0;
            $row['excl_vat'] = $row['gross'] - $row['vat'];
            $row['cit'] = (int) round($row['excl_vat'] * $citRate / 100);
            $row['total_tax'] = $row['vat'] + $row['cit'];
            $row['net_profit'] = $row['excl_vat'] - $row['cit'];
        }
        unset($row);

        return [
            'period' => $period,
            'period_label' => $periodLabel,
            'from_date' => $fromInput ?: ($startDate ? $startDate->format('Y-m-d') : ''),
            'to_date' => $toInput ?: $endDate->format('Y-m-d'),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'vat_rate' => $vatRate,
            'cit_rate' => $citRate,
            'operating_cost' => $operatingCost,
            'approved_orders_count' => $approvedOrders->count(),
            'gross_revenue' => $grossRevenue,
            'vat_tax' => $vatTax,
            'revenue_excl_vat' => $revenueExclVat,
            'profit_before_tax' => $profitBeforeTax,
            'cit_tax' => $citTax,
            'total_tax' => $totalTax,
            'net_profit' => $netProfit,
            'monthly_breakdown' => array_values($monthlyBreakdown),
            'approved_orders' => $approvedOrders,
        ];
    }

    public function index(Request $request)
    {
        $statusFilter = $request->get('status', 'all');
        $report = $this->buildFinancialReport($request);

        $query = EmployerOrder::with(['employer', 'package'])->orderByDesc('created_at');
        if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $statusFilter);
        }
        if ($report['start_date']) {
            $query->whereBetween('created_at', [$report['start_date'], $report['end_date']]);
        }

        $orders = $query->paginate(15)->withQueryString();

        $stats = [
            'pending_count' => EmployerOrder::where('status', 'pending')->count(),
            'active_plans' => EmployerOrder::where('status', 'approved')
                ->whereNotNull('expires_at')
                ->where('expires_at', '>', now())
                ->distinct('employer_id')
                ->count('employer_id'),
        ];

        return view('admin.orders.index', [
            'orders' => $orders,
            'stats' => $stats,
            'report' => $report,
            'statusFilter' => $statusFilter,
        ]);
    }

    /**
     * Xuất báo cáo Doanh thu - Thuế - Lợi nhuận ra file CSV (mở trực tiếp bằng Excel)
     */
    public function exportRevenue(Request $request)
    {
        $report = $this->buildFinancialReport($request);
        $filename = 'bao_cao_doanh_thu_thue_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($report) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM để Excel hiển thị chuẩn tiếng Việt
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($out, ['BÁO CÁO DOANH THU, THUẾ & LỢI NHUẬN GÓI DỊCH VỤ NHÀ TUYỂN DỤNG']);
            fputcsv($out, ['Kỳ báo cáo', $report['period_label']]);
            fputcsv($out, ['Thuế suất GTGT (VAT)', $report['vat_rate'] . '%']);
            fputcsv($out, ['Thuế suất TNDN', $report['cit_rate'] . '%']);
            fputcsv($out, ['Chi phí vận hành khai báo (VNĐ)', $report['operating_cost']]);
            fputcsv($out, []);

            fputcsv($out, ['TỔNG HỢP KỲ BÁO CÁO', 'SỐ TIỀN (VNĐ)']);
            fputcsv($out, ['Tổng doanh thu (đã duyệt)', $report['gross_revenue']]);
            fputcsv($out, ['Thuế GTGT (VAT ' . $report['vat_rate'] . '%)', $report['vat_tax']]);
            fputcsv($out, ['Doanh thu chưa thuế (sau VAT)', $report['revenue_excl_vat']]);
            fputcsv($out, ['Chi phí vận hành', $report['operating_cost']]);
            fputcsv($out, ['Lợi nhuận trước thuế', $report['profit_before_tax']]);
            fputcsv($out, ['Thuế TNDN (' . $report['cit_rate'] . '%)', $report['cit_tax']]);
            fputcsv($out, ['Tổng thuế phải nộp (VAT + TNDN)', $report['total_tax']]);
            fputcsv($out, ['Lợi nhuận ròng sau thuế', $report['net_profit']]);
            fputcsv($out, []);

            fputcsv($out, ['CHI TIẾT ĐƠN HÀNG ĐÃ DUYỆT TRONG KỲ']);
            fputcsv($out, ['Mã đơn', 'Ngày duyệt', 'Doanh nghiệp', 'Email', 'Gói dịch vụ', 'Doanh thu (VNĐ)', 'VAT (VNĐ)', 'Doanh thu sau VAT (VNĐ)']);
            foreach ($report['approved_orders'] as $ord) {
                $amt = (int) $ord->amount;
                $vat = $report['vat_rate'] > 0 ? (int) round($amt * $report['vat_rate'] / (100 + $report['vat_rate'])) : 0;
                fputcsv($out, [
                    $ord->order_code,
                    ($ord->approved_at ?? $ord->created_at)?->format('d/m/Y H:i') ?? '',
                    $ord->employer->company_name ?: ($ord->employer->fullname ?? ''),
                    $ord->employer->email ?? '',
                    $ord->package->name ?? '',
                    $amt,
                    $vat,
                    $amt - $vat,
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function approve($id)
    {
        $order = EmployerOrder::with(['employer', 'package'])->find($id);
        if (!$order) {
            return redirect()->route('admin.orders.index')
                ->with('toastr', ['error' => 'Không tìm thấy đơn hàng.']);
        }

        if ($order->status === 'approved') {
            return redirect()->route('admin.orders.index')
                ->with('toastr', ['info' => 'Đơn hàng ' . $order->order_code . ' đã được duyệt trước đó.']);
        }

        $days = (int) ($order->package->duration_days ?? 30);
        if ($days <= 0) {
            $days = 30;
        }

        $latestActive = EmployerOrder::where('employer_id', $order->employer_id)
            ->where('status', 'approved')
            ->whereNotNull('expires_at')
            ->where('expires_at', '>', now())
            ->orderByDesc('expires_at')
            ->first();

        $startsAt = now();
        $baseEnd = ($latestActive && $latestActive->expires_at) ? $latestActive->expires_at->copy() : now();
        $expiresAt = $baseEnd->addDays($days);

        $order->status = 'approved';
        $order->approved_at = now();
        $order->starts_at = $startsAt;
        $order->expires_at = $expiresAt;
        $order->admin_note = 'Đã xác nhận thanh toán và kích hoạt gói';
        $order->save();

        \App\Events\RealtimeNotification::push(
            (int) $order->employer_id,
            'Đã kích hoạt gói dịch vụ',
            'Đơn hàng ' . $order->order_code . ' (' . ($order->package->name ?? 'VIP') . ') đã được duyệt. Hiệu lực đến ' . $expiresAt->format('d/m/Y') . '.',
            route('employer.billing'),
            'success'
        );

        try {
            if ($order->employer && !empty($order->employer->email)) {
                $pkgName = $order->package->name ?? 'Gói dịch vụ';
                $amt = number_format($order->amount, 0, ',', '.') . 'đ';
                $expStr = $expiresAt->format('d/m/Y');
                $body = "Xin chào {$order->employer->fullname},\n\n"
                    . "Đơn hàng {$order->order_code} ({$pkgName} - {$amt}) đã được Quản trị viên xác nhận thanh toán thành công.\n"
                    . "Quyền lợi gói dịch vụ của doanh nghiệp đã được kích hoạt và có hiệu lực đến ngày {$expStr}.\n\n"
                    . "Trân trọng,\nHệ thống Tuyển dụng & Việc làm.";

                Mail::raw($body, function ($message) use ($order, $pkgName) {
                    $message->to($order->employer->email)
                        ->subject("[Xác nhận thanh toán] Đã kích hoạt {$pkgName} ({$order->order_code})");
                });
            }
        } catch (\Throwable $e) {
            // Bỏ qua lỗi gửi mail khi mất mạng
        }

        return redirect()->route('admin.orders.index')
            ->with('toastr', ['success' => 'Đã duyệt đơn ' . $order->order_code . ' và kích hoạt gói ' . ($order->package->name ?? '') . ' đến ' . $expiresAt->format('d/m/Y') . '!']);
    }

    public function reject(Request $request, $id)
    {
        $order = EmployerOrder::find($id);
        if (!$order) {
            return redirect()->route('admin.orders.index')
                ->with('toastr', ['error' => 'Không tìm thấy đơn hàng.']);
        }

        $order->status = 'rejected';
        $order->admin_note = trim((string) $request->input('admin_note', 'Chưa nhận được giao dịch chuyển khoản hợp lệ.'));
        $order->save();

        \App\Events\RealtimeNotification::push(
            (int) $order->employer_id,
            'Đơn hàng bị từ chối',
            'Đơn hàng ' . $order->order_code . ': ' . $order->admin_note,
            route('employer.billing'),
            'warning'
        );

        return redirect()->route('admin.orders.index')
            ->with('toastr', ['warning' => 'Đã từ chối đơn hàng ' . $order->order_code . '.']);
    }
}
