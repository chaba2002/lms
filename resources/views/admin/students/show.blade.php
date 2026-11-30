@extends('layouts.panel')
@section('title', $student->name)

@section('actions')
    <a href="{{ route('admin.students.index') }}" class="btn"><i class="ti ti-arrow-left me-1"></i> Rudi</a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h3 class="mb-1">{{ $student->name }}</h3>
                <span class="badge bg-{{ $student->status === 'active' ? 'green' : 'red' }}-lt mb-3">
                    {{ $student->status === 'active' ? 'Hai' : 'Amezuiwa' }}
                </span>
                <dl class="mb-0">
                    <dt>Simu</dt>
                    <dd>+{{ $student->phone }}
                        @if($student->hasVerifiedPhone())<i class="ti ti-circle-check text-success"></i>
                        @else<span class="badge bg-yellow-lt">Haijathibitishwa</span>@endif
                    </dd>
                    <dt>Barua pepe</dt><dd>{{ $student->email ?? '-' }}</dd>
                    <dt>Alijiunga</dt><dd class="mb-0">{{ $student->created_at->format('d/m/Y') }}</dd>
                </dl>
            </div>
            <div class="card-footer d-flex flex-wrap gap-2">
                @can('manage students')
                    <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-outline-primary">Hariri</a>

                    @if($student->status === 'active')
                        <form method="POST" action="{{ route('admin.users.block', $student) }}"
                              onsubmit="return confirm('Zuia akaunti ya {{ $student->name }}? Atatolewa mara moja.')">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger">Zuia</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.users.unblock', $student) }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-success">Fungua</button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('admin.users.reset-password', $student) }}"
                          onsubmit="return confirm('Weka nenosiri jipya la muda? Nenosiri la zamani halitafanya kazi tena.')">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary">Weka nenosiri upya</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Kozi alizoandikishwa</h3></div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Kozi</th><th>Maendeleo</th><th>Chanzo</th><th>Inaisha</th><th>Hali</th><th class="w-1"></th></tr></thead>
                    <tbody>
                    @forelse($enrollments as $e)
                        @php($s = $summaries[$e->course_id])
                        <tr>
                            <td>{{ $e->course->title }}</td>
                            <td style="min-width: 9rem">
                                <div class="progress progress-sm"><div class="progress-bar bg-green" style="width: {{ $s['percent'] }}%"></div></div>
                                <small class="text-secondary">{{ $s['done'] }}/{{ $s['total'] }} ({{ $s['percent'] }}%)</small>
                            </td>
                            <td>{{ ['manual' => 'Kwa mkono', 'free' => 'Bure', 'purchase' => 'Alinunua'][$e->source] ?? $e->source }}</td>
                            <td>{{ $e->expires_at?->format('d/m/Y') ?? 'Maisha yote' }}</td>
                            <td>
                                @if($e->isActive())<span class="badge bg-green-lt">Hai</span>
                                @elseif($e->status === 'cancelled')<span class="badge bg-red-lt">Imeghairiwa</span>
                                @else<span class="badge bg-yellow-lt">Imeisha muda</span>@endif
                            </td>
                            <td>
                                @can('manage students')
                                    @if($e->isActive())
                                        <form method="POST" action="{{ route('admin.students.enrollments.destroy', [$student, $e]) }}"
                                              onsubmit="return confirm('Ghairi uandikishaji huu?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Ghairi</button>
                                        </form>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Bado hajaandikishwa kozi yoyote.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @can('manage students')
            <div class="card">
                <div class="card-header"><h3 class="card-title">Mwandikishe kozi</h3></div>
                <form method="POST" action="{{ route('admin.students.enrollments.store', $student) }}">
                    @csrf
                    <div class="card-body">
                        <x-form-select name="course_id" label="Kozi (zilizochapishwa)" :options="$availableCourses"
                            placeholder="Chagua kozi" :required="true" />
                        <small class="form-hint">Muda wa kufikia unafuata mipangilio ya kozi.</small>
                    </div>
                    <div class="card-footer text-end"><button class="btn btn-primary">Andikisha</button></div>
                </form>
            </div>
        @endcan
    </div>
</div>
@endsection