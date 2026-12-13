<?php

namespace App\Http\Controllers;

use App\Models\CatatanWali;
use App\Models\User;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function storeCatatan(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:users,id',
            'isi_catatan' => 'required|string|max:1000',
        ]);

        // Pastikan mahasiswa tersebut benar-benar anak bimbingan dosen yang login
        $mahasiswa = User::where('id', $request->mahasiswa_id)
            ->where('role', 'mahasiswa')
            ->where('dosen_wali_id', auth()->id())
            ->firstOrFail();

        CatatanWali::create([
            'dosen_id' => auth()->id(),
            'mahasiswa_id' => $mahasiswa->id,
            'isi_catatan' => $request->isi_catatan,
        ]);

        return back()->with('success', 'Catatan evaluasi untuk ' . $mahasiswa->name . ' berhasil dikirim!');
    }
}