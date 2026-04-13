<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display admin dashboard
     */
    public function index(): View
    {
        $totalReports = Report::count();
        $pendingReports = Report::where('status', 'pending')->count();
        $processedReports = Report::where('status', 'processed')->count();
        $totalUsers = User::where('role', 'user')->count();
        $upcomingSchedules = Schedule::upcoming()->count();

        $recentReports = Report::with('user')
            ->latest()
            ->limit(10)
            ->get();

        $reportsByStatus = Report::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $reportsByCategory = Report::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->get()
            ->keyBy('category');

        return view('admin.dashboard', [
            'totalReports' => $totalReports,
            'pendingReports' => $pendingReports,
            'processedReports' => $processedReports,
            'totalUsers' => $totalUsers,
            'upcomingSchedules' => $upcomingSchedules,
            'recentReports' => $recentReports,
            'reportsByStatus' => $reportsByStatus,
            'reportsByCategory' => $reportsByCategory,
        ]);
    }
}
