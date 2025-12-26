<!-- resources/views/admin/dashboard.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="mb-4">Dashboard Admin</h1>
    <div class="alert alert-success">
        Selamat datang, {{ Auth::guard('admin')->user()->name }}!
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="card-title">Kelola Pendataan</h4>
                    <p class="card-text">Lihat dan kelola data magang.</p>
                    <a href="{{ url('/pendataan') }}" class="btn btn-primary">Masuk</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="card-title">Kelola Berkas</h4>
                    <p class="card-text">Lihat berkas yang diunggah oleh peserta magang.</p>
                    <a href="{{ url('/berkas') }}" class="btn btn-primary">Masuk</a>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ url('/admin/logout') }}" method="POST" class="mt-4">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
</div>

</body>
</html>
