@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
    $features = \App\Models\LandingFeature::active()->get();
    $colors = [
        'primary' => ['light' => 'bg-brand-50 border-brand-100', 'text' => 'text-brand-700'],
        'success' => ['light' => 'bg-emerald-50 border-emerald-100', 'text' => 'text-emerald-700'],
        'info' => ['light' => 'bg-sky-50 border-sky-100', 'text' => 'text-sky-700'],
        'warning' => ['light' => 'bg-amber-50 border-amber-100', 'text' => 'text-amber-700'],
        'danger' => ['light' => 'bg-rose-50 border-rose-100', 'text' => 'text-rose-700'],
        'purple' => ['light' => 'bg-purple-50 border-purple-100', 'text' => 'text-purple-700'],
        'teal' => ['light' => 'bg-teal-50 border-teal-100', 'text' => 'text-teal-700'],
        'dark' => ['light' => 'bg-zinc-100 border-zinc-200', 'text' => 'text-zinc-800'],
    ];
@endphp

<x-landing-layout>
    <x-slot name="title">Features - {{ $siteName }}</x-slot>

    <!-- Hero -->
    <section class="surface-tint clinical-grid-bg border-b border-zinc-200/80 pt-16 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold uppercase tracking-widest">
                <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                Complete Diagnostic LIS Suite
            </span>

            <h1 class="font-display font-extrabold tracking-tight text-zinc-950 page-headline max-w-4xl mx-auto">
                {!! format_landing_title(\App\Models\SiteSetting::get('features_hero_title', 'Engineered for Diagnostic Precision')) !!}
            </h1>

            <p class="text-base sm:text-lg text-zinc-600 max-w-2xl mx-auto leading-relaxed prose-lead">
                {{ \App\Models\SiteSetting::get('features_hero_desc', 'The most comprehensive suite of laboratory intelligence tools, designed to automate your workflow from sample collection to final report.') }}
            </p>

            <!-- Operations Console Snapshot -->
            <div class="max-w-5xl mx-auto pt-4">
                <div class="bg-zinc-950 rounded-3xl border border-zinc-800 shadow-2xl p-6 text-left text-zinc-100 clinical-dark-grid grid md:grid-cols-4 gap-4">
                    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-4">
                        <p class="font-mono text-[11px] text-zinc-400 mb-1">01 // BILLING &amp; POS</p>
                        <p class="font-display font-bold text-base text-white">Barcoded Accessioning</p>
                        <p class="text-xs text-zinc-400 mt-1">Split payments, packages &amp; B2B rates</p>
                    </div>
                    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-4">
                        <p class="font-mono text-[11px] text-emerald-400 mb-1">02 // ANALYZERS</p>
                        <p class="font-display font-bold text-base text-white">ASTM &amp; HL7 Bridge</p>
                        <p class="text-xs text-zinc-400 mt-1">Direct serial &amp; TCP auto-import</p>
                    </div>
                    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-4">
                        <p class="font-mono text-[11px] text-sky-400 mb-1">03 // PATHOLOGY</p>
                        <p class="font-display font-bold text-base text-white">Smart Reference Engine</p>
                        <p class="text-xs text-zinc-400 mt-1">Age/sex ranges &amp; digital approval</p>
                    </div>
                    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-4">
                        <p class="font-mono text-[11px] text-amber-400 mb-1">04 // REAGENTS</p>
                        <p class="font-display font-bold text-base text-white">Inventory Deduction</p>
                        <p class="text-xs text-zinc-400 mt-1">Test-wise reagent stock alerts</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Spotlight Module -->
    @if($features->count() > 0)
    <section class="py-20 sm:py-24 bg-white border-b border-zinc-100 reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="space-y-6">
                <span class="inline-flex items-center gap-2 text-brand-600 font-bold uppercase tracking-widest text-xs">
                    <i class="feather-cpu" aria-hidden="true"></i> Automation Core
                </span>

                <h2 class="font-display font-extrabold tracking-tight text-zinc-950 section-headline">
                    {{ $features->first()->title }}
                </h2>

                <p class="text-base sm:text-lg text-zinc-600 leading-relaxed prose-lead">
                    {{ $features->first()->description }}
                </p>

                <ul class="space-y-3.5 pt-2">
                    @foreach(['Supports 200+ Analyzer Manufacturers (ASTM / HL7)', 'Real-time Sample & Hardware Synchronization', 'Zero Manual Data Entry Errors'] as $point)
                        <li class="flex items-center gap-3 text-sm font-semibold text-zinc-800">
                            <span class="w-8 h-8 rounded-full bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-700 shrink-0">
                                <i class="feather-check text-xs" aria-hidden="true"></i>
                            </span>
                            <span>{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-zinc-950 rounded-3xl p-6 shadow-2xl border border-zinc-800 text-zinc-100">
                <div class="flex items-center justify-between mb-5 border-b border-zinc-800 pb-4">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500" aria-hidden="true"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500" aria-hidden="true"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                        <span class="ml-3 px-2.5 py-1 bg-zinc-900 rounded-md text-xs text-zinc-400 font-mono border border-zinc-800">analyzer-sync-module</span>
                    </div>
                    <span class="text-[11px] font-mono text-emerald-400">CONNECTED</span>
                </div>

                <div class="space-y-3">
                    <p class="text-[11px] text-zinc-400 uppercase tracking-widest font-mono">Incoming Data Streams</p>
                    @foreach(['CBC Complete (5-Part)', 'Lipid Profile Panel', 'Thyroid (T3 / T4 / TSH)', 'HbA1c HPLC'] as $test)
                        <div class="flex items-center justify-between bg-zinc-900 border border-zinc-800 rounded-xl p-4">
                            <div class="flex items-center gap-3">
                                <i class="feather-activity text-brand-400" aria-hidden="true"></i>
                                <span class="text-sm text-zinc-100 font-medium">{{ $test }}</span>
                            </div>
                            <span class="text-[11px] text-emerald-300 font-mono font-semibold bg-emerald-500/15 border border-emerald-500/25 px-2.5 py-1 rounded-md">AUTO-SYNCED</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Full Feature Matrix -->
    <section class="py-20 sm:py-24 bg-zinc-50 border-b border-zinc-200/80 reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold text-brand-600 uppercase tracking-widest mb-2.5 block">Complete Matrix</span>
                <h2 class="font-display font-extrabold text-zinc-950 tracking-tight section-headline">Everything Built Into One Platform</h2>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 auto-rows-fr">
                @foreach($features as $feature)
                    @php $c = $colors[$feature->color] ?? $colors['primary']; @endphp
                    <div class="bg-white rounded-2xl p-7 border border-zinc-200 shadow-xs hover:border-brand-300 hover:shadow-md transition-all flex flex-col">
                        <div class="w-11 h-11 {{ $c['light'] }} {{ $c['text'] }} rounded-xl border flex items-center justify-center mb-5 shrink-0">
                            <i class="{{ $feature->icon }} text-lg" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-display text-xl font-bold text-zinc-950 mb-2.5">{{ $feature->title }}</h3>
                        <p class="text-sm text-zinc-600 leading-relaxed">{{ $feature->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Working CTA -->
    <section class="py-20 sm:py-24 bg-brand-700 text-white text-center">
        <div class="max-w-3xl mx-auto px-4 space-y-6">
            <h2 class="font-display font-extrabold section-headline text-white">Modernize Your Diagnostic Lab Today</h2>
            <p class="text-base sm:text-lg text-brand-100">Stop juggling disconnected spreadsheets and manual paper logs.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-3.5 pt-2">
                <a href="{{ route('enquiry') }}" class="inline-flex justify-center items-center gap-2 min-h-12 px-8 py-3.5 bg-white text-brand-800 hover:bg-zinc-100 rounded-xl font-bold text-sm sm:text-base shadow-lg transition-colors">
                    <span>Request Live Demo</span>
                    <i class="feather-arrow-right text-sm" aria-hidden="true"></i>
                </a>
                <a href="{{ route('contact') }}" class="inline-flex justify-center items-center min-h-12 px-8 py-3.5 bg-brand-800 hover:bg-brand-900 text-white rounded-xl font-semibold text-sm sm:text-base border border-brand-500 transition-colors">
                    Contact Sales Team
                </a>
            </div>
        </div>
    </section>
</x-landing-layout>
