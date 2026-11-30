<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use DomainException;
use App\Services\EnrollmentService;
use App\Support\PhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $status = $request->query('status');
        $source = $request->query('source');

        $enrollments = Enrollment::query()
            ->with(['user', 'course'])
            ->whereHas('user')->whereHas('course')
            ->when($q !== '', function ($qb) use ($q) {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $digits = ltrim(preg_replace('/\D+/', '', $q), '0');

                $qb->whereHas('user', function ($u) use ($like, $digits) {
                    $u->where('name', 'like', $like);
                    if ($digits !== '') {
                        $u->orWhere('phone', 'like', '%'.$digits.'%');
                    }
                });
            })
            ->when($request->filled('course') && ctype_digit((string) $request->query('course')), fn ($qb) => $qb->where('course_id', $request->query('course')))
            ->when($status === 'active', fn ($qb) => $qb->active())
            ->when($status === 'cancelled', fn ($qb) => $qb->where('status', 'cancelled'))
            ->when($status === 'expired', fn ($qb) => $qb->where('status', 'active')->where('expires_at', '<=', now()))
            ->when(in_array($source, ['manual', 'free', 'purchase'], true), fn ($qb) => $qb->where('source', $source))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.enrollments.index', [
            'enrollments' => $enrollments,
            'courses' => Course::orderBy('title')->pluck('title', 'id'),
        ]);
    }

    public function create()
    {
        return view('admin.enrollments.create', [
            'courses' => Course::published()->orderBy('title')->pluck('title', 'id'),
        ]);
    }

    /** Mwandikishe mwanafunzi kwa namba yake ya simu. */
    public function store(Request $request, EnrollmentService $enrollments)
    {
        $request->merge(['phone' => PhoneNumber::normalize($request->input('phone'))]);

        $data = $request->validate([
            'phone' => ['required', 'regex:/^255[67]\d{8}$/'],
            'course_id' => ['required', Rule::exists('courses', 'id')->where('status', 'published')->whereNull('deleted_at')],
        ], [
            'phone.regex' => 'Weka namba sahihi ya simu.',
            'course_id.exists' => 'Kozi iliyochaguliwa si sahihi.',
        ]);

        $student = User::role('student')->where('phone', $data['phone'])->first();

        if (! $student) {
            return back()->withInput()->withErrors(['phone' => 'Hakuna mwanafunzi mwenye namba hii.']);
        }

        $course = Course::findOrFail($data['course_id']);
        $enrollments->enroll($student, $course, 'manual');

        return redirect()->route('admin.enrollments.index')
            ->with('status', "{$student->name} ameandikishwa kwenye \"{$course->title}\".");
    }

    /** Badilisha muda wa kufikia (tupu = maisha yote) na uifungue tena. */
    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate(['expires_at' => ['nullable', 'date', 'after:today']]);

        $enrollment->update([
            'status' => 'active',
            'expires_at' => filled($data['expires_at'] ?? null) ? Carbon::parse($data['expires_at'])->endOfDay() : null,
        ]);

        return back()->with('status', 'Muda wa kufikia umebadilishwa.');
    }

    /** Inaghairi (maendeleo yanabaki). */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->update(['status' => 'cancelled']);

        return back()->with('status', 'Uandikishaji umeghairiwa.');
    }

    public function extend(Request $request, Enrollment $enrollment, EnrollmentService $service)
{
    $data = $request->validate([
        'days' => ['nullable', 'integer', 'between:1,3650', 'required_without:lifetime'],
        'lifetime' => ['nullable', 'boolean'],
        'note' => ['required', 'string', 'min:5', 'max:300'],
    ]);

    try {
        $request->boolean('lifetime')
            ? $service->makeLifetime($enrollment, $request->user(), $data['note'])
            : $service->extend($enrollment, (int) $data['days'], $request->user(), $data['note']);
    } catch (DomainException $e) {
        return back()->with('error', $e->getMessage());
    }

    return back()->with('status', 'Muda wa mwanafunzi umebadilishwa.');
}
}
