@extends('layouts.panel')
@section('title', 'Webhook logs')

@section('actions')
    <a href="{{ route('admin.payments.index') }}" class="btn"><i class="ti ti-arrow-left me-1"></i> Malipo</a>
@endsection

@section('content')
<form method="GET" class="card mb-3"><div class="card-body">
    <div class="row g-2">
        <div class="col-md-4">
            <select name="outcome" class="form-select">
                <option value="">Matokeo yote</option>
                @foreach(['completed', 'duplicate', 'deferred', 'not_confirmed', 'review', 'failed', 'unknown_reference', 'rejected_signature', 'invalid_payload', 'error', 'extra_payment', 'ignored'] as $o)
                    <option value="{{ $o }}" @selected(request('outcome') === $o)>{{ $o }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Chuja</button></div>
    </div>
</div></form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Muda</th><th>Tukio</th><th>Reference</th><th>Checksum</th><th>Matokeo</th><th>IP</th><th class="w-1"></th></tr></thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="text-secondary">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $log->event ?? '-' }}</td>
                    <td>{{ $log->reference ?? '-' }}</td>
                    <td><span class="badge bg-{{ $log->signature_valid ? 'green' : 'red' }}-lt">{{ $log->signature_valid ? 'Sahihi' : 'Haijathibitishwa' }}</span></td>
                    <td>{{ $log->outcome ?? '-' }}</td>
                    <td class="text-secondary">{{ $log->ip_address }}</td>
                    <td><a href="{{ route('admin.payments.webhooks.show', $log) }}" class="btn btn-sm btn-outline-primary">Angalia</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">Hakuna webhook zilizopokelewa.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())<div class="card-footer d-flex justify-content-end">{{ $logs->links() }}</div>@endif
</div>
@endsection