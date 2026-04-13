<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

/**
 * ScheduleController
 * 
 * PENJELASAN:
 * - Handle CRUD jadwal pengangkutan sampah
 * - Hanya admin yang bisa create/update/delete jadwal
 * - User bisa lihat jadwal
 */
class ScheduleController extends Controller
{
    /**
     * Display listing jadwal (user bisa lihat)
     * 
     * ROUTE: GET /schedules
     * VIEW: schedules/index.blade.php
     */
    public function index()
    {
        // Ambil jadwal yang belum lewat (upcoming), diurutkan by pickup_date
        $schedules = Schedule::upcoming()->get();

        return view('schedules.index', compact('schedules'));
    }

    /**
     * Show form create jadwal (admin only)
     * 
     * ROUTE: GET /admin/schedules/create
     * VIEW: admin/schedules/create.blade.php
     */
    public function create()
    {
        // Middleware akan handle autorization di route
        return view('admin.schedules.create');
    }

    /**
     * Store jadwal baru (admin only)
     * 
     * ROUTE: POST /admin/schedules
     */
    public function store(Request $request)
    {
        // VALIDASI
        $validated = $request->validate([
            'area' => 'required|string|max:255',
            'pickup_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        // SIMPAN KE DATABASE
        Schedule::create($validated);

        return redirect('/admin/schedules')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    /**
     * Show form edit jadwal (admin only)
     * 
     * ROUTE: GET /admin/schedules/{id}/edit
     * VIEW: admin/schedules/edit.blade.php
     */
    public function edit(Schedule $schedule)
    {
        return view('admin.schedules.edit', compact('schedule'));
    }

    /**
     * Update jadwal (admin only)
     * 
     * ROUTE: PUT /admin/schedules/{id}
     */
    public function update(Request $request, Schedule $schedule)
    {
        // VALIDASI
        $validated = $request->validate([
            'area' => 'required|string|max:255',
            'pickup_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        // UPDATE DATABASE
        $schedule->update($validated);

        return redirect('/admin/schedules')->with('success', 'Jadwal berhasil diperbarui!');
    }

    /**
     * Delete jadwal (admin only)
     * 
     * ROUTE: DELETE /admin/schedules/{id}
     */
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect('/admin/schedules')->with('success', 'Jadwal berhasil dihapus!');
    }

    /**
     * Admin dashboard untuk kelola jadwal
     * 
     * ROUTE: GET /admin/schedules
     * VIEW: admin/schedules/index.blade.php
     */
    public function adminIndex()
    {
        // Ambil semua jadwal (tidak disaring by waktu), diurutkan by pickup_date
        $schedules = Schedule::orderBy('pickup_date', 'asc')->get();

        return view('admin.schedules.index', compact('schedules'));
    }
}
