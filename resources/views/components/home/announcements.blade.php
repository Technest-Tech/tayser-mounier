@props(['items'])

{{-- Homepage announcements ("نزل حديثاً…") managed from admin → إعلانات الواجهة.
     Several items rotate as a slider; auto-advance only when none of them is a
     video, so nothing keeps playing out of sight. --}}
@php
    $count = $items->count();
    $autoplay = $count > 1 && $items->every(fn ($a) => ! $a->effectiveMedia()->isPlayable());
    $isRtl = app()->getLocale() === 'ar';
@endphp

<div
    x-data="{
        i: 0,
        n: {{ $count }},
        timer: null,
        go(k) {
            // Stop whatever the outgoing slide is playing before hiding it.
            const current = this.$root.querySelector(`[data-slide='${this.i}']`);
            current?.querySelectorAll('video').forEach(v => v.pause());
            current?.querySelectorAll('iframe').forEach(f => { f.src = f.src });
            this.i = (k + this.n) % this.n;
        },
        start() { if ({{ $autoplay ? 'true' : 'false' }}) this.timer = setInterval(() => this.go(this.i + 1), 7000) },
        stop() { clearInterval(this.timer); this.timer = null },
    }"
    x-init="start()"
    @mouseenter="stop()"
    @mouseleave="if (! timer) start()"
    class="relative"
    role="region"
    aria-roledescription="carousel"
>
    @foreach ($items as $k => $item)
        @php $media = $item->effectiveMedia(); @endphp
        <article
            x-show="i === {{ $k }}"
            data-slide="{{ $k }}"
            @if ($k > 0) x-cloak @endif
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            class="overflow-hidden rounded-3xl bg-white/10 shadow-2xl ring-1 ring-white/15 backdrop-blur"
            aria-roledescription="slide"
        >
            @if ($media === \App\Enums\AnnouncementMedia::Image)
                @if ($item->button_url)
                    <a href="{{ $item->button_url }}" class="block">
                @endif
                {{-- Shown whole, never cropped (book covers are portrait); a blurred copy fills the sides. --}}
                <div class="relative aspect-video w-full overflow-hidden">
                    <img src="{{ $item->imageUrl() }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full scale-110 object-cover opacity-60 blur-2xl">
                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="relative h-full w-full object-contain">
                </div>
                @if ($item->button_url)
                    </a>
                @endif
            @elseif ($media === \App\Enums\AnnouncementMedia::Video)
                <video
                    src="{{ $item->videoUrl() }}"
                    @if ($item->imageUrl()) poster="{{ $item->imageUrl() }}" @endif
                    controls
                    playsinline
                    preload="metadata"
                    class="aspect-video w-full bg-black object-cover"
                ></video>
            @elseif ($media === \App\Enums\AnnouncementMedia::Youtube)
                <div class="aspect-video w-full bg-black">
                    <iframe
                        src="{{ $item->youtubeEmbedUrl() }}"
                        title="{{ $item->title }}"
                        class="h-full w-full"
                        loading="lazy"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                    ></iframe>
                </div>
            @endif

            @if ($item->badge || $item->title || $item->body || ($item->button_text && $item->button_url))
                <div @class(['p-5 sm:p-6', 'py-8 sm:p-8' => $media === \App\Enums\AnnouncementMedia::None])>
                    @if ($item->badge)
                        <span class="badge bg-accent-500 text-white shadow-sm shadow-accent-600/30">{{ $item->badge }}</span>
                    @endif
                    @if ($item->title)
                        <h2 @class([
                            'font-extrabold leading-snug text-white',
                            'mt-3' => $item->badge,
                            'text-xl sm:text-2xl' => $media !== \App\Enums\AnnouncementMedia::None,
                            'text-2xl sm:text-3xl' => $media === \App\Enums\AnnouncementMedia::None,
                        ])>{{ $item->title }}</h2>
                    @endif
                    @if ($item->body)
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-brand-100 sm:text-base">{{ $item->body }}</p>
                    @endif
                    @if ($item->button_text && $item->button_url)
                        <a
                            href="{{ $item->button_url }}"
                            @if (\Illuminate\Support\Str::startsWith($item->button_url, ['http://', 'https://']) && ! \Illuminate\Support\Str::startsWith($item->button_url, url('/'))) target="_blank" rel="noopener" @endif
                            class="btn-accent mt-4 px-5 py-2.5 shadow-lg shadow-accent-600/30"
                        >
                            {{ $item->button_text }}
                        </a>
                    @endif
                </div>
            @endif
        </article>
    @endforeach

    @if ($count > 1)
        <div class="mt-4 flex items-center justify-center gap-3">
            <button type="button" @click="stop(); go(i - 1)" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 text-white ring-1 ring-white/20 transition hover:bg-white/20" aria-label="{{ __('pages.announcements.previous') }}">
                <svg class="h-4 w-4 {{ $isRtl ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
            </button>
            <div class="flex items-center gap-2">
                @foreach ($items as $k => $item)
                    <button
                        type="button"
                        @click="stop(); go({{ $k }})"
                        class="h-2.5 rounded-full transition-all"
                        :class="i === {{ $k }} ? 'w-6 bg-accent-400' : 'w-2.5 bg-white/40 hover:bg-white/60'"
                        aria-label="{{ __('pages.announcements.go_to', ['number' => $k + 1]) }}"
                    ></button>
                @endforeach
            </div>
            <button type="button" @click="stop(); go(i + 1)" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 text-white ring-1 ring-white/20 transition hover:bg-white/20" aria-label="{{ __('pages.announcements.next') }}">
                <svg class="h-4 w-4 {{ $isRtl ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
            </button>
        </div>
    @endif
</div>
