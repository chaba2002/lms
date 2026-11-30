@extends('layouts.panel')
@section('title', 'Malipo')

@section('actions')
    <a href="{{ route('admin.payments.webhooks') }}" class="btn"><i class="ti ti-webhook me-1"></i> Webhook logs</a>
@endsection

@section('content')
@if($reviewCount > 0)
    <div class="alert alert-warning">
        Kuna <strong>{{ $reviewCount }}</strong> malipo yanayohitaji ukaguzi (kiasi hakilingani).
        <a href="{{ route('admin.payments.index', ['status' => 'review']) }}">Yatazame</a>
    </div>
@endif

<form method="GET" class="card mb-3"><div class="card-body">
    <div class="row g-2">
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">Hali zote</option>
                @foreach(\App\Enums\PaymentStatus::cases() as $s)
                    <option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Chuja</button></div>
    </div>
</div></form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Reference</th><th>Mwanafunzi</th><th>Simu</th><th>Kiasi</th><th>Hali</th><th>Tarehe</th><th class="w-1"></th></tr></thead>
            <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td class="fw-medium">{{ $payment->reference }}</td>
                    <td>{{ $payment->order->user->name }}</td>
                    <td>+{{ $payment->phone }}</td>
                    <td>TSh {{ number_format($payment->amount) }}</td>
                    <td>
                        <x-status-badge :status="$payment->status" />
                        @if($payment->note && str_contains($payment->note, 'ziada'))<span class="badge bg-red-lt" title="Malipo ya ziada">Ziada</span>@endif
                    </td>
                    <td class="text-secondary">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                    <td><a href="{{ route('admin.orders.show', $payment->order_id) }}" class="btn btn-sm btn-outline-primary">Oda</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">Hakuna malipo.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())<div class="card-footer d-flex justify-content-end">{{ $payments->links() }}</div>@endif
</div>
@endsection