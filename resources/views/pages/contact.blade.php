@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
    $contactEmail = \App\Models\SiteSetting::get('contact_email', 'support@zytrixonlabs.com');
    $contactPhone = \App\Models\SiteSetting::get('contact_phone', '+91 98765 43210');
    $contactAddress = \App\Models\SiteSetting::get('contact_address', 'New Delhi, India');
@endphp

<x-landing-layout>
    <x-slot name="title">Contact {{ $siteName }} - Support &amp; Sales</x-slot>

    <section class="surface-tint clinical-grid-bg border-b border-zinc-200/80 pt-16 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-zinc-200 text-brand-700 text-xs font-bold uppercase tracking-widest">
                Support &amp; Enterprise Sales
            </span>
            <h1 class="font-display font-extrabold tracking-tight text-zinc-950 page-headline">
                Connect With <span class="text-brand-600">Our Team</span>
            </h1>
            <p class="text-base sm:text-lg text-zinc-600 max-w-2xl mx-auto leading-relaxed prose-lead">
                Reach out for onboarding, analyzer integration support, or multi-branch enterprise rollouts.
            </p>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-12">
            <div class="lg:col-span-5 space-y-6">
                <h2 class="font-display font-extrabold text-zinc-950 section-headline">Direct Channels</h2>
                <div class="grid gap-4">
                    <div class="bg-zinc-50 rounded-2xl p-5 border border-zinc-200">
                        <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Product Entity</p>
                        <p class="font-bold text-zinc-950 mt-1">ZytrixonLabs</p>
                    </div>
                    <div class="bg-zinc-50 rounded-2xl p-5 border border-zinc-200 space-y-2">
                        <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Support Desk</p>
                        <p class="text-sm font-bold text-zinc-950"><a href="tel:{{ $contactPhone }}" class="hover:text-brand-600">{{ $contactPhone }}</a></p>
                        <p class="text-sm font-bold text-brand-700 break-all"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>
                        <p class="text-xs text-zinc-600">{{ $contactAddress }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="bg-white rounded-3xl p-7 sm:p-10 border border-zinc-200 shadow-xl">
                    <h3 class="font-display text-2xl font-bold text-zinc-950 mb-6">Send Consultation Request</h3>
                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label for="page-contact-first" class="block text-sm font-semibold text-zinc-800 mb-1.5">Full Name <span class="text-rose-600" aria-hidden="true">*</span></label>
                                <input type="text" id="page-contact-first" name="first_name" required autocomplete="name" class="landing-input">
                            </div>
                            <div>
                                <label for="page-contact-lab" class="block text-sm font-semibold text-zinc-800 mb-1.5">Clinic / Lab Name</label>
                                <input type="text" id="page-contact-lab" name="lab_name" autocomplete="organization" class="landing-input">
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label for="page-contact-email" class="block text-sm font-semibold text-zinc-800 mb-1.5">Email Address <span class="text-rose-600" aria-hidden="true">*</span></label>
                                <input type="email" id="page-contact-email" name="email" required autocomplete="email" class="landing-input">
                            </div>
                            <div>
                                <label for="page-contact-phone" class="block text-sm font-semibold text-zinc-800 mb-1.5">Phone</label>
                                <input type="tel" id="page-contact-phone" name="phone" autocomplete="tel" inputmode="tel" class="landing-input">
                            </div>
                        </div>
                        <div>
                            <label for="page-contact-msg" class="block text-sm font-semibold text-zinc-800 mb-1.5">Brief Description of Needs</label>
                            <textarea id="page-contact-msg" name="message" rows="4" class="landing-input resize-y"></textarea>
                        </div>
                        <button type="submit" class="w-full min-h-12 py-3.5 bg-zinc-950 hover:bg-brand-600 text-white rounded-xl font-semibold shadow-sm transition-colors">
                            Submit Request
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-landing-layout>
