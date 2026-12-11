<?php

namespace App\Http\Controllers;

use App\Models\CatatanWali;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function storeCatatan(Request $request)
    {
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
    }
}