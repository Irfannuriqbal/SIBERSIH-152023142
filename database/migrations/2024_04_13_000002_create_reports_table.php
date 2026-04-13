<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel 'reports'
 * 
 * PENJELASAN TABEL:
 * - Menyimpan laporan sampah dari masyarakat
 * - Setiap laporan punya user_id (siapa yang buat laporan)
 * - Ada status untuk tracking: menunggu, diproses, selesai
 * - Ada photo_url untuk menyimpan path foto bukti
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            // ID primary key (auto increment)
            $table->id();

            // Foreign key ke tabel users
            // Menyimpan user ID yang membuat laporan
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');  // Jika user hapus, laporannya juga dihapus

            // Kolom judul laporan
            $table->string('title');  // VARCHAR(255)

            // Kolom deskripsi detail (bisa panjang)
            $table->longText('description');  // TEXT (bisa panjang)

            // Kolom lokasi sampah
            $table->string('location');  // VARCHAR(255)

            // Kolom untuk menyimpan path foto
            $table->string('photo_url')->nullable();  // Boleh kosong

            // Status laporan: menunggu, diproses, selesai
            $table->enum('status', ['menunggu', 'diproses', 'selesai'])
                ->default('menunggu');

            // Otomatis created_at dan updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
