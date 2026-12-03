<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;

class SuratQrPdfService
{
    /**
     * Generate PNG QR code binary/temp-file for a verification URL.
     */
    public function generateQrCodeImage(string $verifyUrl): string
    {
        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'eccLevel' => QRCode::ECC_M,
            'scale' => 6,
            'imageBase64' => false,
        ]);

        $qrcode = new QRCode($options);
        return $qrcode->render($verifyUrl);
    }

    /**
     * Overlay QR code on uploaded PDF and return relative storage path of signed PDF.
     */
    public function stampQrCode(
        string $sourceRelativePath,
        string $verifyUrl,
        string $posisi = 'bottom-right',
        int $halamanPilihan = -1,
        int $marginX = 15,
        int $marginY = 15,
        int $qrSize = 28
    ): string {
        $sourceFullPath = Storage::disk('public')->path($sourceRelativePath);
        if (!file_exists($sourceFullPath)) {
            throw new \RuntimeException("File sumber PDF tidak ditemukan: {$sourceRelativePath}");
        }

        $qrBinary = $this->generateQrCodeImage($verifyUrl);
        $tempQrPath = tempnam(sys_get_temp_dir(), 'qr_') . '.png';
        file_put_contents($tempQrPath, $qrBinary);

        try {
            $pdf = new Fpdi();
            $pageCount = $pdf->setSourceFile($sourceFullPath);

            // Tentukan target halaman
            $targetPage = $halamanPilihan;
            if ($targetPage <= 0 || $targetPage > $pageCount) {
                $targetPage = $pageCount; // default halaman terakhir (lokasi tanda tangan umum)
            }

            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $templateId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($templateId);

                // Tambahkan halaman dengan orientasi dan ukuran yang sama persis
                $orientation = $size['width'] > $size['height'] ? 'L' : 'P';
                $pdf->AddPage($orientation, [$size['width'], $size['height']]);
                $pdf->useTemplate($templateId);

                if ($pageNo === $targetPage) {
                    $pageW = $size['width'];
                    $pageH = $size['height'];

                    // Hitung koordinat X dan Y berdasarkan posisi (dalam mm)
                    switch ($posisi) {
                        case 'bottom-left':
                            $x = $marginX;
                            $y = $pageH - $qrSize - $marginY;
                            break;
                        case 'top-left':
                            $x = $marginX;
                            $y = $marginY;
                            break;
                        case 'top-right':
                            $x = $pageW - $qrSize - $marginX;
                            $y = $marginY;
                            break;
                        case 'bottom-right':
                        default:
                            $x = $pageW - $qrSize - $marginX;
                            $y = $pageH - $qrSize - $marginY;
                            break;
                    }

                    // Tempel QR code
                    $pdf->Image($tempQrPath, $x, $y, $qrSize, $qrSize);

                    // Tambahkan teks kecil keterangan verifikasi resmi di bawah QR
                    $pdf->SetFont('Helvetica', '', 6);
                    $pdf->SetTextColor(80, 80, 80);
                    $labelY = $y + $qrSize + 1.5;
                    if ($labelY + 3 <= $pageH) {
                        $pdf->SetXY($x - 2, $labelY);
                        $pdf->Cell($qrSize + 4, 3, 'Validasi Dokumen Resmi', 0, 0, 'C');
                        $pdf->SetXY($x - 2, $labelY + 2.5);
                        $pdf->Cell($qrSize + 4, 3, 'i4indonesia.org', 0, 0, 'C');
                    }
                }
            }

            $outputFilename = 'surat_signed/' . date('Y/m/') . 'signed_' . time() . '_' . bin2hex(random_bytes(4)) . '.pdf';
            $outputFullPath = Storage::disk('public')->path($outputFilename);

            $dir = dirname($outputFullPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $pdf->Output('F', $outputFullPath);

            return $outputFilename;
        } finally {
            if (file_exists($tempQrPath)) {
                @unlink($tempQrPath);
            }
        }
    }
}
