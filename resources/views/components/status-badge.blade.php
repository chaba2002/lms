@props(['status'])

<span class="badge bg-{{ $status->color() }}-lt">{{ $status->label() }}</span>