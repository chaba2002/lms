@extends('layouts.panel')
@section('title', 'Ujumbe wa mawasiliano')

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead><tr><th>Mtumaji</th><th>Ujumbe</th><th>Tarehe</th><th class="w-1"></th></tr></thead>
            <tbody>
            @forelse($messages as $msg)
                <tr class="{{ $msg->read_at ? '' : 'fw-medium' }}">
                    <td>
                        {{ $msg->name }}
                        @unless($msg->read_at)<span class="badge bg-blue-lt ms-1">Mpya</span>@endunless
                        <div class="text-secondary small">{{ $msg->phone ?? '' }} {{ $msg->email ?? '' }}</div>
                    </td>
                    <td style="max-width: 28rem">
                        <details>
                            <summary>{{ \Illuminate\Support\Str::limit($msg->subject ?: $msg->message, 70) }}</summary>
                            <div class="mt-2 text-secondary" style="white-space: pre-wrap">{{ $msg->message }}</div>
                        </details>
                    </td>
                    <td class="text-secondary">{{ $msg->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-nowrap">
                        <form method="POST" action="{{ route('admin.messages.update', $msg) }}" class="d-inline">
                            @csrf
                            @method('PUT')
                            <button class="btn btn-sm btn-outline-primary">{{ $msg->read_at ? 'Rudisha mpya' : 'Imesomwa' }}</button>
                        </form>
                        <button type="button" class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal" data-bs-target="#delete-modal"
                                data-action="{{ route('admin.messages.destroy', $msg) }}"
                                data-name="ujumbe wa {{ $msg->name }}">Futa</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">Hakuna ujumbe bado.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($messages->hasPages())
        <div class="card-footer d-flex justify-content-end">{{ $messages->links() }}</div>
    @endif
</div>
@endsection