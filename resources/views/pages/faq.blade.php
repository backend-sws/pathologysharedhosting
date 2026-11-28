@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
    $contactEmail = \App\Models\SiteSetting::get('contact_email', 'support@zytrixonlabs.com');
    $faqs = \App\Models\LandingFaq::active()->get();
    $categories = $faqs->pluck('category')->filter()->unique()->values();
@endphp

<x-landing-layout>
    <x-slot name="title">FAQ - {{ $siteName }}</x-slot>

    <!-- Hero -->
    <section class="surface-tint clinical-grid-bg border-b border-zinc-200/80 pt-16 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-zinc-200 shadow-xs text-brand-700 text-xs font-bold uppercase tracking-widest">
                <i class="feather-life-buoy" aria-hidden="true"></i> Help Center
            </span>
            <h1 class="font-display font-extrabold tracking-tight text-zinc-950 page-headline">
                Frequently Asked <span class="text-brand-600">Questions</span>
            </h1>
            <p class="text-base sm:text-lg text-zinc-600 max-w-2xl mx-auto leading-relaxed prose-lead">
                Everything you need to know about our LIS platform, billing, analyzer integrations, and security.
            </p>
        </div>
    </section>

    <!-- Interactive Category & Searchable Native Accordions -->
    <section class="py-16 sm:py-20 bg-white border-b border-zinc-100" aria-labelledby="all-faq-heading">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8"
             x-data="{
                selectedCategory: 'all',
                query: '',
                matches(category, text) {
                    const catOk = this.selectedCategory === 'all' || category === this.selectedCategory;
                    const q = this.query.trim().toLowerCase();
                    const textOk = q === '' || text.includes(q);
                    return catOk && textOk;
                }
             }">

            <h2 id="all-faq-heading" class="sr-only">Search and browse answers</h2>

            <!-- Search Landmark -->
            <search class="mb-6">
                <form onsubmit="return false;" class="relative">
                    <label for="faq-search" class="block text-xs font-semibold uppercase tracking-wider text-zinc-500 mb-2">Filter questions by keyword</label>
                    <div class="relative">
                        <i class="feather-search absolute left-4 top-1/2 -translate-y-1/2 text-zinc-400" aria-hidden="true"></i>
                        <input id="faq-search"
                               type="search"
                               x-model="query"
                               placeholder="Search analyzers, billing, WhatsApp, security..."
                               class="landing-input pl-11">
                    </div>
                </form>
            </search>

            @if($categories->count() > 1)
                <div class="flex flex-wrap items-center gap-2 mb-8" role="group" aria-label="Filter FAQs by category">
                    <button type="button"
                            @click="selectedCategory = 'all'"
                            :aria-pressed="(selectedCategory === 'all').toString()"
                            :class="selectedCategory === 'all' ? 'bg-zinc-950 text-white border-zinc-950' : 'bg-zinc-50 text-zinc-700 border-zinc-200 hover:bg-zinc-100'"
                            class="min-h-10 px-4 py-2 rounded-full border text-xs sm:text-sm font-semibold transition-colors">
                        All Topics
                    </button>
                    @foreach($categories as $category)
                        @php $catVal = strtolower((string) $category); @endphp
                        <button type="button"
                                @click="selectedCategory = '{{ $catVal }}'"
                                :aria-pressed="(selectedCategory === '{{ $catVal }}').toString()"
                                :class="selectedCategory === '{{ $catVal }}' ? 'bg-zinc-950 text-white border-zinc-950' : 'bg-zinc-50 text-zinc-700 border-zinc-200 hover:bg-zinc-100'"
                                class="min-h-10 px-4 py-2 rounded-full border text-xs sm:text-sm font-semibold capitalize transition-colors">
                            {{ $category }}
                        </button>
                    @endforeach
                </div>
            @endif

            <div class="space-y-3">
                @foreach($faqs as $faq)
                    @php
                        $catSlug = strtolower((string) ($faq->category ?: 'general'));
                        $searchBlob = strtolower($faq->question . ' ' . $faq->answer);
                    @endphp
                    <details class="faq-item bg-white rounded-2xl border border-zinc-200 hover:border-brand-300 px-5 sm:px-6 transition-colors"
                             x-show="matches(@js($catSlug), @js($searchBlob))">
                        <summary class="faq-summary py-4 font-semibold text-zinc-950 text-base">
                            <span>{{ $faq->question }}</span>
                        </summary>
                        <div class="pb-5 pl-8 text-sm sm:text-base text-zinc-600 leading-relaxed">
                            {{ $faq->answer }}
                        </div>
                    </details>
                @endforeach
            </div>

            @if($faqs->isEmpty())
                <div class="text-center py-12 bg-zinc-50 rounded-2xl border border-zinc-200 text-zinc-600 text-sm">
                    No FAQs have been published yet. Please contact our team directly for any questions.
                </div>
            @endif
        </div>
    </section>

    <!-- Support CTA -->
    <section class="py-20 bg-zinc-50">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <div class="bg-white rounded-3xl p-8 sm:p-12 border border-zinc-200 shadow-lg space-y-6">
                <div class="w-16 h-16 bg-brand-50 border border-brand-200 rounded-2xl flex items-center justify-center mx-auto text-brand-700">
                    <i class="feather-message-circle text-2xl" aria-hidden="true"></i>
                </div>
                <h2 class="font-display font-extrabold text-zinc-950 section-headline">Still Have Questions?</h2>
                <p class="text-zinc-600 text-base sm:text-lg max-w-lg mx-auto">Our onboarding engineers and support desk can answer any workflow or analyzer setup question.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-3.5 pt-1">
                    <a href="{{ route('contact') }}" class="inline-flex justify-center items-center min-h-12 px-8 py-3.5 bg-zinc-950 hover:bg-brand-600 text-white rounded-xl font-semibold shadow-sm transition-colors">
                        Contact Support
                    </a>
                    <a href="mailto:{{ $contactEmail }}" class="inline-flex justify-center items-center min-h-12 px-8 py-3.5 bg-white text-zinc-800 rounded-xl font-semibold border border-zinc-200 hover:bg-zinc-50 transition-colors">
                        Email Us Directly
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-landing-layout>
