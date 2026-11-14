@props(['label', 'value', 'icon' => 'chart-bar', 'color' => 'primary'])

<div class="card card-sm">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-auto">
                <span class="bg-{{ $color }} text-white avatar"><i class="ti ti-{{ $icon }} fs-2"></i></span>
            </div>
            <div class="col">
                <div class="fw-medium">{{ $value }}</div>
                <div class="text-secondary">{{ $label }}</div>
            </div>
        </div>
    </div>
</div>