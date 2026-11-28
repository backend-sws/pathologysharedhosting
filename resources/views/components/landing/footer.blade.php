@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
    $siteTagline = \App\Models\SiteSetting::get('site_tagline', 'Precision Diagnostics & Lab Intelligence');
    $contactEmail = \App\Models\SiteSetting::get('contact_email', 'support@zytrixonlabs.com');
    $contactPhone = \App\Models\SiteSetting::get('contact_phone', '+91 98765 43210');
    $socialTwitter = \App\Models\SiteSetting::get('social_twitter', '#');
    $socialFacebook = \App\Models\SiteSetting::get('social_facebook', '#');
    $socialLinkedin = \App\Models\SiteSetting::get('social_linkedin', '#');
    $socialInstagram = \App\Models\SiteSetting::get('social_instagram', '#');
    $siteLogo = \App\Models\SiteSetting::get('site_logo');

    $socials = [
        ['label' => 'Twitter', 'icon' => 'feather-twitter', 'url' => $socialTwitter ?: '#'],
        ['label' => 'Facebook', 'icon' => 'feather-facebook', 'url' => $socialFacebook ?: '#'],
        ['label' => 'LinkedIn', 'icon' => 'feather-linkedin', 'url' => $socialLinkedin ?: '#'],
        ['label' => 'Instagram', 'icon' => 'feather-instagram', 'url' => $socialInstagram ?: '#'],
    ];
@endphp

<footer class="bg-zinc-950 text-zinc-400 border-t border-zinc-900">
    <!-- Trust & Architecture Band -->
    <div class="border-b border-zinc-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 text-xs sm:text-sm">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center text-brand-400 shrink-0">
                        <i class="feather-shield" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="font-semibold text-zinc-100">AES-256 Encrypted</p>
                        <p class="text-xs text-zinc-400">HIPAA-aligned clinical storage</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center text-emerald-400 shrink-0">
                        <i class="feather-cpu" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="font-semibold text-zinc-100">ASTM &amp; HL7 Bridge</p>
                        <p class="text-xs text-zinc-400">Bi-directional analyzer sync</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center text-amber-400 shrink-0">
                        <i class="feather-cloud" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="font-semibold text-zinc-100">Automated Backups</p>
                        <p class="text-xs text-zinc-400">Zero-loss cloud replication</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center text-sky-400 shrink-0">
                        <i class="feather-smartphone" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="font-semibold text-zinc-100">Instant QR Delivery</p>
                        <p class="text-xs text-zinc-400">WhatsApp &amp; patient portal</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 pb-14 border-b border-zinc-900">
            <!-- Brand -->
            <div class="lg:col-span-4 space-y-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                    @if($siteLogo)
                        <img src="{{ secure_storage_url($siteLogo) }}" alt="{{ $siteName }}" class="h-9 w-auto brightness-0 invert opacity-95">
                    @else
                        <div class="w-10 h-10 bg-brand-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-brand-600/20">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l3-7 4 14 3-7h4" />
                            </svg>
                        </div>
                    @endif
                    <span class="font-display font-bold text-2xl tracking-tight text-white">{{ $siteName }}</span>
                </a>

                <p class="text-sm text-zinc-400 leading-relaxed max-w-sm">
                    {{ $siteTagline }}
                </p>

                <div class="flex flex-wrap gap-2.5">
                    @foreach($socials as $social)
                        <a href="{{ $social['url'] }}"
                           @if($social['url'] !== '#') target="_blank" rel="noopener noreferrer" @endif
                           aria-label="{{ $siteName }} on {{ $social['label'] }}"
                           class="w-10 h-10 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center text-zinc-400 hover:text-white hover:border-brand-500 hover:bg-brand-600/20 transition-colors">
                            <i class="{{ $social['icon'] }} text-sm" aria-hidden="true"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Product -->
            <div class="lg:col-span-2 lg:col-start-6">
                <h4 class="text-xs font-semibold uppercase tracking-widest text-zinc-300 mb-5">Platform</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('features') }}" class="hover:text-white transition-colors">Features Matrix</a></li>
                    <li><a href="{{ route('how-it-works') }}" class="hover:text-white transition-colors">Lab Workflow</a></li>
                    <li><a href="{{ route('pricing') }}" class="hover:text-white transition-colors">Plans &amp; Pricing</a></li>
                    <li><a href="{{ route('portal.login') }}" class="text-brand-400 font-semibold hover:text-brand-300 transition-colors">Download Report</a></li>
                </ul>
            </div>

            <!-- Company -->
            <div class="lg:col-span-2">
                <h4 class="text-xs font-semibold uppercase tracking-widest text-zinc-300 mb-5">Company</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ route('enquiry') }}" class="hover:text-white transition-colors">Request Demo</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact Sales</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Lab Partner Login</a></li>
                </ul>
            </div>

            <!-- Legal & Direct Support -->
            <div class="lg:col-span-3">
                <h4 class="text-xs font-semibold uppercase tracking-widest text-zinc-300 mb-5">Support &amp; Legal</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('faq') }}" class="hover:text-white transition-colors">Help &amp; FAQ</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-white transition-colors">Terms of Service</a></li>
                    <li class="pt-1">
                        <a href="mailto:{{ $contactEmail }}" class="inline-flex items-center gap-2 text-zinc-200 hover:text-brand-400 break-all transition-colors">
                            <i class="feather-mail text-brand-400 shrink-0" aria-hidden="true"></i>
                            <span>{{ $contactEmail }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="tel:{{ $contactPhone }}" class="inline-flex items-center gap-2 text-zinc-200 hover:text-brand-400 transition-colors">
                            <i class="feather-phone text-brand-400 shrink-0" aria-hidden="true"></i>
                            <span>{{ $contactPhone }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-zinc-400">
            <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-4 text-center sm:text-left">
                <p>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>
                <span class="hidden sm:inline text-zinc-600" aria-hidden="true">&bull;</span>
                <p>Precision Cloud LIS by ZytrixonLabs</p>
            </div>
            <div class="inline-flex items-center gap-2.5 bg-zinc-900 border border-zinc-800 px-3.5 py-1.5 rounded-full">
                <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                <span class="font-mono text-[11px] uppercase tracking-wider text-emerald-400">All Systems Operational</span>
            </div>
        </div>
    </div>
</footer>
