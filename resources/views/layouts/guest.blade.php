<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - SIMOPRES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background: linear-gradient(135deg, #FADADD 0%, #FAF3E0 100%); min-height: 100vh;" class="d-flex align-items-center justify-content-center p-3">
    <div class="w-100" style="max-width: 420px;">
        <div class="text-center mb-3">
            <a href="/" class="text-decoration-none">
                <h3 class="fw-bold mb-0" style="color: #B85D6F;">🌸 SIMOPRES</h3>
                <small class="text-muted">Sistem Monitoring Poin Prestasi Mahasiswa</small>
            </a>
        </div>
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            {{ $slot }}
        </div>
    </div>
</body>
</html>