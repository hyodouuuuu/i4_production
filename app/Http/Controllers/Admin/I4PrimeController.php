<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\I4PrimeSubmission;
use App\Models\Member;
use Illuminate\Http\Request;

class I4PrimeController extends Controller
{
    // List all submissions
    public function index()
    {
        $submissions = I4PrimeSubmission::orderBy('id_submission', 'desc')
            ->get();

        return view('admin.i4prime.index', compact('submissions'));
    }

    // Filter by status
    public function pending()
    {
        $submissions = I4PrimeSubmission::where('decision_1', '')
            ->orWhereNull('decision_1')
            ->orderBy('id_submission', 'desc')
            ->get();

        return view('admin.i4prime.pending', compact('submissions'));
    }

    // View submission detail
    public function show($id)
    {
        $submission = I4PrimeSubmission::where('id_submission', $id)->firstOrFail();
        $member = Member::where('username', $submission->username)->first();

        return view('admin.i4prime.show', compact('submission', 'member'));
    }

    // Process review decision
    public function review(Request $request, $id)
    {
        $validated = $request->validate([
            'decision' => 'required|in:approved,rejected',
            'catatan' => 'nullable|string',
        ]);

        $submission = I4PrimeSubmission::where('id_submission', $id)->firstOrFail();

        // Determine which review stage
        if (empty($submission->decision_1)) {
            $submission->update([
                'decision_1' => $validated['decision'],
                'catatan_1' => $validated['catatan'] ?? '',
                'date_decision_1' => now()->format('Y-m-d'),
            ]);
        } elseif (empty($submission->decision_2)) {
            $submission->update([
                'decision_2' => $validated['decision'],
                'catatan_2' => $validated['catatan'] ?? '',
                'date_decision_2' => now()->format('Y-m-d'),
            ]);
        } else {
            $submission->update([
                'decision_3' => $validated['decision'] === 'approved' ? 'accepted' : 'rejected',
                'catatan_3' => $validated['catatan'] ?? '',
                'date_decision_4' => now()->format('Y-m-d'),
            ]);
        }

        return redirect()->route('admin.i4prime.show', $id)->with('success', 'Keputusan berhasil disimpan!');
    }

    // Assign collaborator
    public function assignCollaborator(Request $request, $id)
    {
        $validated = $request->validate([
            'collaborator_name' => 'required|string',
        ]);

        I4PrimeSubmission::where('id_submission', $id)->update([
            'collaborator_name' => $validated['collaborator_name'],
            'date_reviewed_3' => now()->format('Y-m-d'),
        ]);

        return redirect()->route('admin.i4prime.show', $id)->with('success', 'Collaborator berhasil ditambahkan!');
    }
}
