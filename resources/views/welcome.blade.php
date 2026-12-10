@extends('layouts.simopres')

@section('content')
<!-- Banner Utama Soft Pink & Cream -->
<div class="p-5 mb-4 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #FADADD 0%, #FAF3E0 100%); border: 1px solid #F3C6CC;">
    <div class="container-fluid py-2">
        <span class="badge bg-white text-dark px-3 py-2 rounded-pill mb-3 shadow-sm" style="color: #B85D6F !important;">
            ✨ Sistem Informasi Monitoring Poin & Prestasi
        </span>
        <h1 class="display-6 fw-bold" style="color: #B85D6F;">Selamat Datang di SIMOPRES</h1>
        <p class="col-md-8 fs-5" style="color: #4A3B3E;">
            Pantau akumulasi poin kegiatan, validasi sertifikat lomba, dan rekam jejak prestasi mahasiswa dalam satu tempat.
        </p>
        @guest
            <a href="{{ route('login') }}" class="btn btn-pink btn-lg mt-2 shadow-sm">Masuk ke Akun Saya</a>
        @endguest
    </div>
</div>

<!-- 2 Kartu Informasi (Panduan Poin & Prestasi) -->
<div class="row g-4">
    <div class="col-md-5">
        <div class="card card-simopres h-100">
            <div class="card-header card-header-cream py-3">
                📌 Panduan & Bobot Poin Kegiatan
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Tingkat</th>
                            <th>Poin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategoris as $item)
                        <tr>
                            <td>{{ $item->nama_kategori }}</td>
                            <td><span class="badge badge-soft-pink">{{ $item->tingkat }}</span></td>
                            <td class="fw-bold" style="color: #B85D6F;">+{{ $item->bobot_poin }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                Belum ada data kategori poin (akan diisi oleh Admin).
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card card-simopres h-100">
            <div class="card-header card-header-cream py-3">
                🏆 Daftar Prestasi Mahasiswa Tervalidasi
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Mahasiswa</th>
                            <th>Kegiatan / Prestasi</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prestasis as $p)
                        <tr>
                            <td>
                                <strong>{{ $p->user->name }}</strong><br>
                                <small class="text-muted">{{ $p->user->nim_nip }}</small>
                            </td>
                            <td>{{ $p->nama_kegiatan }} <span class="badge bg-light text-dark border">{{ $p->peran }}</span></td>
                            <td>{{ $p->tanggal_kegiatan }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                Belum ada prestasi mahasiswa yang dipublikasikan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection