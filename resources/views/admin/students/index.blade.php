@extends('layouts.panel')
@section('title', 'Wanafunzi')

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
            <thead><tr><th>Mwanafunzi</th><th>Simu</th><th>Kozi</th><th>Hali</th><th>Alijiunga</th><th class="w-1"></th></tr></thead>
            <tbody>
            @forelse($students as $student)
                <tr>
                    <td>
                        <div class="fw-medium">{{ $student->name }}</div>
                        <div class="text-secondary small">{{ $student->email }}</div>
                    </td>
                    <td>
                        +{{ $student->phone }}
                        @unless($student->hasVerifiedPhone())<span class="badge bg-yellow-lt ms-1">Haijathibitishwa</span>@endunless
                    </td>
                    <td>{{ $student->enrollments_count }}</td>
                    <td>
                        <span class="badge bg-{{ $student->status === 'active' ? 'green' : 'red' }}-lt">
                            {{ $student->status === 'active' ? 'Hai' : 'Amezuiwa' }}
                        </span>
                    </td>
                    <td class="text-secondary">{{ $student->created_at->format('d/m/Y') }}</td>
                    <td><a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-outline-primary">Fungua</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Hakuna wanafunzi waliopatikana.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($students->hasPages())
        <div class="card-footer d-flex justify-content-end">{{ $students->links() }}</div>
    @endif
</div>
@endsection