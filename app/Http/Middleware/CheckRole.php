<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Bước 1: Phòng trường hợp quên gắn middleware 'auth' trước 'role'
        if ($user === null) {
            
            return redirect()->route('login');
        }

        // Bước 2: Kiểm tra tài khoản còn hoạt động hay đã bị khóa
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Tài khoản của bạn đã bị khóa.']);
        }
        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Bạn không có quyền truy cập chức năng này.');
        }
        return $next($request);
    }
}