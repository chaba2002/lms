@extends('layouts.panel')
@section('title', 'Kozi zangu')

@section('content')
<div class="row row-cards">
    @forelse($enrollments as $enrollment)
        <div class="col-md-6 col-lg-4">
            <x-course-progress-card :course="$enrollment->course"
                :summary="$summaries[$enrollment->course_id]"
                :active="$enrollment->isActive()"
                :expires-at="$enrollment->expires_at" />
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