<?php

namespace App\Services;

use App\Models\EventRegistration;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\QRCode;
use Illuminate\Support\Facades\Storage;

class CertificateService
{
    private const TEMPLATE_VERSION = 'v2';

    public function currentCertificatePath(EventRegistration $registration): string
    {
        return 'certificates/cert_'.$registration->registration_code.'_'.self::TEMPLATE_VERSION.'.pdf';
    }

    /**
     * Generate e-Certificate PDF for an event registration
     */
    public function generateCertificate(EventRegistration $registration): string
    {
        $event = $registration->event;
        $verificationQr = (new QRCode)->render(
            url('/events/verify/'.$registration->registration_code)
        );

        // Generate unique certificate number if not already present
        if (empty($registration->certificate_number)) {
            $catCode = strtoupper(str_replace('_', '-', $event->category));
            $seq = str_pad($registration->id_registration, 4, '0', STR_PAD_LEFT);
            $year = date('Y');
            $registration->certificate_number = "CERT/I4-{$catCode}/{$year}/{$seq}";
        }

        $registration->certified_at = now();

        // Render Certificate PDF using Blade view in Landscape A4
        $pdf = Pdf::loadView('certificates.template', [
            'registration' => $registration,
            'event' => $event,
            'verificationQr' => $verificationQr,
        ])->setPaper('a4', 'landscape');

        // Ensure directory exists
        if (! Storage::disk('public')->exists('certificates')) {
            Storage::disk('public')->makeDirectory('certificates');
        }

        $fileName = $this->currentCertificatePath($registration);
        Storage::disk('public')->put($fileName, $pdf->output());

        $registration->certificate_path = $fileName;
        $registration->save();

        return $fileName;
    }
}
