@props([
    'title',
    'description'
])

<div class="bg-[#111827]
            border border-slate-800
            rounded-2xl
            p-8
            hover:border-sky-500/50
            hover:-translate-y-2
            transition
            duration-300">

    <h3 class="text-2xl font-bold mb-4">
        {{ $title }}
    </h3>

    <p class="text-slate-400 leading-relaxed">
        {{ $description }}
    </p>

</div>