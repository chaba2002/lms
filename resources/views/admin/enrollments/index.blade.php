@extends('layouts.panel')
@section('title', 'Uandikishaji')

@section('actions')
    <a href="{{ route('admin.enrollments.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i> Andikisha mwanafunzi</a>
@endsection

@section('content')
<form method="GET" class="card mb-3"><div class="card-body">
    <div class="row g-2">
        <div class="col-md-3"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Jina au simu..."></div>
        <div class="col-md-3">
            <select name="course" class="form-select">
                <option value="">Kozi zote</option>
                @foreach($courses as $id => $title)<option value="{{ $id }}" @selected((string) request('course') === (string) $id)>{{ $title }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Hali zote</option>
                <option value="active" @selected(request('status') === 'active')>Hai</option>
                <option value="expired" @selected(request('status') === 'expired')>Imeisha muda</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Imeghairiwa</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="source" class="form-select">
                <option value="">Vyanzo vyote</option>
                <option value="purchase" @selected(request('source') === 'purchase')>Alinunua</option>
                <option value="free" @selected(request('source') === 'free')>Bure</option>
                <option value="manual" @selected(request('source') === 'manual')>Kwa mkono</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Chuja</button></div>
    </div>
</div></form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Mwanafunzi</th><th>Kozi</th><th>Chanzo</th><th>Inaisha</th><th>Hali</th><th class="w-1"></th></tr></thead>
            <tbody>
            @forelse($enrollments as $e)
                <tr>
                    <td><a href="{{ route('admin.students.show', $e->user) }}">{{ $e->user->name }}</a><div class="small text-secondary">+{{ $e->user->phone }}</div></td>
                    <td>{{ $e->course->title }}</td>
                    <td>{{ ['manual' => 'Kwa mkono', 'free' => 'Bure', 'purchase' => 'Alinunua'][$e->source] ?? $e->source }}</td>
                    <td>{{ $e->expires_at?->format('d/m/Y') ?? 'Maisha yote' }}</td>
                    <td>
                        @if($e->isActive())<span class="badge bg-green-lt">Hai</span>
                        @elseif($e->status === 'cancelled')<span class="badge bg-red-lt">Imeghairiwa</span>
                        @else<span class="badge bg-yellow-lt">Imeisha muda</span>@endif
                    </td>
                    <td class="text-nowrap">
                        <details class="d-inline-block position-relative">
                            <summary class="btn btn-sm btn-outline-primary">Muda</summary>
                            <form method="POST" action="{{ route('admin.enrollments.update', $e) }}"
                                  class="card card-body position-absolute end-0 shadow" style="z-index: 5; width: 16rem">
                                @csrf
                                @method('PUT')
                                <label class="form-label">Inaisha tarehe</label>
                                <input type="date" name="expires_at" value="{{ $e->expires_at?->format('Y-m-d') }}" class="form-control mb-2">
                                <small class="form-hint mb-2">Acha tupu = maisha yote. Inafungua tena kama ilikuwa imeghairiwa.</small>
                                <button class="btn btn-sm btn-primary">Hifadhi</button>
                            </form>
                        </details>
                        @if($e->status !== 'cancelled')
                            <form method="POST" action="{{ route('admin.enrollments.destroy', $e) }}" class="d-inline"
                                  onsubmit="return confirm('Ghairi uandikishaji huu?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Ghairi</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Hakuna uandikishaji uliopatikana.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($enrollments->hasPages())<div class="card-footer d-flex justify-content-end">{{ $enrollments->links() }}</div>@endif
</div>
@endsection