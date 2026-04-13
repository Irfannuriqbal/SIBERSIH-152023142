<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display a listing of all reports
     */
    public function index(): View
    {
        $reports = Report::with('user')
            ->latest()
            ->paginate(20);

        $statusCounts = Report::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('admin.reports.index', [
            'reports' => $reports,
            'statusCounts' => $statusCounts,
        ]);
    }

    /**
     * Display the specified report details
     */
    public function show(Report $report): View
    {
        return view('admin.reports.show', compact('report'));
    }

    /**
     * Update the status of a report
     */
    public function updateStatus(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,processed,rejected',
        ]);

        $report->update([
            'status' => $validated['status'],
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui!');
    }

    /**
     * Add notes to a report (admin only)
     */
    public function addNotes(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'admin_notes' => 'required|string',
        ]);

        $report->update([
            'admin_notes' => $validated['admin_notes'],
            'noted_by' => auth()->id(),
        ]);

        return back()->with('success', 'Catatan berhasil ditambahkan!');
    }
}
