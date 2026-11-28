@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
    $contactEmail = \App\Models\SiteSetting::get('contact_email', 'support@zytrixonlabs.com');
    $sections = [
        ['id' => 'collect', 'num' => '01', 'title' => 'Information We Collect', 'text' => 'We collect information you provide directly (name, email, laboratory details) along with clinical diagnostic records processed inside your tenant workspace, plus essential operational telemetry to maintain service stability.'],
        ['id' => 'use', 'num' => '02', 'title' => 'How We Use Your Data', 'text' => 'Your data is used solely to operate laboratory workflows, generate patient reports, synchronize analyzer instruments, and notify relevant stakeholders. We never sell or rent your clinical data to third parties.'],
        ['id' => 'security', 'num' => '03', 'title' => 'Data Security & Encryption', 'text' => 'Diagnostic files and database backups are protected with AES-256 encryption at rest and TLS encryption in transit, with strict tenant isolation across every laboratory account.'],
        ['id' => 'retention', 'num' => '04', 'title' => 'Data Retention & Export', 'text' => 'Diagnostic records remain accessible throughout your active subscription plus a 30-day transition window. Laboratories retain full ownership and can export data prior to account closure.'],
        ['id' => 'rights', 'num' => '05', 'title' => 'Your Rights', 'text' => 'Authorized account holders and patients have the right to access, correct, or request deletion of personal information in accordance with applicable healthcare privacy policies.'],
        ['id' => 'cookies', 'num' => '06', 'title' => 'Cookie Policy', 'text' => 'We use essential session and security cookies required for authentication and CSRF protection across dashboards.'],
    ];
@endphp

<x-landing-layout>
    <x-slot name="title">Privacy Policy - {{ $siteName }}</x-slot>

    <!-- Hero -->
    <section class="surface-tint clinical-grid-bg border-b border-zinc-200/80 pt-16 pb-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <span class="inline-block px-4 py-1.5 rounded-full bg-white border border-zinc-200 text-zinc-700 text-xs font-bold uppercase tracking-widest">Legal Documentation</span>
            <h1 class="font-display font-extrabold tracking-tight text-zinc-950 page-headline">Privacy <span class="text-brand-600">Policy</span></h1>
            <p class="text-xs font-mono text-zinc-500 uppercase tracking-wider">Last Revised: April 2026</p>
        </div>
    </section>

    <!-- Content -->
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-12">
            <aside class="lg:col-span-4 lg:sticky lg:top-24 self-start bg-zinc-50 rounded-2xl border border-zinc-200 p-5 hidden lg:block">
                <p class="text-xs font-bold uppercase tracking-widest text-zinc-500 mb-3">On This Page</p>
                <nav aria-label="Privacy sections" class="space-y-2 text-sm">
                    @foreach($sections as $s)
                        <a href="#priv-{{ $s['id'] }}" class="block py-1 text-zinc-700 hover:text-brand-700 font-medium transition-colors">{{ $s['num'] }}. {{ $s['title'] }}</a>
                    @endforeach
                </nav>
            </aside>

            <div class="lg:col-span-8 space-y-12">
                @foreach($sections as $section)
                    <article id="priv-{{ $section['id'] }}" class="scroll-mt-24 space-y-3 border-b border-zinc-100 pb-8">
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-zinc-950 flex items-center gap-3">
                            <span class="font-mono text-sm text-brand-600">{{ $section['num'] }}</span>
                            <span>{{ $section['title'] }}</span>
                        </h2>
                        <p class="text-zinc-600 leading-relaxed prose-lead">{{ $section['text'] }}</p>
                    </article>
                @endforeach

                <div class="bg-brand-50 p-6 sm:p-8 rounded-2xl border border-brand-200 space-y-2">
                    <h3 class="font-display text-lg font-bold text-zinc-950 flex items-center gap-2">
                        <i class="feather-shield text-brand-600" aria-hidden="true"></i>
                        <span>HIPAA &amp; GDPR Aligned Standards</span>
                    </h3>
                    <p class="text-sm text-zinc-700 leading-relaxed">{{ $siteName }} adheres to strict access controls, role-based permissions, and audit logging across diagnostic workspaces.</p>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                    <p class="text-sm text-zinc-600">Privacy questions? Email <a href="mailto:{{ $contactEmail }}" class="font-semibold text-brand-700 hover:underline">{{ $contactEmail }}</a></p>
                    <a href="{{ route('home') }}" class="inline-flex justify-center items-center min-h-11 px-6 py-2.5 bg-zinc-950 hover:bg-brand-600 text-white rounded-xl font-semibold text-sm transition-colors">Back to Home</a>
                </div>
            </div>
        </div>
    </section>
</x-landing-layout>
