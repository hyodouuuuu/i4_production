<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FrontendEventController extends Controller
{
    protected CertificateService $certService;

    public function __construct(CertificateService $certService)
    {
        $this->certService = $certService;
    }

    public function index(Request $request)
    {
        $query = Event::where('is_active', true)->orderBy('event_date', 'desc');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $events = $query->paginate(9);

        return view('frontend.events.index', compact('events'));
    }

    public function show($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $registeredCount = $event->registrations()->count();
        $isFull = $event->quota && ($registeredCount >= $event->quota);

        return view('frontend.events.show', compact('event', 'registeredCount', 'isFull'));
    }

    public function image(Event $event)
    {
        $imagePath = (string) $event->banner_image;

        abort_if($imagePath === '' || preg_match('#^https?://#i', $imagePath), 404);

        $imagePath = preg_replace('#^/?storage/#', '', $imagePath);
        $imagePath = ltrim($imagePath, '/');
        abort_if($imagePath === '' || str_contains($imagePath, '..'), 404);

        $publicDisk = Storage::disk('public');
        if ($publicDisk->exists($imagePath)) {
            return $publicDisk->response($imagePath);
        }

        $storageRoot = realpath(public_path('storage'));
        $storagePath = realpath(public_path('storage/'.$imagePath));
        abort_unless(
            $storageRoot
                && $storagePath
                && is_file($storagePath)
                && str_starts_with($storagePath, $storageRoot.DIRECTORY_SEPARATOR),
            404
        );

        return response()->file($storagePath);
    }

    public function register(Request $request, Event $event)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'institution' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
        ]);

        if ($event->quota && ($event->registrations()->count() >= $event->quota)) {
            return back()->with('error', 'Mohon maaf, kuota pendaftaran untuk acara ini telah penuh.');
        }

        // Check if already registered
        $existing = EventRegistration::where('event_id', $event->id_event)
            ->where('email', $request->email)
            ->first();

        if ($existing) {
            return back()->with('info', "Anda sudah terdaftar untuk acara ini! Kode Pendaftaran Anda adalah: {$existing->registration_code}");
        }

        $regCode = 'REG-I4-'.strtoupper(Str::random(6));

        EventRegistration::create([
            'event_id' => $event->id_event,
            'user_id' => auth()->id(),
            'registration_code' => $regCode,
            'name' => $request->name,
            'email' => $request->email,
            'institution' => $request->institution,
            'phone' => $request->phone,
            'role' => 'participant',
            'attendance_status' => 'registered',
        ]);

        return back()->with('success', "Pendaftaran Berhasil! Kode Registrasi Anda: {$regCode}. Simpan kode ini untuk mengunduh e-Sertifikat pasca-acara.");
    }

    public function certificateSearch()
    {
        return view('frontend.events.certificate');
    }

    public function certificateFind(Request $request)
    {
        $request->validate([
            'search' => 'required|string|max:255',
        ]);

        $search = trim($request->search);

        $registrations = EventRegistration::with('event')
            ->where('registration_code', $search)
            ->orWhere('email', $search)
            ->orWhere('certificate_number', $search)
            ->orderBy('id_registration', 'desc')
            ->get();

        return view('frontend.events.certificate', compact('registrations', 'search'));
    }

    public function downloadCertificate($code)
    {
        $registration = EventRegistration::where('registration_code', $code)->firstOrFail();

        if ($registration->attendance_status !== 'attended') {
            return back()->with('error', 'Status kehadiran Anda belum dikonfirmasi sebagai HADIR oleh panitia. e-Sertifikat terbit bagi peserta yang hadir.');
        }

        $currentCertificatePath = $this->certService->currentCertificatePath($registration);

        if (
            $registration->certificate_path !== $currentCertificatePath
            || ! Storage::disk('public')->exists($currentCertificatePath)
        ) {
            $this->certService->generateCertificate($registration);
        }

        return Storage::disk('public')->download($registration->certificate_path, 'Sertifikat_I4_'.Str::slug($registration->name).'.pdf');
    }

    public function verifyCertificate($code)
    {
        $registration = EventRegistration::with('event')->where('registration_code', $code)->firstOrFail();

        if ($registration->attendance_status !== 'attended' || empty($registration->certificate_number)) {
            abort(404);
        }

        return view('frontend.events.verify', compact('registration'));
    }
}
