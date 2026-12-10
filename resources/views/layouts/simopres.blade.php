<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMOPRES - Monitoring Poin Mahasiswa</title>
    <!-- Bootstrap 5 & Font Cantik -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-cream: #FFFDF7;
            --card-cream: #FAF3E0;
            --soft-pink: #FADADD;
            --rose-pink: #E88D9E;
            --dark-rose: #B85D6F;
            --text-dark: #4A3B3E;
        }
        body {
            background-color: var(--bg-cream);
            color: var(--text-dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .navbar-custom {
            background-color: var(--soft-pink);
            border-bottom: 2px solid #F3C6CC;
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--dark-rose) !important;
            font-size: 1.35rem;
        }
        .card-simopres {
            background-color: #FFFFFF;
            border: 1px solid #F5E6D3;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(232, 141, 158, 0.08);
        }
        .card-header-cream {
            background-color: var(--card-cream);
            border-bottom: 1px solid #F0E2C8;
            border-radius: 18px 18px 0 0 !important;
            font-weight: 700;
            color: var(--dark-rose);
        }
        .btn-pink {
            background-color: var(--rose-pink);
            color: white;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            padding: 8px 18px;
            transition: 0.2s;
        }
        .btn-pink:hover {
            background-color: var(--dark-rose);
            color: white;
        }
        .badge-soft-pink {
            background-color: var(--soft-pink);
            color: var(--dark-rose);
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- Navbar Atas -->
    <nav class="navbar navbar-expand-lg navbar-custom px-4 py-3 mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">🌸 SIMOPRES</a>
            <div class="d-flex gap-3 align-items-center">
                <a href="/" class="nav-link fw-semibold" style="color: #4A3B3E;">Beranda</a>
                
                @auth
                    <a href="/dashboard" class="nav-link fw-semibold" style="color: #B85D6F;">Dashboard Saya</a>
                    <span class="badge badge-soft-pink px-3 py-2 text-uppercase">{{ auth()->user()->role }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-danger rounded-3">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-pink">Login Akun</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Isi Halaman Utama -->
    <div class="container mb-5">
        @if(session('success'))
            <div class="alert border-0 rounded-4 mb-4" style="background-color: #E2F5EA; color: #2D6A4F;">
                ✨ {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>