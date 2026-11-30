<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Services\CertificateService;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        return view('student.certificates.index', [
            'certificates' => Certificate::where('user_id', $request->user()->id)->latest('issued_at')->get(),
        ]);
    }

    public function download(Request $request, Certificate $certificate, CertificateService $certificates)
    {
        abort_unless($certificate->user_id === $request->user()->id && $certificate->isValid(), 404);

        return $certificates->pdf($certificate)->download("cheti-{$certificate->certificate_number}.pdf");
    }
}
