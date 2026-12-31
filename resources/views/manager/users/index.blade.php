@extends('layout')

@section('content')
    <h3 class="mb-3">Nhân viên</h3>
    <a href="{{ route('users.create') }}" class="btn btn-success mb-3">Thêm nhân viên</a>
    <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead class="table-light">
                <tr>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        @if ( $u->role =='manager')
                            <td>Quản lý</td>
                        @else
                            <td>Nhân viên</td>
                        @endif
                        <td>{{ $u->is_active ? 'Hoạt động' : 'Đã khóa' }}</td>
                        <td class="text-end text-nowrap">
                            <form method="POST" action="{{ route('users.destroy', $u) }}">
                                @csrf
                                @method('DELETE')

                                <a href="{{ route('users.edit', $u) }}"
                                class="btn btn-sm btn-outline-primary">
                                    Sửa
                                </a>

                                @if($u->id === auth()->id())
                                    <span class="badge bg-success-subtle text-success ms-1">
                                        Bạn
                                    </span>
                                @else
                                    @if($u->is_active)
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger js-lock-user-btn"
                                                data-user-name="{{ $u->name }}">
                                            Khóa
                                        </button>
                                    @else
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-warning">
                                            Mở khóa
                                        </button>
                                    @endif
                                @endif
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Chưa có dữ liệu</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
<script>
        const buttons = document.querySelectorAll('.js-lock-user-btn');

        for (let i = 0; i < buttons.length; i++) {
            const btn = buttons[i];
            btn.addEventListener('click', (event) => {
                const form = btn.closest('form');
                if (!form) {
                    return;
                }

                const userName = btn.dataset.userName;
                const ok = confirm(`Bạn có chắc muốn khóa tài khoản "${userName}" không?`);
                if (!ok) {
                    event.preventDefault();
                    return;
                }

                event.preventDefault();
                btn.disabled = true;
                form.requestSubmit();
            });
        }
</script>
@endpush
