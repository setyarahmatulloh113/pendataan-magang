<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            border-radius: 14px;
            box-shadow: 0 15px 30px rgba(0,0,0,.2);
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="card login-card">
        <div class="card-body p-4">
            <h4 class="text-center fw-bold mb-1">Login Peserta Magang</h4>
            <p class="text-center text-muted mb-4">
                Sistem Pendataan Magang Kominfo
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('user.login') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>

                <button class="btn btn-primary w-100">
                    Login
                </button>
            </form>

            <hr>

            <p class="text-center mb-0">
                Belum punya akun?
                <a href="{{ route('user.register.form') }}">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>
