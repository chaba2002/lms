@extends('layouts.panel')
@section('title', 'Webhook #' . $log->id)

@section('actions')
    <a href="{{ route('admin.payments.webhooks') }}" class="btn"><i class="ti ti-arrow-left me-1"></i> Rudi</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-3">Muda</dt><dd class="col-9">{{ $log->created_at->format('d/m/Y H:i:s') }}</dd>
            <dt class="col-3">Tukio</dt><dd class="col-9">{{ $log->event ?? '-' }}</dd>
            <dt class="col-3">Reference</dt><dd class="col-9">{{ $log->reference ?? '-' }}</dd>
            <dt class="col-3">Checksum</dt><dd class="col-9">{{ $log->signature_valid ? 'Sahihi' : 'Haijathibitishwa' }}</dd>
            <dt class="col-3">Matokeo</dt><dd class="col-9">{{ $log->outcome ?? '-' }}</dd>
            @if($log->error)<dt class="col-3">Kosa</dt><dd class="col-9 text-danger">{{ $log->error }}</dd>@endif
        </dl>
        <pre class="p-3 bg-body-tertiary rounded small mb-0">{{ json_encode($log->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
    </div>
</div>
@endsection