@extends('layout')

@section('content')
    <h3 class="mb-3">Sửa nhân viên</h3>
    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Họ tên</label>
            <input
                type="text"
                name="name"
                value="{{ $user->name}}"
                class="form-control"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input
                type="email"
                name="email"
                value="{{ $user->email }}"
                class="form-control"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Mật khẩu (khi sửa, để trống nếu không đổi)</label>
            <input
                type="password"
                name="password"
                class="form-control"
            >
        </div>
        <div class="mb-3">
            <label class="form-label">Vai trò</label>
            <select name="role" class="form-select">
                <option value="staff" @selected( $user->role === 'staff')>staff</option>
                <option value="manager" @selected( $user->role === 'manager')>manager</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            @if($user->id != auth()->id())    
                <select name="is_active" class="form-select">
                    <option value="1" class="text-success" @selected((int) $user->is_active === 1)>Hoạt động</option>
                    <option value="0" class="text-danger" @selected((int) $user->is_active === 0)>Khóa</option>
                </select>
            @else
                <input type="text" class="d-none" name="is_active" value="1">
                <select name="is_active" class="form-select" disabled>
                    <option value="1" class="text-success" @selected((int) $user->is_active === 1)>Hoạt động</option>
                    <option value="0" class="text-danger" @selected((int) $user->is_active === 0)>Khóa</option>
                </select>
            @endif
        </div>
        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary ms-1">Quay lại</a>
    </form>
@endsection