@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
    $heroTitle = \App\Models\SiteSetting::get('hero_title', 'Modern Laboratories Run on *ZytrixonLabs*');
    $heroSubtitle = \App\Models\SiteSetting::get('hero_subtitle', 'The all-in-one cloud LIS platform. Connect analyzers, manage partners, and automate reporting with zero paper friction.');
    $heroCta = \App\Models\SiteSetting::get('hero_cta_text', 'Book a Demo');
    $heroImage = \App\Models\SiteSetting::get('hero_image');

    $homeStatsTitle = \App\Models\SiteSetting::get('home_stats_title', 'Powering 500+ Diagnostic Centers');
    $homeStatsLogos = array_filter(array_map('trim', explode(',', \App\Models\SiteSetting::get('home_stats_logos', 'METROLAB, QUANTUM DIAG, COREPATH, APEXVUE, LIFEBLOOM'))));
    $homeFrictionTitle = \App\Models\SiteSetting::get('home_friction_title', 'Tired of Paper Friction?');
    $homeFrictionDesc = \App\Models\SiteSetting::get('home_friction_desc', 'Legacy systems and manual entry lead to lost samples, delayed reports, and frustrated partners.');
    $homeFeaturesTitle = \App\Models\SiteSetting::get('home_features_title', 'Everything your lab needs.');
    $homeFeaturesDesc = \App\Models\SiteSetting::get('home_features_desc', 'A comprehensive LIS platform to run your diagnostic business.');
    $homeStepsTitle = \App\Models\SiteSetting::get('home_steps_title', 'Four Steps to Automation');
    $homeStepsList = array_values(array_filter(array_map('trim', explode(',', \App\Models\SiteSetting::get('home_steps_list', 'Register Patient, Process Sample, Verify Results, Auto-Deliver WhatsApp')))));
    $homeConnectTitle = \App\Models\SiteSetting::get('home_connect_title', 'Seamlessly Connects With');
    $homeConnectList = array_values(array_filter(array_map('trim', explode(',', \App\Models\SiteSetting::get('home_connect_list', 'WhatsApp API, Razorpay, Stripe, Sysmex Analyzers, Erba Analyzers, Cloud R2')))));
    $homeTestimonialTitle = \App\Models\SiteSetting::get('home_testimonial_title', 'Trusted by Professionals');
    $homePricingTitle = \App\Models\SiteSetting::get('home_pricing_title', 'Transparent Pricing');
    $homePricingDesc = \App\Models\SiteSetting::get('home_pricing_desc', 'Simple plans designed to scale with your laboratory\'s growth.');

    $heroStats = array_filter([
        ['val' => \App\Models\SiteSetting::get('home_hero_stat_1_val', '10M+'), 'label' => \App\Models\SiteSetting::get('home_hero_stat_1_label', 'Reports Generated')],
        ['val' => \App\Models\SiteSetting::get('home_hero_stat_2_val', '99.9%'), 'label' => \App\Models\SiteSetting::get('home_hero_stat_2_label', 'System Uptime')],
        ['val' => \App\Models\SiteSetting::get('home_hero_stat_3_val', '500+'), 'label' => \App\Models\SiteSetting::get('home_hero_stat_3_label', 'Active Labs')],
        ['val' => \App\Models\SiteSetting::get('home_hero_stat_4_val', '0'), 'label' => \App\Models\SiteSetting::get('home_hero_stat_4_label', 'Data Breaches')],
    ], fn ($s) => !empty($s['val']));

    $frictionItems = array_filter([
        ['old' => \App\Models\SiteSetting::get('home_friction_old_1', 'Manual Data Entry'), 'new' => \App\Models\SiteSetting::get('home_friction_new_1', 'Auto-synced Machine Results')],
        ['old' => \App\Models\SiteSetting::get('home_friction_old_2', 'Delayed B2B Settlements'), 'new' => \App\Models\SiteSetting::get('home_friction_new_2', 'Real-time Partner Payouts')],
        ['old' => \App\Models\SiteSetting::get('home_friction_old_3', 'No Patient Tracking'), 'new' => \App\Models\SiteSetting::get('home_friction_new_3', 'Automated WhatsApp Tracking')],
    ], fn ($f) => !empty($f['old']));

    $features = \App\Models\LandingFeature::active()->get();
    $testimonials = \App\Models\LandingTestimonial::active()->get();
    $faqs = \App\Models\LandingFaq::active()->take(5)->get();
    $plans = \App\Models\LandingPlan::active()->orderBy('sort_order')->get();
    $contactEmail = \App\Models\SiteSetting::get('contact_email', 'support@zytrixonlabs.com');
    $contactPhone = \App\Models\SiteSetting::get('contact_phone', '+91 98765 43210');

    $featureColorMap = [
        'primary' => ['bg' => 'bg-brand-50', 'text' => 'text-brand-600', 'border' => 'border-brand-100'],
        'success' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'border' => 'border-emerald-100'],
        'info' => ['bg' => 'bg-sky-50', 'text' => 'text-sky-600', 'border' => 'border-sky-100'],
        'warning' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'border' => 'border-amber-100'],
        'danger' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'border' => 'border-rose-100'],
        'purple' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'border' => 'border-purple-100'],
        'teal' => ['bg' => 'bg-teal-50', 'text' => 'text-teal-600', 'border' => 'border-teal-100'],
        'dark' => ['bg' => 'bg-zinc-100', 'text' => 'text-zinc-800', 'border' => 'border-zinc-200'],
    ];

    $planGridCols = match (min($plans->count(), 3)) {
        1 => 'lg:grid-cols-1 max-w-md',
        2 => 'lg:grid-cols-2 max-w-4xl',
        default => 'lg:grid-cols-3 max-w-6xl',
    };
@endphp

<x-landing-layout>
    <x-slot name="title">{{ \App\Models\SiteSetting::get('meta_title', $siteName . ' - Precision Diagnostics') }}</x-slot>

    <!-- 1. Hero Section -->
    <section class="relative surface-tint clinical-grid-bg border-b border-zinc-200/70 pt-14 pb-20 lg:pt-20 lg:pb-24 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-12 lg:gap-10 items-center">
                <div class="lg:col-span-6 space-y-7">
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-white border border-zinc-200 shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                        <span class="text-xs font-semibold text-zinc-800 tracking-wide">Cloud Diagnostic Operating System</span>
                    </div>

                    <h1 class="font-display font-extrabold text-zinc-950 tracking-tight hero-headline">
                        {!! format_landing_title($heroTitle) !!}
                    </h1>

                    <p class="text-base sm:text-lg text-zinc-600 leading-relaxed prose-lead">
                        {{ $heroSubtitle }}
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3.5 pt-1">
                        <a href="#contact"
                           class="inline-flex justify-center items-center gap-2 min-h-12 px-7 py-3.5 bg-zinc-950 hover:bg-brand-600 text-white rounded-xl font-semibold text-sm sm:text-base shadow-lg shadow-zinc-950/15 transition-colors">
                            <span>{{ $heroCta }}</span>
                            <i class="feather-arrow-right text-sm" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('portal.login') }}"
                           class="inline-flex justify-center items-center gap-2 min-h-12 px-7 py-3.5 bg-white hover:bg-zinc-50 text-zinc-800 rounded-xl font-semibold text-sm sm:text-base border border-zinc-200 shadow-xs transition-colors">
                            <i class="feather-download-cloud text-brand-600 text-base" aria-hidden="true"></i>
                            <span>Download Report</span>
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 pt-3 border-t border-zinc-200/80 text-xs sm:text-sm font-medium text-zinc-600">
                        <span class="inline-flex items-center gap-1.5"><i class="feather-check-circle text-emerald-600" aria-hidden="true"></i> 200+ Analyzer Protocols</span>
                        <span class="inline-flex items-center gap-1.5"><i class="feather-check-circle text-emerald-600" aria-hidden="true"></i> QR Verified PDFs</span>
                        <span class="inline-flex items-center gap-1.5"><i class="feather-check-circle text-emerald-600" aria-hidden="true"></i> Multi-Branch B2B Ledger</span>
                    </div>
                </div>

                <!-- Hero Live LIS Product Showcase (or Custom Uploaded Hero Image) -->
                <div class="lg:col-span-6">
                    @if($heroImage)
                        <div class="bg-white rounded-3xl border border-zinc-200 shadow-2xl shadow-zinc-900/10 p-2.5">
                            <img src="{{ secure_storage_url($heroImage) }}"
                                 alt="{{ $siteName }} Laboratory Dashboard"
                                 class="w-full h-auto aspect-[4/3] object-cover rounded-2xl">
                        </div>
                    @else
                        <div class="bg-zinc-950 rounded-3xl border border-zinc-800 shadow-2xl shadow-zinc-950/20 p-5 sm:p-6 text-zinc-100 clinical-dark-grid">
                            <!-- Console Chrome -->
                            <div class="flex items-center justify-between gap-3 pb-4 mb-5 border-b border-zinc-800">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-zinc-700" aria-hidden="true"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-zinc-700" aria-hidden="true"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-zinc-700" aria-hidden="true"></span>
                                    <span class="ml-2 font-mono text-xs text-zinc-400">lab.command-center</span>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-300 font-mono text-[11px] font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                                    BRIDGE LIVE
                                </span>
                            </div>

                            <!-- Live KPI Strip -->
                            <div class="grid grid-cols-3 gap-3 mb-5">
                                <div class="bg-zinc-900/90 border border-zinc-800 rounded-xl p-3.5">
                                    <p class="text-[11px] font-medium text-zinc-400 mb-1">Samples Today</p>
                                    <p class="font-display text-xl sm:text-2xl font-bold text-white tabular-nums">418</p>
                                    <p class="font-mono text-[11px] text-emerald-400 mt-0.5">+14.2% TAT</p>
                                </div>
                                <div class="bg-zinc-900/90 border border-zinc-800 rounded-xl p-3.5">
                                    <p class="text-[11px] font-medium text-zinc-400 mb-1">Auto-Synced</p>
                                    <p class="font-display text-xl sm:text-2xl font-bold text-white tabular-nums">98.4%</p>
                                    <p class="font-mono text-[11px] text-sky-400 mt-0.5">ASTM E1394</p>
                                </div>
                                <div class="bg-zinc-900/90 border border-zinc-800 rounded-xl p-3.5">
                                    <p class="text-[11px] font-medium text-zinc-400 mb-1">Avg Turnaround</p>
                                    <p class="font-display text-xl sm:text-2xl font-bold text-white tabular-nums">38m</p>
                                    <p class="font-mono text-[11px] text-amber-400 mt-0.5">QR Ready</p>
                                </div>
                            </div>

                            <!-- Live Diagnostic Result Stream -->
                            <div class="bg-zinc-900/80 border border-zinc-800 rounded-2xl overflow-hidden">
                                <div class="px-4 py-2.5 bg-zinc-900 border-b border-zinc-800 flex items-center justify-between text-[11px] font-mono text-zinc-400">
                                    <span>INCOMING RESULT QUEUE</span>
                                    <span>AUTO-RANGE CHECK</span>
                                </div>
                                <div class="divide-y divide-zinc-800/80 text-xs sm:text-sm">
                                    <div class="px-4 py-3 flex items-center justify-between gap-3">
                                        <div>
                                            <p class="font-semibold text-white">Hemoglobin (CBC) <span class="font-mono text-[11px] text-zinc-400 ml-1">#LAB-8842</span></p>
                                            <p class="text-xs text-zinc-400">Sysmex XN-330 &bull; Verified Parameter</p>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="font-mono font-semibold text-zinc-100">13.8 g/dL</span>
                                            <span class="ml-2 inline-block px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-300 font-mono text-[11px]">NORMAL</span>
                                        </div>
                                    </div>
                                    <div class="px-4 py-3 flex items-center justify-between gap-3">
                                        <div>
                                            <p class="font-semibold text-white">HbA1c (HPLC) <span class="font-mono text-[11px] text-zinc-400 ml-1">#LAB-8843</span></p>
                                            <p class="text-xs text-zinc-400">Bio-Rad D10 &bull; Auto-Highlighted</p>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="font-mono font-semibold text-rose-300">7.9 %</span>
                                            <span class="ml-2 inline-block px-2 py-0.5 rounded bg-rose-500/15 text-rose-300 font-mono text-[11px]">HIGH</span>
                                        </div>
                                    </div>
                                    <div class="px-4 py-3 flex items-center justify-between gap-3">
                                        <div>
                                            <p class="font-semibold text-white">TSH Ultra-Sensitive <span class="font-mono text-[11px] text-zinc-400 ml-1">#LAB-8844</span></p>
                                            <p class="text-xs text-zinc-400">CLIA Analyzer &bull; WhatsApp PDF Sent</p>
                                        </div>
                                        <div class="text-right shrink-0">
                                            <span class="font-mono font-semibold text-zinc-100">2.45 uIU</span>
                                            <span class="ml-2 inline-block px-2 py-0.5 rounded bg-sky-500/15 text-sky-300 font-mono text-[11px]">DELIVERED</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Trust Bar & Platform Metrics -->
    <section class="bg-zinc-50 border-b border-zinc-200/80 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            @if(count($homeStatsLogos))
                <div class="text-center">
                    <p class="text-xs font-semibold uppercase tracking-widest text-zinc-500 mb-5">{{ $homeStatsTitle }}</p>
                    <div class="flex flex-wrap justify-center items-center gap-x-10 gap-y-4">
                        @foreach($homeStatsLogos as $logo)
                            <span class="font-display text-base sm:text-lg font-extrabold tracking-tight text-zinc-400">{{ $logo }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(count($heroStats))
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($heroStats as $stat)
                        <div class="bg-white rounded-2xl border border-zinc-200 p-6 text-center shadow-xs">
                            <div class="font-display text-3xl sm:text-4xl font-extrabold text-zinc-950 tabular-nums mb-1">{{ $stat['val'] }}</div>
                            <div class="text-xs sm:text-sm font-medium text-zinc-600">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- 3. Legacy Friction vs Automated Flow -->
    <section class="py-20 bg-white border-b border-zinc-100 reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-zinc-950 rounded-3xl p-8 sm:p-12 lg:p-14 text-white grid lg:grid-cols-12 gap-10 items-center clinical-dark-grid">
                <div class="lg:col-span-5 space-y-4">
                    <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-brand-400">
                        <i class="feather-refresh-cw" aria-hidden="true"></i> Workflow Transformation
                    </span>
                    <h2 class="font-display font-extrabold section-headline text-white">
                        {!! format_landing_title($homeFrictionTitle, 'text-brand-400') !!}
                    </h2>
                    <p class="text-zinc-300 leading-relaxed text-sm sm:text-base prose-lead">{{ $homeFrictionDesc }}</p>
                </div>

                <div class="lg:col-span-7 space-y-3.5">
                    @foreach($frictionItems as $item)
                        <div class="bg-zinc-900/90 border border-zinc-800 rounded-2xl p-4 sm:p-5 grid sm:grid-cols-[1fr_auto_1fr] gap-3 sm:gap-4 items-center">
                            <div class="flex items-center gap-2.5 text-sm text-zinc-400 line-through">
                                <i class="feather-x-circle text-rose-400 shrink-0" aria-hidden="true"></i>
                                <span>{{ $item['old'] }}</span>
                            </div>
                            <div class="hidden sm:flex w-8 h-8 rounded-full bg-zinc-800 items-center justify-center text-zinc-400">
                                <i class="feather-arrow-right text-xs" aria-hidden="true"></i>
                            </div>
                            <div class="flex items-center gap-2.5 text-sm font-semibold text-emerald-300">
                                <i class="feather-check-circle text-emerald-400 shrink-0" aria-hidden="true"></i>
                                <span>{{ $item['new'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Interactive Product Workflow Tabs (Accessible Tabs Pattern) -->
    <section class="py-20 sm:py-24 bg-zinc-50 border-b border-zinc-200/70 reveal" id="product-tour">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-10">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600 block mb-2">Interactive Suite</span>
                <h2 class="font-display font-extrabold text-zinc-950 section-headline mb-3">Built for every desk inside your diagnostic center</h2>
                <p class="text-zinc-600 text-base prose-lead">Switch modules below to inspect how reception, machines, pathologists, and collection partners stay synchronized in real time.</p>
            </div>

            <div class="bg-white rounded-3xl border border-zinc-200 shadow-xl shadow-zinc-900/5 overflow-hidden" id="lis-workflow-tabs">
                <div role="tablist" aria-label="Laboratory platform modules" class="flex overflow-x-auto border-b border-zinc-200 px-4 sm:px-6 pt-3 gap-1 bg-zinc-50/70">
                    <button type="button" role="tab" id="tab-pos" aria-selected="true" class="workflow-tab">
                        <span class="inline-flex items-center gap-2"><i class="feather-shopping-bag" aria-hidden="true"></i> Smart POS &amp; Barcodes</span>
                    </button>
                    <button type="button" role="tab" id="tab-machine" aria-selected="false" tabindex="-1" class="workflow-tab">
                        <span class="inline-flex items-center gap-2"><i class="feather-cpu" aria-hidden="true"></i> Machine Interfacing</span>
                    </button>
                    <button type="button" role="tab" id="tab-report" aria-selected="false" tabindex="-1" class="workflow-tab">
                        <span class="inline-flex items-center gap-2"><i class="feather-file-text" aria-hidden="true"></i> Smart PDF Reports</span>
                    </button>
                    <button type="button" role="tab" id="tab-b2b" aria-selected="false" tabindex="-1" class="workflow-tab">
                        <span class="inline-flex items-center gap-2"><i class="feather-briefcase" aria-hidden="true"></i> B2B &amp; Home Visits</span>
                    </button>
                </div>

                <!-- Tab Panel 1 -->
                <div role="tabpanel" id="panel-pos" aria-labelledby="tab-pos" tabindex="0">
                    <div class="p-6 sm:p-10 grid lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-5 space-y-4">
                            <h3 class="font-display text-2xl sm:text-3xl font-bold text-zinc-950">30-Second Billing &amp; Sample Barcoding</h3>
                            <p class="text-zinc-600 text-sm sm:text-base leading-relaxed">Register walk-in or referred patients, auto-apply B2B price lists, memberships, and split payments (Cash + UPI), and print thermal sample barcode stickers instantly.</p>
                            <ul class="space-y-2.5 text-sm font-medium text-zinc-700 pt-1">
                                <li class="flex items-center gap-2.5"><i class="feather-check text-emerald-600" aria-hidden="true"></i> Unique company sequence &amp; sample accessioning</li>
                                <li class="flex items-center gap-2.5"><i class="feather-check text-emerald-600" aria-hidden="true"></i> B2B floor price enforcement &amp; voucher discounts</li>
                                <li class="flex items-center gap-2.5"><i class="feather-check text-emerald-600" aria-hidden="true"></i> Half-page, classic A4, and 80mm thermal receipts</li>
                            </ul>
                        </div>
                        <div class="lg:col-span-7 bg-zinc-50 border border-zinc-200 rounded-2xl p-5 space-y-4">
                            <div class="flex items-center justify-between text-xs font-mono text-zinc-500 border-b border-zinc-200 pb-3">
                                <span>INVOICE #INV-2611-0412</span>
                                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-semibold">PAID &bull; UPI + CASH</span>
                            </div>
                            <div class="grid sm:grid-cols-2 gap-3 text-sm">
                                <div class="bg-white p-3.5 rounded-xl border border-zinc-200">
                                    <p class="text-xs text-zinc-500">Patient</p>
                                    <p class="font-semibold text-zinc-900">Aarav Sharma (32 Y / M)</p>
                                    <p class="font-mono text-xs text-brand-600 mt-1">PAT-00942 &bull; Center Visit</p>
                                </div>
                                <div class="bg-white p-3.5 rounded-xl border border-zinc-200">
                                    <p class="text-xs text-zinc-500">Sample Tube Barcode</p>
                                    <p class="font-mono font-bold text-zinc-900">LAB2611280412</p>
                                    <p class="text-xs text-zinc-500 mt-1">SST Gel + EDTA Vacutainer</p>
                                </div>
                            </div>
                            <div class="bg-white rounded-xl border border-zinc-200 divide-y divide-zinc-100 text-xs sm:text-sm">
                                <div class="px-4 py-2.5 flex justify-between"><span class="font-medium text-zinc-800">Complete Blood Count (CBC)</span><span class="font-mono font-semibold text-zinc-900">INR 450</span></div>
                                <div class="px-4 py-2.5 flex justify-between"><span class="font-medium text-zinc-800">Thyroid Profile (T3, T4, TSH)</span><span class="font-mono font-semibold text-zinc-900">INR 650</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Panel 2 -->
                <div role="tabpanel" id="panel-machine" aria-labelledby="tab-machine" hidden="until-found">
                    <div class="p-6 sm:p-10 grid lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-5 space-y-4">
                            <h3 class="font-display text-2xl sm:text-3xl font-bold text-zinc-950">Smart Machine Interfacing</h3>
                            <p class="text-zinc-600 text-sm sm:text-base leading-relaxed">Connect Hematology cell counters, Biochemistry, and CLIA analyzers via RS-232 serial or TCP/IP using the lightweight Bridge Agent—eliminating manual transcription typos.</p>
                            <ul class="space-y-2.5 text-sm font-medium text-zinc-700 pt-1">
                                <li class="flex items-center gap-2.5"><i class="feather-check text-emerald-600" aria-hidden="true"></i> Supports ASTM E1394 &amp; HL7 2.x protocols</li>
                                <li class="flex items-center gap-2.5"><i class="feather-check text-emerald-600" aria-hidden="true"></i> Automatic sample barcode matching to patient invoices</li>
                                <li class="flex items-center gap-2.5"><i class="feather-check text-emerald-600" aria-hidden="true"></i> One-click review &amp; import inside Result Entry</li>
                            </ul>
                        </div>
                        <div class="lg:col-span-7 bg-zinc-950 text-zinc-100 border border-zinc-800 rounded-2xl p-5 font-mono text-xs space-y-3">
                            <div class="flex items-center justify-between border-b border-zinc-800 pb-2.5 text-zinc-400">
                                <span>bridge-agent :: COM3 / 9600bps</span>
                                <span class="text-emerald-400">HEARTBEAT OK</span>
                            </div>
                            <p class="text-zinc-400">H|\^&amp;|||ERBA_XL200|||||||P|1|202611281740</p>
                            <p class="text-sky-300">O|1|LAB2611280412||^^^GLU^SGOT^SGPT|||||||R</p>
                            <p class="text-emerald-300">R|1|^^^GLU|96.4|mg/dL|70-110||||F</p>
                            <p class="text-amber-300">R|2|^^^SGOT|48.2|U/L|10-40|H|||F  [AUTO-FLAGGED HIGH]</p>
                            <div class="pt-2 border-t border-zinc-800 flex items-center justify-between text-[11px] text-zinc-400">
                                <span>Matched Invoice: #INV-2611-0412</span>
                                <span class="px-2 py-0.5 bg-brand-600 text-white rounded">READY FOR SIGN-OFF</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Panel 3 -->
                <div role="tabpanel" id="panel-report" aria-labelledby="tab-report" hidden="until-found">
                    <div class="p-6 sm:p-10 grid lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-5 space-y-4">
                            <h3 class="font-display text-2xl sm:text-3xl font-bold text-zinc-950">Automated Smart PDF Reports</h3>
                            <p class="text-zinc-600 text-sm sm:text-base leading-relaxed">Generate smart page-packed diagnostic reports with age- and gender-aware abnormal flagging, culture &amp; sensitivity grids, doctor signatures, and tamper-evident QR verification.</p>
                            <ul class="space-y-2.5 text-sm font-medium text-zinc-700 pt-1">
                                <li class="flex items-center gap-2.5"><i class="feather-check text-emerald-600" aria-hidden="true"></i> Calculated formula parameters &amp; Widal/Culture blocks</li>
                                <li class="flex items-center gap-2.5"><i class="feather-check text-emerald-600" aria-hidden="true"></i> Custom lab header/letterhead &amp; continuous packing</li>
                                <li class="flex items-center gap-2.5"><i class="feather-check text-emerald-600" aria-hidden="true"></i> Outsourced partner PDF header-footer merging</li>
                            </ul>
                        </div>
                        <div class="lg:col-span-7 bg-zinc-50 border border-zinc-200 rounded-2xl p-5">
                            <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs space-y-4">
                                <div class="flex items-start justify-between border-b border-zinc-200 pb-3">
                                    <div>
                                        <p class="font-display font-bold text-zinc-950 text-base">BIOCHEMISTRY REPORT</p>
                                        <p class="text-xs text-zinc-500">Approved digitally by Dr. N. Kulkarni, MD Pathology</p>
                                    </div>
                                    <div class="w-11 h-11 rounded-lg bg-zinc-100 border border-zinc-200 flex items-center justify-center font-mono text-[10px] text-zinc-700">
                                        QR CODE
                                    </div>
                                </div>
                                <div class="grid grid-cols-4 text-[11px] font-semibold uppercase text-zinc-500 border-b border-zinc-100 pb-2">
                                    <span class="col-span-2">Parameter</span><span>Observed</span><span>Ref. Range</span>
                                </div>
                                <div class="space-y-2 text-xs">
                                    <div class="grid grid-cols-4 items-center">
                                        <span class="col-span-2 font-medium text-zinc-800">Glucose Fasting</span>
                                        <span class="font-mono font-semibold text-zinc-900">96 mg/dL</span>
                                        <span class="text-zinc-500">70 - 110</span>
                                    </div>
                                    <div class="grid grid-cols-4 items-center bg-rose-50/70 -mx-2 px-2 py-1 rounded">
                                        <span class="col-span-2 font-semibold text-rose-900">SGOT (AST)</span>
                                        <span class="font-mono font-bold text-rose-700">48 U/L (H)</span>
                                        <span class="text-zinc-600">10 - 40</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Panel 4 -->
                <div role="tabpanel" id="panel-b2b" aria-labelledby="tab-b2b" hidden="until-found">
                    <div class="p-6 sm:p-10 grid lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-5 space-y-4">
                            <h3 class="font-display text-2xl sm:text-3xl font-bold text-zinc-950">B2B Franchise, Doctors &amp; Home Visits</h3>
                            <p class="text-zinc-600 text-sm sm:text-base leading-relaxed">Equip collection centers, referring physicians, agents, and field phlebotomists with dedicated portals, prepaid wallets, commission settlements, and GPS sample status tracking.</p>
                            <ul class="space-y-2.5 text-sm font-medium text-zinc-700 pt-1">
                                <li class="flex items-center gap-2.5"><i class="feather-check text-emerald-600" aria-hidden="true"></i> Collection center wallets &amp; B2B margin splits</li>
                                <li class="flex items-center gap-2.5"><i class="feather-check text-emerald-600" aria-hidden="true"></i> Phlebotomist cash handover &amp; visit lifecycle logs</li>
                                <li class="flex items-center gap-2.5"><i class="feather-check text-emerald-600" aria-hidden="true"></i> External website booking API &amp; report tracker</li>
                            </ul>
                        </div>
                        <div class="lg:col-span-7 bg-zinc-50 border border-zinc-200 rounded-2xl p-5 grid sm:grid-cols-2 gap-3.5 text-sm">
                            <div class="bg-white border border-zinc-200 rounded-xl p-4">
                                <p class="text-xs font-semibold text-zinc-500">B2B Center Wallet</p>
                                <p class="font-display text-2xl font-bold text-zinc-950 mt-1 tabular-nums">INR 42,850</p>
                                <p class="text-xs text-emerald-600 font-medium mt-2">Auto-settled commissions</p>
                            </div>
                            <div class="bg-white border border-zinc-200 rounded-xl p-4">
                                <p class="text-xs font-semibold text-zinc-500">Home Visit Status</p>
                                <p class="font-display text-xl font-bold text-brand-700 mt-1">Sample Dispatched</p>
                                <p class="text-xs text-zinc-500 mt-2">Rider #PHL-14 &bull; Slot 09:00 AM</p>
                            </div>
                            <div class="sm:col-span-2 bg-white border border-zinc-200 rounded-xl p-4 flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text-zinc-900">Dr. Referral &amp; Agent Ledger</p>
                                    <p class="text-xs text-zinc-500">Per-test % or fixed rate commission rules</p>
                                </div>
                                <span class="px-3 py-1 rounded-full bg-brand-50 text-brand-700 text-xs font-semibold border border-brand-100">Transparent Payouts</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Dynamic Core Feature Bento Grid -->
    <section class="py-20 sm:py-24 bg-white border-b border-zinc-100 reveal" id="features">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold text-brand-600 uppercase tracking-widest mb-2.5 block">Operating System</span>
                    <h2 class="font-display font-extrabold text-zinc-950 tracking-tight section-headline mb-3">{{ $homeFeaturesTitle }}</h2>
                    <p class="text-base sm:text-lg text-zinc-600 prose-lead">{{ $homeFeaturesDesc }}</p>
                </div>
                <a href="{{ route('features') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-brand-700 hover:text-brand-800 shrink-0">
                    <span>Explore all features</span>
                    <i class="feather-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-fr">
                @foreach($features->take(6) as $i => $feature)
                    @php
                        $isWide = ($i === 0 || $i === 3);
                        $fc = $featureColorMap[$feature->color] ?? $featureColorMap['primary'];
                    @endphp
                    <div class="bg-white border border-zinc-200 rounded-2xl p-7 hover:border-brand-300 shadow-xs hover:shadow-lg transition-all duration-200 flex flex-col {{ $isWide ? 'md:col-span-2' : '' }}">
                        <div class="w-11 h-11 {{ $fc['bg'] }} {{ $fc['text'] }} border {{ $fc['border'] }} rounded-xl flex items-center justify-center mb-5 shrink-0">
                            <i class="{{ $feature->icon }} text-lg" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-display text-xl font-bold text-zinc-950 mb-2.5">{{ $feature->title }}</h3>
                        <p class="text-sm text-zinc-600 leading-relaxed">{{ $feature->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 6. Four Steps + Integrations & Compliance -->
    <section class="py-20 sm:py-24 bg-zinc-50 border-b border-zinc-200/80 reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">
            <div>
                <div class="text-center max-w-2xl mx-auto mb-12">
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-600 block mb-2">End-to-End Pipeline</span>
                    <h2 class="font-display font-extrabold text-zinc-950 section-headline">{{ $homeStepsTitle }}</h2>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($homeStepsList as $i => $step)
                        <div class="bg-white rounded-2xl border border-zinc-200 p-6 shadow-xs flex flex-col justify-between">
                            <div class="flex items-center justify-between mb-5">
                                <span class="w-10 h-10 rounded-xl bg-brand-50 text-brand-700 border border-brand-100 font-mono font-bold text-sm flex items-center justify-center">0{{ $i + 1 }}</span>
                                @if(!$loop->last)
                                    <i class="feather-arrow-right text-zinc-300 hidden lg:inline" aria-hidden="true"></i>
                                @endif
                            </div>
                            <h3 class="font-display text-lg font-bold text-zinc-900">{{ $step }}</h3>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid lg:grid-cols-12 gap-8 items-center bg-white rounded-3xl border border-zinc-200 p-8 sm:p-10">
                <div class="lg:col-span-6 space-y-5">
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-zinc-950">{{ $homeConnectTitle }}</h2>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($homeConnectList as $tech)
                            <span class="px-4 py-2 rounded-xl bg-zinc-50 border border-zinc-200 text-xs sm:text-sm font-semibold text-zinc-700">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="lg:col-span-6 grid sm:grid-cols-3 gap-4">
                    <div class="p-4 rounded-2xl bg-zinc-50 border border-zinc-200">
                        <i class="feather-lock text-brand-600 text-xl mb-2.5 block" aria-hidden="true"></i>
                        <h3 class="font-bold text-sm text-zinc-900 mb-1">AES-256 Encryption</h3>
                        <p class="text-xs text-zinc-600">Protected diagnostic records.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-zinc-50 border border-zinc-200">
                        <i class="feather-shield text-brand-600 text-xl mb-2.5 block" aria-hidden="true"></i>
                        <h3 class="font-bold text-sm text-zinc-900 mb-1">HIPAA Aligned</h3>
                        <p class="text-xs text-zinc-600">Role-scoped tenant isolation.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-zinc-50 border border-zinc-200">
                        <i class="feather-server text-brand-600 text-xl mb-2.5 block" aria-hidden="true"></i>
                        <h3 class="font-bold text-sm text-zinc-900 mb-1">Cloud Backups</h3>
                        <p class="text-xs text-zinc-600">Scheduled R2 snapshots.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Testimonials -->
    @if($testimonials->count())
    <section class="py-20 sm:py-24 bg-white border-b border-zinc-100 reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-center font-display font-extrabold text-zinc-950 section-headline mb-12">{{ $homeTestimonialTitle }}</h2>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($testimonials->take(3) as $testimonial)
                    <figure class="bg-zinc-50/70 p-7 rounded-2xl border border-zinc-200 flex flex-col justify-between gap-6">
                        <div class="space-y-4">
                            <div class="flex items-center gap-1 text-amber-500 text-xs" aria-label="{{ $testimonial->rating ?? 5 }} out of 5 stars">
                                @for($star = 0; $star < ($testimonial->rating ?? 5); $star++)
                                    <i class="feather-star" aria-hidden="true"></i>
                                @endfor
                            </div>
                            <blockquote class="text-sm sm:text-base text-zinc-700 leading-relaxed">"{{ $testimonial->quote }}"</blockquote>
                        </div>
                        <figcaption class="flex items-center gap-3.5 pt-4 border-t border-zinc-200/80">
                            <div class="w-10 h-10 rounded-full bg-brand-100 text-brand-800 flex items-center justify-center font-bold text-sm shrink-0">
                                {{ strtoupper(substr($testimonial->author_name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-bold text-zinc-900 text-sm">{{ $testimonial->author_name }}</p>
                                <p class="text-xs text-zinc-600">{{ $testimonial->author_role }}@if($testimonial->author_company) &bull; {{ $testimonial->author_company }}@endif</p>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 8. Pricing Section -->
    @if($plans->count())
    <section class="py-20 sm:py-24 bg-zinc-50 border-b border-zinc-200/80 reveal" id="pricing">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600 block mb-2">Plans</span>
                <h2 class="font-display font-extrabold text-zinc-950 section-headline mb-3">{{ $homePricingTitle }}</h2>
                <p class="text-base sm:text-lg text-zinc-600">{{ $homePricingDesc }}</p>
            </div>

            <div class="grid grid-cols-1 {{ $planGridCols }} gap-6 mx-auto items-stretch">
                @foreach($plans as $plan)
                    @php $isPopular = !empty($plan->badge); @endphp
                    <div class="rounded-3xl p-8 flex flex-col border {{ $isPopular ? 'bg-zinc-950 text-white border-zinc-800 shadow-2xl shadow-zinc-950/15' : 'bg-white text-zinc-900 border-zinc-200 shadow-xs' }}">
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <h3 class="text-xs font-bold uppercase tracking-widest {{ $isPopular ? 'text-brand-400' : 'text-zinc-500' }}">{{ $plan->name }}</h3>
                            @if($isPopular)
                                <span class="px-3 py-1 rounded-full bg-brand-600 text-white text-[11px] font-semibold">{{ $plan->badge }}</span>
                            @endif
                        </div>

                        <div class="font-display text-4xl font-extrabold mb-6 {{ $isPopular ? 'text-white' : 'text-zinc-950' }}">
                            {{ $plan->price_text }}
                        </div>

                        @if($plan->features)
                            <ul class="space-y-3 mb-8 flex-1 text-sm">
                                @foreach($plan->features as $feat)
                                    <li class="flex items-start gap-2.5 {{ $isPopular ? 'text-zinc-200' : 'text-zinc-700' }}">
                                        <i class="feather-check mt-1 text-xs shrink-0 {{ $isPopular ? 'text-emerald-400' : 'text-brand-600' }}" aria-hidden="true"></i>
                                        <span>{{ $feat }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <a href="{{ $plan->cta_link ?? route('enquiry') }}"
                           class="inline-flex justify-center items-center min-h-12 px-6 py-3 rounded-xl font-semibold text-sm transition-colors {{ $isPopular ? 'bg-brand-600 hover:bg-brand-500 text-white' : 'bg-zinc-950 hover:bg-brand-600 text-white' }}">
                            {{ $plan->cta_text ?? 'Request Demo' }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 9. Accessible Native <details> FAQs -->
    @if($faqs->count())
    <section class="py-20 sm:py-24 bg-white border-b border-zinc-100 reveal" aria-labelledby="home-faq-heading">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-600 block mb-2">Answers</span>
                    <h2 id="home-faq-heading" class="font-display font-extrabold text-zinc-950 section-headline">Frequently Asked Questions</h2>
                </div>
                <a href="{{ route('faq') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800 inline-flex items-center gap-1.5">
                    <span>All FAQs</span>
                    <i class="feather-arrow-right text-xs" aria-hidden="true"></i>
                </a>
            </div>

            <div class="space-y-3">
                @foreach($faqs as $faq)
                    <details class="faq-item bg-white rounded-2xl border border-zinc-200 hover:border-brand-300 px-5 sm:px-6 transition-colors">
                        <summary class="faq-summary py-4 font-semibold text-zinc-950 text-base">
                            <span>{{ $faq->question }}</span>
                        </summary>
                        <div class="pb-5 pl-8 text-sm sm:text-base text-zinc-600 leading-relaxed">
                            {{ $faq->answer }}
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 10. Contact & Demo Booking Form -->
    <section class="py-20 sm:py-24 bg-zinc-50 border-b border-zinc-200/70 reveal" id="contact">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl border border-zinc-200 p-7 sm:p-12 shadow-xl shadow-zinc-900/5 grid lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                <div class="lg:col-span-5 space-y-6">
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-600 block">Speak With Specialists</span>
                    <h2 class="font-display font-extrabold text-zinc-950 section-headline">Let's configure {{ $siteName }} for your lab.</h2>
                    <p class="text-zinc-600 leading-relaxed text-sm sm:text-base prose-lead">Whether you process 50 or 5,000 samples a day across single or multi-city hubs, get a guided walkthrough tailored to your analyzers and B2B centers.</p>

                    <div class="space-y-4 pt-2">
                        <a href="mailto:{{ $contactEmail }}" class="flex items-center gap-4 p-4 rounded-2xl bg-zinc-50 border border-zinc-200 hover:border-brand-300 transition-colors">
                            <span class="w-11 h-11 rounded-xl bg-white border border-zinc-200 flex items-center justify-center text-brand-600 shrink-0"><i class="feather-mail" aria-hidden="true"></i></span>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Email</p>
                                <p class="text-sm font-bold text-zinc-950 break-all">{{ $contactEmail }}</p>
                            </div>
                        </a>
                        <a href="tel:{{ $contactPhone }}" class="flex items-center gap-4 p-4 rounded-2xl bg-zinc-50 border border-zinc-200 hover:border-brand-300 transition-colors">
                            <span class="w-11 h-11 rounded-xl bg-white border border-zinc-200 flex items-center justify-center text-brand-600 shrink-0"><i class="feather-phone" aria-hidden="true"></i></span>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Phone &amp; Onboarding</p>
                                <p class="text-sm font-bold text-zinc-950">{{ $contactPhone }}</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7 bg-zinc-50/70 p-6 sm:p-8 rounded-2xl border border-zinc-200" id="contact-form-container">
                    <div id="contact-status" role="status" aria-live="polite" class="mb-4 hidden rounded-xl p-4 text-sm font-medium"></div>

                    <div id="contact-success" class="hidden text-center py-8 space-y-4">
                        <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto text-emerald-700">
                            <i class="feather-check text-2xl" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-display font-bold text-zinc-950 text-2xl">Enquiry Sent!</h3>
                        <p class="text-zinc-600 text-sm max-w-sm mx-auto">Thank you. Our diagnostic onboarding team will reach out shortly.</p>
                        <button type="button"
                                id="contact-reset-btn"
                                class="inline-flex items-center gap-2 min-h-11 px-5 py-2.5 rounded-xl bg-white border border-zinc-200 text-sm font-semibold text-zinc-800 hover:bg-zinc-100">
                            Send another message
                        </button>
                    </div>

                    <form id="contact-form" action="{{ route('contact.submit') }}" method="POST" class="space-y-5" aria-labelledby="home-contact-heading" novalidate>
                        @csrf
                        <h3 id="home-contact-heading" class="font-display text-xl font-bold text-zinc-950">Request Live Demo / Callback</h3>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="field-group">
                                <label for="home-first-name" class="block text-sm font-semibold text-zinc-800 mb-1.5">First Name <span class="text-rose-600" aria-hidden="true">*</span></label>
                                <input type="text" id="home-first-name" name="first_name" required autocomplete="given-name" enterkeyhint="next" data-error="home-first-name-err" class="landing-input" placeholder="Dr. Rahul">
                                <p id="home-first-name-err" class="field-error-msg"><span role="img" aria-label="Error">!</span> Please enter your first name.</p>
                            </div>
                            <div class="field-group">
                                <label for="home-last-name" class="block text-sm font-semibold text-zinc-800 mb-1.5">Last Name</label>
                                <input type="text" id="home-last-name" name="last_name" autocomplete="family-name" enterkeyhint="next" class="landing-input" placeholder="Verma">
                            </div>
                        </div>

                        <div class="field-group">
                            <label for="home-lab-name" class="block text-sm font-semibold text-zinc-800 mb-1.5">Laboratory / Clinic Name</label>
                            <input type="text" id="home-lab-name" name="lab_name" autocomplete="organization" enterkeyhint="next" class="landing-input" placeholder="City Care Diagnostics">
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="field-group">
                                <label for="home-email" class="block text-sm font-semibold text-zinc-800 mb-1">Work Email <span class="text-rose-600" aria-hidden="true">*</span></label>
                                <span id="home-email-hint" class="block text-xs text-zinc-500 mb-1.5">Format: doctor@yourlab.com</span>
                                <input type="email" id="home-email" name="email" required autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="next" aria-describedby="home-email-hint" data-error="home-email-err" class="landing-input" placeholder="rahul@citylab.com">
                                <p id="home-email-err" class="field-error-msg"><span role="img" aria-label="Error">!</span> Enter a valid email address such as name@domain.com.</p>
                            </div>
                            <div class="field-group">
                                <label for="home-phone" class="block text-sm font-semibold text-zinc-800 mb-1">Mobile / WhatsApp Number</label>
                                <span id="home-phone-hint" class="block text-xs text-zinc-500 mb-1.5">Include country code or 10 digits</span>
                                <input type="tel" id="home-phone" name="phone" autocomplete="tel" inputmode="tel" enterkeyhint="next" aria-describedby="home-phone-hint" class="landing-input" placeholder="+91 98765 43210">
                            </div>
                        </div>

                        <div class="field-group">
                            <label for="home-message" class="block text-sm font-semibold text-zinc-800 mb-1.5">Requirements</label>
                            <textarea id="home-message" name="message" rows="3" enterkeyhint="done" class="landing-input resize-y" placeholder="Share daily sample load, analyzer models, or branches..."></textarea>
                        </div>

                        <button type="submit" id="contact-submit-btn" class="w-full min-h-12 py-3.5 bg-zinc-950 hover:bg-brand-600 text-white rounded-xl font-semibold text-sm sm:text-base shadow-lg shadow-zinc-950/10 transition-colors flex justify-center items-center gap-2">
                            <span>Send Message</span>
                            <i class="feather-send text-sm" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- 11. Closing CTA -->
    <section class="py-20 sm:py-24 bg-brand-700 text-white text-center relative overflow-hidden">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <h2 class="font-display font-extrabold section-headline text-white">Ready to Modernize Your Diagnostic Lab?</h2>
            <p class="text-base sm:text-lg text-brand-100 max-w-2xl mx-auto">Eliminate manual entry delays, empower referral partners, and deliver verified PDF reports faster.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-3.5 pt-2">
                <a href="{{ route('enquiry') }}" class="inline-flex justify-center items-center min-h-12 px-8 py-3.5 bg-white text-brand-800 hover:bg-zinc-100 rounded-xl font-bold text-sm sm:text-base shadow-lg transition-colors">
                    Schedule Custom Demo
                </a>
                <a href="{{ route('pricing') }}" class="inline-flex justify-center items-center min-h-12 px-8 py-3.5 bg-brand-800 hover:bg-brand-900 text-white rounded-xl font-semibold text-sm sm:text-base border border-brand-500 transition-colors">
                    Compare Plans
                </a>
            </div>
        </div>
    </section>

    <script>
        (function () {
            // Accessible Tabs (keyboard Left/Right/Home/End + find-in-page beforematch)
            const tabContainer = document.getElementById('lis-workflow-tabs');
            if (tabContainer) {
                const tabs = Array.from(tabContainer.querySelectorAll('[role="tab"]'));
                const panels = Array.from(tabContainer.querySelectorAll('[role="tabpanel"]'));

                function selectTab(targetTab, focusTab = false) {
                    const idx = tabs.indexOf(targetTab);
                    if (idx === -1) return;

                    tabs.forEach((t, i) => {
                        const active = i === idx;
                        t.setAttribute('aria-selected', active ? 'true' : 'false');
                        if (active) {
                            t.removeAttribute('tabindex');
                        } else {
                            t.setAttribute('tabindex', '-1');
                        }
                    });

                    panels.forEach((p, i) => {
                        if (i === idx) {
                            p.removeAttribute('hidden');
                            p.setAttribute('tabindex', '0');
                        } else {
                            p.setAttribute('hidden', 'until-found');
                            p.removeAttribute('tabindex');
                        }
                    });

                    if (focusTab) {
                        targetTab.focus();
                    }
                    targetTab.scrollIntoView({ block: 'nearest', inline: 'nearest' });
                }

                tabs.forEach((tab) => {
                    tab.addEventListener('click', () => selectTab(tab));
                    tab.addEventListener('keydown', (e) => {
                        const i = tabs.indexOf(tab);
                        let next = null;
                        if (e.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
                        else if (e.key === 'ArrowLeft') next = tabs[(i - 1 + tabs.length) % tabs.length];
                        else if (e.key === 'Home') next = tabs[0];
                        else if (e.key === 'End') next = tabs[tabs.length - 1];
                        if (next) {
                            e.preventDefault();
                            selectTab(next, true);
                        }
                    });
                });

                tabContainer.addEventListener('beforematch', (e) => {
                    const matchedPanel = e.target.closest?.('[role="tabpanel"]');
                    if (!matchedPanel) return;
                    const idx = panels.indexOf(matchedPanel);
                    if (idx !== -1) selectTab(tabs[idx]);
                });
            }

            // Accessible AJAX Contact Submission
            const form = document.getElementById('contact-form');
            const resetBtn = document.getElementById('contact-reset-btn');
            const statusBox = document.getElementById('contact-status');
            const successBox = document.getElementById('contact-success');

            if (resetBtn && form && successBox) {
                resetBtn.addEventListener('click', () => {
                    successBox.classList.add('hidden');
                    form.classList.remove('hidden');
                    form.reset();
                    statusBox?.classList.add('hidden');
                });
            }

            if (form) {
                form.addEventListener('submit', async function (e) {
                    e.preventDefault();

                    if (!form.checkValidity()) {
                        const firstInvalid = form.querySelector(':invalid');
                        if (firstInvalid) {
                            firstInvalid.dispatchEvent(new Event('invalid', { cancelable: true }));
                            firstInvalid.focus();
                        }
                        return;
                    }

                    const btn = document.getElementById('contact-submit-btn');
                    const originalHtml = btn.innerHTML;
                    btn.innerHTML = '<span>Sending...</span>';
                    btn.disabled = true;
                    statusBox.className = 'mb-4 hidden rounded-xl p-4 text-sm font-medium';
                    statusBox.textContent = '';

                    try {
                        const res = await fetch(form.action, {
                            method: 'POST',
                            body: new FormData(form),
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        const data = await res.json();

                        if (res.ok && data.success) {
                            form.classList.add('hidden');
                            successBox.classList.remove('hidden');
                            statusBox.className = 'mb-4 rounded-xl p-4 text-sm font-medium bg-emerald-50 text-emerald-800 border border-emerald-200';
                            statusBox.textContent = data.message || 'Thank you! We will get back to you shortly.';
                        } else {
                            const errMsg = data?.message || 'Please check your input fields and try again.';
                            statusBox.className = 'mb-4 rounded-xl p-4 text-sm font-medium bg-rose-50 text-rose-800 border border-rose-200';
                            statusBox.textContent = errMsg;
                        }
                    } catch (_) {
                        statusBox.className = 'mb-4 rounded-xl p-4 text-sm font-medium bg-rose-50 text-rose-800 border border-rose-200';
                        statusBox.textContent = 'Network issue while sending your message. Please try again.';
                    } finally {
                        btn.innerHTML = originalHtml;
                        btn.disabled = false;
                    }
                });
            }
        })();
    </script>
</x-landing-layout>
