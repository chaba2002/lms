@extends('layouts.panel')
@section('title', 'Malipo yangu')

@section('content')
@php($enum = \App\Enums\OrderStatus::class)
<div class="card">
    <div class="table-responsive">
        <table class="table card-table table-vcenter">
            <thead>
                <tr>
                    <th>Tarehe</th>
                    <th>Kumbukumbu</th>
                    <th>Kozi</th>
                    <th>Kiasi</th>
                    <th>Hali</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($orders as $order)
                @php([$label, $color] = match ($order->status) {
                    $enum::Paid => ['Imelipwa', 'green'],
                    $enum::Pending => ['Inasubiri malipo', 'yellow'],
                    $enum::Refunded => ['Imerudishiwa pesa', 'azure'],
                    $enum::Expired => ['Imeisha muda', 'secondary'],
                    $enum::Cancelled => ['Imeghairiwa', 'secondary'],
                    default => [$order->status->value, 'secondary'],
                })
                <tr>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-secondary">{{ $order->reference }}</td>
                    <td>{{ $order->course_title }}</td>
                    <td>TSh {{ number_format($order->amount) }}</td>
                    <td><span class="badge bg-{{ $color }}-lt">{{ $label }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('student.orders.show', $order) }}" class="btn btn-sm">Angalia</a>
                        @if($order->status === $enum::Pending)
                            <a href="{{ route('payment.status', $order) }}" class="btn btn-sm btn-primary">Kamilisha malipo</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-secondary py-4">
                        Hujalipia Mafunzo yoyote bado. <a href="{{ route('courses.index') }}">Tazama Mafunzo</a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $orders->links() }}</div>
</div>
@endsection