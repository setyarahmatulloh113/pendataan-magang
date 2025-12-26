<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-dark text-white p-3 d-flex flex-column"
         style="width: 220px; min-height: 100vh;">

        <h4 class="mb-4">Admin Menu</h4>

        <ul class="nav flex-column nav-pills flex-grow-1">

            <li class="nav-item mb-1">
                <a href="{{ route('admin.pendataan.index') }}"
                   class="nav-link text-white {{ request()->routeIs('admin.pendataan.*') ? 'active bg-primary' : '' }}">
                    📊 Pendataan
                </a>
            </li>

            <li class="nav-item mb-1">
                <a href="{{ route('admin.berkas.index') }}"
                   class="nav-link text-white {{ request()->routeIs('admin.berkas.*') ? 'active bg-primary' : '' }}">
                    📁 Berkas
                </a>
            </li>

            <li class="nav-item mb-1">
                <a href="{{ route('admin.logbook.index') }}"
                   class="nav-link text-white {{ request()->routeIs('admin.logbook.*') ? 'active bg-primary' : '' }}">
                    📘 Logbook
                </a>
            </li>

        </ul>

      <form method="POST" action="{{ route('admin.logout') }}">
    @csrf
    <button type="submit" class="btn btn-danger w-100 mt-3">
        🚪 Logout
    </button>
</form>


    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        @yield('content')
    </div>
</div>

</body>
</html>
