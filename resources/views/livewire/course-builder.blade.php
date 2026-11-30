<div>
    @if($flash)
        <div class="alert alert-{{ $flashType }}" role="alert">{{ $flash }}</div>
    @endif

    <div class="d-flex flex-column gap-3" data-sortable="modules" data-handle=".module-handle">
        @forelse($this->modules as $module)
            <div class="card" data-id="{{ $module->id }}" wire:key="module-{{ $module->id }}">
                <div class="card-header">
                    <i class="ti ti-grip-vertical module-handle text-secondary me-2" style="cursor: grab"></i>

                    @if($editingModuleId === $module->id)
                        <form wire:submit="saveModule" class="d-flex gap-2 flex-fill">
                            <div class="flex-fill">
                                <input type="text" wire:model="editingModuleTitle" class="form-control form-control-sm" autofocus>
                                @error('editingModuleTitle')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>
                            <button class="btn btn-sm btn-primary">Hifadhi</button>
                            <button type="button" wire:click="cancelEdit" class="btn btn-sm">Ghairi</button>
                        </form>
                    @else
                        <h3 class="card-title">{{ $module->title }}</h3>
                        <div class="card-actions">
                            <button type="button" wire:click="editModule({{ $module->id }})"
                                    class="btn btn-sm btn-outline-primary">Badilisha jina</button>
                            <button type="button" wire:click="deleteModule({{ $module->id }})"
                                    wire:confirm="Futa moduli hii pamoja na masomo yake yote?"
                                    class="btn btn-sm btn-outline-danger">Futa</button>
                        </div>
                    @endif
                </div>

                <div class="list-group list-group-flush" data-sortable="lessons" data-group="lessons"
                     data-handle=".lesson-handle" data-module-id="{{ $module->id }}" style="min-height: 3rem">
                    @foreach($module->lessons as $lesson)
                        <div class="list-group-item d-flex align-items-center gap-2"
                             data-id="{{ $lesson->id }}" wire:key="lesson-{{ $lesson->id }}">
                            <i class="ti ti-grip-vertical lesson-handle text-secondary" style="cursor: grab"></i>
                            <i class="ti ti-{{ $lesson->content_type->icon() }} text-secondary"></i>

                            <a href="{{ route($prefix . '.courses.lessons.edit', [$module->course_id, $lesson->id]) }}"
                               class="flex-fill text-reset">{{ $lesson->title }}</a>

                            @if($lesson->is_preview)
                                <span class="badge bg-azure-lt">Preview ya bure</span>
                            @endif

                            <button type="button" wire:click="togglePublish({{ $lesson->id }})"
                                    class="badge border-0 {{ $lesson->is_published ? 'bg-green-lt' : 'bg-secondary-lt' }}"
                                    title="Bonyeza kubadilisha">
                                {{ $lesson->is_published ? 'Imechapishwa' : 'Rasimu' }}
                            </button>

                            @php($q = $lesson->quizzes->first())
                            <a href="{{ $q
                                    ? route($prefix . '.courses.quizzes.edit', [$module->course_id, $q->id])
                                    : route($prefix . '.courses.quizzes.create', [$module->course_id, 'lesson' => $lesson->id]) }}"
                               class="btn btn-sm">
                                <i class="ti ti-clipboard-check me-1"></i>{{ $q ? 'Mtihani' : 'Ongeza mtihani' }}
                            </a>

                            <button type="button" wire:click="deleteLesson({{ $lesson->id }})"
                                    wire:confirm="Futa somo hili?"
                                    class="btn btn-sm btn-icon btn-outline-danger"><i class="ti ti-trash"></i></button>
                        </div>
                    @endforeach

                    @if($module->lessons->isEmpty())
                        <div class="list-group-item text-secondary small" wire:key="empty-{{ $module->id }}">
                            Hakuna masomo. Ongeza somo au buruta lililopo hapa.
                        </div>
                    @endif
                </div>

                <div class="card-footer">
                    @if($addingLessonModuleId === $module->id)
                        <form wire:submit="addLesson" class="row g-2">
                            <div class="col-md-6">
                                <input type="text" wire:model="newLessonTitle" class="form-control" placeholder="Jina la somo" autofocus>
                                @error('newLessonTitle')<div class="text-danger small">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <select wire:model="newLessonType" class="form-select">
                                    @foreach(\App\Enums\LessonType::cases() as $type)
                                        <option value="{{ $type->value }}">{{ $type->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 d-flex gap-2">
                                <button class="btn btn-primary">Ongeza</button>
                                <button type="button" wire:click="$set('addingLessonModuleId', null)" class="btn">Ghairi</button>
                            </div>
                        </form>
                    @else
                        <button type="button" wire:click="openAddLesson({{ $module->id }})"
                                class="btn btn-sm btn-outline-primary">
                            <i class="ti ti-plus me-1"></i> Ongeza somo
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="card"><div class="card-body text-center text-secondary py-4">
                Hakuna moduli bado. Anza kwa kuongeza moduli ya kwanza hapa chini.
            </div></div>
        @endforelse
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <form wire:submit="addModule" class="row g-2">
                <div class="col-md-9">
                    <input type="text" wire:model="newModuleTitle" class="form-control" placeholder="Jina la moduli mpya (mfano: Utangulizi)">
                    @error('newModuleTitle')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100"><i class="ti ti-plus me-1"></i> Ongeza moduli</button>
                </div>
            </form>
        </div>
    </div>
</div>