<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\QrCode;
use Illuminate\Http\Response;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrGenerator;

class QrCodeDownloadController extends Controller
{
    public function __invoke(QrCode $qrCode): Response
    {
        $url = $qrCode->menuUrl();
        $png = QrGenerator::format('png')->size(400)->generate($url);
        $filename = 'qr-'.preg_replace('/[^a-z0-9\-]+/i', '-', $qrCode->label).'.png';

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
