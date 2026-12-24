@props([
    'src' => null,
    'alt' => '',
    'icon' => 'account_balance',
    'class' => 'w-full h-48',
])

@if ($src)
    <img src="{{ $src }}" alt="{{ $alt }}" {{ $attributes->merge(['class' => "object-cover $class"]) }}>
@else
    <div {{ $attributes->merge(['class' => "bg-gradient-to-br from-primary to-primary-hover text-secondary flex items-center justify-center $class"]) }} aria-label="{{ $alt }}">
        <span class="material-symbols-outlined text-[48px] opacity-80" aria-hidden="true">{{ $icon }}</span>
    </div>
@endif
