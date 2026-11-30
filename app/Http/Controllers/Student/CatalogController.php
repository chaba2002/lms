<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $courses = Course::published()
            ->with(['category', 'instructor', 'media'])
            ->when($q !== '', fn ($query) => $query->where(
                fn ($w) => $w->where('title', 'like', $like)->orWhere('short_description', 'like', $like)
            ))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when($request->query('price') === 'free', fn ($query) => $query->where('is_free', true))
            ->when($request->query('price') === 'paid', fn ($query) => $query->where('is_free', false))
            ->orderByDesc('is_featured')
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('student.catalog.index', [
            'courses' => $courses,
            'categories' => Category::active()->orderBy('name')->pluck('name', 'id'),
            'ownedIds' => Enrollment::where('user_id', $request->user()->id)
                ->where('status', '!=', 'cancelled')->pluck('course_id'),
        ]);
    }
}