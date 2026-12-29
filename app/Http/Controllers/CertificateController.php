<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;

class CertificateController extends Controller
{
    public function download(Certificate $certificate)
    {
        abort_unless($certificate->user_id === Auth::id(), 403);

        $certificate->load(['course.teacher', 'user']);

        $html = view('certificates.pdf', [
            'certificate' => $certificate,
        ])->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L', // landscape — certificates read wider than tall
            'margin_left' => 0,
            'margin_right' => 0,
            'margin_top' => 0,
            'margin_bottom' => 0,
            'autoScriptToLang' => true, // auto-detects Arabic runs and switches font/shaping
            'autoLangToFont' => true,
        ]);

        $mpdf->WriteHTML($html);

        $filename = 'شهادة-'.$certificate->certificate_number.'.pdf';
        $asciiFallback = 'certificate-'.$certificate->certificate_number.'.pdf';

        return response($mpdf->Output('', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$asciiFallback.'"; filename*=UTF-8\'\''.rawurlencode($filename),
        ]);
    }
}
