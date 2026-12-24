@extends('layouts.panel')
@section('title', 'Mapato yangu')

@section('content')
<div class="row g-3 mb-3">
    @foreach([['Salio linaloweza kutolewa', $balance], ['Linasubiri idhini', $requested], ['Limeshalipwa', $paid]] as [$label, $value])
        <div class="col-md-4">
            <div class="card card-body">
                <div class="text-secondary">{{ $label }}</div>
                <div class="h2 mb-0">TSh {{ number_format($value) }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="POST" action="{{ route('instructor.payouts.store') }}" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-5">
                <label class="form-label">Namba ya simu ya kupokelea</label>
                <input type="tel" name="phone" class="form-control" required
                       value="{{ old('phone', '0' . substr(auth()->user()->phone, 3)) }}">
            </div>
            <div class="col-md-auto">
                <button class="btn btn-primary" @disabled($balance < $min)>Omba malipo ya TSh {{ number_format($balance) }}</button>
            </div>
        </form>
        <div class="form-hint mt-2">Kiwango cha chini cha kutoa: TSh {{ number_format($min) }}.</div>
    </div>
</div>

@php($labels = ['available' => 'Inapatikana', 'requested' => 'Imeombwa', 'paid' => 'Imelipwa', 'reversed' => 'Imerudishwa'])

<div class="card">
    <div class="card-header"><h3 class="card-title">Waliolipia Mafunzo yako</h3></div>
    <div class="table-responsive">
        <table class="table card-table table-vcenter">
            <thead><tr>
                <th>Tarehe</th><th>Mwanafunzi</th><th>Mafunzo</th><th>Bei</th><th>Makato</th><th>Mapato yako</th><th>Hali</th>
            </tr></thead>
            <tbody>
            @forelse($sales as $s)
                <tr>
                    <td>{{ $s->created_at->format('d/m/Y') }}</td>
                    <td>{{ $s->order->user->name ?? '-' }}</td>
                    <td>{{ $s->course->title ?? '-' }}</td>
                    <td>TSh {{ number_format($s->gross_amount) }}</td>
                    <td>{{ rtrim(rtrim($s->fee_percent, '0'), '.') }}%</td>
                    <td class="fw-bold">TSh {{ number_format($s->net_amount) }}</td>
                    <td>{{ $labels[$s->status] ?? $s->status }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">Hakuna mauzo bado.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $sales->links() }}</div>
</div>
@endsection