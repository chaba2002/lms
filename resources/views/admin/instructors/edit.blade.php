@extends('layouts.panel')
@section('title', 'Hariri mwalimu')

@section('content')
<div class="card" style="max-width: 40rem">
    <form method="POST" action="{{ route('admin.instructors.update', $account) }}" novalidate>
        @csrf
        @method('PUT')
        <div class="card-body">@include('admin.accounts._form')</div>
        <div class="card-footer text-end">
            <a href="{{ route('admin.instructors.index') }}" class="btn">Ghairi</a>
            <button class="btn btn-primary">Hifadhi</button>
        </div>
    </form>
    <div class="card mt-3" style="max-width: 40rem">
    <form method="POST" action="{{ route('admin.instructors.fee', $account) }}">
        @csrf @method('PUT')
        <div class="card-body">
            <x-form-input name="platform_fee_percent" type="number" step="0.01" min="0" max="100"
                label="Asilimia ya mfumo (%)" :required="true"
                :value="$account->platform_fee_percent ?? config('lms.instructor.default_fee_percent', 20)" />
            <small class="form-hint">Hii ndiyo asilimia mfumo unayobaki nayo kwa kila mauzo ya mwalimu huyu. Inahusu mauzo mapya tu.</small>
        </div>
        <div class="card-footer text-end"><button class="btn btn-primary">Hifadhi asilimia</button></div>
    </form>
</div>
</div>
@endsection