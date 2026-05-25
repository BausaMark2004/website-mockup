@extends('layouts.app')

@section('content')

<section class="relative overflow-hidden">

    <div class="absolute inset-0 bg-gradient-to-br from-sky-500/10 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-6 py-32 relative">

        <div class="max-w-4xl">

            <p class="uppercase tracking-[0.3em] text-sky-400 text-xs font-semibold mb-6">
                Filipino Engineering Excellence
            </p>

            <h1 class="text-5xl md:text-7xl font-black leading-none tracking-tight">
                Filipino Ingenuity
                <br>
                Conquering
                <br>
                Global Technology
            </h1>

            <p class="mt-8 text-lg text-slate-400 max-w-2xl leading-relaxed">
                Pioneering machine automation and systems integration
                since 2003.
            </p>

            <div class="flex flex-wrap gap-4 mt-10">

                <x-button href="/contact">
                    Begin Asset Evaluation
                </x-button>

                <x-button href="/services" variant="outline">
                    Explore Services
                </x-button>

            </div>

        </div>

    </div>

</section>

<section class="py-32 border-t border-slate-800">

    <div class="max-w-7xl mx-auto px-6">

        <x-section-heading
            eyebrow="Core Services"
            title="Advanced Industrial Solutions"
            description="Comprehensive automation and systems integration services tailored for modern manufacturing."
        />

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            <x-service-card
                title="Robotic Systems"
                description="Intelligent robotic integration solutions for industrial automation."
            />

            <x-service-card
                title="Machine Vision"
                description="High precision inspection and machine vision systems."
            />

            <x-service-card
                title="Systems Integration"
                description="Full industrial systems integration and optimization."
            />

        </div>

    </div>

</section>

<section class="py-32 border-t border-slate-800">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-20 items-center">

            <div>

                <p class="uppercase tracking-[0.3em] text-sky-400 text-xs font-semibold mb-6">
                    About Inzpect
                </p>

                <h2 class="text-5xl font-black tracking-tight leading-tight">
                    Built on
                    Filipino Excellence
                </h2>

            </div>

            <div class="space-y-6 text-slate-400 leading-relaxed text-lg">

                <p>
                    Pioneered in May 2003 to meet increasing demands
                    for automation in local and multinational industries.
                </p>

                <p>
                    Inzpect Technologies continues to deliver advanced
                    industrial solutions through innovation, precision,
                    and engineering excellence.
                </p>

                <p>
                    We strive to provide world-class automation systems
                    that empower modern manufacturing industries.
                </p>

            </div>

        </div>

    </div>

</section>

<section class="py-24 border-t border-slate-800 bg-[#111827]">

    <div class="max-w-7xl mx-auto px-6">

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

            <div>
                <h3 class="text-6xl font-black text-sky-400">
                    20+
                </h3>

                <p class="mt-4 text-slate-400">
                    Years of Excellence
                </p>
            </div>

            <div>
                <h3 class="text-6xl font-black text-sky-400">
                    500+
                </h3>

                <p class="mt-4 text-slate-400">
                    Machines Delivered
                </p>
            </div>

            <div>
                <h3 class="text-6xl font-black text-sky-400">
                    100+
                </h3>

                <p class="mt-4 text-slate-400">
                    Global Clients
                </p>
            </div>

            <div>
                <h3 class="text-6xl font-black text-sky-400">
                    6
                </h3>

                <p class="mt-4 text-slate-400">
                    Core Services
                </p>
            </div>

        </div>

    </div>

</section>

<section class="py-32 border-t border-slate-800">

    <div class="max-w-7xl mx-auto px-6">

        <x-section-heading
            eyebrow="Featured Products"
            title="Industrial Automation Technologies"
            description="Advanced systems engineered for precision manufacturing and industrial optimization."
        />

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            <div class="group overflow-hidden rounded-2xl border border-slate-800 bg-[#111827]">

                <div class="h-64 bg-slate-900"></div>

                <div class="p-8">

                    <h3 class="text-2xl font-bold mb-4">
                        Vision Inspection Machine
                    </h3>

                    <p class="text-slate-400 leading-relaxed">
                        High precision automated inspection system.
                    </p>

                </div>

            </div>

            <div class="group overflow-hidden rounded-2xl border border-slate-800 bg-[#111827]">

                <div class="h-64 bg-slate-900"></div>

                <div class="p-8">

                    <h3 class="text-2xl font-bold mb-4">
                        Laser Marking System
                    </h3>

                    <p class="text-slate-400 leading-relaxed">
                        Industrial laser marking and engraving solution.
                    </p>

                </div>

            </div>

            <div class="group overflow-hidden rounded-2xl border border-slate-800 bg-[#111827]">

                <div class="h-64 bg-slate-900"></div>

                <div class="p-8">

                    <h3 class="text-2xl font-bold mb-4">
                        Robotic Integration Cell
                    </h3>

                    <p class="text-slate-400 leading-relaxed">
                        Intelligent robotic automation systems.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="py-32 border-t border-slate-800">

    <div class="max-w-5xl mx-auto px-6">

        <div class="bg-sky-500 rounded-3xl p-16 text-center">

            <p class="uppercase tracking-[0.3em] text-xs font-semibold mb-6 text-sky-100">
                Start Your Project
            </p>

            <h2 class="text-5xl font-black leading-tight">
                Let’s Build
                The Future
                Together
            </h2>

            <p class="mt-8 text-sky-100 text-lg leading-relaxed max-w-2xl mx-auto">
                Partner with Inzpect Technologies for innovative
                automation and systems integration solutions.
            </p>

            <div class="mt-10">

                <x-button
                    href="/contact"
                    class="bg-black text-white hover:bg-slate-900"
                >
                    Contact Us
                </x-button>

            </div>

        </div>

    </div>

</section>
@endsection