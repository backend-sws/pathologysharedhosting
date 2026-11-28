@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
    $aboutTitle = \App\Models\SiteSetting::get('about_title', 'Precision in Every Diagnostic Pulse');
    $aboutDesc = \App\Models\SiteSetting::get('about_description', 'ZytrixonLabs emerged from a collaboration between veteran pathologists and software engineers to bridge the gap between clinical accuracy and digital efficiency.');
    $aboutImage = \App\Models\SiteSetting::get('about_image');
    $statLabs = \App\Models\SiteSetting::get('about_stat_labs', '500+');
    $statLabsLabel = \App\Models\SiteSetting::get('about_stat_labs_label', 'Labs Integrated');
    $statUptime = \App\Models\SiteSetting::get('about_stat_uptime', '99.9%');
    $statUptimeLabel = \App\Models\SiteSetting::get('about_stat_uptime_label', 'Uptime SLA');
    $statReports = \App\Models\SiteSetting::get('about_stat_reports', '1M+');
    $statReportsLabel = \App\Models\SiteSetting::get('about_stat_reports_label', 'Reports Monthly');

    $storyTitle = \App\Models\SiteSetting::get('about_story_title', 'Our Story');
    $storyDesc = \App\Models\SiteSetting::get('about_story_desc', 'We\'re building the nervous system for the next generation of diagnostic medicine, making healthcare faster, safer, and smarter.');
    $heritageSubtitle = \App\Models\SiteSetting::get('about_heritage_subtitle', 'Heritage');
    $heritageTitle = \App\Models\SiteSetting::get('about_heritage_title', 'Built by Experts, for Professionals.');
    $valuesSubtitle = \App\Models\SiteSetting::get('about_values_subtitle', 'Our Values');
    $valuesTitle = \App\Models\SiteSetting::get('about_values_title', 'Our Core Pillars');
    $roadmapTitle = \App\Models\SiteSetting::get('about_roadmap_title', 'Our Product Journey');
    $ctaTitle = \App\Models\SiteSetting::get('about_cta_title', 'Ready to Modernize?');
    $ctaDesc = \App\Models\SiteSetting::get('about_cta_desc', 'Join the growing network of modern diagnostic labs experiencing zero downtime and automated workflows.');

    $pillars = [
        [
            'icon' => 'feather-target',
            'title' => 'Absolute Precision',
            'desc' => 'Every data point is verified through multi-layer integrity checks and reference-range flagging before clinical sign-off.',
            'badgeBg' => 'bg-brand-50 text-brand-700 border-brand-100',
        ],
        [
            'icon' => 'feather-zap',
            'title' => 'Deep Automation',
            'desc' => 'From bi-directional ASTM/HL7 analyzer bridges to automated WhatsApp delivery, eliminate manual bottlenecks across every bench.',
            'badgeBg' => 'bg-sky-50 text-sky-700 border-sky-100',
        ],
        [
            'icon' => 'feather-heart',
            'title' => 'Human-Centered Design',
            'desc' => 'Crafted with daily inputs from technicians, pathologists, and collection partners working in fast-paced diagnostic centers.',
            'badgeBg' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
        ],
    ];

    $milestones = array_filter([
        ['date' => \App\Models\SiteSetting::get('about_milestone_date_1', 'Mar 2024'), 'title' => \App\Models\SiteSetting::get('about_milestone_title_1', 'Platform Launch'), 'desc' => \App\Models\SiteSetting::get('about_milestone_desc_1', 'Core LIS engine goes live')],
        ['date' => \App\Models\SiteSetting::get('about_milestone_date_2', 'Aug 2024'), 'title' => \App\Models\SiteSetting::get('about_milestone_title_2', '100 Lab Milestone'), 'desc' => \App\Models\SiteSetting::get('about_milestone_desc_2', '100 diagnostic centers onboarded')],
        ['date' => \App\Models\SiteSetting::get('about_milestone_date_3', 'Feb 2025'), 'title' => \App\Models\SiteSetting::get('about_milestone_title_3', 'Partner Portal'), 'desc' => \App\Models\SiteSetting::get('about_milestone_desc_3', 'Doctor & Agent referral system')],
        ['date' => \App\Models\SiteSetting::get('about_milestone_date_4', 'Current'), 'title' => \App\Models\SiteSetting::get('about_milestone_title_4', 'Scale Unbound'), 'desc' => \App\Models\SiteSetting::get('about_milestone_desc_4', 'Multi-branch, multi-city expansion')],
    ], fn ($m) => !empty($m['title']));
@endphp

<x-landing-layout>
    <x-slot name="title">About Us - {{ $siteName }}</x-slot>

    <!-- Hero -->
    <section class="surface-tint clinical-grid-bg border-b border-zinc-200/80 pt-16 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-zinc-200 shadow-xs text-brand-700 text-xs font-bold uppercase tracking-widest">
                <span class="w-2 h-2 rounded-full bg-brand-500" aria-hidden="true"></span>
                {{ $storyTitle }}
            </span>

            <h1 class="font-display font-extrabold tracking-tight text-zinc-950 page-headline max-w-4xl mx-auto">
                {!! format_landing_title($aboutTitle) !!}
            </h1>

            <p class="text-base sm:text-lg text-zinc-600 max-w-2xl mx-auto leading-relaxed prose-lead">
                {{ $storyDesc }}
            </p>
        </div>
    </section>

    <!-- Story & Metrics -->
    <section class="py-20 sm:py-24 bg-white border-b border-zinc-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-12 lg:gap-14 items-center">
            <div class="lg:col-span-5">
                @if($aboutImage)
                    <div class="rounded-3xl overflow-hidden border border-zinc-200 shadow-xl bg-zinc-50 p-2">
                        <img src="{{ secure_storage_url($aboutImage) }}" alt="{{ $siteName }} Laboratory Operations" class="w-full aspect-[4/5] object-cover rounded-2xl">
                    </div>
                @else
                    <div class="bg-zinc-950 rounded-3xl p-7 text-white border border-zinc-800 shadow-2xl clinical-dark-grid space-y-6">
                        <div class="flex items-center justify-between border-b border-zinc-800 pb-4">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-xl bg-brand-600 flex items-center justify-center"><i class="feather-award text-lg" aria-hidden="true"></i></span>
                                <div>
                                    <p class="font-display font-bold text-base">{{ $siteName }}</p>
                                    <p class="text-xs text-zinc-400">Cloud Diagnostic Suite &bull; ZytrixonLabs</p>
                                </div>
                            </div>
                            <span class="font-mono text-[11px] px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-300 border border-emerald-500/25">VERIFIED OS</span>
                        </div>

                        <div class="space-y-3 text-sm">
                            <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-4 flex items-center justify-between">
                                <span class="text-zinc-300">Single-branch &amp; multi-city support</span>
                                <i class="feather-check text-emerald-400" aria-hidden="true"></i>
                            </div>
                            <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-4 flex items-center justify-between">
                                <span class="text-zinc-300">Direct analyzer &amp; QR PDF automation</span>
                                <i class="feather-check text-emerald-400" aria-hidden="true"></i>
                            </div>
                            <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-4 flex items-center justify-between">
                                <span class="text-zinc-300">Role-isolated partner &amp; doctor portals</span>
                                <i class="feather-check text-emerald-400" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="lg:col-span-7 space-y-6">
                <span class="text-xs font-bold text-brand-600 uppercase tracking-widest block">{{ $heritageSubtitle }}</span>
                <h2 class="font-display font-extrabold tracking-tight text-zinc-950 section-headline">
                    {!! format_landing_title($heritageTitle) !!}
                </h2>
                <p class="text-base sm:text-lg text-zinc-600 leading-relaxed prose-lead">{{ $aboutDesc }}</p>

                <div class="inline-flex items-center gap-2.5 bg-brand-50 text-brand-900 px-4 py-3 rounded-xl border border-brand-200 font-semibold text-sm">
                    <i class="feather-info text-brand-600" aria-hidden="true"></i>
                    <span>ZytrixonLabs — Cloud Diagnostic Operating System</span>
                </div>

                <div class="grid grid-cols-3 gap-4 sm:gap-6 pt-6 border-t border-zinc-200">
                    @foreach([
                        ['value' => $statLabs, 'label' => $statLabsLabel],
                        ['value' => $statUptime, 'label' => $statUptimeLabel],
                        ['value' => $statReports, 'label' => $statReportsLabel],
                    ] as $stat)
                        <div class="bg-zinc-50 rounded-2xl border border-zinc-200 p-4 sm:p-5">
                            <p class="font-display text-2xl sm:text-3xl font-extrabold text-zinc-950 tabular-nums mb-1">{{ $stat['value'] }}</p>
                            <p class="text-xs font-semibold text-zinc-600 uppercase tracking-wide">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="py-20 sm:py-24 bg-zinc-50 border-b border-zinc-200/80 reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold text-brand-600 uppercase tracking-widest mb-2.5 block">{{ $valuesSubtitle }}</span>
                <h2 class="font-display font-extrabold text-zinc-950 section-headline">{!! format_landing_title($valuesTitle) !!}</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach($pillars as $pillar)
                    <div class="bg-white rounded-2xl p-8 border border-zinc-200 shadow-xs hover:border-brand-300 hover:shadow-md transition-all">
                        <div class="w-12 h-12 rounded-xl border flex items-center justify-center mb-5 {{ $pillar['badgeBg'] }}">
                            <i class="{{ $pillar['icon'] }} text-xl" aria-hidden="true"></i>
                        </div>
                        <h3 class="font-display text-xl font-bold text-zinc-950 mb-2.5">{{ $pillar['title'] }}</h3>
                        <p class="text-sm text-zinc-600 leading-relaxed">{{ $pillar['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Roadmap Milestones -->
    <section class="py-20 sm:py-24 bg-zinc-950 text-white clinical-dark-grid reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-400 block mb-2.5">Milestones</span>
                <h2 class="font-display font-extrabold text-white section-headline">{!! format_landing_title($roadmapTitle, 'text-brand-400') !!}</h2>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($milestones as $i => $milestone)
                    <div class="bg-zinc-900/90 border border-zinc-800 rounded-2xl p-6 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-semibold text-brand-400 uppercase tracking-wider">{{ $milestone['date'] }}</span>
                            <span class="w-7 h-7 rounded-full bg-zinc-800 text-zinc-300 font-mono text-xs flex items-center justify-center">0{{ $i + 1 }}</span>
                        </div>
                        <h3 class="font-display font-bold text-lg text-white">{{ $milestone['title'] }}</h3>
                        <p class="text-sm text-zinc-400 leading-relaxed">{{ $milestone['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-20 sm:py-24 bg-white text-center">
        <div class="max-w-3xl mx-auto px-4 space-y-6">
            <h2 class="font-display font-extrabold tracking-tight text-zinc-950 section-headline">
                {!! format_landing_title($ctaTitle) !!}
            </h2>
            <p class="text-zinc-600 text-base sm:text-lg prose-lead mx-auto">{{ $ctaDesc }}</p>
            <div class="flex flex-col sm:flex-row justify-center gap-3.5 pt-2">
                <a href="{{ route('enquiry') }}" class="inline-flex justify-center items-center gap-2 min-h-12 px-8 py-3.5 bg-zinc-950 hover:bg-brand-600 text-white rounded-xl font-semibold text-sm sm:text-base shadow-lg transition-colors">
                    <span>Request a Demo</span>
                    <i class="feather-arrow-right text-sm" aria-hidden="true"></i>
                </a>
                <a href="{{ route('contact') }}" class="inline-flex justify-center items-center min-h-12 px-8 py-3.5 bg-white text-zinc-800 hover:bg-zinc-50 border border-zinc-200 rounded-xl font-semibold text-sm sm:text-base transition-colors">
                    Contact Our Team
                </a>
            </div>
        </div>
    </section>
</x-landing-layout>
