<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanWali extends Model
{
    protected $fillable = ['dosen_id', 'mahasiswa_id', 'pesan'];

    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }
}