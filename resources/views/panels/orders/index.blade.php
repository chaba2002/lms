@extends('layouts.panel')
@section('title', 'Malipo yangu')

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Risiti</th><th>Mafunzo</th><th>Kiasi</th><th>Hali</th><th>Tarehe</th><th class="w-1"></th></tr></thead>
            <tbody>
            @forelse($orders as $order)
                <tr>
                    <td class="fw-medium">{{ $order->reference }}</td>
                    <td>{{ $order->course_title }}</td>
                    <td>TSh {{ number_format($order->amount) }}</td>
                    <td><x-status-badge :status="$order->status" /></td>
                    <td class="text-secondary">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($order->status === \App\Enums\OrderStatus::Pending)
                            <a href="{{ route('payment.status', $order) }}" class="btn btn-sm btn-primary">Endelea kulipa</a>
                        @else
                            <a href="{{ route('student.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Risiti</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Bado hujafanya malipo yoyote.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())<div class="card-footer d-flex justify-content-end">{{ $orders->links() }}</div>@endif
</div>
@endsection