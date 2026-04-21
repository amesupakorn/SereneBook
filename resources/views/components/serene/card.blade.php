@props(['padding' => 'p-10'])

<div {{ $attributes->merge(['class' => "no-line-card $padding transition-all duration-300 hover:scale-[1.02]"]) }}>
    {{ $slot }}
</div>
