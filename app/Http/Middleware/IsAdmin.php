<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * IsAdmin Middleware
 * 
 * PENJELASAN:
 * Middleware ini untuk memastikan user adalah admin sebelum akses halaman/action tertentu
 * 
 * CARA KERJA:
 * - Check apakah user sudah login
 * - Check apakah user punya role 'admin'
 * - Jika tidak, block akses (403 Forbidden)
 * 
 * CARA PAKAI di routes:
 * Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->middleware('admin');
 */
class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check: User sudah login?
        if (!auth()->check()) {
            // Belum login, redirect ke login page
            return redirect('/login');
        }

        // Check: User adalah admin?
        if (!auth()->user()->isAdmin()) {
            // Bukan admin, forbid access
            abort(403, 'Akses ditolak. Hanya admin yang bisa mengakses halaman ini.');
        }

        // User adalah admin, lanjutkan
        return $next($request);
    }
}
