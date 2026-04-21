@props(['background' => 'serene-bg', 'padding' => 'py-24'])

<section {{ $attributes->merge(['class' => "$background $padding overflow-hidden relative"]) }}>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        {{ $slot }}
    </div>
</section>
