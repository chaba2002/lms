<?php

namespace App\Services;

use App\Enums\CourseStatus;
use App\Models\Course;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Mews\Purifier\Facades\Purifier;

class CourseService
{
    public function create(array $data, ?UploadedFile $thumbnail = null): Course
    {
        return DB::transaction(function () use ($data, $thumbnail) {
            $course = Course::create($this->clean($data) + ['status' => CourseStatus::Draft]);
            $this->syncThumbnail($course, $thumbnail);

            return $course;
        });
    }

    public function update(Course $course, array $data, ?UploadedFile $thumbnail = null): Course
    {
        return DB::transaction(function () use ($course, $data, $thumbnail) {
            $course->update($this->clean($data));
            $this->syncThumbnail($course, $thumbnail);

            return $course;
        });
    }

    /** Orodha ya vigezo vya kuchapisha: ['Maelezo ya kigezo' => true/false] */
    public function checklist(Course $course): array
    {
        return [
            'Jina la kozi' => filled($course->title),
            'Kundi' => $course->category_id !== null,
            'Maelezo (angalau herufi 50)' => mb_strlen(trim(strip_tags((string) $course->description))) >= 50,
            'Picha ya jalada' => $course->hasMedia('thumbnail'),
            'Angalau somo moja lililochapishwa' => $course->lessons()->where('is_published', true)->exists(),
            'Bei sahihi' => $course->is_free
                || ($course->price > 0 && ($course->discount_price === null || $course->discount_price < $course->price)),
            // Hatua ya 5: 'Angalau somo moja lililochapishwa' => $course->lessons()->where('is_published', true)->exists(),
        ];
    }

    public function submitForReview(Course $course): void
    {
        $this->ensureStatus($course, [CourseStatus::Draft]);
        $this->ensureReady($course);
        $course->update(['status' => CourseStatus::PendingReview]);
    }

    public function publish(Course $course): void
    {
        $this->ensureStatus($course, [CourseStatus::Draft, CourseStatus::PendingReview, CourseStatus::Archived]);
        $this->ensureReady($course);
        $course->update([
            'status' => CourseStatus::Published,
            'published_at' => $course->published_at ?? now(),
        ]);
    }

    public function returnToDraft(Course $course): void
    {
        $this->ensureStatus($course, [CourseStatus::PendingReview, CourseStatus::Published, CourseStatus::Archived]);

        if ($course->status !== CourseStatus::PendingReview && $course->enrollments()->exists()) {
            throw new DomainException('Kozi hii ina wanafunzi. Itumie Archive badala ya kuirudisha kuwa rasimu.');
        }

        $course->update(['status' => CourseStatus::Draft]);
    }

    public function archive(Course $course): void
    {
        $this->ensureStatus($course, [CourseStatus::Published]);
        $course->update(['status' => CourseStatus::Archived]);
    }

    private function ensureStatus(Course $course, array $allowed): void
    {
        if (! in_array($course->status, $allowed, true)) {
            throw new DomainException('Hatua hii hairuhusiwi kwa hali ya sasa ya kozi.');
        }
    }

    private function ensureReady(Course $course): void
    {
        $missing = array_keys(array_filter($this->checklist($course), fn ($ok) => ! $ok));

        if ($missing) {
            throw new DomainException('Kozi bado haijakamilika: ' . implode(', ', $missing) . '.');
        }
    }

    private function clean(array $data): array
    {
        if (isset($data['description'])) {
            $data['description'] = Purifier::clean($data['description']);
        }

        if (! empty($data['is_free'])) {
            $data['price'] = 0;
            $data['discount_price'] = null;
        }

        unset($data['thumbnail']);

        return $data;
    }

    private function syncThumbnail(Course $course, ?UploadedFile $file): void
    {
        if ($file) {
            $course->addMedia($file)->toMediaCollection('thumbnail');
        }
    }
}