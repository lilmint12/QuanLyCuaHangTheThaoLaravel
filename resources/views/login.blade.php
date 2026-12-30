<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width:400px">
        <h3>Sport Store</h3>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            <div class="mb-2">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', '') }}" class="form-control" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success w-100" id="btnSubmit">
                <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true" id="btnSpinner"></span>
                <span id="btnText">Đăng nhập</span>
            </button>
        </form>
    </div>

    <script>
        const loginForm = document.getElementById('loginForm');
        const btn = document.getElementById('btnSubmit');
        const spinner = document.getElementById('btnSpinner');
        const text = document.getElementById('btnText');

        loginForm.addEventListener('submit', function () {
            btn.disabled = true;
            spinner.classList.remove('d-none');
            text.textContent = 'Đang xử lý...';
        });

        window.addEventListener('pageshow', function () {
            btn.disabled = false;
            spinner.classList.add('d-none');
            text.textContent = 'Đăng nhập';
        });
    </script>
</body>
</html>