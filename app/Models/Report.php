<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Report
 * 
 * PENJELASAN:
 * - Representasi tabel 'reports' dalam bentuk class PHP
 * - Memudahkan manipulasi data report dari database
 * - Bisa pakai relasi ke model lain (User)
 */
class Report extends Model
{
    use HasFactory;

    /**
     * Kolom apa saja yang boleh diisi secara langsung
     * 
     * KEAMANAN:
     * Jika ada field yang sensitive, jangan masukkan ke sini.
     * Ini untuk mencegah Mass Assignment Vulnerability
     */
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'location',
        'photo_url',
        'status',
    ];

    /**
     * Relasi: Report punya satu user (pembuat laporan)
     * 
     * CARA PAKAI:
     * $report = Report::find(1);
     * $user = $report->user;  // Ambil data user yang buat laporan
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope untuk filter laporan by status
     * 
     * CARA PAKAI:
     * $waitingReports = Report::byStatus('menunggu')->get();
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk filter laporan by user
     * 
     * CARA PAKAI:
     * $myReports = Report::byUser(auth()->id())->get();
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
