@props(['name', 'label', 'type' => 'text', 'required' => false, 'hint' => null, 'value' => null])

<div class="mb-3">
    <label class="form-label {{ $required ? 'required' : '' }}" for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}"
        @if($type !== 'password') value="{{ old($name, $value) }}" @endif
        {{ $attributes->merge(['class' => 'form-control' . ($errors->has($name) ? ' is-invalid' : '')]) }}>
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if($hint)<small class="form-hint">{{ $hint }}</small>@endif
</div>