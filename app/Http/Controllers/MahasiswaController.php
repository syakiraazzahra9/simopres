<?php

namespace App\Http\Controllers;

use App\Models\PengajuanKegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller
{
    public function store(Request $request)
    {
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
    }

    public function destroy($id)
    {
        $pengajuan = PengajuanKegiatan::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->findOrFail($id);

        if ($pengajuan->bukti_file) {
            Storage::disk('public')->delete($pengajuan->bukti_file);
        }

        $pengajuan->delete();
        return back()->with('success', 'Pengajuan berhasil dibatalkan dan dihapus.');
    }
}