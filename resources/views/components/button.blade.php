@props([
    'href' => null,
    'variant' => 'primary'
])

@php
    $classes = match($variant) {
        'primary' => 'bg-sky-500 hover:bg-sky-400 text-white',
        'outline' => 'border border-slate-700 hover:border-sky-400 hover:text-sky-400',
        default => 'bg-slate-800'
    };
@endphp

@if ($href)
    <a href="{{ $href }}"
       {{ $attributes->merge([
            'class' => "inline-flex items-center justify-center px-8 py-4 rounded-lg transition font-semibold $classes"
       ]) }}>
        {{ $slot }}
    </a>
@else
    <button
        {{ $attributes->merge([
            'class' => "inline-flex items-center justify-center px-8 py-4 rounded-lg transition font-semibold $classes"
        ]) }}>
        {{ $slot }}
    </button>
@endif