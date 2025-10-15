<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Barang App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    @stack('styles')
</head>
<body>
    <!-- 🔹 Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand" href="/">BarangApp</a>

            <!-- Tombol toggle untuk mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Isi Navbar -->
            <div class="collapse navbar-collapse" id="navbarNav">
                @auth
                    <!-- 🔸 Link Navigasi Utama -->
                    <ul class="navbar-nav me-auto">
                        {{-- 🔹 Hapus bagian Dashboard --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('category*') ? 'active' : '' }}" href="{{ route('category.index') }}">
                                <i class="bi bi-tags"></i> Categories
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('products*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                                <i class="bi bi-box"></i> Products
                            </a>
                        </li>
                    </ul>

                    <!-- 🔸 Menu User (Profile & Logout) -->
                    <div class="dropdown ms-auto">
                        <a class="nav-link dropdown-toggle text-white d-flex align-items-center" href="#"
                           id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile') }}">Profile</a></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0 logout-form">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <!-- 🔸 Tombol Login/Register (jika belum login) -->
                    <div class="ms-auto">
                        <a href="{{ route('login.form') }}" class="btn btn-outline-light btn-sm">Login</a>
                        <a href="{{ route('register.form') }}" class="btn btn-light btn-sm">Register</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- 🔹 Konten Halaman -->
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success" id="success-alert">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/alert.js') }}"></script>
    @stack('scripts')
</body>
</html>
