<?php

namespace App\Livewire;

use App\Enums\LessonType;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Services\LessonService;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

class CourseBuilder extends Component
{
    #[Locked]
    public int $courseId;

    #[Locked]
    public string $prefix = 'admin';

    public string $newModuleTitle = '';

    public ?int $editingModuleId = null;
    public string $editingModuleTitle = '';

    public ?int $addingLessonModuleId = null;
    public string $newLessonTitle = '';
    public string $newLessonType = 'video';

    public ?string $flash = null;
    public string $flashType = 'success';

    public function mount(Course $course, string $prefix): void
    {
        Gate::authorize('update', $course);

        $this->courseId = $course->id;
        $this->prefix = $prefix;
    }

    // Maombi ya Livewire (/livewire/update) HAYAPITII kwenye middleware ya routes zetu
    // (role, 2fa), kwa hiyo tunahakiki ruhusa kila ombi.
    public function hydrate(): void
    {
        Gate::authorize('update', Course::findOrFail($this->courseId));
    }

    #[Computed]
    public function modules()
    {
        return CourseModule::where('course_id', $this->courseId)
            ->with('lessons')
            ->orderBy('sort_order')
            ->get();
    }

    private function course(): Course
    {
        $this->flash = null;

        return Course::findOrFail($this->courseId);
    }

    private function moduleOf(int $id): CourseModule
    {
        return $this->course()->modules()->findOrFail($id);
    }

    private function lessonOf(int $id): Lesson
    {
        $this->flash = null;

        return Lesson::where('course_id', $this->courseId)->findOrFail($id);
    }

    private function notify(string $type, string $message): void
    {
        $this->flashType = $type;
        $this->flash = $message;
    }

    // ---------- Moduli ----------

    public function addModule(): void
    {
        $course = $this->course();

        $this->validate(
            ['newModuleTitle' => ['required', 'string', 'max:255']],
            ['newModuleTitle.required' => 'Weka jina la moduli.']
        );

        $course->modules()->create([
            'title' => trim($this->newModuleTitle),
            'sort_order' => ($course->modules()->max('sort_order') ?? -1) + 1,
        ]);

        $this->reset('newModuleTitle');
    }

    public function editModule(int $moduleId): void
    {
        $module = $this->moduleOf($moduleId);

        $this->editingModuleId = $module->id;
        $this->editingModuleTitle = $module->title;
    }

    public function saveModule(): void
    {
        $module = $this->moduleOf((int) $this->editingModuleId);

        $this->validate(
            ['editingModuleTitle' => ['required', 'string', 'max:255']],
            ['editingModuleTitle.required' => 'Jina la moduli haliwezi kuwa tupu.']
        );

        $module->update(['title' => trim($this->editingModuleTitle)]);

        $this->cancelEdit();
    }

    public function cancelEdit(): void
    {
        $this->reset('editingModuleId', 'editingModuleTitle');
        $this->resetErrorBag();
    }

    public function deleteModule(int $moduleId): void
    {
        $module = $this->moduleOf($moduleId);

        DB::transaction(function () use ($module) {
            $module->lessons->each->delete(); // inaita model events (video + mafaili)
            $module->delete();
        });

        $this->notify('success', 'Moduli imefutwa.');
    }

    // ---------- Masomo ----------

    public function openAddLesson(int $moduleId): void
    {
        $this->moduleOf($moduleId);

        $this->addingLessonModuleId = $moduleId;
        $this->newLessonTitle = '';
        $this->newLessonType = 'video';
        $this->resetErrorBag();
    }

    public function addLesson()
    {
        $module = $this->moduleOf((int) $this->addingLessonModuleId);

        $this->validate([
            'newLessonTitle' => ['required', 'string', 'max:255'],
            'newLessonType' => ['required', Rule::enum(LessonType::class)],
        ], ['newLessonTitle.required' => 'Weka jina la somo.']);

        $lesson = $module->lessons()->create([
            'course_id' => $module->course_id,
            'title' => trim($this->newLessonTitle),
            'content_type' => $this->newLessonType,
            'sort_order' => ($module->lessons()->max('sort_order') ?? -1) + 1,
        ]);

        // Peleka moja kwa moja kwenye ukurasa wa kuhariri somo (video, maandishi, mafaili)
        return redirect()->route($this->prefix . '.courses.lessons.edit', [$module->course_id, $lesson->id]);
    }

    public function togglePublish(int $lessonId): void
    {
        $lesson = $this->lessonOf($lessonId);
        $service = app(LessonService::class);

        try {
            $lesson->is_published ? $service->unpublish($lesson) : $service->publish($lesson);
        } catch (DomainException $e) {
            $this->notify('danger', $lesson->title . ': ' . $e->getMessage());
        }
    }

    public function deleteLesson(int $lessonId): void
    {
        $this->lessonOf($lessonId)->delete();

        $this->notify('success', 'Somo limefutwa.');
    }

    // ---------- Kupanga (drag-and-drop) ----------

    public function reorderModules(array $ids): void
    {
        $course = $this->course();

        DB::transaction(function () use ($course, $ids) {
            foreach (array_values($ids) as $i => $id) {
                $course->modules()->whereKey((int) $id)->update(['sort_order' => $i]);
            }
        });
    }

    /** $lists = [['module_id' => 1, 'ids' => [5, 3, 9]], ...] */
    public function reorderLessons(array $lists): void
    {
        $course = $this->course();
        $moduleIds = $course->modules()->pluck('id')->all();

        DB::transaction(function () use ($course, $lists, $moduleIds) {
            foreach ($lists as $list) {
                $moduleId = (int) ($list['module_id'] ?? 0);

                if (! in_array($moduleId, $moduleIds, true)) continue;

                foreach (array_values($list['ids'] ?? []) as $i => $lessonId) {
                    $course->lessons()->whereKey((int) $lessonId)->update([
                        'course_module_id' => $moduleId,
                        'sort_order' => $i,
                    ]);
                }
            }
        });
    }

    public function render()
    {
        return view('livewire.course-builder');
    }
}