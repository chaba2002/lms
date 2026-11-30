@extends('layouts.panel')
@section('title', 'Oda')

@section('content')
<div class="row row-cards mb-3">
    <div class="col-md-4"><x-stat-card label="Mapato yaliyothibitishwa" :value="'TSh ' . number_format($totals['revenue'])" icon="cash" color="green" /></div>
    <div class="col-md-4"><x-stat-card label="Oda zilizolipwa" :value="$totals['paid']" icon="circle-check" /></div>
    <div class="col-md-4"><x-stat-card label="Zinazosubiri malipo" :value="$totals['pending']" icon="clock" color="orange" /></div>
</div>

<form method="GET" class="card mb-3">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-md-4"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Risiti, kozi, jina au simu..."></div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Hali zote</option>
                    @foreach(\App\Enums\OrderStatus::cases() as $s)
                        <option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control"></div>
            <div class="col-md-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control"></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Chuja</button></div>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Risiti</th><th>Mwanafunzi</th><th>Kozi</th><th>Kiasi</th><th>Hali</th><th>Tarehe</th><th class="w-1"></th></tr></thead>
            <tbody>
            @forelse($orders as $order)
                <tr>
                    <td class="fw-medium">{{ $order->reference }}</td>
                    <td>{{ $order->user->name }}<div class="small text-secondary">+{{ $order->user->phone }}</div></td>
                    <td>{{ $order->course_title }}</td>
                    <td>TSh {{ number_format($order->amount) }}</td>
                    <td><x-status-badge :status="$order->status" /></td>
                    <td class="text-secondary">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Fungua</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">Hakuna oda zilizopatikana.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())<div class="card-footer d-flex justify-content-end">{{ $orders->links() }}</div>@endif
</div>
@endsection