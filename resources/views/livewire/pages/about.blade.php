<div>
    {{-- Header band --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-brand-700 via-brand-800 to-brand-950">
        <div class="absolute inset-0 bg-dots opacity-60"></div>
        <div class="pointer-events-none absolute -top-24 end-[-6rem] h-80 w-80 rounded-full bg-accent-500/20 blur-3xl"></div>

        <div class="container-app relative flex flex-col items-center gap-6 py-14 text-center sm:flex-row sm:items-center sm:gap-10 sm:py-16 sm:text-start">
            @if ($photoUrl)
                <img
                    src="{{ $photoUrl }}"
                    alt="{{ $name }}"
                    class="h-40 w-40 shrink-0 rounded-3xl object-cover shadow-2xl ring-4 ring-white/20 sm:h-48 sm:w-48"
                >
            @endif
            <div>
                <span class="eyebrow">
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-accent-400"></span>
                    {{ __('pages.about.title') }}
                </span>
                <h1 class="mt-4 text-3xl font-extrabold leading-snug text-white sm:text-4xl">{{ $name }}</h1>
                @if ($headline)
                    <p class="mt-3 max-w-2xl text-lg leading-relaxed text-brand-100">{{ $headline }}</p>
                @endif
            </div>
        </div>
    </section>

    <div class="container-app py-10">
        <div class="mx-auto max-w-3xl">
            @if (filled(strip_tags((string) $body)))
                <div class="card p-6 sm:p-10">
                    <div class="rich-content">
                        {!! str($body)->sanitizeHtml() !!}
                    </div>
                </div>
            @else
                <div class="card grid place-items-center p-16 text-center">
                    <p class="text-slate-500">{{ __('pages.about.empty') }}</p>
                </div>
            @endif

            @php
                $showCourses = \App\Support\SiteSections::visible('courses');
                $showBooking = \App\Support\SiteSections::visible('book_course');
            @endphp
            @if ($showCourses || $showBooking)
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
                    @if ($showCourses)
                        <a href="{{ route('courses.index') }}" wire:navigate class="btn-primary px-6 py-3">{{ __('pages.about.cta_courses') }}</a>
                    @endif
                    @if ($showBooking)
                        <a href="{{ route('book-course') }}" wire:navigate class="btn-outline px-6 py-3">{{ __('pages.about.cta_book') }}</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
