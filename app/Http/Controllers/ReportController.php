<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * ReportController
 * 
 * PENJELASAN:
 * - Handle semua action terhadap laporan (CRUD)
 * - C = Create (buat laporan baru)
 * - R = Read (lihat laporan)
 * - U = Update (edit laporan)
 * - D = Delete (hapus laporan)
 */
class ReportController extends Controller
{
    /**
     * Konstruktor - middleware untuk ensure user sudah login
     */
    public function __construct()
    {
        $this->middleware('auth');

        // ReportController hanya untuk user biasa.
        // Admin diarahkan ke panel admin untuk verifikasi/ACC laporan.
        $this->middleware(function ($request, $next) {
            $currentUser = Auth::user();

            if ($currentUser?->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Akun admin digunakan untuk verifikasi laporan, bukan membuat laporan baru.');
            }

            return $next($request);
        });
    }

    /**
     * Display a listing of reports untuk user yang login
     * 
     * ROUTE: GET /reports
     * VIEW: reports/index.blade.php
     */
    public function index()
    {
        $reportsQuery = Report::byUser(Auth::id())->orderBy('created_at', 'desc');

        if ($search = request('search')) {
            $reportsQuery->where('location', 'like', '%' . $search . '%');
        }

        if ($category = request('category')) {
            $reportsQuery->where('category', $category);
        }

        if ($status = request('status')) {
            $reportsQuery->byStatus($status);
        }

        $reports = $reportsQuery->get();

        return view('reports.index', compact('reports'));
    }

    /**
     * Show the form untuk create laporan baru
     * 
     * ROUTE: GET /reports/create
     * VIEW: reports/create.blade.php
     */
    public function create()
    {
        return view('reports.create');
    }

    /**
     * Store laporan baru ke database
     * 
     * ROUTE: POST /reports
     * PROCESS:
     * - Validasi input
     * - Handle file upload
     * - Simpan ke database
     */
    public function store(Request $request)
    {
        // VALIDASI INPUT
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'photo' => 'nullable|image|max:2048', // Gambar max 2MB
        ], [
            'title.required' => 'Judul laporan wajib diisi.',
            'title.max' => 'Judul laporan maksimal 255 karakter.',
        ]);

        // HANDLE UPLOAD FOTO
        if ($request->hasFile('photo')) {
            // Simpan foto di folder 'reports' di storage
            $photoPath = $request->file('photo')->store('reports', 'public');
            $validated['photo_url'] = $photoPath;
        }

        // SIMPAN LAPORAN KE DATABASE
        $validated['user_id'] = Auth::id();  // Siapa yang membuat laporan
        $validated['status'] = 'menunggu';   // Status default: menunggu

        Report::create($validated);

        return redirect('/reports')->with('success', 'Laporan berhasil dibuat!');
    }

    /**
     * Display laporan spesifik
     * 
     * ROUTE: GET /reports/{id}
     * VIEW: reports/show.blade.php
     */
    public function show(Report $report)
    {
        // Ensure user hanya bisa lihat laporan miliknya
        $currentUser = Auth::user();

        if ($report->user_id !== Auth::id() && $currentUser?->role !== 'admin') {
            abort(403);
        }

        return view('reports.show', compact('report'));
    }

    /**
     * Show form untuk edit laporan
     * 
     * ROUTE: GET /reports/{id}/edit
     * VIEW: reports/edit.blade.php
     */
    public function edit(Report $report)
    {
        // Ensure user hanya bisa edit laporan miliknya
        if ($report->user_id !== Auth::id()) {
            abort(403);
        }

        return view('reports.edit', compact('report'));
    }

    /**
     * Update laporan
     * 
     * ROUTE: PUT /reports/{id}
     */
    public function update(Request $request, Report $report)
    {
        // Ensure user hanya bisa edit laporan miliknya
        if ($report->user_id !== Auth::id()) {
            abort(403);
        }

        // VALIDASI
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'photo' => 'nullable|image|max:2048',
        ], [
            'title.required' => 'Judul laporan wajib diisi.',
            'title.max' => 'Judul laporan maksimal 255 karakter.',
        ]);

        // HANDLE FOTO BARU
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($report->photo_url) {
                Storage::disk('public')->delete($report->photo_url);
            }
            // Simpan foto baru
            $photoPath = $request->file('photo')->store('reports', 'public');
            $validated['photo_url'] = $photoPath;
        }

        // UPDATE DATABASE
        $report->update($validated);

        return redirect('/reports')->with('success', 'Laporan berhasil diperbarui!');
    }

    /**
     * Delete laporan
     * 
     * ROUTE: DELETE /reports/{id}
     */
    public function destroy(Report $report)
    {
        // Ensure user hanya bisa delete laporan miliknya
        if ($report->user_id !== Auth::id()) {
            abort(403);
        }

        // Hapus foto jika ada
        if ($report->photo_url) {
            Storage::disk('public')->delete($report->photo_url);
        }

        $report->delete();

        return redirect('/reports')->with('success', 'Laporan berhasil dihapus!');
    }
}
