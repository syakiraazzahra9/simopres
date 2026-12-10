<?php

use App\Http\Controllers\ProfileController;
use App\Models\CatatanWali;
use App\Models\KategoriKegiatan;
use App\Models\PengajuanKegiatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 1. Halaman Depan (Guest)
Route::get('/', function () {
    $kategoris = KategoriKegiatan::all();
    $prestasis = PengajuanKegiatan::with('user')->where('status', 'disetujui')->latest()->get();
    return view('welcome', compact('kategoris', 'prestasis'));
});

// 2. Pengarah Dashboard Otomatis Sesuai Role Login
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        $pengajuans = PengajuanKegiatan::with(['user', 'kategori'])->latest()->get();
        $kategoris = KategoriKegiatan::all();
        return view('admin', compact('pengajuans', 'kategoris'));
    }

    if ($user->role === 'dosen') {
        $mahasiswas = User::with('pengajuanKegiatans.kategori')
            ->where('role', 'mahasiswa')
            ->where('dosen_wali_id', $user->id)
            ->get();
        $catatans = CatatanWali::with('mahasiswa')
            ->where('dosen_id', $user->id)
            ->latest()
            ->get();
        return view('dosen', compact('mahasiswas', 'catatans'));
    }

    // Default: Role Mahasiswa
    $kategoris = KategoriKegiatan::all();
    $pengajuans = PengajuanKegiatan::with('kategori')->where('user_id', $user->id)->latest()->get();
    $totalPoin = $pengajuans->where('status', 'disetujui')->sum(fn($p) => $p->kategori->bobot_poin);
    return view('mahasiswa', compact('kategoris', 'pengajuans', 'totalPoin'));
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Rute Fitur Mahasiswa
Route::post('/mahasiswa/ajukan', function (Request $request) {
    $request->validate([
        'kategori_kegiatan_id' => 'required|exists:kategori_kegiatans,id',
        'nama_kegiatan' => 'required|string|max:255',
        'peran' => 'required|string|max:100',
        'tanggal_kegiatan' => 'required|date',
        'bukti_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    $path = $request->file('bukti_file')->store('sertifikat', 'public');

    PengajuanKegiatan::create([
        'user_id' => auth()->id(),
        'kategori_kegiatan_id' => $request->kategori_kegiatan_id,
        'nama_kegiatan' => $request->nama_kegiatan,
        'peran' => $request->peran,
        'tanggal_kegiatan' => $request->tanggal_kegiatan,
        'bukti_file' => $path,
        'status' => 'pending',
    ]);

    return back()->with('success', 'Pengajuan kegiatan berhasil dikirim dan menunggu validasi Admin!');
})->middleware('auth')->name('mahasiswa.ajukan');

// 4. Rute Fitur Admin (Validasi & Kelola Kategori)
Route::middleware('auth')->group(function () {
    Route::post('/admin/validasi/{id}', function (Request $request, $id) {
        $pengajuan = PengajuanKegiatan::findOrFail($id);
        $pengajuan->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);
        return back()->with('success', 'Status pengajuan mahasiswa berhasil diperbarui!');
    })->name('admin.validasi');

    Route::post('/admin/kategori', function (Request $request) {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'tingkat' => 'required|string',
            'bobot_poin' => 'required|integer|min:1',
        ]);
        KategoriKegiatan::create($request->only('nama_kategori', 'tingkat', 'bobot_poin'));
        return back()->with('success', 'Kategori poin baru berhasil ditambahkan!');
    })->name('admin.kategori.store');

    Route::delete('/admin/kategori/{id}', function ($id) {
        KategoriKegiatan::findOrFail($id)->delete();
        return back()->with('success', 'Kategori poin berhasil dihapus!');
    })->name('admin.kategori.destroy');

    // 5. Rute Fitur Dosen Wali (Catatan Evaluasi)
    Route::post('/dosen/catatan', function (Request $request) {
        $request->validate([
            'mahasiswa_id' => 'required|exists:users,id',
            'isi_catatan' => 'required|string',
        ]);
        CatatanWali::create([
            'dosen_id' => auth()->id(),
            'mahasiswa_id' => $request->mahasiswa_id,
            'isi_catatan' => $request->isi_catatan,
        ]);
        return back()->with('success', 'Catatan evaluasi perwalian berhasil dikirim!');
    })->name('dosen.catatan.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';