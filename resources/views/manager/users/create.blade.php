@extends('layout')

@section('content')
    <h3 class="mb-3">Thêm nhân viên</h3>
    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Họ tên</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="form-control"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Mật khẩu</label>
            <input
                type="password"
                name="password"
                class="form-control"
                autocomplete="new-password"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Vai trò</label>
            <select name="role" class="form-select">
                <option value="staff" @selected(old('role', 'staff') === 'staff')>staff</option>
                <option value="manager" @selected(old('role') === 'manager')>manager</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="is_active" class="form-select">
                <option value="1" @selected((int) old('is_active', 1) === 1)>Hoạt động</option>
                <option value="0" @selected((int) old('is_active', 1) === 0)>Khóa</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Lưu nhân viên</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary ms-1">Quay lại</a>
    </form>
@endsection