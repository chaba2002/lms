@extends('layouts.public')
@section('title', 'Hakiki cheti')

@push('meta')
    <meta name="robots" content="noindex">
@endpush

@section('content')
<div class="container-xl py-5" style="max-width: 40rem">
    <h1 class="mb-1">Hakiki cheti</h1>
    <p class="text-secondary mb-4">Weka namba ya cheti (mfano <code>CERT-8K2P9XQ4MZ</code>) ili kuthibitisha kama ni halali.</p>

    <form method="POST" action="{{ route('certificates.lookup') }}" class="input-group input-group-lg mb-4">
        @csrf
        <input type="text" name="code" value="{{ $code ?? old('code') }}" class="form-control @error('code') is-invalid @enderror" placeholder="Namba ya cheti">
        <button class="btn btn-primary">Hakiki</button>
        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </form>

    @if($state === 'valid')
        <div class="card border-success"><div class="card-body text-center">
            <i class="ti ti-circle-check text-success" style="font-size: 3rem"></i>
            <h2 class="text-success">Cheti ni halali</h2>
            <dl class="row text-start mt-3 mb-0">
                <dt class="col-5">Mwanafunzi</dt><dd class="col-7">{{ $certificate->student_name }}</dd>
                <dt class="col-5">Mafunzo</dt><dd class="col-7">{{ $certificate->course_title }}</dd>
                <dt class="col-5">Tarehe</dt><dd class="col-7">{{ $certificate->issued_at->format('d/m/Y') }}</dd>
                <dt class="col-5">Namba</dt><dd class="col-7">{{ $certificate->certificate_number }}</dd>
            </dl>
        </div></div>
    @elseif($state === 'revoked')
        <div class="alert alert-danger">Cheti hiki kimebatilishwa na si halali tena.</div>
    @elseif($state === 'notfound')
        <div class="alert alert-warning">Hakuna cheti chenye namba hii. Hakikisha umeiandika sawasawa.</div>
    @endif
</div>
@endsection