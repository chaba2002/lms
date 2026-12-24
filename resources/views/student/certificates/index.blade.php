@extends('layouts.panel')
@section('title', 'Vyeti vyangu')

@section('content')
<div class="row g-3">
    @forelse($certificates as $certificate)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 {{ $certificate->isValid() ? '' : 'opacity-50' }}">
                <div class="card-body">
                    <i class="ti ti-certificate text-success" style="font-size: 2rem"></i>
                    <h3 class="card-title mt-2">{{ $certificate->course_title }}</h3>
                    <div class="text-secondary small">Namba: {{ $certificate->certificate_number }}</div>
                    <div class="text-secondary small">Imetolewa: {{ $certificate->issued_at->format('d/m/Y') }}</div>
                </div>
                <div class="card-footer">
                    @if($certificate->isValid())
                        <a href="{{ route('student.certificates.download', $certificate) }}" class="btn btn-success w-100">Pakua PDF</a>
                    @else
                        <span class="badge bg-red-lt">Kimebatilishwa</span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card"><div class="card-body text-center text-secondary py-5">
            Bado huna cheti. Kamilisha masomo yote na mitihani ya Mafunzo ili ukipate.
        </div></div></div>
    @endforelse
</div>
@endsection