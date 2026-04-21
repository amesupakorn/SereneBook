@props(['variant' => 'primary'])

@php
    $baseClasses = "inline-flex items-center justify-center px-8 py-4 rounded-full font-display font-semibold text-base transition-all duration-300 ambient-shadow hover:-translate-y-0.5 active:translate-y-0";
    
    $variants = [
        'primary' => "$baseClasses bg-gradient-to-br from-serene-primary to-serene-primary-dim text-white hover:brightness-110",
        'secondary' => "$baseClasses bg-serene-surface-lowest text-serene-primary hover:bg-serene-surface-high border-none",
    ];
@endphp

<button {{ $attributes->merge(['class' => $variants[$variant] ?? $variants['primary']]) }}>
    {{ $slot }}
</button>
