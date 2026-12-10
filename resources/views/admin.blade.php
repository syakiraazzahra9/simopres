@extends('layouts.simopres')

@section('content')
<!-- Banner Header Admin -->
<div class="card card-simopres p-4 mb-4" style="background: linear-gradient(135deg, #FADADD 0%, #FAF3E0 100%);">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1" style="color: #B85D6F;">Panel Kendali Admin Prodi 🌸</h4>
            <p class="mb-0 text-muted small">Validasi sertifikat mahasiswa, kelola kategori bobot poin, dan atur informasi prodi.</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-white text-dark px-3 py-2 border">Pending: {{ $pengajuans->where('status', 'pending')->count() }}</span>
            <span class="badge bg-white text-dark px-3 py-2 border">Kategori: {{ $kategoris->count() }}</span>
        </div>
    </div>
</div>

<!-- 1. Tabel Validasi Pengajuan Sertifikat Mahasiswa -->
<div class="card card-simopres mb-4">
    <div class="card-header card-header-cream py-3">
        ✅ Daftar Pengajuan Sertifikat & Klaim Poin Mahasiswa
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle small">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Kegiatan & Kategori</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Aksi Validasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuans as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->user->name }}</strong><br>
                            <span class="text-muted">NIM: {{ $item->user->nim_nip }}</span>
                        </td>
                        <td>
                            <strong>{{ $item->nama_kegiatan }}</strong> ({{ $item->peran }})<br>
                            <span class="badge badge-soft-pink">{{ $item->kategori->nama_kategori }} (+{{ $item->kategori->bobot_poin }} Poin)</span>
                        </td>
                        <td>
                            <a href="{{ asset('storage/' . $item->bukti_file) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-3">
                                📄 Lihat File
                            </a>
                        </td>
                        <td>
                            @if($item->status == 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($item->status == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                                <div class="text-danger mt-1">{{ $item->catatan_admin }}</div>
                            @else
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @endif
                        </td>
                        <td>
                            @if($item->status == 'pending')
                            <div class="d-flex gap-1 flex-wrap">
                                <!-- Tombol Setujui -->
                                <form action="{{ route('admin.validasi', $item->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="submit" class="btn btn-sm btn-success rounded-3">Setujui</button>
                                </form>
                                <!-- Form Tolak dengan Alasan -->
                                <form action="{{ route('admin.validasi', $item->id) }}" method="POST" class="d-flex gap-1">
                                    @csrf
                                    <input type="hidden" name="status" value="ditolak">
                                    <input type="text" name="catatan_admin" class="form-control form-control-sm rounded-3" placeholder="Alasan tolak..." required style="width: 130px;">
                                    <button type="submit" class="btn btn-sm btn-danger rounded-3">Tolak</button>
                                </form>
                            </div>
                            @else
                                <span class="text-muted fst-italic">Selesai divalidasi</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada pengajuan sertifikat masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 2. Kelola Kategori Kegiatan & Bobot Poin (CRUD) -->
<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-simopres h-100">
            <div class="card-header card-header-cream py-3">
                ➕ Tambah Kategori Poin Baru
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Kategori Kegiatan</label>
                        <input type="text" name="nama_kategori" class="form-control rounded-3" placeholder="Contoh: Juara 2 Lomba Nasional" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Tingkat</label>
                        <select name="tingkat" class="form-select rounded-3" required>
                            <option value="Lokal">Lokal / Kampus</option>
                            <option value="Regional">Regional / Provinsi</option>
                            <option value="Nasional">Nasional</option>
                            <option value="Internasional">Internasional</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Bobot Poin</label>
                        <input type="number" name="bobot_poin" class="form-control rounded-3" min="1" max="100" placeholder="Contoh: 35" required>
                    </div>
                    <button type="submit" class="btn btn-pink w-100">Simpan Kategori</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-simopres h-100">
            <div class="card-header card-header-cream py-3">
                📌 Daftar Kategori & Bobot Poin Aktif
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle small">
                        <thead>
                            <tr>
                                <th>Nama Kategori</th>
                                <th>Tingkat</th>
                                <th>Bobot Poin</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategoris as $kat)
                            <tr>
                                <td class="fw-semibold">{{ $kat->nama_kategori }}</td>
                                <td><span class="badge badge-soft-pink">{{ $kat->tingkat }}</span></td>
                                <td class="fw-bold" style="color: #B85D6F;">+{{ $kat->bobot_poin }}</td>
                                <td>
                                    <form action="{{ route('admin.kategori.destroy', $kat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection