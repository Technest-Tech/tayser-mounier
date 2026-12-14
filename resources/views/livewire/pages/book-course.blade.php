<div>
    {{-- Header band --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-brand-700 via-brand-800 to-brand-950">
        <div class="absolute inset-0 bg-dots opacity-60"></div>
        <div class="pointer-events-none absolute -top-24 end-[-6rem] h-80 w-80 rounded-full bg-accent-500/20 blur-3xl"></div>

        <div class="container-app relative py-14 sm:py-16">
            <span class="eyebrow">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-accent-400"></span>
                {{ __('pages.book_course.eyebrow') }}
            </span>
            <h1 class="mt-4 text-3xl font-extrabold text-white sm:text-4xl">{{ __('pages.book_course.title') }}</h1>
            <p class="mt-4 max-w-3xl whitespace-pre-line text-lg leading-relaxed text-brand-100">{{ $intro }}</p>
        </div>
    </section>

    <div class="container-app py-10">
        <div class="grid gap-8 lg:grid-cols-[1fr_400px] lg:gap-10">
            {{-- Courses on offer, each opening its outline --}}
            <section>
                <h2 class="text-2xl font-extrabold text-slate-900">{{ __('pages.book_course.programs') }}</h2>

                @if ($programs->isEmpty())
                    <div class="card mt-5 p-8 text-center text-slate-500">{{ __('pages.book_course.no_programs') }}</div>
                @else
                    <div class="mt-5 space-y-4">
                        @foreach ($programs as $program)
                            @php $topics = $program->topicList(); @endphp
                            <article
                                wire:key="program-{{ $program->id }}"
                                x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }"
                                class="card overflow-hidden"
                            >
                                <button
                                    type="button"
                                    @click="open = !open"
                                    :aria-expanded="open.toString()"
                                    class="flex w-full items-start gap-4 p-5 text-start transition hover:bg-slate-50 sm:p-6"
                                >
                                    @if ($program->imageUrl())
                                        <img src="{{ $program->imageUrl() }}" alt="" class="h-16 w-16 shrink-0 rounded-xl object-cover sm:h-20 sm:w-20" loading="lazy">
                                    @else
                                        <span class="feature-icon shrink-0">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5"/></svg>
                                        </span>
                                    @endif

                                    <span class="min-w-0 flex-1">
                                        <span class="block text-lg font-extrabold text-slate-900">{{ $program->title }}</span>
                                        @if ($program->summary)
                                            <span class="mt-1 block text-sm leading-relaxed text-slate-500">{{ $program->summary }}</span>
                                        @endif
                                        @if ($program->duration || $program->audience)
                                            <span class="mt-3 flex flex-wrap gap-2">
                                                @if ($program->duration)
                                                    <span class="badge bg-slate-100 text-slate-600">⏱ {{ __('pages.book_course.duration') }}: {{ $program->duration }}</span>
                                                @endif
                                                @if ($program->audience)
                                                    <span class="badge bg-slate-100 text-slate-600">👥 {{ __('pages.book_course.audience') }}: {{ $program->audience }}</span>
                                                @endif
                                            </span>
                                        @endif
                                    </span>

                                    <svg class="mt-1 h-5 w-5 shrink-0 text-slate-400 transition" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                                </button>

                                <div x-show="open" x-collapse x-cloak class="border-t border-slate-100 bg-slate-50/60 px-5 py-5 sm:px-6">
                                    @if (count($topics))
                                        <h3 class="text-sm font-extrabold text-slate-800">{{ __('pages.book_course.topics') }}</h3>
                                        <ol class="mt-3 space-y-2">
                                            @foreach ($topics as $topic)
                                                <li class="flex gap-3 text-sm leading-relaxed text-slate-700">
                                                    <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-brand-50 text-xs font-bold text-brand-700">{{ $loop->iteration }}</span>
                                                    <span class="pt-0.5">{{ $topic }}</span>
                                                </li>
                                            @endforeach
                                        </ol>
                                    @endif

                                    <button
                                        type="button"
                                        wire:click="choose({{ $program->id }})"
                                        @click="document.getElementById('request-form').scrollIntoView({ behavior: 'smooth', block: 'start' })"
                                        @class(['btn-primary', 'mt-5' => count($topics)])
                                    >
                                        {{ __('pages.book_course.request_this') }}
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Booking request form --}}
            <aside id="request-form" class="scroll-mt-28 lg:sticky lg:top-28 lg:self-start">
                <div class="card p-6">
                    @if ($sent)
                        <div class="py-6 text-center">
                            <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-emerald-50 text-2xl text-emerald-600 ring-1 ring-emerald-600/20">✓</span>
                            <h2 class="mt-4 text-xl font-extrabold text-slate-900">{{ __('pages.book_course.success_title') }}</h2>
                            <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ __('pages.book_course.success_text') }}</p>
                            <button type="button" wire:click="sendAnother" class="btn-outline mt-6">{{ __('pages.book_course.send_another') }}</button>
                        </div>
                    @else
                        <h2 class="text-xl font-extrabold text-slate-900">{{ __('pages.book_course.form_title') }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ __('pages.book_course.form_subtitle') }}</p>

                        <form wire:submit="submit" class="mt-5 space-y-4">
                            @error('form')
                                <p class="rounded-xl bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">{{ $message }}</p>
                            @enderror

                            @if ($programs->isNotEmpty())
                                <div>
                                    <label for="bc-program" class="mb-1.5 block text-sm font-bold text-slate-700">{{ __('pages.book_course.program') }}</label>
                                    <select id="bc-program" wire:model="programId" class="input">
                                        <option value="">{{ __('pages.book_course.program_other') }}</option>
                                        @foreach ($programs as $program)
                                            <option value="{{ $program->id }}">{{ $program->title }}</option>
                                        @endforeach
                                    </select>
                                    @error('programId') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                                </div>
                            @endif

                            <div>
                                <label for="bc-org" class="mb-1.5 block text-sm font-bold text-slate-700">{{ __('pages.book_course.organization') }} <span class="text-rose-500">*</span></label>
                                <input id="bc-org" type="text" wire:model="organization" class="input" autocomplete="organization" required>
                                @error('organization') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="bc-name" class="mb-1.5 block text-sm font-bold text-slate-700">{{ __('pages.book_course.contact_name') }} <span class="text-rose-500">*</span></label>
                                <input id="bc-name" type="text" wire:model="contactName" class="input" autocomplete="name" required>
                                @error('contactName') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="bc-phone" class="mb-1.5 block text-sm font-bold text-slate-700">{{ __('pages.book_course.phone') }} <span class="text-rose-500">*</span></label>
                                <input id="bc-phone" type="tel" dir="ltr" wire:model="phone" class="input text-start" autocomplete="tel" required>
                                @error('phone') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="bc-email" class="mb-1.5 block text-sm font-bold text-slate-700">{{ __('pages.book_course.email') }}</label>
                                <input id="bc-email" type="email" dir="ltr" wire:model="email" class="input text-start" autocomplete="email">
                                @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="bc-attendees" class="mb-1.5 block text-sm font-bold text-slate-700">{{ __('pages.book_course.attendees') }}</label>
                                <input id="bc-attendees" type="number" min="1" inputmode="numeric" wire:model="attendees" class="input">
                                @error('attendees') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="bc-message" class="mb-1.5 block text-sm font-bold text-slate-700">{{ __('pages.book_course.message') }}</label>
                                <textarea id="bc-message" wire:model="details" rows="4" class="input" placeholder="{{ __('pages.book_course.message_placeholder') }}"></textarea>
                                @error('details') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                            </div>

                            {{-- Honeypot: invisible to people, bots fill it in. --}}
                            <div class="hidden" aria-hidden="true">
                                <input type="text" wire:model="website" tabindex="-1" autocomplete="off">
                            </div>

                            <button type="submit" wire:loading.attr="disabled" class="btn-primary w-full py-3 text-base">
                                <span wire:loading.remove wire:target="submit">{{ __('pages.book_course.submit') }}</span>
                                <span wire:loading wire:target="submit">{{ __('pages.book_course.sending') }}</span>
                            </button>
                        </form>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</div>
