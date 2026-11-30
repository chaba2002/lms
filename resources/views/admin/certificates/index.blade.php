@extends('layouts.panel')
@section('title', 'Vyeti')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <form method="GET" class="card mb-3"><div class="card-body"><div class="row g-2">
            <div class="col-md-6"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Namba, jina au kozi..."></div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Vyote</option>
                    <option value="valid" @selected(request('status') === 'valid')>Halali</option>
                    <option value="revoked" @selected(request('status') === 'revoked')>Vilivyobatilishwa</option>
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Chuja</button></div>
        </div></div></form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Namba</th><th>Mwanafunzi</th><th>Kozi</th><th>Tarehe</th><th class="w-1"></th></tr></thead>
                    <tbody>
                    @forelse($certificates as $c)
                        <tr>
                            <td class="fw-medium">{{ $c->certificate_number }}
                                @unless($c->isValid())<span class="badge bg-red-lt">Batili</span>@endunless
                                @if($c->issued_by)<span class="badge bg-azure-lt" title="{{ $c->issue_note }}">Kwa mkono</span>@endif
                            </td>
                            <td>{{ $c->student_name }}</td>
                            <td>{{ $c->course_title }}</td>
                            <td class="text-secondary">{{ $c->issued_at->format('d/m/Y') }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.certificates.download', $c) }}" class="btn btn-sm btn-outline-primary">PDF</a>
                                @if($c->isValid())
                                    <details class="d-inline-block position-relative">
                                        <summary class="btn btn-sm btn-outline-danger">Batilisha</summary>
                                        <form method="POST" action="{{ route('admin.certificates.revoke', $c) }}"
                                              class="card card-body position-absolute end-0 shadow" style="z-index: 5; width: 18rem">
                                            @csrf
                                            <textarea name="reason" rows="2" class="form-control mb-2" placeholder="Sababu (angalau herufi 10)" required></textarea>
                                            <button class="btn btn-sm btn-danger">Batilisha cheti</button>
                                        </form>
                                    </details>
                                @else
                                    <form method="POST" action="{{ route('admin.certificates.restore', $c) }}" class="d-inline">
                                        @csrf <button class="btn btn-sm btn-outline-success">Rudisha</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">Hakuna vyeti.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($certificates->hasPages())<div class="card-footer d-flex justify-content-end">{{ $certificates->links() }}</div>@endif
        </div>
    </div>

    <div class="col-lg-4">
        <form method="POST" action="{{ route('admin.certificates.store') }}" class="card" novalidate>
            @csrf
            <div class="card-header"><h3 class="card-title">Toa cheti kwa mkono</h3></div>
            <div class="card-body">
                <x-form-input name="phone" type="tel" label="Simu ya mwanafunzi" :required="true" placeholder="0712 345 678" />
                <x-form-select name="course_id" label="Kozi" :options="$courses" placeholder="Chagua kozi" :required="true" />
                <x-form-textarea name="note" label="Sababu (inarekodiwa)" rows="2" :required="true" />
                <label class="form-check">
                    <input type="checkbox" class="form-check-input" name="force" value="1">
                    <span class="form-check-label">Toa hata kama hajatimiza masharti</span>
                </label>
            </div>
            <div class="card-footer text-end"><button class="btn btn-primary">Toa cheti</button></div>
        </form>
    </div>
</div>
@endsection