<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $rating = $request->query('rating');

        return view('admin.reviews.index', [
            'reviews' => Review::with(['user', 'course'])
                ->when(in_array($status, ['published', 'hidden'], true), fn ($q) => $q->where('status', $status))
                ->when(in_array($rating, ['1', '2', '3', '4', '5'], true), fn ($q) => $q->where('rating', $rating))
                ->when(ctype_digit((string) $request->query('course')), fn ($q) => $q->where('course_id', $request->query('course')))
                ->latest()->paginate(25)->withQueryString(),
            'courses' => Course::orderBy('title')->pluck('title', 'id'),
        ]);
    }

    /** Badilisha kati ya "imechapishwa" na "imefichwa". */
    public function update(Review $review)
    {
        $review->update(['status' => $review->status === 'published' ? 'hidden' : 'published']);

        return back()->with('status', $review->status === 'hidden' ? 'Maoni yamefichwa.' : 'Maoni yamechapishwa.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('status', 'Maoni yamefutwa.');
    }
}
