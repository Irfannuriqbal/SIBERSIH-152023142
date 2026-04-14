<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

/**
 * AdminController
 * 
 * PENJELASAN:
 * - Handle semua action admin-only
 * - Dashboard admin
 * - Update status laporan
 * - Hanya bisa diakses oleh user dengan role 'admin'
 */
class AdminController extends Controller
{
    /**
     * Middleware untuk ensure user adalah admin
     */
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
        // 'admin' middleware akan kita buat nanti
    }

    /**
     * Dashboard Admin - lihat semua laporan
     * 
     * ROUTE: GET /admin/dashboard
     * VIEW: admin/dashboard.blade.php
     */
    public function dashboard()
    {
        // Ambil semua laporan, sorted by created_at terbaru
        $allReports = Report::orderBy('created_at', 'desc')->get();

        // Hitung laporan per status
        $waitingCount = Report::byStatus(Report::STATUS_WAITING)->count();
        $processCount = Report::byStatus(Report::STATUS_PROCESSING)->count();
        $finishCount = Report::byStatus(Report::STATUS_FINISHED)->count();

        return view('admin.dashboard', compact(
            'allReports',
            'waitingCount',
            'processCount',
            'finishCount'
        ));
    }

    /**
     * Update status laporan
     * 
     * ROUTE: PUT /admin/reports/{id}
     * 
     * CARA PAKAI:
     * Admin bisa ubah status laporan jadi:
     * - menunggu (waiting)
     * - diproses (processing)
     * - selesai (finished)
     */
    public function updateReportStatus(Request $request, Report $report)
    {
        // VALIDASI
        $validated = $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditolak,pending,processing,in_progress,completed,processed,rejected',
        ]);

        // UPDATE STATUS
        $report->update([
            'status' => Report::normalizeStatus($validated['status'])
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui!');
    }

    /**
     * Delete laporan (admin bisa delete laporan apapun)
     * 
     * ROUTE: DELETE /admin/reports/{id}
     */
    public function deleteReport(Report $report)
    {
        // Hapus foto jika ada
        if ($report->photo_url) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($report->photo_url);
        }

        $report->delete();

        return back()->with('success', 'Laporan berhasil dihapus!');
    }
}
