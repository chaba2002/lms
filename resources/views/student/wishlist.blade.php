@extends('layouts.public')
@section('title', 'Orodha yangu')

@section('content')
<div class="container-xl py-4">
    <h1 class="mb-4">Mafunzo yaliyohifadhi</h1>

    @if($courses->isEmpty())
        <div class="card">
            <div class="card-body text-center text-secondary py-5">
                <i class="ti ti-heart fs-1 d-block mb-2"></i>
                Bado hujahifadhi Mafunzo yoyote.
                <div class="mt-3">
                    <a href="{{ route('courses.index') }}" class="btn btn-primary">Tazama Mafunzo</a>
                </div>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($courses as $course)
                <div class="col-sm-6 col-lg-4"><x-course-card :course="$course" /></div>
            @endforeach
        </div>

        <div class="mt-4">{{ $courses->links() }}</div>
    @endif
</div>
@endsection