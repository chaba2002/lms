@extends('layouts.panel')
@section('title', 'Karibu, ' . \Illuminate\Support\Str::before(auth()->user()->name, ' '))

@section('content')
<div class="row row-deck row-cards">
    <div class="col-sm-6 col-lg-4"><x-stat-card label="Kozi zangu" :value="$stats['total']" icon="books" /></div>
    <div class="col-sm-6 col-lg-4"><x-stat-card label="Zinazoendelea" :value="$stats['inProgress']" icon="player-play" color="orange" /></div>
    <div class="col-sm-6 col-lg-4"><x-stat-card label="Zilizokamilika" :value="$stats['completed']" icon="circle-check" color="green" /></div>

    @if($continue)
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center g-3">
                        <div class="col-md">
                            <div class="text-secondary small mb-1">Endelea kujifunza</div>
                            <h3 class="mb-1">{{ $continue['course']->title }}</h3>
                            @if($continue['enrollment']->lastLesson)
                                <div class="text-secondary mb-2">Somo la mwisho: {{ $continue['enrollment']->lastLesson->title }}</div>
                            @endif
                            <div class="progress progress-sm" style="max-width: 28rem">
                                <div class="progress-bar bg-green" style="width: {{ $continue['summary']['percent'] }}%"></div>
                            </div>
                        </div>
                        <div class="col-md-auto">
                            <a href="{{ route('student.learn.resume', $continue['course']) }}" class="btn btn-primary btn-lg">
                                <i class="ti ti-player-play me-1"></i> Endelea
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="col-12"><h3 class="mb-0 mt-2">Kozi zangu</h3></div>

    @forelse($items as $item)
        <div class="col-md-6 col-lg-4">
            <x-course-progress-card :course="$item['course']" :summary="$item['summary']"
                :expires-at="$item['enrollment']->expires_at" />
        </div>
    @empty
        <div class="col-12">
            <div class="card"><div class="card-body text-center text-secondary py-5">
                Bado hujajiunga na kozi yoyote.
            </div></div>
        </div>
    @endforelse
</div>
@endsection