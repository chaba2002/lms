@extends('layouts.panel')
@section('title', 'Malipo ya walimu')

@section('content')
<div class="btn-list mb-3">
    @foreach(['requested' => 'Yanasubiri', 'paid' => 'Yamelipwa', 'rejected' => 'Yaliyokataliwa'] as $k => $v)
        <a href="{{ route('admin.payouts.index', ['status' => $k]) }}" class="btn {{ $status === $k ? 'btn-primary' : '' }}">{{ $v }}</a>
    @endforeach
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table card-table table-vcenter">
            <thead><tr><th>Tarehe</th><th>Mwalimu</th><th>Kiasi</th><th>Simu</th><th>Hali</th><th></th></tr></thead>
            <tbody>
            @forelse($payouts as $p)
                <tr>
                    <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $p->instructor->name }} <span class="badge bg-azure-lt">{{ $p->type === 'affiliate' ? 'Affiliate' : 'Mwalimu' }}</span></td>
                    <td class="fw-bold">TSh {{ number_format($p->amount) }}</td>
                    <td>0{{ substr($p->phone, 3) }}</td>
                    <td>{{ $p->status }} @if($p->reference)<div class="text-secondary small">{{ $p->reference }}</div>@endif</td>
                    <td class="text-end">
                        @if($p->status === 'requested')
                            <form method="POST" action="{{ route('admin.payouts.approve', $p) }}" class="d-inline-flex gap-1">
                                @csrf
                                <input name="reference" class="form-control form-control-sm" placeholder="Kumbukumbu ya malipo">
                                <button class="btn btn-sm btn-success" onclick="return confirm('Je, umeshamtumia pesa?')">Idhinisha</button>
                            </form>
                            <form method="POST" action="{{ route('admin.payouts.reject', $p) }}" class="d-inline-flex gap-1 mt-1">
                                @csrf
                                <input name="note" class="form-control form-control-sm" placeholder="Sababu" required minlength="5">
                                <button class="btn btn-sm btn-outline-danger">Kataa</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Hakuna maombi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $payouts->links() }}</div>
</div>
@endsection