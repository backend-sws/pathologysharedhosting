@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
    $contactEmail = \App\Models\SiteSetting::get('contact_email', 'support@zytrixonlabs.com');
    $termsSections = [
        ['id' => 'acceptance', 'num' => '01', 'title' => 'Acceptance of Agreement', 'text' => 'By accessing or using the ' . $siteName . ' platform, you agree to be bound by these Terms of Service. If you do not agree, please discontinue use of the platform.'],
        ['id' => 'eligibility', 'num' => '02', 'title' => 'Eligibility & Registration', 'text' => 'Services are intended for authorized diagnostic laboratories, clinics, and medical professionals providing accurate and current organizational records.'],
        ['id' => 'security', 'num' => '03', 'title' => 'Account Credentials', 'text' => 'You are responsible for safeguarding staff credentials and API tokens issued to analyzers, bridge agents, and external partner integrations.'],
        ['id' => 'license', 'num' => '04', 'title' => 'License Scope', 'text' => 'Subscribers receive a non-exclusive, non-transferable license to operate the LIS dashboard, patient portal, and reporting suite for diagnostic operations.'],
        ['id' => 'billing', 'num' => '05', 'title' => 'Subscription & Billing', 'text' => 'Platform subscription fees follow your selected plan schedule. Specific enterprise SLAs or custom integrations remain governed by signed addenda.'],
        ['id' => 'ownership', 'num' => '06', 'title' => 'Data Ownership', 'text' => 'Your laboratory retains 100% ownership of all patient records, test results, and billing data. ' . $siteName . ' acts purely as an infrastructure processor.'],
    ];
@endphp

<x-landing-layout>
    <x-slot name="title">Terms of Service - {{ $siteName }}</x-slot>

    <!-- Hero -->
    <section class="surface-tint clinical-grid-bg border-b border-zinc-200/80 pt-16 pb-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <span class="inline-block px-4 py-1.5 rounded-full bg-white border border-zinc-200 text-zinc-700 text-xs font-bold uppercase tracking-widest">Legal Documentation</span>
            <h1 class="font-display font-extrabold tracking-tight text-zinc-950 page-headline">Terms of <span class="text-brand-600">Service</span></h1>
            <p class="text-xs font-mono text-zinc-500 uppercase tracking-wider">Last Revised: April 2026</p>
        </div>
    </section>

    <!-- Content -->
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-12">
            <aside class="lg:col-span-4 lg:sticky lg:top-24 self-start bg-zinc-50 rounded-2xl border border-zinc-200 p-5 hidden lg:block">
                <p class="text-xs font-bold uppercase tracking-widest text-zinc-500 mb-3">Sections</p>
                <nav aria-label="Terms sections" class="space-y-2 text-sm">
                    @foreach($termsSections as $s)
                        <a href="#term-{{ $s['id'] }}" class="block py-1 text-zinc-700 hover:text-brand-700 font-medium transition-colors">{{ $s['num'] }}. {{ $s['title'] }}</a>
                    @endforeach
                </nav>
            </aside>

            <div class="lg:col-span-8 space-y-12">
                @foreach($termsSections as $section)
                    <article id="term-{{ $section['id'] }}" class="scroll-mt-24 space-y-3 border-b border-zinc-100 pb-8">
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-zinc-950 flex items-center gap-3">
                            <span class="font-mono text-sm text-brand-600">{{ $section['num'] }}</span>
                            <span>{{ $section['title'] }}</span>
                        </h2>
                        <p class="text-zinc-600 leading-relaxed prose-lead">{{ $section['text'] }}</p>
                    </article>
                @endforeach

                <div class="grid sm:grid-cols-2 gap-6 pt-2">
                    <div class="p-5 rounded-2xl bg-zinc-50 border border-zinc-200">
                        <h3 class="font-bold text-zinc-950 mb-2">07. Compliance Standards</h3>
                        <p class="text-sm text-zinc-600 leading-relaxed">Encryption and audit logging aligned with healthcare confidentiality practices.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-zinc-50 border border-zinc-200">
                        <h3 class="font-bold text-zinc-950 mb-2">08. Third-Party Hardware</h3>
                        <p class="text-sm text-zinc-600 leading-relaxed">Analyzer and payment gateway integrations remain subject to respective vendor terms.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-zinc-50 border border-zinc-200">
                        <h3 class="font-bold text-zinc-950 mb-2">09. Intellectual Property</h3>
                        <p class="text-sm text-zinc-600 leading-relaxed">Software architecture, layout logic, and platform code belong to ZytrixonLabs.</p>
                    </div>
                    <div class="p-5 rounded-2xl bg-zinc-50 border border-zinc-200">
                        <h3 class="font-bold text-zinc-950 mb-2">10. Service Availability</h3>
                        <p class="text-sm text-zinc-600 leading-relaxed">We target 99.9% platform uptime with scheduled maintenance communicated in advance.</p>
                    </div>
                </div>

                <div class="bg-amber-50 p-6 sm:p-8 rounded-2xl border border-amber-200 space-y-2">
                    <h3 class="font-display text-lg font-bold text-zinc-950 flex items-center gap-2">
                        <i class="feather-alert-triangle text-amber-600" aria-hidden="true"></i>
                        <span>Limitation of Clinical Liability</span>
                    </h3>
                    <p class="text-sm text-zinc-700 leading-relaxed">{{ $siteName }} provides laboratory software infrastructure; final medical sign-off and diagnostic interpretation remain the responsibility of licensed pathologists.</p>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                    <p class="text-sm text-zinc-600">Questions? Email <a href="mailto:{{ $contactEmail }}" class="font-semibold text-brand-700 hover:underline">{{ $contactEmail }}</a></p>
                    <a href="{{ route('home') }}" class="inline-flex justify-center items-center min-h-11 px-6 py-2.5 bg-zinc-950 hover:bg-brand-600 text-white rounded-xl font-semibold text-sm transition-colors">Back to Home</a>
                </div>
            </div>
        </div>
    </section>
</x-landing-layout>
