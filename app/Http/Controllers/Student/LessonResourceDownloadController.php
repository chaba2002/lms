<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LessonResource;
use Illuminate\Support\Facades\Storage;

class LessonResourceDownloadController extends Controller
{
    public function __invoke(LessonResource $resource)
    {
        $this->authorize('view', $resource->lesson);

        abort_unless(Storage::disk('local')->exists($resource->path), 404);

        return Storage::disk('local')->download($resource->path, $resource->original_name);
    }
}