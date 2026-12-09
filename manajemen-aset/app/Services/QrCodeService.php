<?php

namespace App\Services;

use App\Models\Aset;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Storage;

class QrCodeService
{
    /**
     * Generate and persist a unique SVG QR Code file pointing to the asset detail URL.
     */
    public function generateForAset(Aset $aset): string
    {
        $url = route('aset.show', $aset);
        $safeCode = preg_replace('/[^A-Za-z0-9\-_]/', '-', $aset->kode_aset) ?: ('aset-' . $aset->id);
        $path = "qr-codes/{$safeCode}.svg";

        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'outputBase64' => false,
            'svgAddXmlHeader' => true,
            'quietzoneSize' => 2,
        ]);

        $svg = (new QRCode($options))->render($url);

        Storage::disk('public')->put($path, $svg);

        if ($aset->qr_code_path !== $path) {
            $aset->forceFill(['qr_code_path' => $path])->saveQuietly();
        }

        return $path;
    }

    /**
     * Ensure an asset already has its generated QR file on the public disk.
     */
    public function ensureForAset(Aset $aset): string
    {
        if ($aset->qr_code_path && Storage::disk('public')->exists($aset->qr_code_path)) {
            return $aset->qr_code_path;
        }

        return $this->generateForAset($aset);
    }

    /**
     * Return a base64 SVG data URI so QR codes render instantly without JS timing dependencies.
     */
    public function svgDataUri(Aset $aset): string
    {
        $path = $this->ensureForAset($aset);
        $svg = Storage::disk('public')->get($path);

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
