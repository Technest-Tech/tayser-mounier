<div class="container-app py-10">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900">{{ __('pages.articles.title') }}</h1>
        <p class="mt-2 text-slate-500">{{ __('pages.articles.subtitle') }}</p>
    </div>

    @if ($articles->isEmpty())
        <div class="card grid place-items-center p-16 text-center">
            <p class="text-slate-500">{{ __('pages.articles.empty') }}</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($articles as $article)
                <x-articles.card :article="$article" :wire:key="'article-'.$article->id" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $articles->links() }}
        </div>
    @endif
</div>
