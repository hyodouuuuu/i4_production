<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendBroadcastChunk;
use App\Models\BroadcastMessage;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class BroadcastMessageController extends Controller
{
    /**
     * Display a listing of broadcast messages
     */
    public function index(Request $request)
    {
        $query = BroadcastMessage::with('creator')->orderBy('created_at', 'desc');

        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Send type filter
        if ($request->has('send_type') && $request->send_type) {
            $query->where('send_type', $request->send_type);
        }

        $broadcasts = $query->paginate(20);

        return view('admin.broadcast.index', compact('broadcasts'));
    }

    /**
     * Show the form for creating a new broadcast
     */
    public function create()
    {
        return view('admin.broadcast.create', $this->recipientOptionData());
    }

    /**
     * Base query of members that will actually receive an email:
     * active member + active account + non-empty email.
     */
    private function emailRecipientQuery()
    {
        return Member::query()
            ->join('datadiri', 'data_i4.username', '=', 'datadiri.username')
            ->where('data_i4.aktivasi', 'yes')
            ->whereNotNull('data_i4.nomeranggota')
            ->where('data_i4.nomeranggota', '!=', '')
            ->where('data_i4.nomeranggota', '!=', '-')
            ->where('datadiri.status', 'aktif')
            ->whereNotNull('datadiri.email')
            ->where('datadiri.email', '!=', '');
    }

    /**
     * Options + jumlah email per pilihan untuk form create/edit.
     */
    private function recipientOptionData(): array
    {
        // Urutan dedupe harus sama dengan resolveRecipientItems(): per username dulu
        // (pluck('email', 'username') hanya menyimpan satu email per username), lalu per email.
        $rows = $this->emailRecipientQuery()
            ->select('data_i4.username', 'data_i4.nama_depan', 'data_i4.kawasan', 'data_i4.negara_domisili', 'data_i4.status_keilmuwan', 'data_i4.bidang_ilmu', 'data_i4.repro_confirmed', 'datadiri.email')
            ->orderBy('data_i4.nama_depan')
            ->get()
            ->unique('username')
            ->filter(fn($row) => filter_var(trim($row->email), FILTER_VALIDATE_EMAIL))
            ->unique(fn($row) => strtolower(trim($row->email)))
            ->values();

        $members = $rows->map->only(['username', 'nama_depan', 'kawasan', 'negara_domisili', 'status_keilmuwan', 'repro_confirmed', 'email']);

        $countsBy = fn(string $column) => $rows
            ->filter(fn($row) => filled($row->{$column}))
            ->countBy(fn($row) => trim($row->{$column}))
            ->sortKeys();

        $kawasanCounts = $countsBy('kawasan');
        $negaraCounts = $countsBy('negara_domisili');

        // Klaster dicocokkan LIKE ke status_keilmuwan ATAU bidang_ilmu (lihat getRecipients),
        // jadi satu email bisa masuk beberapa klaster dan tidak bisa dihitung lewat countBy.
        $klasterCounts = $countsBy('status_keilmuwan')
            ->map(fn($_, $klaster) => $rows->filter(
                fn($row) => stripos((string) $row->status_keilmuwan, $klaster) !== false
                    || stripos((string) $row->bidang_ilmu, $klaster) !== false
            )->count());

        $totalEmailCount = $rows->count();
        $reproEmailCount = $rows->where('repro_confirmed', 'yes')->count();

        return [
            'members' => $members,
            'kawasanOptions' => $kawasanCounts->keys()->values(),
            'negaraOptions' => $negaraCounts->keys()->values(),
            'statusKeilmuwanOptions' => $klasterCounts->keys()->values(),
            'kawasanCounts' => $kawasanCounts,
            'negaraCounts' => $negaraCounts,
            'klasterCounts' => $klasterCounts,
            'totalEmailCount' => $totalEmailCount,
            'reproEmailCount' => $reproEmailCount,
        ];
    }

    /**
     * Store a newly created broadcast and send emails + messages
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:500',
            'message' => 'required|string|max:10000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'from_name' => 'required|string|max:255',
            'from_email' => 'required|email|max:255',
            'send_type' => 'required|in:all,single,selected,kawasan,negara,klaster,repro_confirmed,individual_email',
            'single_username' => 'required_if:send_type,single|nullable|string',
            'selected_usernames' => 'required_if:send_type,selected|nullable|array',
            'selected_usernames.*' => 'string',
            'filter_kawasan' => 'required_if:send_type,kawasan|nullable|string',
            'filter_negara' => 'required_if:send_type,negara|nullable|string',
            'filter_klaster' => 'required_if:send_type,klaster|nullable|string',
            'email_addresses' => 'required_if:send_type,individual_email|nullable|string',
        ]);

        $imagePath = $this->handleImageUpload($request);

        $recipientItems = $this->resolveRecipientItems($validated);

        if (empty($recipientItems)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tidak ada email penerima yang ditemukan berdasarkan filter yang dipilih.');
        }

        $recipientUsernames = collect($recipientItems)
            ->pluck('username')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        $recipientFilters = null;

        if ($validated['send_type'] === 'kawasan') {
            $recipientFilters = ['kawasan' => $validated['filter_kawasan']];
        } elseif ($validated['send_type'] === 'negara') {
            $recipientFilters = ['negara' => $validated['filter_negara']];
        } elseif ($validated['send_type'] === 'klaster') {
            $recipientFilters = ['klaster' => $validated['filter_klaster']];
        } elseif ($validated['send_type'] === 'repro_confirmed') {
            $recipientFilters = ['repro_confirmed' => 'yes'];
        } elseif ($validated['send_type'] === 'individual_email') {
            $recipientFilters = ['individual_email' => $validated['email_addresses']];
        }

        $broadcast = BroadcastMessage::create([
            'title' => $validated['title'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'image_path' => $imagePath,
            'from_name' => $validated['from_name'],
            'from_email' => $validated['from_email'],
            'send_type' => $validated['send_type'],
            'recipient_filters' => $recipientFilters,
            'recipient_usernames' => $recipientUsernames,
            'total_recipients' => count($recipientItems),
            'total_sent' => 0,
            'status' => 'sending',
            'created_by' => Auth::id(),
        ]);

        $this->dispatchBroadcastJobs($broadcast, $recipientItems);

        return redirect()->route('admin.broadcast.index')
            ->with('success', "Broadcast dijadwalkan ke antrean background untuk " . count($recipientItems) . " penerima. Anda dapat memantau progresnya di halaman ini.");
    }

    /**
     * Get recipients based on send type and filters
     */
    private function getRecipients(array $validated)
    {
        if (($validated['send_type'] ?? null) === 'individual_email') {
            return collect();
        }

        $query = Member::query()
            ->join('datadiri', 'data_i4.username', '=', 'datadiri.username')
            ->where('data_i4.aktivasi', 'yes')
            ->whereNotNull('data_i4.username')
            ->where('data_i4.username', '!=', '')
            ->whereNotNull('data_i4.nomeranggota')
            ->where('data_i4.nomeranggota', '!=', '')
            ->where('data_i4.nomeranggota', '!=', '-')
            ->where('datadiri.status', 'aktif')
            ->whereNotNull('datadiri.email')
            ->where('datadiri.email', '!=', '');

        switch ($validated['send_type']) {
            case 'all':
                break;

            case 'single':
                $query->where('data_i4.username', $validated['single_username']);
                break;

            case 'selected':
                $query->whereIn('data_i4.username', $validated['selected_usernames'] ?? []);
                break;

            case 'kawasan':
                $query->where('data_i4.kawasan', $validated['filter_kawasan']);
                break;

            case 'negara':
                $query->where('data_i4.negara_domisili', $validated['filter_negara']);
                break;

            case 'klaster':
                $klaster = $validated['filter_klaster'];
                $query->where(function($q) use ($klaster) {
                    $q->where('data_i4.status_keilmuwan', 'like', "%{$klaster}%")
                      ->orWhere('data_i4.bidang_ilmu', 'like', "%{$klaster}%");
                });
                break;

            case 'repro_confirmed':
                $query->where('data_i4.repro_confirmed', 'yes');
                break;

            case 'individual_email':
                break;
        }

        return $query->select('data_i4.*', 'datadiri.email')->get();
    }

    /**
     * Display the specified broadcast
     */
    public function show($id)
    {
        $broadcast = BroadcastMessage::with('creator')->findOrFail($id);
        
        // Get recipient details
        $recipients = [];
        if ($broadcast->recipient_usernames) {
            $recipients = Member::whereIn('username', $broadcast->recipient_usernames)
                ->get(['username', 'nama_depan', 'kawasan', 'negara_domisili', 'status_keilmuwan']);
        }

        return view('admin.broadcast.show', compact('broadcast', 'recipients'));
    }

    /**
     * Show the form for editing the specified broadcast (only draft)
     */
    public function edit($id)
    {
        $broadcast = BroadcastMessage::findOrFail($id);

        if ($broadcast->status !== 'draft') {
            return redirect()->route('admin.broadcast.index')
                ->with('error', 'Hanya broadcast dengan status draft yang dapat diedit.');
        }

        $data = $this->recipientOptionData();
        $data['broadcast'] = $broadcast;

        return view('admin.broadcast.edit', $data);
    }

    /**
     * Update the specified broadcast (only draft)
     */
    public function update(Request $request, $id)
    {
        $broadcast = BroadcastMessage::findOrFail($id);

        if ($broadcast->status !== 'draft') {
            return redirect()->route('admin.broadcast.index')
                ->with('error', 'Hanya broadcast dengan status draft yang dapat diedit.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:500',
            'message' => 'required|string|max:10000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'from_name' => 'required|string|max:255',
            'from_email' => 'required|email|max:255',
            'send_type' => 'required|in:all,single,selected,kawasan,negara,klaster,repro_confirmed,individual_email',
            'single_username' => 'required_if:send_type,single|nullable|string',
            'selected_usernames' => 'required_if:send_type,selected|nullable|array',
            'selected_usernames.*' => 'string',
            'filter_kawasan' => 'required_if:send_type,kawasan|nullable|string',
            'filter_negara' => 'required_if:send_type,negara|nullable|string',
            'filter_klaster' => 'required_if:send_type,klaster|nullable|string',
            'email_addresses' => 'required_if:send_type,individual_email|nullable|string',
        ]);

        $recipientItems = $this->resolveRecipientItems($validated);

        if (empty($recipientItems)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tidak ada email penerima yang ditemukan berdasarkan filter yang dipilih.');
        }

        $recipientUsernames = collect($recipientItems)
            ->pluck('username')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        $recipientFilters = null;

        if ($validated['send_type'] === 'kawasan') {
            $recipientFilters = ['kawasan' => $validated['filter_kawasan']];
        } elseif ($validated['send_type'] === 'negara') {
            $recipientFilters = ['negara' => $validated['filter_negara']];
        } elseif ($validated['send_type'] === 'klaster') {
            $recipientFilters = ['klaster' => $validated['filter_klaster']];
        } elseif ($validated['send_type'] === 'repro_confirmed') {
            $recipientFilters = ['repro_confirmed' => 'yes'];
        } elseif ($validated['send_type'] === 'individual_email') {
            $recipientFilters = ['individual_email' => $validated['email_addresses']];
        }

        $attributes = [
            'title' => $validated['title'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'from_name' => $validated['from_name'],
            'from_email' => $validated['from_email'],
            'send_type' => $validated['send_type'],
            'recipient_filters' => $recipientFilters,
            'recipient_usernames' => $recipientUsernames,
            'total_recipients' => count($recipientItems),
        ];

        if ($imagePath = $this->handleImageUpload($request)) {
            $attributes['image_path'] = $imagePath;
        }

        $broadcast->update($attributes);

        return redirect()->route('admin.broadcast.index')
            ->with('success', 'Broadcast berhasil diperbarui.');
    }

    /**
     * Remove the specified broadcast
     */
    public function destroy($id)
    {
        $broadcast = BroadcastMessage::findOrFail($id);
        $title = $broadcast->title;
        $broadcast->delete();

        return redirect()->route('admin.broadcast.index')
            ->with('success', "Broadcast '{$title}' berhasil dihapus.");
    }

    /**
     * Send a draft broadcast
     */
    public function send(BroadcastMessage $broadcast)
    {
        if ($broadcast->status !== 'draft') {
            return redirect()->back()
                ->with('error', 'Hanya broadcast dengan status draft yang dapat dikirim.');
        }

        $recipientItems = $this->resolveRecipientItemsFromBroadcast($broadcast);

        if (empty($recipientItems)) {
            return redirect()->back()
                ->with('error', 'Tidak ada penerima untuk broadcast ini.');
        }

        $broadcast->update([
            'total_recipients' => count($recipientItems),
            'total_sent' => 0,
            'status' => 'sending',
        ]);

        $this->dispatchBroadcastJobs($broadcast, $recipientItems);

        return redirect()->route('admin.broadcast.index')
            ->with('success', "Pengiriman broadcast dijadwalkan di antrean background untuk " . count($recipientItems) . " penerima.");
    }

    private function handleImageUpload(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        $fileName = 'broadcast_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $targetDir = public_path('uploads/broadcast');

        if (!File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $file->move($targetDir, $fileName);

        return 'uploads/broadcast/' . $fileName;
    }

    private function resolveRecipientItems(array $validated): array
    {
        $recipients = [];

        if (($validated['send_type'] ?? null) !== 'individual_email') {
            $members = $this->getRecipients($validated);

            foreach ($members as $member) {
                $email = trim($member->email ?? '');
                if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $normalized = strtolower($email);
                    if (!isset($recipients[$normalized])) {
                        $recipients[$normalized] = [
                            'email' => $email,
                            'username' => $member->username,
                        ];
                    }
                }
            }
        }

        if (($validated['send_type'] ?? null) === 'individual_email' && !empty($validated['email_addresses'])) {
            $extraEmails = array_map('trim', explode(',', $validated['email_addresses']));
            foreach ($extraEmails as $email) {
                if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $normalized = strtolower($email);
                    if (!isset($recipients[$normalized])) {
                        $recipients[$normalized] = [
                            'email' => $email,
                            'username' => null,
                        ];
                    }
                }
            }
        }

        return array_values($recipients);
    }

    private function resolveRecipientItemsFromBroadcast(BroadcastMessage $broadcast): array
    {
        $payload = [
            'send_type' => $broadcast->send_type,
            'single_username' => $broadcast->recipient_usernames[0] ?? null,
            'selected_usernames' => $broadcast->recipient_usernames ?? [],
            'filter_kawasan' => $broadcast->recipient_filters['kawasan'] ?? null,
            'filter_negara' => $broadcast->recipient_filters['negara'] ?? null,
            'filter_klaster' => $broadcast->recipient_filters['klaster'] ?? null,
            'email_addresses' => $broadcast->recipient_filters['individual_email'] ?? null,
        ];

        return $this->resolveRecipientItems($payload);
    }

    private function dispatchBroadcastJobs(BroadcastMessage $broadcast, array $recipientItems): void
    {
        $chunks = array_chunk($recipientItems, 50);
        $jobs = [];

        foreach ($chunks as $chunk) {
            $jobs[] = new SendBroadcastChunk($broadcast->id, $chunk);
        }

        Bus::batch($jobs)
            ->then(function () use ($broadcast) {
                BroadcastMessage::whereKey($broadcast->id)->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            })
            ->catch(function () use ($broadcast) {
                BroadcastMessage::whereKey($broadcast->id)->update([
                    'status' => 'failed',
                ]);
            })
            ->dispatch();

        $this->triggerBackgroundWorker();
    }

    private function triggerBackgroundWorker(): void
    {
        try {
            $phpBinary = PHP_BINARY && file_exists(PHP_BINARY) ? PHP_BINARY : 'php';
            $artisan = base_path('artisan');

            if (DIRECTORY_SEPARATOR === '\\') {
                $command = "start /B {$phpBinary} {$artisan} queue:work --stop-when-empty --tries=3 > NUL 2>&1";
                pclose(popen($command, 'r'));
            } else {
                $command = "nohup {$phpBinary} {$artisan} queue:work --stop-when-empty --tries=3 > /dev/null 2>&1 &";
                exec($command);
            }
        } catch (\Throwable $e) {
            Log::warning('Trigger background queue worker warning: ' . $e->getMessage());
        }
    }
}
