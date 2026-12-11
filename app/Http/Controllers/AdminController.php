<?php

namespace App\Http\Controllers;

use App\Models\KategoriKegiatan;
use App\Models\PengajuanKegiatan;
use Illuminate\Http\Request;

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
}