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

    public function attemp(Request $request)
    {
        $logInfo = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        if(Auth::attempt($logInfo) && Auth::user()->is_active==true)// auth kiem tra thong tin co ton tai trong usser ko
        {
            $request->session()->regenerate();// lam moi session phien dang nhap o tren server tranh bi tan cong
            $role =Auth::user()->role;
            if($role== 'manager')
                return redirect()->route('manager');
            if($role=='staff')
                return redirect()->route('staff');
        }
        return back()->withErrors([
            'email' => 'Sai thông tin (email, mật khẩu) hoặc bạn là không còn là nhân viên nữa !',
        ])->onlyInput('email');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
