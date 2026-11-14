<?php

namespace App\Http\Controllers\Panel;

use App\Enums\LessonType;
use App\Http\Controllers\Controller;
use App\Http\Requests\LessonRequest;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\LessonService;
use DomainException;
use Illuminate\Http\Request;
use Mews\Purifier\Facades\Purifier;

class LessonController extends Controller
{
    public function edit(Request $request, Course $course, Lesson $lesson)
    {
        $this->authorize('update', $course);

        return view('panel.lessons.edit', [
            'course' => $course,
            'lesson' => $lesson->load('resources'),
            'prefix' => $request->routeIs('admin.*') ? 'admin' : 'instructor',
            'types' => collect(LessonType::cases())->mapWithKeys(fn ($t) => [$t->value => $t->label()]),
        ]);
    }

    public function update(LessonRequest $request, Course $course, Lesson $lesson, LessonService $lessons)
    {
        $data = $request->validated();
        $wantsPublish = $data['is_published'];
        unset($data['is_published']);

        $data['text_content'] = isset($data['text_content'])
            ? Purifier::clean($data['text_content'])
            : null;

        $lesson->update($data);

        if (! $wantsPublish) {
            $lessons->unpublish($lesson);

            return back()->with('status', 'Somo limehifadhiwa.');
        }

        try {
            $lessons->publish($lesson);
        } catch (DomainException $e) {
            $lessons->unpublish($lesson); // somo lililochapishwa lazima liwe kamili

            return back()->with('error', 'Mabadiliko yamehifadhiwa, lakini somo liko rasimu. ' . $e->getMessage());
        }

        return back()->with('status', 'Somo limehifadhiwa na kuchapishwa.');
    }
}