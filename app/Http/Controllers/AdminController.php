<?php

namespace App\Http\Controllers;

use App\Models\KategoriKegiatan;
use App\Models\PengajuanKegiatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function validasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:255',
        ]);

        $pengajuan = PengajuanKegiatan::findOrFail($id);
        $pengajuan->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return back()->with('success', 'Status pengajuan mahasiswa berhasil diperbarui!');
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'tingkat' => 'required|string',
            'bobot_poin' => 'required|integer|min:1',
        ]);

        KategoriKegiatan::create($request->only('nama_kategori', 'tingkat', 'bobot_poin'));
        return back()->with('success', 'Kategori poin baru berhasil ditambahkan!');
    }

    public function destroyKategori($id)
    {
        KategoriKegiatan::findOrFail($id)->delete();
        return back()->with('success', 'Kategori poin berhasil dihapus!');
    }

    // --- FITUR BARU: MANAJEMEN USER & DOSEN WALI ---

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nim_nip' => 'required|string|max:30|unique:users,nim_nip',
            'role' => 'required|in:mahasiswa,dosen,admin',
            'angkatan' => 'nullable|string|max:10',
            'dosen_wali_id' => 'nullable|exists:users,id',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nim_nip' => $request->nim_nip,
            'role' => $request->role,
            'angkatan' => $request->role === 'mahasiswa' ? $request->angkatan : null,
            'dosen_wali_id' => $request->role === 'mahasiswa' ? $request->dosen_wali_id : null,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Akun pengguna baru berhasil dibuat!');
    }

    public function updateDosenWali(Request $request, $id)
    {
        $request->validate([
            'dosen_wali_id' => 'nullable|exists:users,id',
        ]);

        $mahasiswa = User::where('role', 'mahasiswa')->findOrFail($id);
        $mahasiswa->update([
            'dosen_wali_id' => $request->dosen_wali_id,
        ]);

        return back()->with('success', 'Dosen Wali untuk ' . $mahasiswa->name . ' berhasil diperbarui!');
    }

    public function destroyUser($id)
    {
        if (auth()->id() == $id) {
            return back()->with('error', 'Tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        User::findOrFail($id)->delete();
        return back()->with('success', 'Akun pengguna berhasil dihapus!');
    }
}