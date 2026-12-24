@extends('layouts.panel')
@section('title', 'Mitihani: ' . $course->title)

@section('actions')
    <a href="{{ route($prefix . '.courses.quizzes.create', $course) }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i> Mtihani mpya</a>
    <a href="{{ route($prefix . '.courses.edit', $course) }}" class="btn"><i class="ti ti-arrow-left me-1"></i> Rudi kwenye Mafunzo</a>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Mtihani</th><th>Maswali</th><th>Kufaulu</th><th>Majaribio</th><th>Hali</th><th class="w-1"></th></tr></thead>
            <tbody>
            @forelse($quizzes as $quiz)
                <tr>
                    <td class="fw-medium">{{ $quiz->title }} @if($quiz->is_required)<span class="badge bg-orange-lt">Lazima</span>@endif</td>
                    <td>{{ $quiz->questions_count }}</td>
                    <td>{{ $quiz->pass_mark }}%</td>
                    <td>{{ $quiz->attempts_count }}</td>
                    <td><span class="badge bg-{{ $quiz->is_published ? 'green' : 'secondary' }}-lt">{{ $quiz->is_published ? 'Umechapishwa' : 'Rasimu' }}</span></td>
                    <td><a href="{{ route($prefix . '.courses.quizzes.edit', [$course, $quiz]) }}" class="btn btn-sm btn-outline-primary">Fungua</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Hakuna mitihani bado.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection