<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
        }

        .login-card {
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,.1);
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="card login-card">
        <div class="card-body p-4">
            <h4 class="text-center fw-bold mb-3">Login Admin</h4>
            <p class="text-center text-muted mb-4">
                Sistem Pendataan Magang
            </p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">Login</button>
            </form>

            <hr>

            <p class="text-center mb-0">
                Belum punya akun?
                <a href="{{ route('admin.register') }}">Daftar Admin</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>
