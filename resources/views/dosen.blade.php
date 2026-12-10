@extends('layouts.simopres')

@section('content')
<!-- Header Dosen Wali -->
<div class="card card-simopres p-4 mb-4" style="background: linear-gradient(135deg, #FADADD 0%, #FAF3E0 100%);">
    <h4 class="fw-bold mb-1" style="color: #B85D6F;">Dashboard Perwalian Akademik 🎓</h4>
    <p class="mb-0 text-muted small">Selamat datang, <strong>{{ auth()->user()->name }}</strong> (NIP: {{ auth()->user()->nim_nip }})</p>
</div>

<div class="row g-4">
    <!-- Daftar Mahasiswa Bimbingan & Progres Poin -->
    <div class="col-md-7">
        <div class="card card-simopres h-100">
            <div class="card-header card-header-cream py-3">
                👩‍🎓 Daftar Mahasiswa Perwalian & Akumulasi Poin
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle small">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Angkatan</th>
                                <th>Total Poin</th>
                                <th>Status Target (100)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mahasiswas as $mhs)
                            @php
                                $poin = $mhs->pengajuanKegiatans->where('status', 'disetujui')->sum(fn($p) => $p->kategori->bobot_poin);
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $mhs->name }}</strong><br>
                                    <span class="text-muted">NIM: {{ $mhs->nim_nip }}</span>
                                </td>
                                <td>{{ $mhs->angkatan }}</td>
                                <td class="fw-bold fs-6" style="color: #B85D6F;">{{ $poin }} Poin</td>
                                <td>
                                    @if($poin >= 100)
                                        <span class="badge bg-success">Memenuhi Syarat</span>
                                    @else
                                        <span class="badge badge-soft-pink">Kurang {{ 100 - $poin }} Poin</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada mahasiswa bimbingan yang terhubung.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Form & Riwayat Catatan Evaluasi Perwalian -->
    <div class="col-md-5">
        <div class="card card-simopres mb-4">
            <div class="card-header card-header-cream py-3">
                ✍️ Berikan Catatan Evaluasi Mahasiswa
            </div>
            <div class="card-body">
                <form action="{{ route('dosen.catatan.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Pilih Mahasiswa Bimbingan</label>
                        <select name="mahasiswa_id" class="form-select rounded-3" required>
                            <option value="">-- Pilih Mahasiswa --</option>
                            @foreach($mahasiswas as $mhs)
                                <option value="{{ $mhs->id }}">{{ $mhs->name }} ({{ $mhs->nim_nip }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Catatan / Arahan Perwalian</label>
                        <textarea name="isi_catatan" rows="3" class="form-control rounded-3" placeholder="Contoh: Poin sudah baik, silakan ikuti 1 kompetisi nasional lagi semester ini..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-pink w-100">Kirim Catatan Evaluasi</button>
                </form>
            </div>
        </div>

        <div class="card card-simopres">
            <div class="card-header card-header-cream py-3">
                🗂️ Riwayat Catatan Terkirim
            </div>
            <div class="card-body small">
                @forelse($catatans as $cat)
                    <div class="p-3 mb-2 rounded-3" style="background-color: #FAF3E0;">
                        <div class="d-flex justify-content-between">
                            <strong style="color: #B85D6F;">Untuk: {{ $cat->mahasiswa->name }}</strong>
                            <span class="text-muted">{{ $cat->created_at->format('d M Y') }}</span>
                        </div>
                        <p class="mb-0 mt-1">{{ $cat->isi_catatan }}</p>
                    </div>
                @empty
                    <p class="text-muted text-center mb-0">Belum ada catatan perwalian.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection