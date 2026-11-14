<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AccountRequest;
use App\Models\Course;
use App\Models\User;
use App\Services\ProgressService;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    private function ensureStudent(User $student): void
    {
        abort_unless($student->hasRole('student'), 404);
    }

    public function index(Request $request)
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $status = $request->query('status');

        $students = User::role('student')
            ->withCount(['enrollments' => fn ($e) => $e->where('status', 'active')])
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . addcslashes($q, '%_\\') . '%';
                $digits = ltrim(preg_replace('/\D+/', '', $q), '0'); // 0712... → 712... (simu zimehifadhiwa kama 255712...)

                $query->where(function ($w) use ($like, $digits) {
                    $w->where('name', 'like', $like)->orWhere('email', 'like', $like);

                    if ($digits !== '') {
                        $w->orWhere('phone', 'like', '%' . $digits . '%');
                    }
                });
            })
            ->when(in_array($status, ['active', 'blocked'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    public function show(User $student, ProgressService $progress)
    {
        $this->ensureStudent($student);

        $enrollments = $student->enrollments()->whereHas('course')->with('course')->latest()->get();
        $summaries = $progress->summaries($student, $enrollments->pluck('course_id')->all());

        $activeCourseIds = $enrollments->filter->isActive()->pluck('course_id');

        return view('admin.students.show', [
            'student' => $student,
            'enrollments' => $enrollments,
            'summaries' => $summaries,
            'availableCourses' => Course::published()->whereNotIn('id', $activeCourseIds)->orderBy('title')->pluck('title', 'id'),
        ]);
    }

    public function edit(User $student)
    {
        $this->ensureStudent($student);

        return view('admin.students.edit', ['account' => $student]);
    }

    public function update(AccountRequest $request, User $student)
    {
        $this->ensureStudent($student);

        $data = $request->validated();
        $phoneChanged = $data['phone'] !== $student->phone;

        $student->fill([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => filled($data['email'] ?? null) ? strtolower($data['email']) : null,
        ]);

        if ($phoneChanged) {
            $student->phone_verified_at = null; // lazima athibitishe namba mpya
        }

        $student->save();

        return redirect()->route('admin.students.show', $student)->with('status', 'Taarifa zimehifadhiwa.');
    }
}