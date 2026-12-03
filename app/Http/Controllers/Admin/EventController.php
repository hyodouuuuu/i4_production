<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Services\CertificateService;
use App\Services\EventNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    protected CertificateService $certService;

    protected EventNotificationService $notificationService;

    public function __construct(CertificateService $certService, EventNotificationService $notificationService)
    {
        $this->certService = $certService;
        $this->notificationService = $notificationService;
    }

    public function index(Request $request)
    {
        $query = Event::withCount('registrations')->orderBy('event_date', 'desc');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $events = $query->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:i4_talks,symposium,visiting_scholar,other',
            'event_date' => 'required|date',
            'is_active' => 'required|boolean',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'location_type' => 'required|in:online,offline,hybrid',
            'location_link' => 'nullable|string',
            'speaker_name' => 'nullable|string|max:255',
            'speaker_title' => 'nullable|string|max:255',
            'speaker_institution' => 'nullable|string|max:255',
            'quota' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|image|max:3072',
        ]);

        $validated['slug'] = Str::slug($validated['title']).'-'.Str::random(5);

        if ($request->hasFile('banner_image')) {
            $validated['banner_image'] = $request->file('banner_image')->store('events/banners', 'public');
        }

        $event = Event::create($validated);

        if ($event->is_active) {
            $this->notificationService->queuePublicationNotifications($event);
        }

        return redirect()->route('admin.events.index')->with('success', 'Acara berhasil ditambahkan!');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:i4_talks,symposium,visiting_scholar,other',
            'event_date' => 'required|date',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'location_type' => 'required|in:online,offline,hybrid',
            'location_link' => 'nullable|string',
            'speaker_name' => 'nullable|string|max:255',
            'speaker_title' => 'nullable|string|max:255',
            'speaker_institution' => 'nullable|string|max:255',
            'quota' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|image|max:3072',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('banner_image')) {
            if ($event->banner_image) {
                Storage::disk('public')->delete($event->banner_image);
            }
            $validated['banner_image'] = $request->file('banner_image')->store('events/banners', 'public');
        }

        $wasActive = $event->is_active;
        if ($event->title !== $validated['title']) {
            $validated['slug'] = Str::slug($validated['title']).'-'.Str::random(5);
        }

        $event->update($validated);

        if (! $wasActive && $event->is_active) {
            $this->notificationService->queuePublicationNotifications($event);
        }

        return redirect()->route('admin.events.index')->with('success', 'Data acara berhasil diperbarui!');
    }

    public function destroy(Event $event)
    {
        if ($event->banner_image) {
            Storage::disk('public')->delete($event->banner_image);
        }
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Acara telah dihapus.');
    }

    public function registrations(Event $event, Request $request)
    {
        $query = $event->registrations()->with('notificationDelivery');

        if ($request->filled('status')) {
            $query->where('attendance_status', $request->status);
        }

        $registrations = $query->paginate(15);

        return view('admin.events.registrations', compact('event', 'registrations'));
    }

    public function retryNotifications(Event $event)
    {
        $queued = $this->notificationService->retryUnsentNotifications($event);

        if ($queued === 0) {
            return back()->with('error', 'Tidak ada email gagal atau tertunda yang memenuhi allowlist untuk dikirim.');
        }

        return back()->with('success', "{$queued} email gagal/tertunda masuk kembali ke antrean.");
    }

    public function toggleAttendance(EventRegistration $registration)
    {
        $newStatus = ($registration->attendance_status === 'attended') ? 'registered' : 'attended';
        $registration->update(['attendance_status' => $newStatus]);

        return back()->with('success', 'Status kehadiran berhasil diperbarui.');
    }

    public function generateCertificates(Event $event)
    {
        $attendedList = $event->registrations()->where('attendance_status', 'attended')->get();

        if ($attendedList->isEmpty()) {
            return back()->with('error', 'Tidak ada peserta dengan status HADIR (Attended) untuk diterbitkan sertifikat.');
        }

        $count = 0;
        foreach ($attendedList as $registration) {
            $this->certService->generateCertificate($registration);
            $count++;
        }

        return back()->with('success', "Berhasil menerbitkan {$count} e-Sertifikat otomatis!");
    }
}
