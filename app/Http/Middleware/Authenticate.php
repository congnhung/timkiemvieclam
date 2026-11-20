<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        return $request->expectsJson() ? null : route('account.login');
    }

    /**
     * Handle an incoming request.
     * Tự động đăng xuất và chặn ngay lập tức nếu tài khoản đang đăng nhập bị Admin khóa (status = 2)
     */
    public function handle($request, Closure $next, ...$guards)
    {
        $this->authenticate($request, $guards);

        $user = $request->user();
        if ($user && ((int)$user->status === 2 || ($user->role !== 'employer' && (int)$user->status === 0))) {
            Auth::logout();
            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tài khoản của bạn đã bị Quản trị viên khóa.',
                ], 403);
            }

            session()->flash('error', 'Tài khoản của bạn đã bị Quản trị viên khóa. Vui lòng liên hệ bộ phận hỗ trợ.');
            session()->flash('toastr', ['error' => 'Tài khoản của bạn đã bị khóa!']);
            return redirect()->route('account.login');
        }

        return $next($request);
    }
}
