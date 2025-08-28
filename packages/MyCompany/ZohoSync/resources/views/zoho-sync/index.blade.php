@extends('zoho-sync::layout')
@section('content')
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
            letter-spacing: 1px;
        }

        .btn-logout {
            color: white;
            text-decoration: none;
        }

        .card-sync {
            border: none;
            border-radius: 1rem;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .card-sync h3 {
            font-weight: 700;
            color: #333;
        }

        .btn-sync {
            font-weight: 600;
            padding: 12px;
            width: 100%;
        }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card card-sync p-4">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Đồng bộ dữ liệu từ Zoho</h3>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @elseif(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('zoho.sync') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="formName" class="form-label">Nhập tên form Zoho</label>
                                <input type="text" name="formName" id="formName" class="form-control"
                                    placeholder="VD: employee" required>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sync">
                                🔁 Đồng bộ ngay
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tự động ẩn thông báo sau 5 giây
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) alert.remove();
        }, 5000);
    </script>
@endsection
