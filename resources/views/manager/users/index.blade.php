@extends('layout')
@section('content')
    <h3 class="mb-3">Nhân viên</h3>
    <a href="{{ route('users.create') }}" class="btn btn-success mb-3">Thêm nhân viên</a>
    <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <tr>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th></th>
            </tr>
            @forelse($users as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->role }}</td>
                    <td>{{ $u->is_active ? 'Hoạt động' : 'Đã khóa' }}</td>
                    <td><a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                        @if($u->id !== auth()->id() && $u->is_active)
                            <form method="POST" action="{{ route('users.destroy', $u) }}" class="d-inline"
                                onsubmit="return confirm('Khóa?')">@csrf @method('DELETE')<button
                        class="btn btn-sm btn-outline-danger">Khóa</button></form>@endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Chưa có dữ liệu</td>
                </tr>
            @endforelse
        </table>
    </div>
@endsection