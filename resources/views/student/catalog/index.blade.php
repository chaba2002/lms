@extends('layouts.panel')
@section('title', 'Gundua Mafunzo')

@section('content')
<form method="GET" action="{{ route('student.catalog.index') }}" class="card card-body mb-3">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="search" name="q" class="form-control" placeholder="Tafuta Mafunzo..." value="{{ request('q') }}">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Makundi yote</option>
                @foreach($categories as $id => $name)
                    <option value="{{ $id }}" @selected((int) request('category') === (int) $id)>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="price" class="form-select">
                <option value="">Bei yoyote</option>
                <option value="free" @selected(request('price') === 'free')>Bure</option>
                <option value="paid" @selected(request('price') === 'paid')>Za kulipia</option>
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-primary">Chuja</button>
        </div>
    </div>
</form>

<div class="row g-3">
    @forelse($courses as $course)
        <div class="col-sm-6 col-xl-4">
            <x-course-card :course="$course" />
            @if($ownedIds->contains($course->id))
                <a href="{{ route('student.learn.resume', $course) }}" class="btn btn-success w-100 mt-2">
                    <i class="ti ti-player-play me-1"></i> Endelea kujifunza
                </a>
            @endif
        </div>
    @empty
        <div class="col-12">
            <div class="card"><div class="card-body text-center text-secondary py-5">
                Hakuna Mafunzo yaliyopatikana. <a href="{{ route('student.catalog.index') }}">Futa vichujio</a>
            </div></div>
        </div>
    @endforelse
</div>

<div class="mt-3">{{ $courses->links() }}</div>
@endsection