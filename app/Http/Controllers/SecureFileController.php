<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class SecureFileController extends Controller
{
    /**
     * Serve payment proof files (buktibayar) - only for authenticated users
     */
    public function showBuktiBayar(string $filename)
    {
        // Must be logged in
        if (!Auth::check()) {
            abort(403, 'Unauthorized access');
        }

        // Handle legacy paths like "images/buktibayar/filename.jpg" or just "filename.jpg"
        $filename = (string) $request->query('file', '');
        if ($filename === '') {
            abort(404, 'File not found');
        }

        $cleanFilename = basename($filename);
        $path = 'buktibayar/' . $cleanFilename;

        // Check if file exists in private storage
        if (!Storage::disk('private')->exists($path)) {
            abort(404, 'File not found');
        }

        $file = Storage::disk('private')->get($path);
        $mimeType = Storage::disk('private')->mimeType($path);

        return response($file, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $cleanFilename . '"',
        ]);
    }

    /**
     * Serve REPRO upload files - only for authenticated users
     * This handles both new uploads (in repro/) and legacy buktibayar files
     */
    public function showReproUpload(Request $request)
    {
        if (!Auth::check()) {
            abort(403, 'Unauthorized access');
        }

        $filename = (string) $request->query('file', '');
        if ($filename === '') {
            abort(404, 'File not found');
        }

        $cleanFilename = basename($filename);
        
        // Try repro folder first (new uploads)
        $path = 'repro/' . $cleanFilename;
        if (Storage::disk('private')->exists($path)) {
            $file = Storage::disk('private')->get($path);
            $mimeType = Storage::disk('private')->mimeType($path);
            return response($file, 200, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . $cleanFilename . '"',
            ]);
        }

        // Fallback to buktibayar folder (legacy files from CodeIgniter)
        $legacyPath = 'buktibayar/' . $cleanFilename;
        if (Storage::disk('private')->exists($legacyPath)) {
            $file = Storage::disk('private')->get($legacyPath);
            $mimeType = Storage::disk('private')->mimeType($legacyPath);
            return response($file, 200, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . $cleanFilename . '"',
            ]);
        }

        abort(404, 'File not found');
    }

    /**
     * Serve I4Prime upload files - only for authenticated users
     */
    public function showI4PrimeUpload(string $filename)
    {
        if (!Auth::check()) {
            abort(403, 'Unauthorized access');
        }

        $path = 'i4prime/' . $filename;

        if (!Storage::disk('private')->exists($path)) {
            abort(404, 'File not found');
        }

        $file = Storage::disk('private')->get($path);
        $mimeType = Storage::disk('private')->mimeType($path);

        return response($file, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}

