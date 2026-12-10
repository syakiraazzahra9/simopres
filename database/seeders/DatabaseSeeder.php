<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KategoriKegiatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (Staf Prodi)
        User::create([
            'name' => 'Admin Prodi Pilkom',
            'email' => 'admin@upi.edu',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'nim_nip' => '198801012015041001',
        ]);

        // 2. Akun Dosen Wali
        $dosen = User::create([
            'name' => 'Dr. Jajang Kusnendar, S.T., M.T.',
            'email' => 'dosen@upi.edu',
            'password' => Hash::make('password123'),
            'role' => 'dosen',
            'nim_nip' => '197506102005011002',
            'kontak' => '081234567890',
        ]);

        // 3. Akun Mahasiswa (dibimbing oleh Pak Jajang)
        User::create([
            'name' => 'Syakira Azzahra Syihabudin',
            'email' => 'syakira@upi.edu',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'nim_nip' => '2510827',
            'angkatan' => '2025',
            'dosen_wali_id' => $dosen->id,
        ]);

        // 4. Contoh Kategori Kegiatan Awal
        KategoriKegiatan::create([
            'nama_kategori' => 'Juara 1 Lomba Tingkat Nasional',
            'tingkat' => 'Nasional',
            'bobot_poin' => 50,
        ]);

        KategoriKegiatan::create([
            'nama_kategori' => 'Panitia Kegiatan Kemahasiswaan',
            'tingkat' => 'Lokal',
            'bobot_poin' => 15,
        ]);
    }
}