@foreach(['status' => 'success', 'warning' => 'warning', 'error' => 'danger'] as $key => $type)
    @if(session($key))
        <div class="alert alert-{{ $type }}" role="alert">{{ session($key) }}</div>
    @endif
@endforeach