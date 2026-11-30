<?php

namespace App\Http\Controllers\Panel;

use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use App\Services\CourseService;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function __construct(private CourseService $courses) {}

    private function prefix(): string
    {
        return request()->routeIs('admin.*') ? 'admin' : 'instructor';
    }

    private function formData(Request $request, Course $course): array
    {
        return [
            'course' => $course,
            'prefix' => $this->prefix(),
            'categories' => Category::active()->orderBy('name')->pluck('name', 'id'),
            'levels' => collect(CourseLevel::cases())->mapWithKeys(fn ($l) => [$l->value => $l->label()]),
            'instructors' => $request->user()->isAdmin()
                ? User::role(['instructor', 'admin', 'super-admin'])->orderBy('name')->pluck('name', 'id')
                : collect(),
        ];
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Course::class);
        $user = $request->user();

        $courses = Course::query()
            ->with(['category', 'instructor', 'media'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('instructor_id', $user->id))
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->q . '%'))
            ->when(CourseStatus::tryFrom((string) $request->status), fn ($q, $s) => $q->where('status', $s))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('panels.courses.index', [
            'courses' => $courses,
            'prefix' => $this->prefix(),
            'statuses' => CourseStatus::cases(),
            'categories' => Category::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function create(Request $request)
    {
        $this->authorize('create', Course::class);

        return view('panels.courses.create', $this->formData($request, new Course));
    }

    public function store(CourseRequest $request)
    {
        $data = $request->validated();
          if ($request->user()->isAdmin()) {
        // admin anachagua mwalimu
            } else {
                $data['instructor_id'] = $request->user()->id;
                unset($data['is_featured']);
            }
        $data['instructor_id'] = $request->user()->isAdmin()
            ? $data['instructor_id']
            : $request->user()->id;

        $course = $this->courses->create($data, $request->file('thumbnail'));

        return redirect()
            ->route($this->prefix() . '.courses.edit', $course)
            ->with('status', 'Kozi imetengenezwa. Endelea kuiboresha.');
    }

    public function edit(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        return view('panels.courses.edit', $this->formData($request, $course->load('media')));
    }

    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();
         if (! $request->user()->isAdmin())
         {
            unset($data['instructor_id'], $data['is_featured']);

            // Bei inafungwa baada ya kozi kuondoka kwenye rasimu; admin pekee ndiye abadilishe
            if ($course->status !== CourseStatus::Draft) 
            {
                unset($data['price'], $data['discount_price'], $data['is_free']);
            }
        }

        if (! $request->user()->isAdmin()) {
            unset($data['instructor_id']);
        }

        $this->courses->update($course, $data, $request->file('thumbnail'));

        return back()->with('status', 'Mabadiliko yamehifadhiwa.');
    }

    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);

        // Hatua ya 7: zuia kufuta kozi yenye enrollments
        $course->delete(); // soft delete

        return redirect()->route($this->prefix() . '.courses.index')->with('status', 'Kozi imefutwa.');
    }
}