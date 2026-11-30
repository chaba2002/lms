@extends('layouts.public')
@section('title', 'Lipia kozi')

@section('content')
<div class="container-xl py-4" style="max-width: 56rem">
    <h1 class="mb-4">Kamilisha malipo</h1>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card">
                @if($image = $course->thumbnailUrl())<img src="{{ $image }}" class="card-img-top" alt="">@endif
                <div class="card-body">
                    <h3 class="card-title">{{ $course->title }}</h3>
                    <div class="text-secondary mb-3">{{ $course->instructor->name }}</div>
                    <div class="d-flex justify-content-between border-top pt-3">
                        <span>Jumla ya kulipa</span>
                        <span class="fw-bold fs-3">TSh {{ number_format($course->effectivePrice()) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <form method="POST" action="{{ route('checkout.store', $course) }}" class="card" novalidate>
                @csrf
                <div class="card-header"><h3 class="card-title">Lipa kwa simu</h3></div>
                <div class="card-body">
                    <x-form-input name="phone" type="tel" label="Namba ya simu ya kulipia" :required="true"
                        :value="$phone" placeholder="0712 345 678"
                        hint="M-Pesa, Tigo Pesa, Airtel Money au HaloPesa. Utapata ujumbe kwenye simu kuweka PIN." />
                    <ol class="text-secondary small ps-3 mb-0">
                        <li>Bonyeza "Lipa sasa".</li>
                        <li>Angalia simu yako, utaona ombi la malipo.</li>
                        <li>Weka PIN ili kuthibitisha. Kozi inafunguka papo hapo.</li>
                    </ol>
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary btn-lg w-100">Lipa sasa</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection