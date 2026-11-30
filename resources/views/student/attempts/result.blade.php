@extends('layouts.panel')
@section('title', 'Matokeo: ' . $quiz->title)

@section('actions')
    <a href="{{ route('student.quizzes.show', $quiz) }}" class="btn"><i class="ti ti-arrow-left me-1"></i> Mtihani</a>
@endsection

@section('content')
<div style="max-width: 50rem">
    <div class="card mb-3 text-center">
        <div class="card-body py-4">
            @if($attempt->status === 'expired')
                <h2>Muda wa mtihani uliisha</h2>
                <p class="text-secondary mb-0">Majibu hayakukubaliwa.</p>
            @else
                <div class="display-4 fw-bold text-{{ $attempt->passed ? 'success' : 'danger' }}">{{ $attempt->percent }}%</div>
                <h3>{{ $attempt->passed ? 'Hongera, umefaulu!' : 'Hujafaulu' }}</h3>
                <p class="text-secondary mb-0">Alama {{ $attempt->score }}/{{ $attempt->max_score }} · Kufaulu ni {{ $quiz->pass_mark }}%</p>
            @endif

            @if($canRetry || ($attempt->passed && $quiz->lesson_id))
                <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
                    @if($canRetry)
                        <form method="POST" action="{{ route('student.quizzes.start', $quiz) }}" class="m-0">
                            @csrf <button class="btn btn-outline-primary">Jaribu tena</button>
                        </form>
                    @endif

                    @if($attempt->passed && $quiz->lesson_id)
                        <a class="btn btn-primary"
                           href="{{ $nextLesson ? route('student.lessons.show', [$quiz->course_id, $nextLesson->id]) : route('student.learn.resume', $quiz->course_id) }}">
                            {{ $nextLesson ? 'Endelea na somo linalofuata' : 'Maliza kozi' }}
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    @if($attempt->status === 'submitted')
        @unless($reveal)
            <div class="alert alert-info">Majibu sahihi yataonyeshwa utakapofaulu. Hapa unaona kama kila swali lilikuwa sahihi au la.</div>
        @endunless

        @foreach($quiz->questions as $i => $question)
            @php($answer = $answers->get($question->id))
            <div class="card mb-2 border-{{ $answer?->is_correct ? 'success' : 'danger' }}">
                <div class="card-body">
                    <div class="fw-medium">
                        <i class="ti ti-{{ $answer?->is_correct ? 'circle-check text-success' : 'circle-x text-danger' }} me-1"></i>
                        {{ $i + 1 }}. {{ $question->text }}
                    </div>

                    @if($reveal)
                        <ul class="list-unstyled small mt-2 mb-0">
                            @foreach($question->options as $option)
                                @php($chosen = in_array($option->id, $answer?->selected_option_ids ?? []))
                                <li class="{{ $option->is_correct ? 'text-success fw-medium' : ($chosen ? 'text-danger' : 'text-secondary') }}">
                                    {{ $option->is_correct ? '✓' : ($chosen ? '✗' : '•') }} {{ $option->text }}
                                    @if($chosen)<em>(jibu lako)</em>@endif
                                </li>
                            @endforeach
                        </ul>
                        @if($question->explanation)<div class="alert alert-light mt-2 mb-0 small">{{ $question->explanation }}</div>@endif
                    @endif
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection