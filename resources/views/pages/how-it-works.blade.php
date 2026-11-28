@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
    $steps = [
        [
            'step' => '01',
            'title' => 'Patient Registration & Smart Billing',
            'desc' => 'Register walk-in, doctor-referred, or B2B collection center patients in seconds. Auto-generate sample barcodes, apply memberships or voucher discounts, and settle multi-mode invoices.',
            'icon' => 'feather-user-plus',
            'badge' => 'bg-brand-50 text-brand-700 border-brand-200',
            'features' => ['Thermal barcode stickers', 'Split UPI + cash payments', 'B2B partner pricing', 'Test & package bundling'],
            'meta' => 'POS & ACCESSIONING',
            'snippet' => ['Patient: Meera Iyer (29F)', 'Barcode: LAB-2611-8910', 'Invoice: Paid & Queued'],
        ],
        [
            'step' => '02',
            'title' => 'Sample Processing & Analyzer Sync',
            'desc' => 'Route barcoded tubes from collection centers or home visits to the lab bench. Results sync directly from analyzers via ASTM/HL7 drivers or structured formula entry.',
            'icon' => 'feather-cpu',
            'badge' => 'bg-sky-50 text-sky-700 border-sky-200',
            'features' => ['ASTM / HL7 live import', 'Home visit rider tracking', 'Auto age/sex ref ranges', 'Consumption deduction'],
            'meta' => 'BENCH & ANALYZER BRIDGE',
            'snippet' => ['Analyzer: Mindray BC-5150', 'Params Matched: 22/22', 'Alerts: 1 High Flagged'],
        ],
        [
            'step' => '03',
            'title' => 'Pathologist Verification & Approval',
            'desc' => 'Pathologists inspect abnormal highlights, review historical delta values, attach clinical interpretation notes, and approve reports with authorized digital signatures.',
            'icon' => 'feather-check-circle',
            'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'features' => ['Digital e-signatures', 'Clinical interpretation', 'QR authenticity hash', 'Audit-logged changes'],
            'meta' => 'CLINICAL SIGN-OFF',
            'snippet' => ['Reviewer: MD Pathologist', 'Abnormal Flags Verified', 'Status: Approved PDF Ready'],
        ],
        [
            'step' => '04',
            'title' => 'Automated Delivery & Partner Settlements',
            'desc' => 'Share downloadable QR-verified reports immediately via Patient Portal, WhatsApp, or B2B Center dashboards, while doctor and agent commissions settle transparently.',
            'icon' => 'feather-send',
            'badge' => 'bg-amber-50 text-amber-700 border-amber-200',
            'features' => ['Patient Download Portal', 'WhatsApp share links', 'Collection center ledger', 'Doctor/Agent payouts'],
            'meta' => 'DELIVERY & RECONCILIATION',
            'snippet' => ['Portal Status: Published', 'CC Balance Updated', 'Payout Entry Logged'],
        ],
    ];
@endphp

<x-landing-layout>
    <x-slot name="title">How It Works - {{ $siteName }}</x-slot>

    <!-- Hero -->
    <section class="surface-tint clinical-grid-bg border-b border-zinc-200/80 pt-16 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-zinc-200 shadow-xs text-brand-700 text-xs font-bold uppercase tracking-widest">
                4-Stage Diagnostic Workflow
            </span>
            <h1 class="font-display font-extrabold tracking-tight text-zinc-950 page-headline max-w-4xl mx-auto">
                {!! format_landing_title(\App\Models\SiteSetting::get('how_hero_title', 'How ZytrixonLabs *Automates Your Lab*')) !!}
            </h1>
            <p class="text-base sm:text-lg text-zinc-600 max-w-2xl mx-auto leading-relaxed prose-lead">
                {{ \App\Models\SiteSetting::get('how_hero_desc', 'A step-by-step look at how samples move from collection to automated reporting with zero manual friction.') }}
            </p>
        </div>
    </section>

    <!-- Steps Pipeline -->
    <section class="py-20 sm:py-24 bg-white border-b border-zinc-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14 sm:space-y-20">
            @foreach($steps as $i => $step)
                <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center reveal">
                    <div class="lg:col-span-7 {{ $i % 2 !== 0 ? 'lg:order-2' : '' }} space-y-5">
                        <div class="flex items-center gap-3.5">
                            <span class="px-3.5 py-1.5 rounded-xl border font-mono font-bold text-sm {{ $step['badge'] }}">STEP {{ $step['step'] }}</span>
                            <div class="h-px flex-1 bg-zinc-200"></div>
                        </div>

                        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-zinc-950 tracking-tight">{{ $step['title'] }}</h2>
                        <p class="text-zinc-600 leading-relaxed text-sm sm:text-base prose-lead">{{ $step['desc'] }}</p>

                        <div class="grid sm:grid-cols-2 gap-3 pt-1">
                            @foreach($step['features'] as $feat)
                                <div class="flex items-center gap-2.5 text-sm font-medium text-zinc-800">
                                    <i class="feather-check text-emerald-600 shrink-0" aria-hidden="true"></i>
                                    <span>{{ $feat }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="lg:col-span-5 {{ $i % 2 !== 0 ? 'lg:order-1' : '' }}">
                        <div class="bg-zinc-950 text-white rounded-3xl p-6 border border-zinc-800 shadow-xl space-y-5">
                            <div class="flex items-center justify-between border-b border-zinc-800 pb-3.5">
                                <span class="font-mono text-[11px] text-zinc-400">{{ $step['meta'] }}</span>
                                <span class="w-9 h-9 rounded-xl bg-brand-600/20 border border-brand-500/30 text-brand-400 flex items-center justify-center">
                                    <i class="{{ $step['icon'] }}" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div class="space-y-2.5">
                                @foreach($step['snippet'] as $line)
                                    <div class="bg-zinc-900 border border-zinc-800 rounded-xl px-4 py-3 font-mono text-xs text-zinc-200 flex items-center gap-2.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0" aria-hidden="true"></span>
                                        <span>{{ $line }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Working CTA -->
    <section class="py-20 sm:py-24 bg-zinc-50 text-center">
        <div class="max-w-3xl mx-auto px-4 space-y-6">
            <h2 class="font-display font-extrabold text-zinc-950 section-headline">Ready to Streamline Every Sample?</h2>
            <p class="text-zinc-600 text-base sm:text-lg prose-lead mx-auto">Book a live session with our onboarding specialists to map your branches, machines, and B2B centers.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-3.5 pt-2">
                <a href="{{ route('enquiry') }}" class="inline-flex justify-center items-center gap-2 min-h-12 px-8 py-3.5 bg-zinc-950 hover:bg-brand-600 text-white rounded-xl font-semibold text-sm sm:text-base shadow-lg transition-colors">
                    <span>Request Demo</span>
                    <i class="feather-arrow-right text-sm" aria-hidden="true"></i>
                </a>
                <a href="{{ route('contact') }}" class="inline-flex justify-center items-center min-h-12 px-8 py-3.5 bg-white text-zinc-800 hover:bg-zinc-100 border border-zinc-200 rounded-xl font-semibold text-sm sm:text-base transition-colors">
                    Contact Us
                </a>
            </div>
        </div>
    </section>
</x-landing-layout>
