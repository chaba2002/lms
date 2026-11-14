<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\CatalogService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Request $request, Category $category, CatalogService $catalog)
    {
        abort_unless($category->is_active, 404);

        return view('frontend.categories.show', [
            'category' => $category,
            'courses' => $catalog->search($request, $category),
            'sorts' => CatalogService::SORTS,
        ]);
    }
}