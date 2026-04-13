<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel 'schedules'
 * 
 * PENJELASAN TABEL:
 * - Menyimpan jadwal pengangkutan sampah
 * - Admin bisa tambah/edit/hapus jadwal
 * - User bisa lihat jadwal di aplikasi
 * - Memudahkan masyarakat tahu kapan sampah akan diangkut
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            // ID primary key (auto increment)
            $table->id();

            // Nama area/wilayah pengangkutan sampah
            $table->string('area');  // VARCHAR(255)

            // Tanggal pengangkutan sampah
            $table->date('pickup_date');  // FORMAT: YYYY-MM-DD

            // Keterangan/deskripsi jadwal (opsional)
            $table->longText('description')->nullable();  // Boleh kosong

            // Otomatis created_at dan updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
