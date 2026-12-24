@props([
    'src' => null,
    'alt' => '',
    'icon' => 'account_balance',
    'class' => 'w-full h-48',
])

@php
    $fallback = asset('images/default-portal.svg');
    $resolvedSrc = $fallback;

    if (is_string($src) && trim($src) !== '') {
        $trimmed = trim($src);
        if (\Illuminate\Support\Str::startsWith($trimmed, ['http://', 'https://', 'data:'])) {
            $resolvedSrc = $trimmed;
        } else {
            $relative = ltrim($trimmed, '/');
            if (file_exists(public_path($relative))) {
                $resolvedSrc = asset($relative);
            }
        }
    }
@endphp

<img src="{{ $resolvedSrc }}"
     alt="{{ $alt }}"
     loading="lazy"
     onerror="this.onerror=null;this.src='{{ $fallback }}';"
     {{ $attributes->merge(['class' => "object-cover bg-primary $class"]) }}>
