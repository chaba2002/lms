@switch($state)
    @case('enrolled')
        <a href="{{ route('student.learn.resume', $course) }}" class="btn btn-success btn-lg w-100">
            <i class="ti ti-player-play me-1"></i> Endelea kujifunza
        </a>
        @break

    @case('guest')
        <a href="{{ route('courses.start', $course) }}" class="btn btn-primary btn-lg w-100">
            {{ $course->is_free ? 'Jisajili na ujiunge bure' : 'Jisajili kupata mafunzo' }}
        </a>
        <a href="{{ route('courses.start', ['course' => $course, 'to' => 'login']) }}" class="btn btn-link w-100 mt-2">
            Tayari una akaunti? Ingia
        </a>
        @break

    @case('staff')
        <div class="alert alert-info mb-0">Unaangalia ukurasa huu kama mfanyakazi. Wanafunzi tu ndio wanaweza kujiunga.</div>
        @break

    @default
        @if($course->is_free)
            <form method="POST" action="{{ route('courses.enroll', $course) }}">
                @csrf
                <button class="btn btn-primary btn-lg w-100">Jiunge bure</button>
            </form>
        @elseif(\Illuminate\Support\Facades\Route::has('checkout.show'))
            <a href="{{ route('checkout.show', $course) }}" class="btn btn-primary btn-lg w-100">Lipia Mafunzo</a>
        @else
            <button class="btn btn-primary btn-lg w-100" disabled>Malipo yanakuja hivi karibuni</button>
        @endif
@endswitch