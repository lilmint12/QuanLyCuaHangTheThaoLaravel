<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    //
    public function showLogin() { 
        return view('login'); 
    }
   public function login(Request $request)
    {
        $logInfo = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($logInfo)) {

            if (!Auth::user()->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Tài khoản đã bị vô hiệu hóa!',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            $role = Auth::user()->role;

            if ($role == 'manager')
                return redirect()->route('manager.index');

            if ($role == 'staff')
                return redirect()->route('staff.index');

            Auth::logout();
        }

        return back()->withErrors([
            'email' => 'Sai email hoặc mật khẩu!',
        ])->onlyInput('email');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();// xoa session cu 
        $request->session()->regenerateToken();// tra mot session moi
        return redirect()->route('login')->withErrors(['email' => 'Bạn đã đăng xuất. Vui lòng đăng nhập lại.']);
    }
}
