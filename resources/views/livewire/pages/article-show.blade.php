<div class="container-app py-10">
    <article class="mx-auto max-w-3xl">
        <nav class="mb-4 text-sm text-slate-500">
            <a href="{{ route('articles.index') }}" wire:navigate class="hover:text-brand-700">{{ __('pages.articles.title') }}</a>
        </nav>

        @unless ($article->isLive())
            {{-- Only admins get here for drafts/scheduled articles. --}}
            <div class="mb-4 rounded-xl bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800 ring-1 ring-amber-600/20">
                {{ __('pages.articles.draft_notice') }}
            </div>
        @endunless

        <h1 class="text-3xl font-extrabold leading-snug text-slate-900 sm:text-4xl sm:leading-snug">{{ $article->title }}</h1>

        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-slate-500">
            <time datetime="{{ $article->displayDate()->toDateString() }}">{{ $article->displayDate()->translatedFormat('j F Y') }}</time>
            <span aria-hidden="true">•</span>
            <span>{{ __('pages.articles.minutes_read', ['count' => $article->readingMinutes()]) }}</span>
        </div>

        @if ($article->coverUrl())
            <img
                src="{{ $article->coverUrl() }}"
                alt="{{ $article->title }}"
                class="mt-6 aspect-video w-full rounded-2xl object-cover shadow-card"
            >
        @endif

        <div class="rich-content mt-8">
            {!! str($article->body)->sanitizeHtml() !!}
        </div>
    </article>

    @if ($more->isNotEmpty())
        <section class="mt-16 border-t border-slate-200 pt-10">
            <div class="mb-6 flex items-end justify-between">
                <h2 class="text-2xl font-extrabold text-slate-900">{{ __('pages.articles.more') }}</h2>
                <a href="{{ route('articles.index') }}" wire:navigate class="text-sm font-bold text-brand-700 hover:underline">
                    {{ __('pages.articles.all') }}
                </a>
            </div>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($more as $item)
                    <x-articles.card :article="$item" />
                @endforeach
            </div>
        </section>
    @endif
</div>
