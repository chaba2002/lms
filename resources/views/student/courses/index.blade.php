@extends('layouts.panel')
@section('title', 'Mafunzo Yangu')

@section('content')
<div class="row row-cards">
    @forelse($enrollments as $enrollment)
        <div class="col-md-6 col-lg-4">
            <x-course-progress-card :course="$enrollment->course"
    :summary="$summaries[$enrollment->course_id]"
    :active="$enrollment->isActive()"
    :expires-at="$enrollment->expires_at" />

@unless($enrollment->isActive())
    @php($c = $enrollment->course)
    @if($c->isPubliclyVisible())
        @if($c->effectivePrice() > 0)
            <a href="{{ route('checkout.show', $c) }}" class="btn btn-primary w-100 mt-2">
                <i class="ti ti-refresh me-1"></i> Huisha ufikiaji (TSh {{ number_format($c->effectivePrice()) }})
            </a>
        @else
            <form method="POST" action="{{ route('courses.enroll', $c) }}" class="mt-2">
                @csrf
                <button class="btn btn-primary w-100"><i class="ti ti-refresh me-1"></i> Huisha ufikiaji (bure)</button>
            </form>
        @endif
    @else
        <div class="text-secondary small mt-2">Kozi hii haipatikani kwa sasa.</div>
    @endif
@endunless
        </div>
    @empty
        <div class="col-12">
            <div class="card"><div class="card-body text-center text-secondary py-5">
                Bado hujajiunga na Mafunzo yoyote.
            </div></div>
        </div>
    @endforelse
</div>
@endsection