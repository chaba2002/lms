@extends('layouts.panel')
@section('title', 'Maoni ya wanafunzi')

@section('content')
<form method="GET" class="card mb-3"><div class="card-body"><div class="row g-2">
    <div class="col-md-4">
        <select name="course" class="form-select">
            <option value="">Kozi zote</option>
            @foreach($courses as $id => $title)<option value="{{ $id }}" @selected((string) request('course') === (string) $id)>{{ $title }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Hali zote</option>
            <option value="published" @selected(request('status') === 'published')>Yamechapishwa</option>
            <option value="hidden" @selected(request('status') === 'hidden')>Yamefichwa</option>
        </select>
    </div>
    <div class="col-md-3">
        <select name="rating" class="form-select">
            <option value="">Nyota zote</option>
            @foreach([5, 4, 3, 2, 1] as $n)<option value="{{ $n }}" @selected(request('rating') == $n)>{{ $n }} ★</option>@endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Chuja</button></div>
</div></div></form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Mwanafunzi</th><th>Kozi</th><th>Nyota</th><th>Maoni</th><th>Hali</th><th class="w-1"></th></tr></thead>
            <tbody>
            @forelse($reviews as $review)
                <tr>
                    <td>{{ $review->user->name }}<div class="small text-secondary">{{ $review->created_at->format('d/m/Y') }}</div></td>
                    <td>{{ $review->course->title }}</td>
                    <td class="text-warning">{{ str_repeat('★', $review->rating) }}</td>
                    <td style="max-width: 24rem">{{ $review->comment ?? '-' }}</td>
                    <td><span class="badge bg-{{ $review->status === 'published' ? 'green' : 'secondary' }}-lt">{{ $review->status === 'published' ? 'Yamechapishwa' : 'Yamefichwa' }}</span></td>
                    <td class="text-nowrap">
                        <form method="POST" action="{{ route('admin.reviews.update', $review) }}" class="d-inline">
                            @csrf @method('PUT')
                            <button class="btn btn-sm btn-outline-primary">{{ $review->status === 'published' ? 'Ficha' : 'Chapisha' }}</button>
                        </form>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#delete-modal"
                                data-action="{{ route('admin.reviews.destroy', $review) }}" data-name="maoni ya {{ $review->user->name }}">Futa</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Hakuna maoni.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($reviews->hasPages())<div class="card-footer d-flex justify-content-end">{{ $reviews->links() }}</div>@endif
</div>
@endsection