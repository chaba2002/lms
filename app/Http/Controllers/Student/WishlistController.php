<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $courses = $request->user()->wishlist()
            ->published()
            ->withCount(['enrollments' => fn ($q) => $q->where('status', '!=', 'cancelled')])
            ->withAvg(['reviews as rating_avg' => fn ($q) => $q->where('status', 'visible')], 'rating')
            ->withCount(['reviews as rating_count' => fn ($q) => $q->where('status', 'visible')])
            ->latest('wishlists.created_at')
            ->paginate(12);

        return view('student.wishlist', compact('courses'));
    }

    public function toggle(Request $request, Course $course)
    {
        $changes = $request->user()->wishlist()->toggle($course->id);
        $added = count($changes['attached']) > 0;

        return back()->with('status', $added
            ? 'Kozi imeongezwa kwenye orodha yako ya kuipenda.'
            : 'Kozi imeondolewa kwenye orodha yako.');
    }
}