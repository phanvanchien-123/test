<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách Form Zoho - Zoho Sync</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #dceefb, #ffffff);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        .header-bar {
            background: #007bff;
            color: white;
            padding: 1rem 2rem;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .logo-text {
            font-size: 1.4rem;
            font-weight: bold;
        }

        .btn-logout {
            color: white;
            text-decoration: none;
        }

        .card-list {
            border: none;
            border-radius: 1rem;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .card-list h3 {
            font-weight: 700;
            color: #333;
        }

        .table thead th {
            background-color: #f2f4f8;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom shadow-sm px-4 py-2 mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-warning" href="{{ route('zoho.view.form') }}">
                🔄 VDI Zoho Sync Tool
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#zohoNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="zohoNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="navbar-brand fw-bold text-warning">
                        <a class="navbar-brand fw-bold text-warning" href="{{ route('zoho.sections.index') }}">
                            📋 Danh sách Form & Bảng con map tên bảng
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="{{ route('logout') }}" class="nav-link text-danger">🚪 Đăng xuất</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
