<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonResource;
use Illuminate\Http\Request;

class LessonResourceController extends Controller
{
    public function store(Request $request, Course $course, Lesson $lesson)
    {
        $this->authorize('update', $course);

        $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png', 'max:20480'],
        ]);

        $file = $request->file('file');

        $lesson->resources()->create([
            'title' => $request->input('title') ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'path' => $file->store("lesson-resources/{$lesson->id}", 'local'), // private
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'sort_order' => ($lesson->resources()->max('sort_order') ?? -1) + 1,
        ]);

        return back()->with('status', 'Faili limepakiwa.');
    }

    public function destroy(Course $course, Lesson $lesson, LessonResource $resource)
    {
        $this->authorize('update', $course);

        $resource->delete(); // faili linafutwa kupitia model event

        return back()->with('status', 'Faili limefutwa.');
    }
}