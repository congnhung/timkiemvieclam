<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle()
    {
        try {
            $google_user = Socialite::driver('google')->user();

            $user = User::where('email', $google_user->getEmail())->first();

            if (!$user) {
                $new_user = User::create([
                    'fullname' => $google_user->getName() ?: 'Người dùng',
                    'email' => $google_user->getEmail(),
                    'role' => 'user',
                    'status' => 1,
                ]);

                Auth::login($new_user);
                session()->flash('toastr', ['success' => 'Chào mừng bạn đến với website tìm kiếm việc làm TopWork']);
                return redirect()->intended('account/profile');
            } else {
                // 1. Kiểm tra tài khoản bị khóa (áp dụng cho cả Ứng viên lẫn Nhà tuyển dụng)
                if ((int)$user->status === 2 || ($user->role !== 'employer' && (int)$user->status === 0)) {
                    session()->flash('error', 'Tài khoản của bạn đã bị Quản trị viên khóa. Vui lòng liên hệ bộ phận hỗ trợ TopWork để được giải quyết.');
                    session()->flash('toastr', ['error' => 'Tài khoản của bạn đã bị khóa!']);
                    return redirect()->route('account.login');
                }

                // 2. Kiểm tra tài khoản Nhà tuyển dụng chờ duyệt (status = 0)
                if ($user->role === 'employer' && (int)$user->status === 0) {
                    session()->flash('warning', 'Tài khoản Nhà tuyển dụng của bạn đang chờ Quản trị viên xem xét và phê duyệt trước khi có thể đăng nhập.');
                    session()->flash('toastr', ['warning' => 'Tài khoản đang chờ duyệt!']);
                    return redirect()->route('account.login');
                }

                // Cập nhật họ tên nếu chưa có
                if (empty($user->fullname) || $user->fullname === 'User') {
                    $user->fullname = $google_user->getName() ?: $user->fullname;
                    $user->save();
                }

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
            }
        } catch (\Throwable $th) {
            \Illuminate\Support\Facades\Log::error('Google Auth Error: ' . $th->getMessage());
            session()->flash('toastr', ['error' => 'Đăng nhập Google không thành công. Vui lòng thử lại!']);
            return redirect()->route('account.login');
        }
    }
}
