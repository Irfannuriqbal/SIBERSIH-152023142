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

    public const STATUS_WAITING = 'menunggu';
    public const STATUS_PROCESSING = 'diproses';
    public const STATUS_FINISHED = 'selesai';
    public const STATUS_REJECTED = 'ditolak';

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
        return $query->whereIn('status', static::statusAliases($status));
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

    /**
     * Normalisasi status lama dan baru ke nilai canonical.
     */
    public static function normalizeStatus(string $status): string
    {
        return match ($status) {
            'pending', self::STATUS_WAITING => self::STATUS_WAITING,
            'processing', 'in_progress', self::STATUS_PROCESSING => self::STATUS_PROCESSING,
            'completed', 'processed', self::STATUS_FINISHED => self::STATUS_FINISHED,
            'rejected', self::STATUS_REJECTED => self::STATUS_REJECTED,
            default => $status,
        };
    }

    /**
     * Daftar alias status untuk kompatibilitas data lama.
     *
     * @return array<int, string>
     */
    public static function statusAliases(string $status): array
    {
        return match (static::normalizeStatus($status)) {
            self::STATUS_WAITING => ['pending', self::STATUS_WAITING],
            self::STATUS_PROCESSING => ['processing', 'in_progress', self::STATUS_PROCESSING],
            self::STATUS_FINISHED => ['completed', 'processed', self::STATUS_FINISHED],
            self::STATUS_REJECTED => ['rejected', self::STATUS_REJECTED],
            default => [$status],
        };
    }
}
