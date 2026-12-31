<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Models\User;
class UserController extends Controller
{
    //
    public function index()
    {
        return view('manager.users.index', ['users' => User::orderBy('id')->get()]);
    }

    public function create()
    {
        return view('manager.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:191',
            'password' => 'required|min:8',
            'role' => 'required|in:manager,staff',
            'is_active' => 'nullable|boolean',
        ]);

        $name = $request->input('name');
        $email = trim($request->input('email'));
        $email_lower=strtolower($email);

        // Kiểm tra email có khác toàn bộ email trong bảng users không
        $exists = DB::table('users')
            ->whereRaw('LOWER(email) = ?', [$email]) // để gọi hàm lower
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Email này đã tồn tại trong hệ thống.']);
        }

        $password = Hash::make($request->input('password'));
        $role = $request->input('role');
        if ($request->has('is_active')) {
            $isActive = (bool) $request->input('is_active');
        } else {
            $isActive = true;
        }
        DB::table('users')->insert([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role,
            'is_active' => $isActive,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('users.index')->with('success', 'Đã thêm nhân viên');
    }
    public function edit(User $user)
    {
        return view('manager.users.edit', ['user' => $user]);
    }

   public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:191',
            'password' => 'nullable|min:8',
            'role' => 'required|in:manager,staff',
            'is_active' => 'required|boolean',
        ]);

        $name = trim($request->input('name'));
        $email = trim($request->input('email'));
        $email_lower = strtolower($email);

        // Kiểm tra email có trùng với user khác không (không phân biệt hoa thường)
        $exists = DB::table('users')
            ->whereRaw('LOWER(email) = ?', [$email_lower]) // để gọi hàm lower
            ->where('id', '!=', $user->id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Email này đã tồn tại trong hệ thống.']);
        }

        $role = $request->input('role');
        $isActive = (bool) $request->input('is_active');

        if ($user->id === auth()->id()) {
            $role = $user->role;
            $isActive = (bool) $user->is_active;
        }

        $updateData = [
            'name' => $name,
            'email' => $email_lower,
            'role' => $role,
            'is_active' => $isActive,
            'updated_at' => now(),
        ];

        $password = $request->input('password');
        if (empty($password)) {
            // Không đổi mật khẩu nếu để trống
        } else {
            $updateData['password'] = Hash::make($password);
        }

        DB::table('users')
            ->where('id', $user->id)
            ->update($updateData);

        return redirect()->route('users.index')->with('success', 'Đã cập nhật nhân viên');
    }
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Không thể tự khóa tài khoản của mình');
        }
        if($user->is_active==false)
        {
            $user->update(['is_active' => true]);
            return back()->with('success', 'Đã kích hoạt tài khoản');
        }
        $user->update(['is_active' => false]);
        return back()->with('success', 'Đã khóa tài khoản');
    }
}
