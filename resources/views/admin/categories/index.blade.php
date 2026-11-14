@extends('layouts.panel')
@section('title', 'Makundi ya kozi')

@section('actions')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-1"></i> Kundi jipya
    </a>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr><th>Jina</th><th>Kozi</th><th>Mpangilio</th><th>Hali</th><th class="w-1"></th></tr>
            </thead>
            <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>
                        <div class="fw-medium">{{ $category->name }}</div>
                        <div class="text-secondary small">{{ $category->slug }}</div>
                    </td>
                    <td>{{ $category->courses_count }}</td>
                    <td>{{ $category->sort_order }}</td>
                    <td>
                        <span class="badge bg-{{ $category->is_active ? 'green' : 'secondary' }}-lt">
                            {{ $category->is_active ? 'Hai' : 'Limefichwa' }}
                        </span>
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">Hariri</a>
                        <button type="button" class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal" data-bs-target="#delete-modal"
                                data-action="{{ route('admin.categories.destroy', $category) }}"
                                data-name="{{ $category->name }}">Futa</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">Hakuna makundi bado.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
        <div class="card-footer d-flex justify-content-end">{{ $categories->links() }}</div>
    @endif
</div>
@endsection