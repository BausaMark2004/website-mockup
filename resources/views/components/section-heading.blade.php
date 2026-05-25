@props([
    'eyebrow' => '',
    'title' => '',
    'description' => ''
])

<div class="max-w-3xl mb-16">

    <p class="uppercase tracking-[0.3em] text-sky-400 text-xs font-semibold mb-4">
        {{ $eyebrow }}
    </p>

    <h2 class="text-4xl md:text-5xl font-black tracking-tight">
        {{ $title }}
    </h2>

    @if($description)
        <p class="mt-6 text-slate-400 text-lg leading-relaxed">
            {{ $description }}
        </p>
    @endif

</div>