@extends('layouts.public')
@section('title', 'Hali ya malipo')

@section('content')
<div class="container-xl py-5" style="max-width: 40rem">
    <div id="payment-status" class="card" data-state="{{ $state }}" data-poll-url="{{ route('payment.poll', $order) }}">
        <div class="card-body text-center py-5">

            @if($state === 'pending')
                <div class="spinner-border text-primary mb-3" role="status"></div>
                <h2>Tunasubiri uthibitisho wako</h2>
                <p class="text-secondary mb-1">Angalia simu yako (+{{ $payment?->phone }}) na uweke PIN kuthibitisha malipo ya
                    <strong>TSh {{ number_format($order->amount) }}</strong>.</p>
                <p class="small text-secondary">Ukurasa huu unajisasisha wenyewe. Usiufunge.</p>
                <div id="payment-wait-note" class="alert alert-info d-none text-start">
                    Bado tunasubiri. Ukishalipa, kozi itafunguka yenyewe hata ukiondoka hapa. Angalia hali kwenye
                    <a href="{{ route('student.orders.index') }}">Malipo yangu</a>.
                </div>

            @elseif($state === 'paid')
                <i class="ti ti-circle-check text-success" style="font-size: 4rem"></i>
                <h2 class="mt-2">Malipo yamepokelewa. Karibu!</h2>
                <p class="text-secondary">{{ $order->course_title }} · Risiti <strong>{{ $order->reference }}</strong></p>
                <a href="{{ route('student.learn.resume', $order->course) }}" class="btn btn-success btn-lg">
                    <i class="ti ti-player-play me-1"></i> Anza kujifunza
                </a>
                <div class="mt-3"><a href="{{ route('student.orders.show', $order) }}">Tazama risiti</a></div>

            @elseif($state === 'review')
                <i class="ti ti-clock-search text-warning" style="font-size: 4rem"></i>
                <h2 class="mt-2">Tunahakiki malipo yako</h2>
                <p class="text-secondary">Tumepokea taarifa za malipo lakini tunahitaji kuzihakiki. Tutakufungulia kozi mara tu ukaguzi ukikamilika. Wasiliana nasi ukichelewa, ukitaja namba <strong>{{ $order->reference }}</strong>.</p>

            @elseif($state === 'refunded')
                <h2>Pesa ya oda hii imerudishwa</h2>
                <p class="text-secondary">Risiti <strong>{{ $order->reference }}</strong></p>

            @elseif($state === 'closed')
                <h2>Oda hii imefungwa</h2>
                <p class="text-secondary">Anza upya kutoka kwenye ukurasa wa kozi.</p>
                <a href="{{ route('courses.show', $order->course) }}" class="btn btn-primary">Rudi kwenye kozi</a>

            @else
                <i class="ti ti-circle-x text-danger" style="font-size: 4rem"></i>
                <h2 class="mt-2">Malipo hayajakamilika</h2>
                @if($payment?->failure_reason)<p class="text-secondary">{{ $payment->failure_reason }}</p>@endif
            @endif
        </div>

        @if(in_array($state, ['failed', 'pending']))
            <div class="card-footer">
                <details @if($state === 'failed') open @endif>
                    <summary class="fw-medium">{{ $state === 'failed' ? 'Jaribu tena' : 'Hujapokea ombi kwenye simu?' }}</summary>
                    <form method="POST" action="{{ route('payment.retry', $order) }}" class="row g-2 mt-2">
                        @csrf
                        <div class="col-8">
                            <input type="tel" name="phone" value="{{ old('phone', $payment?->phone ? '0' . substr($payment->phone, 3) : '') }}"
                                   class="form-control" placeholder="0712 345 678">
                        </div>
                        <div class="col-4"><button class="btn btn-primary w-100">Tuma tena</button></div>
                    </form>
                </details>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/payment-status.js')
@endpush