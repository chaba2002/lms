<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\VideoService;
use DomainException;
use Illuminate\Http\Request;
use Throwable;

class LessonVideoController extends Controller
{
    public function prepare(Request $request, Course $course, Lesson $lesson, VideoService $videos)
    {
        $this->authorize('update', $course);

        $data = $request->validate(['filename' => ['required', 'string', 'max:255']]);

        try {
            return response()->json($videos->prepareUpload($lesson, $data['filename']));
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Imeshindwa kuwasiliana na Bunny. Angalia mipangilio ya BUNNY_* kwenye .env.',
            ], 422);
        }
    }

    public function status(Course $course, Lesson $lesson, VideoService $videos)
    {
        $this->authorize('update', $course);

        try {
            $details = $videos->refreshStatus($lesson);
        } catch (Throwable $e) {
            report($e);
            $details = ['status' => $lesson->video_status ?? 'processing'];
        }

        return response()->json(['status' => $details['status']]);
    }

    public function link(Request $request, Course $course, Lesson $lesson, VideoService $videos)
    {
        $this->authorize('update', $course);

        $data = $request->validate(['url' => ['required', 'url', 'max:500']]);

        try {
            $videos->attachYoutube($lesson, $data['url']);
        } catch (DomainException $e) {
            return back()->withErrors(['url' => $e->getMessage()]);
        }

        return back()->with('status', 'Link ya video imewekwa.');
    }

    public function destroy(Course $course, Lesson $lesson, VideoService $videos)
    {
        $this->authorize('update', $course);

        $videos->discard($lesson);

        return back()->with('status', 'Video imeondolewa.');
    }
}