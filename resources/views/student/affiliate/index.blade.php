@extends('layouts.panel')
@section('title', 'Mpango wa Affiliate')

@section('content')
@if(! $code)
    <div class="card" style="max-width: 40rem"><div class="card-body">
        <h3>Pata pesa kwa kushiriki kozi</h3>
        <p class="text-secondary">Jiunge, pata kiungo chako, ukisambaze kwa watu. Kila mtu atakayenunua kozi kupitia kiungo chako, unapata commission.</p>
        <form method="POST" action="{{ route('student.affiliate.join') }}">@csrf
            <button class="btn btn-primary">Jiunge na mpango wa affiliate</button>
        </form>
    </div></div>
@else
    <div class="row g-3 mb-3">
        @foreach([['Linaloweza kutolewa', $available], ['Linasubiri siku ' . $holdDays, $onHold], ['Limeombwa', $requested], ['Limeshalipwa', $paid]] as [$label, $value])
            <div class="col-6 col-lg-3"><div class="card card-body">
                <div class="text-secondary small">{{ $label }}</div>
                <div class="h3 mb-0">TSh {{ number_format($value) }}</div>
            </div></div>
        @endforeach
    </div>

    <div class="card mb-3"><div class="card-body">
        <form method="POST" action="{{ route('student.affiliate.payouts.store') }}" class="row g-2 align-items-end">@csrf
            <div class="col-md-5">
                <label class="form-label">Namba ya simu ya kupokelea</label>
                <input type="tel" name="phone" class="form-control" required value="{{ old('phone', '0' . substr(auth()->user()->phone, 3)) }}">
            </div>
            <div class="col-md-auto">
                <button class="btn btn-primary" @disabled($available < $min)>Omba malipo ya TSh {{ number_format($available) }}</button>
            </div>
        </form>
        <div class="form-hint mt-2">Kiwango cha chini cha kutoa: TSh {{ number_format($min) }}. Commission inakuwa tayari siku {{ $holdDays }} baada ya mauzo.</div>
    </div></div>

    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title">Viungo vyako vya kusambaza (code: {{ $code }})</h3></div>
        <div class="table-responsive">
            <table class="table card-table table-vcenter">
                <thead><tr><th>Mafunzo</th><th>Bei</th><th>Commission</th><th>Kiungo</th></tr></thead>
                <tbody>
                @forelse($courses as $c)
                    @php($pct = (float) ($c->affiliate_percent ?? $default))
                    @continue($pct <= 0)
                    @php($link = route('courses.show', ['course' => $c->slug, 'ref' => $code]))
                    <tr>
                        <td>{{ $c->title }}</td>
                        <td>TSh {{ number_format($c->effectivePrice()) }}</td>
                        <td>{{ rtrim(rtrim(number_format($pct, 2), '0'), '.') }}% (hadi TSh {{ number_format($c->effectivePrice() * $pct / 100) }})</td>
                        <td style="min-width: 22rem">
                            <div class="input-group">
                                <input type="text" class="form-control form-control-sm" readonly value="{{ $link }}" onclick="this.select()">
                                <button type="button" class="btn btn-sm" onclick="navigator.clipboard.writeText('{{ $link }}'); this.textContent='Imenakiliwa'">Nakili</button>
                                <a class="btn btn-sm btn-success" target="_blank" rel="noopener"
                                   href="https://wa.me/?text={{ urlencode($c->title . ' - ' . $link) }}">WhatsApp</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-4">Hakuna kozi zilizochapishwa bado.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @php($labels = ['available' => 'Inapatikana', 'requested' => 'Imeombwa', 'paid' => 'Imelipwa', 'reversed' => 'Imerudishwa'])
    <div class="card">
        <div class="card-header"><h3 class="card-title">Mauzo yako</h3></div>
        <div class="table-responsive">
            <table class="table card-table table-vcenter">
                <thead><tr><th>Tarehe</th><th>Mteja</th><th>Mafunzo</th><th>Bei</th><th>Commission</th><th>Hali</th></tr></thead>
                <tbody>
                @forelse($commissions as $m)
                    <tr>
                        <td>{{ $m->created_at->format('d/m/Y') }}</td>
                        <td>{{ \Illuminate\Support\Str::before($m->order->user->name ?? '-', ' ') }}</td>
                        <td>{{ $m->course->title ?? '-' }}</td>
                        <td>TSh {{ number_format($m->gross_amount) }}</td>
                        <td class="fw-bold">TSh {{ number_format($m->amount) }} ({{ rtrim(rtrim($m->percent, '0'), '.') }}%)</td>
                        <td>{{ $labels[$m->status] ?? $m->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">Hakuna mauzo bado. Anza kusambaza viungo vyako.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $commissions->links() }}</div>
    </div>
@endif
@endsection