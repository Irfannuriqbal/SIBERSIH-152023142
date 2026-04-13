<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Schedule
 * 
 * PENJELASAN:
 * - Representasi tabel 'schedules' untuk jadwal pengangkutan
 * - Admin buat/edit/hapus jadwal
 * - User bisa lihat jadwal
 */
class Schedule extends Model
{
    use HasFactory;

    /**
     * Kolom apa saja yang boleh diisi secara langsung (Mass Assignment)
     */
    protected $fillable = [
        'area',
        'pickup_date',
        'description',
    ];

    /**
     * Cast untuk format data tertentu
     * 
     * PENJELASAN:
     * - 'pickup_date' akan otomatis dikonversi jadi Carbon (date object)
     * - Memudahkan handling tanggal
     */
    protected function casts(): array
    {
        return [
            'pickup_date' => 'date',
        ];
    }

    /**
     * Scope untuk filter jadwal by area
     * 
     * CARA PAKAI:
     * $jakartaSchedules = Schedule::byArea('Jakarta')->get();
     */
    public function scopeByArea($query, $area)
    {
        return $query->where('area', $area);
    }

    /**
     * Scope untuk filter jadwal yang belum lewat (upcoming)
     * 
     * CARA PAKAI:
     * $futureSchedules = Schedule::upcoming()->get();
     */
    public function scopeUpcoming($query)
    {
        return $query->where('pickup_date', '>=', now()->today())
            ->orderBy('pickup_date', 'asc');
    }
}
