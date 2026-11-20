<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckEmployerRole
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && in_array(Auth::user()->role, ['employer', 'admin'], true)) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => false,
                'message' => 'Chức năng này chỉ dành cho tài khoản Nhà tuyển dụng.',
            ], 403);
        }

        return redirect()->route('account.profile')->with('toastr', [
            'error' => 'Chức năng này chỉ dành cho tài khoản Nhà tuyển dụng!',
        ]);
    }
}
