<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        $this->middleware(function ($request, $next) {
            $currentUser = Auth::user();

            if ($currentUser?->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Akun admin digunakan untuk verifikasi laporan.');
            }

            return $next($request);
        });
    }

    public function index()
    {
        $reportsQuery = Report::byUser(Auth::id())->orderBy('created_at', 'desc');

        if ($search = request('search')) {
            $reportsQuery->where('location', 'like', '%' . $search . '%');
        }

        if ($status = request('status')) {
            $reportsQuery->byStatus($status);
        }

        $reports = $reportsQuery->get();

        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        dd($request->all(), $request->file('photo'));

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'photo' => 'required|image|max:2048',
        ]);

        if (!$request->hasFile('photo')) {
            return back()->with('error', 'File tidak terkirim');
        }

        try {
            $file = $request->file('photo');

            $path = Storage::disk('s3')->putFile('reports', $file, 'public');

            if (!$path) {
                return back()->with('error', 'Upload gagal');
            }

            $validated['photo_url'] = Storage::url($path);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'menunggu';

        Report::create($validated);

        return redirect('/reports')->with('success', 'Laporan berhasil dibuat!');
    }

    public function show(Report $report)
    {
        dd([
            'hasFile' => $request->hasFile('photo'),
            'file' => $request->file('photo'),
            'all' => $request->all()
        ]);
        // 🔥 UPDATE FOTO KE S3
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->storePublicly('reports', 's3');
            /** @var FilesystemAdapter $s3 */
            $s3 = Storage::disk('s3');
            $validated['photo_url'] = $s3->url($path);
        }

        $report->update($validated);

        return redirect('/reports')->with('success', 'Laporan berhasil diperbarui!');
    }

    public function destroy(Report $report)
    {
        if ($report->user_id !== Auth::id()) {
            abort(403);
        }

        // (opsional) hapus dari S3 bisa nanti
        $report->delete();

        return redirect('/reports')->with('success', 'Laporan berhasil dihapus!');
    }
}
