<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard User - Sistem Magang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(90deg, #007bff, #0056b3);
        }
        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .card {
            border-radius: 15px;
        }
        .btn-custom {
            border-radius: 10px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">💼 Magang Kominfo</a>
            <div class="d-flex">
                <form method="POST" action="{{ route('user.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">
        <div class="card shadow-lg p-4">
            <h2 class="text-center mb-3">Selamat Datang di Dashboard Magang</h2>
            <p class="text-center fs-5">
                Halo, <strong>{{ Auth::user()->name }}</strong> 👋<br>
                Selamat datang di sistem magang Dinas Kominfo Pemkab Mojokerto.
            </p>
            <hr>

            <div class="text-center mt-4">
                <p class="mb-3">Pilih menu yang ingin kamu akses:</p>

                <!-- Upload Berkas -->
                <a href="{{ route('user.berkas.index') }}" 
                   class="btn btn-success btn-custom me-2">
                    📎 Upload Berkas Magang
                </a>

                <!-- Logbook Harian -->
                <a href="{{ route('user.logbook.index') }}" 
                   class="btn btn-primary btn-custom">
                    📘 Logbook Harian
                </a>
            </div>
        </div>
    </div>

    <footer class="text-center text-muted mt-5 mb-3">
        <small>© {{ date('Y') }} Dinas Kominfo Kabupaten Mojokerto</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
