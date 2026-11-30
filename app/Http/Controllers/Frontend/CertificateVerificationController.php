<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateVerificationController extends Controller
{
    public function index()
    {
        return view('frontend.certificates.verify', ['state' => null]);
    }

    public function lookup(Request $request)
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:60']], ['code.required' => 'Weka namba ya cheti.']);

        return redirect()->route('certificates.verify.show', trim($data['code']));
    }

    public function show(string $code)
    {
        $code = trim($code);

        $certificate = Certificate::where('certificate_number', strtoupper($code))
            ->orWhere('verification_token', $code)
            ->first();

        return view('frontend.certificates.verify', [
            'code' => $code,
            'certificate' => $certificate,
            'state' => ! $certificate ? 'notfound' : ($certificate->isValid() ? 'valid' : 'revoked'),
        ]);
    }
}
