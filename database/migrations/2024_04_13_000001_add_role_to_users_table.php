<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk menambah kolom 'role' ke tabel users
 * 
 * PENJELASAN:
 * - Kolom 'role' menyimpan tipe user: 'user' atau 'admin'
 * - Berguna untuk mengatur akses/permission di aplikasi
 * - Default 'user' untuk semua user baru
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambah kolom role dengan type enum
            // Hanya bisa isi 'user' atau 'admin'
            $table->enum('role', ['user', 'admin'])
                ->default('user')
                ->after('password');  // Letakkan setelah kolom password
        });
    }

    /**
     * Reverse the migrations.
     * Jalankan saat rollback - untuk membatalkan up()
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');  // Hapus kolom role jika rollback
        });
    }
};
