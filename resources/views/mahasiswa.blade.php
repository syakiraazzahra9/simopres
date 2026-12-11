@extends('layouts.simopres')

@section('content')
<!-- Header Profil & Kartu Total Poin -->
<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="card card-simopres h-100 p-4" style="background: linear-gradient(135deg, #FADADD 0%, #FAF3E0 100%);">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <h4 class="fw-bold mb-1" style="color: #B85D6F;">Halo, {{ auth()->user()->name }}! 👋</h4>
                    <p class="mb-2 text-muted">NIM: <strong>{{ auth()->user()->nim_nip }}</strong> | Angkatan: <strong>{{ auth()->user()->angkatan }}</strong></p>
                    <p class="small mb-0">Dosen Wali: <strong>{{ auth()->user()->dosenWali->name ?? 'Belum ditentukan' }}</strong></p>
                </div>
                <button onclick="window.print()" class="btn btn-sm btn-outline-dark rounded-3 bg-white">
                    🖨️ Cetak Rekap Poin
                </button>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-simopres h-100 p-4 text-center justify-content-center">
            <span class="text-muted small fw-semibold text-uppercase">Total Poin Tervalidasi</span>
            <h1 class="display-4 fw-bold my-1" style="color: #B85D6F;">{{ $totalPoin }}</h1>
            @php $persen = min(100, ($totalPoin / 100) * 100); @endphp
            <div class="progress my-2" style="height: 8px; background-color: #FAF3E0;">
                <div class="progress-bar" role="progressbar" style="--w: {{ $persen }}%; width: var(--w); background-color: #B85D6F;"></div>
            </div>
            <span class="badge badge-soft-pink mx-auto px-3 py-1">Target Minimal: 100 Poin ({{ round($persen) }}%)</span>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Form Ajukan Sertifikat / Kegiatan Baru -->
    <div class="col-md-5">
        <div class="card card-simopres">
            <div class="card-header card-header-cream py-3">
                ➕ Ajukan Klaim Poin Kegiatan
            </div>
            <div class="card-body">
                <form action="{{ route('mahasiswa.ajukan') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Kategori Kegiatan</label>
                        <select name="kategori_kegiatan_id" class="form-select rounded-3" required>
                            <option value="">-- Pilih Kategori & Bobot Poin --</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }} ({{ $kat->tingkat }} • +{{ $kat->bobot_poin }} Poin)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Kegiatan / Lomba</label>
                        <input type="text" name="nama_kegiatan" class="form-control rounded-3" placeholder="Contoh: Gemastik XVII Divisi UX Design" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Peran</label>
                            <input type="text" name="peran" class="form-control rounded-3" placeholder="Juara 1 / Panitia" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Tanggal Kegiatan</label>
                            <input type="date" name="tanggal_kegiatan" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Upload Bukti Sertifikat (PDF/JPG/PNG)</label>
                        <input type="file" name="bukti_file" class="form-control rounded-3" accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>
                    <button type="submit" class="btn btn-pink w-100">Kirim Pengajuan Poin</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Riwayat Pengajuan + Catatan Dosen Wali -->
    <div class="col-md-7">
        <div class="card card-simopres mb-4">
            <div class="card-header card-header-cream py-3">
                📋 Riwayat Pengajuan Poin Saya
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle small">
                        <thead>
                            <tr>
                                <th>Kegiatan</th>
                                <th>Poin</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengajuans as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->nama_kegiatan }}</strong><br>
                                    <span class="text-muted">{{ $item->kategori->nama_kategori }} ({{ $item->peran }})</span>
                                </td>
                                <td class="fw-bold" style="color: #B85D6F;">+{{ $item->kategori->bobot_poin }}</td>
                                <td>
                                    @if($item->status == 'disetujui')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($item->status == 'ditolak')
                                        <span class="badge bg-danger">Ditolak</span>
                                        <div class="text-danger mt-1">{{ $item->catatan_admin }}</div>
                                    @else
                                        <span class="badge bg-warning text-dark">Menunggu Validasi</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Belum ada pengajuan kegiatan. Yuk ajukan sertifikat pertamamu!</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kartu Catatan Evaluasi dari Dosen Wali -->
        <div class="card card-simopres">
            <div class="card-header card-header-cream py-3">
                💬 Catatan & Arahan Dosen Wali
            </div>
            <div class="card-body small">
                @forelse($catatans as $cat)
                    <div class="p-3 mb-2 rounded-3" style="background-color: #FAF3E0; border-left: 4px solid #B85D6F;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong style="color: #B85D6F;">{{ $cat->dosen->name ?? 'Dosen Wali' }}</strong>
                            <span class="text-muted">{{ $cat->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <p class="mb-0 text-dark">{{ $cat->isi_catatan }}</p>
                    </div>
                @empty
                    <p class="text-muted text-center py-3 mb-0">Belum ada catatan evaluasi dari Dosen Wali.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection