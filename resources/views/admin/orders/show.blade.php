@extends('layouts.panel')
@section('title', 'Oda ' . $order->reference)

@section('actions')
    <a href="{{ route('admin.orders.index') }}" class="btn"><i class="ti ti-arrow-left me-1"></i> Rudi</a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <x-status-badge :status="$order->status" />
                <dl class="mt-3 mb-0">
                    <dt>Mwanafunzi</dt>
                    <dd><a href="{{ route('admin.students.show', $order->user) }}">{{ $order->user->name }}</a> (+{{ $order->user->phone }})</dd>
                    <dt>Kozi</dt><dd>{{ $order->course_title }}</dd>
                    <dt>Kiasi</dt><dd class="fw-bold">TSh {{ number_format($order->amount) }}</dd>
                    <dt>Imeundwa</dt><dd>{{ $order->created_at->format('d/m/Y H:i') }}</dd>
                    <dt>Imelipwa</dt><dd>{{ $order->paid_at?->format('d/m/Y H:i') ?? '-' }}</dd>
                    <dt>Uandikishaji</dt>
                    <dd class="mb-0">
                        @if($order->enrollment)
                            {{ $order->enrollment->isActive() ? 'Hai' : ($order->enrollment->status === 'cancelled' ? 'Umeghairiwa' : 'Umeisha muda') }}
                        @else - @endif
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <h3>Majaribio ya malipo</h3>
        @forelse($order->payments as $payment)
            <div class="card mb-3">
                <div class="card-header">
                    <h4 class="card-title">{{ $payment->reference }}</h4>
                    <div class="card-actions"><x-status-badge :status="$payment->status" /></div>
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-4">Simu</dt><dd class="col-8">+{{ $payment->phone }}</dd>
                        <dt class="col-4">Kiasi</dt><dd class="col-8">TSh {{ number_format($payment->amount) }}</dd>
                        <dt class="col-4">Namba ya muamala</dt><dd class="col-8">{{ $payment->provider_reference ?? '-' }}</dd>
                        <dt class="col-4">Tarehe</dt><dd class="col-8">{{ $payment->created_at->format('d/m/Y H:i:s') }}</dd>
                        @if($payment->failure_reason)<dt class="col-4">Sababu</dt><dd class="col-8 text-danger">{{ $payment->failure_reason }}</dd>@endif
                        @if($payment->note)<dt class="col-4">Maelezo</dt><dd class="col-8" style="white-space: pre-wrap">{{ $payment->note }}</dd>@endif
                        @if($payment->actioner)<dt class="col-4">Alifanya</dt><dd class="col-8">{{ $payment->actioner->name }}</dd>@endif
                    </dl>
                </div>

                @php($status = $payment->status)
                @if(! in_array($status, [\App\Enums\PaymentStatus::Refunded]))
                    <div class="card-footer d-flex flex-wrap gap-2">
                        @can('confirm payments')
                            @if($status !== \App\Enums\PaymentStatus::Successful)
                                <form method="POST" action="{{ route('admin.payments.sync', $payment) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-primary">Uliza ClickPesa (sawazisha)</button>
                                </form>

                                <details class="w-100">
                                    <summary class="btn btn-sm btn-outline-warning">Thibitisha kwa mkono</summary>
                                    <form method="POST" action="{{ route('admin.payments.confirm', $payment) }}" class="mt-2">
                                        @csrf
                                        <div class="alert alert-warning small">Tumia hii tu ukiwa umethibitisha pesa imeingia (mfano kwenye dashibodi ya ClickPesa au akaunti). Hatua hii inamfungulia mwanafunzi kozi na inarekodiwa kwa jina lako.</div>
                                        <textarea name="note" rows="2" class="form-control mb-2" placeholder="Umethibitishaje? (angalau herufi 10)" required></textarea>
                                        <button class="btn btn-sm btn-warning">Thibitisha na ufungue kozi</button>
                                    </form>
                                </details>
                            @endif
                        @endcan

                        @can('refund payments')
                            @if($status === \App\Enums\PaymentStatus::Successful)
                                <details class="w-100">
                                    <summary class="btn btn-sm btn-outline-danger">Rekodi refund</summary>
                                    <form method="POST" action="{{ route('admin.payments.refund', $payment) }}" class="mt-2"
                                          onsubmit="return confirm('Rekodi refund? Mwanafunzi atapoteza ufikiaji (ikiwa hakuna malipo mengine).')">
                                        @csrf
                                        <div class="alert alert-danger small">Hii inarekodi refund na kughairi uandikishaji. <strong>Haitumi pesa</strong>; rudisha pesa kwa mteja nje ya mfumo.</div>
                                        <textarea name="reason" rows="2" class="form-control mb-2" placeholder="Sababu ya refund (angalau herufi 10)" required></textarea>
                                        <button class="btn btn-sm btn-danger">Rekodi refund</button>
                                    </form>
                                </details>
                            @endif
                        @endcan
                    </div>
                @endif
            </div>
        @empty
            <div class="card"><div class="card-body text-secondary">Hakuna jaribio la malipo bado.</div></div>
        @endforelse
    </div>
</div>
@endsection