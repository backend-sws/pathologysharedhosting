@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'ZytrixonLabs');
@endphp

<div>
    <!-- Hero -->
    <section class="surface-tint clinical-grid-bg border-b border-zinc-200/80 pt-16 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-zinc-200 shadow-xs text-brand-700 text-xs font-bold uppercase tracking-widest">
                Request Personalized Demo
            </span>
            <h1 class="font-display font-extrabold tracking-tight text-zinc-950 page-headline">
                Configure Your <span class="text-brand-600">Digital Lab</span>
            </h1>
            <p class="text-base sm:text-lg text-zinc-600 max-w-2xl mx-auto leading-relaxed prose-lead">
                Tell us about your daily sample volume, analyzer models, and branch structure for a tailored {{ $siteName }} walkthrough.
            </p>
        </div>
    </section>

    <!-- Enquiry Card -->
    <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl p-7 sm:p-10 border border-zinc-200 shadow-xl shadow-zinc-900/5">
                @if($submitted)
                    <div class="mb-8 bg-emerald-50 rounded-2xl p-6 border border-emerald-200 flex items-start gap-4 relative" role="status" aria-live="polite">
                        <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center shrink-0 text-emerald-700">
                            <i class="feather-check text-lg" aria-hidden="true"></i>
                        </div>
                        <div class="pr-8">
                            <h2 class="text-emerald-950 font-bold text-lg mb-1">Enquiry Received Successfully!</h2>
                            <p class="text-sm text-emerald-800">Our implementation team will reach out within 24 hours to schedule your tailored demo.</p>
                        </div>
                        <button type="button" wire:click="$set('submitted', false)" aria-label="Dismiss confirmation message" class="absolute top-4 right-4 text-emerald-700 hover:text-emerald-950 p-1">
                            <i class="feather-x" aria-hidden="true"></i>
                        </button>
                    </div>
                @endif

                <div class="mb-7">
                    <h2 id="demo-enquiry-heading" class="font-display text-2xl font-bold text-zinc-950 mb-1.5">Tell Us About Your Lab</h2>
                    <p class="text-sm text-zinc-600">All fields marked with * are required.</p>
                </div>

                <form wire:submit="submit" class="space-y-5" aria-labelledby="demo-enquiry-heading">
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="field-group">
                            <label for="enq-name" class="block text-sm font-semibold text-zinc-800 mb-1.5">Full Name <span class="text-rose-600" aria-hidden="true">*</span></label>
                            <input type="text" id="enq-name" wire:model="name" required autocomplete="name" enterkeyhint="next" data-error="enq-name-err" @error('name') aria-invalid="true" @enderror class="landing-input" placeholder="Dr. Ananya Sharma">
                            <p id="enq-name-err" class="field-error-msg"><span role="img" aria-label="Error">!</span> Please enter your full name.</p>
                            @error('name') <p class="text-xs text-rose-700 font-medium mt-1.5" role="alert">{{ $message }}</p> @enderror
                        </div>

                        <div class="field-group">
                            <label for="enq-email" class="block text-sm font-semibold text-zinc-800 mb-1">Work Email <span class="text-rose-600" aria-hidden="true">*</span></label>
                            <span id="enq-email-hint" class="block text-xs text-zinc-500 mb-1.5">Format: name@diagnosticlab.com</span>
                            <input type="email" id="enq-email" wire:model="email" required autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="next" aria-describedby="enq-email-hint" data-error="enq-email-err" @error('email') aria-invalid="true" @enderror class="landing-input" placeholder="ananya@diagnosticlab.com">
                            <p id="enq-email-err" class="field-error-msg"><span role="img" aria-label="Error">!</span> Enter a valid email address.</p>
                            @error('email') <p class="text-xs text-rose-700 font-medium mt-1.5" role="alert">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="field-group">
                            <label for="enq-phone" class="block text-sm font-semibold text-zinc-800 mb-1.5">Mobile / WhatsApp <span class="text-rose-600" aria-hidden="true">*</span></label>
                            <input type="tel" id="enq-phone" wire:model="phone" required autocomplete="tel" inputmode="tel" enterkeyhint="next" data-error="enq-phone-err" @error('phone') aria-invalid="true" @enderror class="landing-input" placeholder="+91 98765 43210">
                            <p id="enq-phone-err" class="field-error-msg"><span role="img" aria-label="Error">!</span> Please enter your contact number.</p>
                            @error('phone') <p class="text-xs text-rose-700 font-medium mt-1.5" role="alert">{{ $message }}</p> @enderror
                        </div>

                        <div class="field-group">
                            <label for="enq-lab" class="block text-sm font-semibold text-zinc-800 mb-1.5">Lab / Clinic Name <span class="text-rose-600" aria-hidden="true">*</span></label>
                            <input type="text" id="enq-lab" wire:model="lab_name" required autocomplete="organization" enterkeyhint="next" data-error="enq-lab-err" @error('lab_name') aria-invalid="true" @enderror class="landing-input" placeholder="Metro Care Diagnostics">
                            <p id="enq-lab-err" class="field-error-msg"><span role="img" aria-label="Error">!</span> Please enter your lab or clinic name.</p>
                            @error('lab_name') <p class="text-xs text-rose-700 font-medium mt-1.5" role="alert">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-3 gap-4">
                        <div class="field-group">
                            <label for="enq-city" class="block text-sm font-semibold text-zinc-800 mb-1.5">City <span class="text-rose-600" aria-hidden="true">*</span></label>
                            <input type="text" id="enq-city" wire:model="lab_city" required autocomplete="address-level2" enterkeyhint="next" data-error="enq-city-err" @error('lab_city') aria-invalid="true" @enderror class="landing-input" placeholder="Patna">
                            <p id="enq-city-err" class="field-error-msg"><span role="img" aria-label="Error">!</span> Please enter your city.</p>
                            @error('lab_city') <p class="text-xs text-rose-700 font-medium mt-1.5" role="alert">{{ $message }}</p> @enderror
                        </div>

                        <div class="field-group">
                            <label for="enq-volume" class="block text-sm font-semibold text-zinc-800 mb-1.5">Tests / Month</label>
                            <select id="enq-volume" wire:model="tests_per_month" class="landing-input">
                                <option value="">Select volume</option>
                                <option value="< 500">Less than 500</option>
                                <option value="500-2000">500 - 2,000</option>
                                <option value="2000-5000">2,000 - 5,000</option>
                                <option value="5000+">5,000+</option>
                            </select>
                        </div>

                        <div class="field-group">
                            <label for="enq-branches" class="block text-sm font-semibold text-zinc-800 mb-1.5">Branches</label>
                            <select id="enq-branches" wire:model="branches" class="landing-input">
                                <option value="">Select count</option>
                                <option value="1">Single Location</option>
                                <option value="2-5">2 - 5 Branches</option>
                                <option value="5-10">5 - 10 Branches</option>
                                <option value="10+">10+ Branches</option>
                            </select>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="enq-msg" class="block text-sm font-semibold text-zinc-800 mb-1.5">Additional Requirements</label>
                        <textarea id="enq-msg" wire:model="message" rows="4" enterkeyhint="done" class="landing-input resize-y" placeholder="Analyzer models, B2B collection centers, migration needs..."></textarea>
                    </div>

                    <button type="submit" class="w-full min-h-12 py-3.5 bg-zinc-950 hover:bg-brand-600 text-white rounded-xl font-semibold text-sm sm:text-base shadow-lg shadow-zinc-950/10 transition-colors flex items-center justify-center gap-2" wire:loading.attr="disabled" wire:target="submit">
                        <span wire:loading.remove wire:target="submit" class="inline-flex items-center gap-2">
                            <span>Submit Demo Request</span>
                            <i class="feather-send text-sm" aria-hidden="true"></i>
                        </span>
                        <span wire:loading wire:target="submit">Submitting...</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
</div>
