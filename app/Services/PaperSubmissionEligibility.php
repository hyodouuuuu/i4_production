<?php

namespace App\Services;

use App\Models\User;

class PaperSubmissionEligibility
{
    public function denialReason(User $user): ?string
    {
        if ($user->member?->isReproActive()) {
            return null;
        }

        return 'Pengajuan paper hanya tersedia bagi anggota REPRO yang sudah dikonfirmasi Bendahara dan masih dalam masa aktif.';
    }
}
