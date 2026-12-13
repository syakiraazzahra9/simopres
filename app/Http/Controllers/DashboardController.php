<?php

namespace App\Http\Controllers;

use App\Models\CatatanWali;
use App\Models\KategoriKegiatan;
use App\Models\PengajuanKegiatan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function welcome()
    {
        $kategoris = KategoriKegiatan::all();
        $prestasis = PengajuanKegiatan::with('user')->where('status', 'disetujui')->latest()->get();
        return view('welcome', compact('kategoris', 'prestasis'));
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $pengajuans = PengajuanKegiatan::with(['user', 'kategori'])->latest()->get();
            $kategoris = KategoriKegiatan::all();
            $users = User::with('dosenWali')->orderBy('role')->orderBy('name')->get();
            $dosens = User::where('role', 'dosen')->orderBy('name')->get();

            return view('admin', compact('pengajuans', 'kategoris', 'users', 'dosens'));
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
        $catatans = CatatanWali::with('dosen')->where('mahasiswa_id', $user->id)->latest()->get();

        return view('mahasiswa', compact('kategoris', 'pengajuans', 'totalPoin', 'catatans'));
    }
}