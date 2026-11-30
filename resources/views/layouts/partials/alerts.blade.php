@foreach(['status' => 'success', 'warning' => 'warning', 'error' => 'danger'] as $key => $type)
    @if(session($key))
        <div class="alert alert-{{ $type }}" role="alert">{{ session($key) }}</div>
    @endif

    @if(session('temp_password'))
    <div class="alert alert-warning" role="alert">
        <div class="fw-bold mb-1">
            Nenosiri la muda: <code class="fs-3 user-select-all">{{ session('temp_password') }}</code>
        </div>
        <div>{{ session('temp_note') }}</div>
    </div>
@endif
@endforeach
