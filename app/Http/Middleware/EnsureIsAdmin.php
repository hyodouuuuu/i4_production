<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // If user is koordinator klaster, redirect to their dashboard
        if ($user && $user->isKoordinatorKlaster()) {
            return redirect()->route('klaster-coordinator.dashboard')
                ->with('error', 'Akses ditolak. Koordinator klaster tidak dapat mengakses dashboard admin.');
        }

        // Allow full admin, media, or sekretaris role
        if (!$user || (!$user->isAdmin() && !$user->isMedia() && !$user->isSekretaris())) {
            abort(403, 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
        }

        // Special restriction for media role: can only access news and own password routes
        if ($user->isMedia()) {
            if ($request->routeIs('admin.dashboard')) {
                return redirect()->route('admin.news.index');
            }

            if (!$request->routeIs('admin.news.*', 'admin.password.*')) {
                abort(403, 'Akses ditolak. Akun divisi media hanya dapat mengakses menu Berita dan Ganti Password.');
            }
        }

        // Special restriction for sekretaris role: can only access letter and own password routes
        if ($user->isSekretaris()) {
            if ($request->routeIs('admin.dashboard')) {
                return redirect()->route('admin.surat.index');
            }

            if (!$request->routeIs('admin.surat.*', 'admin.password.*')) {
                abort(403, 'Akses ditolak. Akun sekretaris hanya dapat mengakses menu Verifikasi Surat dan Ganti Password.');
            }
        }

        return $next($request);
    }
}
