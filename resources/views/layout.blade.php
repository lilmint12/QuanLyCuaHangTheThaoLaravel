<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sport Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand bg-success px-3 flex-wrap">
        <span class="navbar-brand text-white">Sport Store</span>

        <div class="navbar-nav me-auto flex-wrap">
            @if(auth()->user()->role === 'manager')
                @if(Route::has('manager.index'))
                    <a class="nav-link text-white" href="{{ route('manager.index') }}">Doanh thu</a>
                @endif
                @if(Route::has('users.index'))
                    <a class="nav-link text-white" href="{{ route('users.index') }}">Nhân viên</a>
                @endif
                @if(Route::has('categories.index'))
                    <a class="nav-link text-white" href="{{ route('categories.index') }}">Danh mục</a>
                @endif
            @else
                @if(Route::has('staff.index'))
                    <a class="nav-link text-white" href="{{ route('staff.index') }}">Trang chủ</a>
                @endif
            @endif

            @if(Route::has('products.index'))
                <a class="nav-link text-white" href="{{ route('products.index') }}">Sản phẩm</a>
            @endif
            @if(Route::has('stock.index'))
                <a class="nav-link text-white" href="{{ route('stock.index') }}">Tồn kho</a>
            @endif
            @if(Route::has('customers.index'))
                <a class="nav-link text-white" href="{{ route('customers.index') }}">Khách hàng</a>
            @endif
            @if(Route::has('orders.index'))
                <a class="nav-link text-white" href="{{ route('orders.index') }}">Hóa đơn</a>
            @endif
        </div>

        <span class="text-white me-2">Tên người dùng : {{ auth()->user()->name }}</span>

        <form id="logoutForm" method="POST" action="{{ route('logout') }}">
            @csrf
            <div class="bg-light rounded-3">
                <button id = "btn_logout" class="btn w-auto btn-outline-danger">
                    <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true" id="btnSpinner"></span>
                    <span id="btnText" >Đăng xuất</span>
                </button>
            </div>
        </form>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>
    <script>
            const logoutForm = document.getElementById('logoutForm');
            const btnLogout = document.getElementById('btn_logout');
            const btnSpinner = document.getElementById('btnSpinner');
            const btnText = document.getElementById('btnText');

            logoutForm?.addEventListener('submit', function () {
                btnLogout.disabled = true;
                btnSpinner?.classList.remove('d-none');
                if (btnText) {
                    btnText.textContent = 'Đang đăng xuất...';
                }
            });

            window.addEventListener('pageshow', function () {
                if (!btnLogout) return;
                btnLogout.disabled = false;
                btnSpinner?.classList.add('d-none');
                if (btnText) {
                    btnText.textContent = 'Đăng xuất';
                }
            });
    </script>
    @stack('scripts')
</body>
</html>