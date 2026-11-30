<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use App\Services\CertificateService;
use App\Support\PhoneNumber;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $status = $request->query('status');

        $certificates = Certificate::query()
            ->when($q !== '', function ($qb) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $qb->where(fn ($w) => $w->where('certificate_number', 'like', $like)
                    ->orWhere('student_name', 'like', $like)
                    ->orWhere('course_title', 'like', $like));
            })
            ->when($status === 'valid', fn ($qb) => $qb->whereNull('revoked_at'))
            ->when($status === 'revoked', fn ($qb) => $qb->whereNotNull('revoked_at'))
            ->latest('issued_at')->paginate(25)->withQueryString();

        return view('admin.certificates.index', [
            'certificates' => $certificates,
            'courses' => Course::where('certificate_enabled', true)->orderBy('title')->pluck('title', 'id'),
        ]);
    }

    /** Toa cheti kwa mkono (hiari: kuvuka masharti, kwa maelezo yanayorekodiwa). */
    public function store(Request $request, CertificateService $certificates)
    {
        $request->merge(['phone' => PhoneNumber::normalize($request->input('phone'))]);

        $data = $request->validate([
            'phone' => ['required', 'regex:/^255[67]\d{8}$/'],
            'course_id' => ['required', 'exists:courses,id'],
            'note' => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'phone.regex' => 'Weka namba sahihi ya simu.',
            'note.min' => 'Eleza sababu ya kutoa cheti kwa mkono (angalau herufi 10).',
        ]);

        $student = User::role('student')->where('phone', $data['phone'])->first();

        if (! $student) {
            return back()->withInput()->withErrors(['phone' => 'Hakuna mwanafunzi mwenye namba hii.']);
        }

        $course = Course::findOrFail($data['course_id']);

        if (Certificate::where('user_id', $student->id)->where('course_id', $course->id)->exists()) {
            return back()->withInput()->with('error', 'Mwanafunzi tayari ana cheti cha kozi hii (huenda kimebatilishwa; tumia "Rudisha").');
        }

        if (! $request->boolean('force')) {
            $result = $certificates->eligibility($student, $course);

            if (! $result['eligible']) {
                $missing = implode(', ', array_keys(array_filter($result['checks'], fn ($ok) => ! $ok)));

                return back()->withInput()->with('error', "Hajatimiza masharti: {$missing}. Washa \"Toa hata kama hajatimiza masharti\" ukitaka kuvuka.");
            }
        }

        $certificates->issue($student, $course, $request->user(), $data['note']);

        return back()->with('status', "Cheti cha {$student->name} kimetolewa.");
    }

    public function download(Certificate $certificate, CertificateService $certificates)
    {
        return $certificates->pdf($certificate)->download("cheti-{$certificate->certificate_number}.pdf");
    }

    public function revoke(Request $request, Certificate $certificate)
    {
        $data = $request->validate(
            ['reason' => ['required', 'string', 'min:10', 'max:500']],
            ['reason.min' => 'Eleza sababu ya kubatilisha (angalau herufi 10).'],
        );

        $certificate->update([
            'revoked_at' => now(),
            'revoked_reason' => $data['reason'],
            'revoked_by' => $request->user()->id,
        ]);

        return back()->with('status', 'Cheti kimebatilishwa. Ukurasa wa kuhakiki sasa unakionyesha kama batili.');
    }

    public function restore(Certificate $certificate)
    {
        $certificate->update(['revoked_at' => null, 'revoked_reason' => null, 'revoked_by' => null]);

        return back()->with('status', 'Cheti kimerudishwa.');
    }
}
