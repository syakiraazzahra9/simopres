<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKegiatan extends Model
{
    protected $fillable = ['nama_kategori', 'tingkat', 'bobot_poin'];
}