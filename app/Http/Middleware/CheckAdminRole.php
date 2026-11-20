<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdminRole
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => false,
                'message' => 'Bạn không có quyền truy cập khu vực Quản trị viên.',
            ], 403);
        }

        return redirect()->route('home')->with('toastr', [
            'error' => 'Bạn không có quyền truy cập khu vực Quản trị viên!',
        ]);
    }
}
