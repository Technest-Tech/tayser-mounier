@props(['article'])

<a
    href="{{ route('articles.show', $article) }}"
    wire:navigate
    class="card group flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-card-hover"
>
    <div class="relative aspect-video w-full overflow-hidden bg-gradient-to-br from-brand-500 to-brand-800">
        @if ($article->coverUrl())
            <img
                src="{{ $article->coverUrl() }}"
                alt="{{ $article->title }}"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                loading="lazy"
            >
        @else
            <div class="grid h-full place-items-center text-white/80">
                <svg class="h-12 w-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z"/></svg>
            </div>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-5">
        <time datetime="{{ $article->displayDate()->toDateString() }}" class="text-xs font-bold text-brand-600">
            {{ $article->displayDate()->translatedFormat('j F Y') }}
        </time>
        <h3 class="mt-1.5 line-clamp-2 text-lg font-extrabold leading-snug text-slate-900 group-hover:text-brand-700">
            {{ $article->title }}
        </h3>
        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-500">{{ $article->summary() }}</p>
        <span class="mt-auto pt-4 text-sm font-bold text-brand-700">
            {{ __('pages.articles.read_more') }} <span aria-hidden="true">{{ app()->getLocale() === 'ar' ? '←' : '→' }}</span>
        </span>
    </div>
</a>
