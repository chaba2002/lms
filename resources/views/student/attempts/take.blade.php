@extends('layouts.panel')
@section('title', $quiz->title)

@section('actions')
    @if($attempt->expires_at)
        <span class="badge bg-red-lt fs-4" id="timer" data-expires="{{ $attempt->expires_at->timestamp }}"></span>
    @endif
@endsection

@section('content')
<form method="POST" action="{{ route('student.attempts.submit', $attempt) }}" id="quiz-form" style="max-width: 50rem">
    @csrf

    @foreach($quiz->questions as $i => $question)
        <div class="card mb-3">
            <div class="card-body">
                <div class="fw-medium mb-2">{{ $i + 1 }}. {{ $question->text }}
                    <span class="badge bg-secondary-lt ms-1">{{ $question->type === 'single' ? 'Chagua moja' : 'Chagua zote sahihi' }}</span>
                </div>
                @foreach($question->options as $option)
                    <label class="form-check d-block mb-1">
                        <input class="form-check-input" name="answers[{{ $question->id }}][]" value="{{ $option->id }}"
                               type="{{ $question->type === 'single' ? 'radio' : 'checkbox' }}">
                        <span class="form-check-label">{{ $option->text }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    @endforeach

    <button class="btn btn-primary btn-lg" onclick="return confirm('Wasilisha majibu yako? Huwezi kuyabadilisha baadaye.')">Wasilisha mtihani</button>
</form>

@push('scripts')
<script>
    const timer = document.getElementById('timer');
    if (timer) {
        const form = document.getElementById('quiz-form');
        const end = parseInt(timer.dataset.expires, 10) * 1000;
        const tick = () => {
            const left = Math.max(0, Math.floor((end - Date.now()) / 1000));
            timer.textContent = String(Math.floor(left / 60)).padStart(2, '0') + ':' + String(left % 60).padStart(2, '0');
            if (left === 0) { form.submit(); return; }   // muda umeisha: wasilisha kiotomatiki
            setTimeout(tick, 1000);
        };
        tick();
    }
</script>
@endpush
@endsection