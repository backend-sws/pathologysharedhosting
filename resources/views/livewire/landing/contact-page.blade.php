@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
    $contactEmail = \App\Models\SiteSetting::get('contact_email', 'support@zytrixonlabs.com');
    $contactPhone = \App\Models\SiteSetting::get('contact_phone', '+91 98765 43210');
    $contactAddress = \App\Models\SiteSetting::get('contact_address', 'New Delhi, India');
    $contactWhatsapp = \App\Models\SiteSetting::get('contact_whatsapp', '+91 98765 43210');

    $channels = [
        ['icon' => 'feather-mail', 'label' => 'Email Support', 'value' => $contactEmail, 'badge' => 'bg-brand-50 text-brand-700 border-brand-200', 'link' => 'mailto:'.$contactEmail, 'external' => false],
        ['icon' => 'feather-phone', 'label' => 'Call Onboarding', 'value' => $contactPhone, 'badge' => 'bg-sky-50 text-sky-700 border-sky-200', 'link' => 'tel:'.$contactPhone, 'external' => false],
        ['icon' => 'feather-message-circle', 'label' => 'WhatsApp', 'value' => $contactWhatsapp, 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'link' => 'https://wa.me/'.preg_replace('/[^0-9]/', '', $contactWhatsapp), 'external' => true],
        ['icon' => 'feather-map-pin', 'label' => 'Headquarters', 'value' => $contactAddress, 'badge' => 'bg-amber-50 text-amber-700 border-amber-200', 'link' => null, 'external' => false],
    ];
@endphp

<div>
    <!-- Hero -->
    <section class="surface-tint clinical-grid-bg border-b border-zinc-200/80 pt-16 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-zinc-200 shadow-xs text-brand-700 text-xs font-bold uppercase tracking-widest">
                <i class="feather-mail" aria-hidden="true"></i> Get In Touch
            </span>
            <h1 class="font-display font-extrabold tracking-tight text-zinc-950 page-headline">
                Contact <span class="text-brand-600">Our Team</span>
            </h1>
            <p class="text-base sm:text-lg text-zinc-600 max-w-2xl mx-auto leading-relaxed prose-lead">
                Whether you run a single diagnostic clinic or a multi-city network, our specialists are ready to help you launch smoothly.
            </p>
        </div>
    </section>

    <!-- Contact Split Grid -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-5 space-y-6">
                <div class="space-y-3">
                    <h2 class="font-display font-extrabold text-zinc-950 section-headline">Direct Support Channels</h2>
                    <p class="text-zinc-600 leading-relaxed text-sm sm:text-base">Fill out the form or contact us directly via any channel below. Typical response time is under 2 business hours.</p>
                </div>

                <div class="grid gap-3.5">
                    @foreach($channels as $ch)
                        @if($ch['link'])
                            <a href="{{ $ch['link'] }}"
                               @if($ch['external']) target="_blank" rel="noopener noreferrer" @endif
                               class="bg-zinc-50 hover:bg-white rounded-2xl p-4 border border-zinc-200 hover:border-brand-300 shadow-xs transition-all flex items-center gap-4">
                                <span class="w-12 h-12 rounded-xl border flex items-center justify-center shrink-0 {{ $ch['badge'] }}">
                                    <i class="{{ $ch['icon'] }} text-lg" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">{{ $ch['label'] }}</p>
                                    <p class="text-sm font-bold text-zinc-950 break-all">{{ $ch['value'] }}</p>
                                </div>
                            </a>
                        @else
                            <div class="bg-zinc-50 rounded-2xl p-4 border border-zinc-200 flex items-center gap-4">
                                <span class="w-12 h-12 rounded-xl border flex items-center justify-center shrink-0 {{ $ch['badge'] }}">
                                    <i class="{{ $ch['icon'] }} text-lg" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">{{ $ch['label'] }}</p>
                                    <p class="text-sm font-bold text-zinc-950">{{ $ch['value'] }}</p>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="bg-white rounded-3xl p-7 sm:p-10 border border-zinc-200 shadow-xl shadow-zinc-900/5">
                    @if($submitted)
                        <div class="text-center py-8 space-y-4" role="status" aria-live="polite">
                            <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto text-emerald-700">
                                <i class="feather-check text-2xl" aria-hidden="true"></i>
                            </div>
                            <h3 class="font-display text-2xl font-bold text-zinc-950">Message Sent!</h3>
                            <p class="text-sm text-zinc-600 max-w-sm mx-auto">Thank you for contacting {{ $siteName }}. Our team has logged your request and will get back shortly.</p>
                            <button type="button" wire:click="$set('submitted', false)" class="inline-flex items-center gap-2 min-h-11 px-6 py-2.5 bg-zinc-950 hover:bg-brand-600 text-white rounded-xl font-semibold text-sm transition-colors">
                                <i class="feather-refresh-cw text-xs" aria-hidden="true"></i> Send Another Message
                            </button>
                        </div>
                    @else
                        <div class="mb-7">
                            <h3 id="livewire-contact-heading" class="font-display text-2xl font-bold text-zinc-950 mb-1.5">Send a Message</h3>
                            <p class="text-sm text-zinc-600">Fields marked with * are required.</p>
                        </div>

                        <form wire:submit="submit" class="space-y-5" aria-labelledby="livewire-contact-heading">
                            <div class="grid sm:grid-cols-2 gap-4">
                                <div class="field-group">
                                    <label for="contact-name" class="block text-sm font-semibold text-zinc-800 mb-1.5">Full Name <span class="text-rose-600" aria-hidden="true">*</span></label>
                                    <input type="text" id="contact-name" wire:model="name" required autocomplete="name" enterkeyhint="next" data-error="contact-name-err" @error('name') aria-invalid="true" @enderror class="landing-input" placeholder="Dr. Rahul Verma">
                                    <p id="contact-name-err" class="field-error-msg"><span role="img" aria-label="Error">!</span> Please enter your full name (min 2 characters).</p>
                                    @error('name') <p class="text-xs text-rose-700 font-medium mt-1.5" role="alert">{{ $message }}</p> @enderror
                                </div>

                                <div class="field-group">
                                    <label for="contact-phone" class="block text-sm font-semibold text-zinc-800 mb-1.5">Phone Number</label>
                                    <input type="tel" id="contact-phone" wire:model="phone" autocomplete="tel" inputmode="tel" enterkeyhint="next" @error('phone') aria-invalid="true" @enderror class="landing-input" placeholder="+91 98765 43210">
                                    @error('phone') <p class="text-xs text-rose-700 font-medium mt-1.5" role="alert">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="field-group">
                                <label for="contact-email" class="block text-sm font-semibold text-zinc-800 mb-1">Email Address <span class="text-rose-600" aria-hidden="true">*</span></label>
                                <span id="lw-contact-email-hint" class="block text-xs text-zinc-500 mb-1.5">Format: doctor@clinic.com</span>
                                <input type="email" id="contact-email" wire:model="email" required autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="next" aria-describedby="lw-contact-email-hint" data-error="contact-email-err" @error('email') aria-invalid="true" @enderror class="landing-input" placeholder="doctor@clinic.com">
                                <p id="contact-email-err" class="field-error-msg"><span role="img" aria-label="Error">!</span> Enter a valid email address.</p>
                                @error('email') <p class="text-xs text-rose-700 font-medium mt-1.5" role="alert">{{ $message }}</p> @enderror
                            </div>

                            <div class="field-group">
                                <label for="contact-message" class="block text-sm font-semibold text-zinc-800 mb-1">Your Message <span class="text-rose-600" aria-hidden="true">*</span></label>
                                <span id="lw-contact-msg-hint" class="block text-xs text-zinc-500 mb-1.5">Minimum 10 characters</span>
                                <textarea id="contact-message" wire:model="message" rows="4" required minlength="10" enterkeyhint="done" aria-describedby="lw-contact-msg-hint" data-error="contact-msg-err" @error('message') aria-invalid="true" @enderror class="landing-input resize-y" placeholder="Tell us about your laboratory requirements..."></textarea>
                                <p id="contact-msg-err" class="field-error-msg"><span role="img" aria-label="Error">!</span> Please enter at least 10 characters describing your query.</p>
                                @error('message') <p class="text-xs text-rose-700 font-medium mt-1.5" role="alert">{{ $message }}</p> @enderror
                            </div>

                            <button type="submit" class="w-full min-h-12 py-3.5 bg-zinc-950 hover:bg-brand-600 text-white rounded-xl font-semibold text-sm sm:text-base shadow-lg shadow-zinc-950/10 transition-colors flex items-center justify-center gap-2" wire:loading.attr="disabled" wire:target="submit">
                                <span wire:loading.remove wire:target="submit" class="inline-flex items-center gap-2">
                                    <span>Send Message</span>
                                    <i class="feather-send text-sm" aria-hidden="true"></i>
                                </span>
                                <span wire:loading wire:target="submit">Sending...</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
