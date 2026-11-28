@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
    $siteLogo = \App\Models\SiteSetting::get('site_logo');

    $trimmedName = trim($siteName);
    $brandFirst = $trimmedName;
    $brandAccent = '';
    $brandSpace = '';
    if (str_contains($trimmedName, ' ')) {
        $parts = preg_split('/\s+/', $trimmedName);
        $brandFirst = $parts[0];
        $brandAccent = implode(' ', array_slice($parts, 1));
        $brandSpace = ' ';
    } elseif (strcasecmp($trimmedName, 'ZytrixonLabs') === 0) {
        $brandFirst = 'Zytrixon';
        $brandAccent = 'Labs';
    }

    $navLinks = [
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Features', 'url' => route('features')],
        ['label' => 'How It Works', 'url' => route('how-it-works')],
        ['label' => 'Pricing', 'url' => route('pricing')],
        ['label' => 'About', 'url' => route('about')],
        ['label' => 'FAQ', 'url' => route('faq')],
        ['label' => 'Contact', 'url' => route('contact')],
    ];

    $dashboardRoute = null;
    if (auth()->check()) {
        $user = auth()->user();
        $dashboardRoute = 'lab.dashboard';
        if ($user->hasRole('super_admin')) {
            $dashboardRoute = 'admin.dashboard';
        } elseif ($user->patientProfile) {
            $dashboardRoute = 'portal.dashboard';
        } elseif ($user->hasAnyRole(['doctor', 'agent', 'collection_center']) || $user->collection_center_id || $user->doctorProfile || $user->agentProfile) {
            $dashboardRoute = 'partner.dashboard';
        }
    }
@endphp

<header class="site-header" id="site-header">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="header-inner" id="site-header-inner">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group focus:outline-none">
                @if($siteLogo)
                    <img src="{{ secure_storage_url($siteLogo) }}" alt="{{ $siteName }}" class="h-9 w-auto object-contain">
                @else
                    <div class="w-9 h-9 bg-zinc-950 rounded-xl flex items-center justify-center shadow-sm border border-zinc-800 group-hover:bg-brand-600 transition-colors">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l3-7 4 14 3-7h4" />
                        </svg>
                    </div>
                @endif
                <span class="font-display font-bold text-lg sm:text-xl tracking-tight text-zinc-950">
                    {{ $brandFirst }}{{ $brandSpace }}@if($brandAccent !== '')<span class="text-brand-600">{{ $brandAccent }}</span>@endif
                </span>
            </a>

            <nav class="site-nav flex items-center" aria-label="Primary">
                <button
                    class="menu-button"
                    type="button"
                    popovertarget="site-menu"
                    popovertargetaction="toggle"
                    aria-controls="site-menu"
                    aria-expanded="false"
                >
                    <svg class="w-4 h-4 text-zinc-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <span>Menu</span>
                </button>

                <ul id="site-menu" class="site-menu" popover="auto">
                    @foreach($navLinks as $link)
                        @php
                            $isCurrent = rtrim(request()->url(), '/') === rtrim($link['url'], '/');
                        @endphp
                        <li>
                            <a href="{{ $link['url'] }}"
                               class="site-nav-link w-full lg:w-auto"
                               @if($isCurrent) aria-current="page" @endif>
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach

                    <li class="mobile-menu-footer mt-3 pt-3 border-t border-zinc-200 flex flex-col gap-2">
                        <a href="{{ route('portal.login') }}"
                           class="inline-flex items-center justify-center gap-2 min-h-11 px-4 py-2.5 rounded-xl border border-zinc-200 text-sm font-semibold text-zinc-800 hover:bg-zinc-50">
                            <i class="feather-file-text text-brand-600" aria-hidden="true"></i> Download Report
                        </a>
                        @auth
                            <a href="{{ route($dashboardRoute) }}"
                               class="inline-flex items-center justify-center min-h-11 px-4 py-2.5 rounded-xl bg-zinc-950 text-white text-sm font-semibold">
                                Open Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center min-h-11 px-4 py-2.5 rounded-xl border border-zinc-200 text-sm font-semibold text-zinc-800 hover:bg-zinc-50">
                                Lab Log In
                            </a>
                            <a href="{{ route('enquiry') }}"
                               class="inline-flex items-center justify-center min-h-11 px-4 py-2.5 rounded-xl bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">
                                Request Demo
                            </a>
                        @endauth
                    </li>
                </ul>
            </nav>

            <div class="hidden sm:flex items-center gap-2.5">
                <a href="{{ route('portal.login') }}"
                   class="hidden md:inline-flex items-center gap-1.5 min-h-10 px-3.5 py-2 rounded-xl border border-zinc-200 bg-white text-xs font-semibold text-zinc-700 hover:border-brand-300 hover:text-brand-700 transition-colors">
                    <i class="feather-download-cloud text-brand-600 text-sm" aria-hidden="true"></i>
                    <span>Report Portal</span>
                </a>
                @auth
                    <a href="{{ route($dashboardRoute) }}"
                       class="inline-flex items-center justify-center min-h-10 px-4 py-2 rounded-xl bg-zinc-950 hover:bg-brand-600 text-white text-sm font-semibold transition-colors">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden md:inline-flex items-center min-h-10 px-3 py-2 text-sm font-semibold text-zinc-700 hover:text-zinc-950 transition-colors">
                        Log In
                    </a>
                    <a href="{{ route('enquiry') }}"
                       class="inline-flex items-center gap-1.5 min-h-10 px-4 py-2 rounded-xl bg-zinc-950 hover:bg-brand-600 text-white text-sm font-semibold shadow-sm transition-colors">
                        <span>Request Demo</span>
                        <i class="feather-arrow-right text-xs" aria-hidden="true"></i>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>

<script type="module">
    if (!Object.hasOwn(HTMLElement.prototype, 'popover')) {
        import('https://unpkg.com/@oddbird/popover-polyfill@latest/dist/popover.min.js');
    }
</script>

<script>
    (function () {
        const header = document.getElementById('site-header');
        const inner = document.getElementById('site-header-inner');
        const menu = document.getElementById('site-menu');
        const menuBtn = header?.querySelector('.menu-button');
        if (!header || !inner || !menu || !menuBtn) return;

        let lastMeasuredWidth = 0;

        function syncHeaderLayout(forceMeasure = false) {
            const headerWidth = header.clientWidth;
            const isCurrentlyWide = header.classList.contains('is-wide');

            if (!forceMeasure && !isCurrentlyWide && headerWidth <= lastMeasuredWidth && lastMeasuredWidth > 0) {
                return;
            }

            const wasOpen = !isCurrentlyWide && (menu.matches(':popover-open') || menu.classList.contains(':popover-open'));

            header.classList.add('is-measuring');
            header.classList.add('is-wide');
            menu.removeAttribute('popover');

            const fits = inner.scrollWidth <= inner.clientWidth;
            lastMeasuredWidth = headerWidth;

            if (fits) {
                menuBtn.setAttribute('aria-expanded', 'false');
            } else {
                header.classList.remove('is-wide');
                menu.setAttribute('popover', 'auto');
                if (wasOpen && typeof menu.showPopover === 'function') {
                    try { menu.showPopover(); } catch (_) {}
                }
            }

            requestAnimationFrame(() => {
                header.classList.remove('is-measuring');
            });
        }

        menu.addEventListener('toggle', (event) => {
            if (!header.classList.contains('is-wide')) {
                menuBtn.setAttribute('aria-expanded', String(event.newState === 'open'));
            }
        });

        window.addEventListener('scroll', () => {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        }, { passive: true });

        if ('ResizeObserver' in window) {
            const ro = new ResizeObserver(() => syncHeaderLayout(false));
            ro.observe(header);
            ro.observe(menu);
        }

        window.addEventListener('resize', () => syncHeaderLayout(true), { passive: true });
        if (document.fonts?.ready) {
            document.fonts.ready.then(() => syncHeaderLayout(true));
        }
        syncHeaderLayout(true);
    })();
</script>
