<?php

namespace App\Services;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;

class QRCodeService
{
    public function generate(string $token): string
    {
        $qr = new QrCode($token);
        $writer = new PngWriter();
        $result = $writer->write($qr);
        $path = 'tickets/'.hash('sha256', $token).'.png';
        Storage::disk('public')->put($path, $result->getString());
        return $path;
    }
}
