<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\CatalogService;

class HomeController extends Controller
{
    public function index(CatalogService $catalog)
    {
        $featured = $catalog->featured(6);

        return view('frontend.home', [
            'featured' => $featured,
            'latest' => $catalog->latest(6, $featured->pluck('id')->all()),
            'categories' => Category::active()
                ->withCount(['courses as published_courses_count' => fn ($q) => $q->published()])
                ->orderBy('sort_order')->orderBy('name')
                ->get()
                ->filter(fn ($c) => $c->published_courses_count > 0)
                ->values(),
        ]);
    }
}