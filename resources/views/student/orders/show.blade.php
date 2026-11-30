@extends('layouts.panel')
@section('title', 'Oda ' . $order->reference)

@section('actions')
    <a href="{{ route('student.orders.index') }}" class="btn"><i class="ti ti-arrow-left me-1"></i> Rudi</a>
@endsection

@section('content')
@php($enum = \App\Enums\OrderStatus::class)
<div class="row g-3" style="max-width: 60rem">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Kozi</dt>
                    <dd class="col-sm-9">{{ $order->course_title }}</dd>

                    <dt class="col-sm-3">Kumbukumbu</dt>
                    <dd class="col-sm-9">{{ $order->reference }}</dd>

                    <dt class="col-sm-3">Kiasi</dt>
                    <dd class="col-sm-9">{{ $order->currency }} {{ number_format($order->amount) }}</dd>

                    <dt class="col-sm-3">Hali</dt>
                    <dd class="col-sm-9">{{ ucfirst($order->status->value) }}</dd>

                    <dt class="col-sm-3">Tarehe ya oda</dt>
                    <dd class="col-sm-9">{{ $order->created_at->format('d/m/Y H:i') }}</dd>

                    @if($order->paid_at)
                        <dt class="col-sm-3">Imelipwa</dt>
                        <dd class="col-sm-9">{{ $order->paid_at->format('d/m/Y H:i') }}</dd>
                    @endif
                </dl>
            </div>
            @if($order->status === $enum::Pending)
                <div class="card-footer text-end">
                    <a href="{{ route('payment.status', $order) }}" class="btn btn-primary">Kamilisha malipo</a>
                </div>
            @endif
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Majaribio ya malipo</h3></div>
            <div class="table-responsive">
                <table class="table card-table table-vcenter">
                    <thead><tr><th>Tarehe</th><th>Namba ya simu</th><th>Kiasi</th><th>Hali</th><th>Maelezo</th></tr></thead>
                    <tbody>
                    @forelse($order->payments as $p)
                        <tr>
                            <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ substr($p->phone, 0, 6) }}***{{ substr($p->phone, -3) }}</td>
                            <td>TSh {{ number_format($p->amount) }}</td>
                            <td>{{ ucfirst($p->status->value) }}</td>
                            <td class="text-secondary small">{{ $p->failure_reason }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-3">Hakuna majaribio bado.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection