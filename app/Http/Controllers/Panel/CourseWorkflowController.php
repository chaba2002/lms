<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\CourseService;
use DomainException;

class CourseWorkflowController extends Controller
{
    public function __construct(private CourseService $courses) {}

    public function submit(Course $course)
    {
        return $this->run($course, 'submitForReview', 'Kozi imewasilishwa kwa ukaguzi.');
    }

    public function publish(Course $course)
    {
        return $this->run($course, 'publish', 'Kozi imechapishwa.');
    }

    public function draft(Course $course)
    {
        return $this->run($course, 'returnToDraft', 'Kozi imerudishwa kuwa rasimu.');
    }

    public function archive(Course $course)
    {
        return $this->run($course, 'archive', 'Kozi imehifadhiwa (archived).');
    }

    private function run(Course $course, string $action, string $message)
    {
        $this->authorize($action, $course); // jina la ability = jina la method ya service

        try {
            $this->courses->{$action}($course);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', $message);
    }
}