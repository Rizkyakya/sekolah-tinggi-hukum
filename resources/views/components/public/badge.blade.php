@props([
    'variant' => 'gold',
    'icon' => null,
])

@php
    $classes = match ($variant) {
        'primary' => 'bg-primary-container text-on-primary-container rounded',
        'success' => 'bg-success-container text-on-success-container rounded-full',
        'warning' => 'bg-warning-container text-on-warning-container rounded-full',
        default => 'bg-secondary-container text-on-secondary-container rounded-full',
    };
@endphp

<span {{ $attributes->merge(['role' => 'status', 'class' => "inline-flex items-center gap-1.5 px-3 py-1 font-label text-label-sm font-semibold $classes"]) }}>
    @if ($icon)
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ $icon }}</span>
    @endif
    {{ $slot }}
</span>
