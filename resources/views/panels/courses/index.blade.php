@extends('layouts.panel')
@section('title', 'Mafunzo')

@section('actions')
    @can('create', \App\Models\Course::class)
        <a href="{{ route($prefix . '.courses.create') }}" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> Mafunzo mapya
        </a>
    @endcan
@endsection

@section('content')
<form method="GET" class="card mb-3">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tafuta Mafunzo...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Hali zote</option>
                    @foreach($statuses as $s)
                        <option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">Makundi yote</option>
                    @foreach($categories as $id => $name)
                        <option value="{{ $id }}" @selected((string) request('category') === (string) $id)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Chuja</button></div>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Mafunzo</th><th>Kundi</th>
                    @if(auth()->user()->isAdmin())<th>Mwalimu</th>@endif
                    <th>Bei</th><th>Hali</th><th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
            @forelse($courses as $course)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            @if($url = $course->thumbnailUrl())
                                <span class="avatar avatar-lg me-2" style="background-image: url('{{ $url }}')"></span>
                            @else
                                <span class="avatar avatar-lg me-2"><i class="ti ti-photo"></i></span>
                            @endif
                            <div>
                                <div class="fw-medium">{{ $course->title }}</div>
                                <div class="text-secondary small">{{ $course->level->label() }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $course->category?->name ?? '-' }}</td>
                    @if(auth()->user()->isAdmin())<td>{{ $course->instructor->name }}</td>@endif
                    <td>{{ $course->priceLabel() }}</td>
                    <td><x-status-badge :status="$course->status" /></td>
                    <td class="text-nowrap">
                        @can('update', $course)
                            <a href="{{ route($prefix . '.courses.edit', $course) }}" class="btn btn-sm btn-outline-primary">Hariri</a>
                            <a href="{{ route($prefix . '.courses.builder', $course) }}" class="btn btn-sm btn-outline-secondary">Mtaala</a>
                        @endcan
                        @can('delete', $course)
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal" data-bs-target="#delete-modal"
                                    data-action="{{ route($prefix . '.courses.destroy', $course) }}"
                                    data-name="{{ $course->title }}">Futa</button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Hakuna Mafunzo yaliyopatikana.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($courses->hasPages())
        <div class="card-footer d-flex justify-content-end">{{ $courses->links() }}</div>
    @endif
</div>
@endsection