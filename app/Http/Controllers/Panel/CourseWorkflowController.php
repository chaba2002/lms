<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Enums\CourseStatus;
use App\Models\User;
use App\Services\Sms\SmsGateway;
use App\Services\CourseService;
use DomainException;

class CourseWorkflowController extends Controller
{
    public function __construct(private CourseService $courses) {}

    public function submit(Course $course)
{
    $response = $this->run($course, 'submitForReview', 'Kozi imewasilishwa kwa ukaguzi.');

    if ($course->fresh()->status === CourseStatus::PendingReview) {
        $title = $course->title;
        $phones = User::role(['admin', 'super-admin'])->pluck('phone')->filter()->all();

        dispatch(function () use ($title, $phones) {
            foreach ($phones as $phone) {
                try {
                    app(SmsGateway::class)->send($phone, "Kozi mpya inasubiri ukaguzi: {$title}");
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        })->afterResponse();
    }

    return $response;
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