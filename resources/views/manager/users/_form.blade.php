<div class="mb-2">
    <label class="form-label">Họ tên</label>
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control" required>
</div>

<div class="mb-2">
    <label class="form-label">Email</label>
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control" required>
</div>

<div class="mb-2">
    <label class="form-label">Mật khẩu (khi sửa, để trống nếu không đổi)</label>
    <input type="password" name="password" class="form-control">
</div>

<div class="mb-2">
    <label class="form-label">Vai trò</label>
    <select name="role" class="form-select">
        <option value="staff" @selected(old('role', $user->role ?? 'staff') == 'staff')>staff</option>
        <option value="manager" @selected(old('role', $user->role ?? 'staff') == 'manager')>manager</option>
    </select>
</div>

@isset($user)
    <div class="mb-2">
        <label class="form-label">Trạng thái</label>
        <select name="is_active" class="form-select">
            <option value="1" @selected(old('is_active', (int) $user->is_active) == '1')>Hoạt động</option>
            <option value="0" @selected(old('is_active', (int) $user->is_active) == '0')>Khóa</option>
        </select>
    </div>
@endisset