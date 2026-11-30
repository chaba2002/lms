@extends('layouts.panel')
@section('title', 'Walimu')

@section('actions')
    <a href="{{ route('admin.instructors.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-1"></i> Mwalimu mpya
    </a>
@endsection

@section('content')
<form method="GET" class="card mb-3">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-md-6">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tafuta kwa jina, simu au barua pepe...">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Hali zote</option>
                    <option value="active" @selected(request('status') === 'active')>Hai</option>
                    <option value="blocked" @selected(request('status') === 'blocked')>Waliozuiwa</option>
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Chuja</button></div>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Mwalimu</th><th>Simu</th><th>Kozi</th><th>Hali</th><th class="w-1"></th></tr></thead>
            <tbody>
            @forelse($instructors as $instructor)
                <tr>
                    <td>
                        <div class="fw-medium">{{ $instructor->name }}</div>
                        <div class="text-secondary small">{{ $instructor->email }}</div>
                    </td>
                    <td>+{{ $instructor->phone }}</td>
                    <td>{{ $instructor->courses_count }}</td>
                    <td>
                        <span class="badge bg-{{ $instructor->status === 'active' ? 'green' : 'red' }}-lt">
                            {{ $instructor->status === 'active' ? 'Hai' : 'Amezuiwa' }}
                        </span>
                        @if($instructor->two_factor_confirmed_at)<span class="badge bg-blue-lt" title="2FA imewashwa">2FA</span>@endif
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.instructors.edit', $instructor) }}" class="btn btn-sm btn-outline-primary">Hariri</a>

                        @if($instructor->status === 'active')
                            <form method="POST" action="{{ route('admin.users.block', $instructor) }}" class="d-inline"
                                  onsubmit="return confirm('Zuia akaunti ya {{ $instructor->name }}?')">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger">Zuia</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.users.unblock', $instructor) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-success">Fungua</button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('admin.users.reset-password', $instructor) }}" class="d-inline"
                              onsubmit="return confirm('Weka nenosiri jipya la muda?')">
                            @csrf
                            <button class="btn btn-sm btn-outline-secondary">Nenosiri upya</button>
                        </form>

                        <button type="button" class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal" data-bs-target="#delete-modal"
                                data-action="{{ route('admin.instructors.destroy', $instructor) }}"
                                data-name="{{ $instructor->name }}">Futa</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">Hakuna walimu bado.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($instructors->hasPages())
        <div class="card-footer d-flex justify-content-end">{{ $instructors->links() }}</div>
    @endif
</div>
@endsection