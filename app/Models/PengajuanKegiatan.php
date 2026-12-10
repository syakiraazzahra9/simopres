<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanKegiatan extends Model
{
    protected $fillable = [
        'user_id', 'kategori_id', 'nama_kegiatan', 
        'tanggal_kegiatan', 'peran', 'file_sertifikat', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriKegiatan::class, 'kategori_id');
    }
}