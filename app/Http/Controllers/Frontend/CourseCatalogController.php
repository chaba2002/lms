<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Services\CatalogService;
use App\Services\EnrollmentService;
use DomainException;
use Illuminate\Http\Request;

class CourseCatalogController extends Controller
{
    public function index(Request $request, CatalogService $catalog)
    {
        $slug = $request->query('category');
        $category = is_string($slug) ? Category::active()->where('slug', $slug)->first() : null;

        return view('frontend.courses.index', [
            'courses' => $catalog->search($request, $category),
            'categories' => Category::active()->orderBy('sort_order')->orderBy('name')->get(),
            'sorts' => CatalogService::SORTS,
        ]);
    }

    public function show(Request $request, Course $course, CatalogService $catalog, EnrollmentService $enrollments)
    {
        $user = $request->user();
        $isPublic = $course->isPubliclyVisible();

        // Kozi isiyochapishwa inaonekana na wafanyakazi wenye ruhusa tu (kama preview)
        abort_unless($isPublic || $user?->can('update', $course), 404);

        $course->load(['category', 'instructor', 'media']);

        $modules = $course->modules()
            ->with(['lessons' => fn ($q) => $q->where('is_published', true)->orderBy('sort_order')])
            ->get()
            ->filter(fn ($m) => $m->lessons->isNotEmpty())
            ->values();

        $lessons = $modules->flatMap(fn ($m) => $m->lessons);

        $state = match (true) {
            $user === null => 'guest',
            ! $user->hasRole('student') => 'staff',
            $enrollments->hasAccess($user, $course) => 'enrolled',
            default => 'student',
        };

        return view('frontend.courses.show', [
            'course' => $course,
            'isPublic' => $isPublic,
            'modules' => $modules,
            'reviews' => $course->reviews()->published()->with('user:id,name')->latest()->limit(10)->get(),
            'rating' => [
                'avg' => round((float) $course->reviews()->published()->avg('rating'), 1),
                'count' => $course->reviews()->published()->count(),
            ],
            'stats' => [
                'lessons' => $lessons->count(),
                'minutes' => (int) ceil($lessons->sum('video_duration') / 60),
                'students' => $course->enrollments()->where('status', '!=', 'cancelled')->count(),
            ],
            'related' => $catalog->related($course),
            'state' => $state,
        ]);
    }

    /** Guest anabonyeza "Jisajili/Ingia": kumbuka kozi, kisha mpeleke kwenye login/register. */
    public function start(Request $request, Course $course)
    {
        abort_unless($course->isPubliclyVisible(), 404);

        if ($request->user()) {
            return redirect()->route('courses.show', $course);
        }

        session()->put('url.intended', route('courses.show', $course));

        return redirect()->route($request->query('to') === 'login' ? 'login' : 'register');
    }

    /** Kujiunga na kozi ya BURE. Kozi za kulipia zinapitia checkout (Hatua ya 7). */
    public function enroll(Request $request, Course $course, EnrollmentService $enrollments)
    {
        abort_unless($course->isPubliclyVisible(), 404);

        try {
            $enrollments->enrollFree($request->user(), $course);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('student.learn.resume', $course)
            ->with('status', 'Karibu! Umejiunga na kozi.');
    }
}
