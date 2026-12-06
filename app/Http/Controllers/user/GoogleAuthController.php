<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class GoogleAuthController extends Controller
{
    public function redirect(Request $request)
    {
        $intent = $request->input('intent', 'auto');
        if ($intent === 'employer') {
            session(['google_auth_intent' => 'employer']);
        } else {
            session()->forget('google_auth_intent');
        }

        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callbackGoogle()
    {
        try {
            $google_user = Socialite::driver('google')->user();
            $intent = session()->pull('google_auth_intent', 'auto');
            $googleEmail = $google_user->getEmail();
            $googleName = $google_user->getName() ?: '';

            $user = User::where('email', $googleEmail)->first();

            // 1. Nếu Gmail LẦN ĐẦU đăng nhập Google (chưa có tài khoản trên hệ thống)
            if (!$user) {
                if ($intent === 'employer') {
                    session([
                        'google_employer_draft' => [
                            'email' => $googleEmail,
                            'fullname' => $googleName,
                            'existing_user_id' => null,
                            'verified_at' => now()->timestamp,
                        ],
                    ]);
                    session()->flash('toastr', [
                        'success' => "Đã xác thực Gmail {$googleEmail} qua Google! Vui lòng hoàn thiện hồ sơ doanh nghiệp bên dưới.",
                    ]);
                    return redirect()->route('account.employer.registration');
                }

                // Chưa biết là Ứng viên hay Nhà tuyển dụng -> Hiện màn hình chọn vai trò
                session([
                    'google_pending_user' => [
                        'email' => $googleEmail,
                        'fullname' => $googleName ?: 'Người dùng',
                        'avatar' => $google_user->getAvatar(),
                        'verified_at' => now()->timestamp,
                    ],
                ]);
                return redirect()->route('google.chooseRole');
            }

            // 2. Đã có tài khoản -> Kiểm tra khóa tài khoản
            if ((int) $user->status === 2 || ($user->role !== 'employer' && (int) $user->status === 0)) {
                session()->flash('error', 'Tài khoản của bạn đã bị Quản trị viên khóa. Vui lòng liên hệ bộ phận hỗ trợ TopWork để được giải quyết.');
                session()->flash('toastr', ['error' => 'Tài khoản của bạn đã bị khóa!']);
                return redirect()->route('account.login');
            }

            // 3. Nếu là Nhà tuyển dụng chờ duyệt (status = 0)
            if ($user->role === 'employer' && (int) $user->status === 0) {
                session()->flash('warning', 'Tài khoản Nhà tuyển dụng của bạn đang chờ Quản trị viên xem xét và phê duyệt trước khi có thể đăng nhập.');
                session()->flash('toastr', ['warning' => 'Tài khoản đang chờ duyệt!']);
                return redirect()->route('account.login');
            }

            // 4. Nếu tài khoản hiện là Ứng viên nhưng bấm trực tiếp từ tab Đăng ký Nhà tuyển dụng bằng Google
            if ($intent === 'employer' && $user->role === 'user') {
                session([
                    'google_employer_draft' => [
                        'email' => $user->email,
                        'fullname' => $user->fullname ?: $googleName,
                        'existing_user_id' => $user->id,
                        'verified_at' => now()->timestamp,
                    ],
                ]);
                session()->flash('toastr', [
                    'info' => "Gmail {$user->email} đã xác thực qua Google! Vui lòng điền thông tin Doanh nghiệp để đăng ký vai trò Nhà tuyển dụng.",
                ]);
                return redirect()->route('account.employer.registration');
            }

            // Cập nhật họ tên nếu chưa có
            if (empty($user->fullname) || $user->fullname === 'User') {
                $user->fullname = $googleName ?: $user->fullname;
                $user->save();
            }

            // 5. Đăng nhập thành công theo đúng vai trò sẵn có (Admin / Nhà tuyển dụng / Ứng viên)
            Auth::login($user);
            if ($user->role === 'admin') {
                return redirect()->route('admin.home');
            } elseif ($user->role === 'employer') {
                session()->flash('toastr', ['success' => 'Chào mừng Quý doanh nghiệp trở lại Cổng Tuyển dụng TopWork!']);
                return redirect()->route('employer.dashboard');
            } else {
                session()->flash('toastr', ['success' => 'Chào mừng bạn đến với website tìm kiếm việc làm TopWork']);
                return redirect()->intended('account/profile');
            }
        } catch (\Throwable $th) {
            \Illuminate\Support\Facades\Log::error('Google Auth Error: ' . $th->getMessage());
            session()->flash('toastr', ['error' => 'Đăng nhập Google không thành công. Vui lòng thử lại!']);
            return redirect()->route('account.login');
        }
    }

    /**
     * Màn hình chọn vai trò (Ứng viên hay Nhà tuyển dụng) cho tài khoản đăng nhập Google lần đầu
     */
    public function chooseRole()
    {
        $pending = session('google_pending_user');
        if (!is_array($pending) || empty($pending['email'])) {
            return redirect()->route('account.login');
        }

        return view('front.account.google-choose-role', compact('pending'));
    }

    /**
     * Xử lý lựa chọn vai trò sau khi đăng nhập Google lần đầu
     */
    public function submitRole(Request $request)
    {
        $pending = session('google_pending_user');
        if (!is_array($pending) || empty($pending['email'])) {
            return redirect()->route('account.login')->with('toastr', [
                'warning' => 'Phiên đăng nhập Google đã hết hạn, vui lòng đăng nhập lại.',
            ]);
        }

        $request->validate([
            'role' => 'required|in:user,employer',
        ]);

        $role = $request->input('role');
        session()->forget('google_pending_user');

        if ($role === 'employer') {
            session([
                'google_employer_draft' => [
                    'email' => $pending['email'],
                    'fullname' => $pending['fullname'] ?? '',
                    'existing_user_id' => null,
                    'verified_at' => now()->timestamp,
                ],
            ]);
            session()->flash('toastr', [
                'success' => "Đã chọn vai trò Nhà tuyển dụng với Gmail {$pending['email']}. Vui lòng điền thông tin doanh nghiệp để hoàn tất!",
            ]);
            return redirect()->route('account.employer.registration');
        }

        // Vai trò Ứng viên -> Tạo tài khoản kích hoạt ngay và đăng nhập luôn
        $existing = User::where('email', $pending['email'])->first();
        if (!$existing) {
            $existing = User::create([
                'fullname' => $pending['fullname'] ?: 'Người dùng',
                'email' => $pending['email'],
                'password' => Hash::make(Str::random(24)),
                'role' => 'user',
                'status' => 1,
            ]);
        }

        Auth::login($existing);
        session()->flash('toastr', ['success' => 'Chào mừng bạn đến với website tìm kiếm việc làm TopWork!']);
        return redirect()->intended('account/profile');
    }
}
