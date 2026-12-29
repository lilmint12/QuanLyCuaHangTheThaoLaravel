<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    public function attemp(Request $request)
    {
        $logInfo = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        if(Auth::attempt($logInfo))// auth kiem tra thong tin co ton tai trong usser ko
        {
            $request->session()->regenerate();// lam moi session phien dang nhap o tren server tranh bi tan cong
            $role =Auth::user()->role;

        }
    }
}
