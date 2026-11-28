@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
    $plans = \App\Models\LandingPlan::active()->orderBy('sort_order')->get();
    $faqs = \App\Models\LandingFaq::active()->where('category', 'pricing')->get();

    $heroSubtitle = \App\Models\SiteSetting::get('pricing_hero_subtitle', 'Scale with Confidence');
    $heroTitle = \App\Models\SiteSetting::get('pricing_hero_title', 'Choose Your Growth Plan');
    $heroDesc = \App\Models\SiteSetting::get('pricing_hero_desc', 'Predictable pricing for every stage of your laboratory\'s growth. No hidden fees.');
    $faqTitle = \App\Models\SiteSetting::get('pricing_faq_title', 'Pricing Questions');
    $ctaTitle = \App\Models\SiteSetting::get('pricing_cta_title', 'Upgrade Your Diagnostic Intelligence');
    $ctaDesc = \App\Models\SiteSetting::get('pricing_cta_desc', 'Schedule a personalized walkthrough tailored to your daily sample load.');

    $planGridCols = match (min($plans->count(), 3)) {
        1 => 'lg:grid-cols-1 max-w-md',
        2 => 'lg:grid-cols-2 max-w-4xl',
        default => 'lg:grid-cols-3 max-w-6xl',
    };
@endphp

<x-landing-layout>
    <x-slot name="title">Pricing - {{ $siteName }}</x-slot>

    <!-- Hero -->
    <section class="surface-tint clinical-grid-bg border-b border-zinc-200/80 pt-16 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-zinc-200 shadow-xs text-brand-700 text-xs font-bold uppercase tracking-widest">
                {{ $heroSubtitle }}
            </span>
            <h1 class="font-display font-extrabold tracking-tight text-zinc-950 page-headline max-w-4xl mx-auto">
                {!! format_landing_title($heroTitle) !!}
            </h1>
            <p class="text-base sm:text-lg text-zinc-600 max-w-2xl mx-auto leading-relaxed prose-lead">
                {{ $heroDesc }}
            </p>
        </div>
    </section>

    <!-- Plans Grid -->
    @if($plans->count())
    <section class="py-20 bg-white border-b border-zinc-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 {{ $planGridCols }} gap-6 mx-auto items-stretch">
                @foreach($plans as $plan)
                    @php $isPopular = !empty($plan->badge); @endphp
                    <div class="rounded-3xl p-8 flex flex-col border {{ $isPopular ? 'bg-zinc-950 text-white border-zinc-800 shadow-2xl shadow-zinc-950/15' : 'bg-white text-zinc-900 border-zinc-200 shadow-xs' }}">
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <h2 class="text-xs font-bold uppercase tracking-widest {{ $isPopular ? 'text-brand-400' : 'text-zinc-500' }}">{{ $plan->name }}</h2>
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

    <!-- Semantic Feature Highlights Table -->
    <section class="py-20 bg-zinc-50 border-b border-zinc-200/80 reveal">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="font-display font-extrabold text-zinc-950 section-headline mb-2">Included Platform Infrastructure</h2>
                <p class="text-sm sm:text-base text-zinc-600">Core clinical reliability standards built into our deployment architecture.</p>
            </div>

            <div class="bg-white rounded-2xl border border-zinc-200 shadow-xs overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <caption class="sr-only">Core {{ $siteName }} deployment capabilities by lab stage</caption>
                    <thead>
                        <tr class="border-b border-zinc-200 bg-zinc-50/80 text-xs font-bold uppercase tracking-wider text-zinc-600">
                            <th scope="col" class="py-4 px-5">Capability</th>
                            <th scope="col" class="py-4 px-5">Single Lab</th>
                            <th scope="col" class="py-4 px-5">Multi-Branch / Chain</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <tr>
                            <th scope="row" class="py-4 px-5 font-semibold text-zinc-900">Smart POS Billing &amp; Barcode Stickers</th>
                            <td class="py-4 px-5 text-emerald-700 font-medium">Included</td>
                            <td class="py-4 px-5 text-emerald-700 font-medium">Included + Branch Rules</td>
                        </tr>
                        <tr>
                            <th scope="row" class="py-4 px-5 font-semibold text-zinc-900">ASTM &amp; HL7 Analyzer Bridge Agent</th>
                            <td class="py-4 px-5 text-zinc-700">Supported</td>
                            <td class="py-4 px-5 text-zinc-700">Multi-Analyzer Fleet</td>
                        </tr>
                        <tr>
                            <th scope="row" class="py-4 px-5 font-semibold text-zinc-900">B2B Collection Center, Doctor &amp; Agent Portals</th>
                            <td class="py-4 px-5 text-zinc-700">Optional Add-on</td>
                            <td class="py-4 px-5 text-emerald-700 font-medium">Full Wallet &amp; Settlements</td>
                        </tr>
                        <tr>
                            <th scope="row" class="py-4 px-5 font-semibold text-zinc-900">Patient Portal &amp; QR PDF Reports</th>
                            <td class="py-4 px-5 text-emerald-700 font-medium">Included</td>
                            <td class="py-4 px-5 text-emerald-700 font-medium">Included + Custom Letterhead</td>
                        </tr>
                        <tr>
                            <th scope="row" class="py-4 px-5 font-semibold text-zinc-900">Home Collection &amp; Phlebotomist App</th>
                            <td class="py-4 px-5 text-zinc-700">Supported</td>
                            <td class="py-4 px-5 text-emerald-700 font-medium">GPS &amp; Cash Handover</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Pricing FAQs -->
    @if($faqs->count())
    <section class="py-20 bg-white border-b border-zinc-100 reveal" aria-labelledby="pricing-faq-heading">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 id="pricing-faq-heading" class="font-display font-extrabold text-zinc-950 section-headline">
                    {!! format_landing_title($faqTitle) !!}
                </h2>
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

    <!-- Working CTA -->
    <section class="py-20 sm:py-24 bg-zinc-950 text-white text-center clinical-dark-grid">
        <div class="max-w-3xl mx-auto px-4 space-y-6">
            <h2 class="font-display font-extrabold text-white section-headline">{!! format_landing_title($ctaTitle, 'text-brand-400') !!}</h2>
            <p class="text-zinc-300 max-w-2xl mx-auto text-base sm:text-lg">{{ $ctaDesc }}</p>
            <div class="flex flex-col sm:flex-row justify-center gap-3.5 pt-2">
                <a href="{{ route('enquiry') }}" class="inline-flex justify-center items-center gap-2 min-h-12 px-8 py-3.5 bg-brand-600 hover:bg-brand-500 text-white rounded-xl font-bold text-sm sm:text-base shadow-lg transition-colors">
                    <span>Request Demo &amp; Quote</span>
                    <i class="feather-arrow-right text-sm" aria-hidden="true"></i>
                </a>
                <a href="{{ route('contact') }}" class="inline-flex justify-center items-center min-h-12 px-8 py-3.5 bg-zinc-900 hover:bg-zinc-800 text-white border border-zinc-700 rounded-xl font-semibold text-sm sm:text-base transition-colors">
                    Contact Sales
                </a>
            </div>
        </div>
    </section>
</x-landing-layout>
