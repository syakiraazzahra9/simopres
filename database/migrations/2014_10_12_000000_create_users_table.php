<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            // === TAMBAHAN KOLOM UNTUK SIMOPRES ===
            $table->enum('role', ['admin', 'mahasiswa', 'dosen'])->default('mahasiswa');
            $table->string('nim_nip')->nullable(); // Menyimpan NIM mahasiswa atau NIP/NIDN dosen
            $table->string('angkatan')->nullable(); // Khusus mahasiswa (misal: 2025)
            $table->string('kontak')->nullable(); // Khusus dosen wali (sesuai proposal)
            $table->foreignId('dosen_wali_id')->nullable()->constrained('users')->nullOnDelete();
            // =====================================

            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};