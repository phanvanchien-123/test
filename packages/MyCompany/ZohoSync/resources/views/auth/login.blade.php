<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VDI | Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #0F2027, #203A43, #2C5364);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.3);
        }
        .login-card h3 {
            font-weight: bold;
            margin-bottom: 20px;
            color: #2C5364;
        }
        .form-control {
            border-radius: 12px;
        }
        .btn-login {
            border-radius: 12px;
            background: #2C5364;
            color: white;
            font-weight: 500;
        }
        .btn-login:hover {
            background: #203A43;
        }
        .vdi-logo {
            max-height: 50px;
            margin-bottom: 20px;
        }
        .footer-note {
            font-size: 13px;
            color: #999;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center">
            <h3>Đăng nhập hệ thống</h3>
        </div>

        @if(session('error'))
            <div class="alert alert-danger text-sm">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label">Tên đăng nhập</label>
                <input type="text" class="form-control" name="username" id="username" required placeholder="admin">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mật khẩu</label>
                <input type="password" class="form-control" name="password" id="password" required placeholder="********">
            </div>
            <button type="submit" class="btn btn-login w-100">Đăng nhập</button>
        </form>

    </div>

</body>
</html>
