<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18263037225"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'AW-18263037225');
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $routeName = request()->route()?->getName() ?? 'home';

        $pageKeys = ['home', 'about', 'features', 'how-it-works', 'pricing', 'contact', 'enquiry', 'faq', 'terms', 'privacy'];
        $pageKey = in_array($routeName, $pageKeys) ? $routeName : 'home';

        $globalTitle = \App\Models\SiteSetting::get('seo_home_title', 'ZytrixonLabs - Cloud Diagnostic Solutions');
        $globalDesc = \App\Models\SiteSetting::get('seo_home_description', 'Leading pathology management platform by ZytrixonLabs');
        $globalKeywords = \App\Models\SiteSetting::get('seo_home_keywords', 'ZytrixonLabs, pathology, lab management, software');
        $globalImage = \App\Models\SiteSetting::get('seo_home_og_image', \App\Models\SiteSetting::get('site_logo'));

        $pageTitle = \App\Models\SiteSetting::get("seo_{$pageKey}_title") ?: $globalTitle;
        $pageDesc = \App\Models\SiteSetting::get("seo_{$pageKey}_description") ?: $globalDesc;
        $pageKeywords = \App\Models\SiteSetting::get("seo_{$pageKey}_keywords") ?: $globalKeywords;
        $pageCanonical = \App\Models\SiteSetting::get("seo_{$pageKey}_canonical") ?: url()->current();

        $rawOgImage = \App\Models\SiteSetting::get("seo_{$pageKey}_og_image") ?: $globalImage;
        $ogImage = $rawOgImage ? secure_storage_url($rawOgImage) : asset('assets/images/icon.webp');

        $siteFavicon = \App\Models\SiteSetting::get('site_favicon');
        $brandColor = \App\Models\SiteSetting::get('primary_color', '#0284c7');
        $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
        $resolvedTitle = html_entity_decode(strip_tags(!empty($title) ? (string) $title : $pageTitle), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $resolvedDesc = html_entity_decode(strip_tags((string) $pageDesc), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    @endphp

    <title>{{ $resolvedTitle }}</title>
    <meta name="description" content="{{ $resolvedDesc }}">
    <meta name="keywords" content="{{ $pageKeywords }}">
    <link rel="canonical" href="{{ $pageCanonical }}">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $resolvedTitle }}">
    <meta property="og:description" content="{{ $resolvedDesc }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:site_name" content="{{ $siteName }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $resolvedTitle }}">
    <meta name="twitter:description" content="{{ $resolvedDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="shortcut icon" type="image/x-icon" href="{{ $siteFavicon ? secure_storage_url($siteFavicon) : asset('assets/images/icon.webp') }}" />

    <!-- Typography: Outfit (display), Inter (body), JetBrains Mono (clinical telemetry) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Feather Icons -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/vendors.min.css') }}" />

    <!-- Tailwind Play CDN v4 -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;
            --font-display: 'Outfit', ui-sans-serif, system-ui, sans-serif;
            --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;

            --color-brand-50: color-mix(in oklab, {{ $brandColor }} 8%, white);
            --color-brand-100: color-mix(in oklab, {{ $brandColor }} 16%, white);
            --color-brand-200: color-mix(in oklab, {{ $brandColor }} 32%, white);
            --color-brand-300: color-mix(in oklab, {{ $brandColor }} 54%, white);
            --color-brand-400: color-mix(in oklab, {{ $brandColor }} 78%, white);
            --color-brand-500: {{ $brandColor }};
            --color-brand-600: color-mix(in oklab, {{ $brandColor }} 88%, black);
            --color-brand-700: color-mix(in oklab, {{ $brandColor }} 72%, black);
            --color-brand-800: color-mix(in oklab, {{ $brandColor }} 56%, black);
            --color-brand-900: color-mix(in oklab, {{ $brandColor }} 42%, black);
            --color-brand-950: color-mix(in oklab, {{ $brandColor }} 26%, black);
        }

        :root {
            --brand-primary: {{ $brandColor }};
            --in-oklab: ;
            --in-oklch: ;
        }

        @supports (background: linear-gradient(in oklab, white, black)) {
            :root {
                --in-oklab: in oklab;
                --in-oklch: in oklch;
            }
        }

        body {
            line-height: 1.5;
            text-align: start;
            overflow-x: clip;
        }

        /* Accessible visually-hidden utility (allows skip links to reveal on focus) */
        .visually-hidden:where(:not(:focus-within, :active)) {
            position: absolute !important;
            clip-path: inset(50%) !important;
            overflow: hidden !important;
            width: 1px !important;
            height: 1px !important;
            margin: -1px !important;
            padding: 0 !important;
            border: 0 !important;
            white-space: nowrap !important;
        }

        .skip-link:focus-visible {
            position: fixed;
            inset-block-start: 0.75rem;
            inset-inline-start: 0.75rem;
            z-index: 100;
            padding: 0.75rem 1.25rem;
            border-radius: 0.75rem;
            background: #09090b;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.875rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        }

        /* High-contrast accessible focus ring */
        :where(a:any-link, button, summary, input, select, textarea, [tabindex="0"]):focus-visible {
            outline: 3px solid var(--color-brand-600);
            outline-offset: 2px;
        }

        /* Headline balance & clinical display scale (max <= 2.5x min for WCAG 200% zoom) */
        .hero-headline {
            font-size: clamp(2.25rem, 1.5rem + 3vw, 4.25rem);
            line-height: 1.08;
            text-wrap: balance;
        }

        .page-headline {
            font-size: clamp(2rem, 1.4rem + 2.4vw, 3.75rem);
            line-height: 1.1;
            text-wrap: balance;
        }

        .section-headline {
            font-size: clamp(1.75rem, 1.35rem + 1.4vw, 2.75rem);
            line-height: 1.15;
            text-wrap: balance;
        }

        .prose-lead {
            text-wrap: pretty;
            max-width: 64ch;
        }

        .clinical-grid-bg {
            background-size: 40px 40px;
            background-image:
                linear-gradient(to right, rgb(24 24 27 / 0.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgb(24 24 27 / 0.035) 1px, transparent 1px);
        }

        .clinical-dark-grid {
            background-size: 32px 32px;
            background-image:
                linear-gradient(to right, rgb(255 255 255 / 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgb(255 255 255 / 0.04) 1px, transparent 1px);
        }

        .surface-tint {
            background: linear-gradient(180deg var(--in-oklab), var(--color-brand-50), #ffffff 68%);
        }

        /* Navbar single-tree responsive layout + native Popover API */
        .site-header {
            position: sticky;
            inset-block-start: 0;
            z-index: 50;
            background: rgb(255 255 255 / 0.88);
            backdrop-filter: blur(16px);
            border-block-end: 1px solid rgb(228 228 231 / 0.8);
            transition: background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .site-header.is-scrolled {
            background: rgb(255 255 255 / 0.96);
            box-shadow: 0 8px 30px -12px rgb(9 9 11 / 0.12);
        }

        .site-header.is-measuring *,
        .site-header.is-measuring {
            transition: none !important;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            min-block-size: 4.5rem;
        }

        .header-inner > * {
            flex-shrink: 0;
            white-space: nowrap;
        }

        .site-header .menu-button {
            anchor-name: --menu-button;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            min-block-size: 2.75rem;
            min-inline-size: 2.75rem;
            padding: 0.5rem 0.9rem;
            border-radius: 0.75rem;
            border: 1px solid #e4e4e7;
            background: #ffffff;
            color: #18181b;
            font-size: 0.875rem;
            font-weight: 600;
        }

        @supports not selector(:popover-open) {
            [popover]:not(.\:popover-open) {
                display: none;
            }
        }

        .site-header .site-menu[popover] {
            position: fixed;
            inset: auto;
            inset-block-start: 4.75rem;
            inset-block-start: anchor(--menu-button bottom);
            inset-inline-end: 1rem;
            inline-size: min(88dvw, 22rem);
            max-inline-size: calc(100dvw - 2rem);
            block-size: fit-content;
            max-block-size: calc(100dvh - 6rem);
            margin-block-start: 0.5rem;
            padding: 1rem;
            border-radius: 1.25rem;
            border: 1px solid #e4e4e7;
            background: #ffffff;
            box-shadow: 0 24px 48px -12px rgb(9 9 11 / 0.18);
            overflow: auto;
            display: none;
            flex-direction: column;
            gap: 0.25rem;
        }

        .site-header .site-menu[popover]:is(:popover-open, .\:popover-open) {
            display: flex;
            opacity: 1;
            translate: 0 0;
        }

        @media (prefers-reduced-motion: no-preference) {
            .site-header .site-menu[popover] {
                transition: opacity 0.18s ease-out, translate 0.18s ease-out, display 0.18s, overlay 0.18s;
                transition-behavior: allow-discrete;
            }
            @starting-style {
                .site-header .site-menu[popover]:is(:popover-open, .\:popover-open) {
                    opacity: 0;
                    translate: 0 -0.5rem;
                }
            }
        }

        .site-header.is-wide .menu-button {
            display: none;
        }

        .site-header.is-wide .site-menu {
            position: static;
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 0.25rem;
            inline-size: auto;
            max-inline-size: none;
            block-size: auto;
            max-block-size: none;
            overflow: visible;
            margin: 0;
            padding: 0;
            border: 0;
            background: transparent;
            box-shadow: none;
        }

        .site-header.is-wide .site-menu::backdrop {
            display: none;
        }

        .site-nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            min-block-size: 2.5rem;
            padding-inline: 0.75rem;
            padding-block: 0.5rem;
            border-radius: 0.625rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #52525b;
            transition: color 0.18s ease, background-color 0.18s ease;
        }

        .site-nav-link:hover {
            color: #09090b;
            background: #f4f4f5;
        }

        .site-nav-link[aria-current="page"] {
            color: var(--color-brand-700);
            font-weight: 600;
            background: var(--color-brand-50);
        }

        .site-header.is-wide .site-nav-link[aria-current="page"]::after {
            content: "";
            position: absolute;
            inset-inline: 0.75rem;
            inset-block-end: 0.2rem;
            border-block-end: 2px solid var(--color-brand-600);
        }

        .site-header.is-wide .mobile-menu-footer {
            display: none;
        }

        @media (forced-colors: active) {
            .site-nav-link[aria-current="page"] {
                outline: 2px solid LinkText;
            }
        }

        /* Accessible Tabs underline using border (visible even in high contrast mode) */
        .workflow-tab {
            position: relative;
            flex: none;
            min-block-size: 2.75rem;
            padding: 0.625rem 1rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: #52525b;
            border-radius: 0.625rem 0.625rem 0 0;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .workflow-tab:hover {
            color: #09090b;
            background: rgb(244 244 245 / 0.7);
        }

        .workflow-tab[aria-selected="true"] {
            color: var(--color-brand-700);
            background: var(--color-brand-50);
        }

        .workflow-tab[aria-selected="true"]::after {
            content: "";
            position: absolute;
            inset-inline: 0;
            inset-block-end: 0;
            border-block-end: 3px solid var(--color-brand-600);
        }

        /* Native <details> FAQ Accordion (supports Find-in-Page + accessible disclosure) */
        details.faq-item > summary.faq-summary {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 0.875rem;
            min-block-size: 3.5rem;
            cursor: pointer;
        }

        details.faq-item > summary.faq-summary::-webkit-details-marker {
            display: none;
        }

        details.faq-item > summary.faq-summary::before {
            content: "";
            inline-size: 1.25rem;
            block-size: 1.25rem;
            flex-shrink: 0;
            border-radius: 9999px;
            background-color: var(--color-brand-600);
            -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat center / 0.9rem;
            mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat center / 0.9rem;
            rotate: -90deg;
        }

        details.faq-item[open] > summary.faq-summary::before {
            rotate: 0deg;
        }

        @media (prefers-reduced-motion: no-preference) {
            details.faq-item > summary.faq-summary::before {
                transition: rotate 0.2s ease;
            }
        }

        details.faq-item::details-content {
            interpolate-size: allow-keywords;
            overflow: clip;
            contain: layout;
        }

        details.faq-item:not([open])::details-content {
            block-size: 0;
        }

        @media (prefers-reduced-motion: no-preference) {
            details.faq-item::details-content {
                transition: block-size 0.26s ease-out, content-visibility 0.26s ease-out, display 0.26s ease-out;
                transition-behavior: allow-discrete;
            }
        }

        /* Accessible post-interaction form inputs & validation */
        .landing-input {
            font: inherit;
            font-size: max(1rem, 1em);
            min-block-size: 3rem;
            width: 100%;
            box-sizing: border-box;
            border-radius: 0.75rem;
            border: 1px solid #d4d4d8;
            background-color: #ffffff;
            color: #09090b;
            padding: 0.75rem 1rem;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .landing-input:is(:user-invalid, .user-invalid-fallback) {
            border-color: #dc2626;
            background-color: #fef2f2;
        }

        .landing-input:is(:user-valid, .user-valid-fallback) {
            border-color: #16a34a;
        }

        .field-error-msg {
            display: none;
            color: #b91c1c;
            font-size: 0.8125rem;
            font-weight: 500;
            margin-block-start: 0.375rem;
        }

        .landing-input:is(:user-invalid, .user-invalid-fallback) + .field-error-msg,
        .field-group:has(.landing-input:is(:user-invalid, .user-invalid-fallback)) .field-error-msg {
            display: flex;
            align-items: center;
            gap: 0.375rem;
        }

        /* Progressive reveal (defaults visible when no-preference or no JS) */
        @media (prefers-reduced-motion: no-preference) {
            html.reveal-init .reveal-ready {
                opacity: 0;
                translate: 0 18px;
                transition: opacity 0.45s cubic-bezier(0.16, 1, 0.3, 1), translate 0.45s cubic-bezier(0.16, 1, 0.3, 1);
            }
            html.reveal-init .reveal-ready.revealed {
                opacity: 1;
                translate: 0 0;
            }
        }
    </style>

    @livewireStyles
</head>

<body class="bg-white text-zinc-800 font-sans antialiased selection:bg-brand-500/15 selection:text-brand-800">
    <a href="#main-content" class="skip-link visually-hidden">Skip to main content</a>

    <x-landing.navbar />

    <main id="main-content" tabindex="-1">
        {{ $slot }}
    </main>

    <x-landing.footer />

    @livewireScripts

    <script>
        (function () {
            // 1. Progressive section reveal without hiding initial content permanently
            function initReveals() {
                const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (reduceMotion || !('IntersectionObserver' in window)) {
                    return;
                }

                const targets = Array.from(document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale'));
                if (!targets.length) return;

                document.documentElement.classList.add('reveal-init');
                const viewportH = window.innerHeight || 900;

                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('revealed');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.06, rootMargin: '0px 0px -30px 0px' });

                targets.forEach((el) => {
                    const rect = el.getBoundingClientRect();
                    if (rect.top < viewportH * 0.92) {
                        el.classList.add('reveal-ready', 'revealed');
                    } else {
                        el.classList.add('reveal-ready');
                        observer.observe(el);
                    }
                });

                // Failsafe ensure no block remains hidden after scroll settles
                window.setTimeout(() => {
                    targets.forEach((el) => el.classList.add('revealed'));
                }, 2500);
            }

            // 2. Post-interaction validation ARIA sync & fallback (:user-invalid)
            function initFormAriaSync() {
                if (window.__zytrixonFormValidationBound) return;
                window.__zytrixonFormValidationBound = true;

                const announcer = document.createElement('div');
                announcer.setAttribute('aria-live', 'polite');
                announcer.className = 'visually-hidden';
                document.body.append(announcer);

                let announceTimer;
                let announcedField;
                const flagged = new WeakSet();
                const announced = new WeakSet();
                const supportsUserInvalid = typeof CSS !== 'undefined' && CSS.supports('selector(:user-invalid)');
                const dirtyState = new WeakMap();

                const linkError = (el, shown) => {
                    const errorId = el.dataset.error;
                    if (!errorId) return;
                    const ids = (el.getAttribute('aria-describedby') || '')
                        .split(/\s+/)
                        .filter((id) => id && id !== errorId);
                    if (shown) ids.push(errorId);
                    if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
                    else el.removeAttribute('aria-describedby');
                };

                const spokenText = (node) => {
                    const copy = node.cloneNode(true);
                    copy.querySelectorAll('[aria-hidden="true"]').forEach((n) => n.remove());
                    copy.querySelectorAll('[role="img"][aria-label]').forEach((n) => n.replaceWith(`${n.getAttribute('aria-label')}: `));
                    return copy.textContent.replace(/\s+/g, ' ').trim();
                };

                const announceError = (el) => {
                    const error = document.getElementById(el.dataset.error);
                    if (!error) return;
                    const label = el.labels?.[0] ? `${spokenText(el.labels[0])}: ` : '';
                    clearTimeout(announceTimer);
                    announcer.textContent = '';
                    announcedField = el;
                    announceTimer = setTimeout(() => {
                        announcer.textContent = label + spokenText(error);
                    }, 500);
                };

                const syncField = (el, announce = false) => {
                    if (!el.matches?.('input.landing-input, select.landing-input, textarea.landing-input')) return;

                    let isInvalid = false;
                    if (supportsUserInvalid) {
                        isInvalid = el.matches(':user-invalid');
                    } else {
                        const state = dirtyState.get(el);
                        if (state && state.hasInteracted && state.hasBlurred) {
                            isInvalid = !el.validity.valid;
                            el.classList.toggle('user-invalid-fallback', isInvalid);
                            el.classList.toggle('user-valid-fallback', !isInvalid && el.value !== '');
                        }
                    }

                    if (isInvalid) {
                        if (announce && !announced.has(el)) {
                            announceError(el);
                            announced.add(el);
                        }
                        el.setAttribute('aria-invalid', 'true');
                        linkError(el, true);
                        flagged.add(el);
                    } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
                        el.setAttribute('aria-invalid', 'false');
                        linkError(el, false);
                        flagged.delete(el);
                        announced.delete(el);
                        if (announcedField === el) {
                            clearTimeout(announceTimer);
                            announcer.textContent = '';
                        }
                    }
                };

                document.querySelectorAll('.landing-input').forEach((el) => el.setAttribute('aria-invalid', 'false'));

                document.addEventListener('blur', (e) => {
                    if (!supportsUserInvalid && e.target.matches?.('.landing-input')) {
                        const s = dirtyState.get(e.target) || { hasInteracted: false, hasBlurred: false };
                        s.hasBlurred = true;
                        dirtyState.set(e.target, s);
                    }
                    syncField(e.target, true);
                }, true);

                document.addEventListener('input', (e) => {
                    if (!supportsUserInvalid && e.target.matches?.('.landing-input')) {
                        const s = dirtyState.get(e.target) || { hasInteracted: false, hasBlurred: false };
                        s.hasInteracted = true;
                        dirtyState.set(e.target, s);
                    }
                    if (e.target.hasAttribute('aria-invalid')) syncField(e.target);
                });

                document.addEventListener('change', (e) => {
                    if (!supportsUserInvalid && e.target.matches?.('.landing-input')) {
                        const s = dirtyState.get(e.target) || { hasInteracted: false, hasBlurred: false };
                        s.hasInteracted = true;
                        s.hasBlurred = true;
                        dirtyState.set(e.target, s);
                    }
                    syncField(e.target, true);
                }, true);

                document.addEventListener('invalid', (e) => {
                    if (!supportsUserInvalid && e.target.matches?.('.landing-input')) {
                        dirtyState.set(e.target, { hasInteracted: true, hasBlurred: true });
                    }
                    announced.add(e.target);
                    syncField(e.target);
                }, true);

                document.addEventListener('reset', (e) => {
                    setTimeout(() => {
                        if (!e.target?.elements) return;
                        [...e.target.elements].forEach((el) => {
                            dirtyState.delete(el);
                            el.classList.remove('user-invalid-fallback', 'user-valid-fallback');
                            syncField(el);
                        });
                    });
                }, true);
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => {
                    initReveals();
                    initFormAriaSync();
                });
            } else {
                initReveals();
                initFormAriaSync();
            }

            document.addEventListener('livewire:navigated', initReveals);
        })();
    </script>

    <!-- Floating Support Actions -->
    @php
        $floatPhone = \App\Models\SiteSetting::get('contact_phone', '07479499718');
        $floatWhatsapp = \App\Models\SiteSetting::get('contact_whatsapp', '07479499718');
    @endphp
    <div class="fixed bottom-5 right-5 z-40 flex flex-col gap-2.5">
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $floatWhatsapp) }}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Chat on WhatsApp"
           class="min-w-12 min-h-12 w-12 h-12 bg-[#16a34a] hover:bg-[#15803d] text-white rounded-full flex items-center justify-center shadow-lg shadow-zinc-900/20 transition-transform duration-200 hover:-translate-y-0.5">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
        </a>
        <a href="tel:{{ $floatPhone }}"
           aria-label="Call support {{ $floatPhone }}"
           class="min-w-12 min-h-12 w-12 h-12 bg-zinc-900 hover:bg-brand-600 text-white rounded-full flex items-center justify-center shadow-lg shadow-zinc-900/20 border border-white/10 transition-transform duration-200 hover:-translate-y-0.5">
            <i class="feather-phone text-lg" aria-hidden="true"></i>
        </a>
    </div>
</body>

</html>
