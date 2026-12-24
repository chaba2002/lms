@extends('layouts.panel')
@section('title', 'Risiti ' . $order->reference)

@section('actions')
    <button onclick="window.print()" class="btn btn-primary d-print-none"><i class="ti ti-printer me-1"></i> Chapisha</button>
    <a href="{{ route('student.orders.index') }}" class="btn d-print-none">Rudi</a>
@endsection

@section('content')
@php($paid = $order->payments->firstWhere('status', \App\Enums\PaymentStatus::Successful))
<div class="card" style="max-width: 40rem">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-4">
            <div>
                <h2 class="mb-0">{{ config('app.name') }}</h2>
                <div class="text-secondary">Risiti ya malipo</div>
            </div>
            <x-status-badge :status="$order->status" />
        </div>

        <dl class="row mb-0">
            <dt class="col-5">Namba ya risiti</dt><dd class="col-7">{{ $order->reference }}</dd>
            <dt class="col-5">Mteja</dt><dd class="col-7">{{ $order->user->name }}</dd>
            <dt class="col-5">Mafunzo</dt><dd class="col-7">{{ $order->course_title }}</dd>
            <dt class="col-5">Kiasi</dt><dd class="col-7 fw-bold">TSh {{ number_format($order->amount) }}</dd>
            <dt class="col-5">Tarehe ya oda</dt><dd class="col-7">{{ $order->created_at->format('d/m/Y H:i') }}</dd>
            @if($order->paid_at)
                <dt class="col-5">Tarehe ya malipo</dt><dd class="col-7">{{ $order->paid_at->format('d/m/Y H:i') }}</dd>
            @endif
            @if($paid)
                <dt class="col-5">Namba ya muamala</dt><dd class="col-7">{{ $paid->provider_reference ?? '-' }}</dd>
                <dt class="col-5">Simu iliyolipa</dt>
                <dd class="col-7">+{{ substr($paid->phone, 0, 5) }}****{{ substr($paid->phone, -2) }}</dd>
            @endif
        </dl>
    </div>
</div>
@endsection